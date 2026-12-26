<?php

namespace App\Http\Controllers;

use App\Models\AppAdicional;
use App\Models\Profile;
use App\Services\Agenda\Agenda;
use App\Services\AppsPagas;
use Illuminate\Support\Facades\Auth;

/** Catálogo de apps adicionales, al estilo de las extensiones de Chrome: se activan aquí y quedan en "Apps activas". */
class AppsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $activas = AppAdicional::where('user_id', $userId)->get()->keyBy('app');
        $pais = Profile::activoDe($userId)?->pais;
        $precio = Agenda::precioRenovacion($pais);

        $apps = [
            [
                'clave' => 'agenda',
                'icono' => '📅',
                'nombre' => 'Agenda de citas',
                'resumen' => 'Tus clientes reservan desde tu tarjeta. Avisos por correo, cambios con tu aprobación y Google Calendar.',
                'precio' => 'Gratis el primer año, luego ' . $precio . ' al año.',
                'abrir' => '/dashboard/agenda',
                'activar' => '/dashboard/agenda/activar',
                'app' => $activas->get('agenda'),
                'pendiente' => Agenda::estado($userId) === 'pendiente' ? 'Falta crear un servicio y tu horario.' : null,
            ],
            [
                'clave' => 'calificame',
                'icono' => '⭐',
                'nombre' => 'Califícame',
                'resumen' => 'Tus clientes califican tu atención en un toque. Sello de estrellas en tu perfil, tú eliges qué comentarios se ven y las bajas te llegan en privado.',
                'precio' => 'Gratis el primer año.',
                'abrir' => '/dashboard/calificame',
                'activar' => '/dashboard/calificame/activar',
                'app' => $activas->get('calificame'),
            ],
            [
                'clave' => 'musica',
                'icono' => '🎧',
                'nombre' => 'Música',
                'resumen' => 'Para DJs y artistas: tu canción destacada y tu lista de Spotify suenan en tu perfil con un toque en play.',
                'precio' => 'Gratis el primer año, luego ' . Agenda::precioRenovacion($pais, 'musica') . ' al año.',
                'abrir' => '/dashboard/musica',
                'activar' => '/dashboard/musica/activar',
                'app' => $activas->get('musica'),
            ],
            [
                'clave' => 'botones',
                'icono' => '🔗',
                'nombre' => 'Botón enlace personalizado',
                'resumen' => 'Pon en tu perfil botones con el nombre y el enlace que quieras. Cada uno tiene su enlace corto para compartir y ves cuántos clics recibe.',
                'precio' => 'Gratis.',
                'sin_vencimiento' => config('botones.precio_renovacion') === null,
                'abrir' => '/dashboard/botones',
                'activar' => '/dashboard/botones/activar',
                'app' => $activas->get('botones'),
            ],
            [
                'clave' => 'asistente',
                'icono' => '🤖',
                'nombre' => 'Asistente con IA',
                'resumen' => 'Responde las preguntas de tus clientes desde tu perfil, a cualquier hora.',
                'proximamente' => true,
            ],
            [
                'clave' => 'catalogo',
                'icono' => '🛍️',
                'nombre' => 'Catálogo de productos',
                'resumen' => 'Muestra tus productos con foto y precio, y recibe pedidos por WhatsApp.',
                'proximamente' => true,
            ],
        ];

        // Primero las que ya usa, después las que puede activar y al final las que vienen
        $apps = collect($apps)->map(fn (array $a) => $a + ['renovar' => AppsPagas::porRenovar($a['app'] ?? null, $pais, Auth::user())]);

        return view('dashboard.apps', ['grupos' => [
            'Tus apps' => $apps->filter(fn ($a) => ! empty($a['app'])),
            'Para activar' => $apps->filter(fn ($a) => empty($a['app']) && empty($a['proximamente'])),
            'Próximamente' => $apps->filter(fn ($a) => ! empty($a['proximamente'])),
        ]]);
    }
}
