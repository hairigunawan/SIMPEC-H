@props(['title', 'subtitle'])

<section {{ $attributes->class(['overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card']) }}>
    <header class="flex flex-col gap-4 border-b border-admin-line px-5 py-4 sm:px-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-admin-ink">{{ $title }}</h2>
                <p class="mt-1 text-xs leading-5 text-admin-muted">{{ $subtitle }}</p>
            </div>
            {{ $actions ?? '' }}
        </div>
        @isset($toolbar)
            <div class="flex flex-wrap items-center justify-between gap-3">
                {{ $toolbar }}
            </div>
        @endisset
    </header>
    <div class="overflow-x-auto">
        {{ $slot }}
    </div>
</section>
