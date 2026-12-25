<?php

namespace Database\Factories;

use App\Models\DistribusiDana;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DistribusiDana>
 */
class DistribusiDanaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_penyewaan_id' => Rental::factory(),
            'jumlah_karung' => 10,
            'bagian_pengawas' => 20000,
            'bagian_operator' => 50000,
            'bagian_pembantu' => 40000,
            'bagian_kas_desa' => 240000,
            'pengawas_id' => null,
            'operator_id' => null,
            'pembantu_id' => null,
            'pengawas_diterima_pada' => null,
            'operator_diterima_pada' => null,
            'pembantu_diterima_pada' => null,
            'kas_desa_diterima_pada' => null,
            'kas_desa_dikonfirmasi_oleh' => null,
        ];
    }
}
