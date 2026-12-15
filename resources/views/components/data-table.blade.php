@props([
    'title' => null,
    'subtitle' => null,
    'pagination' => null,
])

<section {{ $attributes->merge(['class' => 'rounded-m3-card bg-m3-surface-secondary p-4 sm:p-6']) }}>
    @if ($title || isset($toolbar))
        <header class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-base font-medium text-m3-on-surface">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-m3-on-surface-variant">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($toolbar)
                <div class="flex flex-wrap items-center gap-2">
                    {{ $toolbar }}
                </div>
            @endisset
        </header>
    @endif

    <div class="overflow-hidden rounded-2xl bg-m3-surface">
        <div class="max-h-[480px] overflow-auto">
            {{ $slot }}
        </div>
    </div>

    @if ($pagination)
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-m3-on-surface-variant">
            {{ $pagination }}
        </div>
    @endif
</section>
