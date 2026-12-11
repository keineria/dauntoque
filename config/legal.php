<?php

declare(strict_types=1);

// Datos del responsable que salen en la política de privacidad y los términos (resources/sitio/legales.php).
// Se llenan en el .env del servidor y se publican al correr sitio:generar.
return [
    // Nombre legal de la persona o empresa que vende (ej. "Keiner Caicedo" o "DaUnToque S.A.S.")
    'responsable' => env('LEGAL_RESPONSABLE', 'DaUnToque'),

    // Documento con su tipo, sin la coma inicial (ej. "NIT 901.234.567-8" o "C.C. 1.234.567"); vacío = no se muestra
    'documento' => env('LEGAL_DOCUMENTO', ''),

    // Ciudad o dirección de domicilio
    'direccion' => env('LEGAL_DIRECCION', 'Colombia'),

    // Correo para datos personales, quejas y garantías
    'correo' => env('LEGAL_CORREO', 'hola@dauntoque.com'),

    // Fecha desde la que rigen (AAAA-MM-DD)
    'fecha' => env('LEGAL_FECHA', '2026-12-11'),
];
