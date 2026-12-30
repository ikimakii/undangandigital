@props(['stroke' => '#C5A04F', 'opacity' => 'opacity-10', 'id' => 'songket-lepus-' . uniqid()])
<div {{ $attributes->merge(['class' => "absolute inset-0 pointer-events-none {$opacity}"]) }} aria-hidden="true">
    <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="{{ $id }}" width="64" height="64" patternUnits="userSpaceOnUse">
                <path d="M32 4 L60 32 L32 60 L4 32 Z" fill="none" stroke="{{ $stroke }}" stroke-width="0.9"/>
                <path d="M32 14 L50 32 L32 50 L14 32 Z" fill="none" stroke="{{ $stroke }}" stroke-width="0.7"/>
                <path d="M32 22 L42 32 L32 42 L22 32 Z" fill="none" stroke="{{ $stroke }}" stroke-width="0.6"/>
                <circle cx="32" cy="32" r="2.2" fill="{{ $stroke }}"/>
                <circle cx="4" cy="4" r="1.3" fill="{{ $stroke }}"/>
                <circle cx="60" cy="4" r="1.3" fill="{{ $stroke }}"/>
                <circle cx="4" cy="60" r="1.3" fill="{{ $stroke }}"/>
                <circle cx="60" cy="60" r="1.3" fill="{{ $stroke }}"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#{{ $id }})"/>
    </svg>
</div>
