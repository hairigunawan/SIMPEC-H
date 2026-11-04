@props([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'id' => null,
])

@php
    $id ??= $name;
@endphp

<div>
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-ink">{{ $label }}</label>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($value !== null) value="{{ $value }}" @endif
        @if ($autocomplete !== null) autocomplete="{{ $autocomplete }}" @endif
        {{ $attributes->merge(['class' => 'min-h-12 w-full rounded-xl border bg-white px-4 text-sm text-ink']) }}
    >
    @if ($slot->isNotEmpty())
        <p class="mt-2 text-xs text-muted">{{ $slot }}</p>
    @endif
</div>
