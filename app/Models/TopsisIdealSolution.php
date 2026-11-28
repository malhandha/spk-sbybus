<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopsisIdealSolution extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'criterion_id',
        'positive_ideal',
        'negative_ideal',
    ];

    protected function casts(): array
    {
        return [
            'positive_ideal' => 'decimal:8',
            'negative_ideal' => 'decimal:8',
        ];
    }

    public function calculationRun(): BelongsTo
    {
        return $this->belongsTo(CalculationRun::class);
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criteria::class);
    }
}
