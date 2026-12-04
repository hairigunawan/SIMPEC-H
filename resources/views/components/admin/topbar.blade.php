@props([
    'isAdmin',
    'year',
    'yearOptions',
    'periodLabel',
    'pendingCount' => 0,
])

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
            @if ($isAdmin)
                <form id="filter-periode" method="GET" action="{{ route('admin.dashboard') }}" class="relative">
                    <label class="sr-only" for="admin-season-year">Periode tahun panen</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                    <select
                        id="admin-season-year"
                        name="year"
                        data-season-year
                        class="h-10 max-w-40 appearance-none rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-xs font-medium text-admin-ink outline-none transition hover:bg-admin-page focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10 sm:max-w-none sm:min-w-48"
                        aria-label="Pilih periode tahun panen"
                    >
                        @foreach ($yearOptions as $optionYear)
                            <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }} · {{ $optionYear === now()->year ? 'hingga hari ini' : 'tahun panen' }}</option>
                        @endforeach
                    </select>
                </form>

                <button
                    type="button"
                    data-notifications-toggle
                    class="relative grid size-10 place-items-center rounded-admin-control border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink"
                    aria-label="Buka notifikasi"
                    aria-haspopup="dialog"
                    aria-controls="admin-notifications"
                >
                    <svg class="size-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg>
                    @if ($pendingCount > 0)
                        <span class="absolute right-2 top-2 size-2 rounded-full bg-admin-blue ring-2 ring-white" aria-hidden="true"></span>
                    @endif
                </button>

                <dialog
                    id="admin-notifications"
                    data-notifications-dialog
                    aria-labelledby="admin-notifications-title"
                    class="fixed inset-0 m-0 h-dvh max-h-none w-screen max-w-none place-items-center bg-transparent p-4 open:grid open:grid-cols-[minmax(0,1fr)] backdrop:bg-slate-950/35 backdrop:backdrop-blur-sm"
                >
                    <section class="w-[calc(100vw-2rem)] min-w-0 max-w-lg overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-2xl">
                        <header class="flex items-start justify-between gap-4 border-b border-admin-line px-5 py-4 sm:px-6">
                            <div>
                                <h2 id="admin-notifications-title" class="text-lg font-semibold text-admin-ink">Notifikasi</h2>
                                <p class="mt-1 text-sm text-admin-muted">Informasi pembayaran terbaru.</p>
                            </div>
                            <button
                                type="button"
                                data-notifications-close
                                class="grid size-9 shrink-0 place-items-center rounded-admin-control text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
                                aria-label="Tutup notifikasi"
                            >
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
                            </button>
                        </header>

                        @if ($pendingCount > 0)
                            <div class="p-5 sm:p-6">
                                <div role="status" class="flex items-start gap-3 rounded-admin-control border border-admin-line bg-admin-page p-4">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-admin-blue/30 text-admin-ink" aria-hidden="true">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/></svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-admin-ink">Pembayaran belum lunas</p>
                                        <p class="mt-1 text-sm leading-6 text-admin-muted">{{ number_format($pendingCount) }} pembayaran masih menunggu. Buka daftar pembayaran untuk melihat rinciannya.</p>
                                        <a
                                            href="{{ route('admin.payments.index', ['year' => $year, 'status' => \App\Models\Rental::PAYMENT_UNPAID]) }}"
                                            class="mt-4 inline-flex min-h-9 items-center justify-center rounded-admin-control bg-admin-blue px-4 text-sm font-medium text-admin-ink transition hover:bg-admin-blue/80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue"
                                        >Lihat pembayaran</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="grid justify-items-center gap-2 px-5 py-10 text-center sm:px-6">
                                <span class="grid size-12 place-items-center rounded-full bg-admin-blue/30 text-admin-ink" aria-hidden="true">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
                                </span>
                                <p class="font-semibold text-admin-ink">Tidak ada pembayaran menunggu</p>
                                <p class="text-sm text-admin-muted">Informasi pembayaran yang menunggu akan muncul di sini.</p>
                            </div>
                        @endif
                    </section>
                </dialog>
            @endif
        </div>
    </div>
    @if ($isAdmin)
        <p class="sr-only">{{ $periodLabel }}. Rentang ini memakai tahun panen karena data musim khusus belum tersedia.</p>
    @endif
</header>
