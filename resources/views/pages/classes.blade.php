@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');
    $classWhen = fn (array $class): array => $class['slug'] === 'musculacion'
        ? [
            $weekdays['short'].' '.$weekdays['open'].'–'.$weekdays['close'],
            $saturday['short'].' '.$saturday['open'].'–'.$saturday['close'],
        ]
        : $class['when'];
    $weekdaySlots = collect(config('gym.schedule.weekdays'))->map(fn (array $slot): string => ltrim($slot['start'], '0').' '.$slot['title']);
    $saturdaySlots = collect(config('gym.schedule.saturday'))->map(fn (array $slot): string => ltrim($slot['start'], '0').' '.$slot['title']);
    $steps = [
        [
            'title' => 'Eliges una clase y escribes',
            'body' => 'Nos dices qué te llama la atención y te confirmamos el horario libre de esta semana.',
        ],
        [
            'title' => 'Llegas 10 minutos antes',
            'body' => 'Te mostramos la sala, el vestuario y dónde dejar tus cosas. No hay inscripción ni matrícula.',
        ],
        [
            'title' => 'Pruebas la clase',
            'body' => 'No pagas nada ese día. Si te gusta, eliges plan; si no, te vas sin compromiso.',
        ],
    ];
    $chooser = [
        ['goal' => 'Si vienes de cero', 'class' => 'Funcional'],
        ['goal' => 'Si quieres cardio sin impacto', 'class' => 'Spinning'],
        ['goal' => 'Si quieres moverte y bailar', 'class' => 'Baile'],
        ['goal' => 'Si quieres tu propia rutina', 'class' => 'Musculación libre'],
    ];
@endphp

