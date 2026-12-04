@extends('layouts.admin')

@section('title', 'Manajemen Tarif — SIMPEC-H')
@section('eyebrow', 'Tarif per desa')
@section('heading', 'Manajemen tarif')
@section('description', 'Tarif berlaku per karung dan ditetapkan berdasarkan tanggal efektif. Perubahan tarif membuat riwayat baru; tarif penyewaan yang sudah dicatat tidak berubah.')

@section('content')
    <section class="mb-5 overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="new-tariff-heading">
        <header class="flex items-start gap-3 border-b border-admin-line bg-white px-5 py-5 sm:px-6">
            <span class="grid size-10 shrink-0 place-items-center rounded-admin-control bg-blue-50 text-admin-blue">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v18m5-14.5c0-1.4-1.8-2.5-5-2.5S7 5.1 7 6.5 8.8 9 12 9s5 1.1 5 2.5S15.2 14 12 14s-5 1.1-5 2.5S8.8 19 12 19s5-1.1 5-2.5"/></svg>
            </span>
            <div>
                <h2 id="new-tariff-heading" class="text-sm font-semibold text-admin-ink">Tetapkan tarif baru</h2>
                <p class="mt-1 text-xs leading-5 text-admin-muted">Atur harga per karung dan tanggal mulai berlaku untuk desa yang dipilih.</p>
            </div>
        </header>
        <form method="POST" action="{{ route('admin.tariffs.store') }}" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-[1.2fr_1fr_1fr_auto] sm:p-6">
            @csrf
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Desa
                <select name="village" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                    <option value="">Pilih desa</option>
                    @foreach ($villages as $village)
                        <option value="{{ $village }}" @selected(old('village') === $village)>{{ $village }}</option>
                    @endforeach
                </select>
                @error('village')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Tarif per karung (Rp)
                <input type="number" name="price_per_bag" value="{{ old('price_per_bag') }}" required min="1" max="1000000000" step="1" inputmode="numeric" placeholder="Contoh: 150000" class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('price_per_bag')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <label class="grid gap-2 text-sm font-medium text-admin-ink">
                Berlaku mulai
                <input type="date" name="effective_from" value="{{ old('effective_from', now()->toDateString()) }}" required class="min-h-11 rounded-admin-control border border-admin-line bg-white px-3.5 text-sm font-normal text-admin-ink outline-none transition hover:border-slate-300 focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                @error('effective_from')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
            </label>
            <div class="flex items-end sm:col-span-2 xl:col-span-1">
                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-admin-control bg-admin-blue px-5 text-sm font-medium text-white transition hover:bg-[#1765cc] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                    Simpan tarif
                </button>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-admin-card border border-admin-line bg-admin-surface" aria-labelledby="tariff-history-heading">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-admin-line px-5 py-4 sm:px-6">
            <div>
                <h2 id="tariff-history-heading" class="text-sm font-semibold text-admin-ink">Riwayat tarif</h2>
                <p class="mt-1 text-xs text-admin-muted">{{ number_format($tariffs->total(), 0, ',', '.') }} tarif tercatat · ubah langsung lalu simpan per baris.</p>
            </div>
            <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-medium text-admin-blue">Tarif per desa</span>
        </header>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-admin-page text-xs text-admin-muted">
                    <tr>
                        <th scope="col" class="px-5 py-4 font-medium">Desa</th>
                        <th scope="col" class="px-5 py-4 font-medium">Tarif per karung</th>
                        <th scope="col" class="px-5 py-4 font-medium">Tanggal efektif</th>
                        <th scope="col" class="px-5 py-4 font-medium">Dicatat oleh</th>
                        <th scope="col" class="px-5 py-4 text-right font-medium">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-line">
                    @forelse ($tariffs as $tariff)
                        <tr class="transition hover:bg-blue-50/30">
                            <td class="px-5 py-4">
                                <select form="tariff-form-{{ $tariff->id }}" name="village" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                                    @foreach ($villages as $village)
                                        <option value="{{ $village }}" @selected($tariff->village === $village)>{{ $village }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-5 py-4">
                                <label class="sr-only" for="tariff-price-{{ $tariff->id }}">Tarif per karung untuk {{ $tariff->village }}</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-admin-muted">Rp</span>
                                    <input id="tariff-price-{{ $tariff->id }}" form="tariff-form-{{ $tariff->id }}" type="number" name="price_per_bag" value="{{ $tariff->price_per_bag }}" required min="1" max="1000000000" step="1" class="min-h-10 w-44 rounded-admin-control border border-admin-line bg-white pl-9 pr-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <input form="tariff-form-{{ $tariff->id }}" type="date" name="effective_from" value="{{ $tariff->effective_from->toDateString() }}" required class="min-h-10 rounded-admin-control border border-admin-line bg-white px-3 text-sm text-admin-ink outline-none transition focus:border-admin-blue focus:ring-2 focus:ring-admin-blue/20">
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">{{ $tariff->creator?->nama_lengkap ?? '—' }}</td>
                            <td class="px-5 py-4 text-right">
                                <form id="tariff-form-{{ $tariff->id }}" method="POST" action="{{ route('admin.tariffs.update', $tariff) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="inline-flex min-h-9 items-center gap-1.5 rounded-admin-control px-3 text-xs font-medium text-admin-blue transition hover:bg-blue-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-admin-blue">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 9.5 17 19 7.5"/></svg>
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-admin-muted">Belum ada tarif. Tambahkan tarif agar penyewaan dapat dicatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($tariffs->hasPages())
            <div class="border-t border-admin-line px-5 py-4">{{ $tariffs->links() }}</div>
        @endif
    </section>
@endsection
