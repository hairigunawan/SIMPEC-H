@props([
    'icon' => 'inbox',
    'message' => 'Belum ada data.',
    'title' => null,
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-m3-card bg-m3-surface-secondary px-6 py-10 text-center']) }}>
    <span class="grid size-12 place-items-center rounded-full bg-m3-surface text-m3-on-surface-variant" aria-hidden="true">
        <span class="material-symbols-rounded text-[24px]">{{ $icon }}</span>
    </span>
    @if ($title)
        <p class="mt-3 text-sm font-medium text-m3-on-surface">{{ $title }}</p>
    @endif
    <p class="mt-1 max-w-sm text-sm text-m3-on-surface-variant">{{ $description ?? $message }}</p>

    @if ($actionLabel)
        <div class="mt-4">
            @if ($actionHref)
                <x-button variant="tonal" :href="$actionHref">{{ $actionLabel }}</x-button>
            @else
                {{ $slot }}
            @endif
        </div>
    @elseif (! $slot->isEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
