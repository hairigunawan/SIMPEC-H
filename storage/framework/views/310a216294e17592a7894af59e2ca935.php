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
?>

<div>
    <label for="<?php echo e($id); ?>" class="mb-2 block text-sm font-medium text-ink"><?php echo e($label); ?></label>
    <input
        id="<?php echo e($id); ?>"
        name="<?php echo e($name); ?>"
        type="<?php echo e($type); ?>"
        <?php if($value !== null): ?> value="<?php echo e($value); ?>" <?php endif; ?>
        <?php if($autocomplete !== null): ?> autocomplete="<?php echo e($autocomplete); ?>" <?php endif; ?>
        <?php echo e($attributes->merge(['class' => 'min-h-12 w-full rounded-xl border bg-white px-4 text-sm text-ink'])); ?>

    >
    <?php if($slot->isNotEmpty()): ?>
        <p class="mt-2 text-xs text-muted"><?php echo e($slot); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/components/auth/field.blade.php ENDPATH**/ ?>