@extends('layouts.admin')

@section('content')
    @php
        $paymentStatuses = [
            \App\Models\Rental::PAYMENT_PAID => 'Lunas',
            \App\Models\Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
            \App\Models\Rental::PAYMENT_FAILED => 'Gagal',
            \App\Models\Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
        ];
        $paymentFilterParams = array_filter([
            'year' => $year,
            'village' => $village,
            'search' => $search,
        ], static fn (mixed $value): bool => $value !== '' && $value !== null);
        $hasActiveFilters = $status !== '' || $village !== '' || $search !== '';
    @endphp

    <section class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan status pembayaran — klik kartu untuk memfilter">
        @foreach ($paymentStatuses as $paymentStatus => $label)
            @php
                $isActiveStatus = $status === $paymentStatus;
            @endphp
            <a
                href="{{ route('admin.payments.index', [...$paymentFilterParams, 'status' => $isActiveStatus ? '' : $paymentStatus]) }}"
                @class([
                    'rounded bg-white rounded-xl p-1 border border-gray-200 transition hover:border-admin-ink/25 focus:outline-none focus:ring-2 focus:ring-admin-blue/20',
                    'border-admin-ink/40 ring-1 ring-admin-[#24483b]/15' => $isActiveStatus,
                    'border-admin-line' => ! $isActiveStatus,
                ])
                @if ($isActiveStatus) aria-current="true" @endif
            >
                <div>
                    <div class="flex items-center justify-between gap-3 px-1.5 rounded-t-xl py-2.5 bg-[#24483b]">
                        <p class="mx-auto text-xs text-center font-medium text-white">{{ $label }}</p>
                    </div>
                    <div class="px-4 pb-4">
                        <p class="mt-3 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink">{{ number_format((int) ($statusCounts[$paymentStatus] ?? 0), 0, ',', '.') }}</p>
                        <p class="mt-1 text-[11px] text-admin-muted">{{ $isActiveStatus ? 'Menampilkan status ini — klik lagi untuk melepas filter' : 'Klik untuk menampilkan status ini' }}</p>
                    </div>
                </div>
            </a>
        @endforeach
    </section>

    <x-admin.data-table
        title="Daftar pembayaran"
        subtitle="Jumlah biaya menggunakan snapshot tarif per karung yang tersimpan pada penyewaan. Klik Detail untuk melihat petugas, alat, dan info gateway."
    >
        <x-slot:actions>
            <a href="{{ route('admin.reports.export', ['year' => $year, 'village' => $village, 'search' => $search]) }}" class="inline-flex min-h-9 items-center gap-2 rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Ekspor pembayaran lunas
            </a>
        </x-slot:actions>

        <x-slot:toolbar>
            <form method="GET" action="{{ route('admin.payments.index') }}" class="flex min-w-0 flex-1 flex-wrap items-end gap-2.5">
                <label class="grid min-w-44 flex-1 gap-1.5 text-xs font-medium text-admin-muted sm:max-w-64">
                    Cari petani, desa, atau kode
                    <span class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-admin-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        <input type="search" name="search" value="{{ $search }}" placeholder="cth. nama petani atau SWH-00012" class="min-h-10 w-full rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-sm text-admin-ink outline-none transition placeholder:text-admin-muted focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                    </span>
                </label>
                <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                    Tahun panen
                    <select name="year" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        @foreach ($yearOptions as $optionYear)
                            <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                    Desa
                    <select name="village" class="min-h-10 min-w-40 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Semua desa</option>
                        @foreach ($villages as $villageOption)
                            <option value="{{ $villageOption }}" @selected($village === $villageOption)>{{ $villageOption }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
                    Status
                    <select name="status" class="min-h-10 min-w-48 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                        <option value="">Semua status</option>
                        @foreach ($paymentStatuses as $paymentStatus => $label)
                            <option value="{{ $paymentStatus }}" @selected($status === $paymentStatus)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-admin-ink px-4 text-sm font-semibold text-white transition hover:bg-neutral-800">Terapkan filter</button>
                @if ($hasActiveFilters)
                    <a href="{{ route('admin.payments.index', ['year' => $year]) }}" class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-sm font-medium text-admin-ink transition hover:bg-admin-page">Atur ulang</a>
                @endif
            </form>
        </x-slot:toolbar>

        <table class="w-full min-w-[920px] text-left text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Desa</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal panen</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Karung</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Total biaya</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                @forelse ($rentals as $rental)
                    <tr class="transition hover:bg-admin-page/50">
                        <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-admin-ink">SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-admin-ink">{{ $rental->farmer?->nama_lengkap ?? '—' }}</p>
                            <p class="mt-0.5 text-xs text-admin-muted">{{ $rental->farmer?->no_hp ?: 'HP belum dicatat' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-admin-ink">{{ $rental->village }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-admin-muted">{{ $rental->harvest_date?->locale('id')->translatedFormat('j M Y') }}</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-admin-ink">{{ number_format((int) $rental->bag_count, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold tabular-nums text-admin-ink">Rp {{ number_format((int) $rental->total_amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5"><x-admin.status-badge :status="$rental->payment_status" /></td>
                        <td class="px-5 py-3.5 text-right">
                            <x-admin.rental-detail :rental="$rental" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center">
                            <p class="text-sm text-admin-muted">{{ $hasActiveFilters ? 'Tidak ada pembayaran yang cocok dengan filter. Coba ubah kata kunci atau atur ulang filter.' : 'Belum ada data pembayaran pada tahun ini.' }}</p>
                            @if ($hasActiveFilters)
                                <a href="{{ route('admin.payments.index', ['year' => $year]) }}" class="mt-3 inline-flex min-h-9 items-center justify-center rounded-admin-control border border-admin-line px-3.5 text-xs font-semibold text-admin-ink transition hover:bg-admin-page">Atur ulang filter</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.data-table>

    <div class="mt-5">{{ $rentals->links() }}</div>
@endsection
