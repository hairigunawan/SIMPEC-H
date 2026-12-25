<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6f2">
    <title><?php echo $__env->yieldContent('title', 'Panel Pengawas — SIMPEC-H'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo $__env->yieldContent('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="font-sidebar min-h-screen bg-sup-page text-sup-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <?php
        $currentLabel = match (true) {
            request()->routeIs('supervisor.regions.index') => 'Sebaran Lahan',
            request()->routeIs('supervisor.harvests.index') => 'Pemanenan',
            request()->routeIs('supervisor.harvests.schedule') => 'Jadwal',
            request()->routeIs('supervisor.finance.*') => 'Keuangan',
            request()->routeIs('supervisor.machines.*') => 'Alat',
            request()->routeIs('supervisor.staff.*') => 'Staf Alat',
            request()->routeIs('supervisor.payments.*') => 'Verifikasi Pembayaran',
            default => 'Ringkasan',
        };
        $isDashboard = request()->routeIs('supervisor.dashboard');
    ?>

    <div data-admin-layout class="admin-layout supervisor-layout min-h-screen bg-sup-page lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-sup-ink/40 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <?php if (isset($component)) { $__componentOriginalbebe114f3ccde4b38d7462a3136be045 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbebe114f3ccde4b38d7462a3136be045 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar','data' => ['user' => auth()->user(),'isAdmin' => false,'pendingHarvestCount' => (int) ($pendingHarvestCount ?? 0)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'is-admin' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'pending-harvest-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((int) ($pendingHarvestCount ?? 0))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbebe114f3ccde4b38d7462a3136be045)): ?>
<?php $attributes = $__attributesOriginalbebe114f3ccde4b38d7462a3136be045; ?>
<?php unset($__attributesOriginalbebe114f3ccde4b38d7462a3136be045); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbebe114f3ccde4b38d7462a3136be045)): ?>
<?php $component = $__componentOriginalbebe114f3ccde4b38d7462a3136be045; ?>
<?php unset($__componentOriginalbebe114f3ccde4b38d7462a3136be045); ?>
<?php endif; ?>

        <div class="flex min-h-screen min-w-0 flex-col bg-sup-page">
            <?php if (isset($component)) { $__componentOriginal6373466dcb6fd2c732f887c491d580cb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6373466dcb6fd2c732f887c491d580cb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.supervisor.topbar','data' => ['user' => auth()->user(),'pendingCount' => (int) ($pendingCount ?? 0),'pendingHarvestCount' => (int) ($pendingHarvestCount ?? 0),'currentLabel' => $currentLabel]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('supervisor.topbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'pending-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((int) ($pendingCount ?? 0)),'pending-harvest-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((int) ($pendingHarvestCount ?? 0)),'current-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentLabel)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6373466dcb6fd2c732f887c491d580cb)): ?>
<?php $attributes = $__attributesOriginal6373466dcb6fd2c732f887c491d580cb; ?>
<?php unset($__attributesOriginal6373466dcb6fd2c732f887c491d580cb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6373466dcb6fd2c732f887c491d580cb)): ?>
<?php $component = $__componentOriginal6373466dcb6fd2c732f887c491d580cb; ?>
<?php unset($__componentOriginal6373466dcb6fd2c732f887c491d580cb); ?>
<?php endif; ?>

            <main id="konten-utama" class="min-w-0 flex-1">
                <div class="mx-auto w-full max-w-[88rem] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    <?php if(session('status')): ?>
                        <div role="status" class="mb-6 flex items-start gap-3 rounded-sup-card border border-sup-line border-l-4 border-l-sup-primary bg-sup-primary-soft/60 px-4 py-3.5 text-sm text-sup-ink shadow-sm sm:px-5">
                            <svg class="mt-0.5 size-5 shrink-0 text-sup-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                            <p class="leading-6"><?php echo e(session('status')); ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div role="alert" class="mb-6 rounded-sup-card border border-red-200 border-l-4 border-l-red-500 bg-red-50 px-4 py-3.5 text-sm text-red-900 shadow-sm sm:px-5">
                            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-2 list-inside list-disc space-y-1 leading-6">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex flex-wrap items-start justify-between gap-4', 'mb-6' => ! $isDashboard]); ?>">
                        <div class="min-w-0 max-w-3xl">
                            <h1 class="<?php echo \Illuminate\Support\Arr::toCssClasses(['font-semibold tracking-tight text-sup-ink', 'sr-only' => $isDashboard, 'text-[26px] leading-tight sm:text-3xl' => ! $isDashboard]); ?>" data-admin-page-title><?php echo $__env->yieldContent('heading'); ?></h1>
                            <?php if (! empty(trim($__env->yieldContent('description')))): ?>
                                <p class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-2 text-sm leading-6 text-sup-muted', 'sr-only' => $isDashboard]); ?>"><?php echo $__env->yieldContent('description'); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php if (! empty(trim($__env->yieldContent('actions')))): ?>
                            <div class="flex flex-wrap items-center gap-2">
                                <?php echo $__env->yieldContent('actions'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/layouts/supervisor.blade.php ENDPATH**/ ?>