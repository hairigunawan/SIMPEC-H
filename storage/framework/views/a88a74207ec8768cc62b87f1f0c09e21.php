<?php $__env->startSection('title', 'Manajemen Akun — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Akun dan hak akses'); ?>
<?php $__env->startSection('heading', 'Manajemen akun'); ?>
<?php $__env->startSection('description', 'Kelola akun pengawas, operator, pembantu operator, dan petani. Akun yang dinonaktifkan tidak dapat masuk.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex justify-end">
        <a href="<?php echo e(route('admin.accounts.create')); ?>" class="inline-flex min-h-11 items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white transition hover:bg-forest/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest">
            Tambah akun
        </a>
    </div>

    <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Nama / kontak</th>
                        <th class="px-5 py-4 font-semibold">Peran</th>
                        <th class="px-5 py-4 font-semibold">Desa</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <?php $__empty_1 = true; $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink"><?php echo e($account->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-muted"><?php echo e($account->email ?: $account->no_hp); ?></p>
                            </td>
                            <td class="px-5 py-4 text-body"><?php echo e([
                                \App\Models\User::ROLE_SUPERVISOR => 'Pengawas',
                                \App\Models\User::ROLE_OPERATOR => 'Operator',
                                \App\Models\User::ROLE_HELPER => 'Pembantu operator',
                                \App\Models\User::ROLE_FARMER => 'Petani',
                            ][$account->role]); ?></td>
                            <td class="px-5 py-4 text-body"><?php echo e($account->desa ?: '—'); ?></td>
                            <td class="px-5 py-4">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'rounded-full px-3 py-1 text-xs font-semibold',
                                    'bg-emerald-50 text-emerald-800' => $account->is_active,
                                    'bg-red-50 text-red-800' => ! $account->is_active,
                                ]); ?>"><?php echo e($account->is_active ? 'Aktif' : 'Diblokir'); ?></span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('admin.accounts.edit', $account)); ?>" class="inline-flex min-h-9 items-center rounded-full border border-line px-4 text-xs font-semibold text-ink hover:bg-paper">Ubah</a>
                                    <form method="POST" action="<?php echo e(route('admin.accounts.status', $account)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="inline-flex min-h-9 items-center rounded-full border border-line px-4 text-xs font-semibold text-body hover:bg-paper">
                                            <?php echo e($account->is_active ? 'Blokir' : 'Aktifkan'); ?>

                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted">Belum ada akun yang dikelola.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5"><?php echo e($accounts->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\SIMPEC-H\resources\views/admin/accounts/index.blade.php ENDPATH**/ ?>