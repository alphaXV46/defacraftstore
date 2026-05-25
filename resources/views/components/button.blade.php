@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-display font-semibold transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 active:scale-95 disabled:opacity-50 disabled:pointer-events-none';

    $variants = [
        'primary' => 'bg-brand text-dark hover:bg-brand-dark focus:ring-brand shadow-brand-sm hover:shadow-brand',
        'secondary' => 'bg-header text-white hover:bg-header-hover focus:ring-header shadow-soft-sm hover:shadow-soft-md',
        'success' => 'bg-success text-white hover:bg-opacity-90 focus:ring-success shadow-soft-sm',
        'danger' => 'bg-danger text-white hover:bg-opacity-90 focus:ring-danger shadow-soft-sm',
        'warning' => 'bg-warning text-dark hover:bg-opacity-90 focus:ring-warning shadow-soft-sm',
        'info' => 'bg-info text-white hover:bg-opacity-90 focus:ring-info shadow-soft-sm',
        'outline' => 'border-2 border-brand text-brand hover:bg-brand hover:text-dark focus:ring-brand',
        'outline-header' => 'border-2 border-white/20 text-white hover:bg-white/10 focus:ring-white',
        'link' => 'bg-transparent text-brand hover:text-brand-dark hover:underline focus:ring-brand p-0 shadow-none border-0 active:scale-100',
    ];

    $sizes = [
        'xs' => 'px-2.5 py-1 text-xs rounded-sm',
        'sm' => 'px-3.5 py-1.5 text-sm rounded-md',
        'md' => 'px-5 py-2.5 text-base rounded-md',
        'lg' => 'px-6  py-3 text-lg rounded-lg',
        'xl' => 'px-8 py-4 text-xl rounded-xl',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
