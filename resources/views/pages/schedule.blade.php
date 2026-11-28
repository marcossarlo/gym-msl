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
        [
            'label' => $weekdays['label'],
            'short' => 'lunes a viernes',
            'open' => $weekdays['open'],
            'close' => $weekdays['close'],
            'slots' => config('gym.schedule.weekdays'),
            'always' => config('gym.schedule.always.weekdays'),
            'today' => ! $isSaturday && ! $isSunday,
        ],
        [
            'label' => $saturday['label'],
            'short' => 'sábado',
            'open' => $saturday['open'],
            'close' => $saturday['close'],
            'slots' => config('gym.schedule.saturday'),
            'always' => config('gym.schedule.always.saturday'),
            'today' => $isSaturday,
        ],
    ];

    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $bookUrl = $whatsapp.urlencode('Hola, quiero reservar una clase en '.config('gym.name').'. ¿Qué hay libre esta semana?');
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $slotUrl = fn (array $slot, string $day): string => $whatsapp.urlencode('Hola, quiero reservar '.$slot['title'].' ('.$day.') a las '.$slot['start'].' en '.config('gym.name').'.');
@endphp

<x-layout>
    {{-- Cabecera: el tablero empieza con el estado de ahora --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Horario del gimnasio<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[12px] uppercase tracking-[0.2em]">
                    Horarios de demostración
                </p>
            </div>

            <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                <p class="flex items-start gap-2 text-[14px] uppercase tracking-[0.14em] text-tinta/75">
                    <span @class([
                        'mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full',
                        'bg-azul' => $isOpen,
                        'bg-rojo' => ! $isOpen,
                    ])></span>
                    <span>{{ $status }}</span>
                </p>

                <a
                    id="reservar-horario"
                    href="{{ $bookUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Reservar una clase</span>
                        <span class="mt-0.5 block text-[12px] uppercase tracking-[0.16em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Tablero: la semana medida sobre el horario de apertura --}}
    <section class="border-b-[3px] border-tinta bg-papel">
        <div class="mx-auto max-w-[1200px] px-5 py-12">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-tinta pb-4">
                <h2 class="font-display text-[clamp(2rem,3.6vw,2.75rem)] font-extrabold uppercase leading-[0.9]">
                    El tablero de la semana
                </h2>

                <div class="flex flex-wrap gap-x-4 gap-y-2 text-[12px] uppercase tracking-[0.16em] text-tinta/70">
                    <span class="flex items-center gap-1.5">
                        <span class="h-3 w-3 bg-azul"></span>
                        Clase
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-3 w-3 border border-tinta/40 bg-[repeating-linear-gradient(45deg,rgba(22,19,15,0.14)_0_4px,transparent_4px_8px)]"></span>
                        Cerrado
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="h-3 w-[3px] bg-rojo"></span>
                        Ahora
                    </span>
                </div>
            </div>

            <div class="mt-6 grid gap-8">
                @foreach ($rows as $row)
                    @php
                        $openPercent = $percent($row['open']);
                        $closePercent = $percent($row['close']);
                    @endphp

                    <div class="min-w-0 border-[3px] border-tinta">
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

                            <div class="relative mt-1 h-10 border-2 border-tinta/30 bg-papel-hondo">
                                @if ($openPercent > 0)
                                    <span
                                        aria-hidden="true"
                                        class="absolute inset-y-0 left-0 bg-[repeating-linear-gradient(45deg,rgba(22,19,15,0.14)_0_4px,transparent_4px_8px)]"
                                        style="width: {{ $openPercent }}%"
                                    ></span>
                                @endif

                                @if ($closePercent < 100)
                                    <span
                                        aria-hidden="true"
                                        class="absolute inset-y-0 right-0 bg-[repeating-linear-gradient(45deg,rgba(22,19,15,0.14)_0_4px,transparent_4px_8px)]"
                                        style="width: {{ 100 - $closePercent }}%"
                                    ></span>
                                @endif

                                @foreach ($row['slots'] as $slot)
                                    <span
                                        aria-hidden="true"
                                        class="absolute inset-y-0 bg-azul"
                                        style="left: {{ $percent($slot['start']) }}%; width: {{ $percent($slot['end']) - $percent($slot['start']) }}%"
                                    ></span>
                                @endforeach

                                @if ($row['today'])
                                    <span aria-hidden="true" class="absolute -bottom-1 -top-1 w-[3px] bg-rojo" style="left: {{ $nowPercent }}%"></span>
                                @endif
                            </div>

                            <ul class="mt-4 divide-y divide-tinta/15">
                                @foreach ($row['slots'] as $slot)
                                    <li class="flex flex-wrap items-center gap-x-3 gap-y-1 py-2.5">
                                        <span class="whitespace-nowrap font-display text-lg leading-none tabular-nums">
                                            {{ $slot['start'] }}–{{ $slot['end'] }}
                                        </span>
                                        <span>
                                            <span class="block text-[16px] font-semibold leading-tight">{{ $slot['title'] }}</span>
                                            <span class="mt-0.5 block text-[12px] uppercase tracking-[0.14em] text-tinta/70">{{ $slot['room'] }} · 60 min</span>
                                        </span>
                                        <a
                                            href="{{ $slotUrl($slot, $row['short']) }}"
                                            class="ml-auto inline-flex items-center gap-1 border-b border-tinta pb-0.5 text-[14px] font-semibold uppercase tracking-[0.16em] transition-colors hover:border-rojo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                                            aria-label="Reservar {{ $slot['title'] }}, {{ $row['short'] }} a las {{ $slot['start'] }} por WhatsApp"
                                        >
                                            Reservar
                                            <x-icon name="arrow" class="h-3 w-3" />
                                        </a>
                                    </li>
                                @endforeach

                                <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                    <span class="text-[16px] leading-snug text-tinta/75">{{ $row['always'] }}</span>
                                    <a
                                        href="{{ route('classes') }}#clase-musculacion"
                                        class="inline-flex items-center gap-1 border-b border-tinta pb-0.5 text-[14px] font-semibold uppercase tracking-[0.16em] transition-colors hover:border-rojo"
                                    >
                                        Ver clase
                                        <x-icon name="arrow" class="h-3 w-3" />
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-[3px] border-tinta bg-papel-hondo px-4 py-3">
                <p class="font-display text-xl font-bold uppercase leading-none tracking-[0.04em]">Domingo</p>
                <p class="text-[14px] uppercase tracking-[0.16em] text-tinta/70">Cerrado · abrimos el lunes a las {{ $weekdays['open'] }}</p>
            </div>

            <p class="mt-5 border-t border-tinta/20 pt-3 text-[14px] uppercase tracking-[0.14em] text-tinta/70">
                El tablero mide el horario de Huancayo; la línea roja marca la hora actual.
            </p>
        </div>
    </section>

    {{-- Cierre: la primera visita --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    Si es tu primera vez,<br>no pagas la clase.
                </h2>
                <p class="mt-5 max-w-[44ch] text-[18px] leading-relaxed text-papel/80">
                    Ven a la hora que puedas, prueba la sala y decide después. Si prefieres, escríbenos y te decimos
                    qué hay libre esta semana.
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
