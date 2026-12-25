@extends('layouts.supervisor')

@section('title', 'Pemanenan — SIMPEC-H')
@section('heading', 'Pemanenan')
@section('description', 'Tinjau pengajuan petani, tetapkan staf dan alat, lalu buat jadwal yang disepakati.')

@section('content')
    @php
        $initialsOf = fn (?string $name): string => collect(preg_split('/\s+/', trim((string) $name)))
            ->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: '?';
    @endphp

    <nav class="mb-5 flex gap-2 overflow-x-auto pb-1" aria-label="Filter status pengajuan">
        @foreach (['' => 'Semua', 'pending' => 'Menunggu', 'scheduled' => 'Terjadwal', 'rejected' => 'Ditolak', 'completed' => 'Selesai'] as $value => $label)
            <a href="{{ route('supervisor.harvests.index', $value ? ['status' => $value] : []) }}" @class(['sup-tab', 'is-active' => $status === $value]) @if ($status === $value) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    <section class="grid gap-4">
        @forelse ($requests as $request)
            <article class="sup-card p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-sup-primary-soft text-[11px] font-bold text-sup-primary-hover" aria-hidden="true">
                            {{ $initialsOf($request->farmer->nama_lengkap) }}
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-sm font-bold text-sup-ink">{{ $request->farmer->nama_lengkap }}</h2>
                            <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-sup-muted">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/></svg>
                                    {{ $request->desa }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>
                                    {{ $request->tanggal_diinginkan->locale('id')->translatedFormat('j M Y') }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <x-admin.status-badge
                        :status="$request->status"
                        :label="match ($request->status) {
                            \App\Models\HarvestRequest::STATUS_PENDING => 'Menunggu',
                            \App\Models\HarvestRequest::STATUS_SCHEDULED => 'Terjadwal',
                            \App\Models\HarvestRequest::STATUS_REJECTED => 'Ditolak',
                            \App\Models\HarvestRequest::STATUS_COMPLETED => 'Selesai',
                            \App\Models\HarvestRequest::STATUS_APPROVED => 'Disetujui',
                            default => null,
                        }"
                        class="shrink-0"
                    />
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sup-page px-3 py-1.5 text-xs font-medium text-sup-ink">
                        <span class="text-sup-muted">Estimasi hasil</span>
                        <strong class="tabular-nums">{{ number_format((float) $request->perkiraan_kg, 0, ',', '.') }} kg</strong>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-sup-page px-3 py-1.5 text-xs font-medium text-sup-ink">
                        <span class="text-sup-muted">Perkiraan karung</span>
                        <strong class="tabular-nums">{{ number_format((int) $request->perkiraan_jumlah_karung, 0, ',', '.') }} karung</strong>
                    </span>
                </div>

                @if ($request->catatan)
                    <p class="mt-3 rounded-sup-control bg-sup-page px-3.5 py-2.5 text-xs leading-5 text-sup-muted">{{ $request->catatan }}</p>
                @endif

                @if ($request->status === \App\Models\HarvestRequest::STATUS_PENDING)
                    <form id="approve-form-{{ $request->id }}" method="POST" action="{{ route('supervisor.harvests.approve', $request) }}" class="mt-5 border-t border-sup-line pt-5">
                        @csrf @method('PATCH')
                        <p class="mb-3 text-xs font-semibold text-sup-ink">Tetapkan petugas, alat, dan jadwal</p>
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            <label class="sup-label" for="operator-{{ $request->id }}">Operator
                                <select id="operator-{{ $request->id }}" name="operator_id" required class="sup-input">
                                    <option value="">Pilih operator</option>
                                    @foreach ($operators as $operator)<option value="{{ $operator->id }}">{{ $operator->nama_lengkap }}</option>@endforeach
                                </select>
                            </label>
                            <label class="sup-label" for="helper-{{ $request->id }}">Pembantu operator
                                <select id="helper-{{ $request->id }}" name="pembantu_id" required class="sup-input">
                                    <option value="">Pilih pembantu</option>
                                    @foreach ($helpers as $helper)<option value="{{ $helper->id }}">{{ $helper->nama_lengkap }}</option>@endforeach
                                </select>
                            </label>
                            <label class="sup-label" for="machine-{{ $request->id }}">Alat
                                <select id="machine-{{ $request->id }}" name="alat_id" required class="sup-input">
                                    <option value="">Pilih alat</option>
                                    @foreach ($machines as $machine)<option value="{{ $machine->id }}">{{ $machine->kode_unit }} — {{ $machine->nama }}{{ $machine->status === \App\Models\Machine::STATUS_MAINTENANCE ? ' (perawatan)' : '' }}</option>@endforeach
                                </select>
                            </label>
                            <label class="sup-label" for="scheduled-{{ $request->id }}">Waktu jadwal
                                <input id="scheduled-{{ $request->id }}" type="datetime-local" name="dijadwalkan_pada" required class="sup-input">
                            </label>
                        </div>
                        <div class="mt-4 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" data-open-dialog="reject-{{ $request->id }}" class="sup-btn-danger">Tolak Pengajuan</button>
                            <button type="button" data-approve-open data-approve-form="approve-form-{{ $request->id }}" data-approve-dialog="approve-confirm-{{ $request->id }}" class="sup-btn-primary sm:min-w-36">Setujui &amp; Jadwalkan</button>
                        </div>
                    </form>

                    <dialog id="reject-{{ $request->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="reject-title-{{ $request->id }}">
                        <form method="POST" action="{{ route('supervisor.harvests.reject', $request) }}" class="p-5 sm:p-6">
                            @csrf @method('PATCH')
                            <h3 id="reject-title-{{ $request->id }}" class="text-base font-bold tracking-tight text-sup-ink">Tolak pengajuan?</h3>
                            <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pengajuan {{ $request->farmer->nama_lengkap }} akan ditandai ditolak. Beri alasan agar petani memahami keputusannya.</p>
                            <label class="sup-label mt-4" for="reject-catatan-{{ $request->id }}">Alasan penolakan
                                <textarea id="reject-catatan-{{ $request->id }}" name="catatan_keputusan" required maxlength="2000" rows="4" placeholder="Tulis alasan penolakan…" class="sup-input"></textarea>
                            </label>
                            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <button type="button" data-close-dialog class="sup-btn-secondary">Batal</button>
                                <button type="submit" class="sup-btn-primary-solid-danger">Tolak Pengajuan</button>
                            </div>
                        </form>
                    </dialog>

                    <dialog id="approve-confirm-{{ $request->id }}" data-dialog-backdrop class="sup-dialog" aria-labelledby="approve-title-{{ $request->id }}">
                        <div class="p-5 sm:p-6">
                            <h3 id="approve-title-{{ $request->id }}" class="text-base font-bold tracking-tight text-sup-ink">Setujui pengajuan ini?</h3>
                            <p class="mt-1.5 text-sm leading-6 text-sup-muted">Pengajuan {{ $request->farmer->nama_lengkap }} akan dijadwalkan dengan penugasan berikut:</p>
                            <dl class="mt-4 space-y-2 rounded-sup-control bg-sup-page px-4 py-3 text-sm">
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Operator</dt><dd class="text-right font-semibold text-sup-ink" data-summary="operator">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Pembantu</dt><dd class="text-right font-semibold text-sup-ink" data-summary="helper">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Alat</dt><dd class="text-right font-semibold text-sup-ink" data-summary="machine">Belum dipilih</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-sup-muted">Jadwal</dt><dd class="text-right font-semibold text-sup-ink" data-summary="scheduled">Belum dipilih</dd></div>
                            </dl>
                            <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <button type="button" data-close-dialog class="sup-btn-secondary">Periksa Lagi</button>
                                <button type="button" data-approve-submit="approve-form-{{ $request->id }}" class="sup-btn-primary">Ya, Setujui &amp; Jadwalkan</button>
                            </div>
                        </div>
                    </dialog>
                @endif
            </article>
        @empty
            <div class="sup-card border-dashed px-5 py-14 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-sup-primary-soft text-sup-primary" aria-hidden="true">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M5 8l7-5 7 5M7 21h10"/></svg>
                </span>
                <p class="mt-3 text-sm font-semibold text-sup-ink">Belum ada pengajuan panen</p>
                <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-sup-muted">Pengajuan baru dari petani akan tampil di sini untuk ditinjau.</p>
                <a href="{{ route('supervisor.harvests.schedule') }}" class="sup-btn-primary mt-4">Buat Jadwal Panen</a>
            </div>
        @endforelse
    </section>
    <div class="mt-5">{{ $requests->links() }}</div>
@endsection
