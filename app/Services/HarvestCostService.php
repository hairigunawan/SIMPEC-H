<?php

namespace App\Services;

use App\Models\VillageTariff;

class HarvestCostService
{
    public function tariffFor(string $desa, string $tanggalPanen): ?VillageTariff
    {
        return VillageTariff::query()
            ->where('desa', $desa)
            ->whereDate('berlaku_mulai', '<=', $tanggalPanen)
            ->orderByDesc('berlaku_mulai')
            ->orderByDesc('id')
            ->first();
    }

    public function total(VillageTariff $tariff, int $jumlahKarung): int
    {
        return (int) $tariff->harga_per_karung * $jumlahKarung;
    }
}
