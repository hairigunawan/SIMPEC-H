<?php $__env->startSection('title', 'Dashboard Pengawas — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Ringkasan operasional'); ?>
<?php $__env->startSection('heading', 'Dashboard pengawas'); ?>
<?php $__env->startSection('description', 'Pantau pengajuan panen, jadwal, pembayaran, dan kondisi alat.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <?php $__currentLoopData = [
            ['Pengajuan menunggu', $pendingRequests, 'supervisor.harvests.index', ['status' => 'pending']],
            ['Jadwal disepakati', $scheduledHarvests, 'supervisor.harvests.schedule', []],
            ['Pembayaran tertunda', $pendingPayments, 'supervisor.finance.index', ['tab' => 'pending']],
            ['Pembayaran lunas', $paidPayments, 'supervisor.finance.index', ['tab' => 'paid']],
            ['Alat tersedia', $machineAvailable, 'supervisor.machines.index', []],
            ['Alat perawatan', $machineMaintenance, 'supervisor.machines.index', []],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($metric[2], $metric[3])); ?>" class="rounded-admin-card border border-admin-line bg-admin-surface p-5 transition hover:border-slate-300">
                <p class="text-xs text-admin-muted"><?php echo e($metric[0]); ?></p>
                <p class="mt-2 text-2xl font-semibold text-admin-ink"><?php echo e(number_format($metric[1], 0, ',', '.')); ?></p>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Penyewaan terbaru</h2></header>
            <div class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $recentRentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div><p class="text-sm font-semibold text-admin-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p><p class="mt-1 text-xs text-admin-muted"><?php echo e($rental->village); ?> · <?php echo e($rental->harvest_date->format('d/m/Y')); ?></p></div>
                        <span class="text-sm font-semibold text-admin-ink">Rp <?php echo e(number_format($rental->total_amount, 0, ',', '.')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-10 text-center text-sm text-admin-muted">Belum ada penyewaan.</p>
                <?php endif; ?>
            </div>
        </section>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Biaya alat terbaru</h2></header>
            <div class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $recentExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between gap-4 px-5 py-4">
                        <div><p class="text-sm font-semibold text-admin-ink"><?php echo e($expense->type === 'repair' ? 'Perbaikan' : 'Mobilisasi'); ?></p><p class="mt-1 text-xs text-admin-muted"><?php echo e($expense->machine?->unit_code ?? 'Umum'); ?> · <?php echo e($expense->expense_date->format('d/m/Y')); ?></p></div>
                        <span class="text-sm font-semibold text-admin-ink">Rp <?php echo e(number_format($expense->amount, 0, ',', '.')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-10 text-center text-sm text-admin-muted">Belum ada biaya alat.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/dashboard.blade.php ENDPATH**/ ?>