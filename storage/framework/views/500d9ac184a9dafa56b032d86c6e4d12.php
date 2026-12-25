<?php $__env->startSection('title', 'Lupa Password — SIMPEC-H'); ?>

<?php $__env->startSection('content'); ?>
    <section class="relative isolate flex min-h-dvh items-center justify-center overflow-x-clip px-5 py-10 sm:px-8">
        <div class="absolute inset-0 -z-10 overflow-hidden">
        <img data-auth-background class="size-full object-cover object-center"
            src="<?php echo e(asset('images/alat-bg.png')); ?>"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
        >
        </div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-forest/35 via-transparent to-black/40" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-lg">
            <?php if (isset($component)) { $__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.panel','data' => ['title' => 'Lupa password?','description' => 'Masukkan nomor WhatsApp terdaftar untuk menerima kode OTP. Setelah mengirim, Anda dapat memasukkan kode dan membuat password baru.','width' => 'max-w-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Lupa password?','description' => 'Masukkan nomor WhatsApp terdaftar untuk menerima kode OTP. Setelah mengirim, Anda dapat memasukkan kode dan membuat password baru.','width' => 'max-w-lg']); ?>
                <?php if (isset($component)) { $__componentOriginal43bdb3262bd85bb961eca347472fc687 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal43bdb3262bd85bb961eca347472fc687 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.status','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal43bdb3262bd85bb961eca347472fc687)): ?>
<?php $attributes = $__attributesOriginal43bdb3262bd85bb961eca347472fc687; ?>
<?php unset($__attributesOriginal43bdb3262bd85bb961eca347472fc687); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal43bdb3262bd85bb961eca347472fc687)): ?>
<?php $component = $__componentOriginal43bdb3262bd85bb961eca347472fc687; ?>
<?php unset($__componentOriginal43bdb3262bd85bb961eca347472fc687); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal26e94262b7a35104ec5e89bdc0428d3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.validation-errors','data' => ['heading' => 'Permintaan belum dapat diproses:']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.validation-errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Permintaan belum dapat diproses:']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d)): ?>
<?php $attributes = $__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d; ?>
<?php unset($__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal26e94262b7a35104ec5e89bdc0428d3d)): ?>
<?php $component = $__componentOriginal26e94262b7a35104ec5e89bdc0428d3d; ?>
<?php unset($__componentOriginal26e94262b7a35104ec5e89bdc0428d3d); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.form','data' => ['action' => ''.e(route('password.send')).'','class' => 'mt-8 grid gap-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('password.send')).'','class' => 'mt-8 grid gap-5']); ?>
                    <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Nomor WhatsApp','placeholder' => '628..........','name' => 'no_hp','type' => 'tel','value' => old('no_hp'),'autocomplete' => 'tel','inputmode' => 'tel','maxlength' => '14','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nomor WhatsApp','placeholder' => '628..........','name' => 'no_hp','type' => 'tel','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('no_hp')),'autocomplete' => 'tel','inputmode' => 'tel','maxlength' => '14','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.submit-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.submit-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Kirim kode OTP <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb)): ?>
<?php $attributes = $__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb; ?>
<?php unset($__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb)): ?>
<?php $component = $__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb; ?>
<?php unset($__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb); ?>
<?php endif; ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288)): ?>
<?php $attributes = $__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288; ?>
<?php unset($__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288)): ?>
<?php $component = $__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288; ?>
<?php unset($__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288); ?>
<?php endif; ?>

                <p class="mt-2 text-start mx-2 text-sm text-body">
                    <a data-auth-links href="<?php echo e(route('login')); ?>" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:decoration-forest">Kembali ke login</a>
                </p>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba)): ?>
<?php $attributes = $__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba; ?>
<?php unset($__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba)): ?>
<?php $component = $__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba; ?>
<?php unset($__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba); ?>
<?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/auth/farmer-password-request.blade.php ENDPATH**/ ?>