<?php $__env->startSection('title', 'Log Aktivitas - SIMPEC-H'); ?>
<?php $__env->startSection('heading', 'Log aktivitas'); ?>
<?php $__env->startSection('description', 'Jejak tindakan administratif pada akun, alat, tarif, dan penyewaan. Catatan ini hanya dapat dibaca.'); ?>

<?php $__env->startSection('content'); ?>
    <form method="GET" action="<?php echo e(route('admin.activity-logs.index')); ?>" class="mb-5 flex flex-col gap-3 rounded-admin-card border border-admin-line bg-admin-surface p-4 sm:flex-row sm:items-end sm:p-5">
        <label class="grid flex-1 gap-2 text-sm font-medium text-admin-ink">
            Cari
            <input type="search" name="search" value="<?php echo e($search); ?>" placeholder="Pelaku, objek, atau keterangan" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
        </label>
        <label class="grid gap-2 text-sm font-medium text-admin-ink sm:w-48">
            Aksi
            <select name="action" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <option value="">Semua aksi</option>
                <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if($action === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <div class="flex items-center gap-2">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-admin-control bg-admin-blue px-4 text-sm font-medium text-admin-ink transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                Terapkan
            </button>
            <?php if($search !== '' || $action !== ''): ?>
                <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-admin-control border border-admin-line px-4 text-sm font-medium text-admin-ink transition hover:bg-admin-page">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-label="Daftar log aktivitas">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-admin-page text-xs text-admin-muted">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-medium">Waktu</th>
                        <th scope="col" class="px-5 py-4 font-medium">Pelaku</th>
                        <th scope="col" class="px-5 py-4 font-medium">Aksi</th>
                        <th scope="col" class="px-5 py-4 font-medium">Objek</th>
                        <th scope="col" class="px-5 py-4 font-medium">Keterangan</th>
                        <th scope="col" class="px-5 py-4 font-medium">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="align-top transition hover:bg-admin-blue/10">
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-admin-muted"><?php echo e($log->created_at?->format('d/m/Y H:i')); ?></td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-admin-ink"><?php echo e($log->user?->nama_lengkap ?? 'Sistem'); ?></p>
                                <p class="mt-1 text-xs text-admin-muted"><?php echo e($log->user?->email ?: $log->user?->no_hp ?: '—'); ?></p>
                            </td>
                            <td class="px-5 py-4">
                                <?php ($tone = [
                                    \App\Models\ActivityLog::ACTION_CREATED => 'bg-green-50 text-green-800',
                                    \App\Models\ActivityLog::ACTION_UPDATED => 'bg-admin-blue/25 text-admin-ink',
                                    \App\Models\ActivityLog::ACTION_DELETED => 'bg-red-50 text-red-800',
                                ][$log->action] ?? 'bg-admin-page text-admin-muted'); ?>
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-medium <?php echo e($tone); ?>"><?php echo e($actions[$log->action] ?? $log->action); ?></span>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e($log->subject_label ?: '—'); ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                <?php echo e($log->description); ?>

                                <?php if(! empty($log->changes)): ?>
                                    <details class="mt-1">
                                        <summary class="cursor-pointer text-xs text-admin-muted">Lihat perubahan</summary>
                                        <ul class="mt-1 space-y-0.5 text-xs text-slate-500">
                                            <?php $__currentLoopData = $log->changes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><span class="font-medium text-admin-ink"><?php echo e($field); ?></span>: <?php echo e(is_scalar($value) || $value === null ? ($value ?? '—') : json_encode($value)); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </details>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-admin-muted"><?php echo e($log->ip_address ?: '—'); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center text-sm text-admin-muted">Belum ada aktivitas tercatat.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php if($logs->hasPages()): ?>
        <div class="mt-5"><?php echo e($logs->links()); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/activity-logs/index.blade.php ENDPATH**/ ?>