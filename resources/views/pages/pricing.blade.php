@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $planUrl = fn (array $plan): string => $whatsapp.urlencode('Hola, quiero el plan '.$plan['name'].' en '.config('gym.name').'.');
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');
@endphp

<x-layout>
    {{-- Fachada: tres puertas, una por plan --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,6vw,4.75rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Tarifas del gimnasio<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[12px] uppercase tracking-[0.2em]">
                    Cifras de demostración
                </p>
            </div>

            <div class="mt-8 grid gap-5 lg:grid-cols-3">
                @foreach (config('gym.plans') as $plan)
                    @php
                        $isMensual = $plan['slug'] === 'mensual';
                        $isFeatured = $plan['featured'];
                        $isSuelta = $plan['slug'] === 'clase-suelta';
                    @endphp

                    <article
                        id="plan-{{ $plan['slug'] }}"
                        aria-labelledby="plan-name-{{ $plan['slug'] }}"
                        @class([
                            'relative flex flex-col border-[6px] border-tinta p-5 lg:h-[clamp(460px,60vh,540px)]',
                            'bg-tinta text-papel' => $isMensual,
                            'bg-rojo text-papel' => $isFeatured,
                            'bg-papel text-tinta' => $isSuelta,
                        ])
                    >
                        @if ($isFeatured)
                            <span aria-hidden="true" class="absolute inset-y-4 -left-3 w-3 border-[3px] border-tinta bg-tinta">
                                <span class="absolute inset-y-0 right-0 w-1 bg-esmalte"></span>
                            </span>
                        @endif

                        <div aria-hidden="true" class="mb-4 flex h-8 border-[3px] border-current opacity-35">
                            <span class="w-1/2 border-r-[3px] border-current"></span>
                            <span class="w-1/2"></span>
                        </div>

                        <p @class(['text-[12px] uppercase tracking-[0.22em]', 'opacity-70' => ! $isFeatured])>{{ $plan['plate'] }}</p>

                        <h2 id="plan-name-{{ $plan['slug'] }}" class="mt-1 font-display text-[clamp(2.5rem,4vw,3.5rem)] font-extrabold uppercase leading-[0.9]">
                            {{ $plan['name'] }}
                        </h2>

                        <p class="mt-3 flex items-baseline gap-2">
                            <span @class(['text-[12px] uppercase tracking-[0.16em]', 'opacity-70' => ! $isFeatured])>S/</span>
                            <span class="font-display text-[clamp(4.5rem,10vw,5.75rem)] font-extrabold leading-[0.9] tabular-nums">{{ $plan['price'] }}</span>
                        </p>
                        <p @class(['mt-1 text-[12px] uppercase tracking-[0.18em]', 'opacity-70' => ! $isFeatured])>{{ $plan['unit'] }}</p>

                        <ul class="mt-5 text-[16px] leading-snug">
                            @foreach ($plan['includes'] as $item)
                                <li class="border-t border-current/30 py-2 first:border-t-0 first:pt-0">{{ $item }}</li>
                            @endforeach
                        </ul>

                        <a
                            href="{{ $planUrl($plan) }}"
                            @class([
                                'mt-auto flex items-center justify-between gap-3 border-[3px] px-3.5 py-2.5 text-[12px] font-semibold uppercase tracking-[0.18em] transition-colors',
                                'border-esmalte bg-esmalte text-tinta hover:border-esmalte-hondo hover:bg-esmalte-hondo focus-visible:outline-papel' => $isMensual,
                                'border-tinta bg-tinta text-papel hover:border-papel hover:bg-papel hover:text-rojo focus-visible:outline-papel' => $isFeatured,
                                'border-rojo bg-rojo text-papel hover:border-rojo-hondo hover:bg-rojo-hondo' => $isSuelta,
                            ])
                        >
                            <span>{{ $plan['cta'] }}</span>
                            <span>WhatsApp<span class="sr-only"> · {{ $plan['name'] }}</span></span>
                        </a>

                        <span aria-hidden="true" class="absolute bottom-[72px] right-3 h-9 w-2 bg-current opacity-50"></span>
                    </article>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 border-t-[3px] border-tinta pt-4 text-[12px] uppercase tracking-[0.16em] text-tinta/75">
                <span>No se cobra matrícula, inscripción ni permanencia mínima</span>
                <span>L–V {{ $weekdays['open'] }}–{{ $weekdays['close'] }} · S {{ $saturday['open'] }}–{{ $saturday['close'] }}</span>
            </div>
        </div>
    </section>

    {{-- Zócalo: las cinco dudas de precio --}}
    <section id="dudas" class="on-dark border-b-[3px] border-tinta bg-tinta text-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-12">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-papel/25 pb-4">
                <h2 class="font-display text-[clamp(2rem,3.6vw,2.75rem)] font-extrabold uppercase leading-[0.9]">
                    Lo que suele preguntarse
                </h2>
                <p class="text-[12px] uppercase tracking-[0.2em] text-papel/70">Políticas de demostración</p>
            </div>

            <div class="mt-6 grid gap-x-8 gap-y-7 sm:grid-cols-2 lg:grid-cols-5">
                @foreach (config('gym.price_notes') as $note)
                    <div class="border-t-[3px] border-rojo pt-3">
                        <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.05em] lg:min-h-[2.1em]">
                            {{ $note['title'] }}
                        </h3>
                        <p class="mt-2 text-[16px] leading-snug text-papel/75">{{ $note['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cierre: la primera visita --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    Si ninguna te calza,<br>ven a probar.
                </h2>
                <p class="mt-5 max-w-[44ch] text-[18px] leading-relaxed text-papel/80">
                    La primera visita es gratis: entras, ves la sala y decides después. Si prefieres, escríbenos
                    y te decimos qué hay libre esta semana.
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
