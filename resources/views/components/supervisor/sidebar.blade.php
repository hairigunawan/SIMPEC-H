@props(['user', 'pendingHarvestCount' => 0, 'pendingPaymentCount' => 0])

@php
    $initials = collect(preg_split('/\s+/', trim((string) $user->nama_lengkap)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PG';

    $groups = [
        'Operasional' => [
            ['Dashboard', 'supervisor.dashboard', 'M4 4h6v6H4V4Zm10 0h6v6h-6V4ZM4 14h6v6H4v-6Zm10 0h6v6h-6v-6Z', null],
            ['Pemanenan', 'supervisor.harvests.index', 'M12 3v18M5 8l7-5 7 5M7 21h10', $pendingHarvestCount > 0 ? ['count' => $pendingHarvestCount, 'class' => 'bg-admin-page text-admin-ink', 'label' => $pendingHarvestCount.' pengajuan menunggu'] : null],
            ['Jadwal', 'supervisor.harvests.schedule', 'M4 5h16v15H4V5Zm4-3v6m8-6v6M4 10h16', null],
        ],
        'Keuangan & Armada' => [
            ['Keuangan', 'supervisor.finance.index', 'M3 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2M3 7v9a2 2 0 0 0 2 2h14a2 2 0 0 1 2-2v-5H6m0 0V9', null],
            ['Verifikasi Pembayaran', 'supervisor.payments.index', 'M9 12l2 2 4-4m5 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z', $pendingPaymentCount > 0 ? ['count' => $pendingPaymentCount, 'class' => 'bg-admin-page text-admin-ink', 'label' => $pendingPaymentCount.' pembayaran menunggu verifikasi'] : null],
            ['Alat', 'supervisor.machines.index', 'M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m1 10a2 2 0 1 0 0 .01M16 13a2 2 0 1 0 0 .01', null],
            ['Staf Alat', 'supervisor.staff.index', 'M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 2a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM2 20v-2a5 5 0 0 1 10 0v2m2-3.1a4 4 0 0 1 6 3.1', null],
        ],
    ];
@endphp

<aside
    id="admin-sidebar"
    data-sidebar-panel
    class="fixed inset-y-0 left-0 z-50 flex w-[16.5rem] -translate-x-full flex-col border-r border-admin-line bg-admin-surface px-3 py-4 font-sidebar transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    aria-label="Navigasi pengawas"
>
    <div class="flex items-center justify-between gap-2 px-1 pb-5">
        <a href="{{ route('supervisor.dashboard') }}" data-sidebar-brand class="flex items-center gap-2.5 mr-4 rounded-admin-control py-1">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo SIMPEC-H" class="h-10 mr-3" />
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

    <nav class="mt-1 min-h-0 flex-1 space-y-5 overflow-y-auto" aria-label="Menu utama">
        @foreach ($groups as $groupLabel => $items)
            <div>
                <p data-sidebar-label class="px-3 pb-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-admin-muted/80">{{ $groupLabel }}</p>
                <div class="space-y-0.5">
                    @foreach ($items as [$label, $route, $icon, $badge])
                        <a
                            href="{{ route($route) }}"
                            data-sidebar-link
                            data-searchable="{{ $label }}"
                            @class(['side-nav-link', 'is-active' => request()->routeIs($route)])
                            @if (request()->routeIs($route)) aria-current="page" @endif
                        >
                            <svg class="size-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $icon }}"/>
                            </svg>
                            <span data-sidebar-label class="min-w-0 flex-1 truncate">{{ $label }}</span>
                            @if ($badge)
                                <span data-sidebar-label class="side-nav-badge {{ $badge['class'] }}" aria-label="{{ $badge['label'] }}">{{ $badge['count'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    @if ($user)
        <div class="mt-3 border-t border-admin-line pt-3">
            <form method="POST" action="{{ route('supervisor.logout') }}">
                @csrf
                <button
                    type="submit"
                    data-sidebar-profile
                    class="flex w-full items-center gap-2.5 rounded-admin-control px-1.5 py-1.5 text-left transition hover:bg-admin-page"
                >
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-admin-ink text-[11px] font-semibold text-white">
                        {{ $initials }}
                    </span>
                    <span data-sidebar-profile-details class="min-w-0 flex-1">
                        <span class="block truncate text-[13px] font-semibold text-admin-ink">{{ $user->nama_lengkap }}</span>
                        <span class="mt-0.5 block truncate text-[11px] font-normal text-admin-muted">{{ $user->email ?: 'Pengawas' }}</span>
                    </span>
                    <svg data-sidebar-profile-details class="size-4 shrink-0 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                    </svg>
                </button>
            </form>
        </div>
    @endif
</aside>
