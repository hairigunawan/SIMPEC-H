<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <h1 class="text-[26px] sm:text-[30px] font-semibold tracking-tight text-admin-ink">Data Penyewaan</h1>
            <p class="mt-1.5 text-sm text-admin-muted">Kelola data penyewaan alat combine harvester per musim panen. Tarif disimpan sebagai snapshot saat pencatatan.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-3 sm:items-end">
            <button
                type="button"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
                @click="$dispatch('open-dialog', { name: 'rental-create' })"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Catat penyewaan baru
            </button>
            <a
                href="<?php echo e(route('admin.reports.export', ['year' => $year, 'village' => $village, 'status' => $status])); ?>"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Ekspor CSV
            </a>
        </div>
    </div>

    <!-- Ringkasan -->
    <section class="mb-5 grid gap-4 sm:grid-cols-3 lg:grid-cols-5" aria-label="Ringkasan penyewaan">
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total penyewaan','value' => number_format((int) ($summary->rental_count ?? 0), 0, ',', '.'),'accent' => 'blue','comparison' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Total penyewaan'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format((int) ($summary->rental_count ?? 0), 0, ',', '.')),'accent' => 'blue','comparison' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $attributes = $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $component = $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Lunas','value' => number_format((int) ($stats[App\Models\Rental::PAYMENT_PAID]->cnt ?? 0), 0, ',', '.'),'change' => null,'accent' => 'green','comparison' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Lunas'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format((int) ($stats[App\Models\Rental::PAYMENT_PAID]->cnt ?? 0), 0, ',', '.')),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(null),'accent' => 'green','comparison' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $attributes = $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $component = $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Menunggu pembayaran','value' => number_format((int) ($stats[App\Models\Rental::PAYMENT_UNPAID]->cnt ?? 0), 0, ',', '.'),'accent' => 'red','comparison' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Menunggu pembayaran'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format((int) ($stats[App\Models\Rental::PAYMENT_UNPAID]->cnt ?? 0), 0, ',', '.')),'accent' => 'red','comparison' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $attributes = $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $component = $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total biaya','value' => 'Rp '.number_format((int) ($summary->total_income ?? 0), 0, ',', '.'),'accent' => 'cyan','comparison' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Total biaya'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Rp '.number_format((int) ($summary->total_income ?? 0), 0, ',', '.')),'accent' => 'cyan','comparison' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $attributes = $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $component = $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total karung','value' => number_format((int) ($summary->total_bags ?? 0), 0, ',', '.'),'accent' => 'green','comparison' => '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Total karung'),'value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(number_format((int) ($summary->total_bags ?? 0), 0, ',', '.')),'accent' => 'green','comparison' => '']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $attributes = $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6)): ?>
<?php $component = $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6; ?>
<?php unset($__componentOriginal3c3cb599308b2d9971dae437d0b6bab6); ?>
<?php endif; ?>
    </section>

    <!-- Filter -->
    <form method="GET" action="<?php echo e(route('admin.rentals.index')); ?>" class="mb-5 flex flex-wrap items-end gap-3 justify-between rounded-xl border border-[#dfdfdf] bg-admin-surface p-4 sm:p-5">
        <div class="flex gap-3 ">
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Cari petani atau desa
                <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Nama petani / desa" class="min-h-10 w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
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
                <select name="village" class="min-h-10 min-w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <option value="">Semua desa</option>
                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $villageOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($villageOption); ?>" <?php if($village === $villageOption): echo 'selected'; endif; ?>><?php echo e($villageOption); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                Status pembayaran
                <select name="status" class="min-h-10 min-w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <option value="">Semua status</option>
                    <?php $__currentLoopData = $paymentStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymentStatus => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($paymentStatus); ?>" <?php if($status === $paymentStatus): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
        </div>
        <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Terapkan</button>
        <?php if($search !== '' || $village !== '' || $status !== '' || $year !== now()->year): ?>
            <a href="<?php echo e(route('admin.rentals.index')); ?>" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel data -->
    <?php if (isset($component)) { $__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-table','data' => ['title' => 'Daftar penyewaan','subtitle' => 'Kode SWH adalah identifikasi penyewaan. Klik Detail untuk melihat rincian lengkap.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Daftar penyewaan','subtitle' => 'Kode SWH adalah identifikasi penyewaan. Klik Detail untuk melihat rincian lengkap.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($rentals->count() > 0): ?>
                <span class="hidden sm:inline-flex items-center gap-1.5 rounded-admin-control border border-admin-line px-3 py-1.5 text-[10px] font-semibold text-admin-muted">
                    <?php echo e($rentals->firstItem()); ?>–<?php echo e($rentals->lastItem()); ?> dari <?php echo e($rentals->total()); ?> data
                </span>
            <?php endif; ?>
         <?php $__env->endSlot(); ?>

        <table class="w-full min-w-[1100px] text-center text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal panen</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Pembayaran</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap text-md px-5 py-3.5 font-semibold text-admin-ink">SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?></td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-admin-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                            <p class="mt-0.5 text-xs text-admin-muted"><?php echo e($rental->farmer->no_hp ?? '—'); ?> · <?php echo e($rental->village); ?></p>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-admin-muted"><?php echo e($rental->harvest_date->locale('id')->translatedFormat('j M Y')); ?></td>
                        <td class="px-5 py-3.5">
                            <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => $rental->payment_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rental->payment_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $attributes = $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $component = $__componentOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?>
                            <?php if($rental->payment_status === \App\Models\Rental::PAYMENT_PAID): ?>
                                <p class="mt-1 text-[10px] text-admin-muted"><?php echo e($rental->paymentVerifier?->nama_lengkap ?? '—'); ?> · <?php echo e($rental->paid_at?->format('d/m/Y H:i') ?? '—'); ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-center">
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
                        <td colspan="9" class="px-5 py-12 text-center text-sm text-admin-muted">Tidak ada data penyewaan untuk filter ini.</td>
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

    <!-- Popup: Catat penyewaan baru -->
    <?php if (isset($component)) { $__componentOriginalbe1fd8fb3c7c5070d318ff3f0952937e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe1fd8fb3c7c5070d318ff3f0952937e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dialog','data' => ['name' => 'rental-create','title' => 'Catat penyewaan baru','maxWidth' => 'sm:max-w-[640px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dialog'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'rental-create','title' => 'Catat penyewaan baru','maxWidth' => 'sm:max-w-[640px]']); ?>
        <form method="POST" action="<?php echo e(route('admin.rentals.store')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Petani <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="farmer_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih petani</option>
                        <?php $__currentLoopData = $farmers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($farmer->id); ?>" <?php if(old('farmer_id') == $farmer->id): echo 'selected'; endif; ?>><?php echo e($farmer->nama_lengkap); ?> — <?php echo e($farmer->desa); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['farmer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Pengawas <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="supervisor_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih pengawas</option>
                        <?php $__currentLoopData = $supervisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($supervisor->id); ?>" <?php if(old('supervisor_id') == $supervisor->id): echo 'selected'; endif; ?>><?php echo e($supervisor->nama_lengkap); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['supervisor_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Operator <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="operator_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih operator</option>
                        <?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($operator->id); ?>" <?php if(old('operator_id') == $operator->id): echo 'selected'; endif; ?>><?php echo e($operator->nama_lengkap); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['operator_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Pembantu operator <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="helper_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih pembantu operator</option>
                        <?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($helper->id); ?>" <?php if(old('helper_id') == $helper->id): echo 'selected'; endif; ?>><?php echo e($helper->nama_lengkap); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['helper_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Alat <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <select name="machine_id" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Pilih alat tersedia</option>
                        <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($machine->id); ?>" <?php if(old('machine_id') == $machine->id): echo 'selected'; endif; ?>><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['machine_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Tanggal panen <span class="text-admin-red" aria-hidden="true">*</span></label>
                    <input type="date" name="harvest_date" value="<?php echo e(old('harvest_date', now()->toDateString())); ?>" max="<?php echo e(now()->toDateString()); ?>" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <?php $__errorArgs = ['harvest_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Hasil panen (kg)</label>
                    <input type="number" name="harvest_kg" value="<?php echo e(old('harvest_kg')); ?>" min="0.01" step="0.01" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <?php $__errorArgs = ['harvest_kg'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Jumlah karung</label>
                    <input type="number" name="bag_count" value="<?php echo e(old('bag_count')); ?>" min="1" step="1" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    <?php $__errorArgs = ['bag_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-medium text-admin-muted mb-1.5">Catatan</label>
                    <textarea name="notes" rows="3" maxlength="5000" class="min-h-[80px] w-full rounded-admin-control border border-admin-line bg-white px-3 py-2.5 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10"><?php echo e(old('notes')); ?></textarea>
                    <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 flex items-center gap-1 px-3 text-[10px] text-admin-red" role="alert"><span class="material-symbols-rounded text-[12px]" aria-hidden="true">error</span><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
            <div class="mt-6 flex items-center justify-end gap-2">
                <button type="button" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-xs font-semibold text-admin-ink transition hover:bg-admin-page" @click="$dispatch('close-dialog', { name: 'rental-create' })">Batal</button>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800">Simpan penyewaan</button>
            </div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe1fd8fb3c7c5070d318ff3f0952937e)): ?>
<?php $attributes = $__attributesOriginalbe1fd8fb3c7c5070d318ff3f0952937e; ?>
<?php unset($__attributesOriginalbe1fd8fb3c7c5070d318ff3f0952937e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe1fd8fb3c7c5070d318ff3f0952937e)): ?>
<?php $component = $__componentOriginalbe1fd8fb3c7c5070d318ff3f0952937e; ?>
<?php unset($__componentOriginalbe1fd8fb3c7c5070d318ff3f0952937e); ?>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/rentals/index.blade.php ENDPATH**/ ?>