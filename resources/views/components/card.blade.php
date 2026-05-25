@props([
    'padding' => 'md',
    'shadow' => 'soft-md',
    'hover' => false,
    'variant' => 'default',
])

@php
    $baseClasses = 'rounded-md border overflow-hidden transition-all duration-300';
    
    $paddings = [
        'none' => 'p-0',
        'sm' => 'p-4',
        'md' => 'p-6',
        'lg' => 'p-8',
    ];

    $shadows = [
        'none' => 'shadow-none border-gray-200/60',
        'soft-sm' => 'shadow-soft-sm border-gray-100',
        'soft-md' => 'shadow-soft-md border-gray-100',
        'soft-lg' => 'shadow-soft-lg border-gray-100',
        'soft-xl' => 'shadow-soft-xl border-gray-100',
        'brand' => 'shadow-brand-sm border-brand/20',
    ];

    $variants = [
        'default' => 'bg-white text-dark',
        'header' => 'bg-header text-white border-header/20',
        'brand' => 'bg-brand/5 border-brand/20 text-dark',
        'glass' => 'bg-white/80 backdrop-blur-md border-white/20',
    ];

    $hoverClass = $hover ? 'hover:-translate-y-1 hover:shadow-soft-lg hover:border-brand/20' : '';

    $classes = $baseClasses . ' ' . ($paddings[$padding] ?? $paddings['md']) . ' ' . ($shadows[$shadow] ?? $shadows['soft-md']) . ' ' . ($variants[$variant] ?? $variants['default']) . ' ' . $hoverClass;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if (isset($header))
        <div class="border-b border-gray-100/80 pb-4 mb-4 font-display font-bold text-lg">
            {{ $header }}
        </div>
    @endif

    <div>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="border-t border-gray-100/80 pt-4 mt-4 text-sm bg-gray-50/50 -mx-6 -mb-6 p-6">
            {{ $footer }}
        </div>
    @endif
</div>
