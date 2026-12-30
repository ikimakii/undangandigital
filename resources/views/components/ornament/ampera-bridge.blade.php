@props(['color' => '#C5A04F'])
<svg {{ $attributes->merge(['class' => 'w-full max-w-md h-28']) }} viewBox="0 0 360 110" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path d="M10 82H350" stroke="{{ $color }}" stroke-width="1.8"/>
    <path d="M10 77H350" stroke="{{ $color }}" stroke-width="0.9" stroke-dasharray="4 3"/>
    <path d="M112 82V24L120 16L128 24V82" stroke="{{ $color }}" stroke-width="1.8"/>
    <path d="M232 82V24L240 16L248 24V82" stroke="{{ $color }}" stroke-width="1.8"/>
    <path d="M112 34H248M112 44H248" stroke="{{ $color }}" stroke-width="1.4"/>
    <path d="M128 34L142 44L156 34L170 44L184 34L198 44L212 34L226 44L232 38" stroke="{{ $color }}" stroke-width="0.9"/>
    <path d="M112 28L32 82M112 42L58 82M112 56L84 82" stroke="{{ $color }}" stroke-width="0.9"/>
    <path d="M248 28L328 82M248 42L302 82M248 56L276 82" stroke="{{ $color }}" stroke-width="0.9"/>
    <path d="M128 28L176 82M128 48L158 82M232 28L184 82M232 48L202 82" stroke="{{ $color }}" stroke-width="0.85"/>
    <path d="M40 92C90 89 130 95 180 92C230 89 270 95 320 92" stroke="{{ $color }}" stroke-width="1" stroke-opacity="0.65"/>
    <path d="M75 100C125 97 160 102 210 99C245 97 270 101 295 99" stroke="{{ $color }}" stroke-width="0.85" stroke-opacity="0.45"/>
</svg>
