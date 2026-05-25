@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'disabled' => false,
    'required' => false,
])

@php
    $hasError = $errors->has($name);
    
    $inputClasses = 'w-full px-4 py-2.5 rounded-md border bg-white text-dark font-sans focus:outline-none transition-all duration-300 disabled:bg-gray-50 disabled:text-gray-400';
    $stateClasses = $hasError 
        ? 'border-danger focus:border-danger focus:ring-2 focus:ring-danger/20' 
        : 'border-gray-200/80 focus:border-brand focus:ring-2 focus:ring-brand/20';
        
    $classes = $inputClasses . ' ' . $stateClasses;
@endphp

<div class="mb-4">
    @if ($label)
        <x-label for="{{ $name }}" class="mb-1.5 block">
            {{ $label }}
            @if ($required)
                <span class="text-danger">*</span>
            @endif
        </x-label>
    @endif

    <div class="relative">
        @if ($type === 'textarea')
            <textarea
                id="{{ $name }}"
                name="{{ $name }}"
                placeholder="{{ $placeholder }}"
                {{ $disabled ? 'disabled' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $attributes->merge(['class' => $classes]) }}
            >{{ old($name, $value) }}</textarea>
        @elseif ($type === 'select')
            <select
                id="{{ $name }}"
                name="{{ $name }}"
                {{ $disabled ? 'disabled' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $attributes->merge(['class' => $classes]) }}
            >
                {{ $slot }}
            </select>
        @else
            <input
                type="{{ $type }}"
                id="{{ $name }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                {{ $disabled ? 'disabled' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $attributes->merge(['class' => $classes]) }}
            >
        @endif
    </div>

    @error($name)
        <p class="mt-1 text-sm text-danger font-sans">{{ $message }}</p>
    @enderror
</div>
