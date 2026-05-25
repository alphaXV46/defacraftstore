@props([
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $baseClasses = 'inline-flex items-center font-display font-extrabold uppercase tracking-wider rounded-full border';
    
    $variants = [
        'primary' => 'bg-brand/10 text-brand-dark border-brand/20',
        'secondary' => 'bg-header/10 text-header border-header/20',
        'success' => 'bg-green-50 text-green-700 border-green-200/60',
        'danger' => 'bg-red-50 text-red-750 border-red-200/65',
        'warning' => 'bg-yellow-50 text-yellow-750 border-yellow-250/60',
        'info' => 'bg-blue-50 text-blue-700 border-blue-200/60',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-[10px]',
        'md' => 'px-2.5 py-0.5 text-xs',
        'lg' => 'px-3 py-1 text-sm',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
