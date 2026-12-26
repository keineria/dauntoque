<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AppAdicional;
use App\Models\Pago;
use App\Models\User;
use App\Support\MediosPago;
use App\Support\Precios;

/** Apps que después del primer año gratis se renuevan pagando (config <app>.precio_renovacion). */
class AppsPagas
{
    public const NOMBRES = ['agenda' => 'Agenda de citas', 'calificame' => 'Califícame', 'musica' => 'Música'];

    /** Desde cuántos días antes del vencimiento se ofrece renovar */
    public const AVISO_DIAS = 30;

    private const DIAS = 365;

    /** Precio en la moneda del país, o null si la app todavía no tiene precio de renovación. */
    public static function monto(string $app, ?string $pais): int|float|null
    {
        return isset(self::NOMBRES[$app]) ? config("$app.precio_renovacion." . MediosPago::pais($pais)) : null;
    }

    /**
     * Datos del botón de renovación, o null si aún no toca o la app no se cobra.
     *
     * @return array{app: string, precio: string, enLinea: bool, pasarela: string}|null
     */
    public static function porRenovar(?AppAdicional $app, ?string $pais, User $usuario): ?array
    {
        $monto = $app ? self::monto($app->app, $pais) : null;
        if ($monto === null || $app->diasRestantes() > self::AVISO_DIAS) {
            return null;
        }

        return ['app' => $app->app, 'precio' => Precios::texto($monto, $pais), 'enLinea' => Cobros::disponible($pais, $usuario), 'pasarela' => Cobros::nombre(Cobros::pasarela($pais))];
    }

    /** Suma un año. Si aún no vence, el año nuevo empieza cuando termina el actual. */
    public static function renovar(int $userId, string $app): AppAdicional
    {
        $activa = AppAdicional::firstOrNew(['user_id' => $userId, 'app' => $app]);
        $desde = $activa->vigente() ? $activa->vence_en->copy() : now();
        $activa->fill(['activada_en' => $activa->activada_en ?? now(), 'vence_en' => $desde->addDays(self::DIAS)])->save();

        return $activa;
    }

    public static function concepto(string $app): string
    {
        return "app-$app";
    }

    /** App que renueva un pago ("app-agenda" => "agenda"), o null si el pago es de otra cosa. */
    public static function de(Pago $pago): ?string
    {
        return collect(array_keys(self::NOMBRES))->first(fn (string $app) => self::concepto($app) === $pago->concepto);
    }
}
