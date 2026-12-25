@extends('layouts.supervisor')

@section('title', 'Alat — SIMPEC-H')
@section('heading', 'Alat')
@section('deskripsi', 'Kelola status unit combine, catat tutup hari kerja beserta BBM dan lokasi alat, serta lihat riwayatnya pada detail setiap alat.')

@section('actions')
    <button type="button" data-open-dialog="closing-create-dialog" class="sup-btn-primary">
        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
        Catat Tutup Hari Kerja
    </button>
@endsection

@section('content')
    @php
        $rupiah = fn ($value): string => 'Rp '.number_format((int) $value, 0, ',', '.');
        $statusMeta = [
            'available' => ['Tersedia', 'bg-emerald-50 text-emerald-700'],
            'maintenance' => ['Perawatan', 'bg-sup-gold-soft text-sup-gold'],
            'inactive' => ['Tidak aktif', 'bg-slate-100 text-slate-600'],
        ];
    @endphp

    <section class="sup-card overflow-hidden" aria-labelledby="daftar-alat-title">
        <header class="border-b border-sup-line px-5 py-4">
            <h2 id="daftar-alat-title" class="text-sm font-bold text-sup-ink">Daftar Alat</h2>
            <p class="mt-1 text-xs text-sup-muted">{{ $machines->total() }} unit terdaftar · klik alat untuk melihat detail dan riwayat tutup hari kerjanya</p>
        </header>
        <div class="divide-y divide-sup-line">
            @forelse ($machines as $machine)
                @php($meta = $statusMeta[$machine->status] ?? [ucfirst($machine->status), 'bg-slate-100 text-slate-600'])
                <div class="grid gap-3 px-5 py-4 transition hover:bg-sup-page/50 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
                    <button type="button" data-open-dialog="machine-detail-{{ $machine->id }}" class="flex min-w-0 items-start gap-3 text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sup-primary" aria-label="Lihat detail {{ $machine->kode_unit }} — {{ $machine->nama }}">
                        <span class="sup-icon-chip mt-0.5 bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m1 10a2 2 0 1 0 0 .01M16 13a2 2 0 1 0 0 .01"/></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold text-sup-ink">{{ $machine->kode_unit }} — {{ $machine->nama }}</span>
                            <span class="mt-1 block text-xs text-sup-muted">{{ $machine->model ?: 'Model belum diisi' }}</span>
                            <span class="mt-2 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $meta[1] }}">
                                    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $meta[0] }}
                                </span>
                                @if ($machine->tutup_hari_kerja_count > 0)
                                    <span class="inline-flex min-h-6 items-center rounded-full bg-sup-page px-2.5 py-1 text-[11px] font-medium tabular-nums text-sup-muted">
                                        {{ $machine->tutup_hari_kerja_count }} tutup hari kerja · {{ $rupiah($machine->tutup_hari_kerja_sum_total_biaya) }}
                                    </span>
                                @endif
                            </span>
                        </span>
                    </button>
                    <div class="flex flex-wrap items-center gap-2 pl-13 lg:pl-0">
                        <button type="button" data-open-dialog="machine-detail-{{ $machine->id }}" class="sup-btn-secondary min-h-9 px-3.5">Detail</button>
                        <button type="button" data-open-dialog="status-{{ $machine->id }}" class="sup-btn-secondary min-h-9 px-3.5">Ubah Status</button>
                    </div>
                </div>
            @empty
                <p class="px-5 py-12 text-center text-sm text-sup-muted">Belum ada alat.</p>
            @endforelse
        </div>
    </section>
    <div class="mt-5">{{ $machines->links() }}</div>

    {{-- Popup catat tutup hari kerja --}}
    <dialog id="closing-create-dialog" data-dialog-backdrop class="sup-dialog" aria-labelledby="closing-create-title">
        <form method="POST" action="{{ route('supervisor.machines.tutup-hari-kerja') }}" class="p-5 sm:p-6">
            @csrf
            <h2 id="closing-create-title" class="text-base font-bold tracking-tight text-sup-ink">Catat Tutup Hari Kerja</h2>
            <p class="mt-1 text-sm leading-6 text-sup-muted">Catat pemakaian BBM, harga per liter, lokasi alat, dan jumlah karung pada akhir hari kerja.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="sup-label sm:col-span-2" for="closing-machine">Alat
                    <select id="closing-machine" name="alat_id" required class="sup-input">
                        <option value="">Pilih alat</option>
                        @foreach ($machines as $machine)<option value="{{ $machine->id }}" @selected(old('alat_id') == $machine->id)>{{ $machine->kode_unit }} — {{ $machine->nama }}</option>@endforeach
                    </select>
                    @error('alat_id')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <label class="sup-label" for="closing-date">Tanggal
                    <input id="closing-date" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="sup-input">
                    @error('tanggal')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <label class="sup-label" for="closing-bags">Jumlah karung
                    <input id="closing-bags" type="number" name="jumlah_karung" value="{{ old('jumlah_karung') }}" required min="0" max="1000000" inputmode="numeric" placeholder="0" class="sup-input tabular-nums">
                    @error('jumlah_karung')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <label class="sup-label" for="closing-fuel">Liter BBM
                    <input id="closing-fuel" type="number" name="liter_bbm" value="{{ old('liter_bbm') }}" required min="0.01" max="9999.99" step="0.01" inputmode="decimal" placeholder="Contoh: 25,5" class="sup-input tabular-nums">
                    @error('liter_bbm')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <label class="sup-label" for="closing-price">Harga per liter (Rp)
                    <input id="closing-price" type="number" name="harga_per_liter" value="{{ old('harga_per_liter') }}" required min="1" max="1000000" inputmode="numeric" placeholder="0" class="sup-input tabular-nums">
                    @error('harga_per_liter')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <p class="sm:col-span-2 rounded-sup-control bg-sup-page px-3 py-2.5 text-xs leading-5 text-sup-muted">Total biaya dihitung otomatis oleh server dari liter BBM × harga per liter, lalu disimpan sebagai snapshot.</p>
                <label class="sup-label" for="closing-lintang">Latitude
                    <input id="closing-lintang" type="number" name="lintang" value="{{ old('lintang') }}" min="-90" max="90" step="0.0000001" inputmode="decimal" placeholder="-3.7659500" required class="sup-input tabular-nums">
                    @error('lintang')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
                <label class="sup-label" for="closing-bujur">Longitude
                    <input id="closing-bujur" type="number" name="bujur" value="{{ old('bujur') }}" min="-180" max="180" step="0.0000001" inputmode="decimal" placeholder="114.6955115" required class="sup-input tabular-nums">
                    @error('bujur')<span class="sup-error">{{ $message }}</span>@enderror
                </label>
            </div>
            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                <button type="submit" class="sup-btn-primary">Simpan Tutup Hari Kerja</button>
            </div>
        </form>
    </dialog>

    @foreach ($machines as $machine)
        @php($meta = $statusMeta[$machine->status] ?? [ucfirst($machine->status), 'bg-slate-100 text-slate-600'])
        {{-- Popup detail alat + riwayat tutup hari kerja --}}
        <dialog id="machine-detail-{{ $machine->id }}" data-dialog-backdrop class="sup-dialog w-[min(44rem,calc(100vw-2rem))]" aria-labelledby="machine-detail-title-{{ $machine->id }}">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="sup-icon-chip bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 16h18M5 16l1-7h8l2 7M8 9V6h5v3m1 10a2 2 0 1 0 0 .01M16 13a2 2 0 1 0 0 .01"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <h2 id="machine-detail-title-{{ $machine->id }}" class="truncate text-base font-bold tracking-tight text-sup-ink">{{ $machine->kode_unit }} — {{ $machine->nama }}</h2>
                        <p class="mt-0.5 text-sm text-sup-muted">{{ $machine->model ?: 'Model belum diisi' }}</p>
                    </div>
                    <span class="inline-flex min-h-6 shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $meta[1] }}">
                        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $meta[0] }}
                    </span>
                </div>

                <dl class="mt-4 grid grid-cols-2 gap-2 text-xs sm:grid-cols-4">
                    @if ($machine->nomor_seri_mesin)
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">No. mesin</dt>
                            <dd class="mt-0.5 truncate font-semibold text-sup-ink">{{ $machine->nomor_seri_mesin }}</dd>
                        </div>
                    @endif
                    @if ($machine->nomor_seri_rangka)
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">No. rangka</dt>
                            <dd class="mt-0.5 truncate font-semibold text-sup-ink">{{ $machine->nomor_seri_rangka }}</dd>
                        </div>
                    @endif
                    @if ($machine->tahun_perolehan)
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                            <dt class="text-sup-muted">Tahun perolehan</dt>
                            <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink">{{ $machine->tahun_perolehan }}</dd>
                        </div>
                    @endif
                    @if ($machine->lintang_pangkalan && $machine->bujur_pangkalan)
                        <div class="rounded-sup-control bg-sup-page px-3 py-2.5 sm:col-span-2">
                            <dt class="text-sup-muted">Koordinat pool</dt>
                            <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink">{{ number_format((float) $machine->lintang_pangkalan, 8, '.', '') }}, {{ number_format((float) $machine->bujur_pangkalan, 8, '.', '') }}</dd>
                        </div>
                    @endif
                    <div class="rounded-sup-control bg-sup-page px-3 py-2.5">
                        <dt class="text-sup-muted">Total biaya tutup hari kerja</dt>
                        <dd class="mt-0.5 font-semibold tabular-nums text-sup-ink">{{ $rupiah($machine->tutup_hari_kerja_sum_total_biaya) }}</dd>
                    </div>
                </dl>

                <h3 class="mt-5 text-sm font-bold text-sup-ink">Riwayat tutup hari kerja {{ $machine->kode_unit }}</h3>
                <div class="mt-2 max-h-80 divide-y divide-sup-line overflow-y-auto rounded-sup-control border border-sup-line">
                    @forelse (($machineClosings->get($machine->id) ?? collect())->take(10) as $closing)
                        <div class="flex items-start justify-between gap-3 px-4 py-3 transition hover:bg-sup-page/50">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-sup-ink">{{ $closing->tanggal->locale('id')->translatedFormat('j M Y') }}</p>
                                <p class="mt-1 text-xs text-sup-muted">BBM {{ number_format((float) $closing->liter_bbm, 2, ',', '.') }} L × {{ $rupiah($closing->harga_per_liter) }}/L</p>
                                <p class="mt-0.5 text-xs text-sup-muted">{{ number_format($closing->jumlah_karung, 0, ',', '.') }} karung</p>
                                <p class="mt-0.5 text-[11px] tabular-nums text-sup-muted">{{ number_format((float) $closing->lintang, 7, '.', '') }}, {{ number_format((float) $closing->bujur, 7, '.', '') }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-bold tabular-nums text-sup-ink">{{ $rupiah($closing->total_biaya) }}</span>
                        </div>
                    @empty
                        <p class="px-4 py-8 text-center text-sm text-sup-muted">Belum ada tutup hari kerja tercatat untuk alat ini.</p>
                    @endforelse
                </div>
                @if (($machineClosings->get($machine->id) ?? collect())->count() > 10)
                    <p class="mt-2 text-[11px] text-sup-muted">Menampilkan 10 tutup hari kerja terakhir dari {{ $machine->tutup_hari_kerja_count }} pencatatan · total {{ $rupiah($machine->tutup_hari_kerja_sum_total_biaya) }}.</p>
                @endif

                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Tutup</button>
                    <button type="button" data-close-dialog data-open-dialog="status-{{ $machine->id }}" class="sup-btn-secondary">Ubah Status</button>
                    <button type="button" data-close-dialog data-open-dialog="closing-create-dialog" data-preset-machine="{{ $machine->id }}" data-preset-machine-for="closing-create-dialog" class="sup-btn-primary">Catat Tutup Hari Kerja Alat Ini</button>
                </div>
            </div>
        </dialog>

        {{-- Popup ubah status --}}
        <dialog id="status-{{ $machine->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="status-title-{{ $machine->id }}">
            <form method="POST" action="{{ route('supervisor.machines.status', $machine) }}" class="p-5 sm:p-6">
                @csrf @method('PATCH')
                <h3 id="status-title-{{ $machine->id }}" class="text-base font-bold tracking-tight text-sup-ink">Ubah status alat</h3>
                <p class="mt-1 text-sm text-sup-muted">{{ $machine->kode_unit }} — {{ $machine->nama }}</p>
                <label class="sup-label mt-4" for="status-value-{{ $machine->id }}">Status alat
                    <select id="status-value-{{ $machine->id }}" name="status" required class="sup-input">
                        <option value="available" @selected($machine->status === 'available')>Tersedia</option>
                        <option value="maintenance" @selected($machine->status === 'maintenance')>Perawatan</option>
                        <option value="inactive" @selected($machine->status === 'inactive')>Tidak aktif</option>
                    </select>
                </label>
                <p class="mt-2 text-[11px] leading-4 text-sup-muted">Alat berstatus tidak aktif tidak dapat dipilih pada jadwal baru.</p>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                    <button type="submit" class="sup-btn-primary">Simpan Status</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endsection
