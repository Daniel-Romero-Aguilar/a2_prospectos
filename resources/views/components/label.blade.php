@props(['value'])

<label {{ $attributes->merge(['class' => 'block poppins-semibold text-sm text-darkblue']) }}>
    {{ $value ?? $slot }}
</label>
