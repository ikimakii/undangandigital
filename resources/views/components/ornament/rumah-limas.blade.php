@props(['color' => '#C5A04F'])
<svg {{ $attributes->merge(['class' => 'w-44 h-24']) }} viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M120 12L115 4M120 12L125 4" stroke="{{ $color }}" stroke-width="1.5" stroke-linecap="round"/>
    <path d="M74 28L70 20M166 28L170 20M44 48L38 41M196 48L202 41" stroke="{{ $color }}" stroke-width="1.4" stroke-linecap="round"/>
    <path d="M72 28H168L198 48H42L72 28Z" stroke="{{ $color }}" stroke-width="1.5" stroke-linejoin="round"/>
    <path d="M96 14H144L168 28H72L96 14Z" stroke="{{ $color }}" stroke-width="1.5" stroke-linejoin="round"/>
    <path d="M120 8L144 14H96L120 8Z" fill="{{ $color }}" fill-opacity="0.2" stroke="{{ $color }}" stroke-width="1.3"/>
    <path d="M24 64L42 48H198L216 64H24Z" stroke="{{ $color }}" stroke-width="1.5" stroke-linejoin="round"/>
    <rect x="46" y="64" width="148" height="26" stroke="{{ $color }}" stroke-width="1.4"/>
    <path d="M76 64V90M106 64V90M134 64V90M164 64V90" stroke="{{ $color }}" stroke-width="1"/>
    <rect x="110" y="70" width="20" height="20" stroke="{{ $color }}" stroke-width="1.2"/>
    <path d="M52 90V108M86 90V108M120 90V108M154 90V108M188 90V108" stroke="{{ $color }}" stroke-width="1.5"/>
    <path d="M28 108H212" stroke="{{ $color }}" stroke-width="1.4" stroke-linecap="round"/>
</svg>
