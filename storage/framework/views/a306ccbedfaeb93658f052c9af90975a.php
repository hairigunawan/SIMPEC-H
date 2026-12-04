<?php $__env->startSection('title', 'Catat Penyewaan — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Hasil panen dan biaya'); ?>
<?php $__env->startSection('heading', 'Catat penyewaan'); ?>
<?php $__env->startSection('description', 'Tarif diambil otomatis dari tarif desa yang berlaku pada tanggal panen. Jumlah biaya disimpan sebagai snapshot dan penyewaan baru menunggu verifikasi pengawas.'); ?>

<?php $__env->startSection('content'); ?>
    <form method="POST" action="<?php echo e(route('admin.rentals.store')); ?>" class="grid gap-6 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8">
        <?php echo csrf_field(); ?>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <label class="grid gap-2 text-sm font-medium text-ink">
                Petani
                <select name="farmer_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih petani</option>
                    <?php $__currentLoopData = $farmers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $farmer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($farmer->id); ?>" <?php if((string) old('farmer_id') === (string) $farmer->id): echo 'selected'; endif; ?>><?php echo e($farmer->nama_lengkap); ?> — <?php echo e($farmer->desa); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['farmer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Pengawas
                <select name="supervisor_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih pengawas</option>
                    <?php $__currentLoopData = $supervisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supervisor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($supervisor->id); ?>" <?php if((string) old('supervisor_id') === (string) $supervisor->id): echo 'selected'; endif; ?>><?php echo e($supervisor->nama_lengkap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['supervisor_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Operator
                <select name="operator_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih operator</option>
                    <?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($operator->id); ?>" <?php if((string) old('operator_id') === (string) $operator->id): echo 'selected'; endif; ?>><?php echo e($operator->nama_lengkap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['operator_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Pembantu operator
                <select name="helper_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih pembantu operator</option>
                    <?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($helper->id); ?>" <?php if((string) old('helper_id') === (string) $helper->id): echo 'selected'; endif; ?>><?php echo e($helper->nama_lengkap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['helper_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Alat
                <select name="machine_id" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih alat tersedia</option>
                    <?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($machine->id); ?>" <?php if((string) old('machine_id') === (string) $machine->id): echo 'selected'; endif; ?>><?php echo e($machine->asset_code); ?> — <?php echo e($machine->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['machine_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Tanggal panen
                <input type="date" name="harvest_date" value="<?php echo e(old('harvest_date', now()->toDateString())); ?>" max="<?php echo e(now()->toDateString()); ?>" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                <?php $__errorArgs = ['harvest_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Hasil panen (kg)
                <input type="number" name="harvest_kg" value="<?php echo e(old('harvest_kg')); ?>" min="0.01" max="1000000" step="0.01" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                <?php $__errorArgs = ['harvest_kg'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink">
                Jumlah karung
                <input type="number" name="bag_count" value="<?php echo e(old('bag_count')); ?>" min="1" max="100000" step="1" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                <?php $__errorArgs = ['bag_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>

            <label class="grid gap-2 text-sm font-medium text-ink md:col-span-2 xl:col-span-3">
                Catatan
                <textarea name="notes" rows="3" maxlength="5000" class="rounded-xl border border-line px-4 py-3 font-normal"><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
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
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Simpan penyewaan</button>
            <a href="<?php echo e(route('admin.rentals.index')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full border border-line px-5 text-sm font-semibold text-body hover:bg-paper">Batal</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/rentals/create.blade.php ENDPATH**/ ?>