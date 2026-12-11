<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HarvestRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'farmer_id',
        'village',
        'preferred_date',
        'estimated_kg',
        'estimated_bag_count',
        'notes',
        'status',
        'supervisor_id',
        'operator_id',
        'helper_id',
        'machine_id',
        'scheduled_at',
        'agreed_at',
        'decision_notes',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'estimated_kg' => 'decimal:2',
            'scheduled_at' => 'datetime',
            'agreed_at' => 'datetime',
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function helper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'helper_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function rental(): HasOne
    {
        return $this->hasOne(Rental::class);
    }
}
