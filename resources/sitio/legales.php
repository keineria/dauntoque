<?php

/**
 * Política de privacidad y términos y condiciones del sitio de ventas, por versión (vista sitio.legal).
 *
 * codigo de versión => ['privacidad' => textos, 'terminos' => textos]
 * textos: corto, titulo, descripcion, h1, sub, secciones [['h', 'p' => [...], 'lista' => [...]]]
 *
 * Datos que se reemplazan al generar el sitio (config/legal.php y datos del país):
 * :responsable (nombre legal), :documento (", identificado con NIT …" o vacío), :direccion, :correo,
 * :whatsapp, :precio (tarjeta), :renovacion (renovación anual), :gracia (días de gracia), :pais, :fecha.
 */

$colombia = [
    'privacidad' => [
        'corto' => 'Política de privacidad',
        'titulo' => 'Política de privacidad y tratamiento de datos | DaUnToque',
        'descripcion' => 'Cómo DaUnToque recoge, usa y protege tus datos personales en Colombia, conforme a la Ley 1581 de 2012. Tus derechos y cómo ejercerlos.',
        'h1' => 'Política de privacidad y tratamiento de datos personales',
        'sub' => 'Esta política explica qué datos recogemos cuando compras una tarjeta DaUnToque, creas tu perfil o visitas nuestro sitio, para qué los usamos y cómo puedes conocerlos, corregirlos o pedir que los borremos.',
        'secciones' => [
            ['h' => '1. Responsable del tratamiento', 'p' => [
                'El responsable del tratamiento de tus datos es :responsable:documento, con domicilio en :direccion, que opera la marca DaUnToque y el sitio dauntoque.com.',
                'Contacto para temas de datos personales: :correo o WhatsApp :whatsapp.',
                'Esta política cumple la Ley 1581 de 2012, el Decreto 1377 de 2013 (compilado en el Decreto 1074 de 2015) y las demás normas colombianas de protección de datos.',
            ]],
            ['h' => '2. Qué datos recogemos', 'lista' => [
                'Datos de compra: nombre, número de documento, correo, celular, dirección, ciudad y departamento de envío, y el nombre que quieres en la tarjeta.',
                'Datos de tu cuenta y tu perfil: nombre, correo, contraseña (guardada cifrada), foto, profesión, descripción, redes sociales, medios de pago que decides mostrar y el resto de contenido que publicas.',
                'Datos de uso de tu perfil: cuántas veces lo abren, desde qué tipo de dispositivo, de qué página o campaña vienen y qué botones tocan. Con esto armamos tus analíticas.',
                'Datos de las apps adicionales que actives: por ejemplo, las citas que te pidan (nombre, correo y celular de quien agenda) o las calificaciones que te dejen.',
                'Datos de navegación en dauntoque.com: cookies propias que recuerdan de qué anuncio o enlace llegaste (hasta 30 días) y, si están activas, las etiquetas de medición de Meta, Google, TikTok y Microsoft Clarity.',
                'Mensajes que nos envías por correo, WhatsApp o el chat de ayuda.',
            ]],
            ['h' => '3. Para qué usamos tus datos', 'lista' => [
                'Procesar tu compra, emitir el comprobante, enviarte la tarjeta y entregarte tu código de activación.',
                'Crear y mantener tu cuenta, publicar tu perfil y mostrarte tus analíticas.',
                'Avisarte del estado de tu pedido, del servicio de tu perfil y de su renovación.',
                'Darte soporte y responder tus solicitudes.',
                'Medir y mejorar nuestro sitio y nuestras campañas de publicidad.',
                'Enviarte novedades y ofertas de DaUnToque, solo si lo aceptas. Puedes darte de baja en cualquier momento.',
                'Cumplir obligaciones legales, contables y tributarias, y prevenir fraudes.',
            ]],
            ['h' => '4. Datos de terceros en tu perfil', 'p' => [
                'Cuando una persona agenda una cita contigo, te califica o te escribe desde tu perfil, DaUnToque trata esos datos por cuenta tuya, como encargado. Tú eres responsable de usarlos solo para atender a esa persona y de respetar sus derechos.',
            ]],
            ['h' => '5. Con quién compartimos tus datos', 'p' => [
                'No vendemos tus datos. Solo los compartimos con proveedores que nos ayudan a prestar el servicio, bajo acuerdos de confidencialidad:',
            ], 'lista' => [
                'Bold, para procesar los pagos. DaUnToque no ve ni guarda los datos de tu tarjeta bancaria.',
                'Empresas de mensajería, para entregarte la tarjeta.',
                'Hostinger (servidores en Estados Unidos) y Cloudflare, para alojar y proteger el sitio.',
                'Google (Gemini), para las funciones de inteligencia artificial que uses en tu panel.',
                'Meta, Google, TikTok y Microsoft, para medir los anuncios y las visitas, cuando esas etiquetas están activas.',
                'Autoridades, cuando una ley o una orden judicial lo exija.',
            ]],
            ['h' => '6. Transferencia internacional', 'p' => [
                'Nuestros servidores y algunos proveedores están fuera de Colombia, principalmente en Estados Unidos. Al aceptar esta política autorizas esa transferencia. Exigimos a esos proveedores niveles de seguridad adecuados.',
            ]],
            ['h' => '7. Tus derechos', 'p' => [
                'Como titular de tus datos puedes:',
            ], 'lista' => [
                'Conocer, actualizar y rectificar tus datos.',
                'Pedir prueba de la autorización que nos diste.',
                'Saber cómo hemos usado tus datos.',
                'Revocar la autorización o pedir que borremos tus datos, cuando no exista un deber legal o contractual de conservarlos.',
                'Acceder gratis a tus datos.',
                'Presentar quejas ante la Superintendencia de Industria y Comercio después de haber hecho tu reclamo con nosotros.',
            ]],
            ['h' => '8. Cómo ejercer tus derechos', 'p' => [
                'Escríbenos a :correo con tu nombre, tu documento, lo que pides y un dato de contacto. Respondemos las consultas en un máximo de 10 días hábiles y los reclamos en un máximo de 15 días hábiles. Si necesitamos más tiempo, te avisaremos antes de que se cumpla el plazo, como lo permite la ley.',
                'Puedes corregir la mayoría de tus datos tú mismo desde tu panel en dauntoque.com.',
            ]],
            ['h' => '9. Cookies y medición', 'p' => [
                'Usamos cookies propias para recordar de qué campaña llegaste y para que tu sesión funcione. Las etiquetas de Meta, Google, TikTok y Microsoft Clarity usan sus propias cookies para medir anuncios y visitas. Puedes bloquearlas o borrarlas desde la configuración de tu navegador; el sitio seguirá funcionando.',
            ]],
            ['h' => '10. Seguridad y conservación', 'p' => [
                'Protegemos tus datos con conexiones cifradas (HTTPS), contraseñas cifradas, verificación en dos pasos opcional y acceso restringido. Guardamos tus datos mientras tengas una cuenta activa y después el tiempo que exijan las normas contables y tributarias.',
            ]],
            ['h' => '11. Menores de edad', 'p' => [
                'DaUnToque está dirigido a mayores de 18 años. No recogemos a sabiendas datos de menores de edad.',
            ]],
            ['h' => '12. Cambios a esta política', 'p' => [
                'Si cambiamos esta política, publicaremos la nueva versión en esta página y, si el cambio es importante, te avisaremos por correo. Vigente desde el :fecha.',
            ]],
        ],
    ],
    'terminos' => [
        'corto' => 'Términos y condiciones',
        'titulo' => 'Términos y condiciones | DaUnToque Colombia',
        'descripcion' => 'Condiciones de compra de la tarjeta DaUnToque en Colombia: precio, envío, garantía de 30 días, derecho de retracto, servicio del perfil y uso aceptable.',
        'h1' => 'Términos y condiciones',
        'sub' => 'Estas condiciones aplican cuando compras una tarjeta DaUnToque en Colombia y usas tu perfil y tu panel en dauntoque.com. Al comprar o crear tu cuenta, las aceptas.',
        'secciones' => [
            ['h' => '1. Quiénes somos', 'p' => [
                'DaUnToque es una marca de :responsable:documento, con domicilio en :direccion. Contacto: :correo o WhatsApp :whatsapp.',
            ]],
            ['h' => '2. Qué compras', 'p' => [
                'Una tarjeta de presentación con chip NFC y código QR, en el acabado que elijas, que abre tu perfil web en dauntoque.com. La compra incluye el servicio de tu perfil y de tu panel durante 365 días, contados desde el día en que activas la tarjeta (no desde la compra).',
                'El chip funciona con la mayoría de celulares con NFC. Si un celular no lo lee, tu cliente puede escanear el código QR.',
            ]],
            ['h' => '3. Precio y pago', 'p' => [
                'El precio de la tarjeta es :precio, con IVA incluido si aplica, en un solo pago y sin mensualidades. Pagas en línea con Bold (tarjeta, PSE, Nequi o Botón Bancolombia) o por los medios que te indiquemos por WhatsApp. El pedido se confirma cuando el pago queda aprobado.',
            ]],
            ['h' => '4. Envío y entrega', 'p' => [
                'El envío es gratis a toda Colombia. La tarjeta te llega en 3 a 7 días hábiles después de aprobado el pago. Te avisamos por WhatsApp o correo cuando sale. Si hay una demora por causas ajenas a nosotros (transportadora, orden público, dirección incompleta), te informaremos la nueva fecha.',
            ]],
            ['h' => '5. Garantía de 30 días y derecho de retracto', 'p' => [
                'Si la tarjeta no te convence, puedes pedir la devolución de tu dinero dentro de los 30 días siguientes a recibirla. Escríbenos a :correo o por WhatsApp; te indicamos cómo devolver la tarjeta y reembolsamos el valor pagado por el mismo medio de pago en un máximo de 30 días calendario.',
                'Esta garantía es más amplia que el derecho de retracto de 5 días hábiles de las ventas a distancia (artículo 47 de la Ley 1480 de 2011), que también tienes. Si la tarjeta llega con un defecto de fabricación, la cambiamos sin costo dentro de la garantía legal.',
                'Las tarjetas se personalizan con tu nombre. Si pides la devolución después de que tu tarjeta se grabó y se envió, el reembolso igual aplica dentro de los 30 días.',
            ]],
            ['h' => '6. Servicio del perfil y renovación', 'p' => [
                'Tu perfil, tus analíticas y tu panel están activos durante 365 días desde la activación. Después, puedes renovar el servicio por un año más por :renovacion. Te avisamos con anticipación desde tu panel y por correo; nunca hacemos cobros automáticos sin tu autorización.',
                'Si no renuevas, tienes :gracia días de gracia en los que tu perfil sigue visible. Después, el perfil se pausa hasta que renueves. La tarjeta no hay que cambiarla: sigue sirviendo cuando renueves.',
                'Algunas apps adicionales (por ejemplo, Agenda de citas) tienen su propio precio, que se muestra antes de activarlas.',
            ]],
            ['h' => '7. Tu cuenta y tu contenido', 'p' => [
                'Eres responsable de la información que publicas en tu perfil y de mantener segura tu contraseña. Conservas los derechos sobre tu contenido y nos das permiso para mostrarlo en tu perfil público mientras tu cuenta esté activa.',
            ]],
            ['h' => '8. Uso aceptable', 'p' => [
                'Si incumples estas reglas, podemos ocultar el contenido o suspender la cuenta, y te avisaremos el motivo. No puedes usar DaUnToque para:',
            ], 'lista' => [
                'Publicar contenido ilegal, engañoso, ofensivo o que viole derechos de otras personas.',
                'Suplantar a otra persona o empresa.',
                'Enlazar a sitios con virus, estafas o suplantación (phishing).',
                'Enviar mensajes masivos no solicitados.',
            ]],
            ['h' => '9. Disponibilidad y responsabilidad', 'p' => [
                'Trabajamos para que tu perfil esté disponible todo el tiempo, pero puede haber interrupciones cortas por mantenimiento o fallas de terceros. Respondemos por los daños directos causados por nuestra culpa, hasta el valor que hayas pagado en los últimos 12 meses, salvo lo que la ley de protección al consumidor no permita limitar.',
            ]],
            ['h' => '10. Datos personales', 'p' => [
                'Tratamos tus datos según nuestra Política de privacidad y tratamiento de datos personales, publicada en este sitio.',
            ]],
            ['h' => '11. Quejas y ley aplicable', 'p' => [
                'Si tienes una queja, escríbenos a :correo; te respondemos en un máximo de 15 días hábiles. Estas condiciones se rigen por las leyes de Colombia. Como consumidor, también puedes acudir a la Superintendencia de Industria y Comercio.',
                'Vigentes desde el :fecha. Si las cambiamos, publicaremos la nueva versión aquí; los cambios no afectan las compras ya hechas.',
            ]],
        ],
    ],
];

