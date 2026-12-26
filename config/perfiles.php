<?php

// Reglas de negocio de los perfiles, en un solo lugar.
return [
    // Dirección pública de los perfiles: la que abre la tarjeta y la que se comparte (dauntoque.com/keiner).
    // En dauntoque.com, el portal.php que crea sitio:generar trae del portal toda ruta que no sea del sitio de ventas.
    'url_publica' => rtrim(env('PERFIL_URL_PUBLICA') ?: env('APP_URL', 'http://localhost'), '/'),

    // Quién puede reenviar la IP real del visitante (X-Forwarded-For): portal.php llega desde este mismo servidor
    'proxies' => array_values(array_filter(array_map('trim', explode(',', env('PROXIES_CONFIABLES', '127.0.0.1,::1'))))),

    // Perfiles incluidos con la tarjeta
    'limite' => 2,

    // Paquetes de perfiles adicionales: total de perfiles => precio por país (decidido por Keiner, 2026-12-24, en dólares;
    // los pesos salen de una TRM cercana a $3.185). Los usa App\Services\PaquetesPerfiles
    'paquetes' => [
        3 => ['CO' => 15900, 'US' => 4.99],
        5 => ['CO' => 24900, 'US' => 7.99],
    ],

    // Días que dura cada paquete; null = un solo pago, sin vencimiento
    'paquete_dias' => 365,

    // Nicknames que chocan con rutas o archivos del portal (nuevo = sitio de ventas de prueba, ver sitio:generar)
    'reservados' => [
        'login', 'register', 'logout', 'dashboard', 'editor', 'activar', 'perfil', 'admin', 'api', 'password',
        'forgot-password', 'reset-password', 'verify-email', 'confirm-password', 'email', 'up',
        'configuracion', 'analiticas', 'nuevo', 'build', 'uploads', 'storage', 'renovar', 'webhooks', 'pagos', 'comprar', 'pedido',
        'agenda', 'cita', 'mis-citas', 'b', 'dos-pasos', 'ayuda', 'soporte', 'privacidad', 'terminos', 'privacy', 'terms',
        'robots.txt', 'sitemap.xml', 'sitemap-perfiles.xml', 'favicon.ico', 'index.php',
        // Carpetas y archivos del sitio de ventas en dauntoque.com (ver sitio:generar)
        'es-co', 'es-us', 'en-us', 'media', 'sitio.css', 'sitio.js', 'nueva.css', 'nueva.js', 'compras-recientes.json', 'index.html', '.htaccess', '.well-known',
    ],

    // Perfiles de prueba que nunca deben salir en Google (sin mayúsculas). Se suman los de PERFILES_NO_INDEXAR (separados por coma).
    'no_indexar' => array_values(array_unique(array_filter(array_map(fn ($n) => strtolower(trim($n)), array_merge(
        ['prueba', '545454', 'celeste', 'nina', 'salma'],
        explode(',', (string) env('PERFILES_NO_INDEXAR', ''))
    ))))),

    // Tipos de perfil que elige el editor (paso 2)
    'tipos' => ['corporativo', 'empresa', 'hobbies'],
];
