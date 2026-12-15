@props([
    'variant' => 'filled', // filled, tonal, outlined, text, danger
    'type' => 'button',
    'href' => null,
    'icon' => null,
    'trailingIcon' => null,
    'loading' => false,
    'disabled' => false,
    'size' => 'md', // md (40px), lg (56px)
])

@php
    $isDisabled = $disabled || $loading;

    $variantClasses = match ($variant) {
        'tonal' => 'bg-m3-primary-container text-m3-on-primary-container hover:brightness-95 active:brightness-90',
        'outlined' => 'border border-m3-outline bg-transparent text-m3-primary hover:bg-m3-primary/8 active:bg-m3-primary/12',
        'text' => 'bg-transparent text-m3-primary hover:bg-m3-primary/8 active:bg-m3-primary/12',
        'danger' => 'bg-m3-danger text-white hover:bg-m3-danger-hover active:opacity-90',
        default => 'bg-m3-primary text-white hover:bg-m3-primary-hover active:opacity-90',
    };

    $heightClass = $size === 'lg' ? 'h-14' : 'h-10';
    $paddingLeft = $icon ? 'pl-4' : 'pl-6';
    $paddingRight = $trailingIcon ? 'pr-4' : 'pr-6';

    $classes = trim(implode(' ', [
        'm3-transition m3-focus-ring inline-flex items-center justify-center gap-2 rounded-full text-sm font-medium whitespace-nowrap select-none cursor-pointer',
        $heightClass,
        $paddingLeft,
        $paddingRight,
        $variantClasses,
        $isDisabled ? 'opacity-40 pointer-events-none' : '',
    ]));
@endphp

@if ($href && ! $isDisabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <span class="material-symbols-rounded text-[18px] leading-none" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($trailingIcon)
            <span class="material-symbols-rounded text-[18px] leading-none" aria-hidden="true">{{ $trailingIcon }}</span>
        @endif
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($isDisabled)
        @if ($loading) aria-busy="true" @endif
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($loading)
            <span class="m3-spinner shrink-0" aria-hidden="true"></span>
        @elseif ($icon)
            <span class="material-symbols-rounded text-[18px] leading-none" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $slot }}</span>
        @if ($trailingIcon && ! $loading)
            <span class="material-symbols-rounded text-[18px] leading-none" aria-hidden="true">{{ $trailingIcon }}</span>
        @endif
    </button>
@endif
