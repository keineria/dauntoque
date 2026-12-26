<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Ajuste;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Cliente mínimo de PayPal (Orders v2): abre el pago, lo cobra cuando el cliente aprueba y verifica los avisos.
 * Las llaves se guardan cifradas desde /admin/pagos; también sirven las del .env (config services.paypal).
 * Docs: developer.paypal.com/api/orders/v2 y /api/webhooks/v1.
 */
class PayPal
{
    private const AVISOS = [
        'CHECKOUT.ORDER.APPROVED', 'PAYMENT.CAPTURE.COMPLETED', 'PAYMENT.CAPTURE.PENDING',
        'PAYMENT.CAPTURE.DECLINED', 'PAYMENT.CAPTURE.REFUNDED', 'PAYMENT.CAPTURE.REVERSED',
    ];

    public static function configurado(): bool
    {
        return self::cliente() !== '' && self::secreto() !== '';
    }

    /** En modo de pruebas (sandbox) cualquiera puede "pagar" con dinero ficticio: solo se le abre al administrador. */
    public static function enPruebas(): bool
    {
        return Ajuste::valor('paypal_modo', config('services.paypal.modo')) !== 'live';
    }

    public static function cliente(): string
    {
        return (string) Ajuste::valor('paypal_cliente', config('services.paypal.client_id'));
    }

    /** Id del webhook en PayPal; sin él no se puede comprobar la firma de los avisos. */
    public static function webhookId(): string
    {
        return (string) Ajuste::valor('paypal_webhook', config('services.paypal.webhook_id'));
    }

