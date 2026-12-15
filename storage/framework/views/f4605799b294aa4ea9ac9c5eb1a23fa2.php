<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['rental']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['rental']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $dialogId = 'rental-detail-'.$rental->id;
    $code = 'SWH-'.str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT);
    $farmer = $rental->farmer;
    $hasGatewayInfo = filled($rental->midtrans_order_id) || filled($rental->midtrans_payment_type) || filled($rental->midtrans_status);
?>

<button
    type="button"
    data-open-dialog="<?php echo e($dialogId); ?>"
    aria-haspopup="dialog"
    class="inline-flex min-h-9 items-center gap-1.5 whitespace-nowrap rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page focus:outline-none focus:ring-2 focus:ring-admin-blue/15"
>
    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12S6 4.5 12 4.5 21.5 12 21.5 12 18 19.5 12 19.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
    Detail
</button>

<dialog
    id="<?php echo e($dialogId); ?>"
    data-dialog-backdrop
    aria-labelledby="<?php echo e($dialogId); ?>-title"
    class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(36rem,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-admin-line bg-admin-surface p-0 shadow-2xl backdrop:bg-slate-950/60"
>
    <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 border-b border-admin-line pb-4">
            <div class="min-w-0">
                <h2 id="<?php echo e($dialogId); ?>-title" class="text-base font-semibold tracking-tight text-admin-ink">Detail penyewaan</h2>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-admin-muted">
                    <span class="font-semibold text-admin-ink"><?php echo e($code); ?></span>
                    <?php if (isset($component)) { $__componentOriginal72ffe10338c4ec71bdf1582010227fb9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin.status-badge','data' => ['status' => $rental->payment_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rental->payment_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $attributes = $__attributesOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__attributesOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9)): ?>
<?php $component = $__componentOriginal72ffe10338c4ec71bdf1582010227fb9; ?>
<?php unset($__componentOriginal72ffe10338c4ec71bdf1582010227fb9); ?>
<?php endif; ?>
                </p>
            </div>
            <button type="button" data-close-dialog class="grid size-9 shrink-0 place-items-center rounded-admin-control border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus:outline-none focus:ring-2 focus:ring-admin-blue/15" aria-label="Tutup detail penyewaan <?php echo e($code); ?>">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <div class="mt-5 rounded-admin-card bg-admin-page px-4 py-4">
            <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Total biaya</p>
            <p class="mt-1 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink">Rp <?php echo e(number_format((int) $rental->total_amount, 0, ',', '.')); ?></p>
            <p class="mt-1 text-xs tabular-nums text-admin-muted">Rp <?php echo e(number_format((int) $rental->price_per_bag, 0, ',', '.')); ?> / karung &times; <?php echo e(number_format((int) $rental->bag_count, 0, ',', '.')); ?> karung &middot; snapshot tarif saat pencatatan</p>
        </div>

        <dl class="mt-5 grid gap-x-6 gap-y-5 sm:grid-cols-2">
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Petani</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink"><?php echo e($farmer?->nama_lengkap ?? '—'); ?></dd>
                <dd class="mt-0.5 text-xs text-admin-muted"><?php echo e($farmer?->desa ?: $rental->village); ?><span aria-hidden="true"> &middot; </span>HP: <?php echo e($farmer?->no_hp ?: '—'); ?></dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Panen &amp; lahan</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink"><?php echo e($rental->harvest_date?->locale('id')->translatedFormat('j F Y') ?? '—'); ?></dd>
                <dd class="mt-0.5 text-xs text-admin-muted">
                    <?php echo e($rental->village); ?><span aria-hidden="true"> &middot; </span>
                    <?php if($farmer?->latitude && $farmer?->longitude): ?>
                        <?php echo e($farmer->latitude); ?>, <?php echo e($farmer->longitude); ?>

                    <?php else: ?>
                        Titik lahan belum dicatat
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Hasil panen</dt>
                <dd class="mt-1.5 text-sm font-medium tabular-nums text-admin-ink"><?php echo e(number_format((float) $rental->harvest_kg, 2, ',', '.')); ?> kg</dd>
                <dd class="mt-0.5 text-xs tabular-nums text-admin-muted"><?php echo e(number_format((int) $rental->bag_count, 0, ',', '.')); ?> karung</dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Alat</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink"><?php echo e($rental->machine ? trim($rental->machine->unit_code.' — '.$rental->machine->name, ' —') : '—'); ?></dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Petugas</dt>
                <dd class="mt-1.5 text-sm text-admin-ink">Pengawas: <span class="font-medium"><?php echo e($rental->supervisor?->nama_lengkap ?? '—'); ?></span></dd>
                <dd class="mt-0.5 text-sm text-admin-ink">Operator: <span class="font-medium"><?php echo e($rental->operator?->nama_lengkap ?? '—'); ?></span></dd>
                <dd class="mt-0.5 text-sm text-admin-ink">Pembantu: <span class="font-medium"><?php echo e($rental->helper?->nama_lengkap ?? '—'); ?></span></dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Pembayaran</dt>
                <dd class="mt-1.5 text-sm text-admin-ink">
                    <?php if($rental->paymentVerifier): ?>
                        Diverifikasi <span class="font-medium"><?php echo e($rental->paymentVerifier->nama_lengkap); ?></span>
                    <?php else: ?>
                        Belum diverifikasi pengawas
                    <?php endif; ?>
                </dd>
                <dd class="mt-0.5 text-xs text-admin-muted"><?php echo e($rental->paid_at?->locale('id')->translatedFormat('j M Y H:i') ?? 'Belum ada waktu lunas'); ?></dd>
                <?php if($hasGatewayInfo): ?>
                    <dd class="mt-0.5 text-xs text-admin-muted">
                        Gateway: <?php echo e($rental->midtrans_payment_type ?: '—'); ?><span aria-hidden="true"> &middot; </span><?php echo e($rental->midtrans_status ?: '—'); ?>

                    </dd>
                    <?php if($rental->midtrans_order_id): ?>
                        <dd class="mt-0.5 break-all text-xs text-admin-muted">Referensi: <?php echo e($rental->midtrans_order_id); ?></dd>
                    <?php endif; ?>
                    <?php if($rental->payment_expires_at): ?>
                        <dd class="mt-0.5 text-xs text-admin-muted">Kedaluwarsa pembayaran: <?php echo e($rental->payment_expires_at->locale('id')->translatedFormat('j M Y H:i')); ?></dd>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <?php if(filled($rental->notes)): ?>
                <div class="sm:col-span-2">
                    <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Catatan</dt>
                    <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-admin-ink"><?php echo e($rental->notes); ?></dd>
                </div>
            <?php endif; ?>
        </dl>

        <div class="mt-6 flex justify-end border-t border-admin-line pt-4">
            <button type="button" data-close-dialog class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-sm font-semibold text-admin-ink transition hover:bg-admin-page focus:outline-none focus:ring-2 focus:ring-admin-blue/15">Tutup</button>
        </div>
    </div>
</dialog>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/rental-detail.blade.php ENDPATH**/ ?>