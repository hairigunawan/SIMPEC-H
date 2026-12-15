@props(['title', 'subtitle'])

<section {{ $attributes->class(['overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface']) }}>
    <header class="flex flex-wrap items-start justify-between gap-3 px-5 pt-5 sm:px-6">
        <div>
            <h2 class="text-[15px] font-semibold tracking-tight text-admin-ink">{{ $title }}</h2>
            <p class="mt-1 text-[11px] leading-5 text-admin-muted">{{ $subtitle }}</p>
        </div>
        {{ $actions ?? '' }}
    </header>
    <div class="p-4 sm:p-6">
        {{ $slot }}
    </div>
</section>
