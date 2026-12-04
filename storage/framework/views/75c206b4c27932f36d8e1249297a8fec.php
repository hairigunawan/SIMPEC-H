<?php $__env->startSection('title', 'Dashboard Admin — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Ringkasan panen'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('description', 'Ringkasan untuk '.$periodLabel.'. Karena data musim khusus belum tersedia, statistik mengikuti tahun panen yang dipilih.'); ?>

<?php $__env->startSection('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/admin-dashboard.js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $paymentTotal = $metrics['paid_payments'] + $metrics['pending_payments'] + $metrics['failed_or_expired'];
        $paymentBreakdown = [
            [
                'label' => 'Lunas',
                'status' => \App\Models\Rental::PAYMENT_PAID,
                'count' => $metrics['paid_payments'],
                'previous' => $previousMetrics['paid_payments'],
                'gradient' => 'from-emerald-100 via-emerald-50 to-white',
                'bar' => 'bg-emerald-500',
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'status' => \App\Models\Rental::PAYMENT_UNPAID,
                'count' => $metrics['pending_payments'],
                'previous' => $previousMetrics['pending_payments'],
                'gradient' => 'from-sky-100 via-sky-50 to-white',
                'bar' => 'bg-admin-blue',
            ],
            [
                'label' => 'Gagal/Kedaluwarsa',
                'status' => \App\Models\Rental::PAYMENT_FAILED,
                'count' => $metrics['failed_or_expired'],
                'previous' => $previousMetrics['failed_or_expired'],
                'gradient' => 'from-slate-200 via-slate-50 to-white',
                'bar' => 'bg-slate-400',
            ],
        ];
    ?>

    <section class="admin-kpi-grid grid overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card sm:grid-cols-2 lg:grid-cols-4" aria-label="Indikator periode panen">
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total Transaksi Musim Ini','value' => $kpis['transactions']['value'],'change' => $kpis['transactions']['change'],'comparison' => $kpis['transactions']['comparison'],'trend' => $kpis['transactions']['trend'],'accent' => 'blue','class' => 'border-b border-admin-line sm:border-r 2xl:border-b-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Transaksi Musim Ini','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['trend']),'accent' => 'blue','class' => 'border-b border-admin-line sm:border-r 2xl:border-b-0']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total Karung Dipanen','value' => $kpis['bags']['value'],'change' => $kpis['bags']['change'],'comparison' => $kpis['bags']['comparison'],'trend' => $kpis['bags']['trend'],'accent' => 'cyan','class' => 'border-b border-admin-line 2xl:border-r 2xl:border-b-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Karung Dipanen','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['trend']),'accent' => 'cyan','class' => 'border-b border-admin-line 2xl:border-r 2xl:border-b-0']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Pembayaran Menunggu','value' => $kpis['pending_payments']['value'],'change' => $kpis['pending_payments']['change'],'comparison' => $kpis['pending_payments']['comparison'],'trend' => $kpis['pending_payments']['trend'],'accent' => 'red','class' => 'border-b border-admin-line sm:border-r sm:border-b-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pembayaran Menunggu','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['trend']),'accent' => 'red','class' => 'border-b border-admin-line sm:border-r sm:border-b-0']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Saldo Kas Desa','value' => $kpis['cash_balance']['value'],'change' => $kpis['cash_balance']['change'],'comparison' => $kpis['cash_balance']['comparison'],'trend' => $kpis['cash_balance']['trend'],'footerNote' => $kpis['cash_balance']['footer_note'],'accent' => 'green']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Saldo Kas Desa','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['cash_balance']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['cash_balance']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['cash_balance']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['cash_balance']['trend']),'footer-note' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['cash_balance']['footer_note']),'accent' => 'green']); ?>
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

    <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <?php if (isset($component)) { $__componentOriginal91b17fe816eccd2dd419f56044b0f392 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91b17fe816eccd2dd419f56044b0f392 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.chart-card','data' => ['title' => 'Ringkasan Panen','subtitle' => 'Jumlah karung dan transaksi per hari pada periode panen terpilih.','class' => 'admin-dashboard-panel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.chart-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ringkasan Panen','subtitle' => 'Jumlah karung dan transaksi per hari pada periode panen terpilih.','class' => 'admin-dashboard-panel']); ?>
             <?php $__env->slot('actions', null, []); ?> 
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-admin-muted" aria-label="Legenda grafik">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-sm bg-admin-blue"></span>Karung</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-sm bg-admin-cyan"></span>Transaksi</span>
                </div>
             <?php $__env->endSlot(); ?>

            <div class="relative h-56 sm:h-60">
                <canvas
                    data-harvest-chart
                    data-chart="<?php echo e(\Illuminate\Support\Js::encode($chartData)); ?>"
                    role="img"
                    aria-label="Grafik jumlah karung dan transaksi panen harian"
                ></canvas>
            </div>
            <?php if($metrics['transactions'] === 0): ?>
                <p class="mt-3 rounded-admin-control bg-admin-page px-3 py-2 text-xs text-admin-muted">Belum ada data panen untuk periode ini.</p>
            <?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91b17fe816eccd2dd419f56044b0f392)): ?>
