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

    $entrada = collect(config('gym.zones'))->firstWhere('scene', 'entrada');

    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $contactUrl = $whatsapp.urlencode('Hola, quiero consultar por el gimnasio en '.config('gym.name').'.');
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
@endphp

<x-layout>
    {{-- Cabecera: el letrero de la puerta --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Contacto y ubicación<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[12px] uppercase tracking-[0.2em]">
                    Dirección de demostración
                </p>
            </div>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-5">
                <p class="max-w-[52ch] text-[18px] leading-relaxed text-tinta/80">
                    {{ $entrada['detail'] }}. Si tienes una duda antes de venir, escríbenos.
                </p>

                <a
                    id="contacto-whatsapp"
                    href="{{ $contactUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Escribir por WhatsApp</span>
                        <span class="mt-0.5 block text-[12px] uppercase tracking-[0.16em] text-papel">{{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- Letrero: dirección a escala de cartel y placa de horario --}}
    <section class="on-dark border-b-[3px] border-tinta bg-tinta text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.2fr_1fr] lg:gap-12">
            <div>
                <p class="text-[12px] font-semibold uppercase tracking-[0.22em] text-esmalte">La dirección</p>

                <p class="mt-2 font-display text-[clamp(2.6rem,5vw,4.25rem)] font-extrabold uppercase leading-[0.88]">
                    {{ config('gym.address') }}
                </p>

                <p class="mt-4 max-w-[42ch] text-[16px] leading-relaxed text-papel/70">
                    {{ $entrada['detail'] }}.
                </p>

                <a
                    href="{{ config('gym.maps_url') }}"
                    class="mt-4 inline-flex items-center gap-1.5 border-b border-papel/40 pb-0.5 text-[14px] uppercase tracking-[0.16em] transition-colors hover:border-papel"
                >
                    Abrir en Google Maps
                    <x-icon name="arrow" class="h-3.5 w-3.5" />
                </a>

                <div class="mt-7 border-[3px] border-papel/25">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b-[3px] border-papel/25 px-4 py-2.5">
                        <p class="flex items-start gap-2 text-[12px] uppercase tracking-[0.14em] text-papel/70">
                            <span @class([
                                'mt-1 h-2.5 w-2.5 shrink-0 rounded-full',
                                'bg-azul-claro' => $isOpen,
                                'bg-rojo' => ! $isOpen,
                            ])></span>
                            <span>{{ $status }}</span>
                        </p>
                        <p class="text-[12px] uppercase tracking-[0.18em] text-papel/50">Huancayo</p>
                    </div>

                    <dl class="divide-y divide-papel/15">
                        <div class="flex items-center justify-between gap-4 px-4 py-2.5">
                            <dt class="text-[12px] uppercase tracking-[0.14em] text-papel/60">Lunes a viernes</dt>
                            <dd class="font-display text-xl leading-none tabular-nums">{{ $weekdays['open'] }}–{{ $weekdays['close'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-4 py-2.5">
                            <dt class="text-[12px] uppercase tracking-[0.14em] text-papel/60">Sábado</dt>
                            <dd class="font-display text-xl leading-none tabular-nums">{{ $saturday['open'] }}–{{ $saturday['close'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-4 py-2.5">
                            <dt class="text-[12px] uppercase tracking-[0.14em] text-papel/60">Domingo</dt>
                            <dd class="font-display text-xl leading-none text-papel/55">Cerrado</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <figure class="self-start border-[3px] border-papel/25 bg-[#211c15] p-2">
                <div>
                    <img
                        src="{{ asset($entrada['photo']) }}"
                        alt="{{ $entrada['alt'] }}"
                        width="1600"
                        height="1200"
                        loading="lazy"
                        decoding="async"
                        class="block aspect-[4/3] w-full border-2 border-papel/15 object-cover"
                    >
                </div>
                <figcaption class="px-1 pb-1 pt-2.5 text-[14px] leading-snug text-papel/60">
                    La entrada, a media cuadra del mercado.
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- Cierre: la primera visita --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    Ven a probar.<br>No pagas ese día.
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

            <div class="lg:pt-2">
                <p class="text-[12px] uppercase tracking-[0.2em] text-papel/75">Antes de venir</p>
                <ul class="mt-4 space-y-2.5 text-[16px] leading-snug">
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-esmalte" />
                        <span>Ropa cómoda, agua y una toalla.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-esmalte" />
                        <span>No hay inscripción ni matrícula.</span>
                    </li>
                    <li class="flex gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-esmalte" />
                        <span>La primera visita es gratis.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</x-layout>
