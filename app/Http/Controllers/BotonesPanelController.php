<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\BotonEnlaceRequest;
use App\Models\BotonEnlace;
use App\Models\Profile;
use App\Services\Botones\Botones;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** App "Botón enlace personalizado" en el panel: crear, editar, ocultar y medir los botones del perfil. */
class BotonesPanelController extends Controller
{
    public function index(): View
    {
        $userId = (int) Auth::id();
        $app = Botones::app($userId);
        if (!$app) {
            return view('dashboard.botones', ['app' => null]);
        }
        $botones = Botones::de($userId);
        $maestro = Profile::maestroDe($userId)?->nickname;

        return view('dashboard.botones', [
            'app' => $app,
            'botones' => $botones,
            'stats' => Botones::estadisticas($botones),
            'perfil' => $maestro ? Profile::urlPublica($maestro) : null,
        ]);
    }

    public function activar(): RedirectResponse
    {
        Botones::activar((int) Auth::id());

        return redirect('/dashboard/botones')->with('status', 'Botón enlace personalizado quedó activo. Crea tu primer botón.');
    }

    public function crear(BotonEnlaceRequest $request): RedirectResponse
    {
        $userId = (int) Auth::id();
        if (BotonEnlace::where('user_id', $userId)->count() >= (int) config('botones.maximo')) {
            return back()->withErrors(['nombre' => 'Puedes tener hasta ' . config('botones.maximo') . ' botones. Borra uno para crear otro.']);
        }
        Botones::crear($userId, $request->datos());

        return redirect('/dashboard/botones')->with('status', 'Botón creado. Ya tiene su enlace medible.');
    }

    public function actualizar(BotonEnlaceRequest $request, int $id): RedirectResponse
    {
        $this->propio($id)->update($request->datos());

        return redirect('/dashboard/botones')->with('status', 'Botón guardado.');
    }

    public function borrar(int $id): RedirectResponse
    {
        $this->propio($id)->delete();

        return redirect('/dashboard/botones')->with('status', 'Botón borrado. Su enlace corto dejó de funcionar.');
    }

    private function propio(int $id): BotonEnlace
    {
        return BotonEnlace::where('user_id', Auth::id())->findOrFail($id);
    }
}
