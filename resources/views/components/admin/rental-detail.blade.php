@props(['rental'])

@php
    $dialogId = 'rental-detail-'.$rental->id;
    $code = 'SWH-'.str_pad((string) $rental->id, 5, '0', STR_PAD_LEFT);
    $farmer = $rental->farmer;
    $hasGatewayInfo = filled($rental->midtrans_order_id) || filled($rental->midtrans_payment_type) || filled($rental->midtrans_status);
@endphp

<button
    type="button"
    data-open-dialog="{{ $dialogId }}"
    aria-haspopup="dialog"
    class="inline-flex min-h-9 items-center gap-1.5 whitespace-nowrap rounded-admin-control border border-admin-line px-3 text-xs font-semibold text-admin-ink transition hover:border-admin-ink/20 hover:bg-admin-page focus:outline-none focus:ring-2 focus:ring-admin-blue/15"
>
    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12S6 4.5 12 4.5 21.5 12 21.5 12 18 19.5 12 19.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>
    Detail
</button>

<dialog
    id="{{ $dialogId }}"
    data-dialog-backdrop
    aria-labelledby="{{ $dialogId }}-title"
    class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[min(36rem,calc(100vw-2rem))] overflow-y-auto rounded-admin-card border border-admin-line bg-admin-surface p-0 shadow-2xl backdrop:bg-slate-950/60"
>
    <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-4 border-b border-admin-line pb-4">
            <div class="min-w-0">
                <h2 id="{{ $dialogId }}-title" class="text-base font-semibold tracking-tight text-admin-ink">Detail penyewaan</h2>
                <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-admin-muted">
                    <span class="font-semibold text-admin-ink">{{ $code }}</span>
                    <x-admin.status-badge :status="$rental->payment_status" />
                </p>
            </div>
            <button type="button" data-close-dialog class="grid size-9 shrink-0 place-items-center rounded-admin-control border border-admin-line text-admin-muted transition hover:bg-admin-page hover:text-admin-ink focus:outline-none focus:ring-2 focus:ring-admin-blue/15" aria-label="Tutup detail penyewaan {{ $code }}">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <div class="mt-5 rounded-admin-card bg-admin-page px-4 py-4">
            <p class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Total biaya</p>
            <p class="mt-1 text-2xl font-semibold tracking-tight tabular-nums text-admin-ink">Rp {{ number_format((int) $rental->total_amount, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs tabular-nums text-admin-muted">Rp {{ number_format((int) $rental->price_per_bag, 0, ',', '.') }} / karung &times; {{ number_format((int) $rental->bag_count, 0, ',', '.') }} karung &middot; snapshot tarif saat pencatatan</p>
        </div>

        <dl class="mt-5 grid gap-x-6 gap-y-5 sm:grid-cols-2">
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Petani</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink">{{ $farmer?->nama_lengkap ?? '—' }}</dd>
                <dd class="mt-0.5 text-xs text-admin-muted">{{ $farmer?->desa ?: $rental->village }}<span aria-hidden="true"> &middot; </span>HP: {{ $farmer?->no_hp ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Panen &amp; lahan</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink">{{ $rental->harvest_date?->locale('id')->translatedFormat('j F Y') ?? '—' }}</dd>
                <dd class="mt-0.5 text-xs text-admin-muted">
                    {{ $rental->village }}<span aria-hidden="true"> &middot; </span>
                    @if ($farmer?->latitude && $farmer?->longitude)
                        {{ $farmer->latitude }}, {{ $farmer->longitude }}
                    @else
                        Titik lahan belum dicatat
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Hasil panen</dt>
                <dd class="mt-1.5 text-sm font-medium tabular-nums text-admin-ink">{{ number_format((float) $rental->harvest_kg, 2, ',', '.') }} kg</dd>
                <dd class="mt-0.5 text-xs tabular-nums text-admin-muted">{{ number_format((int) $rental->bag_count, 0, ',', '.') }} karung</dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Alat</dt>
                <dd class="mt-1.5 text-sm font-medium text-admin-ink">{{ $rental->machine ? trim($rental->machine->unit_code.' — '.$rental->machine->name, ' —') : '—' }}</dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Petugas</dt>
                <dd class="mt-1.5 text-sm text-admin-ink">Pengawas: <span class="font-medium">{{ $rental->supervisor?->nama_lengkap ?? '—' }}</span></dd>
                <dd class="mt-0.5 text-sm text-admin-ink">Operator: <span class="font-medium">{{ $rental->operator?->nama_lengkap ?? '—' }}</span></dd>
                <dd class="mt-0.5 text-sm text-admin-ink">Pembantu: <span class="font-medium">{{ $rental->helper?->nama_lengkap ?? '—' }}</span></dd>
            </div>
            <div>
                <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Pembayaran</dt>
                <dd class="mt-1.5 text-sm text-admin-ink">
                    @if ($rental->paymentVerifier)
                        Diverifikasi <span class="font-medium">{{ $rental->paymentVerifier->nama_lengkap }}</span>
                    @else
                        Belum diverifikasi pengawas
                    @endif
                </dd>
                <dd class="mt-0.5 text-xs text-admin-muted">{{ $rental->paid_at?->locale('id')->translatedFormat('j M Y H:i') ?? 'Belum ada waktu lunas' }}</dd>
                @if ($hasGatewayInfo)
                    <dd class="mt-0.5 text-xs text-admin-muted">
                        Gateway: {{ $rental->midtrans_payment_type ?: '—' }}<span aria-hidden="true"> &middot; </span>{{ $rental->midtrans_status ?: '—' }}
                    </dd>
                    @if ($rental->midtrans_order_id)
                        <dd class="mt-0.5 break-all text-xs text-admin-muted">Referensi: {{ $rental->midtrans_order_id }}</dd>
                    @endif
                    @if ($rental->payment_expires_at)
                        <dd class="mt-0.5 text-xs text-admin-muted">Kedaluwarsa pembayaran: {{ $rental->payment_expires_at->locale('id')->translatedFormat('j M Y H:i') }}</dd>
                    @endif
                @endif
            </div>
            @if (filled($rental->notes))
                <div class="sm:col-span-2">
                    <dt class="text-[11px] font-medium uppercase tracking-[0.12em] text-admin-muted">Catatan</dt>
                    <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-admin-ink">{{ $rental->notes }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-6 flex justify-end border-t border-admin-line pt-4">
            <button type="button" data-close-dialog class="inline-flex min-h-10 items-center justify-center rounded-admin-control border border-admin-line px-4 text-sm font-semibold text-admin-ink transition hover:bg-admin-page focus:outline-none focus:ring-2 focus:ring-admin-blue/15">Tutup</button>
        </div>
    </div>
</dialog>
