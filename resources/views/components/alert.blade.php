@props([
    'type' => 'success',
    'dismissible' => true,
    'autoDismiss' => null,
])

@php
    $types = [
        'success' => [
            'bg' => 'bg-green-50 border-green-200 text-green-800',
            'icon' => 'heroicon-o-check-circle',
            'iconColor' => 'text-green-500',
        ],
        'danger' => [
            'bg' => 'bg-red-50 border-red-200 text-red-800',
            'icon' => 'heroicon-o-x-circle',
            'iconColor' => 'text-red-500',
        ],
        'warning' => [
            'bg' => 'bg-yellow-50 border-yellow-250 text-yellow-800',
            'icon' => 'heroicon-o-exclamation-triangle',
            'iconColor' => 'text-yellow-600',
        ],
        'info' => [
            'bg' => 'bg-blue-50 border-blue-200 text-blue-800',
            'icon' => 'heroicon-o-information-circle',
            'iconColor' => 'text-blue-500',
        ],
    ];

    $config = $types[$type] ?? $types['success'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    @if ($autoDismiss)
        x-init="setTimeout(() => show = false, {{ $autoDismiss }})"
    @endif
    {{ $attributes->merge(['class' => 'flex items-start p-4 border rounded-md font-sans ' . $config['bg']]) }}
>
    <!-- Icon -->
    <div class="flex-shrink-0 mr-3">
        @if ($config['icon'] === 'heroicon-o-check-circle')
            <x-heroicon-o-check-circle class="w-5 h-5 {{ $config['iconColor'] }}" />
        @elseif ($config['icon'] === 'heroicon-o-x-circle')
            <x-heroicon-o-x-circle class="w-5 h-5 {{ $config['iconColor'] }}" />
        @elseif ($config['icon'] === 'heroicon-o-exclamation-triangle')
            <x-heroicon-o-exclamation-triangle class="w-5 h-5 {{ $config['iconColor'] }}" />
        @else
            <x-heroicon-o-information-circle class="w-5 h-5 {{ $config['iconColor'] }}" />
        @endif
    </div>

    <!-- Content -->
    <div class="flex-grow text-sm font-medium leading-5">
        {{ $slot }}
    </div>

    <!-- Dismiss Button -->
    @if ($dismissible)
        <button
            x-on:click="show = false"
            type="button"
            class="flex-shrink-0 ml-3 -mr-1 -mt-1 p-1 rounded-md hover:bg-black/5 transition-all duration-200"
        >
            <x-heroicon-o-x-mark class="w-4 h-4" />
        </button>
    @endif
</div>
