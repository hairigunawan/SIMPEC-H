@extends('layouts.supervisor')

@section('title', 'Keuangan — SIMPEC-H')
@section('eyebrow', 'Pembagian dan pembayaran')
@section('heading', 'Keuangan')
@section('description', 'Pantau pembagian bagi hasil, pembayaran tertunda, lunas, terlambat, dan laporan keuangan.')

@section('content')
    <div class="mb-5 grid gap-4 sm:grid-cols-3">
        <article class="rounded-admin-card border border-admin-line bg-admin-surface p-5 shadow-admin-card">
            <p class="text-xs font-medium text-admin-muted">Menunggu</p>
            <p class="mt-2 text-xl font-semibold tracking-tight text-admin-ink">Rp {{ number_format($summary['pending'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-admin-card border border-admin-line bg-admin-surface p-5 shadow-admin-card">
            <p class="text-xs font-medium text-admin-muted">Lunas</p>
            <p class="mt-2 text-xl font-semibold tracking-tight text-emerald-700">Rp {{ number_format($summary['paid'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-admin-card border border-admin-line bg-admin-surface p-5 shadow-admin-card">
            <p class="text-xs font-medium text-admin-muted">Lupa/terlambat bayar</p>
            <p class="mt-2 text-xl font-semibold tracking-tight text-red-700">Rp {{ number_format($summary['overdue'], 0, ',', '.') }}</p>
        </article>
    </div>

    <nav class="mb-5 flex flex-wrap items-center gap-2">
        @foreach (['all' => 'Semua', 'pending' => 'Tertunda', 'paid' => 'Lunas', 'overdue' => 'Lupa bayar', 'share' => 'Pembagian'] as $value => $label)
            <a href="{{ route('supervisor.finance.index', $value === 'all' ? [] : ['tab' => $value]) }}" @class([
                'min-h-9 rounded-admin-control px-3 py-2 text-xs font-medium transition',
                'bg-admin-blue text-white shadow-sm' => $tab === $value,
                'border border-admin-line bg-white text-slate-600 hover:bg-admin-page' => $tab !== $value,
            ])>{{ $label }}</a>
        @endforeach
        <a href="{{ route('supervisor.finance.export') }}" class="ml-auto inline-flex min-h-9 items-center rounded-admin-control border border-admin-line px-3 text-xs font-medium text-admin-ink transition hover:bg-admin-page">Unduh laporan CSV</a>
    </nav>

    @if ($tab === 'share')
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Penyewaan</th>
                            <th class="px-5 py-3 font-semibold">Petani</th>
                            <th class="px-5 py-3 text-right font-semibold">Pengawas</th>
                            <th class="px-5 py-3 text-right font-semibold">Operator</th>
                            <th class="px-5 py-3 text-right font-semibold">Pengarungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-admin-line">
                        @forelse ($shareRows as $row)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-semibold text-admin-ink">SWH-{{ str_pad((string) $row['rental']->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $row['rental']->farmer->nama_lengkap }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">Rp {{ number_format($row['supervisor_share'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">Rp {{ number_format($row['operator_share'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-slate-600">Rp {{ number_format($row['helper_share'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-14 text-center text-admin-muted">Belum ada pembagian dari pembayaran lunas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Petani</th>
                            <th class="px-5 py-3 font-semibold">Desa</th>
                            <th class="px-5 py-3 text-right font-semibold">Total</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-admin-line">
                        @forelse ($rentals as $rental)
                            @php($isOverdue = $rental->payment_status !== 'paid' && $rental->harvest_date->lte(now()->subDays(30)))
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $rental->harvest_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5 font-medium text-admin-ink">{{ $rental->farmer->nama_lengkap }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $rental->village }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium tabular-nums text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($rental->payment_status === 'paid')
                                        <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Lunas</span>
                                    @elseif ($isOverdue)
                                        <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Lupa bayar</span>
                                    @else
                                        <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>Tertunda</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($rental->payment_status !== 'paid')
                                        <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" onsubmit="return confirm('Tandai pembayaran ini sebagai lunas?')">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="from" value="finance">
                                            <button type="submit" class="inline-flex min-h-9 items-center rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-white transition hover:bg-blue-700">Tandai lunas</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-admin-muted">Terverifikasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center text-admin-muted">Tidak ada data keuangan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-5">{{ $rentals->links() }}</div>
    @endif
@endsection
