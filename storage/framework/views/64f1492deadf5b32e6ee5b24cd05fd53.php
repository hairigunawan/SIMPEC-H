<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'label' => null]));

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

foreach (array_filter((['status', 'label' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $status = strtolower((string) $status);
    [$statusLabel, $statusClass] = match ($status) {
        'paid', 'active' => [$label ?? 'Lunas', 'bg-emerald-50 text-emerald-700'],
        'unpaid', 'pending' => [$label ?? 'Menunggu pembayaran', 'bg-amber-50 text-amber-800'],
        'failed', 'deny', 'cancel' => [$label ?? 'Gagal', 'bg-red-50 text-red-700'],
        'expired', 'expire' => [$label ?? 'Kedaluwarsa', 'bg-slate-100 text-slate-600'],
        'scheduled' => [$label ?? 'Dijadwalkan', 'bg-admin-blue/10 text-admin-blue'],
        'overdue', 'terlambat' => [$label ?? 'Terlambat', 'bg-red-50 text-red-700'],
        'rejected', 'ditolak' => [$label ?? 'Ditolak', 'bg-red-50 text-red-700'],
        default => [$label ?? 'Belum diketahui', 'bg-slate-100 text-slate-600'],
    };
?>

<span <?php echo e($attributes->class(['inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold', $statusClass])); ?>>
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    <?php echo e($statusLabel); ?>

</span>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/status-badge.blade.php ENDPATH**/ ?>