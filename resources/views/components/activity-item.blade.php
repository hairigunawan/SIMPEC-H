@props([
    'title',
    'meta' => null,
    'time' => null,
])

<li {{ $attributes->class(['flex items-start gap-3 py-3']) }}>
    <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-primary-soft text-primary" aria-hidden="true">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 8v4l3 2" />
            <path d="M3.05 11a9 9 0 1 1 .5 4" />
            <path d="M3 4v4h4" />
        </svg>
    </span>
    <div class="min-w-0 flex-1">
        <p class="text-sm font-medium text-ink">{{ $title }}</p>
        @if ($meta)
            <p class="mt-0.5 truncate text-xs text-muted">{{ $meta }}</p>
        @endif
    </div>
    @if ($time)
        <span class="shrink-0 text-xs text-muted">{{ $time }}</span>
    @endif
</li>
