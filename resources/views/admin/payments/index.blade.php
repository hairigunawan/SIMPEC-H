@extends('layouts.admin')

@section('title', 'Pembayaran — SIMPEC-H')
@section('eyebrow', 'Pemantauan transaksi')
@section('heading', 'Pembayaran')
@section('description', 'Pantau status pembayaran penyewaan berdasarkan data yang tercatat. Status gagal dan kedaluwarsa hanya muncul jika tersedia di data pembayaran.')

@section('content')
    @php
        $paymentStatuses = [
            \App\Models\Rental::PAYMENT_PAID => 'Lunas',
            \App\Models\Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
            \App\Models\Rental::PAYMENT_FAILED => 'Gagal',
            \App\Models\Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
        ];
    @endphp

    <section class="mb-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan status pembayaran">
        @foreach ($paymentStatuses as $paymentStatus => $label)
            <article class="rounded-admin-card border border-admin-line bg-admin-surface p-4 shadow-admin-card">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-medium text-admin-muted">{{ $label }}</p>
                    <x-admin.status-badge :status="$paymentStatus" :label="$label" />
                </div>
                <p class="mt-3 text-2xl font-semibold tracking-tight text-admin-ink">{{ number_format((int) ($statusCounts[$paymentStatus] ?? 0), 0, ',', '.') }}</p>
            </article>
        @endforeach
    </section>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="mb-5 flex flex-wrap items-end gap-3 rounded-admin-card border border-admin-line bg-admin-surface p-4 shadow-admin-card">
        <label class="grid gap-1.5 text-xs font-medium text-admin-muted">
            Tahun panen
            <select name="year" class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/10">
                @foreach ($yearOptions as $optionYear)
                    <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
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
        <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-admin-control bg-slate-950 px-4 text-sm font-semibold text-white transition hover:bg-slate-800">Terapkan filter</button>
    </form>

    <x-admin.data-table
        title="Daftar pembayaran"
        subtitle="Jumlah biaya menggunakan snapshot tarif per karung yang tersimpan pada penyewaan."
    >
        <x-slot:actions>
            <a href="{{ route('admin.reports.export', ['year' => $year]) }}" class="inline-flex min-h-9 items-center gap-2 rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-slate-700 transition hover:bg-admin-page">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"/></svg>
                Ekspor pembayaran lunas
            </a>
        </x-slot:actions>

        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Desa</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal panen</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Karung</th>
                    <th scope="col" class="px-5 py-3 text-right font-semibold">Total biaya</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-admin-line">
                @forelse ($rentals as $rental)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-admin-ink">SWH-{{ str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</p>
                            <p class="mt-0.5 text-xs text-admin-muted">{{ $rental->farmer->no_hp }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $rental->village }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $rental->harvest_date->locale('id')->translatedFormat('j M Y') }}</td>
                        <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">{{ number_format($rental->bag_count, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium tabular-nums text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5"><x-admin.status-badge :status="$rental->payment_status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-sm text-admin-muted">Tidak ada data pembayaran untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </x-admin.data-table>

    <div class="mt-5">{{ $rentals->links() }}</div>
@endsection
