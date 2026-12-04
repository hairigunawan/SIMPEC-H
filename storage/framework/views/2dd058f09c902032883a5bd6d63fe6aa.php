<?php $__env->startSection('title', 'Penyewaan Lunas — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Riwayat terverifikasi'); ?>
<?php $__env->startSection('heading', 'Data penyewaan lunas'); ?>
<?php $__env->startSection('description', 'Daftar ini hanya menampilkan data yang sudah ditandai lunas oleh pengawas. Tarif dan total biaya berasal dari snapshot saat penyewaan dicatat.'); ?>

<?php $__env->startSection('content'); ?>
    <form method="GET" action="<?php echo e(route('admin.rentals.index')); ?>" class="mb-6 flex flex-wrap items-end gap-3 rounded-3xl border border-line bg-white p-5 shadow-sm">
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
        <a href="<?php echo e(route('admin.rentals.create')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-ink hover:bg-paper">Catat penyewaan</a>
    </form>

    <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Panen / petani</th>
                        <th class="px-5 py-4 font-semibold">Lokasi</th>
                        <th class="px-5 py-4 font-semibold">Hasil panen</th>
                        <th class="px-5 py-4 font-semibold">Biaya</th>
                        <th class="px-5 py-4 font-semibold">Petugas / alat</th>
                        <th class="px-5 py-4 font-semibold">Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink"><?php echo e($rental->harvest_date->format('d/m/Y')); ?></p>
                                <p class="mt-1 text-body"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-muted"><?php echo e($rental->farmer->no_hp); ?></p>
                            </td>
                            <td class="px-5 py-4 text-body"><?php echo e($rental->village); ?></td>
                            <td class="px-5 py-4 text-body"><?php echo e(number_format($rental->harvest_kg, 2, ',', '.')); ?> kg<br><?php echo e(number_format($rental->bag_count, 0, ',', '.')); ?> karung</td>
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
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">Lunas</span>
                                <p class="mt-2 text-xs text-body"><?php echo e($rental->paymentVerifier?->nama_lengkap ?? '—'); ?></p>
                                <p class="mt-1 text-xs text-muted"><?php echo e($rental->paid_at?->format('d/m/Y H:i') ?? '—'); ?></p>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-muted">Tidak ada data penyewaan lunas untuk filter ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5"><?php echo e($rentals->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/rentals/index.blade.php ENDPATH**/ ?>