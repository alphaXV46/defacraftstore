@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-display font-semibold text-sm text-gray-750']) }}>
    {{ $value ?? $slot }}
</label>
