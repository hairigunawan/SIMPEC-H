<?php $__env->startSection('title', 'Keuangan — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Pembagian dan pembayaran'); ?>
<?php $__env->startSection('heading', 'Keuangan'); ?>
<?php $__env->startSection('description', 'Pantau pembagian bagi hasil, pembayaran tertunda, lunas, terlambat, dan laporan keuangan.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <div class="rounded-admin-card border border-admin-line bg-admin-surface p-5"><p class="text-xs text-admin-muted">Menunggu</p><p class="mt-2 text-xl font-semibold text-admin-ink">Rp <?php echo e(number_format($summary['pending'], 0, ',', '.')); ?></p></div>
        <div class="rounded-admin-card border border-admin-line bg-admin-surface p-5"><p class="text-xs text-admin-muted">Lunas</p><p class="mt-2 text-xl font-semibold text-emerald-700">Rp <?php echo e(number_format($summary['paid'], 0, ',', '.')); ?></p></div>
        <div class="rounded-admin-card border border-admin-line bg-admin-surface p-5"><p class="text-xs text-admin-muted">Lupa/terlambat bayar</p><p class="mt-2 text-xl font-semibold text-red-700">Rp <?php echo e(number_format($summary['overdue'], 0, ',', '.')); ?></p></div>
    </div>

    <nav class="mb-5 flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = ['all' => 'Semua', 'pending' => 'Tertunda', 'paid' => 'Lunas', 'overdue' => 'Lupa bayar', 'share' => 'Pembagian']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('supervisor.finance.index', $value === 'all' ? [] : ['tab' => $value])); ?>" class="min-h-9 rounded-admin-control px-3 py-2 text-xs font-medium <?php echo e($tab === $value ? 'bg-admin-blue/25 text-admin-ink' : 'border border-admin-line text-slate-600'); ?>"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('supervisor.finance.export')); ?>" class="ml-auto inline-flex min-h-9 items-center rounded-admin-control border border-admin-line px-3 text-xs font-medium text-admin-ink">Unduh laporan CSV</a>
    </nav>

    <?php if($tab === 'share'): ?>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm"><thead class="bg-admin-page text-xs text-admin-muted"><tr><th class="px-5 py-4">Penyewaan</th><th class="px-5 py-4">Petani</th><th class="px-5 py-4">Pengawas</th><th class="px-5 py-4">Operator</th><th class="px-5 py-4">Pengarungan</th></tr></thead><tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $shareRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td class="px-5 py-4 font-medium text-admin-ink">SWH-<?php echo e(str_pad((string) $row['rental']->id, 5, '0', STR_PAD_LEFT)); ?></td><td class="px-5 py-4"><?php echo e($row['rental']->farmer->nama_lengkap); ?></td><td class="px-5 py-4">Rp <?php echo e(number_format($row['supervisor_share'], 0, ',', '.')); ?></td><td class="px-5 py-4">Rp <?php echo e(number_format($row['operator_share'], 0, ',', '.')); ?></td><td class="px-5 py-4">Rp <?php echo e(number_format($row['helper_share'], 0, ',', '.')); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-5 py-14 text-center text-admin-muted">Belum ada pembagian dari pembayaran lunas.</td></tr>
                <?php endif; ?>
            </tbody></table></div>
        </section>
    <?php else: ?>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-sm"><thead class="bg-admin-page text-xs text-admin-muted"><tr><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Petani</th><th class="px-5 py-4">Desa</th><th class="px-5 py-4">Total</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php ($isOverdue = $rental->payment_status !== 'paid' && $rental->harvest_date->lte(now()->subDays(30))); ?>
                    <tr>
                        <td class="px-5 py-4"><?php echo e($rental->harvest_date->format('d/m/Y')); ?></td>
                        <td class="px-5 py-4 font-medium text-admin-ink"><?php echo e($rental->farmer->nama_lengkap); ?></td>
                        <td class="px-5 py-4"><?php echo e($rental->village); ?></td>
                        <td class="px-5 py-4 font-semibold">Rp <?php echo e(number_format($rental->total_amount, 0, ',', '.')); ?></td>
                        <td class="px-5 py-4">
                            <?php if($rental->payment_status === 'paid'): ?>
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs text-emerald-700">Lunas</span>
                            <?php elseif($isOverdue): ?>
                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs text-red-700">Lupa bayar</span>
                            <?php else: ?>
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs text-amber-700">Tertunda</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <?php if($rental->payment_status !== 'paid'): ?>
                                <form method="POST" action="<?php echo e(route('supervisor.payments.paid', $rental)); ?>" onsubmit="return confirm('Tandai pembayaran ini sebagai lunas?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="from" value="finance">
                                    <button type="submit" class="inline-flex min-h-9 items-center rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-admin-ink">Tandai lunas</button>
                                </form>
                            <?php else: ?>
                                <span class="text-xs text-admin-muted">Terverifikasi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-5 py-14 text-center text-admin-muted">Tidak ada data keuangan.</td></tr>
                <?php endif; ?>
            </tbody></table></div>
        </section>
        <div class="mt-5"><?php echo e($rentals->links()); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/finance/index.blade.php ENDPATH**/ ?>