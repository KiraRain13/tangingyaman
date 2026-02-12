<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-warning text-white']) }}>
    {{ $slot }}
</button>