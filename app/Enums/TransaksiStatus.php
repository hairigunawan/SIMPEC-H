<?php

namespace App\Enums;

enum TransaksiStatus: string
{
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case MenungguPembayaran = 'menunggu_pembayaran';
    case Lunas = 'lunas';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::Lunas => 'Lunas',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public static function fromLama(string $lama): self
    {
        return match ($lama) {
            'active' => self::MenungguVerifikasi,
            'completed' => self::Lunas,
            default => self::MenungguVerifikasi,
        };
    }
}
