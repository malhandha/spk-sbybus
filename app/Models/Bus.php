<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    protected $fillable = [
        'operator_id',
        'route_id',
        'vehicle_model_id',
        'bus_code',
        'vehicle_type',
        'current_odometer',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'current_odometer' => 'decimal:2',
        ];
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function vehicleModel(): BelongsTo
    {
        return $this->belongsTo(VehicleModel::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(BusAssessment::class);
    }

    public function calculationResults(): HasMany
    {
        return $this->hasMany(CalculationResult::class);
    }

    public function topsisDetails(): HasMany
    {
        return $this->hasMany(TopsisDetail::class);
    }

    public function topsisDistances(): HasMany
    {
        return $this->hasMany(TopsisDistance::class);
    }
    public function maintenanceStatuses(): HasMany
{
    return $this->hasMany(BusMaintenanceStatus::class);
}

public function maintenanceRecords(): HasMany
{
    return $this->hasMany(MaintenanceRecord::class);
}
}
