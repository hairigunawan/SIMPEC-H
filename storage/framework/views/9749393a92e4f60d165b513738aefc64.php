<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f9f8">
    <title><?php echo $__env->yieldContent('title', 'Panel SIMPEC-H'); ?></title>
    <?php echo $__env->yieldContent('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <?php ($isAdmin = auth()->user()?->role === \App\Models\User::ROLE_ADMIN); ?>

    <div class="min-h-screen lg:grid lg:grid-cols-[17rem_minmax(0,1fr)]">
        <aside class="border-b border-line bg-white px-4 py-4 sm:px-6 lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:justify-between lg:border-b-0 lg:border-r lg:px-5 lg:py-7">
            <div class="min-w-0">
                <a href="<?php echo e($isAdmin ? route('admin.dashboard') : route('supervisor.payments.index')); ?>" class="flex items-center gap-3">
                <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="" class="h-10 w-auto">
                <span class="text-sm font-semibold tracking-tight text-forest">SIMPEC-H</span>
                </a>

                <p class="mt-8 hidden text-xs font-semibold uppercase tracking-wide text-muted lg:block">Menu panel</p>
                <nav class="mt-4 flex gap-2 overflow-x-auto lg:grid lg:overflow-visible" aria-label="Navigasi panel">
                    <?php if($isAdmin): ?>
                        <?php $__currentLoopData = [
                            ['admin.dashboard', 'Dashboard'],
                            ['admin.accounts.index', 'Manajemen akun'],
                            ['admin.regions.index', 'Data wilayah'],
                            ['admin.tariffs.index', 'Manajemen tarif'],
                            ['admin.machines.index', 'Data alat'],
                            ['admin.rentals.index', 'Penyewaan lunas'],
                            ['admin.reports.index', 'Laporan'],
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route($route)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'flex min-h-11 shrink-0 items-center rounded-xl px-4 text-sm font-medium transition',
                                'bg-forest text-white' => request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route)),
                                'text-body hover:bg-paper hover:text-ink' => ! (request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route))),
                            ]); ?>"><?php echo e($label); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('supervisor.payments.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'flex min-h-11 shrink-0 items-center rounded-xl px-4 text-sm font-medium transition',
                            'bg-forest text-white' => request()->routeIs('supervisor.payments.*'),
                            'text-body hover:bg-paper hover:text-ink' => ! request()->routeIs('supervisor.payments.*'),
                        ]); ?>">Verifikasi pembayaran</a>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 border-t border-line pt-4 lg:mt-8">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-ink"><?php echo e(auth()->user()?->nama_lengkap); ?></p>
                    <p class="mt-1 text-xs text-muted"><?php echo e($isAdmin ? 'Administrator' : 'Pengawas'); ?></p>
                </div>
                <form method="POST" action="<?php echo e($isAdmin ? route('admin.logout') : route('supervisor.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-full border border-line px-4 text-sm font-medium text-ink transition hover:bg-paper focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main id="konten-utama" class="min-w-0 px-4 py-8 sm:px-6 lg:px-8 xl:px-10">
        <?php if(session('status')): ?>
            <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-2 list-inside list-disc">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="mb-7">
            <p class="section-label"><?php echo $__env->yieldContent('eyebrow', 'SIMPEC-H'); ?></p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink sm:text-4xl"><?php echo $__env->yieldContent('heading'); ?></h1>
            <?php if (! empty(trim($__env->yieldContent('description')))): ?>
                <p class="mt-3 max-w-3xl text-sm leading-6 text-body"><?php echo $__env->yieldContent('description'); ?></p>
            <?php endif; ?>
        </div>

        <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\Users\User\SIMPEC-H\resources\views/layouts/admin.blade.php ENDPATH**/ ?>