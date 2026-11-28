@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $visitUrl = $whatsapp.urlencode('Hola, quiero reservar una visita para conocer el gimnasio en '.config('gym.name').'.');
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');
@endphp

<x-layout>
    {{-- Cabecera: la sala a la vista --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Las instalaciones<br>del gimnasio.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[12px] uppercase tracking-[0.2em]">
                    Datos de demostración
                </p>
            </div>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-5">
                <p class="max-w-[52ch] text-[18px] leading-relaxed text-tinta/80">
                    Tres zonas, una sola cuota. Esto es lo que hay cuando entras: nada de salas premium ni
                    suplementos en el mostrador.
                </p>

                <a
                    id="visita-instalaciones"
                    href="{{ $visitUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Reservar una visita</span>
                        <span class="mt-0.5 block text-[12px] uppercase tracking-[0.16em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Recorrido: una placa grande por zona --}}
    <section class="on-dark border-b-[3px] border-tinta bg-tinta text-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-papel/25 pb-4">
                <h2 class="font-display text-[clamp(2rem,3.6vw,2.75rem)] font-extrabold uppercase leading-[0.9]">
                    Las tres zonas
                </h2>
                <p class="text-[12px] uppercase tracking-[0.2em] text-papel/70">Una sola cuota</p>
            </div>

            <div class="mt-8 grid gap-6">
                @foreach (config('gym.zones') as $zone)
                    <figure
                        @class([
                            'grid gap-6 border-[3px] border-papel/25 bg-[#211c15] p-4 lg:items-center lg:gap-8 lg:p-5',
                            'lg:grid-cols-[1.2fr_1fr]' => $loop->odd,
                            'lg:grid-cols-[1fr_1.2fr]' => $loop->even,
                        ])
                    >
                        <div @class(['max-w-[560px]', 'lg:order-2' => $loop->even])>
                            <img
                                src="{{ asset($zone['photo']) }}"
                                alt="{{ $zone['alt'] }}"
                                width="1600"
                                height="1200"
                                loading="lazy"
                                decoding="async"
                                class="block aspect-[4/3] w-full border-2 border-papel/15 object-cover"
                            >
                        </div>

                        <figcaption @class(['lg:order-1' => $loop->even])>
                            <span class="text-[12px] font-semibold uppercase tracking-[0.22em] text-esmalte">
                                {{ $zone['label'] }}
                            </span>

                            <h3 class="mt-1 font-display text-[clamp(2.2rem,4vw,3.25rem)] font-extrabold uppercase leading-[0.9]">
                                {{ $zone['name'] }}
                            </h3>

                            <p class="mt-3 max-w-[42ch] text-[16px] leading-relaxed text-papel/80">
                                {{ $zone['detail'] }}
                            </p>

                            <ul class="mt-4 space-y-1.5 text-[16px] leading-snug text-papel/80">
                                @foreach ($zone['features'] as $feature)
                                    <li class="flex gap-2">
                                        <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-esmalte" />
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if ($zone['scene'] === 'entrada')
                                <div class="mt-4 border-t border-papel/20 pt-3">
                                    <p class="text-[16px] leading-snug text-papel/80">{{ config('gym.address') }}</p>
                                    <a
                                        href="{{ config('gym.maps_url') }}"
                                        class="mt-2 inline-flex items-center gap-1.5 border-b border-papel/40 pb-0.5 text-[14px] uppercase tracking-[0.16em] transition-colors hover:border-papel"
                                    >
                                        Cómo llegar
                                        <x-icon name="arrow" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- La cuota es una sola --}}
    <section class="border-b-[3px] border-tinta bg-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-12">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-tinta pb-4">
                <h2 class="font-display text-[clamp(2rem,3.6vw,2.75rem)] font-extrabold uppercase leading-[0.9]">
                    La cuota es una sola
                </h2>
                <p class="text-[12px] uppercase tracking-[0.2em] text-tinta/60">Sin salas premium ni suplementos</p>
            </div>

            <div class="mt-6 grid gap-x-8 gap-y-7 sm:grid-cols-3">
                <div class="border-t-[3px] border-tinta pt-3">
                    <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.05em]">Sin sala premium</h3>
                    <p class="mt-2 text-[16px] leading-snug text-tinta/70">Todas las zonas entran en la misma cuota.</p>
                </div>
                <div class="border-t-[3px] border-tinta pt-3">
                    <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.05em]">Sin suplementos</h3>
                    <p class="mt-2 text-[16px] leading-snug text-tinta/70">No hay nada que comprar en el mostrador.</p>
                </div>
                <div class="border-t-[3px] border-tinta pt-3">
                    <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.05em]">Sin contrato anual</h3>
                    <p class="mt-2 text-[16px] leading-snug text-tinta/70">No hay permanencia mínima ni renovación automática.</p>
                </div>
            </div>

            <a
                href="{{ route('pricing') }}"
                class="mt-6 inline-flex items-center gap-1.5 border-b border-tinta pb-0.5 text-[14px] font-semibold uppercase tracking-[0.16em] transition-colors hover:border-rojo"
            >
                Ver tarifas
                <x-icon name="arrow" class="h-3.5 w-3.5" />
            </a>
        </div>
    </section>

    {{-- Cierre: ven a verla --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    Ven a verla.<br>No hace falta avisar.
                </h2>
                <p class="mt-5 max-w-[44ch] text-[18px] leading-relaxed text-papel/80">
                    La primera visita es gratis: entras, ves la sala y decides después. Si prefieres, escríbenos y te
                    decimos qué hay libre esta semana.
                </p>

                <a
                    href="{{ $trialUrl }}"
                    class="mt-7 inline-flex items-center gap-3 border-[3px] border-papel bg-rojo px-5 py-3.5 text-papel transition-colors hover:bg-rojo-hondo"
                >
                    <x-icon name="whatsapp" class="h-7 w-7" />
                    <span>
                        <span class="block font-display text-2xl font-extrabold uppercase leading-none tracking-[0.03em]">Reservar prueba</span>
                        <span class="mt-1 block text-[12px] uppercase tracking-[0.18em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:pt-2">
                <div>
                    <p class="flex items-center gap-2 text-[12px] uppercase tracking-[0.2em] text-papel/75">
                        <x-icon name="pin" class="h-4 w-4" />
                        Dirección
                    </p>
                    <p class="mt-2.5 text-[18px] leading-snug">{{ config('gym.address') }}</p>
                    <a
                        href="{{ config('gym.maps_url') }}"
                        class="mt-2.5 inline-flex items-center gap-1.5 border-b border-papel/40 pb-0.5 text-[14px] uppercase tracking-[0.16em] transition-colors hover:border-papel"
                    >
                        Cómo llegar
                        <x-icon name="arrow" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div>
                    <p class="flex items-center gap-2 text-[12px] uppercase tracking-[0.2em] text-papel/75">
                        <x-icon name="clock" class="h-4 w-4" />
                        Horario
                    </p>
                    <ul class="mt-2.5 space-y-1 text-[16px] leading-snug">
                        <li>Lunes a viernes · {{ $weekdays['open'] }}–{{ $weekdays['close'] }}</li>
                        <li>Sábado · {{ $saturday['open'] }}–{{ $saturday['close'] }}</li>
                        <li class="text-papel/70">Domingo cerrado</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-layout>
