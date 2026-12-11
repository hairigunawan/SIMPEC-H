<?php

namespace App\Models;

use Database\Factories\MachineExpenseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MachineExpense extends Model
{
    /** @use HasFactory<MachineExpenseFactory> */
    use HasFactory;

    public const TYPE_REPAIR = 'repair';

    public const TYPE_MOBILIZATION = 'mobilization';

    protected $fillable = [
        'machine_id',
        'rental_id',
        'type',
        'expense_date',
        'amount',
        'description',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
        ];
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class);
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
