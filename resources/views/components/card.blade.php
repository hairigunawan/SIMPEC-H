@props([
    'title' => null,
    'subtitle' => null,
    'variant' => 'secondary', // secondary (#F0F4F9), surface (#FFFFFF), primary-container (#D3E3FD)
    'padding' => 'p-6',
])

@php
    $bgClasses = match ($variant) {
        'surface' => 'bg-m3-surface',
        'primary-container' => 'bg-m3-primary-container text-m3-on-primary-container',
        default => 'bg-m3-surface-secondary text-m3-on-surface',
    };
@endphp

<section {{ $attributes->merge(['class' => "rounded-m3-card {$bgClasses} {$padding}"]) }}>
    @if ($title || isset($actions))
        <header class="mb-4 flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-base font-medium text-m3-on-surface">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-1 text-xs text-m3-on-surface-variant">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">
                    {{ $actions }}
                </div>
            @endisset
        </header>
    @endif

    {{ $slot }}
</section>
