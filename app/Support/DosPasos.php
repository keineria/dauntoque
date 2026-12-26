<?php

namespace App\Support;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

/** Verificación en dos pasos de una cuenta: activar, comprobar códigos y códigos de respaldo de un solo uso. */
class DosPasos
{
    /** Marca de la sesión: el aviso ya se cerró (o no toca) hasta el próximo ingreso. */
    private const SESION_CERRADO = 'dos_pasos_aviso_cerrado';

    /**
     * ¿Le sugerimos activar la verificación? Una vez por ingreso a quien no la tiene, salvo que haya dicho
     * "ahora no" hace menos de un mes. Quien aún no crea su perfil termina eso primero.
     */
    public static function avisoPendiente(User $usuario, Session $sesion): bool
    {
        return ! $usuario->tieneDosPasos()
            && ! $usuario->debe_cambiar_clave
            && ! $sesion->has(self::SESION_CERRADO)
            && ($usuario->dos_pasos_recordar_en === null || $usuario->dos_pasos_recordar_en->isPast())
            && ($usuario->esAdmin() || Profile::where('user_id', $usuario->id)->exists());
    }

    /** "Ahora no": el aviso vuelve dentro de un mes. */
    public static function recordarEnUnMes(User $usuario): void
    {
        $usuario->forceFill(['dos_pasos_recordar_en' => now()->addMonthNoOverflow()])->save();
    }

    /** Cierra el aviso solo por esta sesión: vuelve en el próximo ingreso. */
    public static function cerrarAviso(Session $sesion): void
    {
        $sesion->put(self::SESION_CERRADO, true);
    }

    /**
     * Activa la verificación con el secreto ya comprobado y devuelve los códigos de respaldo (se muestran una vez).
     *
     * @return array<int, string>
     */
    public static function activar(User $usuario, string $secreto): array
    {
        $codigos = self::codigosNuevos();
        $usuario->forceFill([
            'dos_pasos_secreto' => $secreto,
            'dos_pasos_respaldo' => array_map([self::class, 'huella'], $codigos),
            'dos_pasos_activo_en' => now(),
            'dos_pasos_recordar_en' => null,
        ])->save();

        return $codigos;
    }

    public static function desactivar(User $usuario): void
    {
        // La apagó a propósito: tampoco se le vuelve a sugerir hasta dentro de un mes
        $usuario->forceFill([
            'dos_pasos_secreto' => null, 'dos_pasos_respaldo' => null, 'dos_pasos_activo_en' => null,
            'dos_pasos_recordar_en' => now()->addMonthNoOverflow(),
        ])->save();
    }

    /** @return array<int, string> */
    public static function renovarRespaldo(User $usuario): array
    {
        $codigos = self::codigosNuevos();
        $usuario->forceFill(['dos_pasos_respaldo' => array_map([self::class, 'huella'], $codigos)])->save();

        return $codigos;
    }

    /** Código de la app (6 dígitos) o de respaldo (xxxx-xxxx); el de respaldo se gasta al usarlo. */
    public static function verificar(User $usuario, string $codigo): bool
    {
        $codigo = trim($codigo);
        if (preg_match('/^\d[\d ]{4,6}\d$/', $codigo)) {
            return Totp::verificar((string) $usuario->dos_pasos_secreto, $codigo);
        }

        $huella = self::huella($codigo);
        $guardados = $usuario->dos_pasos_respaldo ?? [];
        if (! in_array($huella, $guardados, true)) {
            return false;
        }
        $usuario->forceFill(['dos_pasos_respaldo' => array_values(array_diff($guardados, [$huella]))])->save();

        return true;
    }

    public static function respaldoRestante(User $usuario): int
    {
        return count($usuario->dos_pasos_respaldo ?? []);
    }

    /** @return array<int, string> */
    private static function codigosNuevos(): array
    {
        return array_map(fn () => Str::lower(Str::random(4)).'-'.Str::lower(Str::random(4)), range(1, 8));
    }

    private static function huella(string $codigo): string
    {
        return hash_hmac('sha256', strtolower(str_replace([' ', '-'], '', $codigo)), (string) config('app.key'));
    }
}
