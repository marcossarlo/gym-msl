@props(['title' => null, 'description' => null, 'robots' => null, 'image' => null])

@php
    $page = config('seo.pages.'.request()->route()?->getName(), []);
    $siteName = config('gym.name');
    $pageTitle = $title ?? ($page['title'] ?? null);
    $metaTitle = $pageTitle ? $pageTitle.' · '.$siteName : $siteName.' · Gimnasio de barrio en Huancayo';
    $metaDescription = $description ?? ($page['description'] ?? config('gym.description'));
    $path = '/'.ltrim(request()->path(), '/');
    $canonical = rtrim(config('app.url'), '/').($path === '/' ? '' : $path);
    $whatsappUrl = 'https://wa.me/'.config('gym.whatsapp').'?text='.urlencode(config('gym.whatsapp_message'));
    $weekdaysHours = config('gym.hours.weekdays');
    $saturdayHours = config('gym.hours.saturday');
@endphp

<!DOCTYPE html>
<html lang="es-PE">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $metaTitle }}</title>
        <meta name="description" content="{{ $metaDescription }}">
        <meta name="theme-color" content="#16130f">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg') }}">

        <x-seo
            :title="$pageTitle ?? $siteName"
            :description="$metaDescription"
            :canonical="$canonical"
            :image="$image ?? config('seo.image')"
            :robots="$robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'"
        />

        @unless (Vite::isRunningHot())
            <link rel="preload" href="{{ Vite::asset('resources/fonts/big-shoulders-display-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
            <link rel="preload" href="{{ Vite::asset('resources/fonts/archivo-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
        @endunless

        @vite(['resources/css/app.css'])
    </head>
    <body class="flex min-h-screen flex-col">
        <a
            href="#contenido"
            class="sr-only bg-tinta px-4 py-3 text-base font-semibold text-papel focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50"
        >
            Saltar al contenido
        </a>

        <header class="on-dark sticky top-0 z-40 border-b-[3px] border-tinta bg-tinta text-papel">
            <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-5 py-3">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2.5" aria-label="{{ config('gym.name') }}, inicio">
                    <x-logo class="h-10 w-10" />
                    <span class="font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.14em] text-esmalte">
                        {{ $siteName }}
                    </span>
                </a>

                <nav class="hidden items-center gap-7 text-[12px] font-medium uppercase tracking-[0.2em] lg:flex" aria-label="Navegación principal">
                    @foreach (config('gym.primary_navigation') as $routeName => $label)
                        <a
                            href="{{ route($routeName) }}"
                            @if (request()->routeIs($routeName)) aria-current="page" @endif
                            @class([
                                'inline-flex min-h-11 items-center text-esmalte' => request()->routeIs($routeName),
                                'inline-flex min-h-11 items-center text-papel/70 transition-colors hover:text-papel' => ! request()->routeIs($routeName),
                            ])
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ $whatsappUrl }}"
                        class="hidden min-h-11 items-center gap-2 border-2 border-esmalte px-3 py-1.5 text-[12px] font-semibold uppercase tracking-[0.18em] text-esmalte transition-colors hover:bg-esmalte hover:text-tinta sm:inline-flex"
                    >
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        Escríbenos
                    </a>

                    <details class="relative lg:hidden">
                        <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 border-2 border-papel/40 px-3 py-1.5 text-[12px] font-semibold uppercase tracking-[0.18em] text-papel marker:hidden [&::-webkit-details-marker]:hidden">
                            <x-icon name="menu" class="h-4 w-4" />
                            Menú
                        </summary>

                        <nav
                            class="absolute right-0 z-30 mt-2 max-h-[calc(100dvh-5rem)] w-64 overflow-y-auto border-[3px] border-tinta bg-papel p-2 text-tinta"
                            aria-label="Navegación móvil"
                        >
                            @foreach (config('gym.navigation') as $routeName => $label)
                                <a
                                    href="{{ route($routeName) }}"
                                    @if (request()->routeIs($routeName)) aria-current="page" @endif
                                    @class([
                                        'flex min-h-11 items-center px-3 py-2 text-[14px] font-medium uppercase tracking-[0.16em]',
                                        'bg-tinta text-esmalte' => request()->routeIs($routeName),
                                        'text-tinta/70 hover:bg-papel-hondo hover:text-tinta' => ! request()->routeIs($routeName),
                                    ])
                                >
                                    {{ $label }}
                                </a>
                            @endforeach
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="contenido" class="flex-1">
            {{ $slot }}
        </main>

        <footer class="on-dark border-t-[3px] border-tinta bg-tinta text-papel">
            <div class="mx-auto max-w-[1200px] px-5 py-12">
                <div class="grid gap-10 md:grid-cols-[1.15fr_1fr] lg:grid-cols-[1.1fr_1fr_1.1fr]">
                    <div>
                        <div class="flex items-center gap-3">
                            <x-logo class="h-10 w-10" />
                            <p class="font-display text-3xl font-extrabold uppercase leading-none tracking-[0.14em] text-esmalte">
                                {{ $siteName }}
                            </p>
                        </div>
                        <p class="mt-3 text-base text-papel/70">{{ config('gym.address') }}</p>
                        <p class="mt-3 text-base text-papel/70">
                            {{ $weekdaysHours['short'] }} {{ $weekdaysHours['open'] }}–{{ $weekdaysHours['close'] }}<br>
                            {{ $saturdayHours['short'] }} {{ $saturdayHours['open'] }}–{{ $saturdayHours['close'] }}
                        </p>
                        <a
                            href="{{ $whatsappUrl }}"
                            class="mt-4 inline-flex min-h-11 items-center gap-2 border-2 border-papel/35 px-3 py-1.5 text-[12px] font-semibold uppercase tracking-[0.18em] transition-colors hover:border-esmalte hover:text-esmalte"
                        >
                            <x-icon name="whatsapp" class="h-4 w-4" />
                            WhatsApp · {{ config('gym.whatsapp_display') }}
                        </a>
                    </div>

                    <nav class="grid grid-cols-2 gap-x-6 gap-y-2 self-start" aria-label="Navegación del pie de página">
                        @foreach (config('gym.navigation') as $routeName => $label)
                            <a href="{{ route($routeName) }}" class="inline-flex min-h-11 items-center text-[14px] uppercase tracking-[0.16em] text-papel/60 transition-colors hover:text-papel">
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="md:col-span-2 lg:col-span-1">
                        <p class="text-[12px] uppercase tracking-[0.24em] text-papel/60">Sitio de demostración</p>
                        <p class="mt-3 text-sm leading-relaxed text-papel/60">
                            Precios, horarios, dirección y teléfono son datos de ejemplo.
                        </p>
                    </div>
                </div>

                <div class="mt-10 flex flex-wrap justify-between gap-3 border-t border-papel/15 pt-5 text-[12px] uppercase tracking-[0.18em] text-papel/60">
                    <span>© {{ date('Y') }} {{ config('gym.name') }}</span>
                    <span>Tipografías: Big Shoulders Display y Archivo · SIL OFL</span>
                </div>
            </div>
        </footer>
    </body>
</html>
