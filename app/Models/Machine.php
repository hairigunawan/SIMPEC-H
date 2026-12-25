<?php

namespace App\Models;

use App\Enums\MesinStatus;
use Database\Factories\MachineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    /** @use HasFactory<MachineFactory> */
    use HasFactory;

    protected $table = 'alat_combine_harvester';

    public const STATUS_AVAILABLE = MesinStatus::Baik->value;

    public const STATUS_MAINTENANCE = MesinStatus::Perawatan->value;

    public const STATUS_INACTIVE = MesinStatus::Rusak->value;

    protected $fillable = [
        'kode_unit',
        'nama',
        'model',
        'nomor_seri_mesin',
        'nomor_seri_rangka',
        'tahun_perolehan',
        'sumber_perolehan',
        'status',
        'catatan',
        'lintang_pangkalan',
        'bujur_pangkalan',
    ];

    protected function casts(): array
    {
        return [
            'lintang_pangkalan' => 'decimal:8',
            'bujur_pangkalan' => 'decimal:8',
            'status' => MesinStatus::class,
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'alat_id');
    }

    public function tutupHariKerja(): HasMany
    {
        return $this->hasMany(TutupHariKerja::class, 'alat_id');
    }
}