<?php $attributes = $__attributesOriginal91b17fe816eccd2dd419f56044b0f392; ?>
<?php unset($__attributesOriginal91b17fe816eccd2dd419f56044b0f392); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91b17fe816eccd2dd419f56044b0f392)): ?>
<?php $component = $__componentOriginal91b17fe816eccd2dd419f56044b0f392; ?>
<?php unset($__componentOriginal91b17fe816eccd2dd419f56044b0f392); ?>
<?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal91b17fe816eccd2dd419f56044b0f392 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91b17fe816eccd2dd419f56044b0f392 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.chart-card','data' => ['title' => 'Status Pembayaran','subtitle' => 'Jumlah pembayaran lunas, menunggu, dan gagal/kedaluwarsa.','class' => 'admin-dashboard-panel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.chart-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Status Pembayaran','subtitle' => 'Jumlah pembayaran lunas, menunggu, dan gagal/kedaluwarsa.','class' => 'admin-dashboard-panel']); ?>
            <div class="grid gap-3 sm:grid-cols-3 2xl:grid-cols-1">
                <?php $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $share = $paymentTotal > 0 ? round(($payment['count'] / $paymentTotal) * 100) : 0;
                    ?>
                    <article class="rounded-admin-control border border-admin-line p-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-medium text-admin-muted"><?php echo e($payment['label']); ?></p>
                                <p class="mt-1 text-2xl font-semibold tracking-tight text-admin-ink"><?php echo e(number_format($payment['count'], 0, ',', '.')); ?></p>
                            </div>
                            <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => $payment['status'],'label' => $payment['label']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($payment['status']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($payment['label'])]); ?>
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
                        </div>
                        <div class="relative mt-3 h-12 overflow-hidden rounded-md bg-gradient-to-t <?php echo e($payment['gradient']); ?>">
                            <div class="absolute inset-x-0 bottom-0 h-1 <?php echo e($payment['bar']); ?>" style="width: <?php echo e($share); ?>%"></div>
                        </div>
                        <p class="mt-2 flex items-center justify-between gap-2 text-[10px] text-admin-muted">
                            <span><?php echo e($share); ?>% dari status tercatat</span>
                            <span>vs periode sebelumnya: <?php echo e(number_format($payment['previous'], 0, ',', '.')); ?></span>
                        </p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <p class="mt-4 text-[11px] leading-5 text-admin-muted">
                Kolom saat ini hanya mencatat lunas/menunggu dari verifikasi pengawas; integrasi Midtrans Snap/Webhook belum menyimpan status gagal atau kedaluwarsa.
            </p>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91b17fe816eccd2dd419f56044b0f392)): ?>
