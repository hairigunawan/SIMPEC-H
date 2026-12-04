<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'isAdmin',
    'year',
    'yearOptions',
    'periodLabel',
    'pendingCount' => 0,
]));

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

foreach (array_filter(([
    'isAdmin',
    'year',
    'yearOptions',
    'periodLabel',
    'pendingCount' => 0,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<header class="sticky top-0 z-30 border-b border-admin-line bg-white/95 backdrop-blur">
    <div class="flex min-h-[4.5rem] items-center justify-between gap-3 px-4 sm:px-6 xl:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                data-sidebar-toggle
                class="grid size-9 shrink-0 place-items-center rounded-admin-control border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue lg:hidden"
                aria-label="Buka navigasi"
                aria-expanded="false"
                aria-controls="admin-sidebar"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            <?php if($isAdmin): ?>
                <form id="filter-periode" method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="relative">
                    <label class="sr-only" for="admin-season-year">Periode tahun panen</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                    <select
                        id="admin-season-year"
                        name="year"
                        data-season-year
                        class="h-10 max-w-40 appearance-none rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-xs font-medium text-admin-ink outline-none transition hover:bg-admin-page focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10 sm:max-w-none sm:min-w-48"
                        aria-label="Pilih periode tahun panen"
                    >
                        <?php $__currentLoopData = $yearOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $optionYear): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($optionYear); ?>" <?php if($year === $optionYear): echo 'selected'; endif; ?>><?php echo e($optionYear); ?> · <?php echo e($optionYear === now()->year ? 'hingga hari ini' : 'tahun panen'); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </form>

                <a
                    href="<?php echo e(route('admin.payments.index', ['year' => $year, 'status' => \App\Models\Rental::PAYMENT_UNPAID])); ?>"
                    class="relative grid size-10 place-items-center rounded-admin-control border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink"
                    aria-label="<?php echo e($pendingCount > 0 ? $pendingCount.' pembayaran menunggu' : 'Pembayaran'); ?>"
                    title="Pembayaran menunggu"
                >
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg>
                    <?php if($pendingCount > 0): ?>
                        <span class="absolute right-2 top-2 size-2 rounded-full bg-admin-blue ring-2 ring-white" aria-hidden="true"></span>
                    <?php endif; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <?php if($isAdmin): ?>
        <p class="sr-only"><?php echo e($periodLabel); ?>. Rentang ini memakai tahun panen karena data musim khusus belum tersedia.</p>
    <?php endif; ?>
</header>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/topbar.blade.php ENDPATH**/ ?>