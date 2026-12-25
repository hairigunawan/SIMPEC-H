<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'rows' => [],
    'label' => 'Grafik karung per minggu',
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
    'rows' => [],
    'label' => 'Grafik karung per minggu',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->class(['relative h-56 sm:h-64'])); ?>>
    <canvas
        data-supervisor-chart
        data-chart="<?php echo e(\Illuminate\Support\Js::encode($rows)); ?>"
        role="img"
        aria-label="<?php echo e($label); ?>"
    ></canvas>
</div>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/bar-chart.blade.php ENDPATH**/ ?>