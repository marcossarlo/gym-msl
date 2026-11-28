<x-layout title="Error del servidor" description="Ocurrió un error inesperado. Vuelve al inicio o escríbenos por WhatsApp para reservar tu primera visita." robots="noindex, follow">
    <section class="border-b-[3px] border-tinta">
        <div class="mx-auto max-w-[1200px] px-5 pb-12 pt-12 sm:pb-16 sm:pt-16">
            <p class="text-[10px] uppercase tracking-[0.24em] text-tinta/60">Error 500</p>

            <h1 class="mt-4 font-display text-[clamp(2.8rem,6vw,4.75rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
                Algo salió mal.
            </h1>

            <p class="mt-5 max-w-[52ch] text-[16px] leading-relaxed text-tinta/80">
                El sitio tuvo un problema inesperado. Intenta de nuevo en un momento o escríbenos:
                el gimnasio sigue abierto y podemos ayudarte con horarios, tarifas y tu primera visita.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a
                    href="{{ route('home') }}"
                    class="border-[3px] border-tinta bg-tinta px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-papel transition-colors hover:bg-rojo-hondo"
                >
                    Volver al inicio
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
