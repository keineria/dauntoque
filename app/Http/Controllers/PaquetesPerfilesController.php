<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ComprarPaquetePerfilesRequest;
use App\Models\Profile;
use App\Models\User;
use App\Services\Cobros;
use App\Services\PaquetesPerfiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Perfiles adicionales: compra en línea con la pasarela del país (App\Services\Cobros) y activación desde el administrador. */
class PaquetesPerfilesController extends Controller
{
    public function comprar(ComprarPaquetePerfilesRequest $request): RedirectResponse
    {
        $usuario = $request->user();
        $total = $request->integer('total');
        $pais = Profile::activoDe($usuario->id)?->pais;
        if (! Cobros::disponible($pais, $usuario)) {
            return redirect('/dashboard/perfiles')->with('status', 'Los pagos en línea aún no están activos. Escríbenos por WhatsApp y lo activamos.');
        }

        try {
            return redirect()->away(Cobros::abrir($usuario, PaquetesPerfiles::concepto($total), PaquetesPerfiles::monto($total, $pais), $pais, "DaUnToque · paquete de $total perfiles"));
        } catch (Throwable $e) {
            Log::error('Error abriendo el pago de perfiles adicionales', ['user_id' => $usuario->id, 'total' => $total, 'error' => $e->getMessage()]);

            return redirect('/dashboard/perfiles')->with('error', 'No pudimos abrir el pago. Inténtalo de nuevo en unos minutos.');
        }
    }

    /** Venta por WhatsApp o cortesía: el administrador activa el paquete en la ficha del cliente. */
    public function activar(ComprarPaquetePerfilesRequest $request, User $usuario): RedirectResponse
    {
        $paquete = PaquetesPerfiles::activar($usuario->id, $request->integer('total'));

        return back()->with('status', 'Paquete de ' . $request->integer('total') . ' perfiles activo'
            . ($paquete->vence_en ? ' hasta el ' . $paquete->vence_en->format('d/m/Y') : '') . '.');
    }
}
