<?php

namespace App\Enums;

enum PembayaranStatus: string
{
    case Pending = 'pending';
    case Lunas = 'lunas';
    case Expired = 'expired';
    case Gagal = 'gagal';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Lunas => 'Lunas',
            self::Expired => 'Kedaluwarsa',
            self::Gagal => 'Gagal',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public static function fromLama(string $lama): self
    {
        return match ($lama) {
            'unpaid' => self::Pending,
            'paid' => self::Lunas,
            'failed' => self::Gagal,
            'expired' => self::Expired,
            'cancelled' => self::Dibatalkan,
            default => self::Pending,
        };
    }
}
