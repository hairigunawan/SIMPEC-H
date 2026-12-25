<?php $__env->startSection('content'); ?>
    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="new-tariff-heading">
        <header class="flex items-center gap-3 border-b  border-admin-line bg-white px-5 py-5 sm:px-6">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                <path fill-rule="evenodd" d="M1 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V4Zm12 4a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM4 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm13-1a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM1.75 14.5a.75.75 0 0 0 0 1.5c4.417 0 8.693.603 12.749 1.73 1.111.309 2.251-.512 2.251-1.696v-.784a.75.75 0 0 0-1.5 0v.784a.272.272 0 0 1-.35.25A49.043 49.043 0 0 0 1.75 14.5Z" clip-rule="evenodd" />
            </svg>
            <div>
                <h2 id="new-tariff-heading" class="text-sm font-semibold text-admin-ink">Tetapkan tarif baru</h2>
                <p class="mt-1 text-xs leading-5 text-admin-muted">Atur harga per karung dan tanggal mulai berlaku untuk desa yang dipilih.</p>
            </div>
        </header>
        <form method="POST" action="<?php echo e(route('admin.tariffs.store')); ?>" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3 sm:p-6">
            <?php echo csrf_field(); ?>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Desa
                <select name="desa" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    <option value="">Pilih desa</option>
                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($desa); ?>" <?php if(old('desa') === $desa): echo 'selected'; endif; ?>><?php echo e($desa); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['desa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Tarif per karung (Rp)
                <input type="number" name="harga_per_karung" value="<?php echo e(old('harga_per_karung')); ?>" required min="1" max="1000000000" step="1" inputmode="numeric" placeholder="Contoh: 150000" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['harga_per_karung'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Bagian pengawas (Rp)
                <input type="number" name="bagian_pengawas" value="<?php echo e(old('bagian_pengawas', 0)); ?>" required min="0" max="1000000000" step="1" inputmode="numeric" placeholder="Contoh: 2000" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['bagian_pengawas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Bagian operator (Rp)
                <input type="number" name="bagian_operator" value="<?php echo e(old('bagian_operator', 0)); ?>" required min="0" max="1000000000" step="1" inputmode="numeric" placeholder="Contoh: 5000" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['bagian_operator'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Bagian pengarungan (Rp)
                <input type="number" name="bagian_pembantu" value="<?php echo e(old('bagian_pembantu', 0)); ?>" required min="0" max="1000000000" step="1" inputmode="numeric" placeholder="Contoh: 4000" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['bagian_pembantu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Berlaku mulai
                <input type="date" name="berlaku_mulai" value="<?php echo e(old('berlaku_mulai', now()->toDateString())); ?>" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                <?php $__errorArgs = ['berlaku_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="text-xs font-normal text-red-700"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
            <div class="flex items-end sm:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-5 text-sm font-medium text-white transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Simpan tarif
                </button>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="tariff-history-heading">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-admin-line px-5 py-4 sm:px-6">
            <div>
                <h2 id="tariff-history-heading" class="text-sm font-semibold text-admin-ink">Riwayat tarif</h2>
                <p class="mt-1 text-xs text-admin-muted"><?php echo e(number_format($tariffs->total(), 0, ',', '.')); ?> tarif tercatat · ubah langsung lalu simpan per baris.</p>
            </div>
            <span class="rounded-full bg-admin-blue/25 px-2.5 py-1 text-[11px] font-medium text-admin-ink">Tarif per desa</span>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1250px] text-left text-sm">
                <thead class="bg-admin-page text-xs text-admin-muted">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-medium">Desa</th>
                        <th scope="col" class="px-5 py-4 font-medium">Tarif per karung</th>
                        <th scope="col" class="px-5 py-4 font-medium">Pengawas</th>
                        <th scope="col" class="px-5 py-4 font-medium">Operator</th>
                        <th scope="col" class="px-5 py-4 font-medium">Pengarungan</th>
                        <th scope="col" class="px-5 py-4 font-medium">Tanggal efektif</th>
                        <th scope="col" class="px-5 py-4 font-medium">Dicatat oleh</th>
                        <th scope="col" class="px-5 py-4 text-right font-medium">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    <?php $__empty_1 = true; $__currentLoopData = $tariffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tariff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="transition hover:bg-admin-blue/10">
                            <td class="px-5 py-4">
                                <select form="tariff-form-<?php echo e($tariff->id); ?>" name="desa" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                                    <?php $__currentLoopData = $villages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $desa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($desa); ?>" <?php if($tariff->desa === $desa): echo 'selected'; endif; ?>><?php echo e($desa); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-price-<?php echo e($tariff->id); ?>">Tarif per karung untuk <?php echo e($tariff->desa); ?></label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-admin-muted">Rp</span>
                                    <input id="tariff-price-<?php echo e($tariff->id); ?>" form="tariff-form-<?php echo e($tariff->id); ?>" type="number" name="harga_per_karung" value="<?php echo e($tariff->harga_per_karung); ?>" required min="1" max="1000000000" step="1" class="min-h-10 w-44 rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-supervisor-share-<?php echo e($tariff->id); ?>">Bagian pengawas</label>
                                <input id="tariff-supervisor-share-<?php echo e($tariff->id); ?>" form="tariff-form-<?php echo e($tariff->id); ?>" type="number" name="bagian_pengawas" value="<?php echo e($tariff->bagian_pengawas); ?>" required min="0" max="1000000000" step="1" class="min-h-10 w-28 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-operator-share-<?php echo e($tariff->id); ?>">Bagian operator</label>
                                <input id="tariff-operator-share-<?php echo e($tariff->id); ?>" form="tariff-form-<?php echo e($tariff->id); ?>" type="number" name="bagian_operator" value="<?php echo e($tariff->bagian_operator); ?>" required min="0" max="1000000000" step="1" class="min-h-10 w-28 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-helper-share-<?php echo e($tariff->id); ?>">Bagian pengarungan</label>
                                <input id="tariff-helper-share-<?php echo e($tariff->id); ?>" form="tariff-form-<?php echo e($tariff->id); ?>" type="number" name="bagian_pembantu" value="<?php echo e($tariff->bagian_pembantu); ?>" required min="0" max="1000000000" step="1" class="min-h-10 w-28 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            </td>
                            <td class="px-5 py-4">
                                <input form="tariff-form-<?php echo e($tariff->id); ?>" type="date" name="berlaku_mulai" value="<?php echo e($tariff->berlaku_mulai->toDateString()); ?>" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600"><?php echo e($tariff->creator?->nama_lengkap ?? '—'); ?></td>
                            <td class="px-5 py-4 text-right">
                                <form id="tariff-form-<?php echo e($tariff->id); ?>" method="POST" action="<?php echo e(route('admin.tariffs.update', $tariff)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-blue/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="px-5 py-14 text-center text-sm text-admin-muted">Belum ada tarif. Tambahkan tarif agar penyewaan dapat dicatat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if($tariffs->hasPages()): ?>
            <div class="border-t border-admin-line px-5 py-4"><?php echo e($tariffs->links()); ?></div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/admin/tariffs/index.blade.php ENDPATH**/ ?>