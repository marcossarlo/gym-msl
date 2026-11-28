@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $trialUrl = $whatsapp.urlencode('Hola, quiero reservar la clase de prueba gratis en '.config('gym.name').'.');
    $refusals = [
        'No cobramos matrícula.',
        'No hay contrato anual.',
        'No vendemos suplementos.',
        'No prometemos resultados.',
    ];
@endphp

<x-layout>
    {{-- El cuaderno del barrio --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-8 pt-6">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-4">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Gimnasio de barrio<br>en Huancayo.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[10px] uppercase tracking-[0.2em]">
                    Historia de demostración
                </p>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-5">
                <p class="max-w-[56ch] text-[13px] leading-relaxed text-tinta/80">
                    Por qué existe este gimnasio, en una hoja. Sin fechas, sin cifras de socios y sin resultados prometidos.
                </p>

                <a
                    id="visita-nosotros"
                    href="{{ $trialUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Reservar una visita</span>
                        <span class="mt-0.5 block text-[9px] uppercase tracking-[0.16em] text-papel">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>

            <article class="mx-auto mt-5 max-w-[1040px] border-[3px] border-tinta bg-papel shadow-[0_26px_44px_-32px_rgba(22,19,15,0.9)]">
                <div class="grid lg:grid-cols-2">
                    <div
                        class="px-6 py-5"
                        style="background-image: repeating-linear-gradient(to bottom, transparent 0 26px, rgba(22,19,15,.10) 26px 27px)"
                    >
                        <p class="text-[9px] uppercase tracking-[0.2em] text-tinta/60">Cuaderno de la sala</p>

                        <h2 class="mt-1 border-b-2 border-tinta pb-1.5 font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.03em]">
                            El barrio
                        </h2>

                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            Un gimnasio de barrio no necesita vitrina. Necesita una sala abierta, un precio claro y
                            alguien que te enseñe.
                        </p>
                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            Estamos a media cuadra del mercado. La reja se queda abierta hasta el cierre.
                        </p>
                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            No hay sala premium ni suplementos en el mostrador. Todo lo que hay es lo que ves.
                        </p>
                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            La mayoría llega caminando. Algunos vuelven después de años; otros entran por primera vez y
                            no saben qué ponerse. Para eso está la sala.
                        </p>
                    </div>

                    <div
                        class="flex flex-col border-t-[3px] border-tinta/25 px-6 py-5 lg:border-l-[3px] lg:border-t-0"
                        style="background-image: repeating-linear-gradient(to bottom, transparent 0 26px, rgba(22,19,15,.10) 26px 27px)"
                    >
                        <p class="text-[9px] uppercase tracking-[0.2em] text-tinta/60">{{ config('gym.name') }} · Huancayo</p>

                        <h2 class="mt-1 border-b-2 border-tinta pb-1.5 font-display text-[27px] font-extrabold uppercase leading-none tracking-[0.03em]">
                            La sala
                        </h2>

                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            Una sola cuota: musculación, funcional, spinning y baile. La rutina inicial va incluida.
                            La primera visita no se cobra.
                        </p>
                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-tinta/80">
                            Si vienes por primera vez, te mostramos la sala y el vestuario antes de que pagues nada.
                        </p>

                        <div class="mt-4 border-t-2 border-tinta pt-2">
                            <p class="text-[9px] uppercase tracking-[0.18em] text-tinta/60">Lo que no hacemos</p>
                            <ul class="mt-1.5 space-y-1">
                                @foreach ($refusals as $refusal)
                                    <li class="flex items-start gap-2 text-[11px] leading-snug text-tinta/80">
                                        <span aria-hidden="true" class="mt-1.5 h-1.5 w-1.5 shrink-0 bg-tinta"></span>
                                        <span>{{ $refusal }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <a
                            href="{{ route('pricing') }}"
                            class="mt-auto inline-flex w-fit items-center gap-1.5 border-b-2 border-rojo pb-0.5 pt-4 text-[9px] font-semibold uppercase tracking-[0.16em] text-tinta transition-colors hover:border-tinta"
                        >
                            Ver tarifas
                            <x-icon name="arrow" class="h-3 w-3" />
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </section>

    {{-- La primera visita --}}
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
