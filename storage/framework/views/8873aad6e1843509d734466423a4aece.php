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

<div data-auth-container class="mx-auto <?php echo e($width); ?> rounded-3xl border-none bg-white/30 backdrop-blur-sm p-6 shadow-sm sm:p-10">
    <div class="flex items-center justify-between gap-4">
        <a data-auth-links aria-label="Kembali ke beranda" href="<?php echo e(route('landing')); ?>" class="text-sm font-medium text-forest hover:underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
            </svg>
        </a>
        <?php if (isset($component)) { $__componentOriginala78585284581daae177d448ae16c046d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala78585284581daae177d448ae16c046d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.logo','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala78585284581daae177d448ae16c046d)): ?>
<?php $attributes = $__attributesOriginala78585284581daae177d448ae16c046d; ?>
<?php unset($__attributesOriginala78585284581daae177d448ae16c046d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala78585284581daae177d448ae16c046d)): ?>
<?php $component = $__componentOriginala78585284581daae177d448ae16c046d; ?>
<?php unset($__componentOriginala78585284581daae177d448ae16c046d); ?>
<?php endif; ?>
        <p class="text-[10px] uppercase sm:text-xs">Akun petani</p>
    </div>
    <h1 data-auth-heading class="mt-5  text-xl font-semibold text-ink sm:text-2xl"><span><?php echo e($title); ?></span></h1>
    <p data-auth-description class="mt-3 text-xs leading-5 text-body"><?php echo e($description); ?></p>

    <?php echo e($slot); ?>

</div>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/auth/panel.blade.php ENDPATH**/ ?>