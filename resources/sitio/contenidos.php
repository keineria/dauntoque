<?php

/**
 * Páginas de contenido del sitio de ventas: ciudades, profesiones y guías (vista sitio.contenido).
 *
 * clave => [
 *   'tipo' => 'ciudad' | 'profesion' | 'guia',
 *   'versiones' => [codigo => ruta dentro de la versión],   // la página solo existe en estas versiones
 *   'es' | 'en' => textos: corto (enlaces), titulo, descripcion, eyebrow, h1, sub,
 *                  secciones [['h', 'p' => [...], 'lista' => [...]]], faq [[pregunta, respuesta]], cierre, fecha (guías)
 * ]
 *
 * Los textos aceptan los mismos datos del país que textos.php: :precio, :pagos, :pais.
 * Reglas de la marca: nada inventado (clientes, cifras, tiempos de entrega); no hablar de renovación
 * más allá de "sin mensualidades"; lo que aún no existe no se promete.
 */

$fecha = '2026-12-04';

return [

    /* ------------------------------------------------------------------ Ciudades (Colombia) */

    'bogota' => [
        'tipo' => 'ciudad',
        'versiones' => ['es-co' => 'tarjeta-nfc-bogota'],
        'es' => [
            'corto' => 'Tarjeta NFC en Bogotá',
            'titulo' => 'Tarjeta de presentación NFC en Bogotá | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC en Bogotá con perfil web, WhatsApp y cobros con :pagos. Envío gratis a Bogotá. Pago único de :precio, sin mensualidades.',
            'eyebrow' => 'Bogotá',
            'h1' => 'Tarjeta de presentación NFC en Bogotá',
            'sub' => 'Para reuniones, ferias y citas en Bogotá: acercas tu tarjeta al celular de tu cliente y en un segundo tiene tu perfil, tu WhatsApp y cómo pagarte.',
            'secciones' => [
                ['h' => 'Hecha para el ritmo de Bogotá', 'p' => [
                    'En Bogotá se cierran negocios en una reunión de veinte minutos, en un café o en un stand de feria. La tarjeta de papel se pierde en el bolsillo y el número que te dictaron queda mal anotado. Con DaUnToque tu cliente acerca su celular a la tarjeta y te guarda en su agenda con foto, cargo y redes, sin instalar nada.',
                    'Funciona igual en una oficina, en una feria de Corferias o en la puerta de tu local: no depende de wifi ni de que la otra persona tenga una aplicación.',
                ]],
                ['h' => 'Qué recibe tu cliente con un toque', 'lista' => [
                    'Tu contacto listo para guardar en la agenda del celular.',
                    'Botón directo a tu WhatsApp, llamada y correo.',
                    'Tus redes, tu portafolio o las fotos de tus trabajos.',
                    'Botones para pagarte con :pagos en el momento.',
                    'Tu ubicación para que llegue a tu oficina o negocio.',
                ]],
                ['h' => 'Tú ves quién te tiene en cuenta', 'p' => [
                    'Desde tu panel ves cuántas personas abrieron tu perfil, cuántas guardaron tu contacto y cuántas te escribieron por WhatsApp. Así sabes si tus contactos de la semana quedaron bien servidos o si debes hacer seguimiento.',
                    'Cambias tus datos cuando quieras sin cambiar la tarjeta: si mañana tienes otro número o un nuevo cargo, lo actualizas desde el celular.',
                ]],
            ],
            'faq' => [
                ['¿Cuánto cuesta el envío a Bogotá?', 'El envío a Bogotá es gratis. Te confirmamos el tiempo de entrega por WhatsApp cuando haces tu pedido.'],
                ['¿Cómo pago mi tarjeta desde Bogotá?', 'En línea con el enlace de pago seguro o por WhatsApp con nuestro equipo. Es un pago único de :precio, sin mensualidades.'],
                ['¿Sirve para equipos de ventas de una empresa?', 'Sí. Cada persona tiene su tarjeta y su perfil, y cada una ve sus propias visitas y contactos. Escríbenos por WhatsApp si necesitas varias.'],
            ],
            'cierre' => 'Tu próxima reunión en Bogotá empieza con un toque.',
        ],
    ],

    'medellin' => [
        'tipo' => 'ciudad',
        'versiones' => ['es-co' => 'tarjeta-nfc-medellin'],
        'es' => [
            'corto' => 'Tarjeta NFC en Medellín',
            'titulo' => 'Tarjeta de presentación NFC en Medellín | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC en Medellín para emprendedores y negocios: perfil web, WhatsApp, agenda y cobros con :pagos. Envío gratis. Pago único de :precio.',
            'eyebrow' => 'Medellín',
            'h1' => 'Tarjeta de presentación NFC en Medellín',
            'sub' => 'Para emprendedores, asesores y negocios de Medellín que quieren que su cliente los guarde antes de despedirse.',
            'secciones' => [
                ['h' => 'Para una ciudad que emprende', 'p' => [
                    'Medellín se mueve con emprendedores, eventos de innovación, ferias en Plaza Mayor y negocios de servicios que viven del voz a voz. En todos esos lugares pasa lo mismo: conoces a alguien, hablan cinco minutos y la oportunidad se pierde si no queda tu contacto bien guardado.',
                    'Con DaUnToque acercas tu tarjeta al celular de la otra persona y se abre tu perfil: tu foto, tu WhatsApp, tus redes y tu portafolio. Te guarda en su agenda con un toque.',
                ]],
                ['h' => 'Ideal para negocios de servicios', 'lista' => [
                    'Barberías, salones y estudios: muestran fotos de sus trabajos y reciben mensajes por WhatsApp.',
                    'Asesores y consultores: comparten su experiencia y cómo contactarlos en un solo enlace.',
                    'Tiendas y emprendimientos: cobran con :pagos desde el perfil.',
                    'Agenda de citas como app adicional: tus clientes eligen día y hora desde tu perfil.',
                ]],
                ['h' => 'Sabes qué pasa después del toque', 'p' => [
                    'Tu panel te muestra visitas, contactos guardados y clics en WhatsApp, llamadas y pagos. Así sabes qué contactos sí respondieron y a quién vale la pena escribirle.',
                ]],
            ],
            'faq' => [
                ['¿Hacen envíos a Medellín y al Valle de Aburrá?', 'Sí, el envío es gratis a toda Colombia. Te confirmamos el tiempo de entrega por WhatsApp cuando haces tu pedido.'],
                ['¿Necesito pagar mensualidad?', 'No. Pagas una sola vez :precio. Solo renuevas al año el servidor de tu perfil.'],
                ['¿Puedo tener un perfil para mi negocio y otro personal?', 'Sí. Tu tarjeta admite dos perfiles y eliges cuál se abre con el toque.'],
            ],
            'cierre' => 'Que en Medellín te guarden con un toque.',
        ],
    ],

    'cali' => [
        'tipo' => 'ciudad',
        'versiones' => ['es-co' => 'tarjeta-nfc-cali'],
        'es' => [
            'corto' => 'Tarjeta NFC en Cali',
            'titulo' => 'Tarjeta de presentación NFC en Cali | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC en Cali con perfil web, WhatsApp, fotos de tus trabajos y cobros con :pagos. Envío gratis. Pago único de :precio, sin mensualidades.',
            'eyebrow' => 'Cali',
            'h1' => 'Tarjeta de presentación NFC en Cali',
            'sub' => 'Para comerciantes, profesionales y negocios de Cali que se presentan en persona y quieren que su contacto no se pierda.',
            'secciones' => [
                ['h' => 'Tu contacto, guardado al primer encuentro', 'p' => [
                    'En Cali los negocios se hacen de frente: en el local, en una feria, en un evento o en la visita a un cliente. La tarjeta de papel termina en la basura y el número dictado queda incompleto. Con DaUnToque tu cliente acerca su celular a tu tarjeta y te guarda en su agenda, con tu foto y tu WhatsApp.',
                ]],
                ['h' => 'Todo lo que tu cliente necesita en un perfil', 'lista' => [
                    'Contacto para guardar, WhatsApp y llamada con un toque.',
                    'Fotos de tus productos o trabajos.',
                    'Cobros con :pagos sin dictar números de cuenta.',
                    'Tu dirección para que llegue a tu negocio.',
                    'Califícame: tus clientes felices te dejan reseña en Google.',
                ]],
                ['h' => 'Actualiza sin imprimir de nuevo', 'p' => [
                    'Cambias tu número, tus fotos o tus precios desde el panel y tu tarjeta sigue funcionando. No vuelves a pagar impresión cada vez que algo cambia.',
                ]],
            ],
            'faq' => [
                ['¿El envío a Cali tiene costo?', 'No, el envío es gratis a toda Colombia. Te confirmamos el tiempo de entrega por WhatsApp cuando haces tu pedido.'],
                ['¿Funciona con cualquier celular?', 'Con iPhone y con los Android que tienen NFC, que son la gran mayoría. Si un celular no tiene NFC, compartes tu enlace por WhatsApp.'],
                ['¿Qué pasa si no me convence?', 'Tienes garantía de 30 días: si tu tarjeta no te convence, te devolvemos el dinero.'],
            ],
            'cierre' => 'En Cali, que tu cliente te guarde con un toque.',
        ],
    ],

    /* ------------------------------------------------------------------ Profesiones */

    'medicos' => [
        'tipo' => 'profesion',
        'versiones' => ['es-co' => 'tarjeta-nfc-para-medicos'],
        'es' => [
            'corto' => 'Para médicos y consultorios',
            'titulo' => 'Tarjeta NFC para médicos y consultorios | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC para médicos, odontólogos y terapeutas: tu paciente guarda tu contacto, agenda su cita y llega a tu consultorio. Pago único de :precio.',
            'eyebrow' => 'Salud',
            'h1' => 'Tarjeta de presentación NFC para médicos y consultorios',
            'sub' => 'Tu paciente acerca su celular a tu tarjeta y tiene tu especialidad, tu WhatsApp de citas y la dirección de tu consultorio.',
            'secciones' => [
                ['h' => 'Menos llamadas perdidas, más citas', 'p' => [
                    'Al final de una consulta, el paciente se lleva una fórmula, una orden y, con suerte, tu tarjeta de papel. Cuando necesita volver, no la encuentra. Con DaUnToque guarda tu contacto en su celular con tu nombre y especialidad, y te escribe por WhatsApp cuando lo necesite.',
                ]],
                ['h' => 'Lo que ve tu paciente', 'lista' => [
                    'Tu nombre, especialidad y una presentación corta.',
                    'WhatsApp de citas y llamada con un toque.',
                    'Dirección del consultorio con el mapa.',
                    'Agenda de citas como app adicional: el paciente elige día y hora desde tu perfil.',
                    'Pago de la consulta con :pagos.',
                ]],
                ['h' => 'Tu reputación, a la vista', 'p' => [
                    'Con Califícame tus pacientes satisfechos te califican y los llevas a dejar su reseña en Google, donde otros pacientes te buscan. Tú eliges qué comentarios se ven en tu perfil.',
                ]],
            ],
            'faq' => [
                ['¿Puedo poner la información de mi secretaria o del consultorio?', 'Sí. Pones el WhatsApp y el teléfono que atiende las citas, aunque no sea el tuyo personal.'],
                ['¿Sirve para odontólogos, psicólogos o fisioterapeutas?', 'Sí. Funciona para cualquier profesional de la salud que atiende pacientes en persona.'],
                ['¿Mis pacientes necesitan una aplicación?', 'No. Acercan el celular y el perfil se abre en el navegador.'],
            ],
            'cierre' => 'Que tu paciente te encuentre cuando te necesite.',
        ],
    ],

    'abogados' => [
        'tipo' => 'profesion',
        'versiones' => ['es-co' => 'tarjeta-nfc-para-abogados', 'es-us' => 'tarjeta-nfc-para-abogados', 'en-us' => 'nfc-business-card-for-lawyers'],
        'es' => [
            'corto' => 'Para abogados',
            'titulo' => 'Tarjeta NFC para abogados y firmas | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC para abogados: tu cliente guarda tu contacto, ve tus áreas de práctica y te escribe por WhatsApp. Pago único de :precio, sin mensualidades.',
            'eyebrow' => 'Abogados',
            'h1' => 'Tarjeta de presentación NFC para abogados',
            'sub' => 'Una presentación sobria que deja tu contacto, tus áreas de práctica y cómo agendar una consulta en el celular de tu cliente.',
            'secciones' => [
                ['h' => 'La confianza empieza en la primera impresión', 'p' => [
                    'Un cliente potencial te conoce en una audiencia, en una reunión o por recomendación, y decide en minutos si te vuelve a llamar. Con DaUnToque guarda tu contacto completo en su agenda y puede revisar tu perfil con calma: tu experiencia, tus áreas de práctica y cómo contactarte.',
                    'El acabado Matte Black es negro mate y sobrio, pensado para quien lidera la mesa.',
                ]],
                ['h' => 'Qué puedes mostrar', 'lista' => [
                    'Tu nombre, firma y áreas de práctica.',
                    'WhatsApp, llamada y correo directos.',
                    'Dirección de tu oficina.',
                    'Enlace a tu LinkedIn o página web.',
                    'Agenda de consultas como app adicional.',
                ]],
                ['h' => 'Sabes quién está interesado', 'p' => [
                    'Tu panel muestra cuántas personas abrieron tu perfil y cuántas guardaron tu contacto o te escribieron. Te ayuda a priorizar el seguimiento de los casos.',
                ]],
            ],
            'faq' => [
                ['¿Puedo tener un perfil personal y otro de la firma?', 'Sí. Tu tarjeta admite dos perfiles y eliges cuál se abre con el toque.'],
                ['¿Puedo cambiar mis datos si cambio de firma?', 'Sí. Actualizas tu perfil desde el panel y la misma tarjeta sigue funcionando.'],
                ['¿Hay mensualidad?', 'No. Pagas una sola vez :precio.'],
            ],
            'cierre' => 'Que tu próximo cliente te guarde antes de salir de la reunión.',
        ],
        'en' => [
            'corto' => 'For lawyers',
            'titulo' => 'NFC business card for lawyers and law firms | DaUnToque',
            'descripcion' => 'NFC business card for attorneys: clients save your contact, see your practice areas and text you on WhatsApp. One-time :precio, no monthly fees.',
            'eyebrow' => 'Lawyers',
            'h1' => 'NFC business card for lawyers',
            'sub' => 'A sober first impression that puts your contact, practice areas and a way to book a consultation on your client\'s phone.',
            'secciones' => [
                ['h' => 'Trust starts with the first impression', 'p' => [
                    'A potential client meets you at court, at a meeting or through a referral, and decides within minutes whether to call you back. With DaUnToque they save your full contact to their phone and can review your profile later: your experience, practice areas and how to reach you.',
                    'The Matte Black finish is understated and solid, made for whoever leads the table.',
                ]],
                ['h' => 'What you can show', 'lista' => [
                    'Your name, firm and practice areas.',
                    'Direct WhatsApp, call and email buttons.',
                    'Your office address.',
                    'Links to your LinkedIn or website.',
                    'Consultation booking as an add-on app.',
                ]],
                ['h' => 'Know who is interested', 'p' => [
                    'Your dashboard shows how many people opened your profile, saved your contact or messaged you, so you know which leads to follow up first.',
                ]],
            ],
            'faq' => [
                ['Can I have a personal profile and a firm profile?', 'Yes. Your card supports two profiles and you choose which one opens on tap.'],
                ['What if I change firms?', 'Update your profile from the dashboard and the same card keeps working.'],
                ['Is there a monthly fee?', 'No. You pay once: :precio.'],
            ],
            'cierre' => 'Get saved before the meeting is over.',
        ],
    ],

    'inmobiliarias' => [
        'tipo' => 'profesion',
        'versiones' => ['es-co' => 'tarjeta-nfc-para-inmobiliarias', 'es-us' => 'tarjeta-nfc-para-agentes-inmobiliarios', 'en-us' => 'nfc-business-card-for-realtors'],
        'es' => [
            'corto' => 'Para agentes inmobiliarios',
            'titulo' => 'Tarjeta NFC para agentes inmobiliarios | DaUnToque',
            'descripcion' => 'Tarjeta de presentación NFC para agentes inmobiliarios: tu cliente guarda tu contacto en la visita y ve tus propiedades y tu WhatsApp. Pago único de :precio.',
            'eyebrow' => 'Bienes raíces',
            'h1' => 'Tarjeta de presentación NFC para agentes inmobiliarios',
            'sub' => 'En cada visita, open house o feria, tu cliente te guarda con un toque y se lleva tus propiedades en el celular.',
            'secciones' => [
                ['h' => 'Cada visita es un contacto que no puedes perder', 'p' => [
                    'Un agente inmobiliario conoce decenas de personas por semana: compradores, vendedores, arrendatarios. Muchos no vuelven a llamar porque no encuentran el número. Con DaUnToque acercas tu tarjeta a su celular y te guarda en su agenda con tu foto y tu WhatsApp.',
                ]],
                ['h' => 'Tu vitrina en el bolsillo de tu cliente', 'lista' => [
                    'Fotos de tus propiedades en el portafolio del perfil.',
                    'Enlaces a tus publicaciones en portales y redes.',
                    'WhatsApp para agendar una visita.',
                    'Agenda de citas como app adicional para que elijan día y hora.',
                    'Califícame para reunir reseñas en Google de clientes satisfechos.',
                ]],
                ['h' => 'Mide qué contactos están calientes', 'p' => [
                    'Tu panel te muestra quién abrió tu perfil, guardó tu contacto o te escribió. Sabes a quién hacerle seguimiento primero.',
                ]],
            ],
            'faq' => [
                ['¿Puedo cambiar las propiedades que muestro?', 'Sí. Cambias las fotos y los enlaces desde tu panel cuando quieras, sin cambiar la tarjeta.'],
                ['¿Sirve para toda una inmobiliaria?', 'Sí. Cada agente tiene su tarjeta y su perfil. Escríbenos por WhatsApp si necesitas varias.'],
                ['¿Cuánto cuesta?', 'Un pago único de :precio, sin mensualidades.'],
            ],
            'cierre' => 'Que tu próximo comprador te guarde en la primera visita.',
        ],
        'en' => [
            'corto' => 'For realtors',
            'titulo' => 'NFC business card for realtors | DaUnToque',
            'descripcion' => 'NFC business card for real estate agents: clients save your contact at the showing and see your listings and WhatsApp. One-time :precio, no monthly fees.',
            'eyebrow' => 'Real estate',
            'h1' => 'NFC business card for realtors',
            'sub' => 'At every showing, open house or expo, clients save you with one tap and take your listings with them.',
            'secciones' => [
                ['h' => 'Every showing is a lead you can\'t lose', 'p' => [
                    'Real estate agents meet dozens of people a week: buyers, sellers, renters. Many never call back because they lost the number. With DaUnToque you hold your card to their phone and they save you to their contacts with your photo and WhatsApp.',
                ]],
                ['h' => 'Your storefront in your client\'s pocket', 'lista' => [
                    'Listing photos in your profile portfolio.',
                    'Links to your listings on portals and social media.',
                    'WhatsApp to schedule a showing.',
                    'Appointment booking as an add-on app.',
                    'Client reviews: happy clients rate you and you invite them to review you on Google.',
                ]],
                ['h' => 'See which leads are warm', 'p' => [
                    'Your dashboard shows who opened your profile, saved your contact or messaged you, so you know who to follow up with first.',
                ]],
            ],
            'faq' => [
                ['Can I change the listings I show?', 'Yes. Update photos and links from your dashboard anytime, without a new card.'],
                ['Does it work for a whole brokerage?', 'Yes. Each agent gets their own card and profile. Message us on WhatsApp for team orders.'],
                ['How much is it?', 'A one-time payment of :precio, no monthly fees.'],
            ],
            'cierre' => 'Get saved at the very first showing.',
        ],
    ],

    'belleza' => [
        'tipo' => 'profesion',
        'versiones' => ['es-co' => 'tarjeta-nfc-para-salones-de-belleza', 'es-us' => 'tarjeta-nfc-para-salones-de-belleza', 'en-us' => 'nfc-business-card-for-beauty-salons'],
        'es' => [
            'corto' => 'Para salones de belleza y barberías',
            'titulo' => 'Tarjeta NFC para salones de belleza y barberías | DaUnToque',
            'descripcion' => 'Tarjeta NFC para salones de uñas, peluquerías y barberías: tus clientas ven tus trabajos, te escriben por WhatsApp y agendan su turno. Pago único de :precio.',
            'eyebrow' => 'Belleza',
            'h1' => 'Tarjeta NFC para salones de belleza, uñas y barberías',
            'sub' => 'Tus clientas acercan el celular y ven tus mejores trabajos, te guardan y te escriben para su próximo turno.',
            'secciones' => [
                ['h' => 'Tu trabajo se vende solo cuando lo ven', 'p' => [
                    'En belleza la decisión entra por los ojos. Con DaUnToque tu perfil muestra las fotos de tus diseños de uñas, cortes o peinados, y tu clienta te guarda en su agenda con un toque. Cuando quiera volver, te encuentra en segundos.',
                ]],
                ['h' => 'Pensado para negocios de citas', 'lista' => [
                    'Galería con fotos de tus trabajos.',
                    'WhatsApp para pedir turno con un toque.',
                    'Agenda de citas como app adicional: eligen día y hora desde tu perfil.',
                    'Cobros con :pagos sin dictar números.',
                    'Califícame: tus clientas felices te dejan reseña en Google.',
                ]],
                ['h' => 'Pon la tarjeta en el mostrador', 'p' => [
                    'Además de llevarla contigo, puedes dejar la tarjeta en la recepción o en el espejo: cada clienta que acerca su celular se lleva tu contacto y tus redes.',
                ]],
            ],
            'faq' => [
                ['¿Puedo cambiar las fotos cuando tenga trabajos nuevos?', 'Sí. Subes fotos nuevas desde tu panel cuando quieras.'],
                ['¿Mis clientas necesitan una aplicación?', 'No. Acercan el celular y tu perfil se abre en el navegador.'],
                ['¿Cuánto cuesta?', 'Un pago único de :precio, sin mensualidades, con garantía de 30 días.'],
            ],
            'cierre' => 'Que tu agenda se llene con un toque.',
        ],
        'en' => [
            'corto' => 'For beauty salons and barbers',
            'titulo' => 'NFC business card for beauty salons and barbers | DaUnToque',
            'descripcion' => 'NFC card for nail salons, hair salons and barbershops: clients see your work, text you on WhatsApp and book their next visit. One-time :precio.',
            'eyebrow' => 'Beauty',
            'h1' => 'NFC business card for beauty salons, nail techs and barbers',
            'sub' => 'Clients tap their phone and see your best work, save your contact and message you for their next appointment.',
            'secciones' => [
                ['h' => 'Your work sells itself when people see it', 'p' => [
                    'In beauty, people decide with their eyes. Your DaUnToque profile shows photos of your nail designs, cuts or styles, and clients save you with one tap. When they want to come back, they find you in seconds.',
                ]],
                ['h' => 'Built for appointment-based businesses', 'lista' => [
                    'Gallery with photos of your work.',
                    'One-tap WhatsApp to request an appointment.',
                    'Appointment booking as an add-on app: clients pick a day and time from your profile.',
                    'Get paid with :pagos without reading out account numbers.',
                    'Client reviews: happy clients rate you and you invite them to review you on Google.',
                ]],
                ['h' => 'Leave it at the front desk', 'p' => [
                    'Besides carrying it, you can keep the card at the front desk or by the mirror: every client who taps it leaves with your contact and social media.',
                ]],
            ],
            'faq' => [
                ['Can I change the photos when I have new work?', 'Yes. Upload new photos from your dashboard anytime.'],
                ['Do my clients need an app?', 'No. They tap their phone and your profile opens in the browser.'],
                ['How much is it?', 'A one-time payment of :precio, no monthly fees, with a 30-day guarantee.'],
            ],
            'cierre' => 'Fill your book with one tap.',
        ],
    ],

    'contratistas' => [
        'tipo' => 'profesion',
        'versiones' => ['es-us' => 'tarjeta-nfc-para-contratistas', 'en-us' => 'nfc-business-card-for-contractors'],
        'es' => [
            'corto' => 'Para contratistas',
            'titulo' => 'Tarjeta NFC para contratistas y construcción | DaUnToque',
            'descripcion' => 'Tarjeta NFC para contratistas, remodelación, transporte y servicios: tu cliente ve tus trabajos, te guarda y te paga con :pagos. Pago único de :precio.',
            'eyebrow' => 'Contratistas',
            'h1' => 'Tarjeta de presentación NFC para contratistas',
            'sub' => 'Para construcción, remodelación, pintura, jardinería, transporte y servicios: tu cliente te guarda en la obra y ve tus trabajos anteriores.',
            'secciones' => [
                ['h' => 'Consigue el próximo trabajo desde la obra', 'p' => [
                    'Los vecinos se acercan a preguntar mientras trabajas. Con DaUnToque acercas tu tarjeta a su celular y se llevan tu contacto, las fotos de tus trabajos y tu WhatsApp. No hace falta buscar un papel ni dictar el número.',
                ]],
                ['h' => 'Lo que ve tu cliente', 'lista' => [
                    'Fotos de antes y después de tus proyectos.',
                    'Tus servicios y la zona donde trabajas.',
                    'WhatsApp para pedir una cotización.',
                    'Pagos con :pagos.',
                    'Califícame: tus clientes satisfechos te dejan reseña en Google.',
                ]],
                ['h' => 'En español o en inglés', 'p' => [
                    'Escribes tu presentación y tus servicios en el idioma de tus clientes, para que te entiendan desde el primer toque.',
                ]],
            ],
            'faq' => [
                ['¿Se daña con el trabajo en la obra?', 'La tarjeta es resistente y el chip va por dentro. Igual te recomendamos guardarla en la billetera o el estuche.'],
                ['¿Puedo cambiar las fotos de mis trabajos?', 'Sí, desde tu panel cuando quieras.'],
                ['¿Cuánto cuesta?', 'Un pago único de :precio, sin mensualidades.'],
            ],
            'cierre' => 'Que tu próximo trabajo empiece con un toque.',
        ],
        'en' => [
            'corto' => 'For contractors',
            'titulo' => 'NFC business card for contractors | DaUnToque',
            'descripcion' => 'NFC business card for contractors, remodeling, trucking and home services: clients see your work, save you and pay with :pagos. One-time :precio.',
            'eyebrow' => 'Contractors',
            'h1' => 'NFC business card for contractors',
            'sub' => 'For construction, remodeling, painting, landscaping, trucking and home services: clients save you on site and see your past work.',
            'secciones' => [
                ['h' => 'Land the next job from the job site', 'p' => [
                    'Neighbors walk up and ask while you work. With DaUnToque you hold your card to their phone and they leave with your contact, photos of your work and your WhatsApp. No paper, no reading out your number.',
                ]],
                ['h' => 'What your client sees', 'lista' => [
                    'Before-and-after photos of your projects.',
                    'Your services and the area you cover.',
                    'WhatsApp to request a quote.',
                    'Payments with :pagos.',
                    'Client reviews: happy clients rate you and you invite them to review you on Google.',
                ]],
                ['h' => 'In English or Spanish', 'p' => [
                    'Write your bio and services in your clients\' language, so they understand you from the first tap.',
                ]],
            ],
            'faq' => [
                ['Will it survive the job site?', 'The card is sturdy and the chip is sealed inside. We still recommend keeping it in your wallet or case.'],
                ['Can I change my project photos?', 'Yes, from your dashboard anytime.'],
                ['How much is it?', 'A one-time payment of :precio, no monthly fees.'],
            ],
            'cierre' => 'Start your next job with one tap.',
        ],
    ],

    /* ------------------------------------------------------------------ Guías */

    'que-es-nfc' => [
        'tipo' => 'guia',
        'versiones' => ['es-co' => 'guias/que-es-una-tarjeta-nfc', 'es-us' => 'guias/que-es-una-tarjeta-nfc', 'en-us' => 'guides/what-is-an-nfc-business-card'],
        'es' => [
            'corto' => '¿Qué es una tarjeta NFC?',
            'titulo' => '¿Qué es una tarjeta de presentación NFC y cómo funciona?',
            'descripcion' => 'Qué es una tarjeta de presentación NFC, cómo funciona el chip, qué ve tu cliente al acercar el celular y por qué no necesita ninguna aplicación.',
            'eyebrow' => 'Guía',
            'h1' => '¿Qué es una tarjeta de presentación NFC y cómo funciona?',
            'sub' => 'La explicación sencilla: qué hace el chip, qué ve tu cliente y qué necesitas para empezar.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'La idea en una frase', 'p' => [
                    'Una tarjeta de presentación NFC es una tarjeta física con un chip por dentro. Cuando la acercas a un celular, el celular abre un enlace: tu perfil digital con tu contacto, tu WhatsApp, tus redes y lo que quieras mostrar.',
                ]],
                ['h' => '¿Qué es NFC?', 'p' => [
                    'NFC significa comunicación de campo cercano (Near Field Communication). Es la misma tecnología que usas para pagar acercando la tarjeta del banco o el celular. Solo funciona a pocos centímetros, por eso nadie puede leer tu tarjeta a distancia.',
                    'El chip no tiene batería: toma la energía del celular que se acerca. Por eso no se descarga ni hay que cargarlo.',
                ]],
                ['h' => 'Qué pasa cuando tu cliente acerca el celular', 'lista' => [
                    'El celular detecta el chip y muestra un aviso para abrir tu perfil.',
                    'Tu perfil se abre en el navegador, sin instalar ninguna aplicación.',
                    'Tu cliente guarda tu contacto con un toque, con foto, cargo y redes.',
                    'Puede escribirte por WhatsApp, llamarte o pagarte con :pagos desde ahí mismo.',
                ]],
                ['h' => '¿Y si cambian mis datos?', 'p' => [
                    'El chip guarda solo el enlace a tu perfil, no tus datos. Por eso cambias tu número, tu foto o tus redes desde tu panel y la tarjeta sigue funcionando sin regrabarla.',
                ]],
                ['h' => 'Qué necesitas para empezar', 'p' => [
                    'Solo la tarjeta y un correo para crear tu perfil. Con DaUnToque activas tu tarjeta con un código, llenas tu perfil desde el celular y listo. Es un pago único de :precio, sin mensualidades.',
                ]],
            ],
            'faq' => [
                ['¿La otra persona necesita una aplicación?', 'No. Los iPhone y los Android con NFC abren el perfil en el navegador.'],
                ['¿Pueden robarme datos con el chip?', 'El chip solo guarda un enlace público a tu perfil, el mismo que compartirías por WhatsApp. No guarda datos bancarios ni contraseñas.'],
                ['¿Cuánto dura el chip?', 'El chip no tiene batería ni partes que se gasten con el uso normal.'],
            ],
            'cierre' => 'Pruébala tú mismo: tu próximo contacto con un toque.',
        ],
        'en' => [
            'corto' => 'What is an NFC business card?',
            'titulo' => 'What is an NFC business card and how does it work?',
            'descripcion' => 'What an NFC business card is, how the chip works, what your client sees when they tap their phone and why no app is needed.',
            'eyebrow' => 'Guide',
            'h1' => 'What is an NFC business card and how does it work?',
            'sub' => 'The simple explanation: what the chip does, what your client sees and what you need to get started.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'The idea in one sentence', 'p' => [
                    'An NFC business card is a physical card with a chip inside. When you hold it to a phone, the phone opens a link: your digital profile with your contact info, WhatsApp, social media and anything else you want to show.',
                ]],
                ['h' => 'What is NFC?', 'p' => [
                    'NFC stands for Near Field Communication. It\'s the same technology you use for tap-to-pay with your bank card or phone. It only works within a few centimeters, so nobody can read your card from across the room.',
                    'The chip has no battery: it draws power from the phone that taps it. It never runs out and never needs charging.',
                ]],
                ['h' => 'What happens when your client taps', 'lista' => [
                    'The phone detects the chip and shows a prompt to open your profile.',
                    'Your profile opens in the browser, no app install needed.',
                    'Your client saves your contact with one tap, with photo, title and social links.',
                    'They can text you on WhatsApp, call you or pay you with :pagos right there.',
                ]],
                ['h' => 'What if my details change?', 'p' => [
                    'The chip stores only the link to your profile, not your data. Change your number, photo or links from your dashboard and the card keeps working without rewriting it.',
                ]],
                ['h' => 'What you need to get started', 'p' => [
                    'Just the card and an email to create your profile. With DaUnToque you activate your card with a code, fill in your profile from your phone and you\'re done. One-time :precio, no monthly fees.',
                ]],
            ],
            'faq' => [
                ['Does the other person need an app?', 'No. iPhones and NFC-enabled Android phones open the profile in the browser.'],
                ['Can someone steal my data through the chip?', 'The chip only holds a public link to your profile, the same one you would share by text. No bank details or passwords.'],
                ['How long does the chip last?', 'The chip has no battery and no parts that wear out with normal use.'],
            ],
            'cierre' => 'Try it yourself: your next contact, one tap away.',
        ],
    ],

    'nfc-vs-papel' => [
        'tipo' => 'guia',
        'versiones' => ['es-co' => 'guias/tarjeta-nfc-vs-tarjeta-de-papel', 'es-us' => 'guias/tarjeta-nfc-vs-tarjeta-de-papel', 'en-us' => 'guides/nfc-vs-paper-business-cards'],
        'es' => [
            'corto' => 'Tarjeta NFC vs. tarjeta de papel',
            'titulo' => 'Tarjeta NFC vs. tarjeta de papel: cuál conviene más',
            'descripcion' => 'Comparamos la tarjeta de presentación NFC con la de papel y el código QR: qué pasa con tu contacto, cuánto cuesta en el tiempo y cuál te trae más clientes.',
            'eyebrow' => 'Guía',
            'h1' => 'Tarjeta NFC vs. tarjeta de papel: ¿cuál te conviene?',
            'sub' => 'No es solo moda: es lo que pasa con tu contacto después de que te despides.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'El problema de la tarjeta de papel', 'p' => [
                    'La tarjeta de papel cumple su función en el momento, pero después depende de que la otra persona la guarde, la encuentre y copie tus datos a mano. La mayoría termina en un cajón o en la basura.',
                    'Además, cuando cambias de número, de cargo o de dirección, tienes que imprimir de nuevo todo el paquete.',
                ]],
                ['h' => 'Qué cambia con una tarjeta NFC', 'lista' => [
                    'Tu cliente te guarda en su agenda en el momento, con un toque.',
                    'Ve tu foto, tus trabajos y tus redes, no solo un número.',
                    'Te escribe por WhatsApp o te paga con :pagos desde tu perfil.',
                    'Cambias tus datos cuando quieras, sin imprimir otra vez.',
                    'Ves cuántas personas abrieron tu perfil y guardaron tu contacto.',
                ]],
                ['h' => '¿Y el código QR?', 'p' => [
                    'El código QR también abre un enlace, pero la otra persona tiene que abrir la cámara, enfocar y esperar. Con NFC solo acerca el celular. Un perfil NFC bien hecho igual puede compartirse por enlace o QR con quien no tenga NFC, así que no pierdes a nadie.',
                ]],
                ['h' => 'La cuenta en el tiempo', 'p' => [
                    'Un paquete de tarjetas de papel se reimprime cada vez que algo cambia y se gasta a medida que lo entregas. Una tarjeta NFC se compra una vez y sirve con cada persona que conoces. Con DaUnToque es un pago único de :precio, sin mensualidades.',
                ]],
            ],
            'faq' => [
                ['¿Debo dejar de usar tarjetas de papel?', 'No es obligatorio. Muchos usan la NFC con clientes importantes y en reuniones, y la de papel solo como respaldo.'],
                ['¿Le doy la tarjeta NFC a cada persona?', 'No. La tarjeta es tuya: la acercas al celular de la otra persona y te la guardas otra vez.'],
                ['¿Qué pasa si el otro celular no tiene NFC?', 'Le compartes tu enlace por WhatsApp o redes y ve el mismo perfil.'],
            ],
            'cierre' => 'Deja de repartir papel. Empieza a guardar contactos.',
        ],
        'en' => [
            'corto' => 'NFC vs. paper business cards',
            'titulo' => 'NFC vs. paper business cards: which one is better?',
            'descripcion' => 'We compare NFC business cards with paper cards and QR codes: what happens to your contact, what it costs over time and which one brings more clients.',
            'eyebrow' => 'Guide',
            'h1' => 'NFC vs. paper business cards: which one is right for you?',
            'sub' => 'It\'s not just a trend: it\'s about what happens to your contact after you say goodbye.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'The problem with paper', 'p' => [
                    'A paper card works in the moment, but afterwards it depends on the other person keeping it, finding it and typing your details by hand. Most end up in a drawer or the trash.',
                    'And every time you change your number, title or address, you have to reprint the whole box.',
                ]],
                ['h' => 'What changes with an NFC card', 'lista' => [
                    'Your client saves you to their contacts on the spot, with one tap.',
                    'They see your photo, your work and your social media, not just a number.',
                    'They text you on WhatsApp or pay you with :pagos from your profile.',
                    'You update your details anytime, no reprinting.',
                    'You see how many people opened your profile and saved your contact.',
                ]],
                ['h' => 'What about QR codes?', 'p' => [
                    'A QR code also opens a link, but the other person has to open the camera, focus and wait. With NFC they just tap. A good NFC profile can still be shared by link or QR with anyone whose phone lacks NFC, so you don\'t lose anyone.',
                ]],
                ['h' => 'The math over time', 'p' => [
                    'A box of paper cards gets reprinted every time something changes and runs out as you hand them out. An NFC card is bought once and works with everyone you meet. With DaUnToque it\'s a one-time :precio, no monthly fees.',
                ]],
            ],
            'faq' => [
                ['Should I stop using paper cards?', 'You don\'t have to. Many people use NFC for key clients and meetings and keep paper only as a backup.'],
                ['Do I give the NFC card away?', 'No. The card is yours: you tap it on the other person\'s phone and put it back in your wallet.'],
                ['What if their phone has no NFC?', 'Share your link by WhatsApp or social media and they see the same profile.'],
            ],
            'cierre' => 'Stop handing out paper. Start getting saved.',
        ],
    ],

    'compatibilidad' => [
        'tipo' => 'guia',
        'versiones' => ['es-co' => 'guias/tarjeta-nfc-iphone-android', 'es-us' => 'guias/tarjeta-nfc-iphone-android', 'en-us' => 'guides/nfc-business-card-iphone-android'],
        'es' => [
            'corto' => 'Tarjeta NFC en iPhone y Android',
            'titulo' => 'Tarjeta NFC en iPhone y Android: cómo leerla paso a paso',
            'descripcion' => 'Cómo leer una tarjeta de presentación NFC con iPhone y con Android: dónde está la antena, cómo activar NFC y qué hacer si el celular no la detecta.',
            'eyebrow' => 'Guía',
            'h1' => 'Cómo leer una tarjeta NFC con iPhone y con Android',
            'sub' => 'Dónde acercar la tarjeta en cada celular y qué hacer si no la detecta a la primera.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'En iPhone', 'p' => [
                    'Los iPhone XR, XS y posteriores leen la tarjeta solo con acercarla a la parte de arriba del teléfono, con la pantalla encendida y desbloqueada. Aparece un aviso arriba: al tocarlo, se abre el perfil.',
                    'En modelos anteriores (iPhone 7 a iPhone X) se abre el lector NFC desde el Centro de control y luego se acerca la tarjeta.',
                ]],
                ['h' => 'En Android', 'p' => [
                    'La mayoría de los Android de gama media y alta tienen NFC. La antena suele estar en el centro de la parte de atrás. Si no reacciona, revisa que NFC esté activado en Ajustes, en Conexiones o Dispositivos conectados.',
                ]],
                ['h' => 'Si no la detecta a la primera', 'lista' => [
                    'Desbloquea el celular y deja la pantalla encendida.',
                    'Quita fundas gruesas o con metal, o que tengan tarjetas adentro.',
                    'Mueve la tarjeta despacio por la zona de la antena y espera un segundo.',
                    'En Android, activa NFC en los ajustes.',
                    'Si el celular no tiene NFC, comparte tu enlace por WhatsApp.',
                ]],
            ],
            'faq' => [
                ['¿Necesito activar algo en iPhone?', 'En iPhone XR y posteriores no: la lectura está siempre activa con la pantalla encendida.'],
                ['¿Funciona con el celular bloqueado?', 'Debe estar con la pantalla encendida; en la mayoría de equipos, también desbloqueado.'],
                ['¿Puedo leerla con un celular sin NFC?', 'No con el chip, pero puedes compartir el mismo perfil por enlace.'],
            ],
            'cierre' => 'Funciona con los celulares de tus clientes. Pídela hoy.',
        ],
        'en' => [
            'corto' => 'NFC cards on iPhone and Android',
            'titulo' => 'NFC business cards on iPhone and Android: how to tap',
            'descripcion' => 'How to read an NFC business card with an iPhone or Android phone: where the antenna is, how to turn on NFC and what to do if the phone doesn\'t detect it.',
            'eyebrow' => 'Guide',
            'h1' => 'How to read an NFC card with iPhone and Android',
            'sub' => 'Where to hold the card on each phone and what to do if it doesn\'t pick it up the first time.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => 'On iPhone', 'p' => [
                    'iPhone XR, XS and newer read the card just by holding it near the top of the phone, with the screen on and unlocked. A banner appears at the top: tap it and the profile opens.',
                    'On older models (iPhone 7 to iPhone X), open the NFC reader from Control Center, then hold the card near the phone.',
                ]],
                ['h' => 'On Android', 'p' => [
                    'Most mid-range and high-end Android phones have NFC. The antenna is usually in the middle of the back. If nothing happens, make sure NFC is turned on in Settings, under Connections or Connected devices.',
                ]],
                ['h' => 'If it doesn\'t detect the card', 'lista' => [
                    'Unlock the phone and keep the screen on.',
                    'Remove thick cases, metal cases or cases with cards inside.',
                    'Slowly move the card around the antenna area and wait a second.',
                    'On Android, turn on NFC in settings.',
                    'If the phone has no NFC, share your link by WhatsApp.',
                ]],
            ],
            'faq' => [
                ['Do I need to turn anything on in iPhone?', 'Not on iPhone XR and newer: reading is always on while the screen is on.'],
                ['Does it work with a locked phone?', 'The screen must be on; on most phones it must also be unlocked.'],
                ['Can a phone without NFC read it?', 'Not through the chip, but you can share the same profile by link.'],
            ],
            'cierre' => 'Works with your clients\' phones. Get yours today.',
        ],
    ],

    'como-elegir' => [
        'tipo' => 'guia',
        'versiones' => ['es-co' => 'guias/como-elegir-tarjeta-nfc', 'es-us' => 'guias/como-elegir-tarjeta-nfc', 'en-us' => 'guides/how-to-choose-an-nfc-business-card'],
        'es' => [
            'corto' => 'Cómo elegir tu tarjeta NFC',
            'titulo' => 'Cómo elegir una tarjeta de presentación NFC en :pais',
            'descripcion' => 'Qué revisar antes de comprar una tarjeta de presentación NFC: mensualidades, edición del perfil, analíticas, pagos, agenda, garantía y soporte.',
            'eyebrow' => 'Guía',
            'h1' => 'Cómo elegir una tarjeta de presentación NFC',
            'sub' => 'Las tarjetas se parecen por fuera. Lo que cambia es lo que pasa cuando tu cliente acerca el celular.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => '1. Mira el costo total, no solo el precio', 'p' => [
                    'Algunas tarjetas son baratas pero cobran mensualidad por el perfil, o cobran aparte por cambiar el diseño. Pregunta cuánto pagas el primer año y los siguientes. En DaUnToque pagas una vez :precio, sin mensualidades.',
                ]],
                ['h' => '2. Que puedas editar tu perfil tú mismo', 'p' => [
                    'Tu número, tu cargo y tus fotos van a cambiar. Elige una tarjeta en la que cambies todo desde tu celular, sin pedir permiso ni pagar de nuevo.',
                ]],
                ['h' => '3. Que te diga quién te guardó', 'p' => [
                    'Una tarjeta que no mide nada es otra tarjeta de papel. Busca analíticas: visitas, contactos guardados, clics en WhatsApp y en pagos. Así sabes si tus contactos quedaron bien servidos.',
                ]],
                ['h' => '4. Que trabaje para tu negocio', 'lista' => [
                    'Botón para guardar contacto con foto y cargo.',
                    'WhatsApp, llamada y correo con un toque.',
                    'Cobros con :pagos.',
                    'Galería con tus trabajos o productos.',
                    'Agenda de citas y reseñas para negocios de servicios.',
                    'Dos perfiles en la misma tarjeta (trabajo y personal).',
                ]],
                ['h' => '5. Garantía y soporte de verdad', 'p' => [
                    'Pregunta qué pasa si no te convence y cómo te ayudan si algo falla. DaUnToque tiene garantía de 30 días y soporte por WhatsApp.',
                ]],
            ],
            'faq' => [
                ['¿Qué chip debe tener?', 'Un chip NFC tipo NTAG, como el NTAG215 que usa DaUnToque, funciona con iPhone y Android sin aplicaciones.'],
                ['¿Metal, PVC o transparente?', 'El material cambia la apariencia, no la función. Elige el acabado que va con tu marca.'],
                ['¿Necesito comprar una por cada empleado?', 'Sí, cada persona necesita su tarjeta y su perfil para que sus contactos y analíticas sean suyos.'],
            ],
            'cierre' => 'Una tarjeta que trabaja después del toque.',
        ],
        'en' => [
            'corto' => 'How to choose an NFC card',
            'titulo' => 'How to choose an NFC business card in :pais',
            'descripcion' => 'What to check before buying an NFC business card: monthly fees, profile editing, analytics, payments, booking, guarantee and support.',
            'eyebrow' => 'Guide',
            'h1' => 'How to choose an NFC business card',
            'sub' => 'Cards look alike on the outside. What matters is what happens when your client taps.',
            'fecha' => $fecha,
            'secciones' => [
                ['h' => '1. Look at the total cost, not just the price', 'p' => [
                    'Some cards are cheap but charge a monthly fee for the profile, or extra to change the design. Ask what you pay in year one and after. With DaUnToque you pay once, :precio, no monthly fees.',
                ]],
                ['h' => '2. Edit your profile yourself', 'p' => [
                    'Your number, title and photos will change. Choose a card where you update everything from your phone, without asking anyone or paying again.',
                ]],
                ['h' => '3. Know who saved you', 'p' => [
                    'A card that measures nothing is just another paper card. Look for analytics: visits, saved contacts, WhatsApp and payment clicks, so you know whether your contacts were well served.',
                ]],
                ['h' => '4. Make it work for your business', 'lista' => [
                    'Save-contact button with photo and title.',
                    'One-tap WhatsApp, call and email.',
                    'Payments with :pagos.',
                    'Gallery of your work or products.',
                    'Appointment booking and reviews for service businesses.',
                    'Two profiles on the same card (work and personal).',
                ]],
                ['h' => '5. A real guarantee and support', 'p' => [
                    'Ask what happens if you\'re not happy and how they help if something fails. DaUnToque has a 30-day guarantee and WhatsApp support.',
                ]],
            ],
            'faq' => [
                ['Which chip should it have?', 'An NTAG-type NFC chip, like the NTAG215 DaUnToque uses, works with iPhone and Android without apps.'],
                ['Metal, PVC or clear?', 'The material changes the look, not the function. Pick the finish that fits your brand.'],
                ['Do I need one per employee?', 'Yes, each person needs their own card and profile so their contacts and analytics are theirs.'],
            ],
            'cierre' => 'A card that keeps working after the tap.',
        ],
    ],
];
