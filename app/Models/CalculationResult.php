<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculationResult extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'bus_id',
        'bus_code_snapshot',
        'preference_value',
        'ranking',
        'maintenance_category',
    ];

    protected function casts(): array
    {
        return [
            'preference_value' => 'decimal:8',
            'ranking' => 'integer',
        ];
    }

    public function calculationRun(): BelongsTo
    {
        return $this->belongsTo(CalculationRun::class, 'calculation_run_id');    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class, 'bus_id');    }
}
