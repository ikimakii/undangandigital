@props(['color' => '#C5A04F'])
<svg {{ $attributes->merge(['class' => 'w-48 h-8']) }} viewBox="0 0 220 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M8 16H74" stroke="{{ $color }}" stroke-width="1"/>
    <path d="M146 16H212" stroke="{{ $color }}" stroke-width="1"/>
    <path d="M110 4L122 16L110 28L98 16L110 4Z" stroke="{{ $color }}" stroke-width="1.3"/>
    <path d="M110 9L117 16L110 23L103 16L110 9Z" fill="{{ $color }}" fill-opacity="0.25"/>
    <path d="M90 16C90 10 82 8 76 16C82 24 90 22 90 16Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <path d="M130 16C130 10 138 8 144 16C138 24 130 22 130 16Z" stroke="{{ $color }}" stroke-width="1.1"/>
    <circle cx="66" cy="16" r="2" fill="{{ $color }}"/>
    <circle cx="154" cy="16" r="2" fill="{{ $color }}"/>
</svg>
