<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Tarjeta;
use App\Services\Cobros;
use App\Support\Precios;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Renovación anual del servicio de la tarjeta con la pasarela del país (App\Services\Cobros). */
class RenovacionController extends Controller
{
    /** Abre el pago de la renovación y lleva al cliente a la pasarela. */
    public function crear(Request $request, Tarjeta $tarjeta): RedirectResponse
    {
        $usuario = $request->user();
        abort_unless($tarjeta->user_id === $usuario->id, 404);
        $pais = Profile::activoDe($usuario->id)?->pais;
        if (! Cobros::disponible($pais, $usuario)) {
            return redirect('/dashboard')->with('status', 'Los pagos en línea aún no están activos. Escríbenos por WhatsApp para renovar.');
        }

        try {
            return redirect()->away(Cobros::abrir($usuario, 'renovacion', Precios::montoRenovacion($pais, $usuario), $pais,
                'Renovación anual DaUnToque · chip ···' . mb_substr($tarjeta->nfc_uid, -6), $tarjeta->id));
        } catch (Throwable $e) {
            Log::error('Error abriendo el pago de la renovación', ['user_id' => $usuario->id, 'tarjeta' => $tarjeta->id, 'error' => $e->getMessage()]);

            return redirect('/dashboard')->with('status', 'No pudimos abrir el pago. Inténtalo de nuevo en unos minutos.');
        }
    }
}
