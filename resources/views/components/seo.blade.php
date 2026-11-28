@props([
    'title',
    'description',
    'canonical',
    'image',
    'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
])

@php
    $gym = config('gym');
    $seo = config('seo');
    $routeName = request()->route()?->getName();
    $homeUrl = route('home');
    $siteName = $gym['name'];
    $imageUrl = asset($image);
    $locale = $seo['locale'];

    $openingHours = [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => $gym['hours']['weekdays']['open'],
            'closes' => $gym['hours']['weekdays']['close'],
        ],
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => 'Saturday',
            'opens' => $gym['hours']['saturday']['open'],
            'closes' => $gym['hours']['saturday']['close'],
        ],
    ];

    $prices = collect($gym['plans'])
        ->filter(fn (array $plan): bool => $plan['recurring'] ?? false)
        ->pluck('price');

    if ($prices->isEmpty()) {
        $prices = collect($gym['plans'])->pluck('price');
    }

    $business = [
        '@type' => 'ExerciseGym',
        '@id' => $homeUrl.'#gimnasio',
        'name' => $siteName,
        'alternateName' => $siteName.' '.$gym['locality'],
        'url' => $homeUrl,
        'description' => $gym['description'],
        'image' => asset($seo['image']),
        'telephone' => '+'.$gym['whatsapp'],
        'priceRange' => 'S/ '.$prices->min().' - S/ '.$prices->max(),
        'currenciesAccepted' => 'PEN',
        'paymentAccepted' => 'Efectivo, tarjeta, Yape',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $gym['address_street'],
            'addressLocality' => $gym['locality'],
            'addressRegion' => $gym['region'],
            'addressCountry' => $gym['country'],
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => $gym['locality'],
        ],
        'hasMap' => $gym['maps_url'],
        'openingHoursSpecification' => $openingHours,
    ];

    $graph = [
        $business,
        [
            '@type' => 'WebSite',
            '@id' => $homeUrl.'#web',
            'url' => $homeUrl,
            'name' => $siteName,
            'inLanguage' => 'es-PE',
            'publisher' => ['@id' => $homeUrl.'#gimnasio'],
        ],
    ];

    if ($routeName && $routeName !== 'home') {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Inicio',
                    'item' => $homeUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $title,
                    'item' => $canonical,
                ],
            ],
        ];
    }

    if ($routeName === 'faq') {
        $questions = collect($gym['faq'])
            ->flatMap(fn (array $group): array => $group['items'])
            ->map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ])
            ->all();

        $graph[] = [
            '@type' => 'FAQPage',
            '@id' => $canonical.'#faq',
            'url' => $canonical,
            'inLanguage' => 'es-PE',
            'mainEntity' => $questions,
        ];
    }

    if ($routeName === 'pricing') {
        $offers = collect($gym['plans'])
            ->map(fn (array $plan): array => [
                '@type' => 'Offer',
                'name' => $plan['name'],
                'description' => $plan['summary'],
                'price' => $plan['price'],
                'priceCurrency' => 'PEN',
                'url' => $canonical.'#plan-'.$plan['slug'],
                'availability' => 'https://schema.org/InStock',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => 'Plan '.$plan['name'].' de '.$siteName,
                ],
            ])
            ->all();

        $graph[] = [
            '@type' => 'OfferCatalog',
            '@id' => $canonical.'#tarifas',
            'name' => 'Tarifas de '.$siteName,
            'url' => $canonical,
            'itemListElement' => $offers,
        ];
    }

    $jsonLd = json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP,
    );
@endphp

<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $locale }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $imageUrl }}">
<meta property="og:image:width" content="{{ $seo['image_width'] }}">
<meta property="og:image:height" content="{{ $seo['image_height'] }}">
<meta property="og:image:alt" content="{{ $seo['image_alt'] }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $imageUrl }}">
<meta name="twitter:image:alt" content="{{ $seo['image_alt'] }}">

<script type="application/ld+json"@if (request()->attributes->has('csp-nonce')) nonce="{{ request()->attributes->get('csp-nonce') }}"@endif>{!! $jsonLd !!}</script>
