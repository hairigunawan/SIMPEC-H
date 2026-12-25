@extends('layouts.supervisor')

@section('title', 'Keuangan — SIMPEC-H')
@section('heading', 'Keuangan')
@section('description', 'Pantau pembagian bagi hasil, pembayaran tertunda, lunas, terlambat, dan laporan keuangan.')

@section('content')
    @php
        $rupiah = fn ($value): string => 'Rp '.number_format((int) $value, 0, ',', '.');
        $summaryCards = [
            ['Menunggu', $rupiah($summary['pending']), 'Tagihan yang belum dibayar', 'bg-sup-gold-soft text-sup-gold', 'M12 7v5l3 2M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z'],
            ['Lunas', $rupiah($summary['paid']), 'Pembayaran terverifikasi', 'bg-emerald-50 text-emerald-700', 'M6 3h12v18l-3-2-3 2-3-2-3 2V3ZM9 8h6M9 12h6'],
            ['Terlambat bayar', $rupiah($summary['overdue']), 'Melewati 30 hari sejak panen', 'bg-red-50 text-red-600', 'M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z'],
        ];
    @endphp

    <div class="mb-5 grid gap-3 sm:grid-cols-3">
        @foreach ($summaryCards as [$label, $value, $note, $chipClass, $icon])
            <article class="sup-card min-w-0 p-4 sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="pt-1 text-xs font-medium text-sup-muted">{{ $label }}</p>
                    <span class="sup-icon-chip size-8 rounded-lg {{ $chipClass }}" aria-hidden="true">
                        <svg class="size-[17px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                    </span>
                </div>
                <p class="mt-2 text-xl font-bold tracking-tight text-sup-ink tabular-nums sm:text-2xl">{{ $value }}</p>
                <p class="mt-1.5 text-[11px] leading-4 text-sup-muted">{{ $note }}</p>
            </article>
        @endforeach
    </div>

    <nav class="mb-5 flex flex-wrap items-center gap-2" aria-label="Tab keuangan">
        <div class="flex gap-2 overflow-x-auto pb-1">
            @foreach (['all' => 'Semua', 'pending' => 'Tertunda', 'paid' => 'Lunas', 'overdue' => 'Lupa bayar', 'share' => 'Pembagian'] as $value => $label)
                <a href="{{ route('supervisor.finance.index', $value === 'all' ? [] : ['tab' => $value]) }}" @class(['sup-tab', 'is-active' => $tab === $value]) @if ($tab === $value) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('supervisor.finance.export') }}" class="sup-btn-secondary ml-auto">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            Unduh Laporan CSV
        </a>
    </nav>

    @if ($tab === 'share')
        <section class="sup-card overflow-hidden" aria-label="Pembagian bagi hasil">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Penyewaan</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Pengawas</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Operator</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Pengarungan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sup-line">
                        @forelse ($shareRows as $row)
                            <tr class="transition hover:bg-sup-page/60">
                                <td class="px-5 py-3.5 font-semibold tabular-nums text-sup-ink">SWH-{{ str_pad((string) $row['rental']->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-3.5 text-sup-muted">{{ $row['rental']->farmer->nama_lengkap }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink">{{ $rupiah($row['bagian_pengawas']) }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink">{{ $rupiah($row['bagian_operator']) }}</td>
                                <td class="px-5 py-3.5 text-right tabular-nums text-sup-ink">{{ $rupiah($row['bagian_pembantu']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-14 text-center text-sm text-sup-muted">Belum ada pembagian dari pembayaran lunas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section class="sup-card overflow-hidden" aria-label="Daftar tagihan">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-sup-page text-[10px] uppercase tracking-[0.1em] text-sup-muted">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Petani</th>
                            <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Desa</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Total</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sup-line">
                        @forelse ($rentals as $rental)
                            @php($isOverdue = $rental->status_pembayaran !== 'paid' && $rental->tanggal_panen->lte(now()->subDays(30)))
                            <tr class="transition hover:bg-sup-page/60">
                                <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-sup-muted">{{ $rental->tanggal_panen->locale('id')->translatedFormat('j M Y') }}</td>
                                <td class="px-5 py-3.5 font-semibold text-sup-ink">{{ $rental->farmer->nama_lengkap }}</td>
                                <td class="hidden px-5 py-3.5 text-sup-muted md:table-cell">{{ $rental->desa }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right font-bold tabular-nums text-sup-ink">{{ $rupiah($rental->total_biaya) }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($rental->status_pembayaran === 'paid')
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <x-admin.status-badge status="paid" />
                                            @if ($rental->status === \App\Models\Rental::STATUS_COMPLETED)
                                                <x-admin.status-badge status="completed" />
                                            @endif
                                        </div>
                                    @elseif ($isOverdue)
                                        <x-admin.status-badge status="overdue" label="Lupa bayar" />
                                    @else
                                        <x-admin.status-badge status="pending" label="Tertunda" />
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($rental->status_pembayaran !== 'paid')
                                        <button type="button" data-open-dialog="paid-finance-{{ $rental->id }}" class="sup-btn-primary min-h-9 px-3">Tandai Lunas</button>
                                        <dialog id="paid-finance-{{ $rental->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="paid-finance-title-{{ $rental->id }}">
                                            <form method="POST" action="{{ route('supervisor.payments.paid', $rental) }}" class="p-5 sm:p-6">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="from" value="finance">
                                                <input type="hidden" name="tab" value="{{ $tab === 'share' ? 'all' : $tab }}">
                                                <h3 id="paid-finance-title-{{ $rental->id }}" class="text-base font-bold tracking-tight text-sup-ink">Tandai pembayaran lunas?</h3>
                                                <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pastikan pembayaran {{ $rental->farmer->nama_lengkap }} sebesar <strong class="text-sup-ink">{{ $rupiah($rental->total_biaya) }}</strong> sudah diterima. Tindakan ini tercatat bersama akun dan waktu verifikasi Anda.</p>
                                                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                                    <button type="submit" class="sup-btn-primary">Ya, Tandai Lunas</button>
                                                </div>
                                            </form>
                                        </dialog>
                                    @elseif ($rental->status === \App\Models\Rental::STATUS_COMPLETED)
                                        <div class="flex flex-col items-end gap-1.5">
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-sup-muted">
                                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                                Selesai{{ $rental->selesai_pada ? ' '.$rental->selesai_pada->locale('id')->translatedFormat('j M Y') : '' }}
                                            </span>
                                            @if ($rental->bukti_foto)
                                                <a href="{{ route('supervisor.rentals.proof', $rental) }}" target="_blank" rel="noopener" class="sup-btn-secondary min-h-8 px-2.5 text-[11px]">Lihat Bukti</a>
                                            @endif
                                        </div>
                                    @else
                                        <button type="button" data-open-dialog="complete-finance-{{ $rental->id }}" class="sup-btn-primary min-h-9 px-3">Selesaikan Penyewaan</button>
                                        <dialog id="complete-finance-{{ $rental->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="complete-finance-title-{{ $rental->id }}">
                                            <form method="POST" action="{{ route('supervisor.rentals.complete', $rental) }}" enctype="multipart/form-data" class="p-5 sm:p-6">
                                                @csrf @method('PATCH')
                                                <h3 id="complete-finance-title-{{ $rental->id }}" class="text-base font-bold tracking-tight text-sup-ink">Selesaikan penyewaan?</h3>
                                                <p class="mt-1.5 text-sm leading-6 text-sup-muted">Penyewaan {{ $rental->farmer->nama_lengkap }} sebesar <strong class="text-sup-ink">{{ $rupiah($rental->total_biaya) }}</strong> sudah lunas. Tandai penyewaan ini selesai setelah seluruh pekerjaan dan bukti selesai diverifikasi.</p>
                                                <label class="sup-label mt-4" for="complete-proof-{{ $rental->id }}">Foto bukti penyelesaian <span>(opsional)</span>
                                                    <input id="complete-proof-{{ $rental->id }}" type="file" name="bukti_foto" accept="image/png,image/jpeg,image/webp" class="sup-input py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-sup-primary-soft file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sup-primary-hover">
                                                    <span>Format JPG, PNG, atau WebP. Ukuran terbesar 5 MB.</span>
                                                    @error('bukti_foto')<span class="sup-error">{{ $message }}</span>@enderror
                                                </label>
                                                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                                    <button type="submit" class="sup-btn-primary">Ya, Selesaikan</button>
                                                </div>
                                            </form>
                                        </dialog>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-14 text-center text-sm text-sup-muted">Tidak ada data keuangan untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <div class="mt-5">{{ $rentals->links() }}</div>
    @endif
@endsection
