@props([
    'items' => [],
    'ctaLabel' => 'Catat Karung',
    'ctaIcon' => 'add',
    'ctaHref' => null,
    'ctaDialog' => null,
    'userName' => 'Pengawas',
    'userRole' => 'Pengawas',
    'logoutAction' => null,
])

@php
    $initials = collect(preg_split('/\s+/', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PG';
@endphp

{{-- Scrim mobile (< 840px) --}}
<div
    x-data
    x-show="$store.sidebar.mobileOpen"
    x-cloak
    x-transition.opacity.duration.200ms
    @click="$store.sidebar.closeMobile()"
    @keydown.escape.window="$store.sidebar.closeMobile()"
    class="fixed inset-0 z-50 bg-m3-scrim min-[840px]:hidden"
    aria-hidden="true"
></div>

{{-- Navigation Drawer / Rail --}}
<aside
    x-data
    :class="[
        $store.sidebar.mobileOpen ? 'translate-x-0' : '-translate-x-full min-[840px]:translate-x-0',
        $store.sidebar.collapsed ? 'xl:w-[80px]' : 'xl:w-[256px]',
    ]"
    class="m3-transition fixed inset-y-0 left-0 z-50 flex w-[256px] shrink-0 flex-col border-r border-side-line bg-white px-3 py-4 font-sidebar min-[840px]:sticky min-[840px]:top-0 min-[840px]:h-screen min-[840px]:w-[256px]"
    aria-label="Navigasi utama"
>
    <div
        :class="$store.sidebar.collapsed ? 'xl:justify-center' : ''"
        class="flex items-center justify-between gap-2 pb-4"
    >
        <a
            href="{{ route('supervisor.dashboard') }}"
            :class="$store.sidebar.collapsed ? 'xl:hidden' : ''"
            class="flex min-w-0 items-center gap-2.5 rounded-lg px-1 py-1"
            @click="$store.sidebar.closeMobile()"
        >
            <span class="grid size-8 shrink-0 place-items-center text-side-ink">
                <span class="material-symbols-rounded text-[22px]!" aria-hidden="true">eco</span>
            </span>
            ><img src="../public/images/logo2.png" alt="Logo SIMPEC-H" class="h-6 w-auto" />
        </a>
        <div class="min-[840px]:hidden">
            <x-icon-button icon="close" label="Tutup menu" @click="$store.sidebar.closeMobile()" />
        </div>
        <div class="hidden xl:inline-flex">
            <button
                type="button"
                @click="$store.sidebar.toggleCollapse()"
                class="m3-transition m3-focus-ring inline-flex size-7 items-center justify-center rounded-md border border-side-line text-side-soft hover:bg-side-hover hover:text-side-ink"
                :aria-label="$store.sidebar.collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'"
                :title="$store.sidebar.collapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'"
            >
                <span class="material-symbols-rounded text-[16px]!" aria-hidden="true">chevron_left</span>
            </button>
        </div>
    </div>

    {{-- Quick action ("Catat Karung") --}}
    <div class="mb-2 px-1">
        @if ($ctaDialog)
            <button
                type="button"
                @click="$store.sidebar.closeMobile(); $dispatch('open-dialog', { name: @js($ctaDialog) })"
                :class="$store.sidebar.collapsed ? 'xl:justify-center xl:px-0' : ''"
                class="side-nav-link w-full border border-side-line bg-white cursor-pointer"
                title="{{ $ctaLabel }}"
            >
                <span class="material-symbols-rounded text-[20px]!" aria-hidden="true">{{ $ctaIcon }}</span>
                <span :class="$store.sidebar.collapsed ? 'xl:hidden' : 'xl:inline'" class="truncate">{{ $ctaLabel }}</span>
            </button>
        @else
            <a
                href="{{ $ctaHref ?? '#' }}"
                @click="$store.sidebar.closeMobile()"
                :class="$store.sidebar.collapsed ? 'xl:justify-center xl:px-0' : ''"
                class="side-nav-link border border-side-line bg-white"
                title="{{ $ctaLabel }}"
            >
                <span class="material-symbols-rounded text-[20px]!" aria-hidden="true">{{ $ctaIcon }}</span>
                <span :class="$store.sidebar.collapsed ? 'xl:hidden' : 'xl:inline'" class="truncate">{{ $ctaLabel }}</span>
            </a>
        @endif
    </div>

    {{-- Menu Items --}}
    <nav class="flex-1 space-y-1 overflow-y-auto" aria-label="Menu panel">
        @foreach ($items as $item)
            @php
                $isActive = (bool) ($item['active'] ?? false);
                $badge = (int) ($item['badge'] ?? 0);
            @endphp

            <a
                href="{{ $item['href'] }}"
                @click="$store.sidebar.closeMobile()"
                @if ($isActive) aria-current="page" @endif
                :class="$store.sidebar.collapsed ? 'xl:justify-center xl:px-0' : ''"
                class="side-nav-link {{ $isActive ? 'is-active' : '' }}"
            >
                <span class="relative inline-flex shrink-0 items-center justify-center">
                    <span class="material-symbols-rounded text-[20px]!" aria-hidden="true">{{ $item['icon'] }}</span>
                    @if ($badge > 0)
                        <span
                            :class="$store.sidebar.collapsed ? 'xl:inline-flex' : 'xl:hidden'"
                            class="absolute -top-1 -right-1 hidden size-2 rounded-full bg-m3-danger ring-2 ring-white"
                            aria-hidden="true"
                        ></span>
                    @endif
                </span>

                <span
                    :class="$store.sidebar.collapsed ? 'xl:hidden' : ''"
                    class="flex-1 truncate"
                >
                    {{ $item['label'] }}
                </span>

                @if ($badge > 0)
                    <span
                        :class="$store.sidebar.collapsed ? 'xl:hidden' : ''"
                        class="side-nav-badge"
                    >
                        {{ $badge }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    @if ($logoutAction)
        <div class="mt-3 border-t border-side-line pt-3">
            <form method="POST" action="{{ $logoutAction }}">
                @csrf
                <button
                    type="submit"
                    :class="$store.sidebar.collapsed ? 'xl:justify-center' : ''"
                    class="m3-transition m3-focus-ring flex w-full items-center gap-3 rounded-xl border border-side-line bg-white p-2 text-left hover:bg-side-hover"
                >
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-side-active text-xs font-semibold text-side-ink">{{ $initials }}</span>
                    <span
                        :class="$store.sidebar.collapsed ? 'xl:hidden' : 'xl:flex-1'"
                        class="min-w-0 flex-1"
                    >
                        <span class="block truncate text-[13px] font-semibold text-side-ink">{{ $userName }}</span>
                        <span class="mt-0.5 block truncate text-[11px] font-normal text-side-ink">{{ $userRole }}</span>
                    </span>
                    <span
                        :class="$store.sidebar.collapsed ? 'xl:hidden!' : 'xl:inline-flex'"
                        class="material-symbols-rounded text-[18px]! text-side-soft"
                        aria-hidden="true"
                    >logout</span>
                </button>
            </form>
        </div>
    @endif
</aside>
