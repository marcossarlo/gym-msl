<?php

return [
    'name' => 'GyM mSL',
    'description' => 'Gimnasio de barrio en Huancayo: musculación con acompañamiento y clases grupales. Tarifario completo, sin matrícula.',
    'whatsapp' => '51999999999',
    'whatsapp_display' => '999 999 999',
    'whatsapp_message' => 'Hola, quiero reservar la clase de prueba en GyM mSL.',
    'address' => 'Jr. Ejemplo 123, Huancayo',
    'address_street' => 'Jr. Ejemplo 123',
    'locality' => 'Huancayo',
    'region' => 'Junín',
    'country' => 'PE',
    'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Huancayo%2C%20Per%C3%BA',
    'timezone' => 'America/Lima',

    /**
     * Valores de demostración que deben reemplazarse antes de publicar.
     * `php artisan gym:verify-placeholders` falla mientras sigan presentes.
     */
    'placeholders' => [
        'whatsapp' => '51999999999',
        'whatsapp_display' => '999 999 999',
        'address_street' => 'Jr. Ejemplo 123',
    ],

    'navigation' => [
        'home' => 'Inicio',
        'classes' => 'Clases',
        'schedule' => 'Horario',
        'pricing' => 'Tarifas',
        'facilities' => 'Instalaciones',
        'team' => 'Equipo',
        'about' => 'Nosotros',
        'faq' => 'FAQ',
        'contact' => 'Contacto',
    ],

    'primary_navigation' => [
        'classes' => 'Clases',
        'schedule' => 'Horario',
        'pricing' => 'Tarifas',
        'facilities' => 'Instalaciones',
        'contact' => 'Contacto',
    ],

    'hours' => [
        'weekdays' => [
            'label' => 'Lunes a viernes',
            'short' => 'L–V',
            'open' => '06:00',
            'close' => '22:00',
        ],
        'saturday' => [
            'label' => 'Sábado',
            'short' => 'S',
            'open' => '07:00',
            'close' => '14:00',
        ],
        'sunday' => [
            'label' => 'Domingo',
            'short' => 'D',
            'open' => null,
            'close' => null,
        ],
    ],

    'plans' => [
        [
            'slug' => 'mensual',
            'name' => 'Mensual',
            'price' => 80,
            'unit' => 'al mes',
            'plate' => 'Sala 1 · Musculación',
            'cta' => 'Pedir este plan',
            'summary' => 'Sala completa y dos clases por semana.',
            'includes' => [
                'Sala de musculación sin límite de horario',
                'Dos clases grupales por semana',
                'Rutina inicial armada con un entrenador',
            ],
            'featured' => false,
            'recurring' => true,
        ],
        [
            'slug' => 'trimestral',
            'name' => 'Trimestral',
            'price' => 210,
            'unit' => 'tres meses',
            'plate' => 'La más pedida · Congelas una semana',
            'cta' => 'Pedir este plan',
            'summary' => 'El más pedido. Congelas una semana si viajas.',
            'includes' => [
                'Todo lo del plan mensual',
                'Tres meses corridos, sin renovación automática',
                'Seguimiento de la rutina cada mes',
            ],
            'featured' => true,
            'recurring' => true,
        ],
        [
            'slug' => 'clase-suelta',
            'name' => 'Clase suelta',
            'price' => 10,
            'unit' => 'por clase',
            'plate' => 'Funcional · Spinning · Baile',
            'cta' => 'Reservar clase',
            'summary' => 'Pagas solo la clase a la que entras.',
            'includes' => [
                'Funcional, spinning o baile',
                'Sin inscripción previa',
                'Puedes venir a probar una vez gratis',
            ],
            'featured' => false,
            'recurring' => false,
        ],
    ],

    'classes' => [
        [
            'slug' => 'musculacion',
            'name' => 'Musculación libre',
            'room' => 'Sala 1',
            'duration' => 'Todo el horario',
            'summary' => 'Rutina inicial con un entrenador y mancuernas de 2 a 30 kg. Entras cuando puedes.',
            'work' => 'Fuerza, técnica y rutina.',
            'who' => 'Para empezar o retomar.',
            'when' => ['L–V 6:00–22:00', 'S 7:00–14:00'],
            'bring' => 'Ropa cómoda, agua y una toalla.',
            'message' => 'Hola, quiero coordinar mi primera visita a musculación en GyM mSL.',
        ],
        [
            'slug' => 'funcional',
            'name' => 'Funcional',
            'room' => 'Sala 2',
            'duration' => '60 min',
            'summary' => 'Kettlebells, balones y colchonetas. Cuerpo completo con opciones suaves.',
            'work' => 'Fuerza, movilidad y core.',
            'who' => 'Para empezar o retomar.',
            'when' => ['L–V 6:00', 'S 8:00'],
            'bring' => 'Ropa cómoda, agua y una toalla.',
            'message' => 'Hola, quiero reservar la clase de funcional en GyM mSL.',
        ],
        [
            'slug' => 'spinning',
            'name' => 'Spinning',
            'room' => 'Sala 1',
            'duration' => '60 min',
            'summary' => 'Bicicleta fija y ritmo. Una hora para moverte sin pensar en la rutina.',
            'work' => 'Cardio, ritmo y piernas.',
            'who' => 'Para sumar cardio sin impacto.',
            'when' => ['L–V 19:00', 'S 9:00'],
            'bring' => 'Ropa cómoda, agua y una toalla. La bicicleta la pone el gimnasio.',
            'message' => 'Hola, quiero reservar la clase de spinning en GyM mSL.',
        ],
        [
            'slug' => 'baile',
            'name' => 'Baile',
            'room' => 'Sala 2',
            'duration' => '60 min',
            'summary' => 'Coreografía sencilla y cardio. No necesitas experiencia previa.',
            'work' => 'Cardio, coordinación y core.',
            'who' => 'Para moverte y soltar el día.',
            'when' => ['L–V 20:00'],
            'bring' => 'Ropa cómoda, agua y una toalla.',
            'message' => 'Hola, quiero reservar la clase de baile en GyM mSL.',
        ],
    ],

    'zones' => [
        [
            'scene' => 'musculacion',
            'photo' => 'images/salas/sala-musculacion.webp',
            'alt' => 'Mancuernas en el rack de la Sala 1',
            'name' => 'Musculación',
            'label' => 'Sala 1 · Musculación',
            'detail' => 'Rack, banco y mancuernas de 2 a 30 kg.',
            'features' => ['Rack', 'Banco', 'Mancuernas de 2 a 30 kg'],
        ],
        [
            'scene' => 'funcional',
            'photo' => 'images/salas/sala-funcional.webp',
            'alt' => 'Dos personas entrenando con un balón medicinal en la Sala 2',
            'name' => 'Funcional',
            'label' => 'Sala 2 · Funcional',
            'detail' => 'Kettlebells, balones y colchonetas.',
            'features' => ['Kettlebells', 'Balones', 'Colchonetas'],
        ],
        [
            'scene' => 'entrada',
            'photo' => 'images/salas/entrada.webp',
            'alt' => 'Persiana roja de la entrada del gimnasio',
            'name' => 'Entrada',
            'label' => 'Entrada',
            'detail' => 'A media cuadra del mercado, con reja abierta hasta el cierre.',
            'features' => ['Reja abierta hasta el cierre', 'A media cuadra del mercado'],
        ],
    ],

    'schedule' => [
        'weekdays' => [
            ['start' => '06:00', 'end' => '07:00', 'title' => 'Funcional', 'room' => 'Sala 2'],
            ['start' => '19:00', 'end' => '20:00', 'title' => 'Spinning', 'room' => 'Sala 1'],
            ['start' => '20:00', 'end' => '21:00', 'title' => 'Baile', 'room' => 'Sala 2'],
        ],
        'saturday' => [
            ['start' => '08:00', 'end' => '09:00', 'title' => 'Funcional', 'room' => 'Sala 2'],
            ['start' => '09:00', 'end' => '10:00', 'title' => 'Spinning', 'room' => 'Sala 1'],
        ],
        'always' => [
            'weekdays' => 'Musculación libre todo el horario · Sala 1',
            'saturday' => 'Sala abierta hasta el cierre · Sala 1',
        ],
    ],

    'not_charged' => [
        'Matrícula',
        'Inscripción',
        'Permanencia mínima',
        'La primera visita',
    ],

    'price_notes' => [
        [
            'title' => 'Matrícula e inscripción',
            'body' => 'No se cobran. Si un cobro no aparece en esta página, no existe.',
        ],
        [
            'title' => 'Congelar o cambiar de plan',
            'body' => 'Puedes congelar una semana al año y cambiar de plan al terminar el período pagado.',
        ],
        [
            'title' => 'Clase suelta',
            'body' => 'S/ 10 por clase, sin inscripción. La primera visita al gimnasio es gratis.',
        ],
        [
            'title' => 'Formas de pago',
            'body' => 'Yape, efectivo o tarjeta en el local.',
        ],
        [
            'title' => 'Si faltas o llegas tarde',
            'body' => 'Si avisas, la clase suelta no se cobra. No hay reposiciones de clases grupales.',
        ],
    ],

    'faq' => [
        [
            'id' => 'precio',
            'title' => 'Precio y pagos',
            'link' => ['label' => 'Ver tarifas', 'route' => 'pricing'],
            'items' => [
                [
                    'q' => '¿Cuánto cuesta entrenar?',
                    'a' => 'El plan mensual cuesta S/ 80; el trimestral, S/ 210; la clase suelta, S/ 10. Está todo en Tarifas, sin letra chica.',
                ],
                [
                    'q' => '¿Hay matrícula o inscripción?',
                    'a' => 'No. Tampoco hay permanencia mínima. Si un cobro no aparece en el tarifario, no existe.',
                ],
                [
                    'q' => '¿Cómo puedo pagar?',
                    'a' => 'Yape, efectivo o tarjeta en el local.',
                ],
                [
                    'q' => '¿Puedo congelar o cambiar de plan?',
                    'a' => 'Puedes congelar una semana al año y cambiar de plan al terminar el período pagado.',
                ],
            ],
        ],
        [
            'id' => 'primera-visita',
            'title' => 'La primera visita',
            'link' => ['label' => 'Ver clases', 'route' => 'classes'],
            'items' => [
                [
                    'q' => '¿La primera visita es gratis?',
                    'a' => 'Sí. Entras, ves la sala y pruebas la clase que elijas. No pagas nada ese día.',
                ],
                [
                    'q' => '¿Necesito experiencia?',
                    'a' => 'No. Funcional tiene opciones suaves, baile no pide experiencia previa y en musculación te armamos una rutina inicial.',
                ],
                [
                    'q' => '¿Qué llevo?',
                    'a' => 'Ropa cómoda, agua y una toalla. En spinning, la bicicleta la pone el gimnasio.',
                ],
                [
                    'q' => '¿Tengo que avisar?',
                    'a' => 'Para musculación puedes entrar en cualquier horario. Para una clase grupal, escríbenos y te confirmamos el horario.',
                ],
            ],
        ],
        [
            'id' => 'clases-horario',
            'title' => 'Clases y horario',
            'link' => ['label' => 'Ver horario', 'route' => 'schedule'],
            'items' => [
                [
                    'q' => '¿Qué clases hay?',
                    'a' => 'Musculación libre, funcional, spinning y baile. Cada una tiene su sala y su horario.',
                ],
                [
                    'q' => '¿Hay clases por la mañana?',
                    'a' => 'Funcional a las 6:00 de lunes a viernes y a las 8:00 el sábado; spinning a las 9:00 el sábado. La musculación está abierta todo el horario.',
                ],
                [
                    'q' => '¿Qué pasa si falto o llego tarde?',
                    'a' => 'Si avisas, la clase suelta no se cobra. No hay reposiciones de clases grupales.',
                ],
                [
                    'q' => '¿Atienden domingo?',
                    'a' => 'No. Lunes a viernes de 6:00 a 22:00 y sábado de 7:00 a 14:00.',
                ],
            ],
        ],
        [
            'id' => 'local',
            'title' => 'El local',
            'link' => ['label' => 'Ver contacto', 'route' => 'contact'],
            'items' => [
                [
                    'q' => '¿Dónde están?',
                    'a' => 'Jr. Ejemplo 123, Huancayo; a media cuadra del mercado, con reja abierta hasta el cierre.',
                ],
                [
                    'q' => '¿Venden suplementos?',
                    'a' => 'No. No hay nada que comprar en el mostrador.',
                ],
                [
                    'q' => '¿Hay contrato anual?',
                    'a' => 'No. No hay permanencia mínima ni renovación automática; pagas el período que elijas.',
                ],
            ],
        ],
    ],
];
