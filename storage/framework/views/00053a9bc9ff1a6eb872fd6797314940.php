<?php $__env->startSection('title', 'Staf Alat — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Operator dan pengarungan'); ?>
<?php $__env->startSection('heading', 'Staf alat'); ?>
<?php $__env->startSection('description', 'Kelola operator dan pembantu operator (pengarungan) yang dapat ditugaskan pada jadwal pemanenan.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
        <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Tambah staf alat</h2></header>
        <form method="POST" action="<?php echo e(route('supervisor.staff.store')); ?>" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-5">
            <?php echo csrf_field(); ?>
            <input name="nama_lengkap" value="<?php echo e(old('nama_lengkap')); ?>" required maxlength="255" placeholder="Nama lengkap" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <select name="role" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                <option value="">Jenis staf</option>
                <option value="<?php echo e(\App\Models\User::ROLE_OPERATOR); ?>" <?php if(old('role') === \App\Models\User::ROLE_OPERATOR): echo 'selected'; endif; ?>>Operator</option>
                <option value="<?php echo e(\App\Models\User::ROLE_HELPER); ?>" <?php if(old('role') === \App\Models\User::ROLE_HELPER): echo 'selected'; endif; ?>>Pembantu operator / pengarungan</option>
            </select>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required maxlength="254" placeholder="Email" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <input name="no_hp" value="<?php echo e(old('no_hp')); ?>" required maxlength="15" placeholder="Nomor HP" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <div class="flex gap-2">
                <input type="password" name="password" required minlength="8" placeholder="Password minimal 8 karakter" class="min-h-11 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                <button type="submit" class="min-h-11 shrink-0 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan</button>
            </div>
            <?php $__currentLoopData = ['nama_lengkap', 'role', 'email', 'no_hp', 'password']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </form>
    </section>

    <div class="grid gap-5 xl:grid-cols-2">
        <?php $__currentLoopData = [
            ['Operator', $operators, \App\Models\User::ROLE_OPERATOR, 'operated_rentals_count'],
            ['Pembantu operator / pengarungan', $helpers, \App\Models\User::ROLE_HELPER, 'assisted_rentals_count'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$sectionTitle, $staffList, $staffRole, $counter]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
                <header class="flex items-center justify-between border-b border-admin-line px-5 py-4">
                    <h2 class="text-sm font-semibold text-admin-ink"><?php echo e($sectionTitle); ?></h2>
                    <span class="text-xs text-admin-muted"><?php echo e($staffList->count()); ?> orang</span>
                </header>
                <div class="divide-y divide-admin-line">
                    <?php $__empty_1 = true; $__currentLoopData = $staffList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="px-5 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-admin-ink"><?php echo e($staff->nama_lengkap); ?></p>
                                    <p class="mt-1 truncate text-xs text-admin-muted"><?php echo e($staff->email ?: $staff->no_hp); ?></p>
                                    <p class="mt-1 text-xs text-admin-muted"><?php echo e($staff->no_hp); ?> · <?php echo e(data_get($staff, $counter)); ?> penugasan</p>
                                </div>
                                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs <?php echo e($staff->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'); ?>"><?php echo e($staff->is_active ? 'Aktif' : 'Nonaktif'); ?></span>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" onclick="document.getElementById('edit-staff-<?php echo e($staff->id); ?>').showModal()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs font-medium">Ubah</button>
                                <form method="POST" action="<?php echo e(route('supervisor.staff.status', $staff)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="min-h-9 rounded-admin-control border px-3 text-xs font-medium <?php echo e($staff->is_active ? 'border-red-200 text-red-700' : 'border-emerald-200 text-emerald-700'); ?>"><?php echo e($staff->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?></button>
                                </form>
                            </div>
                            <dialog id="edit-staff-<?php echo e($staff->id); ?>" class="rounded-admin-card border border-admin-line p-0 backdrop:bg-slate-900/30">
                                <form method="POST" action="<?php echo e(route('supervisor.staff.update', $staff)); ?>" class="w-[min(440px,calc(100vw-2rem))] space-y-3 p-5">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <h3 class="text-sm font-semibold text-admin-ink">Ubah staf alat</h3>
                                    <input name="nama_lengkap" value="<?php echo e($staff->nama_lengkap); ?>" required maxlength="255" placeholder="Nama lengkap" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <select name="role" required class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                                        <option value="<?php echo e(\App\Models\User::ROLE_OPERATOR); ?>" <?php if($staff->role === \App\Models\User::ROLE_OPERATOR): echo 'selected'; endif; ?>>Operator</option>
                                        <option value="<?php echo e(\App\Models\User::ROLE_HELPER); ?>" <?php if($staff->role === \App\Models\User::ROLE_HELPER): echo 'selected'; endif; ?>>Pembantu operator / pengarungan</option>
                                    </select>
                                    <input type="email" name="email" value="<?php echo e($staff->email); ?>" required maxlength="254" placeholder="Email" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <input name="no_hp" value="<?php echo e($staff->no_hp); ?>" required maxlength="15" placeholder="Nomor HP" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <input type="password" name="password" minlength="8" placeholder="Password baru (kosongkan jika tetap)" class="min-h-10 w-full rounded-admin-control border border-admin-line px-3 text-sm">
                                    <div class="flex justify-end gap-2 pt-1">
                                        <button type="button" onclick="this.closest('dialog').close()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs">Batal</button>
                                        <button type="submit" class="min-h-9 rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-admin-ink">Simpan perubahan</button>
                                    </div>
                                </form>
                            </dialog>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada <?php echo e(strtolower($sectionTitle)); ?>.</p>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/staff/index.blade.php ENDPATH**/ ?>