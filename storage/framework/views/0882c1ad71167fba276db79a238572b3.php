<?php $__env->startSection('title', 'Dashboard Pengawas — SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Dashboard pengawas'); ?>

<?php $__env->startSection('head'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/supervisor-dashboard.js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $hour = (int) now()->timezone('Asia/Makassar')->format('G');
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
        $firstName = collect(preg_split('/\s+/', trim(auth()->user()->nama_lengkap)))->filter()->first() ?: 'Pengawas';
        $rupiah = fn (int $value): string => 'Rp'.number_format($value, 0, ',', '.');
        $initialsOf = fn (?string $name): string => collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: '?';
        $oldestAge = $oldestPendingRental
            ? (int) abs(now()->startOfDay()->diffInDays($oldestPendingRental->tanggal_panen->startOfDay()))
            : 0;
        $team = [
            ['Pengawas', $teamShares['supervisor']],
            ['Operator', $teamShares['operator']],
            ['Pembantu Operator', $teamShares['helper']],
        ];
        $pendingSeasonCount = max(0, $seasonRentalCount - $seasonPaidCount);
        $pendingPercent = $seasonRentalCount > 0 ? (int) round(($pendingSeasonCount / $seasonRentalCount) * 100) : 0;
        $paymentBreakdown = [
            ['label' => 'Lunas', 'count' => $seasonPaidCount, 'percent' => $paymentPercentage, 'dot' => 'bg-emerald-600', 'stroke' => 'text-emerald-600', 'offset' => 0],
            ['label' => 'Menunggu', 'count' => $pendingSeasonCount, 'percent' => $pendingPercent, 'dot' => 'bg-amber-500', 'stroke' => 'text-amber-500', 'offset' => $paymentPercentage * 3.6],
        ];
        $stats = [
            ['Belum Dibayar', $rupiah($unpaidAmount), $pendingCount.' tagihan belum lunas · Tahun panen '.$seasonYear, 'bg-red-50 text-red-600', 'M12 7v5l3 2M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z'],
            ['Pendapatan Musim Ini', $rupiah($seasonPaidAmount), 'Lunas pada tahun panen '.$seasonYear, 'bg-sup-primary-soft text-sup-primary', 'M6 3h12v18l-3-2-3 2-3-2-3 2V3ZM9 8h6M9 12h6'],
            ['Total Karung', number_format($seasonBags, 0, ',', '.'), '1 karung = 60 kg', 'bg-sup-gold-soft text-sup-gold', 'M4 20h16M6 20V9l6-4 6 4v11M10 20v-5h4v5'],
            ['Kas Desa', $rupiah($villageCash), 'Sisa tarif dari penyewaan lunas', 'bg-emerald-50 text-emerald-700', 'M3 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2M3 7v9a2 2 0 0 0 2 2h14a2 2 0 0 1 2-2v-5H6m0 0V9'],
        ];
    ?>

    <section class="mb-6 flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-xs font-medium text-sup-muted"><?php echo e(now()->locale('id')->translatedFormat('l, j F Y')); ?></p>
            <h2 class="mt-1.5 text-[26px] font-bold leading-tight tracking-tight text-sup-ink sm:text-3xl">
                <?php echo e($greeting); ?>, <?php echo e($firstName); ?>

            </h2>
            <p class="mt-1.5 max-w-2xl text-sm leading-6 text-sup-muted">
                Pantau panen, tagihan, dan operasional unit hari ini.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('supervisor.harvests.schedule')); ?>" class="sup-btn-secondary">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                Lihat Jadwal
            </a>
            <?php if($completeHarvest): ?>
                <button type="button" data-open-dialog="complete-harvest-dialog" class="sup-btn-primary">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Catat Karung
                </button>
            <?php else: ?>
                <a href="<?php echo e(route('supervisor.harvests.schedule')); ?>" class="sup-btn-primary">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Catat Karung
                </a>
            <?php endif; ?>
        </div>
    </section>

    <?php if($search !== ''): ?>
        <div class="mb-5 flex flex-wrap items-center gap-2 rounded-sup-card border border-sup-line bg-sup-surface px-4 py-3 text-sm text-sup-muted shadow-sm">
            <span>Hasil pencarian untuk <strong class="text-sup-ink"><?php echo e($search); ?></strong></span>
            <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="ml-auto text-xs font-semibold text-sup-primary transition hover:text-sup-primary-hover">Hapus pencarian</a>
        </div>
    <?php endif; ?>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Indikator operasional">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $note, $chipClass, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="sup-card min-w-0 p-4 transition hover:border-sup-ink/20 sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="pt-1 text-xs font-medium text-sup-muted"><?php echo e($label); ?></p>
                    <span class="sup-icon-chip size-8 rounded-lg <?php echo e($chipClass); ?>" aria-hidden="true">
                        <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo e($icon); ?>"/></svg>
                    </span>
                </div>
                <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'mt-2 font-bold tracking-tight text-sup-ink tabular-nums',
                    'text-[26px] leading-tight sm:text-[28px]' => mb_strlen((string) $value) < 14,
                    'text-xl leading-tight sm:text-2xl' => mb_strlen((string) $value) >= 14,
                ]); ?>"><?php echo e($value); ?></p>
                <p class="mt-1.5 text-[11px] leading-4 text-sup-muted"><?php echo e($note); ?></p>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <?php if (isset($component)) { $__componentOriginal91b17fe816eccd2dd419f56044b0f392 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91b17fe816eccd2dd419f56044b0f392 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.chart-card','data' => ['title' => 'Karung per Minggu','subtitle' => 'Jumlah karung panen pada tahun panen '.$seasonYear.'.','class' => 'sup-card overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.chart-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Karung per Minggu','subtitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Jumlah karung panen pada tahun panen '.$seasonYear.'.'),'class' => 'sup-card overflow-hidden']); ?>
            <div class="relative h-56 sm:h-64">
                <?php if (isset($component)) { $__componentOriginaldd2408fb2f24aa9646f201b7544a475f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldd2408fb2f24aa9646f201b7544a475f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.bar-chart','data' => ['rows' => $weeklyRows]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('bar-chart'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['rows' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($weeklyRows)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldd2408fb2f24aa9646f201b7544a475f)): ?>
<?php $attributes = $__attributesOriginaldd2408fb2f24aa9646f201b7544a475f; ?>
<?php unset($__attributesOriginaldd2408fb2f24aa9646f201b7544a475f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldd2408fb2f24aa9646f201b7544a475f)): ?>
<?php $component = $__componentOriginaldd2408fb2f24aa9646f201b7544a475f; ?>
<?php unset($__componentOriginaldd2408fb2f24aa9646f201b7544a475f); ?>
<?php endif; ?>
            </div>
            <?php if($weeklyRows === []): ?>
                <p class="mt-3 rounded-sup-control bg-sup-page px-3 py-2 text-[11px] text-sup-muted">Belum ada data karung. Data panen akan tampil setelah penyewaan diselesaikan.</p>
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

        <section class="sup-card overflow-hidden" aria-labelledby="panen-berikutnya-title">
            <header class="px-5 pt-5 sm:px-6">
                <h2 id="panen-berikutnya-title" class="text-[15px] font-semibold tracking-tight text-sup-ink">Panen Berikutnya</h2>
                <p class="mt-1 text-[11px] leading-5 text-sup-muted">Jadwal panen terdekat untuk Unit Combine.</p>
            </header>
            <div class="p-4 sm:p-6">
                <?php if($upcomingHarvest): ?>
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-xs font-bold text-sup-primary-hover" aria-hidden="true">
                            <?php echo e($initialsOf($upcomingHarvest->farmer?->nama_lengkap)); ?>

                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-[15px] font-semibold tracking-tight text-sup-ink"><?php echo e($upcomingHarvest->farmer?->nama_lengkap ?? 'Petani'); ?></p>
                            <p class="mt-0.5 truncate text-xs text-sup-muted"><?php echo e($upcomingHarvest->desa); ?></p>
                        </div>
                        <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'scheduled','label' => 'Dijadwalkan','class' => 'ml-auto shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'scheduled','label' => 'Dijadwalkan','class' => 'ml-auto shrink-0']); ?>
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
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center gap-2 text-sup-muted">
                            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                            <span><?php echo e($upcomingHarvest->dijadwalkan_pada?->locale('id')->translatedFormat('l, j M Y · H:i') ?? 'Tanggal belum tersedia'); ?></span>
                        </div>
                        <?php if($upcomingHarvest->operator): ?>
                            <div class="flex items-center gap-2 text-sup-muted">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 13a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-4 7v-2a4 4 0 0 0-8 0v2m13-7h3m-3 4h3M12 13a4 4 0 0 0-4-4H6"/></svg>
                                <span class="truncate">Operator: <?php echo e($upcomingHarvest->operator->nama_lengkap); ?></span>
                            </div>
                        <?php endif; ?>
                    </dl>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="<?php echo e(route('supervisor.harvests.schedule')); ?>" class="sup-btn-secondary">Lihat Jadwal</a>
                        <?php if($completeHarvest): ?>
                            <button type="button" data-open-dialog="complete-harvest-dialog" class="sup-btn-primary">Catat Hasil Panen</button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="rounded-sup-control border border-dashed border-sup-line px-4 py-8 text-center">
                        <p class="text-sm font-semibold text-sup-ink">Belum ada jadwal</p>
                        <p class="mx-auto mt-1 max-w-56 text-xs leading-5 text-sup-muted">Jadwal panen berikutnya akan tampil di sini.</p>
                        <a href="<?php echo e(route('supervisor.harvests.schedule')); ?>" class="sup-btn-primary mt-4">Buat Jadwal</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <?php if (isset($component)) { $__componentOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a75a2be9d4747e9fac92a4568c3c2d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.data-table','data' => ['title' => 'Tagihan Menunggu','subtitle' => 'Tagihan yang belum lunas dan perlu ditindaklanjuti.','class' => 'sup-card overflow-hidden']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.data-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tagihan Menunggu','subtitle' => 'Tagihan yang belum lunas dan perlu ditindaklanjuti.','class' => 'sup-card overflow-hidden']); ?>
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="border-y border-sup-line bg-sup-page/70 text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-semibold sm:px-5">Petani</th>
                        <th scope="col" class="hidden px-3 py-3 font-semibold sm:table-cell">Desa</th>
                        <th scope="col" class="px-3 py-3 text-right font-semibold">Karung</th>
                        <th scope="col" class="px-3 py-3 text-right font-semibold">Total</th>
                        <th scope="col" class="px-4 py-3 font-semibold sm:px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sup-line">
                    <?php $__empty_1 = true; $__currentLoopData = $pendingRentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition hover:bg-sup-page/60">
                            <td class="px-4 py-3.5 sm:px-5">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-[10px] font-bold text-sup-primary-hover" aria-hidden="true"><?php echo e($initialsOf($rental->farmer->nama_lengkap)); ?></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-semibold text-sup-ink"><?php echo e($rental->farmer->nama_lengkap); ?></p>
                                        <p class="mt-0.5 text-[11px] text-sup-muted"><?php echo e($rental->tanggal_panen->locale('id')->translatedFormat('j M Y')); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-3 py-3.5 text-xs text-sup-muted sm:table-cell"><?php echo e($rental->desa); ?></td>
                            <td class="px-3 py-3.5 text-right text-xs tabular-nums text-sup-ink"><?php echo e(number_format($rental->jumlah_karung, 0, ',', '.')); ?></td>
                            <td class="whitespace-nowrap px-3 py-3.5 text-right text-xs font-bold tabular-nums text-sup-ink"><?php echo e($rupiah((int) $rental->total_biaya)); ?></td>
                            <td class="px-4 py-3.5 sm:px-5">
                                <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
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
<?php endif; ?>
                                <a href="<?php echo e(route('supervisor.payments.index')); ?>" class="mt-1.5 block text-[11px] font-semibold text-sup-primary transition hover:text-sup-primary-hover">Proses verifikasi</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-sup-muted">
                                <?php echo e($search !== '' ? 'Tidak ditemukan tagihan yang cocok dengan pencarian.' : 'Tidak ada tagihan menunggu.'); ?>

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

        <section class="sup-card overflow-hidden" aria-labelledby="aktivitas-title">
            <header class="px-5 pt-5 sm:px-6">
                <h2 id="aktivitas-title" class="text-[15px] font-semibold tracking-tight text-sup-ink">Aktivitas Terbaru</h2>
                <p class="mt-1 text-[11px] leading-5 text-sup-muted">Perubahan terakhir pada data operasional.</p>
            </header>
            <div class="p-4 sm:p-6">
                <?php if($activities->isEmpty()): ?>
                    <div class="rounded-sup-control border border-dashed border-sup-line px-4 py-8 text-center">
                        <p class="text-sm font-semibold text-sup-ink">Belum ada aktivitas</p>
                        <p class="mx-auto mt-1 max-w-56 text-xs leading-5 text-sup-muted">Aktivitas operasional akan tampil di sini.</p>
                    </div>
                <?php else: ?>
                    <ul class="relative space-y-4 before:absolute before:bottom-1 before:left-[15px] before:top-1 before:w-px before:bg-sup-line">
                        <?php $__currentLoopData = $activities->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="relative flex items-start gap-3">
                                <span class="relative z-10 mt-0.5 grid size-8 shrink-0 place-items-center rounded-full border border-sup-line bg-sup-surface text-sup-primary" aria-hidden="true">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 2"/><path d="M3.05 11a9 9 0 1 1 .5 4"/><path d="M3 4v4h4"/></svg>
                                </span>
                                <div class="min-w-0 flex-1 pt-1">
                                    <p class="truncate text-xs font-semibold text-sup-ink"><?php echo e($activity->label_subjek); ?></p>
                                    <p class="mt-0.5 text-[11px] text-sup-muted"><?php echo e($activity->created_at?->locale('id')->diffForHumans()); ?></p>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <div class="mt-3 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        <section class="sup-card overflow-hidden" aria-labelledby="bagi-hasil-title">
            <header class="px-5 pt-5 sm:px-6">
                <h2 id="bagi-hasil-title" class="text-[15px] font-semibold tracking-tight text-sup-ink">Bagi Hasil Tim</h2>
                <p class="mt-1 text-[11px] leading-5 text-sup-muted">Akumulasi bagi hasil dari penyewaan lunas.</p>
            </header>
            <div class="p-4 sm:p-6">
                <p class="mb-2 rounded-sup-control bg-sup-gold-soft px-3 py-2 text-[11px] font-medium text-sup-gold">Pencatatan penyaluran belum tersedia</p>
                <div class="divide-y divide-sup-line">
                    <?php $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3 py-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover" aria-hidden="true">
                                <?php echo e($initialsOf($member[0])); ?>

                            </span>
                            <p class="min-w-0 flex-1 truncate text-xs font-semibold text-sup-ink"><?php echo e($member[0]); ?></p>
                            <p class="text-xs font-bold tabular-nums text-sup-ink"><?php echo e($rupiah((int) $member[1])); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <section class="sup-card overflow-hidden" aria-labelledby="pembayaran-title">
            <header class="px-5 pt-5 sm:px-6">
                <h2 id="pembayaran-title" class="text-[15px] font-semibold tracking-tight text-sup-ink">Pembayaran Musim Ini</h2>
                <p class="mt-1 text-[11px] leading-5 text-sup-muted">Perbandingan tagihan lunas dan menunggu.</p>
            </header>
            <div class="p-4 sm:p-6">
                <div class="flex flex-col items-center gap-5 sm:flex-row">
                    <div class="relative size-32 shrink-0">
                        <svg viewBox="0 0 36 36" class="size-full -rotate-90" role="img" aria-label="Diagram pembayaran musim ini">
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke="currentColor" stroke-width="5" class="text-sup-page" />
                            <?php if($seasonRentalCount > 0): ?>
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
                                <p class="text-[26px] font-bold leading-none tracking-tight text-sup-ink"><?php echo e($paymentPercentage); ?>%</p>
                                <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-sup-muted">Lunas</p>
                            </div>
                        </div>
                    </div>

                    <ul class="min-w-0 flex-1 space-y-3 self-center">
                        <?php $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center gap-2.5">
                                <span class="size-2 shrink-0 rounded-full <?php echo e($payment['dot']); ?>" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1 text-xs leading-4 text-sup-ink"><?php echo e($payment['label']); ?></span>
                                <span class="shrink-0 text-xs font-bold tabular-nums text-sup-ink"><?php echo e(number_format($payment['count'], 0, ',', '.')); ?></span>
                                <span class="w-9 shrink-0 text-right text-[11px] tabular-nums text-sup-muted"><?php echo e($payment['percent']); ?>%</span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </section>

        <section class="sup-card overflow-hidden md:col-span-2 xl:col-span-1" aria-labelledby="tagihan-terlama-title">
            <header class="px-5 pt-5 sm:px-6">
                <h2 id="tagihan-terlama-title" class="text-[15px] font-semibold tracking-tight text-sup-ink">Tagihan Terlama</h2>
                <p class="mt-1 text-[11px] leading-5 text-sup-muted">Tagihan tertua yang belum dibayar.</p>
            </header>
            <div class="p-4 sm:p-6">
                <?php if($oldestPendingRental): ?>
                    <div class="flex items-center gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-red-50 text-[11px] font-bold text-red-700" aria-hidden="true">
                            <?php echo e($initialsOf($oldestPendingRental->farmer?->nama_lengkap)); ?>

                        </span>
                        <p class="min-w-0 truncate text-sm font-semibold text-sup-ink"><?php echo e($oldestPendingRental->farmer?->nama_lengkap ?? 'Petani'); ?></p>
                    </div>
                    <p class="mt-4 text-[28px] font-bold leading-none tracking-tight tabular-nums text-sup-ink sm:text-[30px]"><?php echo e($rupiah((int) $oldestPendingRental->total_biaya)); ?></p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <?php if($oldestAge > 30): ?>
                            <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'overdue','label' => 'Terlambat']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'overdue','label' => 'Terlambat']); ?>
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
                        <?php endif; ?>
                        <p class="text-[11px] text-sup-muted"><?php echo e($oldestAge > 30 ? 'Terlambat' : 'Usia tagihan'); ?> · <?php echo e($oldestAge); ?> hari</p>
                    </div>
                    <a href="<?php echo e(route('supervisor.finance.index', ['tab' => 'pending'])); ?>" class="sup-btn-secondary mt-4">Lihat Tagihan</a>
                <?php else: ?>
                    <div class="rounded-sup-control border border-dashed border-sup-line px-4 py-8 text-center">
                        <p class="text-sm font-semibold text-sup-ink">Belum ada tagihan</p>
                        <p class="mx-auto mt-1 max-w-56 text-xs leading-5 text-sup-muted">Tidak ada tagihan yang menunggu pembayaran.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <?php if($completeHarvest): ?>
        <dialog id="complete-harvest-dialog" data-dialog-backdrop class="sup-dialog" aria-labelledby="complete-harvest-title">
            <form method="POST" action="<?php echo e(route('supervisor.harvests.complete', $completeHarvest)); ?>" class="p-5 sm:p-6">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <h2 id="complete-harvest-title" class="text-base font-bold tracking-tight text-sup-ink">Catat Hasil Panen</h2>
                <p class="mt-1 text-sm leading-6 text-sup-muted">
                    <?php echo e($completeHarvest->farmer?->nama_lengkap ?? 'Petani'); ?> · <?php echo e($completeHarvest->desa); ?>

                    <?php if($completeHarvest->dijadwalkan_pada): ?>
                        · <?php echo e($completeHarvest->dijadwalkan_pada->locale('id')->translatedFormat('j M Y')); ?>

                    <?php endif; ?>
                </p>
                <p class="mt-2 rounded-sup-control bg-sup-page px-3 py-2 text-[11px] leading-4 text-sup-muted">
                    Operator: <?php echo e($completeHarvest->operator?->nama_lengkap ?? '-'); ?> · Pembantu: <?php echo e($completeHarvest->helper?->nama_lengkap ?? '-'); ?> · Alat: <?php echo e($completeHarvest->machine ? $completeHarvest->machine->kode_unit.' — '.$completeHarvest->machine->nama : '-'); ?>

                </p>
                <div class="mt-4 grid gap-4">
                    <label class="sup-label" for="dash-harvest-date">Tanggal panen
                        <input id="dash-harvest-date" type="date" name="tanggal_panen" value="<?php echo e(old('tanggal_panen', now()->toDateString())); ?>" max="<?php echo e(now()->toDateString()); ?>" required class="sup-input">
                    </label>
                    <label class="sup-label" for="dash-bag-count">Jumlah karung
                        <input id="dash-bag-count" type="number" name="jumlah_karung" value="<?php echo e(old('jumlah_karung')); ?>" required min="1" max="100000" inputmode="numeric" placeholder="0" class="sup-input tabular-nums">
                    </label>
                    <label class="sup-label" for="dash-complete-catatan">Catatan hasil panen <span>(opsional)</span>
                        <textarea id="dash-complete-catatan" name="catatan" rows="3" maxlength="5000" placeholder="Catatan hasil panen…" class="sup-input"><?php echo e(old('catatan')); ?></textarea>
                    </label>
                </div>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                    <button type="submit" class="sup-btn-primary">Simpan Hasil Panen</button>
                </div>
            </form>
        </dialog>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/dashboard.blade.php ENDPATH**/ ?>