@extends('layouts.admin')

@section('title', 'Dashboard Admin — SIMPEC-H')
@section('eyebrow', 'Ringkasan panen')
@section('heading', 'Dashboard')
@section('description', 'Ringkasan untuk '.$periodLabel.'. Karena data musim khusus belum tersedia, statistik mengikuti tahun panen yang dipilih.')

@section('head')
    @vite('resources/js/admin-dashboard.js')
@endsection

@section('content')
    @php
        $paymentTotal = $metrics['paid_payments'] + $metrics['pending_payments'] + $metrics['failed_or_expired'];
        $paidPercent = $paymentTotal > 0 ? (int) round(($metrics['paid_payments'] / $paymentTotal) * 100) : 0;
        $pendingPercent = $paymentTotal > 0 ? (int) round(($metrics['pending_payments'] / $paymentTotal) * 100) : 0;
        $failedPercent = max(0, 100 - $paidPercent - $pendingPercent);
        $paymentBreakdown = [
            [
                'label' => 'Lunas',
                'count' => $metrics['paid_payments'],
                'previous' => $previousMetrics['paid_payments'],
                'percent' => $paidPercent,
                'dot' => 'bg-admin-ink',
                'stroke' => 'text-admin-ink',
                'offset' => 0,
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'count' => $metrics['pending_payments'],
                'previous' => $previousMetrics['pending_payments'],
                'percent' => $pendingPercent,
                'dot' => 'bg-admin-cyan',
                'stroke' => 'text-admin-cyan',
                'offset' => $paidPercent * 3.6,
            ],
            [
                'label' => 'Gagal/Kedaluwarsa',
                'count' => $metrics['failed_or_expired'],
                'previous' => $previousMetrics['failed_or_expired'],
                'percent' => $failedPercent,
                'dot' => 'bg-admin-bar-alt',
                'stroke' => 'text-admin-bar-alt',
                'offset' => ($paidPercent + $pendingPercent) * 3.6,
            ],
        ];
    @endphp

    <section class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-admin-muted">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h2 class="mt-2 text-[26px] font-semibold leading-tight tracking-tight text-admin-ink sm:text-[30px]">
                Halo, {{ explode(' ', auth()->user()->nama_lengkap)[0] }}
            </h2>
            <p class="mt-1.5 max-w-2xl text-sm leading-6 text-admin-muted">
                Berikut ringkasan penyewaan alat combine harvester untuk {{ $periodLabel }}.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.export', ['year' => $year]) }}" class="inline-flex h-10 items-center gap-2 rounded-full border border-admin-line bg-admin-surface px-4 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Unduh laporan
            </a>
            <a href="{{ route('admin.payments.index', ['year' => $year]) }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/></svg>
                Kelola pembayaran
            </a>
        </div>
    </section>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Indikator periode panen">
        <x-admin.stat-card
            label="Total Transaksi Musim Ini"
            :value="$kpis['transactions']['value']"
            :change="$kpis['transactions']['change']"
            :comparison="$kpis['transactions']['comparison']"
            :trend="$kpis['transactions']['trend']"
            accent="blue"
        />
        <x-admin.stat-card
            label="Total Karung Dipanen"
            :value="$kpis['bags']['value']"
            :change="$kpis['bags']['change']"
            :comparison="$kpis['bags']['comparison']"
            :trend="$kpis['bags']['trend']"
            accent="cyan"
        />
        <x-admin.stat-card
            label="Pembayaran Menunggu"
            :value="$kpis['pending_payments']['value']"
            :change="$kpis['pending_payments']['change']"
            :comparison="$kpis['pending_payments']['comparison']"
            :trend="$kpis['pending_payments']['trend']"
            accent="red"
        />
        <x-admin.stat-card
            label="Saldo Kas Desa"
            :value="$kpis['cash_balance']['value']"
            :change="$kpis['cash_balance']['change']"
            :comparison="$kpis['cash_balance']['comparison']"
            :trend="$kpis['cash_balance']['trend']"
            :footer-note="$kpis['cash_balance']['footer_note']"
            accent="green"
        />
    </section>

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <x-admin.chart-card title="Ringkasan Panen" subtitle="Jumlah karung dan transaksi sepanjang periode panen terpilih." class="admin-dashboard-panel">
            <x-slot:actions>
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-admin-muted" aria-label="Legenda grafik">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-admin-ink"></span>Karung</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-admin-cyan"></span>Transaksi</span>
                </div>
            </x-slot:actions>

            <div class="relative h-56 sm:h-64">
                <canvas
                    data-harvest-chart
                    data-chart="{{ \Illuminate\Support\Js::encode($chartData) }}"
                    role="img"
                    aria-label="Grafik jumlah karung dan transaksi panen per periode"
                ></canvas>
            </div>
            @if ($metrics['transactions'] === 0)
                <p class="mt-3 rounded-admin-control bg-admin-page px-3 py-2 text-[11px] text-admin-muted">Belum ada data panen untuk periode ini.</p>
            @endif
        </x-admin.chart-card>

        <x-admin.chart-card title="Status Pembayaran" subtitle="Distribusi status pembayaran yang tercatat." class="admin-dashboard-panel">
            <x-slot:actions>
                <a href="{{ route('admin.payments.index', ['year' => $year]) }}" class="text-[11px] font-medium text-admin-muted transition hover:text-admin-ink">Lihat semua</a>
            </x-slot:actions>

            <div class="flex flex-col items-center gap-5 sm:flex-row">
                <div class="relative size-32 shrink-0">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" role="img" aria-label="Diagram status pembayaran">
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="currentColor" stroke-width="5" class="text-admin-page" />
                        @if ($paymentTotal > 0)
                            @foreach ($paymentBreakdown as $segment)
                                @if ($segment['percent'] > 0)
                                    <circle
                                        cx="18"
                                        cy="18"
                                        r="15.9155"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="5"
                                        stroke-dasharray="{{ max(1, $segment['percent']) }} {{ 100 - max(1, $segment['percent']) }}"
                                        transform="rotate({{ $segment['offset'] }} 18 18)"
                                        class="{{ $segment['stroke'] }}"
                                    />
                                @endif
                            @endforeach
                        @endif
                    </svg>
                    <div class="absolute inset-0 grid place-items-center text-center">
                        <div>
                            <p class="text-[26px] font-semibold leading-none tracking-tight text-admin-ink">{{ number_format($paymentTotal, 0, ',', '.') }}</p>
                            <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.12em] text-admin-muted">Total</p>
                        </div>
                    </div>
                </div>

                <ul class="min-w-0 flex-1 space-y-3">
                    @foreach ($paymentBreakdown as $payment)
                        <li class="flex items-center gap-2.5">
                            <span class="size-2 shrink-0 rounded-full {{ $payment['dot'] }}" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1 text-xs leading-4 text-admin-ink">{{ $payment['label'] }}</span>
                            <span class="shrink-0 text-xs font-semibold tabular-nums text-admin-ink">{{ number_format($payment['count'], 0, ',', '.') }}</span>
                            <span class="w-9 shrink-0 text-right text-[11px] tabular-nums text-admin-muted">{{ $payment['percent'] }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="mt-5 text-[11px] leading-5 text-admin-muted">
                Kolom saat ini hanya mencatat lunas/menunggu dari verifikasi pengawas; integrasi Midtrans Snap/Webhook belum menyimpan status gagal atau kedaluwarsa.
            </p>
        </x-admin.chart-card>
    </div>

    <x-admin.data-table
        title="Penyewaan Terbaru"
        subtitle="Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak."
        class="admin-dashboard-panel mt-3"
    >
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                <input type="hidden" name="year" value="{{ $year }}">
                <label class="relative min-w-48 flex-1 sm:max-w-xs">
                    <span class="sr-only">Cari penyewaan</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari petani, desa, atau kode..." class="h-10 w-full rounded-full border border-admin-line bg-admin-surface pl-9 pr-3 text-xs text-admin-ink outline-none transition placeholder:text-admin-muted hover:border-admin-ink/20 focus:border-admin-ink/30 focus:ring-2 focus:ring-admin-blue/10">
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full border border-admin-line px-4 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Cari</button>
            </form>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.export', ['year' => $year]) }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                    Export Lunas
                </a>
            </div>
        </x-slot:toolbar>

        <table class="admin-dashboard-table w-full text-left text-sm 2xl:min-w-[1180px]">
            <thead class="border-y border-admin-line bg-admin-page/60 text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Kode</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Petani</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Lokasi Lahan</th>
                    <th scope="col" class="hidden px-2.5 py-3 text-center font-medium 2xl:table-cell">Jarak</th>
                    <th scope="col" class="px-2.5 py-3 text-right font-medium">Jumlah Karung</th>
                    <th scope="col" class="px-2.5 py-3 text-right font-medium">Total Biaya</th>
                    <th scope="col" class="px-2.5 py-3 text-center font-medium">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                @forelse ($recentRentals as $rental)
                    <tr class="transition hover:bg-admin-page/50">
                        <td class="whitespace-nowrap px-2.5 py-3.5 text-center">
                            <p class="text-xs font-semibold text-admin-ink">SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="mt-1 text-[11px] text-admin-muted">{{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}</p>
                        </td>
                        <td class="px-2.5 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2.5 text-center">
                                <div class="min-w-0 max-w-full">
                                    <p class="truncate text-xs font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p>
                                    <p class="mt-0.5 truncate text-[11px] text-admin-muted">{{ $rental->farmer->desa ?: $rental->village }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-2.5 py-3.5 text-center">
                            <p class="text-xs font-medium text-admin-ink">{{ $rental->village }}</p>
                            <p class="mt-0.5 text-[11px] text-admin-muted">
                                @if ($rental->farmer->latitude && $rental->farmer->longitude)
                                    {{ $rental->farmer->latitude }}, {{ $rental->farmer->longitude }}
                                @else
                                    Titik lahan belum dicatat
                                @endif
                            </p>
                        </td>
                        <td class="hidden px-2.5 py-3.5 2xl:table-cell text-center" title="Jarak belum tersimpan dari Distance Matrix">
                            <span class="text-xs text-admin-muted">—</span>
                            <p class="mt-0.5 text-[10px] text-admin-muted">Belum tersedia</p>
                        </td>
                        <td class="px-2.5 py-3.5 text-right text-xs tabular-nums text-admin-ink">{{ number_format($rental->bag_count, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-2.5 py-3.5 text-right text-xs font-semibold tabular-nums text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</td>
                        <td class="px-2.5 py-3.5 text-center"><x-admin.status-badge :status="$rental->payment_status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-sm text-admin-muted">
                            {{ $search !== '' ? 'Tidak ditemukan penyewaan yang cocok dengan pencarian.' : 'Belum ada penyewaan pada periode ini.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.data-table>

    <p class="mt-3 text-[11px] leading-5 text-admin-muted">
        Saldo kas desa belum dapat dihitung karena belum ada pencatatan kas/pengeluaran. Jarak, tahap penyewaan, dan status gateway hanya akan tampil setelah datanya tersedia.
    </p>
@endsection
