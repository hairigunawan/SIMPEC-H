@extends('layouts.admin')

@section('title', 'Manajemen Tarif — SIMPEC-H')
@section('eyebrow', 'Tarif per desa')
@section('heading', 'Manajemen tarif')
@section('description', 'Tarif berlaku per karung dan ditetapkan berdasarkan tanggal efektif. Perubahan tarif membuat riwayat baru; tarif penyewaan yang sudah dicatat tidak berubah.')

@section('content')
    <section class="mb-7 rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-8" aria-labelledby="new-tariff-heading">
        <h2 id="new-tariff-heading" class="text-lg font-semibold text-ink">Tetapkan tarif baru</h2>
        <form method="POST" action="{{ route('admin.tariffs.store') }}" class="mt-5 grid gap-4 md:grid-cols-4">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-ink">
                Desa
                <select name="village" required class="min-h-11 rounded-xl border border-line bg-white px-4 font-normal">
                    <option value="">Pilih desa</option>
                    @foreach ($villages as $village)
                        <option value="{{ $village }}" @selected(old('village') === $village)>{{ $village }}</option>
                    @endforeach
                </select>
                @error('village')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Tarif per karung (Rp)
                <input type="number" name="price_per_bag" value="{{ old('price_per_bag') }}" required min="1" max="1000000000" step="1" inputmode="numeric" class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('price_per_bag')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-ink">
                Berlaku mulai
                <input type="date" name="effective_from" value="{{ old('effective_from', now()->toDateString()) }}" required class="min-h-11 rounded-xl border border-line px-4 font-normal">
                @error('effective_from')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
            </label>
            <div class="flex items-end">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-forest px-5 text-sm font-semibold text-white hover:bg-forest/90">Simpan tarif</button>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm" aria-labelledby="tariff-history-heading">
        <div class="border-b border-line px-5 py-4">
            <h2 id="tariff-history-heading" class="font-semibold text-ink">Riwayat tarif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-paper text-xs uppercase tracking-wide text-muted">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Desa</th>
                        <th class="px-5 py-4 font-semibold">Tarif per karung</th>
                        <th class="px-5 py-4 font-semibold">Tanggal efektif</th>
                        <th class="px-5 py-4 font-semibold">Dicatat oleh</th>
                        <th class="px-5 py-4 text-right font-semibold">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($tariffs as $tariff)
                        <tr>
                            <td class="px-5 py-4">
                                <select form="tariff-form-{{ $tariff->id }}" name="village" required class="min-h-10 rounded-xl border border-line bg-white px-3 text-sm">
                                    @foreach ($villages as $village)
                                        <option value="{{ $village }}" @selected($tariff->village === $village)>{{ $village }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-price-{{ $tariff->id }}">Tarif per karung untuk {{ $tariff->village }}</label>
                                <input id="tariff-price-{{ $tariff->id }}" form="tariff-form-{{ $tariff->id }}" type="number" name="price_per_bag" value="{{ $tariff->price_per_bag }}" required min="1" max="1000000000" step="1" class="min-h-10 w-40 rounded-xl border border-line px-3 text-sm">
                            </td>
                            <td class="px-5 py-4">
                                <input form="tariff-form-{{ $tariff->id }}" type="date" name="effective_from" value="{{ $tariff->effective_from->toDateString() }}" required class="min-h-10 rounded-xl border border-line px-3 text-sm">
                            </td>
                            <td class="px-5 py-4 text-body">{{ $tariff->creator?->nama_lengkap ?? '—' }}</td>
                            <td class="px-5 py-4 text-right">
                                <form id="tariff-form-{{ $tariff->id }}" method="POST" action="{{ route('admin.tariffs.update', $tariff) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex min-h-9 items-center rounded-full border border-line px-4 text-xs font-semibold text-ink hover:bg-paper">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-muted">Belum ada tarif. Tambahkan tarif agar penyewaan dapat dicatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-5">{{ $tariffs->links() }}</div>
@endsection