<?php $attributes = $__attributesOriginal91b17fe816eccd2dd419f56044b0f392; ?>
<?php unset($__attributesOriginal91b17fe816eccd2dd419f56044b0f392); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91b17fe816eccd2dd419f56044b0f392)): ?>
<?php $component = $__componentOriginal91b17fe816eccd2dd419f56044b0f392; ?>
<?php unset($__componentOriginal91b17fe816eccd2dd419f56044b0f392); ?>
<?php endif; ?>
    </div>

    <?php if (isset($component)) { $__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-table','data' => ['title' => 'Penyewaan Terbaru','subtitle' => 'Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak.','class' => 'admin-dashboard-panel mt-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Penyewaan Terbaru','subtitle' => 'Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak.','class' => 'admin-dashboard-panel mt-4']); ?>
         <?php $__env->slot('toolbar', null, []); ?> 
            <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                <input type="hidden" name="year" value="<?php echo e($year); ?>">
                <label class="relative min-w-48 flex-1 sm:max-w-xs">
                    <span class="sr-only">Cari penyewaan</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Cari petani, desa, atau kode..." class="h-10 w-full rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-xs text-admin-ink outline-none placeholder:text-admin-muted focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">Cari</button>
            </form>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('admin.rentals.create')); ?>" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Catat Panen
                </a>
                <a href="<?php echo e(route('admin.reports.export', ['year' => $year])); ?>" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                    Export Lunas
                </a>
            </div>
         <?php $__env->endSlot(); ?>

        <table class="admin-dashboard-table w-full min-w-[1180px] text-left text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="w-10 px-4 py-3">
                        <input type="checkbox" data-select-all class="size-4 rounded border-admin-line accent-admin-blue" aria-label="Pilih semua penyewaan">
                    </th>
                    <th scope="col" class="px-3 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Lokasi Lahan</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Jarak</th>
                    <th scope="col" class="px-3 py-3 text-right font-semibold">Jumlah Karung</th>
                    <th scope="col" class="px-3 py-3 text-right font-semibold">Total Biaya</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Status Pembayaran</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Tahap Penyewaan</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $recentRentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="px-4 py-3.5">
                            <input type="checkbox" data-row-checkbox class="size-4 rounded border-admin-line accent-admin-blue" aria-label="Pilih penyewaan SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?>">
                        </td>
                        <td class="whitespace-nowrap px-3 py-3.5">
                            <p class="font-semibold text-admin-ink">SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?></p>
                            <p class="mt-1 text-[11px] text-admin-muted"><?php echo e($rental->harvest_date->locale('id')->translatedFormat('j M Y')); ?></p>
                        </td>
                        <td class="px-3 py-3.5">
                            <p class="font-medium text-admin-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                            <p class="mt-1 text-[11px] text-admin-muted"><?php echo e($rental->farmer->desa ?: $rental->village); ?></p>
                        </td>
                        <td class="px-3 py-3.5">
                            <p class="font-medium text-slate-700"><?php echo e($rental->village); ?></p>
                            <p class="mt-1 text-[11px] text-admin-muted">
                                <?php if($rental->farmer->latitude && $rental->farmer->longitude): ?>
                                    <?php echo e($rental->farmer->latitude); ?>, <?php echo e($rental->farmer->longitude); ?>

                                <?php else: ?>
                                    Titik lahan belum dicatat
                                <?php endif; ?>
                            </p>
                        </td>
                        <td class="px-3 py-3.5" title="Jarak belum tersimpan dari Distance Matrix">
                            <span class="text-slate-500">—</span>
                            <p class="mt-1 text-[10px] text-admin-muted">Belum tersedia</p>
                        </td>
                        <td class="px-3 py-3.5 text-right tabular-nums text-slate-700"><?php echo e(number_format($rental->bag_count, 0, ',', '.')); ?></td>
                        <td class="whitespace-nowrap px-3 py-3.5 text-right font-medium tabular-nums text-admin-ink">Rp <?php echo e(number_format($rental->total_amount, 0, ',', '.')); ?></td>
                        <td class="px-3 py-3.5"><?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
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
<?php endif; ?></td>
                        <td class="px-3 py-3.5"><?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'unknown','label' => 'Belum dicatat']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'unknown','label' => 'Belum dicatat']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $attributes = $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $component = $__componentOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?></td>
                        <td class="px-4 py-3.5 text-right">
                            <a
                                href="<?php echo e(route('admin.payments.index', ['year' => $year, 'status' => $rental->payment_status])); ?>"
                                class="inline-flex min-h-8 items-center justify-center rounded-admin-control border border-admin-line px-2.5 text-[11px] font-medium text-slate-700 transition hover:bg-admin-page"
                                aria-label="Buka pembayaran penyewaan SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?>"
                            >Buka</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="px-5 py-12 text-center text-sm text-admin-muted">
                            <?php echo e($search !== '' ? 'Tidak ditemukan penyewaan yang cocok dengan pencarian.' : 'Belum ada penyewaan pada periode ini.'); ?>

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

    <p class="mt-3 text-[11px] leading-5 text-admin-muted">
        Saldo kas desa belum dapat dihitung karena belum ada pencatatan kas/pengeluaran. Jarak, tahap penyewaan, dan status gateway hanya akan tampil setelah datanya tersedia.
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>