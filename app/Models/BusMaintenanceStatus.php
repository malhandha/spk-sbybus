<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusMaintenanceStatus extends Model
{
    protected $table = 'bus_maintenance_status';

    protected $fillable = [
        'bus_id',
        'maintenance_rule_id',
        'last_service_odometer',
        'last_service_date',
        'next_due_odometer',
        'next_due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'last_service_odometer' => 'decimal:2',
            'last_service_date' => 'date',
            'next_due_odometer' => 'decimal:2',
            'next_due_date' => 'date',
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function maintenanceRule(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRule::class);
    }
}
