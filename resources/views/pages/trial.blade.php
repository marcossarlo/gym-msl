@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en GyM mSL.');
    $weekdays = config('gym.hours.weekdays');
    $saturday = config('gym.hours.saturday');

    $weekdaySlots = collect(config('gym.schedule.weekdays'))
        ->map(fn (array $slot): string => ltrim($slot['start'], '0').' '.mb_strtolower($slot['title']))
        ->implode(' · ');
    $saturdaySlots = collect(config('gym.schedule.saturday'))
        ->map(fn (array $slot): string => ltrim($slot['start'], '0').' '.mb_strtolower($slot['title']))
        ->implode(' · ');
@endphp

<x-layout title="Prueba gratis">
    {{-- La invitación --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-8 pt-5">
            <div class="flex justify-end">
                <p class="border-2 border-tinta px-2.5 py-1.5 text-[10px] uppercase tracking-[0.2em]">
                    Datos de demostración
                </p>
            </div>

            <article
                id="invitacion"
                class="mx-auto mt-3 max-w-[980px] border-[3px] border-tinta bg-papel shadow-[0_26px_44px_-32px_rgba(22,19,15,0.9)]"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 bg-tinta px-5 py-2.5 text-[9px] uppercase tracking-[0.22em] text-papel md:px-8">
                    <span><span class="font-semibold text-esmalte">GyM mSL</span> · Huancayo</span>
                    <span class="text-papel/70">Invitación N.º 01</span>
                </div>

                <div class="grid gap-5 px-5 pb-4 pt-3 md:grid-cols-[1.45fr_1fr] md:gap-8 md:px-8 md:pb-6 md:pt-6">
                    <div>
                        <p class="text-[9px] uppercase tracking-[0.22em] text-tinta/60">Para: ti</p>

                        <span class="mt-2 inline-block bg-rojo px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.18em] text-papel">
                            Primera visita · gratis
                        </span>

                        <h1 class="mt-2.5 font-display text-[clamp(2.4rem,4.4vw,3.625rem)] font-extrabold uppercase leading-[0.88] tracking-[-0.01em]">
                            Te invitamos<br>tu primera clase.
                        </h1>

                        <p class="mt-3 max-w-[40ch] text-[13px] leading-relaxed text-tinta/80">
                            Entras, ves la sala y pruebas la clase que quieras. No pagas nada ese día.
                        </p>

                        <div class="mt-4 border-t-2 border-tinta pt-2.5 text-[13px] leading-snug">
                            <span class="block text-[9px] font-semibold uppercase tracking-[0.18em] text-tinta/60">Qué llevar</span>
                            Ropa cómoda, agua y una toalla. En spinning, la bicicleta la pone el gimnasio.
                        </div>

                        <p class="mt-3 text-[13px] font-medium">Sin inscripción ni matrícula.</p>
                    </div>

                    <div class="border-[3px] border-tinta p-3 md:p-4">
                        <h2 class="border-b-2 border-tinta pb-1.5 font-display text-xl font-extrabold uppercase tracking-[0.04em]">
                            Los datos
                        </h2>

                        <dl class="grid grid-cols-2 gap-x-4 gap-y-3 md:block">
                            <div class="border-t border-tinta/15 pt-2 text-[10px] leading-snug md:grid md:grid-cols-[72px_1fr] md:text-[11px] md:gap-2 md:border-b md:border-t-0 md:py-2 md:last:border-b-0">
                                <dt class="text-[9px] uppercase tracking-[0.14em] text-tinta/70">Cuándo</dt>
                                <dd class="font-medium">
                                    L–V {{ ltrim($weekdays['open'], '0') }}–{{ $weekdays['close'] }}
                                    <span class="block font-normal text-tinta/70">S {{ ltrim($saturday['open'], '0') }}–{{ $saturday['close'] }} · Domingo cerrado</span>
                                </dd>
                            </div>
                            <div class="border-t border-tinta/15 pt-2 text-[10px] leading-snug md:grid md:grid-cols-[72px_1fr] md:text-[11px] md:gap-2 md:border-b md:border-t-0 md:py-2 md:last:border-b-0">
                                <dt class="text-[9px] uppercase tracking-[0.14em] text-tinta/70">Dónde</dt>
                                <dd class="font-medium">
                                    {{ config('gym.address') }}
                                    <span class="block font-normal text-tinta/70">A media cuadra del mercado</span>
                                </dd>
                            </div>
                            <div class="border-t border-tinta/15 pt-2 text-[10px] leading-snug md:grid md:grid-cols-[72px_1fr] md:text-[11px] md:gap-2 md:border-b md:border-t-0 md:py-2 md:last:border-b-0">
                                <dt class="text-[9px] uppercase tracking-[0.14em] text-tinta/70">Clases</dt>
                                <dd class="font-medium">
                                    {{ $weekdaySlots }}
                                    <span class="block font-normal text-tinta/70">S {{ $saturdaySlots }}</span>
                                </dd>
                            </div>
                            <div class="border-t border-tinta/15 pt-2 text-[10px] leading-snug md:grid md:grid-cols-[72px_1fr] md:text-[11px] md:gap-2 md:border-b md:border-t-0 md:py-2 md:last:border-b-0">
                                <dt class="text-[9px] uppercase tracking-[0.14em] text-tinta/70">Sala</dt>
                                <dd class="font-medium">
                                    Musculación libre
                                    <span class="block font-normal text-tinta/70">Todo el horario · Sala 1</span>
                                </dd>
                            </div>
                        </dl>

                        <a
                            href="{{ config('gym.maps_url') }}"
                            class="mt-2.5 inline-block border-b-2 border-rojo pb-0.5 text-[9px] font-bold uppercase tracking-[0.16em] text-tinta transition-colors hover:border-tinta"
                        >
                            Cómo llegar
                        </a>
                    </div>
                </div>

                <a
                    id="reservar-prueba"
                    href="{{ $trialUrl }}"
                    class="flex items-center justify-between gap-3 border-t-[3px] border-dashed border-tinta bg-rojo px-5 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta md:px-8"
                    aria-label="Reservar la primera visita por WhatsApp"
                >
                    <span>
                        <span class="block font-display text-[clamp(1.125rem,2vw,1.625rem)] font-extrabold uppercase leading-none tracking-[0.03em]">
                            Reservar mi primera visita
                        </span>
                        <span class="mt-1 block text-[9px] uppercase tracking-[0.18em] text-papel/85">
                            WhatsApp · {{ config('gym.whatsapp_display') }}
                        </span>
                    </span>
                    <span class="flex items-center gap-1.5 border-b border-papel/70 pb-0.5 text-[9px] font-semibold uppercase tracking-[0.18em]">
                        Escríbenos
                        <x-icon name="arrow" class="h-3.5 w-3.5" />
                    </span>
                </a>
            </article>
        </div>
    </section>

    {{-- La promesa, al pie de la tarjeta --}}
    <section class="on-dark bg-tinta text-papel">
        <div class="mx-auto flex max-w-[1200px] flex-wrap items-center justify-between gap-3 px-5 py-4">
            <p class="text-[10px] uppercase tracking-[0.16em]">
                <span class="font-bold text-esmalte">La primera visita no se cobra</span> · sin inscripción ni matrícula
            </p>
            <a
                href="{{ route('classes') }}"
                class="inline-flex items-center gap-1.5 border-b border-esmalte pb-0.5 text-[9px] font-semibold uppercase tracking-[0.18em] text-esmalte transition-colors hover:border-papel hover:text-papel"
            >
                Ver clases
                <x-icon name="arrow" class="h-3.5 w-3.5" />
            </a>
        </div>
    </section>
</x-layout>