<x-layout>
    {{-- Programa: una hoja prendida al muro --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-300 px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Clases grupales<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[10px] uppercase tracking-[0.2em]">
                    Horarios y precios de demostración
                </p>
            </div>

            <div class="relative mt-10">
                <span aria-hidden="true" class="absolute -top-2.25 left-8 z-10 h-4.5] w-4.5 rounded-full border-[3px] border-tinta bg-tinta lg:left-12">
                    <span class="absolute left-0.75 top-0.75 h-1 w-1 rounded-full bg-papel/70"></span>
                </span>
                <span aria-hidden="true" class="absolute -top-2.25 right-8 z-10 h-4.5 w-4.5 rounded-full border-[3px] border-tinta bg-tinta lg:right-12">
                    <span class="absolute left-0.75 top-0.75 h-1 w-1 rounded-full bg-papel/70"></span>
                </span>

                <div class="border-[3px] border-tinta bg-papel shadow-[0_26px_44px_-32px_rgba(22,19,15,0.9)]">
                    <div class="flex flex-wrap items-end justify-between gap-2 border-b-[3px] border-tinta px-5 py-4 lg:px-6">
                        <h2 class="font-display text-[27px] font-extrabold uppercase leading-none tracking-wider">
                            Programa de clases en Huancayo
                        </h2>
                        <p class="text-[9px] uppercase tracking-[0.2em] text-tinta/70">Sala 1 y Sala 2 · Huancayo</p>
                    </div>

                    <div class="grid grid-cols-1 divide-y-[3px] divide-dashed divide-tinta/40 lg:grid-cols-4 lg:divide-x-[3px] lg:divide-y-0">
                        @foreach (config('gym.classes') as $class)
                            <article id="clase-{{ $class['slug'] }}" class="group flex flex-col p-5 lg:p-6">
                                <p class="text-[9px] font-semibold uppercase tracking-[0.22em] text-tinta/70">
                                    {{ $class['room'] }} · {{ $class['duration'] }}
                                </p>

                                <h3 class="mt-1 font-display text-[clamp(1.9rem,2.6vw,2.25rem)] font-extrabold uppercase leading-[0.9]">
                                    {{ $class['name'] }}
                                </h3>

                                <p class="mt-2 text-[12.5px] leading-snug text-tinta/80">{{ $class['summary'] }}</p>

                                <p class="mt-3 border-t border-tinta/20 pt-2 text-[11px] leading-snug">
                                    <span class="font-semibold uppercase tracking-[0.12em] text-tinta/70">Se trabaja</span><br>
                                    {{ $class['work'] }}
                                </p>

                                <p class="mt-2 text-[11px] leading-snug text-tinta/70">
                                    <span class="font-semibold uppercase tracking-[0.12em] text-tinta/70">Para quién</span><br>
                                    {{ $class['who'] }}
                                </p>

                                <p class="mt-3 border-t-2 border-tinta pt-2 text-[10px] font-semibold uppercase leading-relaxed tracking-[0.14em]">
                                    @foreach ($classWhen($class) as $when)
                                        <span class="block">{{ $when }}</span>
                                    @endforeach
                                </p>

                                <p class="mt-2 text-[10.5px] leading-snug text-tinta/70">
                                    <span class="font-semibold text-tinta/80">Qué llevar:</span> {{ $class['bring'] }}
                                </p>

                                <div class="mt-auto pt-5">
                                    <a
                                        href="{{ $whatsapp.urlencode($class['message']) }}"
                                        class="-mx-5 -mb-5 flex items-end justify-between gap-3 border-t-[3px] border-dashed border-tinta bg-rojo px-5 pb-3 pt-2.5 text-papel transition-colors group-hover:border-solid group-hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta lg:-mx-6 lg:-mb-6 lg:px-6"
                                    >
                                        <span>
                                            <span class="block font-display text-xl font-extrabold uppercase leading-none tracking-[0.03em]">Reservar</span>
                                            <span class="mt-0.5 block text-[9px] uppercase tracking-[0.16em] text-papel">WhatsApp</span>
                                        </span>
                                        <span class="border-b border-papel/70 pb-0.5 text-[9px] font-semibold uppercase tracking-[0.18em]">
                                            Escríbenos<span class="sr-only"> · {{ $class['name'] }}</span>
                                        </span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="flex flex-col gap-3 border-t-[3px] border-tinta bg-tinta px-5 py-3.5 text-papel sm:flex-row sm:items-start sm:justify-between sm:gap-6 lg:px-6">
                        <p class="text-[10px] uppercase leading-relaxed tracking-[0.12em] sm:flex-1">
                            <span class="font-bold text-esmalte">La semana:</span>
                            L–V {{ $weekdaySlots->implode(' · ') }} ·
                            S {{ $saturdaySlots->implode(' · ') }} ·
                            Musculación libre todo el horario.
                        </p>

                        <div class="shrink-0 sm:text-right">
                            <p class="text-[9px] uppercase tracking-[0.16em]">Primera visita gratis</p>
                            <p class="text-[9px] uppercase tracking-[0.16em] text-papel/65">Clase suelta S/ 10</p>
                            <a
                                href="{{ route('schedule') }}"
                                class="mt-1.5 inline-flex items-center gap-1 border-b border-esmalte pb-0.5 text-[9px] uppercase tracking-[0.16em] text-esmalte transition-colors hover:border-papel hover:text-papel"
                            >
                                Ver horario completo
                                <x-icon name="arrow" class="h-3 w-3" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Hoja de instrucciones: cómo empezar y cuál elegir --}}
    <section class="border-b-[3px] border-tinta bg-papel">
        <div class="mx-auto max-w-300 px-5 py-12">
            <div class="flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-tinta pb-4">
                <h2 class="font-display text-[clamp(2rem,3.6vw,2.75rem)] font-extrabold uppercase leading-[0.9]">
                    Cómo empezar
                </h2>
                <p class="text-[10px] uppercase tracking-[0.2em] text-tinta/70">Sin inscripción ni matrícula</p>
            </div>

            <div class="mt-6 grid gap-10 lg:grid-cols-[1.35fr_1fr]">
                <ol class="grid list-none gap-0">
                    @foreach ($steps as $index => $step)
                        <li class="grid grid-cols-[auto_1fr] gap-5 border-t-[3px] border-tinta py-4 first:border-t-0 first:pt-0">
                            <span aria-hidden="true" class="font-display text-[42px] font-extrabold leading-none">{{ $index + 1 }}</span>
                            <div>
                                <h3 class="font-display text-xl font-bold uppercase leading-none tracking-[0.03em]">{{ $step['title'] }}</h3>
                                <p class="mt-1.5 text-[13px] leading-snug text-tinta/75">{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <aside class="border-[3px] border-tinta bg-papel-hondo p-5">
                    <h3 class="font-display text-xl font-extrabold uppercase leading-none tracking-[0.03em]">¿Cuál elijo?</h3>

                    <dl class="mt-3">
                        @foreach ($chooser as $choice)
                            <div class="border-t border-tinta/20 py-2 first:border-t-0 first:pt-0">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.12em] text-tinta/70">{{ $choice['goal'] }}</dt>
                                <dd class="text-[13px] leading-snug">{{ $choice['class'] }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <p class="mt-4 border-t-2 border-tinta pt-3 text-[11px] leading-snug text-tinta/70">
                        Si ya entrenas, puedes entrar directo a musculación en cualquier horario. No hay inscripción.
                    </p>

                    <a
                        href="{{ route('pricing') }}"
                        class="mt-3 inline-flex items-center gap-1.5 border-b border-tinta pb-0.5 text-[10px] font-semibold uppercase tracking-[0.16em] transition-colors hover:border-rojo"
                    >
                        Ver tarifas
                        <x-icon name="arrow" class="h-3.5 w-3.5" />
                    </a>
                </aside>
            </div>
        </div>
    </section>

    {{-- Cierre: la primera visita --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-300 gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    Ven a probar.<br>No pagas ese día.
                </h2>
                <p class="mt-5 max-w-[44ch] text-[16px] leading-relaxed text-papel/80">
                    La primera visita es gratis: entras, ves la sala y pruebas la clase que elijas. Si después quieres
                    seguir, eliges plan; no hay inscripción.
                </p>

                <a
                    href="{{ $trialUrl }}"
                    class="mt-7 inline-flex items-center gap-3 border-[3px] border-papel bg-rojo px-5 py-3.5 text-papel transition-colors hover:bg-rojo-hondo"
                >
                    <x-icon name="whatsapp" class="h-7 w-7" />
                    <span>
                        <span class="block font-display text-2xl font-extrabold uppercase leading-none tracking-[0.03em]">Reservar prueba</span>
                        <span class="mt-1 block text-[10px] uppercase tracking-[0.18em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:pt-2">
                <div>
                    <p class="flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-papel/75">
                        <x-icon name="pin" class="h-4 w-4" />
                        Dirección
                    </p>
                    <p class="mt-2.5 text-[16px] leading-snug">{{ config('gym.address') }}</p>
                    <a
                        href="{{ config('gym.maps_url') }}"
                        class="mt-2.5 inline-flex items-center gap-1.5 border-b border-papel/40 pb-0.5 text-[10px] uppercase tracking-[0.16em] transition-colors hover:border-papel"
                    >
                        Cómo llegar
                        <x-icon name="arrow" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div>
                    <p class="flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-papel/75">
                        <x-icon name="clock" class="h-4 w-4" />
                        Horario
                    </p>
                    <ul class="mt-2.5 space-y-1 text-[13px] leading-snug">
                        <li>Lunes a viernes · {{ $weekdays['open'] }}–{{ $weekdays['close'] }}</li>
                        <li>Sábado · {{ $saturday['open'] }}–{{ $saturday['close'] }}</li>
                        <li class="text-papel/70">Domingo cerrado</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-layout>
