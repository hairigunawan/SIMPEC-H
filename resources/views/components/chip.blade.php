@props([
    'label',
    'active' => false,
    'href' => null,
    'icon' => null,
])

@php
    $stateClasses = $active
        ? 'bg-m3-primary-container text-m3-on-primary-container border-transparent'
        : 'bg-transparent text-m3-on-surface-variant border-m3-outline hover:bg-m3-surface-hover';

    $classes = "m3-transition m3-focus-ring inline-flex h-8 items-center gap-1.5 rounded-m3-chip border px-3 text-xs font-medium whitespace-nowrap select-none cursor-pointer {$stateClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} @if ($active) aria-current="true" @endif>
        @if ($active)
            <span class="material-symbols-rounded text-[16px]" aria-hidden="true">check</span>
        @elseif ($icon)
            <span class="material-symbols-rounded text-[16px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $label }}</span>
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }} aria-pressed="{{ $active ? 'true' : 'false' }}">
        @if ($active)
            <span class="material-symbols-rounded text-[16px]" aria-hidden="true">check</span>
        @elseif ($icon)
            <span class="material-symbols-rounded text-[16px]" aria-hidden="true">{{ $icon }}</span>
        @endif
        <span>{{ $label }}</span>
    </button>
@endif
