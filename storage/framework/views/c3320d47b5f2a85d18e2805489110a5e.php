<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'user',
    'pendingCount' => 0,
    'pendingHarvestCount' => 0,
    'currentLabel' => 'Ringkasan',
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
    'user',
    'pendingCount' => 0,
    'pendingHarvestCount' => 0,
    'currentLabel' => 'Ringkasan',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $initials = collect(preg_split('/\s+/', trim((string) $user->nama_lengkap)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PG';
    $searchIcon = '<svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-sup-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>';
?>

<header class="sticky top-0 z-30 border-b border-sup-line bg-sup-page/90 backdrop-blur">
    <div class="flex min-h-16 items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-2.5">
            <button
                type="button"
                data-sidebar-toggle
                class="grid size-10 shrink-0 place-items-center rounded-sup-control border border-sup-line bg-sup-surface text-sup-muted transition hover:border-sup-ink/25 hover:text-sup-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary lg:hidden"
                aria-label="Buka navigasi"
                aria-expanded="false"
                aria-controls="admin-sidebar"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <nav class="hidden min-w-0 items-center gap-2 whitespace-nowrap text-xs text-sup-muted md:flex" aria-label="Breadcrumb">
                <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="transition hover:text-sup-ink">Panel</a>
                <span class="text-sup-line" aria-hidden="true">/</span>
                <span>Pengawas</span>
                <span class="text-sup-line" aria-hidden="true">/</span>
                <span class="truncate font-semibold text-sup-ink" aria-current="page"><?php echo e($currentLabel); ?></span>
            </nav>

            <a href="<?php echo e(route('supervisor.dashboard')); ?>" class="truncate text-sm font-bold tracking-tight text-sup-ink md:hidden">SIMPEC-H</a>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <form method="GET" action="<?php echo e(route('supervisor.dashboard')); ?>" class="relative hidden md:block">
                <label class="sr-only" for="supervisor-search">Cari petani atau tagihan</label>
                <?php echo $searchIcon; ?>

                <input id="supervisor-search" type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari petani atau tagihan…" class="h-10 w-52 rounded-full border border-sup-line bg-sup-surface pl-10 pr-4 text-xs text-sup-ink outline-none transition placeholder:text-sup-muted hover:border-sup-ink/25 focus:border-sup-primary focus:ring-2 focus:ring-sup-primary/15 xl:w-64">
            </form>

            <?php if($pendingHarvestCount > 0): ?>
                <a
                    href="<?php echo e(route('supervisor.harvests.index', ['status' => 'pending'])); ?>"
                    class="hidden h-10 items-center gap-1.5 rounded-full bg-sup-gold-soft px-3 text-xs font-semibold text-sup-gold transition hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary sm:inline-flex"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4l3 2"/><circle cx="12" cy="12" r="9"/></svg>
                    <span class="hidden xl:inline"><?php echo e($pendingHarvestCount); ?> pengajuan menunggu</span>
                    <span class="xl:hidden"><?php echo e($pendingHarvestCount); ?> menunggu</span>
                </a>
            <?php endif; ?>

            <a
                href="<?php echo e(route('supervisor.payments.index')); ?>"
                class="relative grid size-10 place-items-center rounded-full border border-sup-line bg-sup-surface text-sup-muted transition hover:border-sup-ink/25 hover:text-sup-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary"
                aria-label="<?php echo e($pendingCount > 0 ? $pendingCount.' pembayaran menunggu verifikasi' : 'Verifikasi pembayaran'); ?>"
                title="Verifikasi pembayaran"
            >
                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                <?php if($pendingCount > 0): ?>
                    <span class="absolute -right-1 -top-1 grid min-w-5 place-items-center rounded-full bg-red-600 px-1 py-0.5 text-[10px] font-bold leading-3 text-white ring-2 ring-sup-page tabular-nums" aria-hidden="true"><?php echo e($pendingCount > 99 ? '99+' : $pendingCount); ?></span>
                <?php endif; ?>
            </a>

            <span class="ml-1 hidden size-10 place-items-center rounded-full bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover lg:grid" title="<?php echo e($user->nama_lengkap); ?>" aria-hidden="true">
                <?php echo e($initials); ?>

            </span>
        </div>
    </div>

    <form method="GET" action="<?php echo e(route('supervisor.dashboard')); ?>" class="relative px-4 pb-3 md:hidden">
        <label class="sr-only" for="supervisor-search-mobile">Cari petani atau tagihan</label>
        <?php echo $searchIcon; ?>

        <input id="supervisor-search-mobile" type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari petani atau tagihan…" class="h-10 w-full rounded-full border border-sup-line bg-sup-surface pl-10 pr-4 text-xs text-sup-ink outline-none transition placeholder:text-sup-muted focus:border-sup-primary focus:ring-2 focus:ring-sup-primary/15">
    </form>
</header>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/supervisor/topbar.blade.php ENDPATH**/ ?>