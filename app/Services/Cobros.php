<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Pago;
use App\Models\User;
use App\Support\MediosPago;
use App\Support\Precios;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Cobros en línea a los dueños de perfiles: paquetes de perfiles, apps y renovación de la tarjeta.
 * Colombia paga con Bold y Estados Unidos con PayPal. Lo comprado se activa solo cuando la pasarela confirma el pago.
 */
class Cobros
{
    /** Pasarela de cada país. @return 'bold'|'paypal' */
    public static function pasarela(?string $pais): string
    {
        return MediosPago::pais($pais) === 'US' ? 'paypal' : 'bold';
    }

    /** ¿Este usuario puede pagar en línea? Si no, las vistas ofrecen WhatsApp. Con la pasarela en pruebas solo la ve un administrador. */
    public static function disponible(?string $pais, User $usuario): bool
    {
        [$configurada, $enPruebas] = self::pasarela($pais) === 'paypal'
            ? [PayPal::configurado(), PayPal::enPruebas()]
            : [Bold::configurado(), Bold::enPruebas()];

        return $configurada && (! $enPruebas || $usuario->esAdmin());
    }

    public static function nombre(string $pasarela): string
    {
        return ['paypal' => 'PayPal', 'bold' => 'Bold'][$pasarela] ?? ucfirst($pasarela);
    }

    /** Registra el pago pendiente, lo abre en la pasarela del país y devuelve la dirección para pagar. */
    public static function abrir(User $usuario, string $concepto, int|float $monto, ?string $pais, string $descripcion, ?int $tarjetaId = null): string
    {
        $pago = Pago::create([
            'user_id' => $usuario->id, 'tarjeta_id' => $tarjetaId, 'concepto' => $concepto, 'proveedor' => self::pasarela($pais),
            'pais' => MediosPago::pais($pais), 'moneda' => Precios::moneda($pais), 'monto' => $monto,
        ]);

        try {
            $link = $pago->proveedor === 'paypal'
                ? PayPal::crearOrden($monto, $pago->moneda, $descripcion, "pago-{$pago->id}")
                : Bold::crearLink($monto, $pago->moneda, $descripcion, $usuario->email, url(self::regreso($pago)));
        } catch (\Throwable $e) {
            $pago->delete();
            throw $e;
        }
        $pago->update(['link_id' => $link['id'], 'url' => $link['url']]);

        return $link['url'];
    }

    /** Pantalla a la que vuelve el cliente después de pagar; muestra el pago como «por confirmar» o ya activo. */
    public static function regreso(Pago $pago): string
    {
        return match (true) {
            PaquetesPerfiles::totalDe($pago) !== null => '/dashboard/perfiles?paquete=1',
            ($app = AppsPagas::de($pago)) !== null => "/dashboard/$app?pago=1",
            default => '/dashboard?renovacion=1',
        };
    }

    /**
     * Consulta el pago en PayPal, lo cobra si el cliente ya lo aprobó y activa lo comprado si quedó completo.
     * Lo usan el regreso del cliente y el webhook: gana el primero que llegue.
     */
    public static function revisarPayPal(Pago $pago): Pago
    {
        if ($pago->estado === 'pagado') {
            return $pago;
        }
        $orden = PayPal::orden($pago->link_id);
        if (($orden['status'] ?? null) === 'APPROVED') {
            $orden = PayPal::cobrar($pago->link_id);
        }
        $cobro = data_get($orden, 'purchase_units.0.payments.captures.0', []);

        match ($cobro['status'] ?? null) {
            'COMPLETED' => self::montoCorrecto($pago, $cobro) && self::confirmar($pago, $cobro['id'] ?? null),
            'DECLINED', 'FAILED' => $pago->update(['estado' => 'rechazado']),
            default => null, // sin aprobar o en revisión: PayPal avisa cuando cambie
        };

        return $pago->refresh();
    }

    /** Marca el pago como pagado, activa lo comprado y manda el comprobante. Repetirlo no suma nada. */
    public static function confirmar(Pago $pago, ?string $referencia): bool
    {
        $activado = DB::transaction(function () use ($pago, $referencia): bool {
            $pago = Pago::whereKey($pago->id)->lockForUpdate()->firstOrFail();
            if ($pago->estado === 'pagado') {
                return false;
            }
            $pago->update(['estado' => 'pagado', 'pagado_en' => now(), 'pago_proveedor_id' => $referencia]);

            return self::activar($pago);
        });
        if ($activado) {
            AvisosPago::cobro($pago->refresh());
        }

        return $activado;
    }

    private static function activar(Pago $pago): bool
    {
        if ($total = PaquetesPerfiles::totalDe($pago)) {
            PaquetesPerfiles::activar($pago->user_id, $total);
        } elseif ($app = AppsPagas::de($pago)) {
            AppsPagas::renovar($pago->user_id, $app);
        } elseif ($pago->concepto === 'renovacion' && $pago->tarjeta) {
            $pago->tarjeta->renovar();
        } else {
            Log::error('Pago confirmado sin nada que activar', ['pago' => $pago->id, 'concepto' => $pago->concepto]);

            return false;
        }

        return true;
    }

    /** @param array<string, mixed> $cobro */
    private static function montoCorrecto(Pago $pago, array $cobro): bool
    {
        $correcto = data_get($cobro, 'amount.currency_code') === $pago->moneda
            && number_format((float) data_get($cobro, 'amount.value'), 2) === number_format((float) $pago->monto, 2);
        if (! $correcto) {
            Log::error('PayPal cobró un valor distinto al del pago', ['pago' => $pago->id]);
        }

        return $correcto;
    }
}
