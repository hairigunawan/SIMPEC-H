<?php

namespace App\Models;

use Database\Factories\RentalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    /** @use HasFactory<RentalFactory> */
    use HasFactory;

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    public const PAYMENT_EXPIRED = 'expired';

    protected $fillable = [
        'harvest_request_id',
        'farmer_id',
        'village_tariff_id',
        'supervisor_id',
        'operator_id',
        'helper_id',
        'machine_id',
        'created_by',
        'village',
        'harvest_date',
        'harvest_kg',
        'bag_count',
        'price_per_bag',
        'total_amount',
        'payment_status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_status',
        'snap_token',
        'snap_redirect_url',
        'payment_expires_at',
        'paid_by',
        'paid_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'harvest_date' => 'date',
            'harvest_kg' => 'decimal:2',
            'paid_at' => 'datetime',
            'payment_expires_at' => 'datetime',
        ];
    }

    public function harvestRequest(): BelongsTo
    {
        return $this->belongsTo(HarvestRequest::class);
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(VillageTariff::class, 'village_tariff_id');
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paymentVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
