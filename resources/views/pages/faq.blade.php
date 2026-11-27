@php
    $whatsapp = 'https://wa.me/'.config('gym.whatsapp').'?text=';
    $questionUrl = $whatsapp.urlencode('Hola, tengo una pregunta sobre GyM mSL.');
@endphp

<x-layout title="Preguntas frecuentes">
    {{-- Cabecera: la hoja de preguntas --}}
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-10 pt-10">
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4 border-b-[3px] border-tinta pb-5">
                <h1 class="font-display text-[clamp(2.8rem,4.4vw,3.5rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                    Las preguntas,<br>sin vueltas.
                </h1>

                <p class="border-2 border-tinta px-2.5 py-1.5 text-[10px] uppercase tracking-[0.2em]">
                    Precios y políticas de demostración
                </p>
            </div>

            <div class="mt-5 flex flex-wrap items-end justify-between gap-5">
                <p class="max-w-[52ch] text-[16px] leading-relaxed text-tinta/80">
                    Lo que más nos preguntan, con la respuesta completa. Si falta algo, escríbenos.
                </p>

                <a
                    id="faq-whatsapp"
                    href="{{ $questionUrl }}"
                    class="inline-flex items-center gap-3 border-[3px] border-tinta bg-rojo px-4 py-2.5 text-papel transition-colors hover:bg-rojo-hondo focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-tinta"
                >
                    <x-icon name="whatsapp" class="h-6 w-6" />
                    <span>
                        <span class="block font-display text-lg font-extrabold uppercase leading-none tracking-[0.03em]">Escribir por WhatsApp</span>
                        <span class="mt-0.5 block text-[9px] uppercase tracking-[0.16em] text-papel/85">{{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    {{-- La hoja: índice y respuestas --}}
    <section class="border-b-[3px] border-tinta bg-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-12 lg:grid-cols-[200px_1fr] lg:gap-12">
            <aside class="hidden lg:block">
                <div class="sticky top-[90px]">
                    <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-tinta/70">En esta hoja</p>
                    <nav class="mt-3 grid gap-0" aria-label="Temas de las preguntas">
                        @foreach (config('gym.faq') as $group)
                            <a
                                href="#{{ $group['id'] }}"
                                class="border-t border-tinta/20 py-2 text-[11px] font-medium uppercase tracking-[0.16em] transition-colors hover:border-rojo"
                            >
                                {{ $group['title'] }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            <div>
                @foreach (config('gym.faq') as $group)
                    <section id="{{ $group['id'] }}" @class(['mt-10' => ! $loop->first])>
                        <div class="flex flex-wrap items-end justify-between gap-3 border-b-[3px] border-tinta pb-2">
                            <h2 class="font-display text-[clamp(1.9rem,3vw,2.25rem)] font-extrabold uppercase leading-none">
                                {{ $group['title'] }}
                            </h2>
                            <a
                                href="{{ route($group['link']['route']) }}"
                                class="inline-flex items-center gap-1 border-b border-tinta pb-0.5 text-[9px] font-semibold uppercase tracking-[0.16em] transition-colors hover:border-rojo"
                            >
                                {{ $group['link']['label'] }}
                                <x-icon name="arrow" class="h-3 w-3" />
                            </a>
                        </div>

                        <dl class="divide-y divide-tinta/20">
                            @foreach ($group['items'] as $item)
                                <div class="py-4">
                                    <dt class="font-display text-xl font-bold uppercase leading-none tracking-[0.03em]">
                                        {{ $item['q'] }}
                                    </dt>
                                    <dd class="mt-2 max-w-[68ch] text-[16px] leading-relaxed text-tinta/80">
                                        {{ $item['a'] }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cierre: si falta la pregunta --}}
    <section class="on-dark bg-azul text-papel">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-14 lg:grid-cols-[1.15fr_1fr]">
            <div>
                <h2 class="font-display text-[clamp(2.6rem,5vw,4rem)] font-extrabold uppercase leading-[0.88]">
                    ¿Falta<br>tu pregunta?
                </h2>
                <p class="mt-5 max-w-[44ch] text-[16px] leading-relaxed text-papel/80">
                    Escríbenos y te contestamos desde el local, entre clase y clase. Si la respuesta ya está en otra
                    página, te pasamos el dato exacto.
                </p>

                <a
                    href="{{ $questionUrl }}"
                    class="mt-7 inline-flex items-center gap-3 border-[3px] border-papel bg-rojo px-5 py-3.5 text-papel transition-colors hover:bg-rojo-hondo"
                >
                    <x-icon name="whatsapp" class="h-7 w-7" />
                    <span>
                        <span class="block font-display text-2xl font-extrabold uppercase leading-none tracking-[0.03em]">Preguntar</span>
                        <span class="mt-1 block text-[10px] uppercase tracking-[0.18em] text-papel/85">WhatsApp · {{ config('gym.whatsapp_display') }}</span>
                    </span>
                </a>
            </div>

            <div class="lg:pt-2">
                <p class="text-[10px] uppercase tracking-[0.2em] text-papel/75">Lo que ya está resuelto</p>
                <nav class="mt-4 grid gap-0" aria-label="Páginas con más información">
                    @foreach (['pricing' => 'Tarifas y formas de pago', 'schedule' => 'Horario completo', 'classes' => 'Clases y qué llevar', 'contact' => 'Dirección y cómo llegar'] as $routeName => $label)
                        <a
                            href="{{ route($routeName) }}"
                            class="flex items-center justify-between gap-3 border-t border-papel/20 py-2.5 text-[11px] uppercase tracking-[0.12em] transition-colors hover:border-esmalte hover:text-esmalte"
                        >
                            {{ $label }}
                            <x-icon name="arrow" class="h-3.5 w-3.5" />
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    </section>
</x-layout>
