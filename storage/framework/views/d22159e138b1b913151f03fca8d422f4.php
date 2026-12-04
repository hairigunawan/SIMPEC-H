<?php $__env->startSection('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/admin-map.js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(18rem,1fr)]">
        <div class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface p-3 sm:p-4">
            <header class="flex flex-wrap items-center justify-between gap-3 px-2 pb-4 pt-1">
                <div>
                    <h2 class="text-sm font-semibold text-admin-ink">Sebaran lokasi petani</h2>
                    <p class="mt-1 text-xs text-admin-muted">Lokasi berdasarkan koordinat yang tersimpan di profil akun.</p>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full bg-admin-blue/25 px-2.5 py-1 text-[11px] font-medium text-admin-ink">
                    <span class="size-1.5 rounded-full bg-admin-blue" aria-hidden="true"></span>
                    <?php echo e(number_format($mappedFarmerCount, 0, ',', '.')); ?> titik
                </span>
            </header>
            <div id="farmer-map" class="h-[420px] w-full rounded-admin-control bg-admin-page sm:h-[520px]" role="application" aria-label="Peta lokasi akun petani"></div>
            <?php if($mappedFarmerCount === 0): ?>
                <p class="px-2 pt-3 text-sm text-slate-600">Belum ada koordinat petani. Tambahkan latitude dan longitude melalui formulir manajemen akun agar titik lokasi tampil.</p>
            <?php endif; ?>
            <p class="px-2 pt-3 text-xs leading-5 text-admin-muted">
                Peta menggunakan OpenStreetMap. Koordinat petani diatur melalui formulir manajemen akun.
            </p>
        </div>

        <aside class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4">
                <h2 class="text-sm font-semibold text-admin-ink">Jumlah petani per desa</h2>
                <p class="mt-1 text-xs text-admin-muted">Rekap akun berdasarkan wilayah terdaftar.</p>
            </header>
            <div class="flex flex-wrap gap-4 px-5 pt-4 text-[11px] text-admin-muted">
                <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-emerald-500"></span>Aktif</span>
                <span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-red-500"></span>Diblokir</span>
            </div>
            <div class="grid gap-2 p-5 pt-4">
                <?php $__empty_1 = true; $__currentLoopData = $villageSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="rounded-admin-control border border-admin-line bg-white p-4 transition hover:border-slate-300">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-sm font-medium text-admin-ink"><?php echo e($village->desa ?: 'Desa belum diisi'); ?></h3>
                            <span class="rounded-full bg-admin-blue/25 px-2 py-0.5 text-xs font-medium text-admin-ink"><?php echo e(number_format($village->farmer_count, 0, ',', '.')); ?></span>
                        </div>
                        <div class="mt-3 flex items-center gap-3 text-[11px]">
                            <span class="inline-flex items-center gap-1.5 text-emerald-700"><span class="size-1.5 rounded-full bg-emerald-500"></span><?php echo e(number_format($village->active_count, 0, ',', '.')); ?> aktif</span>
                            <span class="inline-flex items-center gap-1.5 text-red-700"><span class="size-1.5 rounded-full bg-red-500"></span><?php echo e(number_format($village->farmer_count - $village->active_count, 0, ',', '.')); ?> diblokir</span>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="rounded-admin-control border border-dashed border-admin-line p-4 text-sm text-admin-muted">Belum ada akun petani.</p>
                <?php endif; ?>
            </div>
            <p class="border-t border-admin-line px-5 py-4 text-xs leading-5 text-admin-muted">
                <?php echo e(number_format($mappedFarmerCount, 0, ',', '.')); ?> akun memiliki koordinat dan tampil di peta. Petani tanpa koordinat tetap dihitung pada rekap desa.
            </p>
        </aside>
    </section>

    <script>
        window.adminMapPoints = <?php echo e(\Illuminate\Support\Js::from($mapPoints)); ?>;
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/regions/index.blade.php ENDPATH**/ ?>