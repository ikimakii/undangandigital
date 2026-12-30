@props(['color' => '#C5A04F'])
<svg {{ $attributes->merge(['class' => 'w-40 h-7']) }} viewBox="0 0 180 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M12 14H66M114 14H168" stroke="{{ $color }}" stroke-width="0.9"/>
    <circle cx="90" cy="14" r="3" fill="{{ $color }}"/>
    <path d="M90 4C93 9 93 11 90 14C87 11 87 9 90 4Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <path d="M90 24C93 19 93 17 90 14C87 17 87 19 90 24Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <path d="M80 14C85 11 87 11 90 14C87 17 85 17 80 14Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <path d="M100 14C95 11 93 11 90 14C93 17 95 17 100 14Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <circle cx="72" cy="14" r="1.6" fill="{{ $color }}"/>
    <circle cx="108" cy="14" r="1.6" fill="{{ $color }}"/>
</svg>
