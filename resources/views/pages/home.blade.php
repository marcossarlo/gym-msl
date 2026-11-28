@php
    $now = now(config('gym.timezone'));
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');

    $isSaturday = $now->isSaturday();
    $isSunday = $now->isSunday();

    $openAt = $isSaturday ? $saturday['open'] : $weekdays['open'];
    $closeAt = $isSaturday ? $saturday['close'] : $weekdays['close'];

    $isOpen = ! $isSunday && $now->format('H:i') >= $openAt && $now->format('H:i') < $closeAt;

    $status = match (true) {
        $isOpen => 'Abierto ahora · cerramos a las '.$closeAt,
        $isSunday => 'Cerrado · abrimos el lunes a las '.$weekdays['open'],
        $now->format('H:i') < $openAt => 'Cerrado · abrimos hoy a las '.$openAt,
        $isSaturday => 'Cerrado · abrimos el lunes a las '.$weekdays['open'],
        default => 'Cerrado · abrimos mañana a las '.($now->isFriday() ? $saturday['open'] : $weekdays['open']),
    };

    $axisStart = (int) substr($weekdays['open'], 0, 2) * 60;
    $axisEnd = (int) substr($weekdays['close'], 0, 2) * 60;
    $axisMinutes = max(1, $axisEnd - $axisStart);

    $axisLabels = collect(range(0, 4))
        ->map(fn (int $step): string => (string) (int) (($axisStart + $axisMinutes * $step / 4) / 60))
        ->all();

    $percent = function (string $time) use ($axisStart, $axisMinutes): float {
        $minutes = (int) substr($time, 0, 2) * 60 + (int) substr($time, 3, 2);

        return max(0, min(100, ($minutes - $axisStart) / $axisMinutes * 100));
    };

    $nowPercent = max(0, min(100, (($now->hour * 60 + $now->minute) - $axisStart) / $axisMinutes * 100));

    $rows = [
        'weekdays' => [
            'label' => $weekdays['label'],
            'open' => $weekdays['open'],
            'close' => $weekdays['close'],
            'slots' => config('gym.schedule.weekdays'),
            'always' => config('gym.schedule.always.weekdays'),
            'today' => ! $isSaturday && ! $isSunday,
        ],
        'saturday' => [
            'label' => $saturday['label'],
            'open' => $saturday['open'],
            'close' => $saturday['close'],
            'slots' => config('gym.schedule.saturday'),
            'always' => config('gym.schedule.always.saturday'),
            'today' => $isSaturday,
        ],
    ];

    $whatsappUrl = 'https://wa.me/'.config('gym.whatsapp').'?text='.urlencode(config('gym.whatsapp_message'));
@endphp

