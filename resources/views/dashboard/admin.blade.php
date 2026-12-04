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
        $paymentBreakdown = [
            [
                'label' => 'Lunas',
                'status' => \App\Models\Rental::PAYMENT_PAID,
                'count' => $metrics['paid_payments'],
                'previous' => $previousMetrics['paid_payments'],
                'gradient' => 'from-emerald-100 via-emerald-50 to-white',
                'bar' => 'bg-emerald-500',
            ],
            [
                'label' => 'Menunggu Pembayaran',
                'status' => \App\Models\Rental::PAYMENT_UNPAID,
                'count' => $metrics['pending_payments'],
                'previous' => $previousMetrics['pending_payments'],
                'gradient' => 'from-sky-100 via-sky-50 to-white',
                'bar' => 'bg-admin-blue',
            ],
            [
                'label' => 'Gagal/Kedaluwarsa',
                'status' => \App\Models\Rental::PAYMENT_FAILED,
                'count' => $metrics['failed_or_expired'],
                'previous' => $previousMetrics['failed_or_expired'],
                'gradient' => 'from-slate-200 via-slate-50 to-white',
                'bar' => 'bg-slate-400',
            ],
        ];
    @endphp

    <section class="admin-kpi-grid grid overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card sm:grid-cols-2 lg:grid-cols-4" aria-label="Indikator periode panen">
        <x-admin.stat-card
            label="Total Transaksi Musim Ini"
            :value="$kpis['transactions']['value']"
            :change="$kpis['transactions']['change']"
            :comparison="$kpis['transactions']['comparison']"
            :trend="$kpis['transactions']['trend']"
            accent="blue"
            class="border-b border-admin-line sm:border-r 2xl:border-b-0"
        />
        <x-admin.stat-card
            label="Total Karung Dipanen"
            :value="$kpis['bags']['value']"
            :change="$kpis['bags']['change']"
            :comparison="$kpis['bags']['comparison']"
            :trend="$kpis['bags']['trend']"
            accent="cyan"
            class="border-b border-admin-line 2xl:border-r 2xl:border-b-0"
        />
        <x-admin.stat-card
            label="Pembayaran Menunggu"
            :value="$kpis['pending_payments']['value']"
            :change="$kpis['pending_payments']['change']"
            :comparison="$kpis['pending_payments']['comparison']"
            :trend="$kpis['pending_payments']['trend']"
            accent="red"
            class="border-b border-admin-line sm:border-r sm:border-b-0"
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

    <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <x-admin.chart-card title="Ringkasan Panen" subtitle="Jumlah karung dan transaksi per hari pada periode panen terpilih." class="admin-dashboard-panel">
            <x-slot:actions>
                <div class="flex flex-wrap items-center gap-3 text-[11px] text-admin-muted" aria-label="Legenda grafik">
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-sm bg-admin-blue"></span>Karung</span>
                    <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-sm bg-admin-cyan"></span>Transaksi</span>
                </div>
            </x-slot:actions>

            <div class="relative h-56 sm:h-60">
                <canvas
                    data-harvest-chart
                    data-chart="{{ \Illuminate\Support\Js::encode($chartData) }}"
                    role="img"
                    aria-label="Grafik jumlah karung dan transaksi panen harian"
                ></canvas>
            </div>
            @if ($metrics['transactions'] === 0)
                <p class="mt-3 rounded-admin-control bg-admin-page px-3 py-2 text-xs text-admin-muted">Belum ada data panen untuk periode ini.</p>
            @endif
        </x-admin.chart-card>

        <x-admin.chart-card title="Status Pembayaran" subtitle="Jumlah pembayaran lunas, menunggu, dan gagal/kedaluwarsa." class="admin-dashboard-panel">
            <div class="grid gap-3 sm:grid-cols-3 2xl:grid-cols-1">
                @foreach ($paymentBreakdown as $payment)
                    @php
                        $share = $paymentTotal > 0 ? round(($payment['count'] / $paymentTotal) * 100) : 0;
                    @endphp
                    <article class="rounded-admin-control border border-admin-line p-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-medium text-admin-muted">{{ $payment['label'] }}</p>
                                <p class="mt-1 text-2xl font-semibold tracking-tight text-admin-ink">{{ number_format($payment['count'], 0, ',', '.') }}</p>
                            </div>
                            <x-admin.status-badge :status="$payment['status']" :label="$payment['label']" />
                        </div>
                        <div class="relative mt-3 h-12 overflow-hidden rounded-md bg-gradient-to-t {{ $payment['gradient'] }}">
                            <div class="absolute inset-x-0 bottom-0 h-1 {{ $payment['bar'] }}" style="width: {{ $share }}%"></div>
                        </div>
                        <p class="mt-2 flex items-center justify-between gap-2 text-[10px] text-admin-muted">
                            <span>{{ $share }}% dari status tercatat</span>
                            <span>vs periode sebelumnya: {{ number_format($payment['previous'], 0, ',', '.') }}</span>
                        </p>
                    </article>
                @endforeach
            </div>
            <p class="mt-4 text-[11px] leading-5 text-admin-muted">
                Kolom saat ini hanya mencatat lunas/menunggu dari verifikasi pengawas; integrasi Midtrans Snap/Webhook belum menyimpan status gagal atau kedaluwarsa.
            </p>
        </x-admin.chart-card>
    </div>

    <x-admin.data-table
        title="Penyewaan Terbaru"
        subtitle="Lokasi dan jarak hanya ditampilkan jika tersedia pada data petani atau integrasi jarak."
        class="admin-dashboard-panel mt-4"
    >
        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                <input type="hidden" name="year" value="{{ $year }}">
                <label class="relative min-w-48 flex-1 sm:max-w-xs">
                    <span class="sr-only">Cari penyewaan</span>
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari petani, desa, atau kode..." class="h-10 w-full rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-xs text-admin-ink outline-none placeholder:text-admin-muted focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">Cari</button>
            </form>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.rentals.create') }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Catat Panen
                </a>
                <a href="{{ route('admin.reports.export', ['year' => $year]) }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control border border-admin-line px-3 text-xs font-medium text-slate-700 transition hover:bg-admin-page">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                    Export Lunas
                </a>
            </div>
        </x-slot:toolbar>

        <table class="admin-dashboard-table w-full min-w-[1180px] text-left text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="w-10 px-4 py-3">
                        <input type="checkbox" data-select-all class="size-4 rounded border-admin-line accent-admin-blue" aria-label="Pilih semua penyewaan">
                    </th>
                    <th scope="col" class="px-3 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Lokasi Lahan</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Jarak</th>
                    <th scope="col" class="px-3 py-3 text-right font-semibold">Jumlah Karung</th>
                    <th scope="col" class="px-3 py-3 text-right font-semibold">Total Biaya</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Status Pembayaran</th>
                    <th scope="col" class="px-3 py-3 font-semibold">Tahap Penyewaan</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                @forelse ($recentRentals as $rental)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="px-4 py-3.5">
                            <input type="checkbox" data-row-checkbox class="size-4 rounded border-admin-line accent-admin-blue" aria-label="Pilih penyewaan SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}">
                        </td>
                        <td class="whitespace-nowrap px-3 py-3.5">
                            <p class="font-semibold text-admin-ink">SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="mt-1 text-[11px] text-admin-muted">{{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}</p>
                        </td>
                        <td class="px-3 py-3.5">
                            <p class="font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p>
                            <p class="mt-1 text-[11px] text-admin-muted">{{ $rental->farmer->desa ?: $rental->village }}</p>
                        </td>
                        <td class="px-3 py-3.5">
                            <p class="font-medium text-slate-700">{{ $rental->village }}</p>
                            <p class="mt-1 text-[11px] text-admin-muted">
                                @if ($rental->farmer->latitude && $rental->farmer->longitude)
                                    {{ $rental->farmer->latitude }}, {{ $rental->farmer->longitude }}
                                @else
                                    Titik lahan belum dicatat
                                @endif
                            </p>
                        </td>
                        <td class="px-3 py-3.5" title="Jarak belum tersimpan dari Distance Matrix">
                            <span class="text-slate-500">—</span>
                            <p class="mt-1 text-[10px] text-admin-muted">Belum tersedia</p>
                        </td>
                        <td class="px-3 py-3.5 text-right tabular-nums text-slate-700">{{ number_format($rental->bag_count, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-3 py-3.5 text-right font-medium tabular-nums text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</td>
                        <td class="px-3 py-3.5"><x-admin.status-badge :status="$rental->payment_status" /></td>
                        <td class="px-3 py-3.5"><x-admin.status-badge status="unknown" label="Belum dicatat" /></td>
                        <td class="px-4 py-3.5 text-right">
                            <a
                                href="{{ route('admin.payments.index', ['year' => $year, 'status' => $rental->payment_status]) }}"
                                class="inline-flex min-h-8 items-center justify-center rounded-admin-control border border-admin-line px-2.5 text-[11px] font-medium text-slate-700 transition hover:bg-admin-page"
                                aria-label="Buka pembayaran penyewaan SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}"
                            >Buka</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-5 py-12 text-center text-sm text-admin-muted">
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
