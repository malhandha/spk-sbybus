<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculationCriteriaSnapshot extends Model
{
    protected $fillable = [
        'calculation_run_id',
        'criterion_id',
        'criterion_code',
        'criterion_name',
        'attribute',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:8',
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
