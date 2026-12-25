@extends('layouts.supervisor')

@section('title', 'Verifikasi Pembayaran — SIMPEC-H')
@section('heading', 'Verifikasi pembayaran')
@section('description', 'Periksa hasil panen, jumlah karung, tarif, total biaya, dan petugas sebelum menandai pembayaran sebagai lunas. Tindakan ini tercatat bersama akun pengawas dan waktu verifikasi.')

@section('content')
    @php
        $rupiah = fn ($value): string => 'Rp '.number_format((int) $value, 0, ',', '.');
        $initialsOf = fn (?string $name): string => collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: '?';
    @endphp

    <div class="mb-5 flex flex-wrap items-center gap-2 text-sm text-sup-muted">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-sup-gold-soft px-3 py-1.5 text-xs font-semibold text-sup-gold">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 7v5l3 2"/><circle cx="12" cy="12" r="9"/></svg>
            {{ $rentals->total() }} tagihan menunggu verifikasi
        </span>
        <span class="text-xs">Pembayaran tunai yang sudah diterima dapat langsung ditandai lunas di sini.</span>
    </div>

    {{-- Kartu untuk layar kecil --}}
    <section class="grid gap-3 md:hidden" aria-label="Tagihan menunggu verifikasi">
        @forelse ($rentals as $rental)
            <article class="sup-card p-4">
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover" aria-hidden="true">
                        {{ $initialsOf($rental->farmer->nama_lengkap) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-sm font-bold text-sup-ink">{{ $rental->farmer->nama_lengkap }}</h2>
                        <p class="mt-0.5 text-xs text-sup-muted">{{ $rental->tanggal_panen->locale('id')->translatedFormat('j M Y') }} · {{ $rental->desa }}</p>
                        @if ($rental->farmer->no_hp)
                            <p class="mt-0.5 text-xs tabular-nums text-sup-muted">{{ $rental->farmer->no_hp }}</p>
                        @endif
                    </div>
                    <x-admin.status-badge status="pending" label="Menunggu" class="shrink-0" />
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-2 text-xs">
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Jumlah karung</dt>
                        <dd class="mt-0.5 font-bold tabular-nums text-sup-ink">{{ number_format($rental->jumlah_karung, 0, ',', '.') }} karung</dd>
                    </div>
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Tarif per karung</dt>
                        <dd class="mt-0.5 font-bold tabular-nums text-sup-ink">{{ $rupiah($rental->harga_per_karung) }}</dd>
                    </div>
                </dl>

                <div class="mt-3 flex items-end justify-between gap-3">
                    <p class="text-xs text-sup-muted">Total tagihan</p>
                    <p class="text-lg font-bold tabular-nums tracking-tight text-sup-ink">{{ $rupiah($rental->total_biaya) }}</p>
                </div>

                <ul class="mt-3 space-y-1 border-t border-sup-line pt-3 text-xs leading-5 text-sup-muted">
                    <li><span class="font-medium text-sup-ink">Operator:</span> {{ $rental->operator->nama_lengkap }}</li>
                    <li><span class="font-medium text-sup-ink">Pembantu:</span> {{ $rental->helper->nama_lengkap }}</li>
                    <li><span class="font-medium text-sup-ink">Alat:</span> {{ $rental->machine->kode_unit }} — {{ $rental->machine->nama }}</li>
                </ul>

                <button type="button" data-open-dialog="paid-mobile-{{ $rental->id }}" class="sup-btn-primary mt-4 w-full">Tandai Lunas</button>
                <dialog id="paid-mobile-{{ $rental->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="paid-mobile-title-{{ $rental->id }}">
                    <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" class="p-5 sm:p-6">
                        @csrf @method('PATCH')
                        <h3 id="paid-mobile-title-{{ $rental->id }}" class="text-base font-bold tracking-tight text-sup-ink">Tandai pembayaran lunas?</h3>
                        <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pembayaran {{ $rental->farmer->nama_lengkap }} sebesar <strong class="text-sup-ink">{{ $rupiah($rental->total_biaya) }}</strong> ({{ number_format($rental->jumlah_karung, 0, ',', '.') }} karung) akan ditandai lunas dan tercatat atas nama Anda.</p>
                        <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                            <button type="submit" class="sup-btn-primary">Ya, Tandai Lunas</button>
                        </div>
                    </form>
                </dialog>
            </article>
        @empty
            <div class="sup-card border-dashed px-5 py-12 text-center">
                <p class="text-sm font-semibold text-sup-ink">Tidak ada yang menunggu verifikasi</p>
                <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-sup-muted">Semua pembayaran tunai sudah ditandai lunas.</p>
            </div>
        @endforelse
    </section>

    {{-- Tabel untuk layar menengah ke atas --}}
    <section class="sup-card hidden overflow-hidden md:block" aria-label="Tagihan menunggu verifikasi">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Tanggal / Petani</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Jumlah Karung</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Biaya</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Petugas / Alat</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sup-line">
                    @forelse ($rentals as $rental)
                        <tr class="align-top transition hover:bg-sup-page/60">
                            <td class="px-5 py-4">
                                <p class="font-bold text-sup-ink">{{ $rental->tanggal_panen->locale('id')->translatedFormat('j M Y') }}</p>
                                <p class="mt-1 text-sup-muted">{{ $rental->farmer->nama_lengkap }}</p>
                                <p class="mt-1 text-xs text-sup-muted">{{ $rental->desa }} · {{ $rental->farmer->no_hp }}</p>
                            </td>
                            <td class="px-5 py-4 tabular-nums text-sup-ink">
                                {{ number_format($rental->jumlah_karung, 0, ',', '.') }} karung
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-xs tabular-nums text-sup-muted">{{ $rupiah($rental->harga_per_karung) }} / karung</p>
                                <p class="mt-1 font-bold tabular-nums text-sup-ink">{{ $rupiah($rental->total_biaya) }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs leading-5 text-sup-muted">
                                <p><span class="font-medium text-sup-ink">Operator:</span> {{ $rental->operator->nama_lengkap }}</p>
                                <p><span class="font-medium text-sup-ink">Pembantu:</span> {{ $rental->helper->nama_lengkap }}</p>
                                <p><span class="font-medium text-sup-ink">Alat:</span> {{ $rental->machine->kode_unit }} — {{ $rental->machine->nama }}</p>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" data-open-dialog="paid-desktop-{{ $rental->id }}" class="sup-btn-primary min-h-9 px-3">Tandai Lunas</button>
                                <dialog id="paid-desktop-{{ $rental->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="paid-desktop-title-{{ $rental->id }}">
                                    <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" class="p-5 sm:p-6">
                                        @csrf @method('PATCH')
                                        <h3 id="paid-desktop-title-{{ $rental->id }}" class="text-base font-bold tracking-tight text-sup-ink">Tandai pembayaran lunas?</h3>
                                        <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pembayaran {{ $rental->farmer->nama_lengkap }} sebesar <strong class="text-sup-ink">{{ $rupiah($rental->total_biaya) }}</strong> ({{ number_format($rental->jumlah_karung, 0, ',', '.') }} karung) akan ditandai lunas dan tercatat atas nama Anda.</p>
                                        <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                            <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                            <button type="submit" class="sup-btn-primary">Ya, Tandai Lunas</button>
                                        </div>
                                    </form>
                                </dialog>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-sup-muted">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <div class="mt-5">{{ $rentals->links() }}</div>
@endsection