<x-layout>
    {{-- Muro: el tarifario es la obra --}}
    <section class="relative border-b-[3px] border-tinta">
        <div aria-hidden="true" class="pointer-events-none absolute inset-4 hidden border-2 border-tinta/20 lg:block"></div>

        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 pb-12 pt-10 lg:grid-cols-12 lg:gap-8 lg:pb-14 lg:pt-12">
            <div class="min-w-0 lg:col-span-7">
                <p class="mb-4 text-[12px] uppercase tracking-[0.24em] text-tinta/80">
                    El precio está en la pared
                </p>

                <h1 class="max-w-[13ch] font-display text-[clamp(3.1rem,6.4vw,6rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Tu gimnasio<br>en Huancayo.
                </h1>

                <p class="mt-5 max-w-[46ch] text-[18px] leading-relaxed text-tinta/80">
                    Musculación con alguien que te corrige y clases grupales a media cuadra del mercado.
                    Sin matrícula, sin contrato de un año, sin letra chica.
                </p>

                <a
                    id="hero-cta-mobile"
                    href="{{ $whatsappUrl }}"
                    class="mt-6 flex items-center justify-between gap-4 border-[3px] border-tinta bg-rojo px-5 py-3.5 text-papel transition-colors hover:bg-rojo-hondo lg:hidden"
                >
                    <span>
                        <span class="block font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.03em]">Escríbenos</span>
                        <span class="mt-1 block text-[12px] uppercase tracking-[0.18em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                    <x-icon name="whatsapp" class="h-7 w-7" />
                </a>

                <div class="mt-8 max-w-[640px] border-[3px] border-tinta bg-papel shadow-[0_26px_44px_-32px_rgba(22,19,15,0.9)]">
                    <div class="flex items-center justify-between gap-4 border-b-[3px] border-tinta bg-tinta px-4 py-2 text-[14px] uppercase tracking-[0.22em] text-papel">
                        <span>Tarifario</span>
                        <span class="text-papel/60">Cifras de demostración</span>
                    </div>

                    @foreach (config('gym.plans') as $plan)
                        <a
                            href="#plan-{{ $plan['slug'] }}"
                            @class([
                                'group flex items-baseline justify-between gap-4 border-b-[3px] border-tinta px-4 py-3 last:border-b-0',
                                'bg-rojo text-papel hover:bg-rojo-hondo' => $plan['featured'],
                                'hover:bg-papel-hondo' => ! $plan['featured'],
                            ])
                        >
                            <span class="min-w-0">
                                <span class="block font-display text-[27px] font-bold uppercase leading-none tracking-[0.02em]">
                                    {{ $plan['name'] }}
                                </span>
                                <span @class([
                                    'mt-1 block text-[12px] uppercase tracking-[0.14em]',
                                    'text-papel' => $plan['featured'],
                                    'text-tinta-suave' => ! $plan['featured'],
                                ])>
                                    {{ $plan['summary'] }}
                                </span>
                            </span>

                            <span class="flex shrink-0 items-baseline gap-1.5">
                                <span @class([
                                    'text-[12px] uppercase tracking-[0.14em]',
                                    'text-papel' => $plan['featured'],
                                    'text-tinta/80' => ! $plan['featured'],
                                ])>S/</span>
                                <span class="font-display text-[42px] font-extrabold leading-none tabular-nums">
                                    {{ $plan['price'] }}
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>

                <p class="mt-3 flex items-start gap-2 text-[16px] leading-snug text-tinta/70">
                    <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 text-azul" />
                    Si algo no está en esa lista, no se cobra. El tarifario completo está más abajo.
                </p>
            </div>

            <div class="min-w-0 lg:col-span-5">
                <figure class="border-[3px] border-tinta bg-tinta p-2.5">
                    <div class="border-[3px] border-tinta">
                        <img
                            src="{{ asset(config('gym.zones.0.photo')) }}"
                            alt="{{ config('gym.zones.0.alt') }}"
                            width="1600"
                            height="1200"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            class="block aspect-[4/3] w-full object-cover"
                        >
                    </div>
                    <figcaption class="mt-2.5 px-0.5">
                        <span class="font-display text-lg font-bold uppercase leading-none tracking-[0.06em] text-papel">Sala 1 · Musculación</span>
                    </figcaption>
                </figure>

                <a
                    id="hero-cta"
                    href="{{ $whatsappUrl }}"
                    class="mt-4 hidden items-center justify-between gap-4 border-[3px] border-tinta bg-rojo px-5 py-4 text-papel transition-colors hover:bg-rojo-hondo lg:flex"
                >
                    <span>
                        <span class="block font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.03em]">Escríbenos</span>
                        <span class="mt-1 block text-[12px] uppercase tracking-[0.18em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                    <x-icon name="whatsapp" class="h-8 w-8" />
                </a>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 border-t-[3px] border-tinta pt-3 text-[12px] uppercase tracking-[0.14em] text-tinta/70">
                    <span>{{ $weekdays['short'] }} {{ $weekdays['open'] }}–{{ $weekdays['close'] }}</span>
                    <span>{{ $saturday['short'] }} {{ $saturday['open'] }}–{{ $saturday['close'] }}</span>
                    <span class="inline-flex items-center gap-2 text-tinta">
                        <span @class([
                            'h-2.5 w-2.5 rounded-full',
                            'bg-azul' => $isOpen,
                            'bg-rojo' => ! $isOpen,
                        ])></span>
                        {{ $isOpen ? 'Abierto ahora' : 'Cerrado ahora' }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- La sala por zonas --}}
    <section class="on-dark border-b-[3px] border-tinta bg-tinta text-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 class="font-display text-[clamp(2.4rem,4.4vw,3.6rem)] font-extrabold uppercase leading-[0.9]">
                    La sala, por dentro
                </h2>
                <p class="max-w-[44ch] text-base leading-relaxed text-papel/70">
                    Tres zonas, una sola cuota. Nada de salas premium ni suplementos a la venta en el mostrador.
                </p>
            </div>

            <div class="zone-grid mt-8 grid gap-4 sm:grid-cols-3">
                @foreach (config('gym.zones') as $zone)
                    <figure class="zone border-[3px] border-papel/25 bg-[#211c15] p-2">
                        <img
                            src="{{ asset($zone['photo']) }}"
                            alt="{{ $zone['alt'] }}"
                            width="1600"
                            height="1200"
                            loading="lazy"
                            decoding="async"
                            class="block aspect-[4/3] w-full border-2 border-papel/15 object-cover"
                        >
                        <figcaption class="px-1 pb-1 pt-2.5">
                            <span class="block font-display text-xl font-bold uppercase leading-none tracking-[0.05em]">
                                {{ $zone['label'] }}
                            </span>
                            <span class="mt-1.5 block text-[14px] leading-snug text-papel/60">{{ $zone['detail'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tarifario completo --}}
    <section id="tarifas" class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 class="font-display text-[clamp(2.4rem,4.4vw,3.6rem)] font-extrabold uppercase leading-[0.9]">
                    El tarifario completo
                </h2>
                <p class="max-w-[44ch] text-base leading-relaxed text-tinta/75">
                    Tres formas de entrar y lo que incluye cada una. La trimestral es la que más se lleva porque
                    sale menos por mes, no porque tenga un cartel que lo diga.
                </p>
            </div>

            <div class="mt-8 border-[3px] border-tinta bg-papel">
                @foreach (config('gym.plans') as $plan)
                    <article
                        id="plan-{{ $plan['slug'] }}"
                        class="grid gap-5 border-b-[3px] border-tinta p-5 last:border-b-0 md:grid-cols-[1fr_1.25fr_auto] md:items-start md:gap-8 md:p-6"
                    >
                        <div>
                            <h3 class="font-display text-[34px] font-extrabold uppercase leading-none tracking-[0.02em]">
                                {{ $plan['name'] }}
                            </h3>
                            <p class="mt-2 text-[16px] leading-snug text-tinta/70">{{ $plan['summary'] }}</p>
                        </div>

                        <ul class="space-y-1.5 text-[16px] leading-snug">
                            @foreach ($plan['includes'] as $item)
                                <li class="flex gap-2">
                                    <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 text-azul" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="flex items-baseline gap-2 md:flex-col md:items-end md:gap-1">
                            <span class="font-display text-[52px] font-extrabold leading-none tabular-nums">S/ {{ $plan['price'] }}</span>
                            <span class="text-[12px] uppercase tracking-[0.18em] text-tinta/60">{{ $plan['unit'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div class="border-[3px] border-tinta bg-papel p-5">
                    <h3 class="font-display text-2xl font-extrabold uppercase leading-none">Lo que no cobramos</h3>
                    <p class="mt-3 text-[16px] leading-relaxed text-tinta/70">
                        No hay inscripción, no hay cuota de mantenimiento y no te pedimos firmar un año.
                        Si un cobro no aparece en el tarifario, no existe.
                    </p>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach (config('gym.not_charged') as $item)
                            <li class="border-2 border-tinta/25 px-2.5 py-1 text-[12px] uppercase tracking-[0.14em] text-tinta/75">
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="border-[3px] border-tinta bg-rojo p-5 text-papel">
                    <h3 class="font-display text-2xl font-extrabold uppercase leading-none">La primera visita es gratis</h3>
                    <p class="mt-3 text-[16px] leading-relaxed text-papel">
                        Ven a la hora que puedas, prueba la sala y decide después. No anotamos tu número para llamarte.
                    </p>
                    <a
                        href="{{ $whatsappUrl }}"
                        class="mt-4 inline-flex items-center gap-2 border-2 border-papel px-3 py-2 text-[12px] font-semibold uppercase tracking-[0.16em] transition-colors hover:bg-papel hover:text-rojo"
                    >
                        Reservar por WhatsApp
                        <x-icon name="arrow" class="h-4 w-4" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Horario medido --}}
    <section id="horario" class="border-b-[3px] border-tinta bg-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <h2 class="font-display text-[clamp(2.4rem,4.4vw,3.6rem)] font-extrabold uppercase leading-[0.9]">
                    Horario de clases y musculación
                </h2>
                <p class="flex items-start gap-2 text-[14px] uppercase tracking-[0.14em] text-tinta/75">
                    <span @class([
                        'mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full',
                        'bg-azul' => $isOpen,
                        'bg-rojo' => ! $isOpen,
                    ])></span>
                    <span>{{ $status }}</span>
                </p>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($rows as $key => $row)
                    @php
                        $openPercent = $percent($row['open']);
                        $closePercent = $percent($row['close']);
                    @endphp

                    <div class="border-[3px] border-tinta">
                        <div class="flex items-center justify-between gap-3 border-b-[3px] border-tinta bg-tinta px-4 py-2 text-papel">
                            <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.04em]">{{ $row['label'] }}</h3>
                            <span class="text-[12px] uppercase tracking-[0.16em] text-papel/70">{{ $row['open'] }}–{{ $row['close'] }}</span>
                        </div>

                        <div class="px-4 pb-4 pt-4">
                            <div class="flex justify-between text-[12px] uppercase tracking-[0.12em] text-tinta/65">
                                @foreach ($axisLabels as $label)
                                    <span>{{ $label }}</span>
                                @endforeach
                            </div>

                            <div class="relative mt-1 h-9 border-2 border-tinta/30 bg-papel-hondo">
                                {{-- tramo cerrado antes de abrir --}}
                                @if ($openPercent > 0)
                                    <span
                                        class="absolute inset-y-0 left-0 bg-[repeating-linear-gradient(45deg,rgba(22,19,15,0.14)_0_4px,transparent_4px_8px)]"
                                        style="width: {{ $openPercent }}%"
                                    ></span>
                                @endif

                                {{-- tramo cerrado después de cerrar --}}
                                @if ($closePercent < 100)
                                    <span
                                        class="absolute inset-y-0 right-0 bg-[repeating-linear-gradient(45deg,rgba(22,19,15,0.14)_0_4px,transparent_4px_8px)]"
                                        style="width: {{ 100 - $closePercent }}%"
                                    ></span>
                                @endif

                                @foreach ($row['slots'] as $slot)
                                    <span
                                        class="absolute inset-y-0 bg-azul/85"
                                        style="left: {{ $percent($slot['start']) }}%; width: {{ $percent($slot['end']) - $percent($slot['start']) }}%"
                                    ></span>
                                @endforeach

                                @if ($row['today'] && $isOpen)
                                    <span class="absolute -bottom-1 -top-1 w-[3px] bg-rojo" style="left: {{ $nowPercent }}%"></span>
                                @endif
                            </div>

                            <ul class="mt-4 space-y-2">
                                @foreach ($row['slots'] as $slot)
                                    <li class="flex items-baseline gap-3 border-b border-tinta/15 pb-2 text-[16px]">
                                        <span class="w-[92px] shrink-0 font-display text-lg leading-none tabular-nums">
                                            {{ $slot['start'] }}–{{ $slot['end'] }}
                                        </span>
                                        <span class="flex-1 leading-snug">{{ $slot['title'] }}</span>
                                        <span class="text-[12px] uppercase tracking-[0.14em] text-tinta/70">{{ $slot['room'] }}</span>
                                    </li>
                                @endforeach

                                <li class="pt-1 text-[16px] leading-snug text-tinta/75">{{ $row['always'] }}</li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cierre --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-16 lg:grid-cols-[1.1fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.7rem,5.4vw,4.4rem)] font-extrabold uppercase leading-[0.88]">
                    Ven a verla.<br>No hace falta avisar.
                </h2>
                <p class="mt-5 max-w-[44ch] text-[18px] leading-relaxed text-papel/80">
                    Si prefieres, escríbenos y te decimos qué hay libre esta semana. Contestamos desde el local,
                    entre clase y clase.
                </p>

                <a
                    href="{{ $whatsappUrl }}"
                    class="mt-7 inline-flex items-center gap-3 border-[3px] border-papel bg-rojo px-5 py-3.5 text-papel transition-colors hover:bg-rojo-hondo"
                >
                    <x-icon name="whatsapp" class="h-7 w-7" />
                    <span>
                        <span class="block font-display text-2xl font-extrabold uppercase leading-none tracking-[0.03em]">Escríbenos</span>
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
                        <li>{{ $weekdays['label'] }} · {{ $weekdays['open'] }}–{{ $weekdays['close'] }}</li>
                        <li>{{ $saturday['label'] }} · {{ $saturday['open'] }}–{{ $saturday['close'] }}</li>
                        <li class="text-papel/70">Domingo cerrado</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-layout>
