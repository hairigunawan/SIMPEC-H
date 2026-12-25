<?php $__env->startSection('title', 'Pemanenan — SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Pemanenan'); ?>
<?php $__env->startSection('description', 'Tinjau pengajuan petani, tetapkan staf dan alat, lalu buat jadwal yang disepakati.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $initialsOf = fn (?string $name): string => collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: '?';
    ?>

    <nav class="mb-5 flex gap-2 overflow-x-auto pb-1" aria-label="Filter status pengajuan">
        <?php $__currentLoopData = ['' => 'Semua', 'pending' => 'Menunggu', 'scheduled' => 'Terjadwal', 'rejected' => 'Ditolak', 'completed' => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('supervisor.harvests.index', $value ? ['status' => $value] : [])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['sup-tab', 'is-active' => $status === $value]); ?>" <?php if($status === $value): ?> aria-current="page" <?php endif; ?>><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <section class="grid gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="sup-card p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover" aria-hidden="true">
                            <?php echo e($initialsOf($request->farmer->nama_lengkap)); ?>

                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-bold text-sup-ink"><?php echo e($request->farmer->nama_lengkap); ?></h2>
                            <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-sup-muted">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg>
                                    <?php echo e($request->desa); ?>

                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                                    <?php echo e($request->tanggal_diinginkan->locale('id')->translatedFormat('j M Y')); ?>

                                </span>
                            </p>
                        </div>
                    </div>
                    <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => $request->status,'label' => match ($request->status) {
                            \App\Models\HarvestRequest::STATUS_PENDING => 'Menunggu',
                            \App\Models\HarvestRequest::STATUS_SCHEDULED => 'Terjadwal',
                            \App\Models\HarvestRequest::STATUS_REJECTED => 'Ditolak',
                            \App\Models\HarvestRequest::STATUS_COMPLETED => 'Selesai',
                            \App\Models\HarvestRequest::STATUS_APPROVED => 'Disetujui',
                            default => null,
                        },'class' => 'shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($request->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(match ($request->status) {
                            \App\Models\HarvestRequest::STATUS_PENDING => 'Menunggu',
                            \App\Models\HarvestRequest::STATUS_SCHEDULED => 'Terjadwal',
                            \App\Models\HarvestRequest::STATUS_REJECTED => 'Ditolak',
                            \App\Models\HarvestRequest::STATUS_COMPLETED => 'Selesai',
                            \App\Models\HarvestRequest::STATUS_APPROVED => 'Disetujui',
                            default => null,
                        }),'class' => 'shrink-0']); ?>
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

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sup-page px-3 py-1.5 text-xs font-medium text-sup-ink">
                        <span class="text-sup-muted">Estimasi hasil</span>
                        <strong class="tabular-nums"><?php echo e(number_format((float) $request->perkiraan_kg, 0, ',', '.')); ?> kg</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sup-page px-3 py-1.5 text-xs font-medium text-sup-ink">
                        <span class="text-sup-muted">Perkiraan karung</span>
                        <strong class="tabular-nums"><?php echo e(number_format((int) $request->perkiraan_jumlah_karung, 0, ',', '.')); ?> karung</strong>
                    </span>
                </div>

                <?php if($request->catatan): ?>
                    <p class="mt-3 rounded-sup-control bg-sup-page px-3.5 py-2.5 text-xs leading-5 text-sup-muted"><?php echo e($request->catatan); ?></p>
                <?php endif; ?>

                <?php if($request->status === \App\Models\HarvestRequest::STATUS_PENDING): ?>
                    <form id="approve-form-<?php echo e($request->id); ?>" method="POST" action="<?php echo e(route('supervisor.harvests.approve', $request)); ?>" class="mt-5 border-t border-sup-line pt-5">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <p class="mb-3 text-xs font-semibold text-sup-ink">Tetapkan petugas, alat, dan jadwal</p>
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            <label class="sup-label" for="operator-<?php echo e($request->id); ?>">Operator
                                <select id="operator-<?php echo e($request->id); ?>" name="operator_id" required class="sup-input">
                                    <option value="">Pilih operator</option>
                                    <?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>"><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <label class="sup-label" for="helper-<?php echo e($request->id); ?>">Pembantu operator
                                <select id="helper-<?php echo e($request->id); ?>" name="pembantu_id" required class="sup-input">
                                    <option value="">Pilih pembantu</option>
                                    <?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>"><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <label class="sup-label" for="machine-<?php echo e($request->id); ?>">Alat
                                <select id="machine-<?php echo e($request->id); ?>" name="alat_id" required class="sup-input">
                                    <option value="">Pilih alat</option>
                                    <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>"><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?><?php echo e($machine->status === \App\Models\Machine::STATUS_MAINTENANCE ? ' (perawatan)' : ''); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <label class="sup-label" for="scheduled-<?php echo e($request->id); ?>">Waktu jadwal
                                <input id="scheduled-<?php echo e($request->id); ?>" type="datetime-local" name="dijadwalkan_pada" required class="sup-input">
                            </label>
                        </div>
                        <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" data-open-dialog="reject-<?php echo e($request->id); ?>" class="sup-btn-danger">Tolak Pengajuan</button>
                            <button type="button" data-approve-open data-approve-form="approve-form-<?php echo e($request->id); ?>" data-approve-dialog="approve-confirm-<?php echo e($request->id); ?>" class="sup-btn-primary sm:min-w-36">Setujui &amp; Jadwalkan</button>
                        </div>
                    </form>

                    <dialog id="reject-<?php echo e($request->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="reject-title-<?php echo e($request->id); ?>">
                        <form method="POST" action="<?php echo e(route('supervisor.harvests.reject', $request)); ?>" class="p-5 sm:p-6">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <h3 id="reject-title-<?php echo e($request->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Tolak pengajuan?</h3>
                            <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pengajuan <?php echo e($request->farmer->nama_lengkap); ?> akan ditandai ditolak. Beri alasan agar petani memahami keputusannya.</p>
                            <label class="sup-label mt-4" for="reject-catatan-<?php echo e($request->id); ?>">Alasan penolakan
                                <textarea id="reject-catatan-<?php echo e($request->id); ?>" name="catatan_keputusan" required maxlength="2000" rows="4" placeholder="Tulis alasan penolakan…" class="sup-input"></textarea>
                            </label>
                            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                <button type="submit" class="sup-btn-primary-solid-danger">Tolak Pengajuan</button>
                            </div>
                        </form>
                    </dialog>

                    <dialog id="approve-confirm-<?php echo e($request->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="approve-title-<?php echo e($request->id); ?>">
                        <div class="p-5 sm:p-6">
                            <h3 id="approve-title-<?php echo e($request->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Setujui pengajuan ini?</h3>
                            <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pengajuan <?php echo e($request->farmer->nama_lengkap); ?> akan dijadwalkan dengan penugasan berikut:</p>
                            <dl class="mt-4 space-y-2 rounded-sup-control bg-sup-page px-4 py-3 text-sm">
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Operator</dt><dd class="text-right font-semibold text-sup-ink" data-summary="operator">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Pembantu</dt><dd class="text-right font-semibold text-sup-ink" data-summary="helper">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Alat</dt><dd class="text-right font-semibold text-sup-ink" data-summary="machine">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Jadwal</dt><dd class="text-right font-semibold text-sup-ink" data-summary="scheduled">Belum dipilih</dd></div>
                            </dl>
                            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <button type="button" data-close-dialog class="sup-btn-secondary">Periksa Lagi</button>
                                <button type="button" data-approve-submit="approve-form-<?php echo e($request->id); ?>" class="sup-btn-primary">Ya, Setujui &amp; Jadwalkan</button>
                            </div>
                        </div>
                    </dialog>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="sup-card border-dashed px-5 py-14 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M5 8l7-5 7 5M7 21h10"/></svg>
                </span>
                <p class="mt-3 text-sm font-semibold text-sup-ink">Belum ada pengajuan panen</p>
                <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-sup-muted">Pengajuan baru dari petani akan tampil di sini untuk ditinjau.</p>
                <a href="<?php echo e(route('supervisor.harvests.schedule')); ?>" class="sup-btn-primary mt-4">Buat Jadwal Panen</a>
            </div>
        <?php endif; ?>
    </section>
    <div class="mt-5"><?php echo e($requests->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/harvests/index.blade.php ENDPATH**/ ?>