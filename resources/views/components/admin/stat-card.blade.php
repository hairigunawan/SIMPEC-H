@props([
    'label',
    'value',
    'change' => null,
    'comparison',
    'trend' => 'neutral',
    'footerNote' => 'dari periode sebelumnya',
    'accent' => 'blue',
])

@php
    $accentClass = match ($accent) {
        'cyan' => 'border-l-admin-cyan',
        'green' => 'border-l-admin-green',
        'red' => 'border-l-admin-red',
        default => 'border-l-admin-blue',
    };
    $trendClass = match ($trend) {
        'up' => 'bg-emerald-50 text-emerald-700',
        'down' => 'bg-red-50 text-red-700',
        default => 'bg-slate-100 text-slate-500',
    };
@endphp

<article {{ $attributes->class(['min-w-0 border-l-[3px] bg-admin-surface px-4 py-4 sm:px-5', $accentClass]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="min-w-0 text-xs font-medium text-admin-muted">{{ $label }}</p>
        <button type="button" class="grid size-7 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink" aria-label="Opsi {{ $label }}">
            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
        </button>
    </div>

    <div class="mt-2 flex min-h-10 flex-wrap items-baseline gap-x-2 gap-y-1">
        <p @class([
            'font-semibold tracking-tight text-admin-ink',
            'text-2xl sm:text-[2rem]' => mb_strlen((string) $value) < 14,
            'text-xl sm:text-2xl' => mb_strlen((string) $value) >= 14,
        ])>{{ $value }}</p>
        @if ($change !== null)
            <span @class([
                'text-xs font-semibold',
                'text-emerald-700' => $trend === 'up',
                'text-red-700' => $trend === 'down',
                'text-admin-muted' => $trend === 'neutral',
            ])>{{ $change }}</span>
        @endif
    </div>

    <div class="mt-4 flex min-h-9 items-center justify-between gap-2 border-t border-admin-line pt-3">
        <span class="flex min-w-0 items-center gap-2 text-[11px] font-medium text-admin-muted">
            <span @class(['grid size-6 shrink-0 place-items-center rounded-full', $trendClass])>
                @if ($trend === 'up')
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 14 5-5 5 5"/><path d="M12 19V9"/></svg>
                @elseif ($trend === 'down')
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 10 5 5 5-5"/><path d="M12 5v10"/></svg>
                @else
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/></svg>
                @endif
            </span>
            <span class="truncate">{{ $comparison }}</span>
        </span>
        <span class="shrink-0 text-right text-[10px] text-admin-muted">{{ $footerNote }}</span>
    </div>
</article>
