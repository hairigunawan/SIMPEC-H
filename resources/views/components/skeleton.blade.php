@props([
    'variant' => 'text', // text, circle, rect, card
    'class' => '',
])

@php
    $defaultShape = match ($variant) {
        'circle' => 'size-10 rounded-full',
        'rect' => 'h-10 w-full rounded-xl',
        'card' => 'h-32 w-full rounded-m3-card',
        default => 'h-4 w-full rounded-md',
    };
@endphp

<div aria-hidden="true" {{ $attributes->merge(['class' => "m3-skeleton {$defaultShape} {$class}"]) }}></div>
