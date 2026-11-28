<x-layout title="Página no encontrada" description="La página que buscas no existe. Vuelve al inicio o revisa las clases, tarifas y horarios del gimnasio en Huancayo." robots="noindex, follow">
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-12 pt-12 sm:pb-16 sm:pt-16">
            <p class="text-[10px] uppercase tracking-[0.24em] text-tinta/60">Error 404</p>

            <h1 class="mt-4 font-display text-[clamp(2.8rem,6vw,4.75rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                Esta puerta<br>no existe.
            </h1>

            <p class="mt-5 max-w-[52ch] text-[16px] leading-relaxed text-tinta/80">
                La página que buscas cambió de lugar o nunca estuvo aquí. El gimnasio sigue abierto:
                revisa las clases, el horario o las tarifas, o escríbenos por WhatsApp.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a
                    href="{{ route('home') }}"
                    class="border-[3px] border-tinta bg-tinta px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-papel transition-colors hover:bg-rojo-hondo"
                >
                    Volver al inicio
                </a>
                <a
                    href="{{ route('classes') }}"
                    class="border-[3px] border-tinta px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] transition-colors hover:bg-papel-hondo"
                >
                    Ver clases
                </a>
                <a
                    href="{{ route('pricing') }}"
                    class="border-[3px] border-tinta px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] transition-colors hover:bg-papel-hondo"
                >
                    Ver tarifas
                </a>
                <a
                    href="{{ route('contact') }}"
                    class="border-[3px] border-tinta px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] transition-colors hover:bg-papel-hondo"
                >
                    Contacto
                </a>
            </div>
        </div>
    </section>
</x-layout>
