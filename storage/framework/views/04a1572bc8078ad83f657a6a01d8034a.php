<?php $__env->startSection('title', 'Data Alat — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Inventaris'); ?>
<?php $__env->startSection('heading', 'Manajemen alat'); ?>
<?php $__env->startSection('description', 'Catat alat Combine Harvester dan ubah status ketersediaannya. Alat yang sedang dipakai dalam data penyewaan tetap dipertahankan sebagai riwayat.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="new-machine-heading">
        <header class="flex items-start gap-3 border-b border-admin-line bg-white px-5 py-5 sm:px-6">
            <span class="grid size-10 shrink-0 place-items-center rounded-admin-control bg-blue-50 text-admin-blue">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3m4 0 2-3h2l2 3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
            </span>
            <div>
                <h2 id="new-machine-heading" class="text-sm font-semibold text-admin-ink">Tambah alat</h2>
                <p class="mt-1 text-xs leading-5 text-admin-muted">Daftarkan Combine Harvester ke inventaris dan tentukan status awalnya.</p>
            </div>
        </header>
        <form method="POST" action="<?php echo e(route('admin.machines.store')); ?>" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4 sm:p-6">
            <?php echo csrf_field(); ?>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Kode aset
                <input name="asset_code" value="<?php echo e(old('asset_code')); ?>" required maxlength="64" placeholder="Contoh: CH-001" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['asset_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Nama alat
                <input name="name" value="<?php echo e(old('name')); ?>" required maxlength="255" placeholder="Combine Harvester" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Model
                <input name="model" value="<?php echo e(old('model')); ?>" maxlength="255" placeholder="Tipe atau seri alat" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['model'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Status
                <select name="status" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(old('status', \App\Models\Machine::STATUS_AVAILABLE) === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink sm:col-span-2 xl:col-span-3">
                Catatan
                <textarea name="notes" rows="2" maxlength="5000" placeholder="Tambahkan catatan kondisi atau informasi alat (opsional)" class="min-h-20 resize-y rounded-admin-control border border-admin-line bg-white px-3.5 py-3 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20"><?php echo e(old('notes')); ?></textarea>
                <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <div class="flex items-end sm:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-5 text-sm font-medium text-white transition hover:bg-[#1765cc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Tambah alat
                </button>
            </div>
        </form>
    </section>

    <section class="grid gap-4" aria-label="Daftar inventaris alat">
        <header class="flex flex-wrap items-end justify-between gap-2 px-1">
            <div>
                <h2 class="text-sm font-semibold text-admin-ink">Inventaris alat</h2>
                <p class="mt-1 text-xs text-admin-muted">Perbarui informasi atau status untuk setiap aset.</p>
            </div>
            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-medium text-admin-blue"><?php echo e(number_format($machines->total(), 0, ',', '.')); ?> aset</span>
        </header>
        <?php $__empty_1 = true; $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <form method="POST" action="<?php echo e(route('admin.machines.update', $machine)); ?>" class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface transition hover:border-slate-300">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-admin-line bg-white px-5 py-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-admin-control bg-blue-50 text-admin-blue">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="truncate text-sm font-semibold text-admin-ink"><?php echo e($machine->name); ?></h3>
                            <p class="mt-0.5 truncate text-xs text-admin-muted"><?php echo e($machine->asset_code); ?><?php echo e($machine->model ? ' · '.$machine->model : ''); ?></p>
                        </div>
                    </div>
                    <button type="submit" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-admin-control px-3 text-xs font-medium text-admin-blue transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                        Simpan perubahan
                    </button>
                </header>
                <div class="grid gap-x-5 gap-y-4 p-5 sm:grid-cols-2 xl:grid-cols-4">
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Kode aset
                        <input name="asset_code" value="<?php echo e($machine->asset_code); ?>" required maxlength="64" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Nama alat
                        <input name="name" value="<?php echo e($machine->name); ?>" required maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Model
                        <input name="model" value="<?php echo e($machine->model); ?>" maxlength="255" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink">
                        Status
                        <select name="status" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if($machine->status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-medium text-admin-ink sm:col-span-2 xl:col-span-4">
                        Catatan
                        <textarea name="notes" rows="2" maxlength="5000" class="min-h-16 resize-y rounded-admin-control border border-admin-line bg-white px-3 py-2.5 text-sm font-normal text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20"><?php echo e($machine->notes); ?></textarea>
                    </label>
                </div>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-admin-card border border-admin-line bg-admin-surface px-6 py-14 text-center text-sm text-admin-muted">Belum ada alat yang terdaftar.</p>
        <?php endif; ?>
    </section>
    <?php if($machines->hasPages()): ?>
        <div class="mt-5"><?php echo e($machines->links()); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/machines/index.blade.php ENDPATH**/ ?>