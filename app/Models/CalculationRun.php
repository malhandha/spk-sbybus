<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalculationRun extends Model
{
    protected $fillable = [
        'operator_id',
        'route_id',
        'profile_id',
        'session_id',
        'calculated_by',
        'vehicle_type',
        'consistency_ratio',
        'calculation_status',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'consistency_ratio' => 'decimal:8',
            'calculated_at' => 'datetime',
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

    public function profile(): BelongsTo
    {
        return $this->belongsTo(AhpProfile::class, 'profile_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AssessmentSession::class, 'session_id');
    }

    public function calculatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    public function criteriaSnapshots(): HasMany
    {
        return $this->hasMany(CalculationCriteriaSnapshot::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(CalculationResult::class);
    }

    public function topsisDetails(): HasMany
    {
        return $this->hasMany(TopsisDetail::class);
    }

    public function topsisIdealSolutions(): HasMany
    {
        return $this->hasMany(TopsisIdealSolution::class);
    }

    public function topsisDistances(): HasMany
    {
        return $this->hasMany(TopsisDistance::class);
    }
    
}
