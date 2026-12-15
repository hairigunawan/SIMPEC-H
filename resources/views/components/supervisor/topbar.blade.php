@props([
    'user',
    'pendingCount' => 0,
    'currentLabel' => 'Ringkasan',
])

@php
    $initials = collect(preg_split('/\s+/', trim((string) $user->nama_lengkap)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'PG';
@endphp

<header class="sticky top-0 z-30 border-b border-admin-line/70 bg-admin-page/85 backdrop-blur">
    <div class="flex min-h-[4.5rem] items-center justify-between gap-3 px-4 sm:px-6 xl:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                data-sidebar-toggle
                class="grid size-10 shrink-0 place-items-center rounded-full border border-admin-line bg-admin-surface text-admin-muted transition hover:border-admin-ink/20 hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue lg:hidden"
                aria-label="Buka navigasi"
                aria-expanded="false"
                aria-controls="admin-sidebar"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <nav class="hidden shrink-0 items-center gap-2 whitespace-nowrap text-xs text-admin-muted md:flex" aria-label="Breadcrumb">
                <span>Panel</span>
                <span class="text-admin-line" aria-hidden="true">/</span>
                <span class="font-medium text-admin-ink">Pengawas</span>
                <span class="text-admin-line" aria-hidden="true">/</span>
                <span>{{ $currentLabel }}</span>
            </nav>

            <a href="{{ route('supervisor.dashboard') }}" class="text-sm font-semibold tracking-tight text-admin-ink md:hidden">SIMPEC-H</a>
        </div>

        <div class="flex shrink-0 items-center gap-2">
            <form method="GET" action="{{ route('supervisor.dashboard') }}" class="relative hidden lg:block">
                <label class="sr-only" for="supervisor-search">Cari petani atau tagihan</label>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input id="supervisor-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari petani atau tagihan..." class="h-10 w-52 rounded-full border border-admin-line bg-admin-surface pl-10 pr-4 text-xs text-admin-ink outline-none transition placeholder:text-admin-muted hover:border-admin-ink/20 focus:border-admin-ink/30 focus:ring-2 focus:ring-admin-blue/10 xl:w-64 2xl:w-72">
            </form>

            <a
                href="{{ route('supervisor.finance.index', ['tab' => 'pending']) }}"
                class="relative grid size-10 place-items-center rounded-full border border-admin-line bg-admin-surface text-admin-muted transition hover:border-admin-ink/20 hover:text-admin-ink"
                aria-label="Buka tagihan belum lunas"
            >
                <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg>
                @if ($pendingCount > 0)
                    <span class="absolute right-2.5 top-2.5 size-2 rounded-full bg-admin-ink ring-2 ring-admin-surface" aria-hidden="true"></span>
                @endif
            </a>
        </div>
    </div>
</header>
