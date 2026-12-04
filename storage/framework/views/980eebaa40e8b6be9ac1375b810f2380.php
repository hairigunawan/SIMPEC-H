<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'value',
    'change' => null,
    'comparison',
    'trend' => 'neutral',
    'footerNote' => 'dari periode sebelumnya',
    'accent' => 'blue',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'label',
    'value',
    'change' => null,
    'comparison',
    'trend' => 'neutral',
    'footerNote' => 'dari periode sebelumnya',
    'accent' => 'blue',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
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
?>

<article <?php echo e($attributes->class(['min-w-0 border-l-[3px] bg-admin-surface px-4 py-4 sm:px-5', $accentClass])); ?>>
    <div class="flex items-start justify-between gap-3">
        <p class="min-w-0 text-xs font-medium text-admin-muted"><?php echo e($label); ?></p>
        <button type="button" class="grid size-7 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink" aria-label="Opsi <?php echo e($label); ?>">
            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
        </button>
    </div>

    <div class="mt-2 flex min-h-10 flex-wrap items-baseline gap-x-2 gap-y-1">
        <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'font-semibold tracking-tight text-admin-ink',
            'text-2xl sm:text-[2rem]' => mb_strlen((string) $value) < 14,
            'text-xl sm:text-2xl' => mb_strlen((string) $value) >= 14,
        ]); ?>"><?php echo e($value); ?></p>
        <?php if($change !== null): ?>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'text-xs font-semibold',
                'text-emerald-700' => $trend === 'up',
                'text-red-700' => $trend === 'down',
                'text-admin-muted' => $trend === 'neutral',
            ]); ?>"><?php echo e($change); ?></span>
        <?php endif; ?>
    </div>

    <div class="mt-4 flex min-h-9 items-center justify-between gap-2 border-t border-admin-line pt-3">
        <span class="flex min-w-0 items-center gap-2 text-[11px] font-medium text-admin-muted">
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['grid size-6 shrink-0 place-items-center rounded-full', $trendClass]); ?>">
                <?php if($trend === 'up'): ?>
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 14 5-5 5 5"/><path d="M12 19V9"/></svg>
                <?php elseif($trend === 'down'): ?>
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 10 5 5 5-5"/><path d="M12 5v10"/></svg>
                <?php else: ?>
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/></svg>
                <?php endif; ?>
            </span>
            <span class="truncate"><?php echo e($comparison); ?></span>
        </span>
        <span class="shrink-0 text-right text-[10px] text-admin-muted"><?php echo e($footerNote); ?></span>
    </div>
</article>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/stat-card.blade.php ENDPATH**/ ?>