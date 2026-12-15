@extends('layouts.supervisor')

@section('title', 'Verifikasi Pembayaran — SIMPEC-H')
@section('eyebrow', 'Tindakan pengawas')
@section('heading', 'Verifikasi pembayaran')
@section('description', 'Periksa hasil panen, jumlah karung, tarif, total biaya, dan petugas sebelum menandai pembayaran sebagai lunas. Tindakan ini tercatat bersama akun pengawas dan waktu verifikasi.')

@section('content')
    <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface shadow-admin-card">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-admin-page text-[10px] uppercase tracking-[0.1em] text-admin-muted">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal / petani</th>
                        <th class="px-5 py-3 font-semibold">Hasil panen</th>
                        <th class="px-5 py-3 font-semibold">Biaya</th>
                        <th class="px-5 py-3 font-semibold">Petugas / alat</th>
                        <th class="px-5 py-3 text-right font-semibold">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    @forelse ($rentals as $rental)
                        <tr class="align-top transition hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-admin-ink">{{ $rental->harvest_date->format('d/m/Y') }}</p>
                                <p class="mt-1 text-slate-600">{{ $rental->farmer->nama_lengkap }}</p>
                                <p class="mt-1 text-xs text-admin-muted">{{ $rental->village }} · {{ $rental->farmer->no_hp }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                {{ number_format($rental->harvest_kg, 2, ',', '.') }} kg
                                <p class="mt-1 text-xs text-admin-muted">{{ number_format($rental->bag_count, 0, ',', '.') }} karung</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs text-admin-muted">Rp {{ number_format($rental->price_per_bag, 0, ',', '.') }} / karung</p>
                                <p class="mt-1 font-semibold text-admin-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs leading-5 text-slate-600">
                                <p>Operator: {{ $rental->operator->nama_lengkap }}</p>
                                <p>Pembantu: {{ $rental->helper->nama_lengkap }}</p>
                                <p>Alat: {{ $rental->machine->unit_code }} — {{ $rental->machine->name }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" onsubmit="return confirm('Pastikan pembayaran sudah diterima dan data sudah benar. Tandai sebagai lunas?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex min-h-9 items-center justify-center rounded-admin-control bg-admin-blue px-3 text-xs font-semibold text-white transition hover:bg-blue-700">Tandai lunas</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-admin-muted">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-5">{{ $rentals->links() }}</div>
@endsection
