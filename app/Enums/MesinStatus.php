<?php

namespace App\Enums;

enum MesinStatus: string
{
    case Baik = 'baik';
    case Perawatan = 'perawatan';
    case Rusak = 'rusak';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::Perawatan => 'Perawatan',
            self::Rusak => 'Rusak',
        };
    }

    public static function fromLama(string $lama): self
    {
        return match ($lama) {
            'available' => self::Baik,
            'maintenance' => self::Perawatan,
            'inactive' => self::Rusak,
            default => self::Baik,
        };
    }
}
