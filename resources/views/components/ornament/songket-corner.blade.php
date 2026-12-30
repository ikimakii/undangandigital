@props(['color' => '#C5A04F'])
<svg {{ $attributes->merge(['class' => 'w-14 h-14 pointer-events-none']) }} viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M2 62V10C2 5.58 5.58 2 10 2H62" stroke="{{ $color }}" stroke-width="1.4"/>
    <path d="M8 56V14C8 10.69 10.69 8 14 8H56" stroke="{{ $color }}" stroke-width="0.9" stroke-dasharray="3 2"/>
    <path d="M14 14L26 18L18 26L14 14Z" stroke="{{ $color }}" stroke-width="1"/>
    <path d="M2 24L12 14L24 2" stroke="{{ $color }}" stroke-width="0.8"/>
    <circle cx="14" cy="14" r="2.5" fill="{{ $color }}"/>
    <circle cx="26" cy="14" r="1.5" fill="{{ $color }}"/>
    <circle cx="14" cy="26" r="1.5" fill="{{ $color }}"/>
</svg>
