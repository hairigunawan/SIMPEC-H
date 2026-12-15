@props([
    'status' => 'neutral',
    'label' => null,
    'icon' => null,
])

@php
    $normalized = strtolower((string) $status);

    [$toneClasses, $defaultLabel, $defaultIcon] = match ($normalized) {
        'paid', 'lunas', 'completed', 'selesai', 'active', 'aktif', 'approved', 'disetujui' => [
            'bg-m3-success-container text-m3-success',
            'Lunas',
            'check_circle',
        ],
        'pending', 'menunggu', 'unpaid', 'belum_lunas' => [
            'bg-m3-warning-container text-m3-warning',
            'Menunggu',
            'schedule',
        ],
        'overdue', 'terlambat', 'failed', 'expired', 'rejected', 'ditolak', 'inactive', 'nonaktif' => [
            'bg-m3-danger-container text-m3-danger',
            $normalized === 'rejected' || $normalized === 'ditolak' ? 'Ditolak' : 'Terlambat',
            'error',
        ],
        'scheduled', 'dijadwalkan', 'terjadwal', 'primary' => [
            'bg-m3-primary-container text-m3-on-primary-container',
            'Dijadwalkan',
            'event',
        ],
        default => [
            'bg-m3-surface-secondary text-m3-on-surface-variant',
            ucfirst((string) $status),
            null,
        ],
    };

    $text = $label ?? $defaultLabel;
    $badgeIcon = $icon ?? $defaultIcon;
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium leading-none {$toneClasses}"]) }}>
    @if ($badgeIcon)
        <span class="material-symbols-rounded text-[14px] leading-none" aria-hidden="true">{{ $badgeIcon }}</span>
    @endif
    <span>{{ $slot->isEmpty() ? $text : $slot }}</span>
</span>
