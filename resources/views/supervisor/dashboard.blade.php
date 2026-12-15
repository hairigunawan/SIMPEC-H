@extends('layouts.supervisor')

@section('title', 'Dashboard Pengawas — SIMPEC-H')
@section('heading', 'Dashboard pengawas')

@section('head')
    @vite('resources/js/supervisor-dashboard.js')
@endsection

@section('content')
    @php
        $hour = (int) now()->timezone('Asia/Makassar')->format('G');
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
        $firstName = collect(preg_split('/\s+/', trim(auth()->user()->nama_lengkap)))->filter()->first() ?: 'Pengawas';
        $rupiah = fn (int $value): string => 'Rp'.number_format($value, 0, ',', '.');
        $oldestAge = $oldestPendingRental
            ? (int) abs(now()->startOfDay()->diffInDays($oldestPendingRental->harvest_date->startOfDay()))
            : 0;
        $team = [
            ['Pengawas', $teamShares['supervisor']],
            ['Operator', $teamShares['operator']],
            ['Pembantu Operator', $teamShares['helper']],
        ];
        $pendingSeasonCount = max(0, $seasonRentalCount - $seasonPaidCount);
        $pendingPercent = $seasonRentalCount > 0 ? (int) round(($pendingSeasonCount / $seasonRentalCount) * 100) : 0;
        $paymentBreakdown = [
            ['label' => 'Lunas', 'count' => $seasonPaidCount, 'percent' => $paymentPercentage, 'dot' => 'bg-admin-ink', 'stroke' => 'text-admin-ink', 'offset' => 0],
            ['label' => 'Menunggu', 'count' => $pendingSeasonCount, 'percent' => $pendingPercent, 'dot' => 'bg-admin-cyan', 'stroke' => 'text-admin-cyan', 'offset' => $paymentPercentage * 3.6],
        ];
    @endphp

    <section class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="min-w-0">
            <p class="text-[11px] font-medium uppercase tracking-[0.16em] text-admin-muted">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h2 class="mt-2 text-[26px] font-semibold leading-tight tracking-tight text-admin-ink sm:text-[30px]">
                {{ $greeting }}, {{ $firstName }}
            </h2>
            <p class="mt-1.5 max-w-2xl text-sm leading-6 text-admin-muted">
                Pantau panen, tagihan, dan operasional unit hari ini.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('supervisor.harvests.schedule') }}" class="inline-flex h-10 items-center gap-2 rounded-full border border-admin-line bg-admin-surface px-4 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                Lihat Jadwal
            </a>
            <a href="{{ route('supervisor.harvests.schedule') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-admin-ink px-4 text-xs font-semibold text-white transition hover:bg-neutral-800">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Catat Karung
            </a>
        </div>
    </section>

    @if ($search !== '')
        <p class="mb-4 text-sm text-admin-muted">Hasil pencarian untuk <strong class="text-admin-ink">{{ $search }}</strong></p>
    @endif

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Indikator operasional">
        <x-admin.stat-card
            label="Belum Dibayar"
            :value="$rupiah($unpaidAmount)"
            :comparison="$pendingCount.' tagihan belum lunas · Tahun panen '.$seasonYear"
            footer-note=""
            accent="red"
        />
        <x-admin.stat-card
            label="Pendapatan Musim Ini"
            :value="$rupiah($seasonPaidAmount)"
            :comparison="'Lunas pada tahun panen '.$seasonYear"
            footer-note=""
            accent="blue"
        />
        <x-admin.stat-card
            label="Total Karung"
            :value="number_format($seasonBags, 0, ',', '.')"
            comparison="1 karung = 60 kg"
            footer-note=""
            accent="cyan"
        />
        <x-admin.stat-card
            label="Kas Desa"
            :value="$rupiah($villageCash)"
            comparison="Sisa tarif dari penyewaan lunas"
            footer-note=""
            accent="green"
        />
    </section>

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <x-admin.chart-card title="Karung per Minggu" :subtitle="'Jumlah karung panen pada tahun panen '.$seasonYear.'.'" class="admin-dashboard-panel lg:col-span-1">
            <div class="relative h-56 sm:h-64">
                <x-bar-chart :rows="$weeklyRows" />
            </div>
            @if ($weeklyRows === [])
                <p class="mt-3 rounded-admin-control bg-admin-page px-3 py-2 text-[11px] text-admin-muted">Belum ada data karung. Data panen akan tampil setelah penyewaan diselesaikan.</p>
            @endif
        </x-admin.chart-card>

        <x-admin.chart-card title="Panen Berikutnya" subtitle="Jadwal panen terdekat untuk Unit Combine." class="admin-dashboard-panel">
            @if ($upcomingHarvest)
                <p class="text-[15px] font-semibold tracking-tight text-admin-ink">{{ $upcomingHarvest->farmer?->nama_lengkap ?? 'Petani' }}</p>
                <p class="mt-2 text-sm leading-6 text-admin-muted">{{ $upcomingHarvest->scheduled_at?->locale('id')->translatedFormat('l, j M Y') ?? 'Tanggal belum tersedia' }}</p>
                <p class="text-sm leading-6 text-admin-muted">{{ $upcomingHarvest->village }}</p>
                <div class="mt-3"><x-admin.status-badge status="scheduled" label="Dijadwalkan" /></div>
                <div class="mt-4">
                    <a href="{{ route('supervisor.harvests.schedule') }}" class="inline-flex min-h-9 items-center justify-center rounded-full border border-admin-line px-4 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Lihat Jadwal</a>
                </div>
            @else
                <div class="rounded-admin-control bg-admin-page px-4 py-6 text-center">
                    <p class="text-sm font-medium text-admin-ink">Belum ada jadwal</p>
                    <p class="mt-1 text-xs leading-5 text-admin-muted">Jadwal panen berikutnya akan tampil di sini.</p>
                    <a href="{{ route('supervisor.harvests.schedule') }}" class="mt-4 inline-flex min-h-9 items-center justify-center rounded-full bg-admin-ink px-4 text-xs font-medium text-white transition hover:bg-neutral-800">Buat Jadwal</a>
                </div>
            @endif
        </x-admin.chart-card>
    </div>

    <div class="mt-3 grid gap-3 lg:grid-cols-[minmax(0,1.65fr)_minmax(19rem,1fr)]">
        <x-admin.data-table title="Tagihan Menunggu" subtitle="Tagihan yang belum lunas dan perlu ditindaklanjuti." class="admin-dashboard-panel">
            <table class="admin-dashboard-table w-full min-w-[640px] text-left text-sm">
                <thead class="border-y border-admin-line bg-admin-page/60 text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Petani</th>
                        <th scope="col" class="px-3 py-3 font-medium">Desa</th>
                        <th scope="col" class="px-3 py-3 text-right font-medium">Karung</th>
                        <th scope="col" class="px-3 py-3 text-right font-medium">Total</th>
                        <th scope="col" class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    @forelse ($pendingRentals as $rental)
                        <tr class="transition hover:bg-admin-page/50">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-admin-page text-[11px] font-semibold text-admin-ink">{{ mb_strtoupper(mb_substr($rental->farmer->nama_lengkap, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p>
                                        <p class="mt-0.5 truncate text-[11px] text-admin-muted">{{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3.5 text-xs text-admin-muted">{{ $rental->village }}</td>
                            <td class="px-3 py-3.5 text-right text-xs tabular-nums text-admin-ink">{{ number_format($rental->bag_count, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-3 py-3.5 text-right text-xs font-semibold tabular-nums text-admin-ink">{{ $rupiah((int) $rental->total_amount) }}</td>
                            <td class="px-4 py-3.5"><x-admin.status-badge :status="$rental->payment_status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-sm text-admin-muted">
                                {{ $search !== '' ? 'Tidak ditemukan tagihan yang cocok dengan pencarian.' : 'Tidak ada tagihan menunggu.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.data-table>

        <x-admin.chart-card title="Aktivitas Terbaru" subtitle="Perubahan terakhir pada data operasional." class="admin-dashboard-panel">
            @if ($activities->isEmpty())
                <div class="rounded-admin-control bg-admin-page px-4 py-6 text-center">
                    <p class="text-sm font-medium text-admin-ink">Belum ada aktivitas</p>
                    <p class="mt-1 text-xs leading-5 text-admin-muted">Aktivitas operasional akan tampil di sini.</p>
                </div>
            @else
                <ul class="divide-y divide-admin-line">
                    @foreach ($activities->take(4) as $activity)
                        <li class="flex items-start gap-3 py-3">
                            <span class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-admin-page text-admin-ink" aria-hidden="true">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 2"/><path d="M3.05 11a9 9 0 1 1 .5 4"/><path d="M3 4v4h4"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-medium text-admin-ink">{{ $activity->subject_label }}</p>
                                <p class="mt-0.5 text-[11px] text-admin-muted">{{ $activity->created_at?->locale('id')->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.chart-card>
    </div>

    <div class="mt-3 grid gap-3 lg:grid-cols-3">
        <x-admin.chart-card title="Bagi Hasil Tim" subtitle="Akumulasi bagi hasil dari penyewaan lunas." class="admin-dashboard-panel">
            <p class="mb-3 rounded-admin-control bg-admin-page px-3 py-2 text-[11px] text-admin-muted">Pencatatan penyaluran belum tersedia</p>
            <div class="divide-y divide-admin-line">
                @foreach ($team as $member)
                    <div class="flex items-center gap-3 py-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-admin-page text-xs font-semibold text-admin-ink" aria-hidden="true">
                            {{ collect(preg_split('/\s+/', $member[0]))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                        </span>
                        <p class="min-w-0 flex-1 truncate text-xs font-medium text-admin-ink">{{ $member[0] }}</p>
                        <p class="text-xs font-semibold tabular-nums text-admin-ink">{{ $rupiah((int) $member[1]) }}</p>
                    </div>
                @endforeach
            </div>
        </x-admin.chart-card>

        <x-admin.chart-card title="Pembayaran Musim Ini" subtitle="Perbandingan tagihan lunas dan menunggu." class="admin-dashboard-panel">
            <div class="flex flex-col items-center gap-5 sm:flex-row">
                <div class="relative size-32 shrink-0">
                    <svg viewBox="0 0 36 36" class="size-full -rotate-90" role="img" aria-label="Diagram pembayaran musim ini">
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="currentColor" stroke-width="5" class="text-admin-page" />
                        @if ($seasonRentalCount > 0)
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
                            <p class="text-[26px] font-semibold leading-none tracking-tight text-admin-ink">{{ $paymentPercentage }}%</p>
                            <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.12em] text-admin-muted">Lunas</p>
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
        </x-admin.chart-card>

        <x-admin.chart-card title="Tagihan Terlama" subtitle="Tagihan tertua yang belum dibayar." class="admin-dashboard-panel">
            @if ($oldestPendingRental)
                <p class="text-sm text-admin-muted">{{ $oldestPendingRental->farmer?->nama_lengkap ?? 'Petani' }}</p>
                <p class="mt-3 text-[28px] font-semibold leading-none tracking-tight tabular-nums text-admin-ink sm:text-[30px]">{{ $rupiah((int) $oldestPendingRental->total_amount) }}</p>
                @if ($oldestAge > 30)
                    <div class="mt-3"><x-admin.status-badge status="overdue" label="Terlambat" /></div>
                @endif
                <p class="mt-2 text-[11px] text-admin-muted">{{ $oldestAge > 30 ? 'Terlambat' : 'Usia tagihan' }} · {{ $oldestAge }} hari</p>
                <div class="mt-4">
                    <a href="{{ route('supervisor.finance.index', ['tab' => 'pending']) }}" class="inline-flex min-h-9 items-center justify-center rounded-full border border-admin-line px-4 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Lihat Tagihan</a>
                </div>
            @else
                <div class="rounded-admin-control bg-admin-page px-4 py-6 text-center">
                    <p class="text-sm font-medium text-admin-ink">Belum ada tagihan</p>
                    <p class="mt-1 text-xs leading-5 text-admin-muted">Tidak ada tagihan yang menunggu pembayaran.</p>
                </div>
            @endif
        </x-admin.chart-card>
    </div>
@endsection
