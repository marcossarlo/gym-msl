@props(['name' => 'arrow'])

<svg
    {{ $attributes->merge([
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '2',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
        'class' => 'h-5 w-5 shrink-0',
    ]) }}
>
    @switch($name)
        @case('whatsapp')
            <path d="M20.5 11.6a8.4 8.4 0 0 1-12.4 7.4L3.5 20.5l1.5-4.5a8.4 8.4 0 1 1 15.5-4.4Z" />
            <path d="M8.9 8.2c.2 2.7 2.2 4.7 4.9 5.2" />
            @break
        @case('arrow')
            <path d="M4 12h15" />
            <path d="m13 6 6 6-6 6" />
            @break
        @case('pin')
            <path d="M12 21c0-1 7-6.1 7-11.2A7 7 0 0 0 5 9.8C5 14.9 12 20 12 21Z" />
            <circle cx="12" cy="9.8" r="2.4" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.5" />
            <path d="M12 7.4V12l3.4 2" />
            @break
        @case('check')
            <path d="m5 12.6 4.4 4.4L19 6.8" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
    @endswitch
</svg>
