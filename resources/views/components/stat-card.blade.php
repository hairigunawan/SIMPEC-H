@props([
    'label',
    'value',
    'supporting' => null,
    'icon' => null,
    'highlight' => false,
])

@php
    $containerClasses = $highlight
        ? 'bg-m3-primary-container text-m3-on-primary-container'
        : 'bg-m3-surface-secondary text-m3-on-surface';

    $labelClasses = $highlight
        ? 'text-m3-on-primary-container/80'
        : 'text-m3-on-surface-variant';

    $iconContainerClasses = $highlight
        ? 'bg-m3-surface/60 text-m3-on-primary-container'
        : 'bg-m3-surface text-m3-primary';
@endphp

<article {{ $attributes->merge(['class' => "rounded-m3-card p-6 {$containerClasses}"]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="text-sm font-medium {{ $labelClasses }}">{{ $label }}</p>
        @if ($icon)
            <span class="grid size-9 shrink-0 place-items-center rounded-full {{ $iconContainerClasses }}" aria-hidden="true">
                <span class="material-symbols-rounded text-[18px]">{{ $icon }}</span>
            </span>
        @endif
    </div>

    <p class="mt-3 text-3xl font-normal tracking-tight tabular-nums">{{ $value }}</p>

    @if ($supporting)
        <p class="mt-2 text-xs {{ $labelClasses }}">{{ $supporting }}</p>
    @endif
</article>
