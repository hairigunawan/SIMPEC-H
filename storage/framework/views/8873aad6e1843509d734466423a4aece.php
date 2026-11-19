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

<div class="mx-auto <?php echo e($width); ?> rounded-3xl border-none bg-white/30 backdrop-blur-md p-6 shadow-sm sm:p-10">
    <div class="flex items-center justify-between gap-4">
        <a href="<?php echo e(route('landing')); ?>" class="text-sm font-medium text-forest hover:underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
            </svg>
        </a>
        <p class="text-xs uppercase">Akun petani</p>
    </div>
    <h1 class="mt-5  text-xl font-semibold text-ink sm:text-2xl"><?php echo e($title); ?></h1>
    <p class="mt-3 text-xs leading-4 text-body/70"><?php echo e($description); ?></p>

    <?php echo e($slot); ?>

</div>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/auth/panel.blade.php ENDPATH**/ ?>