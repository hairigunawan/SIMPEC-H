<?php $__env->startSection('title', 'Alat — SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Alat'); ?>
<?php $__env->startSection('deskripsi', 'Kelola status unit combine, catat tutup hari kerja beserta BBM dan lokasi alat, serta lihat riwayatnya pada detail setiap alat.'); ?>

<?php $__env->startSection('actions'); ?>
    <button type="button" data-open-dialog="closing-create-dialog" class="sup-btn-primary">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Catat Tutup Hari Kerja
    </button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $rupiah = fn ($value): string => 'Rp '.number_format((int) $value, 0, ',', '.');
        $statusMeta = [
            'available' => ['Tersedia', 'bg-emerald-50 text-emerald-700'],
            'maintenance' => ['Perawatan', 'bg-sup-gold-soft text-sup-gold'],
            'inactive' => ['Tidak aktif', 'bg-slate-100 text-slate-600'],
        ];
    ?>

    <section class="sup-card overflow-hidden" aria-labelledby="daftar-alat-title">
        <header class="border-b border-sup-line px-5 py-4">
            <h2 id="daftar-alat-title" class="text-sm font-bold text-sup-ink">Daftar Alat</h2>
            <p class="mt-1 text-xs text-sup-muted"><?php echo e($machines->total()); ?> unit terdaftar · klik alat untuk melihat detail dan riwayat tutup hari kerjanya</p>
        </header>
        <div class="divide-y divide-sup-line">
            <?php $__empty_1 = true; $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($meta = $statusMeta[$machine->status] ?? [ucfirst($machine->status), 'bg-slate-100 text-slate-600']); ?>
                <div class="grid gap-3 px-5 py-4 transition hover:bg-sup-page/50 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
                    <button type="button" data-open-dialog="machine-detail-<?php echo e($machine->id); ?>" class="flex min-w-0 items-start gap-3 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary" aria-label="Lihat detail <?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?>">
                        <span class="sup-icon-chip mt-0.5 bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m1 10a2 2 0 1 0 0 .01M16 13a2 2 0 1 0 0 .01"/></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold text-sup-ink"><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?></span>
                            <span class="mt-1 block text-xs text-sup-muted"><?php echo e($machine->model ?: 'Model belum diisi'); ?></span>
                            <span class="mt-2 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($meta[1]); ?>">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span><?php echo e($meta[0]); ?>

                                </span>
                                <?php if($machine->tutup_hari_kerja_count > 0): ?>
                                    <span class="inline-flex min-h-6 items-center rounded-full bg-sup-page px-2.5 py-1 text-[11px] font-medium tabular-nums text-sup-muted">
                                        <?php echo e($machine->tutup_hari_kerja_count); ?> tutup hari kerja · <?php echo e($rupiah($machine->tutup_hari_kerja_sum_total_biaya)); ?>

                                    </span>
                                <?php endif; ?>
                            </span>
                        </span>
                    </button>
                    <div class="flex flex-wrap items-center gap-2 pl-13 lg:pl-0">
                        <button type="button" data-open-dialog="machine-detail-<?php echo e($machine->id); ?>" class="sup-btn-secondary min-h-9 px-3.5">Detail</button>
                        <button type="button" data-open-dialog="status-<?php echo e($machine->id); ?>" class="sup-btn-secondary min-h-9 px-3.5">Ubah Status</button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="px-5 py-12 text-center text-sm text-sup-muted">Belum ada alat.</p>
            <?php endif; ?>
        </div>
    </section>
    <div class="mt-5"><?php echo e($machines->links()); ?></div>

    
    <dialog id="closing-create-dialog" data-dialog-backdrop class="sup-dialog" aria-labelledby="closing-create-title">
        <form method="POST" action="<?php echo e(route('supervisor.machines.tutup-hari-kerja')); ?>" class="p-5 sm:p-6">
            <?php echo csrf_field(); ?>
            <h2 id="closing-create-title" class="text-base font-bold tracking-tight text-sup-ink">Catat Tutup Hari Kerja</h2>
            <p class="mt-1 text-sm leading-6 text-sup-muted">Catat pemakaian BBM, harga per liter, lokasi alat, dan jumlah karung pada akhir hari kerja.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="sup-label sm:col-span-2" for="closing-machine">Alat
                    <select id="closing-machine" name="alat_id" required class="sup-input">
                        <option value="">Pilih alat</option>
                        <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>" <?php if(old('alat_id') == $machine->id): echo 'selected'; endif; ?>><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['alat_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="closing-date">Tanggal
                    <input id="closing-date" type="date" name="tanggal" value="<?php echo e(old('tanggal', now()->toDateString())); ?>" required class="sup-input">
                    <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="closing-bags">Jumlah karung
                    <input id="closing-bags" type="number" name="jumlah_karung" value="<?php echo e(old('jumlah_karung')); ?>" required min="0" max="1000000" inputmode="numeric" placeholder="0" class="sup-input tabular-nums">
                    <?php $__errorArgs = ['jumlah_karung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="closing-fuel">Liter BBM
                    <input id="closing-fuel" type="number" name="liter_bbm" value="<?php echo e(old('liter_bbm')); ?>" required min="0.01" max="9999.99" step="0.01" inputmode="decimal" placeholder="Contoh: 25,5" class="sup-input tabular-nums">
                    <?php $__errorArgs = ['liter_bbm'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="closing-price">Harga per liter (Rp)
                    <input id="closing-price" type="number" name="harga_per_liter" value="<?php echo e(old('harga_per_liter')); ?>" required min="1" max="1000000" inputmode="numeric" placeholder="0" class="sup-input tabular-nums">
                    <?php $__errorArgs = ['harga_per_liter'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <p class="sm:col-span-2 rounded-sup-control bg-sup-page px-3 py-2.5 text-xs leading-5 text-sup-muted">Total biaya dihitung otomatis oleh server dari liter BBM × harga per liter, lalu disimpan sebagai snapshot.</p>
                <label class="sup-label" for="closing-lintang">Latitude
                    <input id="closing-lintang" type="number" name="lintang" value="<?php echo e(old('lintang')); ?>" min="-90" max="90" step="0.0000001" inputmode="decimal" placeholder="-3.7659500" required class="sup-input tabular-nums">
                    <?php $__errorArgs = ['lintang'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="closing-bujur">Longitude
                    <input id="closing-bujur" type="number" name="bujur" value="<?php echo e(old('bujur')); ?>" min="-180" max="180" step="0.0000001" inputmode="decimal" placeholder="114.6955115" required class="sup-input tabular-nums">
                    <?php $__errorArgs = ['bujur'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
            </div>
            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                <button type="submit" class="sup-btn-primary">Simpan Tutup Hari Kerja</button>
            </div>
        </form>
    </dialog>

    <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($meta = $statusMeta[$machine->status] ?? [ucfirst($machine->status), 'bg-slate-100 text-slate-600']); ?>
        
        <dialog id="machine-detail-<?php echo e($machine->id); ?>" data-dialog-backdrop class="sup-dialog w-[min(44rem,calc(100vw-2rem))]" aria-labelledby="machine-detail-title-<?php echo e($machine->id); ?>">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="sup-icon-chip bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m1 10a2 2 0 1 0 0 .01M16 13a2 2 0 1 0 0 .01"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 id="machine-detail-title-<?php echo e($machine->id); ?>" class="truncate text-base font-bold tracking-tight text-sup-ink"><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?></h2>
                        <p class="mt-0.5 text-sm text-sup-muted"><?php echo e($machine->model ?: 'Model belum diisi'); ?></p>
                    </div>
                    <span class="inline-flex min-h-6 shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($meta[1]); ?>">
                        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span><?php echo e($meta[0]); ?>

                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-2 text-xs sm:grid-cols-4">
                    <?php if($machine->nomor_seri_mesin): ?>
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">No. mesin</dt>
                            <dd class="mt-0.5 truncate font-semibold text-sup-ink"><?php echo e($machine->nomor_seri_mesin); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if($machine->nomor_seri_rangka): ?>
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">No. rangka</dt>
                            <dd class="mt-0.5 truncate font-semibold text-sup-ink"><?php echo e($machine->nomor_seri_rangka); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if($machine->tahun_perolehan): ?>
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">Tahun perolehan</dt>
                            <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink"><?php echo e($machine->tahun_perolehan); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if($machine->lintang_pangkalan && $machine->bujur_pangkalan): ?>
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5 sm:col-span-2">
                            <dt class="text-sup-muted">Koordinat pool</dt>
                            <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink"><?php echo e(number_format((float) $machine->lintang_pangkalan, 8, '.', '')); ?>, <?php echo e(number_format((float) $machine->bujur_pangkalan, 8, '.', '')); ?></dd>
                        </div>
                    <?php endif; ?>
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Total biaya tutup hari kerja</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink"><?php echo e($rupiah($machine->tutup_hari_kerja_sum_total_biaya)); ?></dd>
                    </div>
                </dl>

                <h3 class="mt-5 text-sm font-bold text-sup-ink">Riwayat tutup hari kerja <?php echo e($machine->kode_unit); ?></h3>
                <div class="mt-2 max-h-80 divide-y divide-sup-line overflow-y-auto rounded-sup-control border border-sup-line">
                    <?php $__empty_1 = true; $__currentLoopData = ($machineClosings->get($machine->id) ?? collect())->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $closing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-start justify-between gap-3 px-4 py-3 transition hover:bg-sup-page/50">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-sup-ink"><?php echo e($closing->tanggal->locale('id')->translatedFormat('j M Y')); ?></p>
                                <p class="mt-1 text-xs text-sup-muted">BBM <?php echo e(number_format((float) $closing->liter_bbm, 2, ',', '.')); ?> L × <?php echo e($rupiah($closing->harga_per_liter)); ?>/L</p>
                                <p class="mt-0.5 text-xs text-sup-muted"><?php echo e(number_format($closing->jumlah_karung, 0, ',', '.')); ?> karung</p>
                                <p class="mt-0.5 text-[11px] tabular-nums text-sup-muted"><?php echo e(number_format((float) $closing->lintang, 7, '.', '')); ?>, <?php echo e(number_format((float) $closing->bujur, 7, '.', '')); ?></p>
                            </div>
                            <span class="shrink-0 text-sm font-bold tabular-nums text-sup-ink"><?php echo e($rupiah($closing->total_biaya)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="px-4 py-8 text-center text-sm text-sup-muted">Belum ada tutup hari kerja tercatat untuk alat ini.</p>
                    <?php endif; ?>
                </div>
                <?php if(($machineClosings->get($machine->id) ?? collect())->count() > 10): ?>
                    <p class="mt-2 text-[11px] text-sup-muted">Menampilkan 10 tutup hari kerja terakhir dari <?php echo e($machine->tutup_hari_kerja_count); ?> pencatatan · total <?php echo e($rupiah($machine->tutup_hari_kerja_sum_total_biaya)); ?>.</p>
                <?php endif; ?>

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Tutup</button>
                    <button type="button" data-close-dialog data-open-dialog="status-<?php echo e($machine->id); ?>" class="sup-btn-secondary">Ubah Status</button>
                    <button type="button" data-close-dialog data-open-dialog="closing-create-dialog" data-preset-machine="<?php echo e($machine->id); ?>" data-preset-machine-for="closing-create-dialog" class="sup-btn-primary">Catat Tutup Hari Kerja Alat Ini</button>
                </div>
            </div>
        </dialog>

        
        <dialog id="status-<?php echo e($machine->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="status-title-<?php echo e($machine->id); ?>">
            <form method="POST" action="<?php echo e(route('supervisor.machines.status', $machine)); ?>" class="p-5 sm:p-6">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <h3 id="status-title-<?php echo e($machine->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Ubah status alat</h3>
                <p class="mt-1 text-sm text-sup-muted"><?php echo e($machine->kode_unit); ?> — <?php echo e($machine->nama); ?></p>
                <label class="sup-label mt-4" for="status-value-<?php echo e($machine->id); ?>">Status alat
                    <select id="status-value-<?php echo e($machine->id); ?>" name="status" required class="sup-input">
                        <option value="available" <?php if($machine->status === 'available'): echo 'selected'; endif; ?>>Tersedia</option>
                        <option value="maintenance" <?php if($machine->status === 'maintenance'): echo 'selected'; endif; ?>>Perawatan</option>
                        <option value="inactive" <?php if($machine->status === 'inactive'): echo 'selected'; endif; ?>>Tidak aktif</option>
                    </select>
                </label>
                <p class="mt-2 text-[11px] leading-4 text-sup-muted">Alat berstatus tidak aktif tidak dapat dipilih pada jadwal baru.</p>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                    <button type="submit" class="sup-btn-primary">Simpan Status</button>
                </div>
            </form>
        </dialog>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/machines/index.blade.php ENDPATH**/ ?>