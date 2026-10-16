
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['src', 'tone' => 'green', 'alt' => '']));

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

foreach (array_filter((['src', 'tone' => 'green', 'alt' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $tones = [
        'green' => '#d6e3b8,#7a9a47',
        'gold'  => '#f1e0a4,#c99a3f',
        'sky'   => '#d4e6ee,#6aa0b8',
        'earth' => '#e3cfae,#8a6a3a',
    ];
    $gradient = $tones[$tone] ?? $tones['green'];
?>

<div <?php echo e($attributes->merge(['class' => 'bg-cover bg-center'])); ?>

     style="background-image:url('<?php echo e(asset($src)); ?>'),linear-gradient(135deg,<?php echo e($gradient); ?>)"
     role="img" aria-label="<?php echo e($alt); ?>"></div>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/components/photo.blade.php ENDPATH**/ ?>