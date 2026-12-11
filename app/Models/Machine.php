<?php

namespace App\Models;

use Database\Factories\MachineFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Machine extends Model
{
    /** @use HasFactory<MachineFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'unit_code',
        'name',
        'model',
        'machine_serial_number',
        'chassis_serial_number',
        'acquisition_year',
        'acquisition_source',
        'status',
        'notes',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
