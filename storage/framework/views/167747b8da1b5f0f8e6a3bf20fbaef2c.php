<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'subtitle']));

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

foreach (array_filter((['title', 'subtitle']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section <?php echo e($attributes->class(['overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface'])); ?>>
    <header class="flex flex-col gap-4 px-5 py-5 sm:px-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-[15px] font-semibold tracking-tight text-admin-ink"><?php echo e($title); ?></h2>
                <p class="mt-1 text-[11px] leading-5 text-admin-muted"><?php echo e($subtitle); ?></p>
            </div>
            <?php echo e($actions ?? ''); ?>

        </div>
        <?php if(isset($toolbar)): ?>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <?php echo e($toolbar); ?>

            </div>
        <?php endif; ?>
    </header>
    <div class="overflow-x-auto">
        <?php echo e($slot); ?>

    </div>
</section>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/data-table.blade.php ENDPATH**/ ?>