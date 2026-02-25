@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-xs text-gray-600 uppercase tracking-wider']) }}>
    {{ $value ?? $slot }}
</label>
