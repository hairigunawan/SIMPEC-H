<?php $__env->startSection('title', ($isEditing ? 'Ubah' : 'Tambah').' Akun — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Akun dan hak akses'); ?>
<?php $__env->startSection('heading', $isEditing ? 'Ubah akun' : 'Tambah akun'); ?>
<?php $__env->startSection('description', 'Isi data akun sesuai perannya. Koordinat bersifat opsional dan hanya digunakan untuk menampilkan petani di peta admin.'); ?>

<?php $__env->startSection('content'); ?>
    <form method="POST" action="<?php echo e($isEditing ? route('admin.accounts.update', $account) : route('admin.accounts.store')); ?>" class="grid gap-6 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <?php echo csrf_field(); ?>
        <?php if($isEditing): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="grid gap-5 md:grid-cols-2">
            <label class="grid gap-2 text-sm font-medium text-ink">
                Nama lengkap
                <input name="nama_lengkap" value="<?php echo e(old('nama_lengkap', $account->nama_lengkap)); ?>" required maxlength="255" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Peran
                <select name="role" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(old('role', $account->role) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Email <span class="font-normal text-muted">(wajib untuk staf)</span>
                <input type="email" name="email" value="<?php echo e(old('email', $account->email)); ?>" maxlength="254" autocomplete="email" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Nomor HP
                <input name="no_hp" value="<?php echo e(old('no_hp', $account->no_hp)); ?>" required maxlength="15" autocomplete="tel" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['no_hp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                NIK <span class="font-normal text-muted">(wajib untuk petani)</span>
                <input name="nik" value="<?php echo e(old('nik', $account->nik)); ?>" inputmode="numeric" maxlength="16" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['nik'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Desa <span class="font-normal text-muted">(wajib untuk petani)</span>
                <select name="desa" class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                    <option value="">Pilih desa</option>
                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $village): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($village); ?>" <?php if(old('desa', $account->desa) === $village): echo 'selected'; endif; ?>><?php echo e($village); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['desa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Latitude <span class="font-normal text-muted">(opsional)</span>
                <input type="number" name="latitude" value="<?php echo e(old('latitude', $account->latitude)); ?>" step="any" min="-90" max="90" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Longitude <span class="font-normal text-muted">(opsional)</span>
                <input type="number" name="longitude" value="<?php echo e(old('longitude', $account->longitude)); ?>" step="any" min="-180" max="180" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2">
                Password <?php echo e($isEditing ? '(kosongkan jika tidak ingin mengganti)' : ''); ?>

                <input type="password" name="password" <?php if(! $isEditing): echo 'required'; endif; ?> minlength="8" autocomplete="new-password" class="min-h-11 rounded-xl border border-line px-4 font-normal focus:border-forest focus:outline-none focus:ring-1 focus:ring-forest">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-line pt-5">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90"><?php echo e($isEditing ? 'Simpan perubahan' : 'Buat akun'); ?></button>
            <a href="<?php echo e(route('admin.accounts.index')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-body hover:bg-paper">Batal</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/admin/accounts/form.blade.php ENDPATH**/ ?>