$usaEs = [
    'privacidad' => [
        'corto' => 'Política de privacidad',
        'titulo' => 'Política de privacidad | DaUnToque EE. UU.',
        'descripcion' => 'Cómo DaUnToque recoge, usa y protege tus datos cuando compras tu tarjeta NFC en Estados Unidos. No vendemos tus datos.',
        'h1' => 'Política de privacidad',
        'sub' => 'Esta política explica qué datos recogemos cuando compras una tarjeta DaUnToque en Estados Unidos, creas tu perfil o visitas nuestro sitio, y qué opciones tienes.',
        'secciones' => [
            ['h' => '1. Quiénes somos', 'p' => [
                'DaUnToque es operado por :responsable:documento (:direccion). Contacto: :correo o WhatsApp :whatsapp.',
            ]],
            ['h' => '2. Qué datos recogemos', 'lista' => [
                'Datos de compra y envío: nombre, correo, teléfono, dirección y el nombre que quieres en la tarjeta.',
                'Datos de tu cuenta y tu perfil: nombre, correo, contraseña (guardada cifrada), foto, profesión, descripción, redes sociales, medios de pago que decides mostrar (por ejemplo, Zelle o Cash App) y el resto de contenido que publicas.',
                'Datos de uso de tu perfil: visitas, tipo de dispositivo, página o campaña de origen y botones tocados, para tus analíticas.',
                'Datos de las apps adicionales que actives, como las citas o calificaciones que recibes.',
                'Datos de navegación: cookies propias de campaña (hasta 30 días) y, si están activas, etiquetas de medición de Meta, Google, TikTok y Microsoft Clarity.',
                'Los mensajes que nos envías.',
            ]],
            ['h' => '3. Para qué los usamos', 'lista' => [
                'Procesar tu pedido, enviarte la tarjeta y tu código de activación.',
                'Prestar el servicio de tu perfil y tu panel, y avisarte sobre tu servicio.',
                'Darte soporte.',
                'Medir y mejorar el sitio y nuestros anuncios.',
                'Enviarte novedades, solo si lo aceptas; puedes darte de baja cuando quieras.',
                'Cumplir la ley y prevenir fraudes.',
            ]],
            ['h' => '4. No vendemos tus datos', 'p' => [
                'No vendemos ni alquilamos tus datos personales. Los compartimos solo con proveedores que nos ayudan a operar: procesadores de pago (no guardamos los datos de tu tarjeta bancaria), empresas de envío, Hostinger y Cloudflare (alojamiento y seguridad), Google Gemini (funciones de IA) y, si están activas, las plataformas de medición de anuncios. Algunas leyes estatales consideran "compartir" el uso de etiquetas de publicidad; puedes pedirnos que no lo hagamos con tus datos escribiendo a :correo.',
            ]],
            ['h' => '5. Tus opciones y derechos', 'p' => [
                'Puedes pedir acceso a tus datos, corregirlos o borrarlos, y oponerte al uso de tus datos para publicidad. Si vives en California, Virginia, Colorado u otro estado con ley de privacidad, tienes además los derechos que esa ley te da. Escríbenos a :correo; respondemos en un máximo de 45 días y no te trataremos distinto por ejercer tus derechos.',
                'Puedes bloquear o borrar las cookies desde tu navegador.',
            ]],
            ['h' => '6. Dónde están tus datos y por cuánto tiempo', 'p' => [
                'Tus datos se guardan en servidores en Estados Unidos y son administrados también desde Colombia. Los guardamos mientras tengas una cuenta activa y después el tiempo que exija la ley.',
            ]],
            ['h' => '7. Seguridad', 'p' => [
                'Usamos conexiones cifradas (HTTPS), contraseñas cifradas, verificación en dos pasos opcional y acceso restringido. Ningún sistema es 100 % seguro; si ocurre un incidente que afecte tus datos, te avisaremos como lo exige la ley.',
            ]],
            ['h' => '8. Menores', 'p' => [
                'DaUnToque no está dirigido a menores de 13 años y no recogemos a sabiendas sus datos.',
            ]],
            ['h' => '9. Cambios', 'p' => [
                'Publicaremos aquí cualquier cambio y te avisaremos por correo si es importante. Vigente desde el :fecha.',
            ]],
        ],
    ],
    'terminos' => [
        'corto' => 'Términos y condiciones',
        'titulo' => 'Términos y condiciones | DaUnToque EE. UU.',
        'descripcion' => 'Condiciones de compra de la tarjeta DaUnToque en Estados Unidos: precio en dólares, envío gratis, garantía de 30 días y servicio del perfil.',
        'h1' => 'Términos y condiciones',
        'sub' => 'Estas condiciones aplican cuando compras una tarjeta DaUnToque en Estados Unidos y usas tu perfil y tu panel en dauntoque.com. Al comprar o crear tu cuenta, las aceptas.',
        'secciones' => [
            ['h' => '1. Quiénes somos', 'p' => [
                'DaUnToque es operado por :responsable:documento (:direccion). Contacto: :correo o WhatsApp :whatsapp.',
            ]],
            ['h' => '2. Qué compras', 'p' => [
                'Una tarjeta de presentación con chip NFC y código QR que abre tu perfil web en dauntoque.com, con el servicio de tu perfil y tu panel durante 365 días desde el día en que activas la tarjeta.',
            ]],
            ['h' => '3. Precio y pago', 'p' => [
                'El precio es :precio, en un solo pago y sin mensualidades. Los impuestos estatales de venta, si aplican, se informan antes de pagar. Coordinamos el pago por WhatsApp con los medios disponibles en Estados Unidos.',
            ]],
            ['h' => '4. Envío', 'p' => [
                'El envío es gratis dentro de Estados Unidos. La tarjeta te llega en 3 a 7 días hábiles después de confirmado el pago; te avisamos cuando sale.',
            ]],
            ['h' => '5. Garantía de 30 días', 'p' => [
                'Si la tarjeta no te convence, pide la devolución de tu dinero dentro de los 30 días siguientes a recibirla escribiendo a :correo o por WhatsApp. Reembolsamos el valor pagado por el mismo medio en un máximo de 30 días. Si llega con un defecto, la cambiamos sin costo.',
            ]],
            ['h' => '6. Servicio del perfil y renovación', 'p' => [
                'Después de los primeros 365 días puedes renovar el servicio por un año más por :renovacion. Te avisamos antes; nunca cobramos automáticamente sin tu autorización. Si no renuevas, tienes :gracia días de gracia y luego el perfil se pausa hasta que renueves. La tarjeta sigue sirviendo.',
                'Las apps adicionales con costo muestran su precio antes de activarlas.',
            ]],
            ['h' => '7. Tu contenido y uso aceptable', 'p' => [
                'Eres responsable de lo que publicas y de tu contraseña. Conservas los derechos sobre tu contenido y nos permites mostrarlo en tu perfil público. No puedes publicar contenido ilegal, engañoso u ofensivo, suplantar a otros, enlazar a estafas o virus, ni enviar mensajes masivos no solicitados. Si lo haces, podemos ocultar el contenido o suspender la cuenta.',
            ]],
            ['h' => '8. Responsabilidad', 'p' => [
                'El servicio se presta "tal como está". En la medida que la ley lo permita, nuestra responsabilidad total se limita a lo que pagaste en los últimos 12 meses, y no respondemos por daños indirectos. Nada de esto limita los derechos que la ley de tu estado no permite renunciar.',
            ]],
            ['h' => '9. Privacidad', 'p' => [
                'Tratamos tus datos según nuestra Política de privacidad, publicada en este sitio.',
            ]],
            ['h' => '10. Ley aplicable y quejas', 'p' => [
                'Si tienes una queja, escríbenos primero a :correo; intentaremos resolverla en 30 días. Estas condiciones se rigen por las leyes de Colombia, sin quitarte las protecciones al consumidor de tu estado de residencia. Vigentes desde el :fecha.',
            ]],
        ],
    ],
];

