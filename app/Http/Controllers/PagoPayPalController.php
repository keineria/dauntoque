<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AvisoPago;
use App\Models\Pago;
use App\Services\Cobros;
use App\Services\PayPal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Regreso del cliente desde PayPal y avisos (webhook). El estado siempre se consulta en PayPal, nunca se cree lo que llega en la dirección. */
class PagoPayPalController extends Controller
{
    public function volver(Request $request): RedirectResponse
    {
        $pago = $this->pago([$request->query('token')]);
        if (! $pago) {
            return redirect('/dashboard')->with('error', 'No encontramos ese pago. Si te aparece un cobro, escríbenos y lo revisamos.');
        }
        try {
            $pago = Cobros::revisarPayPal($pago);
        } catch (Throwable $e) {
            // El webhook lo confirma después; mientras tanto se muestra como pendiente
            Log::error('No se pudo revisar un pago de PayPal', ['pago' => $pago->id, 'error' => $e->getMessage()]);
        }

        return match ($pago->estado) {
            'pagado' => redirect(strtok(Cobros::regreso($pago), '?'))->with('status', 'Pago confirmado. Ya quedó activo y te enviamos el comprobante al correo.'),
            'rechazado' => redirect(strtok(Cobros::regreso($pago), '?'))->with('error', 'PayPal no aprobó el pago y no se hizo ningún cobro. Puedes intentarlo con otro medio.'),
            default => redirect(Cobros::regreso($pago)),
        };
    }

    public function cancelar(Request $request): RedirectResponse
    {
        $pago = $this->pago([$request->query('token')]);

        return redirect($pago ? strtok(Cobros::regreso($pago), '?') : '/dashboard')->with('status', 'Cancelaste el pago. No se hizo ningún cobro.');
    }

    /** Si algo falla se responde con error a propósito: PayPal reintenta hasta 25 veces en 3 días. */
    public function aviso(Request $request): JsonResponse
    {
        $tipo = (string) $request->input('event_type');
        if (! PayPal::firmaValida($request)) {
            AvisoPago::anotar('paypal', $tipo ?: null, 'firma inválida');

            return response()->json(['ok' => false], 401);
        }
        $orden = $request->input('resource.supplementary_data.related_ids.order_id') ?? $request->input('resource.id');
        $pago = $this->pago([$orden], (string) $request->input('resource.custom_id'));
        if ($pago) {
            $pago = Cobros::revisarPayPal($pago);
        }
        AvisoPago::anotar('paypal', $tipo, $pago ? "{$pago->concepto} · {$pago->estado}" : 'sin coincidencia', is_string($orden) ? $orden : null);

        return response()->json(['ok' => true]);
    }

    /** @param array<int, mixed> $ordenes */
    private function pago(array $ordenes, string $referencia = ''): ?Pago
    {
        $ordenes = array_filter($ordenes, fn ($o) => is_string($o) && $o !== '');
        $pago = $ordenes ? Pago::where('proveedor', 'paypal')->whereIn('link_id', $ordenes)->first() : null;

        return $pago ?? (preg_match('/^pago-(\d+)$/', $referencia, $m) ? Pago::where('proveedor', 'paypal')->whereNotNull('link_id')->find((int) $m[1]) : null);
    }
}
