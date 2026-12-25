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
        $paidPercent = $paymentTotal > 0 ? (int) round(($metrics['paid_payments'] / $paymentTotal) * 100) : 0;
        $pendingPercent = $paymentTotal > 0 ? (int) round(($metrics['pending_payments'] / $paymentTotal) * 100) : 0;
        $failedPercent = max(0, 100 - $paidPercent - $pendingPercent);
        $paymentBreakdown = [
            [
                'label' => 'Lunas',
                'count' => $metrics['paid_payments'],
                'previous' => $previousMetrics['paid_payments'],
                'percent' => $paidPercent,
                'dot' => 'bg-admin-ink',
                'stroke' => 'text-admin-ink',
                'offset' => 0,
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'count' => $metrics['pending_payments'],
                'previous' => $previousMetrics['pending_payments'],
                'percent' => $pendingPercent,
                'dot' => 'bg-admin-cyan',
                'stroke' => 'text-admin-cyan',
                'offset' => $paidPercent * 3.6,
            ],
            [
                'label' => 'Gagal/Kedaluwarsa',
                'count' => $metrics['failed_or_expired'],
                'previous' => $previousMetrics['failed_or_expired'],
                'percent' => $failedPercent,
                'dot' => 'bg-admin-bar-alt',
                'stroke' => 'text-admin-bar-alt',
                'offset' => ($paidPercent + $pendingPercent) * 3.6,
            ],
        ];
    ?>

    <section class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-admin-muted"><?php echo e(now()->locale('id')->translatedFormat('l, j F Y')); ?></p>
            <h2 class="mt-2 text-[26px] font-semibold leading-tight tracking-tight text-admin-ink sm:text-[30px]">
                Halo, <?php echo e(explode(' ', auth()->user()->nama_lengkap)[0]); ?>

            </h2>
            <p class="mt-1.5 max-w-2xl text-sm leading-6 text-admin-muted">
                Berikut ringkasan penyewaan alat combine harvester untuk <?php echo e($periodLabel); ?>.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('admin.reports.export', ['year' => $year])); ?>" class="inline-flex h-10 items-center gap-2 rounded-full border border-admin-line bg-admin-surface px-4 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Unduh laporan
            </a>
            <a href="<?php echo e(route('admin.payments.index', ['year' => $year])); ?>" class="inline-flex h-10 items-center gap-2 rounded-full bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
                Kelola pembayaran
            </a>
        </div>
    </section>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Indikator periode panen">
        <?php if (isset($component)) { $__componentOriginal3c3cb599308b2d9971dae437d0b6bab6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c3cb599308b2d9971dae437d0b6bab6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total Transaksi Musim Ini','value' => $kpis['transactions']['value'],'change' => $kpis['transactions']['change'],'comparison' => $kpis['transactions']['comparison'],'trend' => $kpis['transactions']['trend'],'accent' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Transaksi Musim Ini','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['transactions']['trend']),'accent' => 'blue']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Total Karung Dipanen','value' => $kpis['bags']['value'],'change' => $kpis['bags']['change'],'comparison' => $kpis['bags']['comparison'],'trend' => $kpis['bags']['trend'],'accent' => 'cyan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Total Karung Dipanen','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['bags']['trend']),'accent' => 'cyan']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.stat-card','data' => ['label' => 'Pembayaran Menunggu','value' => $kpis['pending_payments']['value'],'change' => $kpis['pending_payments']['change'],'comparison' => $kpis['pending_payments']['comparison'],'trend' => $kpis['pending_payments']['trend'],'accent' => 'red']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Pembayaran Menunggu','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['value']),'change' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['change']),'comparison' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['comparison']),'trend' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($kpis['pending_payments']['trend']),'accent' => 'red']); ?>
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

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <?php if (isset($component)) { $__componentOriginal91b17fe816eccd2dd419f56044b0f392 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91b17fe816eccd2dd419f56044b0f392 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.chart-card','data' => ['title' => 'Ringkasan Panen','subtitle' => 'Jumlah karung dan transaksi sepanjang periode panen terpilih.','class' => 'admin-dashboard-panel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.chart-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ringkasan Panen','subtitle' => 'Jumlah karung dan transaksi sepanjang periode panen terpilih.','class' => 'admin-dashboard-panel']); ?>
             <?php $__env->slot('actions', null, []); ?> 
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-admin-muted" aria-label="Legenda grafik">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-admin-ink"></span>Karung</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-admin-cyan"></span>Transaksi</span>
                </div>
             <?php $__env->endSlot(); ?>

            <div class="relative h-56 sm:h-64">
                <canvas
                    data-harvest-chart
                    data-chart="<?php echo e(\Illuminate\Support\Js::encode($chartData)); ?>"
                    role="img"
                    aria-label="Grafik jumlah karung dan transaksi panen per periode"
                ></canvas>
            </div>
            <?php if($metrics['transactions'] === 0): ?>
                <p class="mt-3 rounded-admin-control bg-admin-page px-3 py-2 text-[11px] text-admin-muted">Belum ada data panen untuk periode ini.</p>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.chart-card','data' => ['title' => 'Status Pembayaran','subtitle' => 'Distribusi status pembayaran yang tercatat.','class' => 'admin-dashboard-panel']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.chart-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Status Pembayaran','subtitle' => 'Distribusi status pembayaran yang tercatat.','class' => 'admin-dashboard-panel']); ?>
             <?php $__env->slot('actions', null, []); ?> 
                <a href="<?php echo e(route('admin.payments.index', ['year' => $year])); ?>" class="text-[11px] font-medium text-admin-muted transition hover:text-admin-ink">Lihat semua</a>
             <?php $__env->endSlot(); ?>

            <div class="flex flex-col items-center gap-5 sm:flex-row">
                <div class="relative size-32 shrink-0">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" role="img" aria-label="Diagram status pembayaran">
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="currentColor" stroke-width="5" class="text-admin-page" />
                        <?php if($paymentTotal > 0): ?>
                            <?php $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $segment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($segment['percent'] > 0): ?>
                                    <circle
                                        cx="18"
                                        cy="18"
                                        r="15.9155"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="5"
                                        stroke-dasharray="<?php echo e(max(1, $segment['percent'])); ?> <?php echo e(100 - max(1, $segment['percent'])); ?>"
                                        transform="rotate(<?php echo e($segment['offset']); ?> 18 18)"
                                        class="<?php echo e($segment['stroke']); ?>"
                                    />
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </svg>
                    <div class="absolute inset-0 grid place-items-center text-center">
                        <div>
                            <p class="text-[26px] font-semibold leading-none tracking-tight text-admin-ink"><?php echo e(number_format($paymentTotal, 0, ',', '.')); ?></p>
                            <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.12em] text-admin-muted">Total</p>
                        </div>
                    </div>
                </div>

                <ul class="min-w-0 flex-1 space-y-3">
                    <?php $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-center gap-2.5">
                            <span class="size-2 shrink-0 rounded-full <?php echo e($payment['dot']); ?>" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1 text-xs leading-4 text-admin-ink"><?php echo e($payment['label']); ?></span>
                            <span class="shrink-0 text-xs font-semibold tabular-nums text-admin-ink"><?php echo e(number_format($payment['count'], 0, ',', '.')); ?></span>
                            <span class="w-9 shrink-0 text-right text-[11px] tabular-nums text-admin-muted"><?php echo e($payment['percent']); ?>%</span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <p class="mt-5 text-[11px] leading-5 text-admin-muted">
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-table','data' => ['title' => 'Penyewaan Terbaru','subtitle' => 'Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak.','class' => 'admin-dashboard-panel mt-3']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Penyewaan Terbaru','subtitle' => 'Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak.','class' => 'admin-dashboard-panel mt-3']); ?>
         <?php $__env->slot('toolbar', null, []); ?> 
            <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                <input type="hidden" name="year" value="<?php echo e($year); ?>">
                <label class="relative min-w-48 flex-1 sm:max-w-xs">
                    <span class="sr-only">Cari penyewaan</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Cari petani, desa, atau kode..." class="h-10 w-full rounded-full border border-admin-line bg-admin-surface pl-9 pr-3 text-xs text-admin-ink outline-none transition placeholder:text-admin-muted hover:border-admin-ink/20 focus:border-admin-ink/30 focus:ring-2 focus:ring-admin-blue/10">
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full border border-admin-line px-4 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Cari</button>
            </form>
            <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo e(route('admin.reports.export', ['year' => $year])); ?>" class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                    Export Lunas
                </a>
            </div>
         <?php $__env->endSlot(); ?>

        <table class="admin-dashboard-table w-full text-left text-sm 2xl:min-w-[1180px]">
            <thead class="border-y border-admin-line bg-admin-page/60 text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Kode</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Petani</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Lokasi Lahan</th>
                    <th scope="col" class="hidden px-2.5 py-3 text-center font-medium 2xl:table-cell">Jarak</th>
                    <th scope="col" class="px-2.5 py-3 text-right font-medium">Jumlah Karung</th>
                    <th scope="col" class="px-2.5 py-3 text-right font-medium">Total Biaya</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $recentRentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="transition hover:bg-admin-page/50">
                        <td class="whitespace-nowrap px-2.5 py-3.5 text-center">
                            <p class="text-xs font-semibold text-admin-ink">SWH-<?php echo e(str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT)); ?></p>
                            <p class="mt-1 text-[11px] text-admin-muted"><?php echo e($rental->tanggal_panen->locale('id')->translatedFormat('j M Y')); ?></p>
                        </td>
                        <td class="px-2.5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2.5 text-center">
                                <div class="min-w-0 max-w-full">
                                    <p class="truncate text-xs font-medium text-admin-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                                    <p class="mt-0.5 truncate text-[11px] text-admin-muted"><?php echo e($rental->farmer->desa ?: $rental->desa); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-2.5 py-3.5 text-center">
                            <p class="text-xs font-medium text-admin-ink"><?php echo e($rental->desa); ?></p>
                            <p class="mt-0.5 text-[11px] text-admin-muted">
                                <?php if($rental->farmer->lintang && $rental->farmer->bujur): ?>
                                    <?php echo e($rental->farmer->lintang); ?>, <?php echo e($rental->farmer->bujur); ?>

                                <?php else: ?>
                                    Titik lahan belum dicatat
                                <?php endif; ?>
                            </p>
                        </td>
                        <td class="hidden px-2.5 py-3.5 2xl:table-cell text-center" title="Jarak belum tersimpan dari Distance Matrix">
                            <span class="text-xs text-admin-muted">—</span>
                            <p class="mt-0.5 text-[10px] text-admin-muted">Belum tersedia</p>
                        </td>
                        <td class="px-2.5 py-3.5 text-right text-xs tabular-nums text-admin-ink"><?php echo e(number_format($rental->jumlah_karung, 0, ',', '.')); ?></td>
                        <td class="whitespace-nowrap px-2.5 py-3.5 text-right text-xs font-semibold tabular-nums text-admin-ink">Rp <?php echo e(number_format($rental->total_biaya, 0, ',', '.')); ?></td>
                        <td class="px-2.5 py-3.5 text-center"><?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => $rental->status_pembayaran]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rental->status_pembayaran)]); ?>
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
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-sm text-admin-muted">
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>