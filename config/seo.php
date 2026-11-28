<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Metadatos por página
    |--------------------------------------------------------------------------
    |
    | Cada página se identifica por el nombre de su ruta. El título se muestra
    | con el sufijo de la marca y la descripción se usa en la meta description,
    | Open Graph y Twitter Cards. También alimenta el sitemap.xml.
    |
    */

    'locale' => 'es_PE',

    'image' => 'images/og-default.jpg',
    'image_width' => 1200,
    'image_height' => 630,
    'image_alt' => 'Sala de musculación de GyM mSL en Huancayo',

    'pages' => [

        'home' => [
            'change_frequency' => 'weekly',
            'view' => 'pages.home',
            'priority' => '1.0',
            'title' => 'Gimnasio en Huancayo con clases grupales',
            'description' => 'Gimnasio de barrio en Huancayo: musculación con entrenador y clases de funcional, spinning y baile. Desde S/ 80, sin matrícula y primera visita gratis.',
        ],

        'classes' => [
            'change_frequency' => 'weekly',
            'view' => 'pages.classes',
            'priority' => '0.9',
            'title' => 'Clases grupales en Huancayo: funcional y spinning',
            'description' => 'Conoce las clases de funcional, spinning, baile y musculación libre en Huancayo. Horarios de mañana y noche, sin experiencia previa ni inscripción.',
        ],

        'schedule' => [
            'change_frequency' => 'weekly',
            'view' => 'pages.schedule',
            'priority' => '0.9',
            'title' => 'Horario de clases y musculación en Huancayo',
            'description' => 'Horario completo del gimnasio en Huancayo: funcional, spinning y baile de lunes a sábado, más musculación libre durante todo el horario de atención.',
        ],

        'pricing' => [
            'change_frequency' => 'weekly',
            'view' => 'pages.pricing',
            'priority' => '0.9',
            'title' => 'Tarifas de gimnasio en Huancayo sin matrícula',
            'description' => 'Tarifas claras en Huancayo: plan mensual S/ 80, trimestral S/ 210 y clase suelta S/ 10. Sin matrícula, sin contrato anual y sin permanencia mínima.',
        ],

        'facilities' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.facilities',
            'priority' => '0.8',
            'title' => 'Instalaciones del gimnasio en Huancayo',
            'description' => 'Las instalaciones del gimnasio en Huancayo: sala de musculación con mancuernas de 2 a 30 kg, sala funcional, entrada directa y una sola cuota.',
        ],

        'team' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.team',
            'priority' => '0.7',
            'title' => 'Entrenadores del gimnasio en Huancayo',
            'description' => 'Quién te acompaña en GyM mSL: entrenadores de musculación, funcional, spinning y baile en Huancayo. Rutina inicial y corrección de técnica.',
        ],

        'about' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.about',
            'priority' => '0.7',
            'title' => 'Gimnasio de barrio en Huancayo: quiénes somos',
            'description' => 'Somos un gimnasio de barrio en Huancayo, a media cuadra del mercado. Sin matrícula, sin contrato anual y sin promesas: sala, clases y acompañamiento.',
        ],

        'contact' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.contact',
            'priority' => '0.8',
            'title' => 'Contacto y ubicación del gimnasio en Huancayo',
            'description' => 'Dirección, horarios y WhatsApp del gimnasio en Huancayo. Jr. Ejemplo 123, a media cuadra del mercado. Escríbenos para reservar tu primera visita.',
        ],

        'trial' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.trial',
            'priority' => '0.8',
            'title' => 'Clase de prueba gratis en Huancayo',
            'description' => 'Reserva tu clase de prueba gratis en Huancayo: funcional, spinning o baile. Entras, conoces la sala y pruebas sin pagar nada ese día.',
        ],

        'faq' => [
            'change_frequency' => 'monthly',
            'view' => 'pages.faq',
            'priority' => '0.7',
            'title' => 'Preguntas frecuentes del gimnasio en Huancayo',
            'description' => 'Precios, primera visita, clases, horarios y ubicación del gimnasio en Huancayo. Respuestas directas sobre matrícula, pagos y clase suelta.',
        ],

    ],

];
