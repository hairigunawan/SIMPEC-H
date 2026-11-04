<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'description', 'width' => 'max-w-xl']));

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

foreach (array_filter((['title', 'description', 'width' => 'max-w-xl']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="mx-auto <?php echo e($width); ?> rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-10">
    <a href="<?php echo e(route('landing')); ?>" class="text-sm font-medium text-forest hover:underline">Kembali ke beranda</a>
    <p class="text-xs uppercase">Akun petani</p>
    <h1 class="mt-2 text-3xl font-semibold text-ink sm:text-4xl"><?php echo e($title); ?></h1>
    <p class="mt-3 text-sm leading-6 text-body"><?php echo e($description); ?></p>

    <?php echo e($slot); ?>

</div>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/components/auth/panel.blade.php ENDPATH**/ ?>