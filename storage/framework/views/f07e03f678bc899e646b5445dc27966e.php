<?php $__env->startSection('title', 'Dashboard Petani — SIMPEC-H'); ?>

<?php $__env->startSection('content'); ?>
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <div class="mx-auto max-w-4xl">
            <p class="section-label">Dashboard petani</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink sm:text-4xl">Selamat datang, <?php echo e($farmer->nama_lengkap); ?></h1>
            <p class="mt-3 text-sm leading-6 text-body">Akun Anda sudah aktif dan nomor WhatsApp telah terverifikasi.</p>

            <?php if(session('status')): ?>
                <p class="mt-6 rounded-xl bg-green-50 p-4 text-sm text-green-800" role="status"><?php echo e(session('status')); ?></p>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mt-6 rounded-xl bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="mt-8 grid gap-4 rounded-3xl border border-line bg-white p-6 shadow-sm sm:grid-cols-2 sm:p-8">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Nama lengkap</p>
                    <p class="mt-2 text-base font-medium text-ink"><?php echo e($farmer->nama_lengkap); ?></p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Desa</p>
                    <p class="mt-2 text-base font-medium text-ink"><?php echo e($farmer->desa); ?></p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Status akun</p>
                    <p class="mt-2 text-base font-medium text-forest">Aktif</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted">Status WhatsApp</p>
                    <p class="mt-2 text-base font-medium text-forest">Terverifikasi</p>
                </div>
            </div>

            <?php
                $paymentLabels = [
                    \App\Models\Rental::PAYMENT_PAID => 'Lunas',
                    \App\Models\Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
                    \App\Models\Rental::PAYMENT_FAILED => 'Gagal',
                    \App\Models\Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
                ];
                $paymentClasses = [
                    \App\Models\Rental::PAYMENT_PAID => 'bg-green-50 text-green-800',
                    \App\Models\Rental::PAYMENT_UNPAID => 'bg-amber-50 text-amber-800',
                    \App\Models\Rental::PAYMENT_FAILED => 'bg-red-50 text-red-800',
                    \App\Models\Rental::PAYMENT_EXPIRED => 'bg-slate-100 text-slate-700',
                ];
            ?>

            <div class="mt-8">
                <h2 class="text-lg font-semibold tracking-tight text-ink">Penyewaan Anda</h2>

                <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="mt-4 rounded-2xl border border-line bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-ink">
                                    <?php echo e($rental->village); ?> &middot; <?php echo e($rental->harvest_date->locale('id')->translatedFormat('j M Y')); ?>

                                </p>
                                <p class="mt-1 text-xs text-muted"><?php echo e(number_format($rental->bag_count, 0, ',', '.')); ?> karung &middot; <?php echo e(rtrim(rtrim(number_format((float) $rental->harvest_kg, 2, ',', '.'), '0'), ',')); ?> kg</p>
                                <p class="mt-2 text-base font-semibold text-ink">Rp <?php echo e(number_format($rental->total_amount, 0, ',', '.')); ?></p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold <?php echo e($paymentClasses[$rental->payment_status] ?? 'bg-slate-100 text-slate-700'); ?>">
                                    <?php echo e($paymentLabels[$rental->payment_status] ?? $rental->payment_status); ?>

                                </span>
                                <?php if($rental->midtrans_status): ?>
                                    <p class="mt-1 text-[11px] text-muted">Status Midtrans: <?php echo e($rental->midtrans_status); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if($rental->payment_status !== \App\Models\Rental::PAYMENT_PAID): ?>
                            <form method="POST" action="<?php echo e(route('farmer.payments.pay', $rental)); ?>" class="mt-4">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full bg-forest px-5 text-sm font-medium text-white transition hover:bg-forest/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
                                    Bayar sekarang (Midtrans)
                                </button>
                            </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="mt-4 rounded-2xl border border-line bg-white p-6 text-sm text-muted">Belum ada data penyewaan.</p>
                <?php endif; ?>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="<?php echo e(route('landing')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line bg-white px-5 text-sm font-medium text-forest transition hover:bg-mist">
                    Kembali ke beranda
                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-medium text-white transition hover:bg-forest/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/dashboard/farmer.blade.php ENDPATH**/ ?>