@props(['messages'])

@if ($messages)
<div {{ $attributes->merge(['class' => 'text-sm text-danger fw-medium space-y-1']) }}>
    @foreach ((array) $messages as $message)
    <p class="m-0">{{ $message }}</p>
    @endforeach
</div>
@endif