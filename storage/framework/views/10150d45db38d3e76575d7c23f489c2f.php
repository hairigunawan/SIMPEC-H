<?php $__env->startSection('content'); ?>
    <section class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-3" aria-label="Ringkasan laporan">
        <article class="rounded bg-white p-4 rounded-xl border border-gray-200">
            <p class="text-xs font-medium text-admin-muted">Jumlah panen lunas</p>
            <p class="mt-3 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink"><?php echo e(number_format((int) ($summary->rental_count ?? 0), 0, ',', '.')); ?></p>
            <p class="mt-1 text-[11px] text-admin-muted">Sesuai filter tahun, desa, dan pencarian</p>
        </article>
        <article class="rounded bg-white p-4 rounded-xl border border-gray-200">
            <p class="text-xs font-medium text-admin-muted">Total karung lunas</p>
            <p class="mt-3 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink"><?php echo e(number_format((int) ($summary->total_bags ?? 0), 0, ',', '.')); ?></p>
            <p class="mt-1 text-[11px] text-admin-muted">Seluruh panen lunas pada filter</p>
        </article>
        <article class="rounded bg-white p-4 rounded-xl border border-gray-200">
            <p class="text-xs font-medium text-admin-muted">Total biaya lunas</p>
            <p class="mt-3 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink">Rp <?php echo e(number_format((int) ($summary->total_income ?? 0), 0, ',', '.')); ?></p>
            <p class="mt-1 text-[11px] text-admin-muted">Dari snapshot tarif per karung</p>
        </article>
    </section>

    <?php if (isset($component)) { $__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-table','data' => ['title' => 'Rincian panen lunas','subtitle' => 'NIK petani tidak ditampilkan di layar; nomor HP hanya untuk keperluan operasional admin.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rincian panen lunas','subtitle' => 'NIK petani tidak ditampilkan di layar; nomor HP hanya untuk keperluan operasional admin.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.reports.export', ['year' => $year, 'desa' => $desa, 'search' => $search])); ?>" class="inline-flex min-h-9 items-center gap-2 rounded-admin-control bg-admin-ink px-3.5 text-xs font-semibold text-white transition hover:bg-neutral-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Ekspor CSV sesuai filter
            </a>
         <?php $__env->endSlot(); ?>

         <?php $__env->slot('toolbar', null, []); ?> 
            <form method="GET" action="<?php echo e(route('admin.reports.index')); ?>" class="flex min-w-0 flex-1 flex-wrap items-end gap-2.5">
                <label class="grid min-w-44 flex-1 gap-1.5 text-xs font-medium text-admin-muted sm:max-w-64">
                    Cari petani, desa, atau kode
                    <span class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="cth. nama petani atau SWH-00012" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-sm text-admin-ink outline-none transition placeholder:text-admin-muted focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    </span>
                </label>
                <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                    Tahun panen
                    <select name="year" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <?php $__currentLoopData = $yearOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optionYear): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($optionYear); ?>" <?php if($year === $optionYear): echo 'selected'; endif; ?>><?php echo e($optionYear); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                    Desa
                    <select name="desa" class="min-h-10 min-w-40 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Semua desa</option>
                        <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $villageOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($villageOption); ?>" <?php if($desa === $villageOption): echo 'selected'; endif; ?>><?php echo e($villageOption); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-sm font-semibold text-white transition hover:bg-neutral-800">Terapkan</button>
                <?php if($search !== '' || $desa !== ''): ?>
                    <a href="<?php echo e(route('admin.reports.index', ['year' => $year])); ?>" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-sm font-medium text-admin-ink transition hover:bg-admin-page">Atur ulang</a>
                <?php endif; ?>
            </form>
         <?php $__env->endSlot(); ?>

        <table class="w-full min-w-[920px] text-left text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Desa</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Jumlah karung</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Biaya</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Verifikasi lunas</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="align-top transition hover:bg-admin-page/50">
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <p class="font-semibold text-admin-ink">SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?></p>
                            <p class="mt-0.5 text-xs text-admin-muted"><?php echo e($rental->tanggal_panen?->locale('id')->translatedFormat('j M Y')); ?></p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-admin-ink"><?php echo e($rental->farmer?->nama_lengkap ?? '—'); ?></p>
                            <p class="mt-0.5 text-xs text-admin-muted"><?php echo e($rental->farmer?->no_hp ?: 'HP belum dicatat'); ?></p>
                        </td>
                        <td class="px-5 py-3.5 text-admin-ink"><?php echo e($rental->desa); ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums">
                            <p class="font-medium text-admin-ink"><?php echo e(number_format((int) $rental->jumlah_karung, 0, ',', '.')); ?> karung</p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums">
                            <p class="font-semibold text-admin-ink">Rp <?php echo e(number_format((int) $rental->total_biaya, 0, ',', '.')); ?></p>
                            <p class="mt-0.5 text-xs text-admin-muted">Rp <?php echo e(number_format((int) $rental->harga_per_karung, 0, ',', '.')); ?> / karung</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs leading-5 text-admin-muted">
                            <p class="text-sm leading-5 text-admin-ink"><?php echo e($rental->paymentVerifier?->nama_lengkap ?? '—'); ?></p>
                            <p><?php echo e($rental->dibayar_pada?->locale('id')->translatedFormat('j M Y H:i') ?? '—'); ?></p>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <?php if (isset($component)) { $__componentOriginalb87a98d0566767ce542d1b008da0c308 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb87a98d0566767ce542d1b008da0c308 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.rental-detail','data' => ['rental' => $rental]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.rental-detail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rental' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rental)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb87a98d0566767ce542d1b008da0c308)): ?>
<?php $attributes = $__attributesOriginalb87a98d0566767ce542d1b008da0c308; ?>
<?php unset($__attributesOriginalb87a98d0566767ce542d1b008da0c308); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb87a98d0566767ce542d1b008da0c308)): ?>
<?php $component = $__componentOriginalb87a98d0566767ce542d1b008da0c308; ?>
<?php unset($__componentOriginalb87a98d0566767ce542d1b008da0c308); ?>
<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <p class="text-sm text-admin-muted"><?php echo e($search !== '' || $desa !== '' ? 'Tidak ada panen lunas yang cocok dengan filter. Coba ubah kata kunci atau atur ulang filter.' : 'Belum ada panen lunas pada tahun ini.'); ?></p>
                            <?php if($search !== '' || $desa !== ''): ?>
                                <a href="<?php echo e(route('admin.reports.index', ['year' => $year])); ?>" class="mt-3 inline-flex min-h-9 items-center justify-center rounded-admin-control border border-admin-line px-3.5 text-xs font-semibold text-admin-ink transition hover:bg-admin-page">Atur ulang filter</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0)): ?>
<?php $attributes = $__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0; ?>
<?php unset($__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0)): ?>
<?php $component = $__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0; ?>
<?php unset($__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0); ?>
<?php endif; ?>

    <div class="mt-5"><?php echo e($rentals->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>