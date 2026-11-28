@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');
    $classHours = collect(config('gym.classes'))->mapWithKeys(
        fn (array $class): array => [$class['slug'] => implode(' · ', $class['when'])],
    );
    $roles = [
        [
            'initial' => 'M',
            'room' => 'Sala 1',
            'name' => 'Musculación',
            'task' => 'Rutina inicial, técnica y cargas.',
            'shift' => 'Todo el horario',
            'when' => $weekdays['short'].' '.$weekdays['open'].'–'.$weekdays['close'],
        ],
        [
            'initial' => 'F',
            'room' => 'Sala 2',
            'name' => 'Funcional',
            'task' => 'Circuito con opciones suaves.',
            'shift' => $classHours['funcional'],
            'when' => '60 min',
        ],
        [
            'initial' => 'S',
            'room' => 'Sala 1',
            'name' => 'Spinning',
            'task' => 'Ritmo, piernas y bicicleta.',
            'shift' => $classHours['spinning'],
            'when' => '60 min',
        ],
        [
            'initial' => 'B',
            'room' => 'Sala 2',
            'name' => 'Baile',
            'task' => 'Coreografía paso a paso.',
            'shift' => $classHours['baile'],
            'when' => '60 min',
        ],
    ];
@endphp

<x-layout>
    {{-- El muro de iniciales --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-4">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Entrenadores<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[12px] uppercase tracking-[0.2em]">
                    Equipo de demostración
                </p>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-5">
                <p class="max-w-[54ch] text-[16px] leading-relaxed text-tinta/80">
                    Cuatro roles, una sola forma de enseñar: rutina inicial, opciones suaves y cero venta de suplementos.
                </p>

                <a
                    id="visita-equipo"
                    href="{{ $trialUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Reservar una visita</span>
                        <span class="mt-0.5 block text-[12px] uppercase tracking-[0.16em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($roles as $role)
                    <article class="flex min-h-[240px] flex-col border-[3px] border-tinta bg-papel p-4 sm:min-h-[300px] lg:min-h-[438px]">
                        <p class="text-[12px] uppercase tracking-[0.2em] text-tinta/70">{{ $role['room'] }}</p>

                        <p class="mt-1 font-display text-[clamp(7rem,14vw,12.75rem)] font-extrabold leading-[0.78] tracking-[-0.02em]">
                            {{ $role['initial'] }}
                        </p>

                        <h2 class="mt-1 font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.02em]">
                            {{ $role['name'] }}
                        </h2>

                        <p class="mt-1.5 text-[15px] leading-snug text-tinta/75">{{ $role['task'] }}</p>

                        <p class="mt-auto border-t-2 border-tinta pt-2 text-[14px] font-bold uppercase leading-relaxed tracking-[0.12em]">
                            {{ $role['shift'] }}<span class="block font-normal text-tinta/65">{{ $role['when'] }}</span>
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- La promesa, al pie del muro --}}
    <section class="on-dark bg-tinta text-papel">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-3 px-5 py-4">
            <p class="text-[14px] uppercase tracking-[0.16em]">
                <span class="font-bold text-esmalte">La rutina inicial va incluida</span> · no hay venta de suplementos
            </p>
            <a
                href="{{ route('classes') }}"
                class="inline-flex items-center gap-1.5 border-b border-esmalte pb-0.5 text-[14px] font-semibold uppercase tracking-[0.18em] text-esmalte transition-colors hover:border-papel hover:text-papel"
            >
                Ver clases
                <x-icon name="arrow" class="h-3.5 w-3.5" />
            </a>
        </div>
    </section>
</x-layout>
