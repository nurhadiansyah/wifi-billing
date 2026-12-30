@props(['value'])

<label {{ $attributes->merge(['class' => 'dn-label']) }}>
    {{ $value ?? $slot }}
</label>
