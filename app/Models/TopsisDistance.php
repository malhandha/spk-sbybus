<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopsisDistance extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'bus_id',
        'distance_positive',
        'distance_negative',
        'preference_value',
    ];

    protected function casts(): array
    {
        return [
            'distance_positive' => 'decimal:8',
            'distance_negative' => 'decimal:8',
            'preference_value' => 'decimal:8',
        ];
    }

    public function calculationRun(): BelongsTo
    {
        return $this->belongsTo(CalculationRun::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }
}
