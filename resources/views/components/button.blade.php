@props([
    'variant' => 'outline',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center font-medium no-underline transition-all duration-200';

    $variants = [
        'outline' => 'border border-white/20 text-white hover:bg-white hover:text-black',
        'solid' => 'bg-white text-black hover:bg-white/90',
        'ghost' => 'text-white-secondary hover:text-white bg-transparent',
    ];

    $sizes = [
        'sm' => 'text-xs px-4 py-2 gap-1.5',
        'md' => 'text-sm px-6 py-2.5 gap-2',
        'lg' => 'text-sm px-8 py-3 gap-2.5',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['outline']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
