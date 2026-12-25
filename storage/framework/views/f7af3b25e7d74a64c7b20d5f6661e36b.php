<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'name',
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'id' => null,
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
    'name',
    'type' => 'text',
    'value' => null,
    'autocomplete' => null,
    'id' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $id ??= $name;
    $descriptions = array_filter([
        $slot->isNotEmpty() ? $id.'-hint' : null,
        $errors->has($name) ? 'auth-error-'.$name : null,
    ]);
?>

<div data-auth-field class="min-w-0">
    <label for="<?php echo e($id); ?>" class="mb-2 block text-sm font-medium text-ink"><?php echo e($label); ?></label>
    <div class="relative">
        <input
            id="<?php echo e($id); ?>"
            name="<?php echo e($name); ?>"
            type="<?php echo e($type); ?>"
            <?php if($value !== null && $type !== 'password'): ?> value="<?php echo e($value); ?>" <?php endif; ?>
            <?php if($autocomplete !== null): ?> autocomplete="<?php echo e($autocomplete); ?>" <?php endif; ?>
            <?php if($errors->has($name)): ?> aria-invalid="true" <?php endif; ?>
            <?php if($descriptions): ?> aria-describedby="<?php echo e(implode(' ', $descriptions)); ?>" <?php endif; ?>
            <?php echo e($attributes->merge(['class' => 'min-h-12 w-full rounded-xl border px-4 text-sm text-ink'])); ?>

        >
        <?php if($type === 'password'): ?>
            <button type="button" hidden data-password-toggle aria-controls="<?php echo e($id); ?>" aria-label="Tampilkan <?php echo e(mb_strtolower($label)); ?>"
                    data-label="<?php echo e(mb_strtolower($label)); ?>" class="absolute inset-y-0 right-0 my-auto size-11 rounded-xl text-muted">
                <svg class="mx-auto size-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                    <path data-eye-slash pathLength="1" d="M3 3 21 21"/>
                </svg>
            </button>
        <?php endif; ?>
    </div>
    <?php if($slot->isNotEmpty()): ?>
        <p id="<?php echo e($id); ?>-hint" class="mt-2 text-xs text-muted"><?php echo e($slot); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/auth/field.blade.php ENDPATH**/ ?>