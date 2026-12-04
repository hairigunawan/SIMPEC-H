<?php $__env->startSection('title', 'Laporan — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Rekap hasil panen'); ?>
<?php $__env->startSection('heading', 'Laporan panen dan biaya'); ?>
<?php $__env->startSection('description', 'Rekap berdasarkan tahun dan desa. Laporan serta ekspor CSV hanya mencakup penyewaan yang telah diverifikasi lunas.'); ?>

<?php $__env->startSection('content'); ?>
    <form method="GET" action="<?php echo e(route('admin.reports.index')); ?>" class="mb-6 flex flex-wrap items-end gap-3 rounded-3xl border border-line bg-white p-5 shadow-sm">
        <label class="grid gap-2 text-sm font-medium text-ink">
            Tahun panen
            <input type="number" name="year" value="<?php echo e($year); ?>" min="2000" max="2100" required class="min-h-11 w-36 rounded-xl border border-line px-4 font-normal">
        </label>
        <label class="grid gap-2 text-sm font-medium text-ink">
            Desa
            <select name="village" class="min-h-11 min-w-48 rounded-xl border border-line bg-white px-4 font-normal">
                <option value="">Semua desa</option>
                <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $villageOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($villageOption); ?>" <?php if($village === $villageOption): echo 'selected'; endif; ?>><?php echo e($villageOption); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Terapkan</button>
        <a href="<?php echo e(route('admin.reports.export', ['year' => $year, 'village' => $village])); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-ink hover:bg-paper">Ekspor CSV</a>
    </form>

    <section class="mb-6 grid gap-4 sm:grid-cols-2" aria-label="Ringkasan laporan">
        <article class="rounded-3xl border border-line bg-white p-6 shadow-sm">
            <p class="text-sm text-muted">Jumlah panen lunas</p>
            <p class="mt-2 text-2xl font-semibold text-forest"><?php echo e(number_format($summary->rental_count, 0, ',', '.')); ?></p>
        </article>
        <article class="rounded-3xl border border-line bg-white p-6 shadow-sm">
            <p class="text-sm text-muted">Total biaya lunas</p>
            <p class="mt-2 text-2xl font-semibold text-forest">Rp <?php echo e(number_format($summary->total_income, 0, ',', '.')); ?></p>
        </article>
    </section>

    <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1450px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal / desa</th>
                        <th class="px-5 py-4 font-semibold">Detail petani</th>
                        <th class="px-5 py-4 font-semibold">Hasil panen</th>
                        <th class="px-5 py-4 font-semibold">Biaya</th>
                        <th class="px-5 py-4 font-semibold">Petugas dan alat</th>
                        <th class="px-5 py-4 font-semibold">Verifikasi lunas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink"><?php echo e($rental->harvest_date->format('d/m/Y')); ?></p>
                                <p class="mt-1 text-body"><?php echo e($rental->village); ?></p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-body">NIK: <?php echo e($rental->farmer->nik); ?></p>
                                <p class="mt-1 text-xs text-body">HP: <?php echo e($rental->farmer->no_hp); ?></p>
                            </td>
                            <td class="px-5 py-4 text-body">
                                <?php echo e(number_format($rental->harvest_kg, 2, ',', '.')); ?> kg
                                <p class="mt-1 text-xs text-muted"><?php echo e(number_format($rental->bag_count, 0, ',', '.')); ?> karung</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-xs text-muted">Rp <?php echo e(number_format($rental->price_per_bag, 0, ',', '.')); ?> / karung</p>
                                <p class="mt-1 font-semibold text-ink">Rp <?php echo e(number_format($rental->total_amount, 0, ',', '.')); ?></p>
                            </td>
                            <td class="px-5 py-4 text-xs leading-5 text-body">
                                <p>Pengawas: <?php echo e($rental->supervisor->nama_lengkap); ?></p>
                                <p>Operator: <?php echo e($rental->operator->nama_lengkap); ?></p>
                                <p>Pembantu: <?php echo e($rental->helper->nama_lengkap); ?></p>
                                <p>Alat: <?php echo e($rental->machine->asset_code); ?> — <?php echo e($rental->machine->name); ?></p>
                            </td>
                            <td class="px-5 py-4 text-xs text-body">
                                <p><?php echo e($rental->paymentVerifier?->nama_lengkap ?? '—'); ?></p>
                                <p class="mt-1 text-muted"><?php echo e($rental->paid_at?->format('d/m/Y H:i') ?? '—'); ?></p>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-muted">Tidak ada data panen lunas untuk filter ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5"><?php echo e($rentals->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>