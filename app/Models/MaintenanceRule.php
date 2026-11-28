<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRule extends Model
{
    protected $fillable = [
        'maintenance_item_id',
        'vehicle_model_id',
        'interval_type',
        'interval_value',
        'warning_threshold',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'interval_value' => 'decimal:2',
            'warning_threshold' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function maintenanceItem(): BelongsTo
    {
        return $this->belongsTo(MaintenanceItem::class);
    }

    public function vehicleModel(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(MaintenanceRuleVersion::class);
    }

    public function busMaintenanceStatuses(): HasMany
    {
        return $this->hasMany(BusMaintenanceStatus::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}
