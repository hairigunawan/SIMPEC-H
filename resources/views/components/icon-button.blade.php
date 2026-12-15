@props([
    'icon',
    'label',
    'variant' => 'standard', // standard, filled, tonal, outlined
    'filled' => false,
    'disabled' => false,
    'href' => null,
    'type' => 'button',
    'tooltip' => null,
])

@php
    $tooltipText = $tooltip ?? $label;

    $variantClasses = match ($variant) {
        'filled' => 'bg-m3-primary text-white hover:bg-m3-primary-hover active:opacity-90',
        'tonal' => 'bg-m3-primary-container text-m3-on-primary-container hover:brightness-95 active:brightness-90',
        'outlined' => 'border border-m3-outline text-m3-on-surface-variant hover:bg-m3-surface-hover active:bg-m3-surface-pressed',
        default => 'text-m3-on-surface-variant hover:bg-m3-surface-hover active:bg-m3-surface-pressed',
    };

    $classes = trim(implode(' ', [
        'm3-transition m3-focus-ring inline-flex size-10 shrink-0 items-center justify-center rounded-full select-none cursor-pointer',
        $variantClasses,
        $disabled ? 'opacity-40 pointer-events-none' : '',
    ]));
@endphp

<x-tooltip :text="$tooltipText">
    @if ($href && ! $disabled)
        <a href="{{ $href }}" aria-label="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
            <span class="material-symbols-rounded text-[20px] {{ $filled ? 'is-filled' : '' }}" aria-hidden="true">{{ $icon }}</span>
        </a>
    @else
        <button type="{{ $type }}" aria-label="{{ $label }}" @disabled($disabled) {{ $attributes->merge(['class' => $classes]) }}>
            <span class="material-symbols-rounded text-[20px] {{ $filled ? 'is-filled' : '' }}" aria-hidden="true">{{ $icon }}</span>
        </button>
    @endif
</x-tooltip>
