<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'required' => false,
    'alignment' => 'center',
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
    'name',
    'id' => null,
    'value' => '1',
    'checked' => false,
    'required' => false,
    'alignment' => 'center',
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

<label for="<?php echo e($id); ?>" class="flex <?php echo e($alignment === 'start' ? 'items-start' : 'items-center'); ?> gap-3 text-sm leading-6 text-body">
    <input
        id="<?php echo e($id); ?>"
        name="<?php echo e($name); ?>"
        type="checkbox"
        value="<?php echo e($value); ?>"
        <?php if($checked): echo 'checked'; endif; ?>
        <?php if($required): echo 'required'; endif; ?>
        class="<?php echo e($alignment === 'start' ? 'mt-1 ' : ''); ?>size-4 rounded border-line accent-forest"
    >
    <span><?php echo e($slot); ?></span>
</label>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/components/auth/checkbox.blade.php ENDPATH**/ ?>