<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ComprarPaquetePerfilesRequest;
use App\Models\Pago;
use App\Models\Profile;
use App\Models\User;
use App\Services\Bold;
use App\Services\PaquetesPerfiles;
use App\Support\MediosPago;
use App\Support\Precios;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Perfiles adicionales: compra con un link de Bold (el pago lo confirma WebhookBoldController) y activación desde el administrador. */
class PaquetesPerfilesController extends Controller
{
    public function comprar(ComprarPaquetePerfilesRequest $request): RedirectResponse
    {
        $usuario = $request->user();
        $total = $request->integer('total');
        $pais = MediosPago::pais(Profile::activoDe($usuario->id)?->pais);
        $compra = ['monto' => PaquetesPerfiles::monto($total, $pais), 'moneda' => Precios::moneda($pais)];

        if (! Bold::configurado()) {
            return redirect('/dashboard/perfiles')->with('status', 'Los pagos en línea aún no están activos. Escríbenos por WhatsApp y lo activamos.');
        }

        try {
            $link = Bold::crearLink($compra['monto'], $compra['moneda'], "DaUnToque · paquete de $total perfiles", $usuario->email, url('/dashboard/perfiles?paquete=1'));
        } catch (Throwable $e) {
            Log::error('Error creando link de perfiles adicionales', ['user_id' => $usuario->id, 'total' => $total, 'error' => $e->getMessage()]);

            return redirect('/dashboard/perfiles')->with('error', 'No pudimos abrir el pago. Inténtalo de nuevo en unos minutos.');
        }

        Pago::create($compra + ['user_id' => $usuario->id, 'concepto' => PaquetesPerfiles::concepto($total), 'proveedor' => 'bold', 'pais' => $pais, 'link_id' => $link['id'], 'url' => $link['url']]);

        return redirect()->away($link['url']);
    }

    /** Venta por WhatsApp o cortesía: el administrador activa el paquete en la ficha del cliente. */
    public function activar(ComprarPaquetePerfilesRequest $request, User $usuario): RedirectResponse
    {
        $paquete = PaquetesPerfiles::activar($usuario->id, $request->integer('total'));

        return back()->with('status', 'Paquete de ' . $request->integer('total') . ' perfiles activo'
            . ($paquete->vence_en ? ' hasta el ' . $paquete->vence_en->format('d/m/Y') : '') . '.');
    }
}
