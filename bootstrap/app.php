<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Bold y PayPal no envían token CSRF: sus avisos se validan con la firma
        $middleware->validateCsrfTokens(except: ['webhooks/bold', 'webhooks/paypal', 'etiquetas/visita']);
        // Galletas que escribe /etiquetas.js en el navegador (origen de la visita): Laravel no las cifra
        $middleware->encryptCookies(except: ['dt_utm', 'dt_v', 'dt_yo']);
        $middleware->alias(['admin' => \App\Http\Middleware\SoloAdmin::class]);
        // Contraseña temporal (cuentas creadas con admin:crear): se cambia antes de usar el panel
        $middleware->web(append: [\App\Http\Middleware\CambiarClaveTemporal::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Fotos muy pesadas: mensaje en español en vez de "POST data is too large"
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $mensaje = 'Las fotos pesan demasiado para guardarlas juntas. Usa imágenes más livianas o sube menos a la vez.';

            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => $mensaje], 413)
                : back()->with('error', $mensaje);
        });

        // Muchos códigos seguidos en el segundo paso del ingreso: aviso en la misma pantalla, no una página de error en inglés
        $exceptions->render(fn (ThrottleRequestsException $e, Request $request) => $request->is('dos-pasos') && ! $request->expectsJson()
            ? redirect('/dos-pasos')->withErrors(['codigo' => 'Demasiados intentos seguidos. Espera un minuto y escribe el código que muestre tu app en ese momento.'])
            : null);
    })->create();
