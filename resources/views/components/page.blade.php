@props(['title'])

<div class="mx-auto max-w-[1200px] px-5 py-14 sm:py-20">
    <h1 class="font-display text-[clamp(2.8rem,6vw,4.75rem)] font-extrabold uppercase leading-[0.86] tracking-[-0.01em]">
        {{ $title }}
    </h1>

    <p class="mt-5 border-t-[3px] border-tinta pt-4 text-[10px] uppercase tracking-[0.2em] text-tinta/70">
        Esta sección todavía no está armada · Sitio de demostración
    </p>

    <div class="mt-10">
        {{ $slot }}
    </div>
</div>
