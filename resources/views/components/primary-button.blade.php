<button {{ $attributes->merge(['type' => 'submit', 'class' => 'dn-btn dn-btn-primary']) }}>
    {{ $slot }}
</button>
