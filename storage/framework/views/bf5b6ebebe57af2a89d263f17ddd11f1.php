<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['user', 'isAdmin', 'pendingHarvestCount' => 0]));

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

foreach (array_filter((['user', 'isAdmin', 'pendingHarvestCount' => 0]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $initials = mb_strtoupper(mb_substr($user->nama_lengkap, 0, 1)) ?: 'AD';
?>

<aside
    id="admin-sidebar"
    data-sidebar-panel
    class="fixed inset-y-0 left-0 z-50 flex w-[16.5rem] -translate-x-full flex-col border-r border-admin-line bg-admin-surface px-3 py-4 font-sidebar transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    aria-label="Navigasi SIMPEC-H"
>
    <div class="flex items-center justify-between gap-2 px-1 pb-5">
        <a
            href="<?php echo e($isAdmin ? route('admin.dashboard') : route('supervisor.dashboard')); ?>"
            data-sidebar-brand
            class="flex items-center gap-2.5 mr-4 rounded-admin-control py-1"
        >
            <img src="../images/logo2.png" alt="Logo SIMPEC-H" class="h-10 mr-3" />
        </a>
        <button
            type="button"
            data-sidebar-collapse
            class="hidden size-8 shrink-0 place-items-center rounded-full border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue lg:grid"
            aria-label="Ciutkan sidebar"
            title="Ciutkan sidebar"
        >
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m11 17-5-5 5-5M18 17l-5-5 5-5"/>
            </svg>
        </button>
    </div>

    <nav class="mt-1 min-h-0 flex-1 space-y-1 overflow-y-auto" aria-label="Menu utama">
        <?php if($isAdmin): ?>
            <a
                href="<?php echo e(route('admin.dashboard')); ?>"
                data-sidebar-link
                data-searchable="Dashboard"
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'side-nav-link',
                    'is-active' => request()->routeIs('admin.dashboard'),
                ]); ?>"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 26 26" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
                <span data-sidebar-label class="truncate">Dashboard</span>
            </a>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 26 26" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6.878V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 0 0 4.5 9v.878m13.5-3A2.25 2.25 0 0 1 19.5 9v.878m0 0a2.246 2.246 0 0 0-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0 1 21 12v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6c0-.98.626-1.813 1.5-2.122" />
                    </svg>
                    <span data-sidebar-label class="flex-1 truncate">Master Data</span>
                    <svg class="size-3.5 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a
                        href="<?php echo e(route('admin.accounts.index', ['group' => 'staff'])); ?>"
                        data-sidebar-link
                        data-searchable="Akun Staf"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.accounts.*') && request('group') === 'staff',
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Akun Staf</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.accounts.index', ['group' => 'farmers'])); ?>"
                        data-sidebar-link
                        data-searchable="Data Petani"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.accounts.*') && request('group') === 'farmers',
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <circle cx="8" cy="11" r="2"/>
                            <path d="M14 10h4M14 14h4M4.5 17c.8-1.3 2-2 3.5-2s2.7.7 3.5 2"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Data Petani</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.machines.index')); ?>"
                        data-sidebar-link
                        data-searchable="Data Alat"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.machines.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m4 0 2-3h2l2 3"/>
                            <circle cx="8" cy="19" r="1.5"/>
                            <circle cx="17" cy="19" r="1.5"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Data Alat</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.regions.index')); ?>"
                        data-sidebar-link
                        data-searchable="Wilayah Layanan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.regions.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18 3 21V6l6-3 6 3 6-3v15l-6 3-6-3Z"/>
                            <path d="M9 3v15M15 6v15"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Wilayah Layanan</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.tariffs.index')); ?>"
                        data-sidebar-link
                        data-searchable="Tarif Bagi Hasil"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.tariffs.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="6" width="20" height="12" rx="2"/>
                            <circle cx="12" cy="12" r="2.5"/>
                            <path d="M6 12h.01M18 12h.01"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Tarif</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 26 26" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                    </svg>
                    <span data-sidebar-label class="flex-1 truncate">Transaksi</span>
                    <svg class="size-3.5 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a
                        href="<?php echo e(route('admin.rentals.index')); ?>"
                        data-sidebar-link
                        data-searchable="Data Penyewaan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.rentals.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Data Penyewaan</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.payments.index')); ?>"
                        data-sidebar-link
                        data-searchable="Pembayaran"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.payments.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <path d="M2 10h20"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Pembayaran</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.reports.index')); ?>"
                        data-sidebar-link
                        data-searchable="Laporan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.reports.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Laporan</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 26 26" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                    </svg>
                    <span data-sidebar-label class="flex-1 truncate">Sistem</span>
                    <svg class="size-3.5 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a
                        href="<?php echo e(route('admin.activity-logs.index')); ?>"
                        data-sidebar-link
                        data-searchable="Log Aktivitas"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.activity-logs.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 8v4l3 2"/>
                            <path d="M3.05 11a9 9 0 1 1 .5 4"/>
                            <path d="M3 4v4h4"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Log Aktivitas</span>
                    </a>
                    <?php $__currentLoopData = ['Log WhatsApp', 'Pengaturan Integrasi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $systemMenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span data-sidebar-link data-searchable="<?php echo e($systemMenu); ?>" aria-disabled="true" class="side-nav-link side-nav-sub is-disabled">
                            <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4m0 4h.01"/>
                            </svg>
                            <span data-sidebar-label class="truncate"><?php echo e($systemMenu); ?></span>
                            <span data-sidebar-label class="side-nav-badge text-[10px]">Segera</span>
                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </details>
        <?php else: ?>
            <?php $__currentLoopData = [
                'dashboard' => ['Dashboard', 'supervisor.dashboard', 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z'],
                'harvests.index' => ['Pemanenan', 'supervisor.harvests.index', 'M12 3v18M5 8l7-5 7 5M4 21h16'],
                'harvests.schedule' => ['Jadwal', 'supervisor.harvests.schedule', 'M4 5h16v15H4V5Zm4-3v6m8-6v6M4 10h16'],
                'finance.index' => ['Keuangan', 'supervisor.finance.index', 'M3 6h18v12H3V6Zm0 4h18M7 14h3'],
                'machines.index' => ['Alat', 'supervisor.machines.index', 'M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3'],
                'staff.index' => ['Staf Alat', 'supervisor.staff.index', 'M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 2a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM3 20v-2a5 5 0 0 1 10 0v2m1-3a4 4 0 0 1 7 3'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a
                    href="<?php echo e(route($menu[1])); ?>"
                    data-sidebar-link
                    data-searchable="<?php echo e($menu[0]); ?>"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'side-nav-link',
                        'is-active' => request()->routeIs($menu[1]),
                    ]); ?>"
                >
                    <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="<?php echo e($menu[2]); ?>"/>
                    </svg>
                    <span data-sidebar-label class="truncate"><?php echo e($menu[0]); ?></span>
                    <?php if($key === 'harvests.index' && $pendingHarvestCount > 0): ?>
                        <span data-sidebar-label class="side-nav-badge" aria-label="<?php echo e($pendingHarvestCount); ?> pengajuan menunggu"><?php echo e($pendingHarvestCount); ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </nav>

    <?php if($user): ?>
        <div class="mt-3 border-t border-admin-line pt-3">
            <form method="POST" action="<?php echo e($isAdmin ? route('admin.logout') : route('supervisor.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button
                    type="submit"
                    data-sidebar-profile
                    class="flex w-full items-center gap-2.5 rounded-admin-control px-1.5 py-1.5 text-left transition hover:bg-admin-page"
                >
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-admin-ink text-[11px] font-semibold text-white">
                        <?php echo e($initials); ?>

                    </span>
                    <span data-sidebar-profile-details class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-semibold text-admin-ink"><?php echo e($user->nama_lengkap); ?></span>
                        <span class="mt-0.5 block truncate text-[11px] font-normal text-admin-muted"><?php echo e($isAdmin ? ($user->email ?: 'Admin Sistem') : 'Pengawas'); ?></span>
                    </span>
                    <svg data-sidebar-profile-details class="size-4 shrink-0 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                    </svg>
                </button>
            </form>
        </div>
    <?php endif; ?>

</aside>
<?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>