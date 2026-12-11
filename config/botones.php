<?php

// App adicional "Botón enlace personalizado": botones con el nombre y el enlace que quiera el dueño, cada uno con
// su dirección corta propia (dauntoque.com/b/CODIGO) que cuenta los clics antes de redirigir.
return [
    // Gratis (decisión por defecto, 2026-12-10). Si se le pone precio: bajar a 365 y poner precio_renovacion
    'dias_vigencia' => 36500,
    'precio_renovacion' => null,

    // Cuántos botones puede tener cada dueño
    'maximo' => 5,

    // Largo del código de la dirección corta
    'largo_codigo' => 7,

    // Segundos en los que un mismo visitante tocando el mismo botón cuenta como un solo clic
    'segundos_repetido' => 30,

    // Días que muestra la gráfica del panel
    'dias_grafica' => 30,

    // Visitas que no son personas: robots y las vistas previas de WhatsApp, Telegram, Facebook, etc.
    'robots' => '/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegram|preview|embedly|pinterest|vkshare|skype|discord|headless|lighthouse|curl|wget|python|http-client|go-http/i',
];
