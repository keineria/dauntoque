<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Profile;
use Illuminate\Support\Str;

/** Nombre de usuario de un perfil: el final de su enlace (dauntoque.com/ana). */
class Nicknames
{
    /**
     * Revisa un nickname (ya en minúsculas): formato, palabras reservadas y que nadie más lo use.
     * Devuelve el error para mostrar o null si se puede usar.
     */
    public static function error(string $nickname, ?int $perfilId = null): ?string
    {
        if ($nickname === '') {
            return 'Escribe un nombre de usuario.';
        }
        if (! preg_match('/^[a-z0-9._-]{3,30}$/', $nickname)) {
            return 'El usuario debe tener de 3 a 30 caracteres: solo letras sin tilde, números, guion (-), guion bajo (_) o punto (.).';
        }
        if (in_array($nickname, config('perfiles.reservados'), true)) {
            return 'Ese nombre de usuario está reservado. Elige otro.';
        }
        if (Profile::where('nickname', $nickname)->when($perfilId, fn ($q) => $q->where('id', '!=', $perfilId))->exists()) {
            return 'Ese nombre de usuario ya está en uso. Elige otro.';
        }

        return null;
    }

    /**
     * Usuarios libres parecidos a un nombre o a uno ya ocupado: "Ana Rojas" da anarojas, ana.rojas, ana-rojas…
     *
     * @return array<int, string>
     */
    public static function sugerir(string $texto, int $cuantos = 3): array
    {
        $partes = array_values(array_filter(preg_split('/[^a-z0-9]+/', Str::lower(Str::ascii($texto))) ?: []));
        if ($partes === []) {
            return [];
        }
        $junto = mb_substr(implode('', $partes), 0, 24);
        $dos = array_slice($partes, 0, 2);
        $candidatos = array_values(array_unique([
            $junto, implode('.', $dos), implode('-', $dos), implode('_', $dos),
            $junto . '.co', 'soy' . $junto, ...array_map(fn (int $n) => $junto . $n, range(2, 9)),
        ]));

        // Una sola consulta para los ocupados; el formato y los reservados se revisan sin tocar la base
        $ocupados = Profile::whereIn('nickname', $candidatos)->pluck('nickname')->all();
        $libres = array_filter($candidatos, fn (string $c) => preg_match('/^[a-z0-9._-]{3,30}$/', $c)
            && ! in_array($c, config('perfiles.reservados'), true) && ! in_array($c, $ocupados, true));

        return array_slice(array_values($libres), 0, $cuantos);
    }
}
