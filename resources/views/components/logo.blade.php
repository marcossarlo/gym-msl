@props(['class' => 'h-8 w-8'])

<img
    src="{{ asset('images/logo-mark.svg') }}"
    alt=""
    width="48"
    height="48"
    {{ $attributes->merge(['class' => $class]) }}
>
