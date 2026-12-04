@props(['title', 'subtitle'])

<section {{ $attributes->class(['overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card']) }}>
    <header class="flex flex-wrap items-start justify-between gap-3 border-b border-admin-line px-5 py-4 sm:px-6">
        <div>
            <h2 class="text-sm font-semibold text-admin-ink">{{ $title }}</h2>
            <p class="mt-1 text-xs leading-5 text-admin-muted">{{ $subtitle }}</p>
        </div>
        {{ $actions ?? '' }}
    </header>
    <div class="p-4 sm:p-6">
        {{ $slot }}
    </div>
</section>
