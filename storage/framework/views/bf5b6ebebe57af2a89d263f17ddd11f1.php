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
            <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="Logo SIMPEC-H" class="h-10 mr-3" />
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 27 27" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                        </svg>
                        <span data-sidebar-label class="truncate">Data Alat</span>
                    </a>
                    <a
                        href="<?php echo e(route('admin.regions.index')); ?>"
                        data-sidebar-link
                        data-searchable="Sebaran Lahan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('admin.regions.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18 3 21V6l6-3 6 3 6-3v15l-6 3-6-3Z"/>
                            <path d="M9 3v15M15 6v15"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Sebaran Lahan</span>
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V13.5Zm0 2.25h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V18Zm2.498-6.75h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V13.5Zm0 2.25h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V18Zm2.504-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5Zm0 2.25h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V18Zm2.498-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5ZM8.25 6h7.5v2.25h-7.5V6ZM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" />
                        </svg>
                        <span data-sidebar-label class="truncate">Tarif</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 29 29" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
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
            <a
                href="<?php echo e(route('supervisor.dashboard')); ?>"
                data-sidebar-link
                data-searchable="Dashboard"
                class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'side-nav-link',
                    'is-active' => request()->routeIs('supervisor.dashboard'),
                ]); ?>"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 26 26" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
                <span data-sidebar-label class="truncate">Dashboard</span>
            </a>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    <span data-sidebar-label class="flex-1 truncate">Operasional</span>
                    <svg class="size-3.5 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a
                        href="<?php echo e(route('supervisor.regions.index')); ?>"
                        data-sidebar-link
                        data-searchable="Sebaran Lahan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.regions.*'),
                        ]); ?>"
                    >
                        <svg class="size-[17px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18 3 21V6l6-3 6 3 6-3v15l-6 3-6-3Z"/>
                            <path d="M9 3v15M15 6v15"/>
                        </svg>
                        <span data-sidebar-label class="truncate">Sebaran Lahan</span>
                    </a>
                    <a
                        href="<?php echo e(route('supervisor.harvests.index')); ?>"
                        data-sidebar-link
                        data-searchable="Pemanenan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.harvests.index'),
                        ]); ?>"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                        </svg>
                        <span data-sidebar-label class="truncate">Pemanenan</span>
                        <?php if($pendingHarvestCount > 0): ?>
                            <span data-sidebar-label class="side-nav-badge" aria-label="<?php echo e($pendingHarvestCount); ?> pengajuan menunggu"><?php echo e($pendingHarvestCount); ?></span>
                        <?php endif; ?>
                    </a>
                    <a
                        href="<?php echo e(route('supervisor.harvests.schedule')); ?>"
                        data-sidebar-link
                        data-searchable="Jadwal"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.harvests.schedule'),
                        ]); ?>"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <span data-sidebar-label class="truncate">Jadwal</span>
                    </a>
                </div>
            </details>

            <details data-sidebar-group open class="group pt-5">
                <summary class="side-nav-group list-none">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                    <span data-sidebar-label class="flex-1 truncate">Keuangan &amp; Armada</span>
                    <svg class="size-3.5 shrink-0 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </summary>
                <div class="ml-3 mt-1 space-y-0.5 border-l border-admin-line pl-3">
                    <a
                        href="<?php echo e(route('supervisor.finance.index')); ?>"
                        data-sidebar-link
                        data-searchable="Keuangan"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.finance.*'),
                        ]); ?>"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 29 29" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                        </svg>
                        <span data-sidebar-label class="truncate">Keuangan</span>
                    </a>
                    <a
                        href="<?php echo e(route('supervisor.machines.index')); ?>"
                        data-sidebar-link
                        data-searchable="Alat"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.machines.*'),
                        ]); ?>"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 0 0 5.304 0l6.401-6.402M6.75 21A3.75 3.75 0 0 1 3 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 0 0 3.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008Z" />
                        </svg>
                        <span data-sidebar-label class="truncate">Alat</span>
                    </a>
                    <a
                        href="<?php echo e(route('supervisor.staff.index')); ?>"
                        data-sidebar-link
                        data-searchable="Staf Alat"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'side-nav-link side-nav-sub',
                            'is-active' => request()->routeIs('supervisor.staff.*'),
                        ]); ?>"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 28 28" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                        <span data-sidebar-label class="truncate">Staf Alat</span>
                    </a>
                </div>
            </details>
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