    /**
     * Abre un pago de monto cerrado. El cliente lo aprueba en la dirección devuelta y PayPal lo trae de vuelta con ?token=ID.
     *
     * @return array{id: string, url: string}
     */
    public static function crearOrden(int|float $monto, string $moneda, string $descripcion, string $referencia): array
    {
        $respuesta = self::api()->withHeaders(['PayPal-Request-Id' => "orden-$referencia"])->post('/v2/checkout/orders', [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'custom_id' => $referencia,
                'description' => mb_substr($descripcion, 0, 120),
                'amount' => ['currency_code' => $moneda, 'value' => number_format($monto, 2, '.', '')],
            ]],
            'payment_source' => ['paypal' => ['experience_context' => [
                'brand_name' => 'DaUnToque',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'PAY_NOW',
                'return_url' => url('/pagos/paypal/volver'),
                'cancel_url' => url('/pagos/paypal/cancelar'),
            ]]],
        ]);
        $url = collect($respuesta->json('links'))->whereIn('rel', ['payer-action', 'approve'])->value('href');
        if ($respuesta->failed() || ! $respuesta->json('id') || ! $url) {
            throw new RuntimeException('PayPal no abrió el pago: HTTP ' . $respuesta->status() . ' ' . $respuesta->json('name'));
        }

        return ['id' => $respuesta->json('id'), 'url' => $url];
    }

    /** Estado actual de un pago, directo de PayPal. @return array<string, mixed> */
    public static function orden(string $id): array
    {
        return self::api()->get('/v2/checkout/orders/' . rawurlencode($id))->throw()->json();
    }

    /**
     * Cobra un pago ya aprobado por el cliente. Se puede repetir: con la misma referencia PayPal no cobra dos veces.
     *
     * @return array<string, mixed>
     */
    public static function cobrar(string $id): array
    {
        $respuesta = self::api()->withHeaders(['PayPal-Request-Id' => "cobro-$id", 'Prefer' => 'return=representation'])
            ->withBody('{}', 'application/json')->post('/v2/checkout/orders/' . rawurlencode($id) . '/capture');

        // 422: ya estaba cobrado o el banco lo rechazó. El estado de la orden dice cuál de las dos
        return $respuesta->status() === 422 ? self::orden($id) : $respuesta->throw()->json();
    }

    /** Comprueba con PayPal que el aviso es suyo. El evento va tal como llegó: si se vuelve a armar, la firma no coincide. */
    public static function firmaValida(Request $request): bool
    {
        $campos = array_map(fn (string $h) => (string) $request->header($h), [
            'auth_algo' => 'paypal-auth-algo', 'cert_url' => 'paypal-cert-url', 'transmission_id' => 'paypal-transmission-id',
            'transmission_sig' => 'paypal-transmission-sig', 'transmission_time' => 'paypal-transmission-time',
        ]);
        $evento = $request->getContent();
        if (in_array('', $campos, true) || self::webhookId() === '' || ! self::configurado() || ! is_array(json_decode($evento, true))) {
            return false;
        }
        $cuerpo = substr(json_encode($campos + ['webhook_id' => self::webhookId()], JSON_THROW_ON_ERROR), 0, -1) . ',"webhook_event":' . $evento . '}';

        return self::api()->withBody($cuerpo, 'application/json')->post('/v1/notifications/verify-webhook-signature')
            ->throw()->json('verification_status') === 'SUCCESS';
    }

    /**
     * Prueba las llaves con PayPal y, si sirven, las guarda (el secreto cifrado) y conecta los avisos.
     *
     * @return array{ok: bool, mensaje: string}
     */
    public static function conectar(string $cliente, string $secreto, string $modo): array
    {
        try {
            $api = self::api($cliente, $secreto, $modo);
        } catch (Throwable) {
            return ['ok' => false, 'mensaje' => 'PayPal no aceptó esas llaves. Revisa que el Client ID y el Secret sean de la misma app y del mismo modo (' . ($modo === 'live' ? 'Live' : 'Sandbox') . ').'];
        }
        Ajuste::guardar(['paypal_cliente' => $cliente, 'paypal_secreto' => Crypt::encryptString($secreto), 'paypal_modo' => $modo, 'paypal_webhook' => null]);

        try {
            Ajuste::guardar(['paypal_webhook' => self::webhook($api)]);
        } catch (Throwable $e) {
            report($e);

            return ['ok' => false, 'mensaje' => 'Las llaves sirven y quedaron guardadas, pero PayPal no dejó conectar los avisos. Vuelve a intentarlo en unos minutos.'];
        }

        return ['ok' => true, 'mensaje' => $modo === 'live'
            ? 'PayPal quedó conectado. Tus clientes de Estados Unidos ya pueden pagar.'
            : 'PayPal quedó conectado en modo de pruebas. Solo tú, como administrador, ves el botón de pago.'];
    }

    /** Usa el webhook que ya apunta al portal o lo crea. Devuelve su id. */
    private static function webhook(PendingRequest $api): string
    {
        $url = url('/webhooks/paypal');
        $id = collect($api->get('/v1/notifications/webhooks')->throw()->json('webhooks'))->firstWhere('url', $url)['id'] ?? null;

        return $id ?? $api->post('/v1/notifications/webhooks', [
            'url' => $url,
            'event_types' => array_map(fn (string $n) => ['name' => $n], self::AVISOS),
        ])->throw()->json('id');
    }

    private static function secreto(): string
    {
        $guardado = Ajuste::valor('paypal_secreto');

        return $guardado ? (string) rescue(fn () => Crypt::decryptString($guardado), '', false) : (string) config('services.paypal.secret');
    }

    /** Cliente HTTP con el token de acceso ya puesto. */
    private static function api(?string $cliente = null, ?string $secreto = null, ?string $modo = null): PendingRequest
    {
        $base = ($modo ?? (self::enPruebas() ? 'sandbox' : 'live')) === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
        $token = Http::baseUrl($base)->timeout(config('services.paypal.timeout'))->asForm()
            ->withBasicAuth($cliente ?? self::cliente(), $secreto ?? self::secreto())
            ->post('/v1/oauth2/token', ['grant_type' => 'client_credentials'])->throw()->json('access_token');

        return Http::baseUrl($base)->timeout(config('services.paypal.timeout'))->withToken((string) $token)->acceptJson();
    }
}
