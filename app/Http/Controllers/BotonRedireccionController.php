<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BotonEnlace;
use App\Services\Botones\Botones;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** dauntoque.com/b/CODIGO: cuenta el clic y lleva al enlace del dueño. */
class BotonRedireccionController extends Controller
{
    public function __invoke(Request $request, string $codigo): RedirectResponse
    {
        $boton = BotonEnlace::where('codigo', $codigo)->firstOrFail(['id', 'url', 'clics']);
        // Se revisa otra vez antes de redirigir: nunca se manda al visitante a algo que no sea un enlace web limpio
        abort_unless(Botones::urlSegura($boton->url), 404);
        Botones::registrarClic($boton, $request->query('d') === 'p', $request->ip(), $request->userAgent());

        // 302 y sin caché: cada toque vuelve a pasar por aquí y se cuenta
        return redirect()->away($boton->url)->withHeaders([
            'Cache-Control' => 'no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
