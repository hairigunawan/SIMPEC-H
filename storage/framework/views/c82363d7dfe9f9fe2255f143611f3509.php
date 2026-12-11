<?php $__env->startSection('title', 'Alat — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Inventaris operasional'); ?>
<?php $__env->startSection('heading', 'Alat'); ?>
<?php $__env->startSection('description', 'Catat biaya perbaikan dan mobilisasi serta perbarui status alat.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
        <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Input biaya alat</h2></header>
        <form method="POST" action="<?php echo e(route('supervisor.machines.expense')); ?>" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-5">
            <?php echo csrf_field(); ?>
            <select name="machine_id" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Umum / semua alat</option><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>"><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <select name="type" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Jenis biaya</option><option value="repair">Perbaikan</option><option value="mobilization">Mobilisasi</option></select>
            <input type="date" name="expense_date" value="<?php echo e(now()->toDateString()); ?>" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <input type="number" name="amount" required min="1" max="1000000000" placeholder="Jumlah biaya" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
            <button type="submit" class="min-h-11 rounded-admin-control bg-admin-blue px-4 text-sm font-semibold text-admin-ink">Simpan biaya</button>
            <input name="description" maxlength="255" placeholder="Keterangan biaya (opsional)" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3 text-sm sm:col-span-2 xl:col-span-5">
            <?php $__currentLoopData = ['machine_id','type','expense_date','amount','description']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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

    <div class="grid gap-5 xl:grid-cols-[1.4fr_1fr]">
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Daftar alat</h2></header>
            <div class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="grid gap-3 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
                        <div><p class="text-sm font-semibold text-admin-ink"><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></p><p class="mt-1 text-xs text-admin-muted"><?php echo e($machine->model ?: 'Model belum diisi'); ?></p></div>
                        <form method="POST" action="<?php echo e(route('supervisor.machines.status', $machine)); ?>" class="flex gap-2"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><select name="status" class="min-h-9 rounded-admin-control border border-admin-line bg-white px-3 text-xs"><option value="available" <?php if($machine->status === 'available'): echo 'selected'; endif; ?>>Tersedia</option><option value="maintenance" <?php if($machine->status === 'maintenance'): echo 'selected'; endif; ?>>Perawatan</option><option value="inactive" <?php if($machine->status === 'inactive'): echo 'selected'; endif; ?>>Tidak aktif</option></select><button type="submit" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs font-medium">Simpan</button></form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada alat.</p>
                <?php endif; ?>
            </div>
        </section>
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface">
            <header class="border-b border-admin-line px-5 py-4"><h2 class="text-sm font-semibold text-admin-ink">Riwayat biaya</h2></header>
            <div class="divide-y divide-admin-line">
                <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between gap-3 px-5 py-4"><div><p class="text-sm font-semibold text-admin-ink"><?php echo e($expense->type === 'repair' ? 'Perbaikan' : 'Mobilisasi'); ?></p><p class="mt-1 text-xs text-admin-muted"><?php echo e($expense->machine?->unit_code ?? 'Umum'); ?> · <?php echo e($expense->expense_date->format('d/m/Y')); ?></p></div><span class="text-sm font-semibold">Rp <?php echo e(number_format($expense->amount, 0, ',', '.')); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="px-5 py-12 text-center text-sm text-admin-muted">Belum ada biaya.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="mt-5"><?php echo e($machines->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/machines/index.blade.php ENDPATH**/ ?>