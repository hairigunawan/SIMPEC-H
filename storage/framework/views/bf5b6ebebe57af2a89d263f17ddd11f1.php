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
            class="hidden size-9 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#D0F0C0] lg:grid"
            aria-label="Ciutkan sidebar"
            title="Ciutkan sidebar"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <path d="M9 4v16m6-11-2 2 2 2"/>
            </svg>
        </button>
    </div>

    <nav class="mt-4 min-h-0 flex-1 space-y-0.5 overflow-y-auto" aria-label="Menu utama">
        <?php if($isAdmin): ?>
            <a
                href="<?php echo e(route('admin.dashboard')); ?>"
                data-sidebar-link
                data-searchable="Dashboard"
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex min-h-10 items-center gap-3 rounded-admin-control px-3 text-sm transition',
                    'bg-[#D0F0C0] font-semibold text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.dashboard'),
                    'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.dashboard'),
                ]); ?>"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                    <path fill-rule="evenodd" d="M4.25 2A2.25 2.25 0 0 0 2 4.25v2.5A2.25 2.25 0 0 0 4.25 9h2.5A2.25 2.25 0 0 0 9 6.75v-2.5A2.25 2.25 0 0 0 6.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 2 13.25v2.5A2.25 2.25 0 0 0 4.25 18h2.5A2.25 2.25 0 0 0 9 15.75v-2.5A2.25 2.25 0 0 0 6.75 11h-2.5Zm9-9A2.25 2.25 0 0 0 11 4.25v2.5A2.25 2.25 0 0 0 13.25 9h2.5A2.25 2.25 0 0 0 18 6.75v-2.5A2.25 2.25 0 0 0 15.75 2h-2.5Zm0 9A2.25 2.25 0 0 0 11 13.25v2.5A2.25 2.25 0 0 0 13.25 18h2.5A2.25 2.25 0 0 0 18 15.75v-2.5A2.25 2.25 0 0 0 15.75 11h-2.5Z" clip-rule="evenodd" />
                </svg>
                <span data-sidebar-label>Dashboard</span>
            </a>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path d="m3.196 12.87-.825.483a.75.75 0 0 0 0 1.294l7.25 4.25a.75.75 0 0 0 .758 0l7.25-4.25a.75.75 0 0 0 0-1.294l-.825-.484-5.666 3.322a2.25 2.25 0 0 1-2.276 0L3.196 12.87Z" />
                        <path d="m3.196 8.87-.825.483a.75.75 0 0 0 0 1.294l7.25 4.25a.75.75 0 0 0 .758 0l7.25-4.25a.75.75 0 0 0 0-1.294l-.825-.484-5.666 3.322a2.25 2.25 0 0 1-2.276 0L3.196 8.87Z" />
                        <path d="M10.38 1.103a.75.75 0 0 0-.76 0l-7.25 4.25a.75.75 0 0 0 0 1.294l7.25 4.25a.75.75 0 0 0 .76 0l7.25-4.25a.75.75 0 0 0 0-1.294l-7.25-4.25Z" />
                    </svg>
                    <span data-sidebar-label class="flex-1">Master Data</span>
                    <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a href="<?php echo e(route('admin.accounts.index', ['group' => 'staff'])); ?>" data-sidebar-link data-searchable="Akun Staf" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.accounts.*') && request('group') === 'staff', 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! (request()->routeIs('admin.accounts.*') && request('group') === 'staff')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0m3-8a3 3 0 1 0-1-5.8M18 14a4 4 0 0 1 2.5 3.7"/></svg>
                        <span data-sidebar-label>Akun Staf</span>
                    </a>
                    <a href="<?php echo e(route('admin.accounts.index', ['group' => 'farmers'])); ?>" data-sidebar-link data-searchable="Data Petani" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.accounts.*') && request('group') === 'farmers', 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! (request()->routeIs('admin.accounts.*') && request('group') === 'farmers')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21v-8m0 0c-4.5 0-7-2.5-7-7 4.5 0 7 2.5 7 7Zm0-3c0-4.5 2.5-7 7-7 0 4.5-2.5 7-7 7Z"/></svg>
                        <span data-sidebar-label>Data Petani</span>
                    </a>
                    <a href="<?php echo e(route('admin.machines.index')); ?>" data-sidebar-link data-searchable="Data Alat" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.machines.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.machines.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16h18M5 16l1-7h8l2 7m-9-7V6h5v3m4 0 2-3h2l2 3"/><circle cx="8" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                        <span data-sidebar-label>Data Alat</span>
                    </a>
                    <a href="<?php echo e(route('admin.regions.index')); ?>" data-sidebar-link data-searchable="Wilayah Layanan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.regions.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.regions.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Z"/><path d="M9 3v15m6-12v15"/></svg>
                        <span data-sidebar-label>Wilayah Layanan</span>
                    </a>
                    <a href="<?php echo e(route('admin.tariffs.index')); ?>" data-sidebar-link data-searchable="Tarif Bagi Hasil" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.tariffs.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.tariffs.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18m5-14.5c0-1.4-1.8-2.5-5-2.5S7 5.1 7 6.5 8.8 9 12 9s5 1.1 5 2.5S15.2 14 12 14s-5 1.1-5 2.5S8.8 19 12 19s5-1.1 5-2.5"/></svg>
                        <span data-sidebar-label>Tarif &amp; Bagi Hasil</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path d="M1 4.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 2H3.25A2.25 2.25 0 0 0 1 4.25ZM1 7.25a3.733 3.733 0 0 1 2.25-.75h13.5c.844 0 1.623.279 2.25.75A2.25 2.25 0 0 0 16.75 5H3.25A2.25 2.25 0 0 0 1 7.25ZM7 8a1 1 0 0 1 1 1 2 2 0 1 0 4 0 1 1 0 0 1 1-1h3.75A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5A2.25 2.25 0 0 1 3.25 8H7Z" />
                    </svg>
                    <span data-sidebar-label class="flex-1">Transaksi</span>
                    <svg class="size-3 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a href="<?php echo e(route('admin.rentals.index')); ?>" data-sidebar-link data-searchable="Data Penyewaan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.rentals.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.rentals.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4m8-4v4M3 10h18"/></svg>
                        <span data-sidebar-label>Data Penyewaan</span>
                    </a>
                    <a href="<?php echo e(route('admin.payments.index')); ?>" data-sidebar-link data-searchable="Pembayaran" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.payments.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.payments.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h4"/></svg>
                        <span data-sidebar-label>Pembayaran</span>
                    </a>
                    <a href="<?php echo e(route('admin.reports.index')); ?>" data-sidebar-link data-searchable="Laporan" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex min-h-9 items-center gap-3 rounded-admin-control px-3 text-sm transition', 'bg-[#D0F0C0] font-medium text-admin-ink ring-1 ring-inset ring-[#D0F0C0]' => request()->routeIs('admin.reports.*'), 'text-slate-600 hover:bg-admin-page hover:text-admin-ink' => ! request()->routeIs('admin.reports.*')]); ?>">
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5m0 14h17M8 15l3-4 3 2 5-6"/></svg>
                        <span data-sidebar-label>Laporan</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-4">
                <summary class="flex min-h-9 cursor-pointer list-none items-center gap-3 rounded-admin-control px-3 text-[11px] font-semibold uppercase tracking-[0.12em] text-admin-muted transition hover:bg-admin-page hover:text-admin-ink">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd" d="M8.34 1.804A1 1 0 0 1 9.32 1h1.36a1 1 0 0 1 .98.804l.295 1.473c.497.144.971.342 1.416.587l1.25-.834a1 1 0 0 1 1.262.125l.962.962a1 1 0 0 1 .125 1.262l-.834 1.25c.245.445.443.919.587 1.416l1.473.294a1 1 0 0 1 .804.98v1.361a1 1 0 0 1-.804.98l-1.473.295a6.95 6.95 0 0 1-.587 1.416l.834 1.25a1 1 0 0 1-.125 1.262l-.962.962a1 1 0 0 1-1.262.125l-1.25-.834a6.953 6.953 0 0 1-1.416.587l-.294 1.473a1 1 0 0 1-.98.804H9.32a1 1 0 0 1-.98-.804l-.295-1.473a6.957 6.957 0 0 1-1.416-.587l-1.25.834a1 1 0 0 1-1.262-.125l-.962-.962a1 1 0 0 1-.125-1.262l.834-1.25a6.957 6.957 0 0 1-.587-1.416l-1.473-.294A1 1 0 0 1 1 10.68V9.32a1 1 0 0 1 .804-.98l1.473-.295c.144-.497.342-.971.587-1.416l-.834-1.25a1 1 0 0 1 .125-1.262l.962-.962A1 1 0 0 1 5.38 3.03l1.25.834a6.957 6.957 0 0 1 1.416-.587l.294-1.473ZM13 10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                    </svg>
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
            <a href="<?php echo e(route('supervisor.payments.index')); ?>" data-sidebar-link data-searchable="Verifikasi Pembayaran" class="flex min-h-10 items-center gap-3 rounded-admin-control bg-[#D0F0C0] px-3 text-sm font-semibold text-admin-ink ring-1 ring-inset ring-[#D0F0C0]">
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
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>