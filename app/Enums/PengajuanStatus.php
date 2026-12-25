<?php

namespace App\Enums;

enum PengajuanStatus: string
{
    case Pending = 'pending';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Disetujui => 'Disetujui',
            self::Ditolak => 'Ditolak',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function isAktif(): bool
    {
        return in_array($this, [self::Pending, self::Disetujui], true);
    }

    public static function fromLama(string $lama): self
    {
        return match ($lama) {
            'pending' => self::Pending,
            'approved' => self::Disetujui,
            'rejected' => self::Ditolak,
            'completed' => self::Selesai,
            'scheduled' => self::Disetujui,
            default => self::Pending,
        };
    }
}
