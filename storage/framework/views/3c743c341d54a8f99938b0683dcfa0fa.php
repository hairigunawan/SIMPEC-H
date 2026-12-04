<?php $__env->startSection('title', ($group === 'staff' ? 'Akun Staf' : ($group === 'farmers' ? 'Data Petani' : 'Manajemen Akun')).' — SIMPEC-H'); ?>
<?php $__env->startSection('eyebrow', 'Akun dan hak akses'); ?>
<?php $__env->startSection('heading', $group === 'staff' ? 'Akun staf' : ($group === 'farmers' ? 'Data petani' : 'Manajemen akun')); ?>
<?php $__env->startSection('description', 'Kelola akun pengawas, operator, pembantu operator, dan petani. Akun yang dinonaktifkan tidak dapat masuk.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-5 flex flex-col gap-4 rounded-admin-card border border-admin-line bg-admin-surface p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="flex items-center gap-3">
            <span class="grid size-11 shrink-0 place-items-center rounded-admin-control bg-blue-50 text-admin-blue">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 8v6m3-3h-6"/></svg>
            </span>
            <div>
                <p class="text-sm font-semibold text-admin-ink"><?php echo e(number_format($accounts->total(), 0, ',', '.')); ?> akun terdaftar</p>
                <p class="mt-1 text-xs text-admin-muted">Atur akses dan informasi akun dalam satu tempat.</p>
            </div>
        </div>
        <nav class="inline-flex max-w-full flex-wrap items-center gap-1 rounded-admin-control border border-admin-line bg-white p-1" aria-label="Filter kelompok akun">
            <?php $__currentLoopData = [
                '' => 'Semua akun',
                'staff' => 'Akun staf',
                'farmers' => 'Data petani',
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupValue => $groupLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    href="<?php echo e(route('admin.accounts.index', $groupValue === '' ? [] : ['group' => $groupValue])); ?>"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'rounded-md px-3 py-2 text-xs font-medium transition',
                        'bg-blue-50 text-admin-blue' => $group === $groupValue,
                        'text-admin-muted hover:bg-admin-page hover:text-admin-ink' => $group !== $groupValue,
                    ]); ?>"
                ><?php echo e($groupLabel); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
        <a href="<?php echo e(route('admin.accounts.create')); ?>" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-4 text-sm font-medium text-white transition hover:bg-[#1765cc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
            Tambah akun staf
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
                        <tr class="transition hover:bg-blue-50/30">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-admin-ink"><?php echo e($account->nama_lengkap); ?></p>
                                <p class="mt-1 text-xs text-admin-muted"><?php echo e($account->email ?: $account->no_hp); ?></p>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e([
                                \App\Models\User::ROLE_SUPERVISOR => 'Pengawas',
                                \App\Models\User::ROLE_OPERATOR => 'Operator',
                                \App\Models\User::ROLE_HELPER => 'Pembantu operator',
                                \App\Models\User::ROLE_FARMER => 'Petani',
                            ][$account->role]); ?></td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e($account->desa ?: '—'); ?></td>
                            <td class="px-5 py-4">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-medium',
                                    'bg-emerald-50 text-emerald-700' => $account->is_active,
                                    'bg-red-50 text-red-700' => ! $account->is_active,
                                ]); ?>">
                                    <span class="size-1.5 rounded-full <?php echo e($account->is_active ? 'bg-emerald-500' : 'bg-red-500'); ?>" aria-hidden="true"></span>
                                    <?php echo e($account->is_active ? 'Aktif' : 'Diblokir'); ?>

                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(route('admin.accounts.edit', $account)); ?>" class="inline-flex min-h-9 items-center rounded-admin-control px-3 text-xs font-medium text-admin-blue transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">Ubah</a>
                                    <form method="POST" action="<?php echo e(route('admin.accounts.status', $account)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="inline-flex min-h-9 items-center rounded-admin-control px-3 text-xs font-medium text-slate-600 transition hover:bg-admin-page focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                                            <?php echo e($account->is_active ? 'Blokir' : 'Aktifkan'); ?>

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