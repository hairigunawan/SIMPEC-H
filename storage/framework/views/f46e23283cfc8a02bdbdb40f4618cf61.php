<?php $__env->startSection('title', 'Manajemen Tarif — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Tarif per desa'); ?>
<?php $__env->startSection('heading', 'Manajemen tarif'); ?>
<?php $__env->startSection('description', 'Tarif berlaku per karung dan ditetapkan berdasarkan tanggal efektif. Perubahan tarif membuat riwayat baru; tarif penyewaan yang sudah dicatat tidak berubah.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="mb-7 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8" aria-labelledby="new-tariff-heading">
        <h2 id="new-tariff-heading" class="text-lg font-semibold text-ink">Tetapkan tarif baru</h2>
        <form method="POST" action="<?php echo e(route('admin.tariffs.store')); ?>" class="mt-5 grid gap-4 md:grid-cols-4">
            <?php echo csrf_field(); ?>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Desa
                <select name="village" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih desa</option>
                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($village); ?>" <?php if(old('village') === $village): echo 'selected'; endif; ?>><?php echo e($village); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['village'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Tarif per karung (Rp)
                <input type="number" name="price_per_bag" value="<?php echo e(old('price_per_bag')); ?>" required min="1" max="1000000000" step="1" inputmode="numeric" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                <?php $__errorArgs = ['price_per_bag'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Berlaku mulai
                <input type="date" name="effective_from" value="<?php echo e(old('effective_from', now()->toDateString())); ?>" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <div class="flex items-end">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Simpan tarif</button>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm" aria-labelledby="tariff-history-heading">
        <div class="border-b border-line px-5 py-4">
            <h2 id="tariff-history-heading" class="font-semibold text-ink">Riwayat tarif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Desa</th>
                        <th class="px-5 py-4 font-semibold">Tarif per karung</th>
                        <th class="px-5 py-4 font-semibold">Tanggal efektif</th>
                        <th class="px-5 py-4 font-semibold">Dicatat oleh</th>
                        <th class="px-5 py-4 text-right font-semibold">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php $__empty_1 = true; $__currentLoopData = $tariffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tariff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-5 py-4">
                                <select form="tariff-form-<?php echo e($tariff->id); ?>" name="village" required class="min-h-10 rounded-xl border border-line bg-white px-3 text-sm">
                                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($village); ?>" <?php if($tariff->village === $village): echo 'selected'; endif; ?>><?php echo e($village); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-price-<?php echo e($tariff->id); ?>">Tarif per karung untuk <?php echo e($tariff->village); ?></label>
                                <input id="tariff-price-<?php echo e($tariff->id); ?>" form="tariff-form-<?php echo e($tariff->id); ?>" type="number" name="price_per_bag" value="<?php echo e($tariff->price_per_bag); ?>" required min="1" max="1000000000" step="1" class="min-h-10 w-40 rounded-xl border border-line px-3 text-sm">
                            </td>
                            <td class="px-5 py-4">
                                <input form="tariff-form-<?php echo e($tariff->id); ?>" type="date" name="effective_from" value="<?php echo e($tariff->effective_from->toDateString()); ?>" required class="min-h-10 rounded-xl border border-line px-3 text-sm">
                            </td>
                            <td class="px-5 py-4 text-body"><?php echo e($tariff->creator?->nama_lengkap ?? '—'); ?></td>
                            <td class="px-5 py-4 text-right">
                                <form id="tariff-form-<?php echo e($tariff->id); ?>" method="POST" action="<?php echo e(route('admin.tariffs.update', $tariff)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="inline-flex min-h-9 items-center rounded-full border border-line px-4 text-xs font-semibold text-ink hover:bg-paper">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted">Belum ada tarif. Tambahkan tarif agar penyewaan dapat dicatat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-5"><?php echo e($tariffs->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/admin/tariffs/index.blade.php ENDPATH**/ ?>