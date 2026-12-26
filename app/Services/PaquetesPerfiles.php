<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AppAdicional;
use App\Models\Pago;
use App\Models\Profile;
use App\Support\MediosPago;
use App\Support\Precios;
use Illuminate\Support\Carbon;

/**
 * Perfiles adicionales: la cuenta trae dos (config perfiles.limite) y los paquetes suben el total a 3 o 5.
 * Cada paquete se guarda en apps_adicionales como "perfiles-3" o "perfiles-5" con su vencimiento (sin fecha = no vence).
 */
class PaquetesPerfiles
{
    /** Cuántos perfiles puede tener hoy la cuenta: los incluidos o los del paquete vigente más grande. */
    public static function limite(int $userId): int
    {
        return max((int) config('perfiles.limite'), self::vigente($userId)['total'] ?? 0);
    }

    /** Paquete vigente más grande de la cuenta, o null. @return array{total: int, vence: ?Carbon}|null */
    public static function vigente(int $userId): ?array
    {
        return AppAdicional::where('user_id', $userId)->whereIn('app', array_map([self::class, 'clave'], self::totales()))->get()
            ->filter(fn (AppAdicional $a) => $a->vence_en === null || $a->vence_en->isFuture())
            ->map(fn (AppAdicional $a) => ['total' => (int) substr($a->app, 9), 'vence' => $a->vence_en])
            ->sortByDesc('total')->first();
    }

    /**
     * Paquetes para mostrar en Mis perfiles, con el precio del país de la cuenta.
     *
     * @return array<int, array{total: int, precio: string, actual: bool}>
     */
    public static function opciones(int $userId, ?string $pais): array
    {
        $actual = self::vigente($userId)['total'] ?? 0;

        return collect(self::totales())->filter(fn (int $total) => $total >= $actual)
            ->map(fn (int $total) => ['total' => $total, 'precio' => Precios::texto(self::monto($total, $pais), $pais), 'actual' => $total === $actual])
            ->values()->all();
    }

    public static function monto(int $total, ?string $pais): int|float
    {
        return config("perfiles.paquetes.$total." . MediosPago::pais($pais));
    }

    /** Suma el paquete a la cuenta. Si aún estaba vigente, el tiempo nuevo empieza cuando termina el actual. */
    public static function activar(int $userId, int $total): AppAdicional
    {
        $paquete = AppAdicional::firstOrNew(['user_id' => $userId, 'app' => self::clave($total)]);
        $dias = config('perfiles.paquete_dias');
        $desde = $paquete->vence_en?->isFuture() ? $paquete->vence_en->copy() : now();
        $paquete->fill(['activada_en' => $paquete->activada_en ?? now(), 'vence_en' => $dias === null ? null : $desde->addDays((int) $dias)])->save();

        return $paquete;
    }

    /** Al vencer un paquete no se borra nada: los perfiles que pasan del límite quedan guardados, pero no se pueden mostrar en la tarjeta. */
    public static function dentroDelLimite(Profile $perfil): bool
    {
        return Profile::where('user_id', $perfil->user_id)->where('id', '<', $perfil->id)->count() < self::limite($perfil->user_id);
    }

    /** Aviso cuando la cuenta ya usó todos sus perfiles. */
    public static function mensajeLimite(int $userId): string
    {
        $limite = self::limite($userId);

        return "Tu cuenta tiene $limite perfiles y ya los usaste. " . ($limite < max(self::totales())
            ? 'Agrega más en Mis perfiles, o edita o borra uno.'
            : 'Edita o borra uno.');
    }

    public static function concepto(int $total): string
    {
        return self::clave($total);
    }

    /** Total de perfiles que compró un pago ("perfiles-3" => 3), o null si el pago es de otra cosa. */
    public static function totalDe(Pago $pago): ?int
    {
        return collect(self::totales())->first(fn (int $total) => self::clave($total) === $pago->concepto);
    }

    /** @return array<int, int> */
    public static function totales(): array
    {
        return array_keys(config('perfiles.paquetes'));
    }

    private static function clave(int $total): string
    {
        return "perfiles-$total";
    }
}
