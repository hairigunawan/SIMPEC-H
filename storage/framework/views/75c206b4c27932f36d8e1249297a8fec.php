<?php $__env->startSection('title', 'Dashboard Admin — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Ringkasan pengelolaan'); ?>
<?php $__env->startSection('heading', 'Dashboard Admin'); ?>
<?php $__env->startSection('description', 'Ringkasan petani, staf, penerimaan dari penyewaan lunas, alat, dan aktivitas penyewaan berdasarkan tanggal panen.'); ?>

<?php $__env->startSection('content'); ?>
    <p class="mb-6 text-sm text-body">Selamat datang, <span class="font-semibold text-ink"><?php echo e($admin->nama_lengkap); ?></span>.</p>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan data">
        <?php $__currentLoopData = [
            ['Jumlah petani', number_format($metrics['farmers'], 0, ',', '.'), 'Seluruh akun petani'],
            ['Jumlah staf', number_format($metrics['staff'], 0, ',', '.'), 'Pengawas, operator, dan pembantu operator'],
            ['Penghasilan', 'Rp '.number_format($metrics['income'], 0, ',', '.'), 'Dari penyewaan yang sudah lunas'],
            ['Jumlah alat', number_format($metrics['machines'], 0, ',', '.'), 'Termasuk alat perawatan dan tidak aktif'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $hint]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="rounded-3xl border border-line bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-muted"><?php echo e($label); ?></p>
                <p class="mt-3 break-words text-2xl font-semibold tracking-tight text-forest"><?php echo e($value); ?></p>
                <p class="mt-2 text-xs leading-5 text-body"><?php echo e($hint); ?></p>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="mt-8 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8" aria-labelledby="rentals-chart-heading">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="section-label">Tanggal panen</p>
                <h2 id="rentals-chart-heading" class="mt-2 text-xl font-semibold text-ink">Jumlah penyewaan per tahun</h2>
            </div>
            <p class="text-xs text-body">Menampilkan lima tahun terakhir</p>
        </div>

        <?php if($chart->sum('rental_count') === 0): ?>
            <p class="mt-6 rounded-2xl bg-paper p-5 text-sm text-body">Belum ada data penyewaan pada rentang tahun ini.</p>
        <?php else: ?>
            <div class="mt-6 grid gap-4">
                <?php $__currentLoopData = $chart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="grid grid-cols-[3.5rem_minmax(0,1fr)_3rem] items-center gap-3">
                        <span class="text-sm font-medium text-body"><?php echo e($year['year']); ?></span>
                        <div class="h-8 overflow-hidden rounded-full bg-mist" role="img" aria-label="<?php echo e($year['rental_count']); ?> penyewaan pada <?php echo e($year['year']); ?>">
                            <div class="flex h-full min-w-8 items-center rounded-full bg-forest px-3 text-xs font-semibold text-white" style="width: <?php echo e(max(8, $year['bar_width'])); ?>%">
                                <?php echo e($year['rental_count']); ?>

                            </div>
                        </div>
                        <span class="text-right text-xs text-muted">data</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>