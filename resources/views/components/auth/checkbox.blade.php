@props([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'required' => false,
    'alignment' => 'center',
])

@php
    $id ??= $name;
@endphp

<label for="{{ $id }}" class="flex {{ $alignment === 'start' ? 'items-start' : 'items-center' }} gap-3 text-sm leading-6 text-body">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="checkbox"
        value="{{ $value }}"
        @checked($checked)
        @required($required)
        class="{{ $alignment === 'start' ? 'mt-1 ' : '' }}size-4 rounded border-line accent-forest"
    >
    <span>{{ $slot }}</span>
</label>
