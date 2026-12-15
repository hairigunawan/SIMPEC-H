@props([
    'userName' => 'Pengguna',
    'userRole' => 'Pengawas',
    'logoutAction' => '#',
    'searchAction' => '#',
    'searchQuery' => '',
    'searchName' => 'q',
    'searchResults' => [], // [['type' => 'Petani'|'Tagihan', 'title' => '...', 'subtitle' => '...', 'href' => '...']]
    'notifications' => [], // [['title' => '...', 'time' => '...', 'href' => '...']]
    'unreadCount' => 0,
])

@php
    $initials = collect(preg_split('/\s+/', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PG';
@endphp

<header class="flex h-16 shrink-0 items-center justify-between gap-3 bg-m3-bg px-3 sm:px-4">
    {{-- Kiri: tombol menu + SIMPEC-H --}}
    <div class="flex shrink-0 items-center gap-2">
        {{-- Mobile drawer trigger (< 840px) --}}
        <div class="min-[840px]:hidden">
            <x-icon-button
                icon="menu"
                label="Buka menu navigasi"
                @click="$store.sidebar.openMobile()"
            />
        </div>

        {{-- Desktop collapse/expand rail trigger (>= 1280px) --}}
        <div class="hidden xl:inline-flex">
            <x-icon-button
                icon="menu"
                label="Ciutkan atau lebarkan menu"
                @click="$store.sidebar.toggleCollapse()"
            />
        </div>

        <span class="px-1 text-xl font-medium tracking-tight text-m3-on-surface select-none">SIMPEC-H</span>
    </div>

    {{-- Tengah: Search bar pil (maks 720px, tinggi 48px, latar #E9EEF6) --}}
    <div
        x-data="{
            focused: false,
            query: @js($searchQuery),
            results: @js($searchResults),
            get filtered() {
                const q = this.query.trim().toLowerCase();
                if (!q) return this.results.slice(0, 5);
                return this.results.filter(r =>
                    (r.title && r.title.toLowerCase().includes(q)) ||
                    (r.subtitle && r.subtitle.toLowerCase().includes(q))
                ).slice(0, 6);
            }
        }"
        @click.outside="focused = false"
        class="relative hidden max-w-[720px] flex-1 sm:block"
    >
        <form action="{{ $searchAction }}" method="GET" role="search">
            <div
                :class="focused ? 'bg-m3-surface shadow-m3-2' : 'bg-m3-surface-hover'"
                class="m3-transition flex h-12 w-full items-center gap-3 rounded-full px-4"
            >
                <span class="material-symbols-rounded text-[20px] text-m3-on-surface-variant" aria-hidden="true">search</span>
                <input
                    type="search"
                    name="{{ $searchName }}"
                    x-model="query"
                    @focus="focused = true"
                    @keydown.escape="focused = false"
                    placeholder="Cari petani atau tagihan"
                    aria-label="Cari petani atau tagihan"
                    autocomplete="off"
                    class="w-full bg-transparent text-sm text-m3-on-surface placeholder:text-m3-on-surface-variant focus:outline-none"
                />
                <button
                    x-show="query.length > 0"
                    x-cloak
                    type="button"
                    @click="query = ''"
                    aria-label="Hapus pencarian"
                    class="inline-flex size-8 items-center justify-center rounded-full text-m3-on-surface-variant hover:bg-m3-surface-hover cursor-pointer"
                >
                    <span class="material-symbols-rounded text-[18px]" aria-hidden="true">close</span>
                </button>
            </div>
        </form>

        {{-- Panel hasil pencarian --}}
        <div
            x-show="focused && (query.trim().length > 0 || results.length > 0)"
            x-cloak
            x-transition.opacity.duration.150ms
            class="absolute top-14 right-0 left-0 z-60 overflow-hidden rounded-m3-card bg-m3-surface py-2 shadow-m3-2"
        >
            <template x-if="filtered.length === 0">
                <div class="px-5 py-6 text-center text-sm text-m3-on-surface-variant">
                    Tidak ada hasil untuk "<span class="font-medium text-m3-on-surface" x-text="query"></span>".
                </div>
            </template>
            <template x-for="(item, idx) in filtered" :key="idx">
                <a
                    :href="item.href || '#'"
                    class="m3-transition flex min-h-12 items-center gap-3 px-4 py-2 hover:bg-m3-surface-hover"
                >
                    <span class="material-symbols-rounded text-[20px] text-m3-on-surface-variant" x-text="item.type === 'Tagihan' ? 'receipt_long' : 'person'" aria-hidden="true"></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-m3-on-surface" x-text="item.title"></p>
                        <p class="truncate text-xs text-m3-on-surface-variant" x-text="item.subtitle"></p>
                    </div>
                    <span class="rounded-full bg-m3-surface-secondary px-2.5 py-0.5 text-[11px] font-medium text-m3-on-surface-variant" x-text="item.type"></span>
                </a>
            </template>
        </div>
    </div>

    {{-- Kanan: Notifikasi, Bantuan, Avatar + Menu Akun --}}
    <div class="flex shrink-0 items-center gap-1">
        {{-- Notifikasi (panel 360px) --}}
        <div x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" class="relative">
            <div class="relative">
                <x-icon-button
                    icon="notifications"
                    label="Notifikasi"
                    @click="open = !open"
                    ::aria-expanded="open ? 'true' : 'false'"
                />
                @if ($unreadCount > 0)
                    <span class="pointer-events-none absolute top-1.5 right-1.5 inline-flex size-2.5 rounded-full bg-m3-danger ring-2 ring-m3-bg" aria-hidden="true"></span>
                @endif
            </div>

            <div
                x-show="open"
                x-cloak
                x-transition.opacity.duration.150ms
                class="absolute top-12 right-0 z-60 w-[360px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-m3-dialog bg-m3-surface-secondary p-4 shadow-m3-2"
                role="region"
                aria-label="Daftar notifikasi"
            >
                <div class="mb-3 flex items-center justify-between px-1">
                    <h3 class="text-base font-medium text-m3-on-surface">Notifikasi</h3>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-m3-primary-container px-2.5 py-0.5 text-xs font-medium text-m3-on-primary-container">{{ $unreadCount }} baru</span>
                    @endif
                </div>

                @if (empty($notifications))
                    <div class="rounded-2xl bg-m3-surface px-4 py-8 text-center">
                        <span class="material-symbols-rounded text-[28px] text-m3-on-surface-variant" aria-hidden="true">notifications_off</span>
                        <p class="mt-2 text-sm text-m3-on-surface-variant">Belum ada notifikasi baru.</p>
                    </div>
                @else
                    <ul class="max-h-72 space-y-1 overflow-y-auto rounded-2xl bg-m3-surface p-2">
                        @foreach ($notifications as $notif)
                            <li>
                                <a href="{{ $notif['href'] ?? '#' }}" class="m3-transition flex items-start gap-3 rounded-xl px-3 py-2.5 hover:bg-m3-surface-hover">
                                    <span class="material-symbols-rounded mt-0.5 text-[18px] text-m3-primary" aria-hidden="true">info</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm text-m3-on-surface">{{ $notif['title'] }}</p>
                                        @if (! empty($notif['time']))
                                            <p class="mt-0.5 text-xs text-m3-on-surface-variant">{{ $notif['time'] }}</p>
                                        @endif
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</header>

<x-dialog name="bantuan-simpec" title="Bantuan SIMPEC-H" icon="help">
    <p>Gunakan menu di sisi kiri untuk mengelola pengajuan panen, jadwal unit combine harvester, pencatatan karung, tagihan petani, dan bagi hasil tim.</p>
    <p class="mt-2">Biaya sewa dihitung dari jumlah karung panen dikali tarif per karung (default Rp35.000, 1 karung = 60 kg).</p>
    <x-slot:actions>
        <x-button variant="filled" @click="$dispatch('close-dialog', { name: 'bantuan-simpec' })">Tutup</x-button>
    </x-slot:actions>
</x-dialog>
