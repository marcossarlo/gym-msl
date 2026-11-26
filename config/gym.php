<?php

return [
    'name' => 'GyM mSL',
    'description' => 'Gimnasio de barrio en Huancayo: musculación con acompañamiento y clases grupales. Tarifario completo, sin matrícula.',
    'whatsapp' => '51999999999',
    'whatsapp_display' => '999 999 999',
    'address' => 'Jr. Ejemplo 123, Huancayo',
    'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Huancayo%2C%20Per%C3%BA',
    'timezone' => 'America/Lima',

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
            'open' => '06:00',
            'close' => '22:00',
        ],
        'saturday' => [
            'label' => 'Sábado',
            'open' => '07:00',
            'close' => '14:00',
        ],
        'sunday' => [
            'label' => 'Domingo',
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
            'label' => 'Sala 1 · Musculación',
            'detail' => 'Rack, banco y mancuernas de 2 a 30 kg.',
        ],
        [
            'scene' => 'funcional',
            'label' => 'Sala 2 · Funcional',
            'detail' => 'Kettlebells, balones y colchonetas.',
        ],
        [
            'scene' => 'entrada',
            'label' => 'Entrada',
            'detail' => 'A media cuadra del mercado, con reja abierta hasta el cierre.',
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
];
