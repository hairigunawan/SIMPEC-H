<?php $__env->startSection('title', 'Verifikasi Pembayaran — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Tindakan pengawas'); ?>
<?php $__env->startSection('heading', 'Verifikasi pembayaran'); ?>
<?php $__env->startSection('description', 'Periksa hasil panen, jumlah karung, tarif, total biaya, dan petugas sebelum menandai pembayaran sebagai lunas. Tindakan ini tercatat bersama akun pengawas dan waktu verifikasi.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal / petani</th>
                        <th class="px-5 py-4 font-semibold">Hasil panen</th>
                        <th class="px-5 py-4 font-semibold">Biaya</th>
                        <th class="px-5 py-4 font-semibold">Petugas / alat</th>
                        <th class="px-5 py-4 text-right font-semibold">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink"><?php echo e($rental->harvest_date->format('d/m/Y')); ?></p>
                                <p class="mt-1 text-body"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-muted"><?php echo e($rental->village); ?> · <?php echo e($rental->farmer->no_hp); ?></p>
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
                                <p>Operator: <?php echo e($rental->operator->nama_lengkap); ?></p>
                                <p>Pembantu: <?php echo e($rental->helper->nama_lengkap); ?></p>
                                <p>Alat: <?php echo e($rental->machine->asset_code); ?> — <?php echo e($rental->machine->name); ?></p>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="<?php echo e(route('supervisor.payments.paid', $rental)); ?>" onsubmit="return confirm('Pastikan pembayaran sudah diterima dan data sudah benar. Tandai sebagai lunas?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full bg-forest px-4 text-xs font-semibold text-white hover:bg-forest/90">Tandai lunas</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5"><?php echo e($rentals->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/payments/index.blade.php ENDPATH**/ ?>