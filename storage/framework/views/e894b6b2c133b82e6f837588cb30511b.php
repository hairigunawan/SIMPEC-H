<?php $__env->startSection('title', 'Keuangan — SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Keuangan'); ?>
<?php $__env->startSection('description', 'Pantau pembagian bagi hasil, pembayaran tertunda, lunas, terlambat, dan laporan keuangan.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $rupiah = fn ($value): string => 'Rp '.number_format((int) $value, 0, ',', '.');
        $summaryCards = [
            ['Menunggu', $rupiah($summary['pending']), 'Tagihan yang belum dibayar', 'bg-sup-gold-soft text-sup-gold', 'M12 7v5l3 2M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z'],
            ['Lunas', $rupiah($summary['paid']), 'Pembayaran terverifikasi', 'bg-emerald-50 text-emerald-700', 'M6 3h12v18l-3-2-3 2-3-2-3 2V3ZM9 8h6M9 12h6'],
            ['Terlambat bayar', $rupiah($summary['overdue']), 'Melewati 30 hari sejak panen', 'bg-red-50 text-red-600', 'M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z'],
        ];
    ?>

    <div class="mb-5 grid gap-3 sm:grid-cols-3">
        <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $note, $chipClass, $icon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="sup-card min-w-0 p-4 sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="pt-1 text-xs font-medium text-sup-muted"><?php echo e($label); ?></p>
                    <span class="sup-icon-chip size-8 rounded-lg <?php echo e($chipClass); ?>" aria-hidden="true">
                        <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo e($icon); ?>"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-xl font-bold tracking-tight text-sup-ink tabular-nums sm:text-2xl"><?php echo e($value); ?></p>
                <p class="mt-1.5 text-[11px] leading-4 text-sup-muted"><?php echo e($note); ?></p>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <nav class="mb-5 flex flex-wrap items-center gap-2" aria-label="Tab keuangan">
        <div class="flex gap-2 overflow-x-auto pb-1">
            <?php $__currentLoopData = ['all' => 'Semua', 'pending' => 'Tertunda', 'paid' => 'Lunas', 'overdue' => 'Lupa bayar', 'share' => 'Pembagian']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('supervisor.finance.index', $value === 'all' ? [] : ['tab' => $value])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['sup-tab', 'is-active' => $tab === $value]); ?>" <?php if($tab === $value): ?> aria-current="page" <?php endif; ?>><?php echo e($label); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <a href="<?php echo e(route('supervisor.finance.export')); ?>" class="sup-btn-secondary ml-auto">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            Unduh Laporan CSV
        </a>
    </nav>

    <?php if($tab === 'share'): ?>
        <section class="sup-card overflow-hidden" aria-label="Pembagian bagi hasil">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Penyewaan</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Pengawas</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Operator</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Pengarungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sup-line">
                        <?php $__empty_1 = true; $__currentLoopData = $shareRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="transition hover:bg-sup-page/60">
                                <td class="px-5 py-3.5 font-semibold tabular-nums text-sup-ink">SWH-<?php echo e(str_pad((string) $row['rental']->id, 5, '0', STR_PAD_LEFT)); ?></td>
                                <td class="px-5 py-3.5 text-sup-muted"><?php echo e($row['rental']->farmer->nama_lengkap); ?></td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink"><?php echo e($rupiah($row['bagian_pengawas'])); ?></td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink"><?php echo e($rupiah($row['bagian_operator'])); ?></td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink"><?php echo e($rupiah($row['bagian_pembantu'])); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-sup-muted">Belum ada pembagian dari pembayaran lunas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php else: ?>
        <section class="sup-card overflow-hidden" aria-label="Daftar tagihan">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                            <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Desa</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Total</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sup-line">
                        <?php $__empty_1 = true; $__currentLoopData = $rentals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rental): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php ($isOverdue = $rental->status_pembayaran !== 'paid' && $rental->tanggal_panen->lte(now()->subDays(30))); ?>
                            <tr class="transition hover:bg-sup-page/60">
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-sup-muted"><?php echo e($rental->tanggal_panen->locale('id')->translatedFormat('j M Y')); ?></td>
                                <td class="px-5 py-3.5 font-semibold text-sup-ink"><?php echo e($rental->farmer->nama_lengkap); ?></td>
                                <td class="hidden px-5 py-3.5 text-sup-muted md:table-cell"><?php echo e($rental->desa); ?></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right font-bold tabular-nums text-sup-ink"><?php echo e($rupiah($rental->total_biaya)); ?></td>
                                <td class="px-5 py-3.5">
                                    <?php if($rental->status_pembayaran === 'paid'): ?>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'paid']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'paid']); ?>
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
                                            <?php if($rental->status === \App\Models\Rental::STATUS_COMPLETED): ?>
                                                <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'completed']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'completed']); ?>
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
                                        </div>
                                    <?php elseif($isOverdue): ?>
                                        <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'overdue','label' => 'Lupa bayar']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'overdue','label' => 'Lupa bayar']); ?>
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
                                    <?php else: ?>
                                        <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => 'pending','label' => 'Tertunda']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => 'pending','label' => 'Tertunda']); ?>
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
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <?php if($rental->status_pembayaran !== 'paid'): ?>
                                        <button type="button" data-open-dialog="paid-finance-<?php echo e($rental->id); ?>" class="sup-btn-primary min-h-9 px-3">Tandai Lunas</button>
                                        <dialog id="paid-finance-<?php echo e($rental->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="paid-finance-title-<?php echo e($rental->id); ?>">
                                            <form method="POST" action="<?php echo e(route('supervisor.payments.paid', $rental)); ?>" class="p-5 sm:p-6">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="from" value="finance">
                                                <input type="hidden" name="tab" value="<?php echo e($tab === 'share' ? 'all' : $tab); ?>">
                                                <h3 id="paid-finance-title-<?php echo e($rental->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Tandai pembayaran lunas?</h3>
                                                <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pastikan pembayaran <?php echo e($rental->farmer->nama_lengkap); ?> sebesar <strong class="text-sup-ink"><?php echo e($rupiah($rental->total_biaya)); ?></strong> sudah diterima. Tindakan ini tercatat bersama akun dan waktu verifikasi Anda.</p>
                                                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                                    <button type="submit" class="sup-btn-primary">Ya, Tandai Lunas</button>
                                                </div>
                                            </form>
                                        </dialog>
                                    <?php elseif($rental->status === \App\Models\Rental::STATUS_COMPLETED): ?>
                                        <div class="flex flex-col items-end gap-1.5">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-sup-muted">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                                Selesai<?php echo e($rental->selesai_pada ? ' '.$rental->selesai_pada->locale('id')->translatedFormat('j M Y') : ''); ?>

                                            </span>
                                            <?php if($rental->bukti_foto): ?>
                                                <a href="<?php echo e(route('supervisor.rentals.proof', $rental)); ?>" target="_blank" rel="noopener" class="sup-btn-secondary min-h-8 px-2.5 text-[11px]">Lihat Bukti</a>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <button type="button" data-open-dialog="complete-finance-<?php echo e($rental->id); ?>" class="sup-btn-primary min-h-9 px-3">Selesaikan Penyewaan</button>
                                        <dialog id="complete-finance-<?php echo e($rental->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="complete-finance-title-<?php echo e($rental->id); ?>">
                                            <form method="POST" action="<?php echo e(route('supervisor.rentals.complete', $rental)); ?>" enctype="multipart/form-data" class="p-5 sm:p-6">
                                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                                <h3 id="complete-finance-title-<?php echo e($rental->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Selesaikan penyewaan?</h3>
                                                <p class="mt-1.5 text-sm leading-6 text-sup-muted">Penyewaan <?php echo e($rental->farmer->nama_lengkap); ?> sebesar <strong class="text-sup-ink"><?php echo e($rupiah($rental->total_biaya)); ?></strong> sudah lunas. Tandai penyewaan ini selesai setelah seluruh pekerjaan dan bukti selesai diverifikasi.</p>
                                                <label class="sup-label mt-4" for="complete-proof-<?php echo e($rental->id); ?>">Foto bukti penyelesaian <span>(opsional)</span>
                                                    <input id="complete-proof-<?php echo e($rental->id); ?>" type="file" name="bukti_foto" accept="image/png,image/jpeg,image/webp" class="sup-input py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-sup-primary-soft file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sup-primary-hover">
                                                    <span>Format JPG, PNG, atau WebP. Ukuran terbesar 5 MB.</span>
                                                    <?php $__errorArgs = ['bukti_foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </label>
                                                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                                    <button type="submit" class="sup-btn-primary">Ya, Selesaikan</button>
                                                </div>
                                            </form>
                                        </dialog>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="px-5 py-14 text-center text-sm text-sup-muted">Tidak ada data keuangan untuk filter ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-5"><?php echo e($rentals->links()); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/finance/index.blade.php ENDPATH**/ ?>