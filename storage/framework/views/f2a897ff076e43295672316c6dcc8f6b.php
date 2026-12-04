<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user', 'isAdmin']));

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

foreach (array_filter((['user', 'isAdmin']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<aside
    id="admin-sidebar"
    data-sidebar-panel
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-admin-line bg-admin-surface px-3 py-4 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    aria-label="Navigasi SIMPEC-H"
>
    <div class="flex items-center justify-between gap-2 border-b border-admin-line px-1 pb-4">
        <a
            href="<?php echo e($isAdmin ? route('admin.dashboard') : route('supervisor.payments.index')); ?>"
            data-sidebar-brand
            class="flex min-w-0 items-center gap-3 rounded-admin-control px-2 py-1"
        >
            <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="" class="h-9 w-auto shrink-0">
        </a>
        <button
            type="button"
            data-sidebar-collapse
            class="hidden size-9 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue lg:grid"
            aria-label="Ciutkan sidebar"
            title="Ciutkan sidebar"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <path d="M9 4v16m6-11-2 2 2 2"/>
            </svg>
        </button>
    </div>

    <div class="mt-5">
        <div class="flex items-center justify-between gap-2 px-2">
            <p data-sidebar-search-title class="text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted">Navigasi</p>
            <kbd data-sidebar-shortcut class="rounded border border-admin-line px-1.5 py-0.5 text-[10px] text-admin-muted">Ctrl K</kbd>
        </div>
        <label data-sidebar-search class="mt-2 flex min-h-10 items-center gap-2 rounded-admin-control border border-admin-line bg-admin-page px-3 text-admin-muted focus-within:border-admin-blue focus-within:ring-2 focus-within:ring-admin-blue/10">
            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-4-4"/>
            </svg>
            <input
                type="search"
                data-sidebar-nav-search
                class="min-w-0 w-full border-0 bg-transparent p-0 text-xs text-admin-ink outline-none placeholder:text-admin-muted focus:ring-0"
                placeholder="Cari menu..."
                aria-label="Cari menu sidebar"
            >
        </label>
    </div>

    <nav class="mt-4 min-h-0 flex-1 space-y-0.5 overflow-y-auto" aria-label="Menu utama">
        <?php if($isAdmin): ?>
            <a
                href="<?php echo e(route('admin.dashboard')); ?>"
                data-sidebar-link
                data-searchable="Dashboard"
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex min-h-10 items-center gap-3 rounded-admin-control px-3 text-sm transition',
                    'bg-admin-blue/10 font-semibold text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.dashboard'),
                    'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.dashboard'),
                ]); ?>"
            >
                <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                    <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                    <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                    <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                </svg>
                <span data-sidebar-label>Dashboard</span>
            </a>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg class="size-[18px] shrink-0 text-admin-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20h16M6 17V7l6-3 6 3v10M9 10h.01M15 10h.01M9 13h.01M15 13h.01M10 17v-2h4v2"/>
                    </svg>
                    <span data-sidebar-label class="flex-1">Master Data</span>
                    <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a href="<?php echo e(route('admin.accounts.index', ['group' => 'staff'])); ?>" data-sidebar-link data-searchable="Akun Staf" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.accounts.*') && request('group') === 'staff', 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! (request()->routeIs('admin.accounts.*') && request('group') === 'staff')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0m3-8a3 3 0 1 0-1-5.8M18 14a4 4 0 0 1 2.5 3.7"/></svg>
                        <span data-sidebar-label>Akun Staf</span>
                    </a>
                    <a href="<?php echo e(route('admin.accounts.index', ['group' => 'farmers'])); ?>" data-sidebar-link data-searchable="Data Petani" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.accounts.*') && request('group') === 'farmers', 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! (request()->routeIs('admin.accounts.*') && request('group') === 'farmers')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21v-8m0 0c-4.5 0-7-2.5-7-7 4.5 0 7 2.5 7 7Zm0-3c0-4.5 2.5-7 7-7 0 4.5-2.5 7-7 7Z"/></svg>
                        <span data-sidebar-label>Data Petani</span>
                    </a>
                    <a href="<?php echo e(route('admin.machines.index')); ?>" data-sidebar-link data-searchable="Data Alat" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.machines.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.machines.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3m4 0 2-3h2l2 3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                        <span data-sidebar-label>Data Alat</span>
                    </a>
                    <a href="<?php echo e(route('admin.regions.index')); ?>" data-sidebar-link data-searchable="Wilayah Layanan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.regions.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.regions.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg>
                        <span data-sidebar-label>Wilayah Layanan</span>
                    </a>
                    <a href="<?php echo e(route('admin.tariffs.index')); ?>" data-sidebar-link data-searchable="Tarif Bagi Hasil" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.tariffs.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.tariffs.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18m5-14.5c0-1.4-1.8-2.5-5-2.5S7 5.1 7 6.5 8.8 9 12 9s5 1.1 5 2.5S15.2 14 12 14s-5 1.1-5 2.5S8.8 19 12 19s5-1.1 5-2.5"/></svg>
                        <span data-sidebar-label>Tarif &amp; Bagi Hasil</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg class="size-[18px] shrink-0 text-admin-cyan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h18v13H3zM7 7V4h10v3m-14 5h18m-12 0v3h6v-3"/></svg>
                    <span data-sidebar-label class="flex-1">Transaksi</span>
                    <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a href="<?php echo e(route('admin.rentals.index')); ?>" data-sidebar-link data-searchable="Data Penyewaan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.rentals.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.rentals.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4m8-4v4M3 10h18"/></svg>
                        <span data-sidebar-label>Data Penyewaan</span>
                    </a>
                    <a href="<?php echo e(route('admin.payments.index')); ?>" data-sidebar-link data-searchable="Pembayaran" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.payments.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.payments.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h4"/></svg>
                        <span data-sidebar-label>Pembayaran</span>
                    </a>
                    <a href="<?php echo e(route('admin.reports.index')); ?>" data-sidebar-link data-searchable="Laporan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-admin-blue/10 font-medium text-admin-blue ring-1 ring-inset ring-admin-blue/15' => request()->routeIs('admin.reports.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.reports.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5m0 14h17M8 15l3-4 3 2 5-6"/></svg>
                        <span data-sidebar-label>Laporan</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg class="size-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64"/><circle cx="12" cy="12" r="4"/></svg>
                    <span data-sidebar-label class="flex-1">Sistem</span>
                    <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <?php $__currentLoopData = ['Log WhatsApp', 'Pengaturan Integrasi', 'Log Aktivitas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $systemMenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span data-sidebar-link data-searchable="<?php echo e($systemMenu); ?>" aria-disabled="true" class="flex min-h-9 items-center justify-between gap-2 rounded-admin-control px-3 text-sm text-slate-400">
                            <span class="flex items-center gap-3">
                                <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>
                                <span data-sidebar-label><?php echo e($systemMenu); ?></span>
                            </span>
                            <span data-sidebar-label class="text-[10px]">Segera</span>
                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </details>
        <?php else: ?>
            <a href="<?php echo e(route('supervisor.payments.index')); ?>" data-sidebar-link data-searchable="Verifikasi Pembayaran" class="flex min-h-10 items-center gap-3 rounded-admin-control bg-admin-blue/10 px-3 text-sm font-semibold text-admin-blue ring-1 ring-inset ring-admin-blue/15">
                <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h4"/></svg>
                <span data-sidebar-label>Verifikasi Pembayaran</span>
            </a>
        <?php endif; ?>
    </nav>

    <div data-sidebar-profile class="mt-4 flex items-center gap-3 border-t border-admin-line pt-4">
        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-slate-100 text-xs font-semibold text-slate-700" aria-hidden="true"><?php echo e($isAdmin ? 'AS' : 'PG'); ?></span>
        <div data-sidebar-profile-details class="min-w-0 flex-1">
            <p class="truncate text-xs font-semibold text-admin-ink"><?php echo e($user->nama_lengkap); ?></p>
            <p class="mt-1 truncate text-[11px] text-admin-muted"><?php echo e($isAdmin ? ($user->email ?: 'Admin Sistem') : 'Pengawas'); ?></p>
        </div>
        <form method="POST" action="<?php echo e($isAdmin ? route('admin.logout') : route('supervisor.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="grid size-8 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink" aria-label="Keluar">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                <span data-sidebar-logout-label class="sr-only">Keluar</span>
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\Users\User\SIMPEC-H\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>