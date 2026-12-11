<?php

namespace App\Models;

use Database\Factories\VillageTariffFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VillageTariff extends Model
{
    /** @use HasFactory<VillageTariffFactory> */
    use HasFactory;

    protected $fillable = [
        'village',
        'price_per_bag',
        'supervisor_share',
        'operator_share',
        'helper_share',
        'effective_from',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
