<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Profile;

/** Lista "Deja tu perfil listo" de Inicio: qué le falta al perfil público y a qué pantalla lleva cada paso. */
class PrimerosPasos
{
    /** @return array<int, array{titulo: string, detalle: string, enlace: string, listo: bool}> */
    public static function de(Profile $perfil, bool $tieneTarjeta): array
    {
        $editor = fn (int $paso): string => "/editor?id={$perfil->id}&step={$paso}";

        $foto = ImageStore::esPropia($perfil->foto_perfil);

        return [
            ['titulo' => 'Perfil creado', 'detalle' => '', 'enlace' => $editor(2), 'listo' => true],
            ['titulo' => $foto ? 'Foto lista' : 'Sube tu foto', 'detalle' => 'Un perfil con foto da más confianza.', 'enlace' => $editor(2), 'listo' => $foto],
            ['titulo' => filled($perfil->bio) ? 'Descripción lista' : 'Cuenta qué haces', 'detalle' => 'Tu profesión y una descripción corta; la IA te ayuda a escribirla.', 'enlace' => $editor(2), 'listo' => filled($perfil->bio)],
            ['titulo' => filled($perfil->telefono) ? 'WhatsApp agregado' : 'Agrega tu WhatsApp', 'detalle' => 'Para que te escriban o llamen con un toque.', 'enlace' => $editor(3), 'listo' => filled($perfil->telefono)],
            ['titulo' => $tieneTarjeta ? 'Tarjeta activada' : 'Activa tu tarjeta', 'detalle' => 'Acércala a tu celular o escribe el código que llegó a tu correo.', 'enlace' => '#activar', 'listo' => $tieneTarjeta],
        ];
    }
}
