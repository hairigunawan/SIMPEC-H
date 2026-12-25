<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f6f3">
    <title><?php echo $__env->yieldContent('title', 'Panel SIMPEC-H'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <?php echo $__env->yieldContent('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-admin-canvas font-sidebar text-admin-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <?php
        $isAdmin = auth()->user()?->peran === \App\Models\User::ROLE_ADMIN;
        $selectedYear = isset($year) ? (int) $year : now()->year;
        $availableYears = isset($yearOptions) ? $yearOptions : range(now()->year, 2000);
        $currentPeriodLabel = isset($periodLabel) ? $periodLabel : 'Periode tahun panen '.$selectedYear;
        $pendingCount = isset($metrics['pending_payments'])
            ? (int) $metrics['pending_payments']
            : \App\Models\Rental::query()
                ->where('status_pembayaran', \App\Models\Rental::PAYMENT_UNPAID)
                ->whereBetween('tanggal_panen', [sprintf('%d-01-01', $selectedYear), sprintf('%d-12-31', $selectedYear)])
                ->count();
    ?>

    <div data-admin-layout class="admin-layout min-h-screen bg-admin-page lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/35 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <?php if (isset($component)) { $__componentOriginalbebe114f3ccde4b38d7462a3136be045 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbebe114f3ccde4b38d7462a3136be045 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.sidebar','data' => ['user' => auth()->user(),'isAdmin' => $isAdmin]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'is-admin' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isAdmin)]); ?>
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

        <div class="flex min-h-screen min-w-0 flex-col bg-admin-page">
            <?php if (isset($component)) { $__componentOriginal232f012cda936a4eb249de3234ccfddd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal232f012cda936a4eb249de3234ccfddd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.topbar','data' => ['user' => auth()->user(),'isAdmin' => $isAdmin,'year' => $selectedYear,'yearOptions' => $availableYears,'periodLabel' => $currentPeriodLabel,'pendingCount' => $pendingCount]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.topbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'is-admin' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isAdmin),'year' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($selectedYear),'year-options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($availableYears),'period-label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($currentPeriodLabel),'pending-count' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pendingCount)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal232f012cda936a4eb249de3234ccfddd)): ?>
<?php $attributes = $__attributesOriginal232f012cda936a4eb249de3234ccfddd; ?>
<?php unset($__attributesOriginal232f012cda936a4eb249de3234ccfddd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal232f012cda936a4eb249de3234ccfddd)): ?>
<?php $component = $__componentOriginal232f012cda936a4eb249de3234ccfddd; ?>
<?php unset($__componentOriginal232f012cda936a4eb249de3234ccfddd); ?>
<?php endif; ?>

            <main id="konten-utama" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'admin-dashboard min-w-0 flex-1 px-4 sm:px-6 lg:px-8',
                'py-4 lg:py-5 xl:px-8' => request()->routeIs('admin.dashboard'),
                'py-6 lg:py-8 xl:px-10' => ! request()->routeIs('admin.dashboard'),
            ]); ?>">
                <?php if(session('status')): ?>
                    <div role="status" class="mb-6 rounded-admin-control border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div role="alert" class="mb-6 rounded-admin-control border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                        <ul class="mt-2 list-inside list-disc">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mb-0' => request()->routeIs('admin.dashboard'),' ' => ! request()->routeIs('admin.dashboard')]); ?>">
                    <h1 class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-1 font-semibold tracking-tight text-admin-ink', 'sr-only' => request()->routeIs('admin.dashboard', 'supervisor.dashboard'), 'text-[26px] sm:text-[30px]' => ! request()->routeIs('admin.dashboard', 'supervisor.dashboard')]); ?>" data-admin-page-title><?php echo $__env->yieldContent('heading'); ?></h1>
                    <?php if (! empty(trim($__env->yieldContent('description')))): ?>
                        <p class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mt-2 max-w-3xl text-sm leading-6 text-admin-muted', 'sr-only' => request()->routeIs('admin.dashboard', 'supervisor.dashboard')]); ?>"><?php echo $__env->yieldContent('description'); ?></p>
                    <?php endif; ?>
                </div>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/layouts/admin.blade.php ENDPATH**/ ?>