$usaEn = [
    'privacidad' => [
        'corto' => 'Privacy policy',
        'titulo' => 'Privacy policy | DaUnToque',
        'descripcion' => 'How DaUnToque collects, uses and protects your data when you buy an NFC business card in the US. We do not sell your data.',
        'h1' => 'Privacy policy',
        'sub' => 'This policy explains what data we collect when you buy a DaUnToque card in the US, create your profile or visit our website, and the choices you have.',
        'secciones' => [
            ['h' => '1. Who we are', 'p' => [
                'DaUnToque is operated by :responsable:documento (:direccion). Contact: :correo or WhatsApp :whatsapp.',
            ]],
            ['h' => '2. Data we collect', 'lista' => [
                'Order and shipping data: name, email, phone, address and the name you want on the card.',
                'Account and profile data: name, email, password (stored encrypted), photo, job title, bio, social links, payment methods you choose to show (such as Zelle or Cash App) and any other content you publish.',
                'Profile usage data: visits, device type, source page or campaign and buttons tapped, used for your analytics.',
                'Data from add-on apps you turn on, such as appointments or ratings you receive.',
                'Browsing data: our own campaign cookies (up to 30 days) and, when enabled, Meta, Google, TikTok and Microsoft Clarity measurement tags.',
                'Messages you send us.',
            ]],
            ['h' => '3. How we use it', 'lista' => [
                'To process your order and ship your card and activation code.',
                'To run your profile and dashboard and keep you informed about your service.',
                'To support you.',
                'To measure and improve our website and ads.',
                'To send you news, only if you agree; you can unsubscribe at any time.',
                'To comply with the law and prevent fraud.',
            ]],
            ['h' => '4. We do not sell your data', 'p' => [
                'We do not sell or rent your personal data. We share it only with providers that help us operate: payment processors (we never store your bank card details), shipping companies, Hostinger and Cloudflare (hosting and security), Google Gemini (AI features) and, when enabled, ad measurement platforms. Some state laws treat advertising tags as "sharing"; you can opt out by emailing :correo.',
            ]],
            ['h' => '5. Your choices and rights', 'p' => [
                'You can ask to access, correct or delete your data and opt out of the use of your data for targeted advertising. If you live in California, Virginia, Colorado or another state with a privacy law, you also have the rights that law gives you. Email :correo; we reply within 45 days and will not treat you differently for exercising your rights.',
                'You can block or delete cookies in your browser settings.',
            ]],
            ['h' => '6. Where your data is kept and for how long', 'p' => [
                'Your data is stored on servers in the United States and is also managed from Colombia. We keep it while your account is active and afterwards as long as the law requires.',
            ]],
            ['h' => '7. Security', 'p' => [
                'We use encrypted connections (HTTPS), encrypted passwords, optional two-step verification and restricted access. No system is 100% secure; if an incident affects your data, we will notify you as the law requires.',
            ]],
            ['h' => '8. Children', 'p' => [
                'DaUnToque is not directed to children under 13, and we do not knowingly collect their data.',
            ]],
            ['h' => '9. Changes', 'p' => [
                'We will post any change on this page and email you if it is significant. Effective :fecha.',
            ]],
        ],
    ],
    'terminos' => [
        'corto' => 'Terms and conditions',
        'titulo' => 'Terms and conditions | DaUnToque',
        'descripcion' => 'Terms for buying a DaUnToque NFC business card in the US: price in dollars, free shipping, 30-day guarantee and profile service.',
        'h1' => 'Terms and conditions',
        'sub' => 'These terms apply when you buy a DaUnToque card in the US and use your profile and dashboard on dauntoque.com. By buying or creating your account, you accept them.',
        'secciones' => [
            ['h' => '1. Who we are', 'p' => [
                'DaUnToque is operated by :responsable:documento (:direccion). Contact: :correo or WhatsApp :whatsapp.',
            ]],
            ['h' => '2. What you buy', 'p' => [
                'A business card with an NFC chip and QR code that opens your web profile on dauntoque.com, including your profile and dashboard service for 365 days from the day you activate the card.',
            ]],
            ['h' => '3. Price and payment', 'p' => [
                'The price is :precio, as a one-time payment with no monthly fees. State sales tax, if any, is shown before you pay. We arrange payment on WhatsApp using the methods available in the US.',
            ]],
            ['h' => '4. Shipping', 'p' => [
                'Shipping is free within the US. Your card arrives 3 to 7 business days after your payment is confirmed; we let you know when it ships.',
            ]],
            ['h' => '5. 30-day guarantee', 'p' => [
                'If the card doesn\'t win you over, ask for your money back within 30 days of receiving it by emailing :correo or on WhatsApp. We refund the amount paid to the same payment method within 30 days. If it arrives defective, we replace it at no cost.',
            ]],
            ['h' => '6. Profile service and renewal', 'p' => [
                'After the first 365 days you can renew the service for another year for :renovacion. We remind you beforehand and never charge you automatically without your authorization. If you don\'t renew, you get :gracia grace days, then the profile is paused until you renew. Your card keeps working.',
                'Paid add-on apps show their price before you turn them on.',
            ]],
            ['h' => '7. Your content and acceptable use', 'p' => [
                'You are responsible for what you publish and for your password. You keep the rights to your content and allow us to show it on your public profile. You may not publish illegal, misleading or offensive content, impersonate others, link to scams or malware, or send unsolicited bulk messages. If you do, we may hide the content or suspend the account.',
            ]],
            ['h' => '8. Liability', 'p' => [
                'The service is provided "as is". To the extent the law allows, our total liability is limited to what you paid in the last 12 months, and we are not liable for indirect damages. Nothing here limits rights that your state\'s law does not allow you to waive.',
            ]],
            ['h' => '9. Privacy', 'p' => [
                'We handle your data according to our Privacy policy, published on this website.',
            ]],
            ['h' => '10. Governing law and complaints', 'p' => [
                'If you have a complaint, email :correo first; we will try to resolve it within 30 days. These terms are governed by the laws of Colombia, without removing the consumer protections of your state of residence. Effective :fecha.',
            ]],
        ],
    ],
];

return ['es-co' => $colombia, 'es-us' => $usaEs, 'en-us' => $usaEn];
