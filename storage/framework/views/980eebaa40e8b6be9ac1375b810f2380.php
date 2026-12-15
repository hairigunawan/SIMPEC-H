<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'value',
    'change' => null,
    'comparison' => '',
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
    'comparison' => '',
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
    $icon = match ($accent) {
        'cyan' => 'bags',
        'green' => 'wallet',
        'red' => 'clock',
        default => 'receipt',
    };
?>

<article <?php echo e($attributes->class(['min-w-0 rounded-admin-card border border-admin-line bg-admin-surface p-4 transition hover:border-admin-ink/15 sm:p-5'])); ?>>
    <div class="flex items-start justify-between gap-3">
        <p class="min-w-0 pt-1 text-[11px] font-medium leading-4 text-admin-muted"><?php echo e($label); ?></p>
        <span class="grid size-8 shrink-0 place-items-center rounded-[0.6rem] bg-admin-page text-admin-ink" aria-hidden="true">
            <?php switch($icon):
                case ('bags'): ?>
                    <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16"/><path d="M6 20V9l6-4 6 4v11"/><path d="M10 20v-5h4v5"/></svg>
                    <?php break; ?>
                <?php case ('wallet'): ?>
                    <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"/><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-6H6"/><path d="M16 13h.01"/></svg>
                    <?php break; ?>
                <?php case ('clock'): ?>
                    <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <?php break; ?>
                <?php default: ?>
                    <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/></svg>
            <?php endswitch; ?>
        </span>
    </div>

    <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'mt-3 font-semibold tracking-tight text-admin-ink',
        'text-[28px] sm:text-[30px]' => mb_strlen((string) $value) < 14,
        'text-xl sm:text-2xl' => mb_strlen((string) $value) >= 14,
    ]); ?>"><?php echo e($value); ?></p>

    <div class="mt-2.5 flex flex-wrap items-center gap-x-2 gap-y-1">
        <?php if($change !== null): ?>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'inline-flex items-center gap-1 rounded-full px-1.5 py-0.5 text-[11px] font-semibold',
                'bg-emerald-50 text-emerald-700' => $trend === 'up',
                'bg-red-50 text-red-700' => $trend === 'down',
                'bg-admin-page text-admin-muted' => $trend === 'neutral',
            ]); ?>">
                <?php if($trend === 'up'): ?>
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 14 5-5 5 5"/></svg>
                <?php elseif($trend === 'down'): ?>
                    <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>
                <?php endif; ?>
                <?php echo e($change); ?>

            </span>
        <?php endif; ?>
        <?php if($comparison): ?>
            <span class="min-w-0 text-[11px] leading-4 text-admin-muted"><?php echo e($comparison); ?></span>
        <?php endif; ?>
    </div>

    <p class="mt-1 text-[10px] leading-4 text-admin-muted/90"><?php echo e($footerNote); ?></p>
</article>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/stat-card.blade.php ENDPATH**/ ?>