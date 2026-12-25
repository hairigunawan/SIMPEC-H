@props(['status', 'label' => null])

@php
    $status = strtolower((string) $status);
    [$statusLabel, $statusClass] = match ($status) {
        'paid', 'active' => [$label ?? 'Lunas', 'bg-emerald-50 text-emerald-700'],
        'unpaid', 'pending' => [$label ?? 'Menunggu pembayaran', 'bg-amber-50 text-amber-800'],
        'failed', 'deny', 'cancel' => [$label ?? 'Gagal', 'bg-red-50 text-red-700'],
        'expired', 'expire' => [$label ?? 'Kedaluwarsa', 'bg-slate-100 text-slate-600'],
        'scheduled' => [$label ?? 'Dijadwalkan', 'bg-admin-blue/10 text-admin-blue'],
        'completed' => [$label ?? 'Selesai', 'bg-emerald-50 text-emerald-700'],
        'approved' => [$label ?? 'Disetujui', 'bg-admin-blue/10 text-admin-blue'],
        'overdue', 'terlambat' => [$label ?? 'Terlambat', 'bg-red-50 text-red-700'],
        'rejected', 'ditolak' => [$label ?? 'Ditolak', 'bg-red-50 text-red-700'],
        default => [$label ?? 'Belum diketahui', 'bg-slate-100 text-slate-600'],
    };
@endphp

<span {{ $attributes->class(['inline-flex min-h-6 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold', $statusClass]) }}>
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $statusLabel }}
</span>
