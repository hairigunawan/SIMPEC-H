@props([
    'text',
    'position' => 'bottom', // bottom, top
])

@php
    $positionClasses = $position === 'top'
        ? 'bottom-full mb-2 left-1/2 -translate-x-1/2'
        : 'top-full mt-2 left-1/2 -translate-x-1/2';
@endphp

<div
    x-data="{ show: false }"
    @mouseenter="show = true"
    @mouseleave="show = false"
    @focusin="show = true"
    @focusout="show = false"
    class="relative inline-flex"
>
    {{ $slot }}

    <span
        x-show="show"
        x-cloak
        x-transition.opacity.duration.150ms
        role="tooltip"
        class="pointer-events-none absolute z-50 whitespace-nowrap rounded-md bg-m3-inverse-surface px-2.5 py-1 text-xs font-medium text-m3-inverse-on-surface shadow-m3-1 {{ $positionClasses }}"
    >
        {{ $text }}
    </span>
</div>
