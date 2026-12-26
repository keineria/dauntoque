<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\AppAdicional;
use App\Models\Profile;
use App\Services\AppsPagas;
use App\Services\Cobros;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Renovación de una app (agenda, música) con la pasarela del país; se activa sola al confirmarse el pago. */
class RenovarAppController extends Controller
{
    public function __invoke(Request $request, string $app): RedirectResponse
    {
        $usuario = $request->user();
        $pais = Profile::activoDe($usuario->id)?->pais;
        abort_unless(AppsPagas::porRenovar(AppAdicional::de($usuario->id, $app), $pais, $usuario), 404);
        if (! Cobros::disponible($pais, $usuario)) {
            return redirect("/dashboard/$app")->with('error', 'Los pagos en línea aún no están activos. Escríbenos por WhatsApp para renovar.');
        }

        try {
            return redirect()->away(Cobros::abrir($usuario, AppsPagas::concepto($app), AppsPagas::monto($app, $pais), $pais, 'DaUnToque · ' . AppsPagas::NOMBRES[$app] . ' por un año'));
        } catch (Throwable $e) {
            Log::error('Error abriendo el pago de una app', ['user_id' => $usuario->id, 'app' => $app, 'error' => $e->getMessage()]);

            return redirect("/dashboard/$app")->with('error', 'No pudimos abrir el pago. Inténtalo de nuevo en unos minutos.');
        }
    }
}
