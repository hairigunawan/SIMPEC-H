<?php $__env->startSection('title', 'Staf Alat — SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Staf alat'); ?>
<?php $__env->startSection('description', 'Kelola operator dan pembantu operator (pengarungan) yang dapat ditugaskan pada jadwal pemanenan.'); ?>

<?php $__env->startSection('actions'); ?>
    <button type="button" data-open-dialog="staff-create-dialog" class="sup-btn-primary">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Staf
    </button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $initialsOf = fn (?string $name): string => collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: '?';
        $allStaff = $operators->concat($helpers)->sortBy('nama_lengkap')->values();
        $roleMeta = [
            \App\Models\User::ROLE_OPERATOR => ['Operator', 'bg-sup-primary-soft text-sup-primary-hover'],
            \App\Models\User::ROLE_HELPER => ['Pembantu', 'bg-sup-gold-soft text-sup-gold'],
        ];
        $assignmentCount = fn ($staff): int => (int) ($staff->peran === \App\Models\User::ROLE_OPERATOR
            ? data_get($staff, 'operated_rentals_count')
            : data_get($staff, 'assisted_rentals_count'));
    ?>

    <section class="sup-card overflow-hidden" aria-labelledby="data-staf-title">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-sup-line px-5 py-4">
            <div>
                <h2 id="data-staf-title" class="text-sm font-bold text-sup-ink">Data Staf Alat</h2>
                <p class="mt-1 text-xs text-sup-muted"><?php echo e($operators->count()); ?> operator · <?php echo e($helpers->count()); ?> pembantu operator</p>
            </div>
            <span class="rounded-full bg-sup-page px-2.5 py-1 text-[11px] font-semibold tabular-nums text-sup-muted"><?php echo e($allStaff->count()); ?> orang</span>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Staf</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Jenis staf</th>
                        <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">No. HP</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Penugasan</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sup-line">
                    <?php $__empty_1 = true; $__currentLoopData = $allStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php ($meta = $roleMeta[$staff->peran] ?? ['Staf', 'bg-sup-page text-sup-muted']); ?>
                        <tr class="transition hover:bg-sup-page/60">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full <?php echo e($staff->aktif ? 'bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover' : 'bg-slate-100 text-[11px] font-bold text-slate-500'); ?>" aria-hidden="true">
                                        <?php echo e($initialsOf($staff->nama_lengkap)); ?>

                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-sup-ink"><?php echo e($staff->nama_lengkap); ?></p>
                                        <p class="mt-0.5 truncate text-xs text-sup-muted"><?php echo e($staff->email); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($meta[1]); ?>"><?php echo e($meta[0]); ?></span>
                            </td>
                            <td class="hidden px-5 py-3.5 tabular-nums text-sup-muted md:table-cell"><?php echo e($staff->no_hp ?: '-'); ?></td>
                            <td class="px-5 py-3.5 tabular-nums text-sup-ink"><?php echo e($assignmentCount($staff)); ?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($staff->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'); ?>">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span><?php echo e($staff->aktif ? 'Aktif' : 'Nonaktif'); ?>

                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <button type="button" data-open-dialog="staff-detail-<?php echo e($staff->id); ?>" class="sup-btn-secondary min-h-9 px-3.5" aria-label="Lihat detail <?php echo e($staff->nama_lengkap); ?>">Detail</button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <span class="mx-auto grid size-11 place-items-center rounded-full bg-sup-page text-sup-muted" aria-hidden="true">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 2a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM2 20v-2a5 5 0 0 1 10 0v2m2-3.1a4 4 0 0 1 8 1.1"/></svg>
                                </span>
                                <p class="mt-3 text-sm font-semibold text-sup-ink">Belum ada staf alat.</p>
                                <p class="mx-auto mt-1 max-w-56 text-xs leading-5 text-sup-muted">Tambahkan operator atau pembantu operator pertama Anda.</p>
                                <button type="button" data-open-dialog="staff-create-dialog" class="sup-btn-primary mt-4">Tambah Staf</button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    
    <dialog id="staff-create-dialog" data-dialog-backdrop class="sup-dialog" aria-labelledby="staff-create-title">
        <form method="POST" action="<?php echo e(route('supervisor.staff.store')); ?>" class="p-5 sm:p-6">
            <?php echo csrf_field(); ?>
            <h2 id="staff-create-title" class="text-base font-bold tracking-tight text-sup-ink">Tambah Staf Alat</h2>
            <p class="mt-1 text-sm leading-6 text-sup-muted">Akun baru langsung dapat ditugaskan pada jadwal pemanenan.</p>
            <div class="mt-4 grid gap-4">
                <label class="sup-label" for="staff-name">Nama lengkap
                    <input id="staff-name" name="nama_lengkap" value="<?php echo e(old('nama_lengkap')); ?>" required maxlength="255" autocomplete="name" placeholder="Nama lengkap" class="sup-input">
                    <?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <label class="sup-label" for="staff-role">Jenis staf
                    <select id="staff-role" name="peran" required class="sup-input">
                        <option value="">Pilih jenis staf</option>
                        <option value="<?php echo e(\App\Models\User::ROLE_OPERATOR); ?>" <?php if(old('peran') === \App\Models\User::ROLE_OPERATOR): echo 'selected'; endif; ?>>Operator</option>
                        <option value="<?php echo e(\App\Models\User::ROLE_HELPER); ?>" <?php if(old('peran') === \App\Models\User::ROLE_HELPER): echo 'selected'; endif; ?>>Pembantu operator / pengarungan</option>
                    </select>
                    <?php $__errorArgs = ['peran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="sup-label" for="staff-email">Email
                        <input id="staff-email" type="email" name="email" value="<?php echo e(old('email')); ?>" required maxlength="254" autocomplete="email" placeholder="nama@email.com" class="sup-input">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                    <label class="sup-label" for="staff-phone">Nomor HP
                        <input id="staff-phone" name="no_hp" value="<?php echo e(old('no_hp')); ?>" required maxlength="15" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" class="sup-input">
                        <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="sup-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label>
                </div>
                <label class="sup-label" for="staff-password">Password <span>(minimal 8 karakter)</span>
                    <input id="staff-password" type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Password minimal 8 karakter" class="sup-input">
                    <?php $__errorArgs = ['password'];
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
                <button type="submit" class="sup-btn-primary">Tambah Staf</button>
            </div>
        </form>
    </dialog>

    <?php $__currentLoopData = $allStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($meta = $roleMeta[$staff->peran] ?? ['Staf', 'bg-sup-page text-sup-muted']); ?>

        
        <dialog id="staff-detail-<?php echo e($staff->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="staff-detail-title-<?php echo e($staff->id); ?>">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full <?php echo e($staff->aktif ? 'bg-sup-primary-soft text-sm font-bold text-sup-primary-hover' : 'bg-slate-100 text-sm font-bold text-slate-500'); ?>" aria-hidden="true">
                        <?php echo e($initialsOf($staff->nama_lengkap)); ?>

                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 id="staff-detail-title-<?php echo e($staff->id); ?>" class="truncate text-base font-bold tracking-tight text-sup-ink"><?php echo e($staff->nama_lengkap); ?></h2>
                        <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($meta[1]); ?>"><?php echo e($staff->peran === \App\Models\User::ROLE_HELPER ? 'Pembantu operator / pengarungan' : $meta[0]); ?></span>
                            <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($staff->aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'); ?>">
                                <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span><?php echo e($staff->aktif ? 'Aktif' : 'Nonaktif'); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-2 text-xs">
                    <div class="col-span-2 rounded-sup-control bg-sup-page px-3 py-2.5 sm:col-span-1">
                        <dt class="text-sup-muted">Email</dt>
                        <dd class="mt-0.5 truncate font-semibold text-sup-ink"><?php echo e($staff->email ?: '-'); ?></dd>
                    </div>
                    <div class="col-span-2 rounded-sup-control bg-sup-page px-3 py-2.5 sm:col-span-1">
                        <dt class="text-sup-muted">Nomor HP</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink"><?php echo e($staff->no_hp ?: '-'); ?></dd>
                    </div>
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Penugasan</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink"><?php echo e($assignmentCount($staff)); ?> penyewaan</dd>
                    </div>
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Bisa ditugaskan</dt>
                        <dd class="mt-0.5 font-semibold text-sup-ink"><?php echo e($staff->aktif ? 'Ya' : 'Tidak'); ?></dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Tutup</button>
                    <?php if($staff->aktif): ?>
                        <button type="button" data-close-dialog data-open-dialog="deactivate-staff-<?php echo e($staff->id); ?>" class="sup-btn-danger">Nonaktifkan</button>
                    <?php else: ?>
                        <form method="POST" action="<?php echo e(route('supervisor.staff.status', $staff)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center gap-1.5 rounded-sup-control border border-emerald-200 bg-white px-4 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 sm:w-auto">Aktifkan</button>
                        </form>
                    <?php endif; ?>
                    <button type="button" data-close-dialog data-open-dialog="edit-staff-<?php echo e($staff->id); ?>" class="sup-btn-primary">Ubah Data</button>
                </div>
            </div>
        </dialog>

        
        <dialog id="edit-staff-<?php echo e($staff->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="edit-staff-title-<?php echo e($staff->id); ?>">
            <form method="POST" action="<?php echo e(route('supervisor.staff.update', $staff)); ?>" class="p-5 sm:p-6">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <h3 id="edit-staff-title-<?php echo e($staff->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Ubah Staf Alat</h3>
                <p class="mt-1 text-sm text-sup-muted"><?php echo e($staff->nama_lengkap); ?></p>
                <div class="mt-4 grid gap-4">
                    <label class="sup-label" for="edit-name-<?php echo e($staff->id); ?>">Nama lengkap
                        <input id="edit-name-<?php echo e($staff->id); ?>" name="nama_lengkap" value="<?php echo e($staff->nama_lengkap); ?>" required maxlength="255" class="sup-input">
                    </label>
                    <label class="sup-label" for="edit-role-<?php echo e($staff->id); ?>">Jenis staf
                        <select id="edit-role-<?php echo e($staff->id); ?>" name="peran" required class="sup-input">
                            <option value="<?php echo e(\App\Models\User::ROLE_OPERATOR); ?>" <?php if($staff->peran === \App\Models\User::ROLE_OPERATOR): echo 'selected'; endif; ?>>Operator</option>
                            <option value="<?php echo e(\App\Models\User::ROLE_HELPER); ?>" <?php if($staff->peran === \App\Models\User::ROLE_HELPER): echo 'selected'; endif; ?>>Pembantu operator / pengarungan</option>
                        </select>
                    </label>
                    <label class="sup-label" for="edit-email-<?php echo e($staff->id); ?>">Email
                        <input id="edit-email-<?php echo e($staff->id); ?>" type="email" name="email" value="<?php echo e($staff->email); ?>" required maxlength="254" class="sup-input">
                    </label>
                    <label class="sup-label" for="edit-phone-<?php echo e($staff->id); ?>">Nomor HP
                        <input id="edit-phone-<?php echo e($staff->id); ?>" name="no_hp" value="<?php echo e($staff->no_hp); ?>" required maxlength="15" inputmode="tel" class="sup-input">
                    </label>
                    <label class="sup-label" for="edit-password-<?php echo e($staff->id); ?>">Password baru <span>(kosongkan jika tetap)</span>
                        <input id="edit-password-<?php echo e($staff->id); ?>" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Kosongkan jika tidak berubah" class="sup-input">
                    </label>
                </div>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                    <button type="submit" class="sup-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </dialog>

        <?php if($staff->aktif): ?>
            
            <dialog id="deactivate-staff-<?php echo e($staff->id); ?>" data-dialog-backdrop class="sup-dialog" aria-labelledby="deactivate-staff-title-<?php echo e($staff->id); ?>">
                <form method="POST" action="<?php echo e(route('supervisor.staff.status', $staff)); ?>" class="p-5 sm:p-6">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <h3 id="deactivate-staff-title-<?php echo e($staff->id); ?>" class="text-base font-bold tracking-tight text-sup-ink">Nonaktifkan staf?</h3>
                    <p class="mt-1.5 text-sm leading-6 text-sup-muted"><?php echo e($staff->nama_lengkap); ?> tidak akan dapat dipilih untuk jadwal panen baru. Data dan riwayat penugasannya tetap tersimpan.</p>
                    <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                        <button type="submit" class="sup-btn-primary-solid-danger">Ya, Nonaktifkan</button>
                    </div>
                </form>
            </dialog>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.supervisor', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/staff/index.blade.php ENDPATH**/ ?>