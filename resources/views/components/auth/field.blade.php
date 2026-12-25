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
    $descriptions = array_filter([
        $slot->isNotEmpty() ? $id.'-hint' : null,
        $errors->has($name) ? 'auth-error-'.$name : null,
    ]);
@endphp

<div data-auth-field class="min-w-0">
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-ink">{{ $label }}</label>
    <div class="relative">
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($value !== null && $type !== 'password') value="{{ $value }}" @endif
            @if ($autocomplete !== null) autocomplete="{{ $autocomplete }}" @endif
            @if ($errors->has($name)) aria-invalid="true" @endif
            @if ($descriptions) aria-describedby="{{ implode(' ', $descriptions) }}" @endif
            {{ $attributes->merge(['class' => 'min-h-12 w-full rounded-xl border px-4 text-sm text-ink']) }}
        >
        @if ($type === 'password')
            <button type="button" hidden data-password-toggle aria-controls="{{ $id }}" aria-label="Tampilkan {{ mb_strtolower($label) }}"
                    data-label="{{ mb_strtolower($label) }}" class="absolute inset-y-0 right-0 my-auto size-11 rounded-xl text-muted">
                <svg class="mx-auto size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                    <path data-eye-slash pathLength="1" d="M3 3 21 21"/>
                </svg>
            </button>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <p id="{{ $id }}-hint" class="mt-2 text-xs text-muted">{{ $slot }}</p>
    @endif
</div>
