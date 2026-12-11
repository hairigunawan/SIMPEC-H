<?php $__env->startSection('title', 'Pemanenan — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Pengajuan panen'); ?>
<?php $__env->startSection('heading', 'Pemanenan'); ?>
<?php $__env->startSection('description', 'Tinjau pengajuan petani, tetapkan staf dan alat, lalu buat jadwal yang disepakati.'); ?>

<?php $__env->startSection('content'); ?>
    <?php if(session('status')): ?>
        <p class="mb-4 rounded-admin-control border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status"><?php echo e(session('status')); ?></p>
    <?php endif; ?>

    <?php
        $statusLabels = [
            \App\Models\HarvestRequest::STATUS_PENDING => ['Menunggu', 'bg-amber-50 text-amber-700'],
            \App\Models\HarvestRequest::STATUS_SCHEDULED => ['Terjadwal', 'bg-admin-blue/20 text-admin-ink'],
            \App\Models\HarvestRequest::STATUS_REJECTED => ['Ditolak', 'bg-red-50 text-red-700'],
            \App\Models\HarvestRequest::STATUS_COMPLETED => ['Selesai', 'bg-emerald-50 text-emerald-700'],
            \App\Models\HarvestRequest::STATUS_APPROVED => ['Disetujui', 'bg-admin-blue/20 text-admin-ink'],
        ];
    ?>

    <nav class="mb-5 flex flex-wrap gap-2">
        <?php $__currentLoopData = ['' => 'Semua', 'pending' => 'Menunggu', 'scheduled' => 'Terjadwal', 'rejected' => 'Ditolak', 'completed' => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('supervisor.harvests.index', $value ? ['status' => $value] : [])); ?>" class="min-h-9 rounded-admin-control px-3 py-2 text-xs font-medium <?php echo e($status === $value ? 'bg-admin-blue/25 text-admin-ink' : 'border border-admin-line text-slate-600'); ?>"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <section class="grid gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="rounded-admin-card border border-admin-line bg-admin-surface p-5">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-admin-ink"><?php echo e($request->farmer->nama_lengkap); ?></h2>
                        <p class="mt-1 text-xs text-admin-muted"><?php echo e($request->village); ?> · <?php echo e($request->preferred_date->format('d/m/Y')); ?></p>
                        <p class="mt-2 text-sm text-slate-600"><?php echo e(number_format((float) $request->estimated_kg, 0, ',', '.')); ?> kg · <?php echo e(number_format((int) $request->estimated_bag_count, 0, ',', '.')); ?> karung</p>
                        <?php if($request->notes): ?><p class="mt-2 text-xs text-admin-muted"><?php echo e($request->notes); ?></p><?php endif; ?>
                    </div>
                    <?php ($badge = $statusLabels[$request->status] ?? [ucfirst($request->status), 'bg-slate-100 text-slate-700']); ?>
                    <span class="rounded-full px-3 py-1 text-xs font-medium <?php echo e($badge[1]); ?>"><?php echo e($badge[0]); ?></span>
                </div>

                <?php if($request->status === \App\Models\HarvestRequest::STATUS_PENDING): ?>
                    <form method="POST" action="<?php echo e(route('supervisor.harvests.approve', $request)); ?>" class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <select name="operator_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih operator</option><?php $__currentLoopData = $operators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $operator): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($operator->id); ?>"><?php echo e($operator->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <select name="helper_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih pembantu</option><?php $__currentLoopData = $helpers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $helper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($helper->id); ?>"><?php echo e($helper->nama_lengkap); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <select name="machine_id" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm"><option value="">Pilih alat</option><?php $__currentLoopData = $machines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $machine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($machine->id); ?>"><?php echo e($machine->unit_code); ?> — <?php echo e($machine->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                        <input type="datetime-local" name="scheduled_at" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm">
                        <div class="flex gap-2">
                            <button type="submit" class="min-h-10 flex-1 rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-admin-ink">Setujui</button>
                            <button type="button" onclick="document.getElementById('reject-<?php echo e($request->id); ?>').showModal()" class="min-h-10 rounded-admin-control border border-red-200 px-3 text-xs font-semibold text-red-700">Tolak</button>
                        </div>
                    </form>
                    <dialog id="reject-<?php echo e($request->id); ?>" class="rounded-admin-card border border-admin-line p-0 backdrop:bg-slate-900/30">
                        <form method="POST" action="<?php echo e(route('supervisor.harvests.reject', $request)); ?>" class="w-[min(420px,calc(100vw-2rem)] p-5">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <h3 class="text-sm font-semibold text-admin-ink">Alasan penolakan</h3>
                            <textarea name="decision_notes" required maxlength="2000" rows="4" class="mt-3 min-h-24 w-full rounded-admin-control border border-admin-line px-3 py-2 text-sm"></textarea>
                            <div class="mt-4 flex justify-end gap-2"><button type="button" onclick="this.closest('dialog').close()" class="min-h-9 rounded-admin-control border border-admin-line px-3 text-xs">Batal</button><button type="submit" class="min-h-9 rounded-admin-control bg-red-600 px-3 text-xs text-white">Tolak pengajuan</button></div>
                        </form>
                    </dialog>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="rounded-admin-card border border-admin-line bg-admin-surface px-5 py-14 text-center text-sm text-admin-muted">Belum ada pengajuan panen.</p>
        <?php endif; ?>
    </section>
    <div class="mt-5"><?php echo e($requests->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/supervisor/harvests/index.blade.php ENDPATH**/ ?>