<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopsisDetail extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'bus_id',
        'criterion_id',
        'raw_score',
        'normalized_value',
        'weighted_value',
    ];

    protected function casts(): array
    {
        return [
            'raw_score' => 'decimal:8',
            'normalized_value' => 'decimal:8',
            'weighted_value' => 'decimal:8',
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

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criteria::class);
    }
}
