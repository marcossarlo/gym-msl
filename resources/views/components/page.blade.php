@props(['title', 'eyebrow' => null])

<div class="mx-auto max-w-6xl px-5 py-14 sm:py-20">
    @if ($eyebrow)
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-400">{{ $eyebrow }}</p>
    @endif

    <h1 class="mt-3 text-4xl font-extrabold tracking-tight sm:text-5xl">{{ $title }}</h1>

    <div class="mt-10">
        {{ $slot }}
    </div>
</div>
