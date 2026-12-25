<?php

namespace App\Enums;

enum PembayaranMetode: string
{
    case Qris = 'qris';
    case Va = 'va';
    case Tunai = 'tunai';

    public function label(): string
    {
        return match ($this) {
            self::Qris => 'QRIS',
            self::Va => 'Virtual Account',
            self::Tunai => 'Tunai',
        };
    }
}
