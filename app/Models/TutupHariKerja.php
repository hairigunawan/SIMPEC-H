<?php

namespace App\Models;

use Database\Factories\TutupHariKerjaFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TutupHariKerja extends Model
{
    /** @use HasFactory<TutupHariKerjaFactory> */
    use HasFactory;

    protected $table = 'tutup_hari_kerja';

    protected $fillable = [
        'alat_id',
        'tanggal',
        'dicatat_oleh',
        'liter_bbm',
        'harga_per_liter',
        'total_biaya',
        'lintang',
        'bujur',
        'jumlah_karung',
    ];

    protected function casts(): array
    {
        return [
            'liter_bbm' => 'decimal:2',
            'harga_per_liter' => 'integer',
            'total_biaya' => 'integer',
            'lintang' => 'decimal:7',
            'bujur' => 'decimal:7',
            'jumlah_karung' => 'integer',
        ];
    }

    protected function tanggal(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?Carbon => $value === null ? null : Carbon::parse($value)->startOfDay(),
            set: fn ($value): ?string => $value === null ? null : Carbon::parse($value)->toDateString(),
        );
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'alat_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}
