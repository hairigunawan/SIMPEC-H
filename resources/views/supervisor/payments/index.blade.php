@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran — SIMPEC-H')
@section('eyebrow', 'Tindakan pengawas')
@section('heading', 'Verifikasi pembayaran')
@section('description', 'Periksa hasil panen, jumlah karung, tarif, total biaya, dan petugas sebelum menandai pembayaran sebagai lunas. Tindakan ini tercatat bersama akun pengawas dan waktu verifikasi.')

@section('content')
    <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal / petani</th>
                        <th class="px-5 py-4 font-semibold">Hasil panen</th>
                        <th class="px-5 py-4 font-semibold">Biaya</th>
                        <th class="px-5 py-4 font-semibold">Petugas / alat</th>
                        <th class="px-5 py-4 text-right font-semibold">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($rentals as $rental)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $rental->harvest_date->format('d/m/Y') }}</p>
                                <p class="mt-1 text-body">{{ $rental->farmer->nama_lengkap }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $rental->village }} · {{ $rental->farmer->no_hp }}</p>
                            </td>
                            <td class="px-5 py-4 text-body">
                                {{ number_format($rental->harvest_kg, 2, ',', '.') }} kg
                                <p class="mt-1 text-xs text-muted">{{ number_format($rental->bag_count, 0, ',', '.') }} karung</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-xs text-muted">Rp {{ number_format($rental->price_per_bag, 0, ',', '.') }} / karung</p>
                                <p class="mt-1 font-semibold text-ink">Rp {{ number_format($rental->total_amount, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs leading-5 text-body">
                                <p>Operator: {{ $rental->operator->nama_lengkap }}</p>
                                <p>Pembantu: {{ $rental->helper->nama_lengkap }}</p>
                                <p>Alat: {{ $rental->machine->asset_code }} — {{ $rental->machine->name }}</p>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" onsubmit="return confirm('Pastikan pembayaran sudah diterima dan data sudah benar. Tandai sebagai lunas?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-full bg-forest px-4 text-xs font-semibold text-white hover:bg-forest/90">Tandai lunas</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $rentals->links() }}</div>
@endsection
