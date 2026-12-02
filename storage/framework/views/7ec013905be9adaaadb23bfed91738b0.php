<?php $__env->startSection('title', 'Data Wilayah — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Peta petani'); ?>
<?php $__env->startSection('heading', 'Data wilayah'); ?>
<?php $__env->startSection('description', 'Peta hanya memuat akun petani yang memiliki koordinat. Titik hijau menandakan akun aktif dan titik merah menandakan akun diblokir.'); ?>

<?php $__env->startSection('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/admin-map.js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(18rem,1fr)]">
        <div class="overflow-hidden rounded-3xl border border-line bg-white p-3 shadow-sm sm:p-4">
            <div id="farmer-map" class="h-[520px] w-full rounded-2xl bg-mist" role="application" aria-label="Peta lokasi akun petani"></div>
            <?php if($mappedFarmerCount === 0): ?>
                <p class="px-2 pt-3 text-sm text-body">Belum ada koordinat petani. Tambahkan latitude dan longitude melalui formulir manajemen akun agar titik lokasi tampil.</p>
            <?php endif; ?>
            <p class="px-2 pt-3 text-xs leading-5 text-muted">
                Peta menggunakan OpenStreetMap. Koordinat petani diatur melalui formulir manajemen akun.
            </p>
        </div>

        <aside class="rounded-3xl border border-line bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-ink">Jumlah petani per desa</h2>
            <div class="mt-4 flex flex-wrap gap-4 text-xs text-body">
                <span class="inline-flex items-center gap-2"><span class="size-3 rounded-full bg-emerald-600"></span>Aktif</span>
                <span class="inline-flex items-center gap-2"><span class="size-3 rounded-full bg-red-600"></span>Diblokir</span>
            </div>
            <div class="mt-5 grid gap-3">
                <?php $__empty_1 = true; $__currentLoopData = $villageSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="rounded-2xl bg-paper p-4">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold text-ink"><?php echo e($village->desa ?: 'Desa belum diisi'); ?></h3>
                            <span class="text-sm font-semibold text-forest"><?php echo e(number_format($village->farmer_count, 0, ',', '.')); ?></span>
                        </div>
                        <p class="mt-2 text-xs text-body">
                            <?php echo e(number_format($village->active_count, 0, ',', '.')); ?> aktif
                            <span aria-hidden="true">·</span>
                            <?php echo e(number_format($village->farmer_count - $village->active_count, 0, ',', '.')); ?> diblokir
                        </p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="rounded-2xl bg-paper p-4 text-sm text-muted">Belum ada akun petani.</p>
                <?php endif; ?>
            </div>
            <p class="mt-5 border-t border-line pt-4 text-xs leading-5 text-muted">
                <?php echo e(number_format($mappedFarmerCount, 0, ',', '.')); ?> akun memiliki koordinat dan tampil di peta. Petani tanpa koordinat tetap dihitung pada rekap desa.
            </p>
        </aside>
    </section>

    <script>
        window.adminMapPoints = <?php echo e(\Illuminate\Support\Js::from($mapPoints)); ?>;
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/admin/regions/index.blade.php ENDPATH**/ ?>