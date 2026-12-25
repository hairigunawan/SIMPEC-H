@props([
    'label',
    'name',
    'options',
    'placeholder',
    'selected' => null,
    'id' => null,
])

@php
    $id ??= $name;
@endphp

<div data-auth-field class="min-w-0">
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-ink">{{ $label }}</label>
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @error($name) aria-invalid="true" aria-describedby="auth-error-{{ $name }}" @enderror
        {{ $attributes->merge(['class' => 'min-h-12 w-full rounded-xl border border-line bg-white px-4 text-sm text-ink']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected($selected === $option)>{{ $option }}</option>
        @endforeach
    </select>
</div>
