@props(['title', 'subtitle'])

<section {{ $attributes->class(['overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface']) }}>
    <header class="flex flex-col gap-4 px-5 py-5 sm:px-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-[15px] font-semibold tracking-tight text-admin-ink">{{ $title }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-admin-muted">{{ $subtitle }}</p>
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
