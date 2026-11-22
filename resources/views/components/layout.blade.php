@props(['title' => null])

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ? $title.' · '.config('gym.name') : config('gym.name') }}</title>
        <meta name="description" content="{{ config('gym.description') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-50 text-stone-950 antialiased">
        <a
            href="#contenido"
            class="sr-only rounded-full bg-stone-950 px-4 py-2 text-sm font-semibold text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50"
        >
            Saltar al contenido
        </a>

        <header class="border-b border-stone-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4">
                <a href="{{ route('home') }}" class="text-lg font-extrabold tracking-tight">
                    GyM <span class="text-lime-500">mSL</span>
                </a>

                <nav class="hidden items-center gap-4 text-[13px] font-medium lg:flex" aria-label="Navegación principal">
                    @foreach (config('gym.navigation') as $routeName => $label)
                        <a
                            href="{{ route($routeName) }}"
                            @class([
                                'text-stone-950' => request()->routeIs($routeName),
                                'text-stone-500 transition hover:text-stone-950' => ! request()->routeIs($routeName),
                            ])
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <a
                    href="{{ route('trial') }}"
                    class="hidden rounded-full bg-stone-950 px-4 py-2 text-sm font-semibold text-white transition hover:bg-stone-800 sm:inline-flex"
                >
                    Prueba gratis
                </a>

                <details class="relative lg:hidden">
                    <summary class="cursor-pointer list-none rounded-full border border-stone-300 px-4 py-2 text-sm font-semibold marker:hidden [&::-webkit-details-marker]:hidden">
                        Menú
                    </summary>

                    <nav
                        class="absolute right-0 z-20 mt-2 w-60 rounded-2xl border border-stone-200 bg-white p-2 shadow-xl"
                        aria-label="Navegación móvil"
                    >
                        @foreach (config('gym.navigation') as $routeName => $label)
                            <a
                                href="{{ route($routeName) }}"
                                @class([
                                    'block rounded-xl px-3 py-2 text-sm',
                                    'bg-stone-100 font-semibold text-stone-950' => request()->routeIs($routeName),
                                    'text-stone-600 hover:bg-stone-50 hover:text-stone-950' => ! request()->routeIs($routeName),
                                ])
                            >
                                {{ $label }}
                            </a>
                        @endforeach

                        <a
                            href="{{ route('trial') }}"
                            class="mt-1 block rounded-xl bg-stone-950 px-3 py-2 text-sm font-semibold text-white"
                        >
                            Prueba gratis
                        </a>
                    </nav>
                </details>
            </div>
        </header>

        <main id="contenido">
            {{ $slot }}
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="mx-auto max-w-6xl px-5 py-10">
                <p class="font-extrabold tracking-tight">GyM mSL</p>
                <p class="mt-1 text-sm text-stone-500">Huancayo, Perú</p>

                <nav class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-sm text-stone-500" aria-label="Navegación del pie de página">
                    @foreach (config('gym.navigation') as $routeName => $label)
                        <a href="{{ route($routeName) }}" class="transition hover:text-stone-950">{{ $label }}</a>
                    @endforeach
                </nav>

                <p class="mt-6 text-xs text-stone-400">
                    © {{ date('Y') }} {{ config('gym.name') }}. Todos los derechos reservados.
                </p>
            </div>
        </footer>
    </body>
</html>
