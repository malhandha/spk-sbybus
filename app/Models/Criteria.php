<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'code',
        'criterion_name',
        'attribute',
        'input_type',
        'scale_min',
        'scale_max',
        'scale_labels',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'scale_min' => 'integer',
            'scale_max' => 'integer',
            'scale_labels' => 'array',
        ];
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(BusAssessment::class);
    }

    public function ahpWeights(): HasMany
    {
        return $this->hasMany(AhpWeight::class);
    }

    public function comparisonsAsA(): HasMany
    {
        return $this->hasMany(AhpComparison::class, 'criterion_a_id');
    }

    public function comparisonsAsB(): HasMany
    {
        return $this->hasMany(AhpComparison::class, 'criterion_b_id');
    }

    public function calculationSnapshots(): HasMany
    {
        return $this->hasMany(CalculationCriteriaSnapshot::class);
    }

    public function topsisDetails(): HasMany
    {
        return $this->hasMany(TopsisDetail::class);
    }

    public function topsisIdealSolutions(): HasMany
    {
        return $this->hasMany(TopsisIdealSolution::class);
    }
}
