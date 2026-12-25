<?php $__env->startSection('content'); ?>
    <?php
        $isFarmerView = request()->query('group') === 'farmers' || $group === 'farmers';
    ?>
    <div class="mb-5 flex flex-col gap-4 rounded-admin-card border border-admin-line bg-admin-surface p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
            </svg>
            <div class="border-l border-admin-line pl-3">
                <p class="text-sm font-semibold text-admin-ink"><?php echo e(number_format($accounts->total(), 0, ',', '.')); ?> akun terdaftar</p>
                <p class="mt-1 text-xs text-admin-muted">Atur akses dan informasi akun dalam satu tempat.</p>
            </div>
        </div>
        <a href="<?php echo e(route('admin.accounts.create', $isFarmerView ? ['group' => 'farmers'] : ['group' => 'staff'])); ?>" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-4 text-sm font-medium text-white transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 29 29" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-plus"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
            <?php echo e($isFarmerView ? 'Tambah akun petani' : 'Tambah akun staf'); ?>

        </a>
    </div>

    <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-label="Daftar akun">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-admin-page text-xs text-admin-muted">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-medium">Nama / kontak</th>
                        <th scope="col" class="px-5 py-4 font-medium">Peran</th>
                        <th scope="col" class="px-5 py-4 font-medium">Desa</th>
                        <th scope="col" class="px-5 py-4 font-medium">Status</th>
                        <th scope="col" class="px-5 py-4 text-right font-medium">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    <?php $__empty_1 = true; $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition hover:bg-admin-blue/10">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-admin-ink"><?php echo e($account->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-admin-muted"><?php echo e($account->email ?: $account->no_hp); ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e([
                                \App\Models\User::ROLE_SUPERVISOR => 'Pengawas',
                                \App\Models\User::ROLE_OPERATOR => 'Operator',
                                \App\Models\User::ROLE_HELPER => 'Pembantu operator',
                                \App\Models\User::ROLE_FARMER => 'Petani',
                            ][$account->peran]); ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e($account->desa ?: '—'); ?></td>
                            <td class="px-5 py-4">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium',
                                    'bg-emerald-50 text-emerald-700' => $account->aktif,
                                    'bg-red-50 text-red-700' => ! $account->aktif,
                                ]); ?>">
                                    <span class="size-1.5 rounded-full <?php echo e($account->aktif ? 'bg-emerald-500' : 'bg-red-500'); ?>" aria-hidden="true"></span>
                                    <?php echo e($account->aktif ? 'Aktif' : 'Diblokir'); ?>

                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('admin.accounts.edit', $account)); ?>" class="inline-flex min-h-9 items-center rounded-admin-control px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-blue/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Ubah</a>
                                    <form method="POST" action="<?php echo e(route('admin.accounts.status', $account)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="inline-flex min-h-9 items-center rounded-admin-control px-3 text-xs font-medium text-slate-600 transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                                            <?php echo e($account->aktif ? 'Blokir' : 'Aktifkan'); ?>

                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-admin-muted">Belum ada akun yang dikelola.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($accounts->hasPages()): ?>
            <div class="border-t border-admin-line px-5 py-4"><?php echo e($accounts->links()); ?></div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/accounts/index.blade.php ENDPATH**/ ?>