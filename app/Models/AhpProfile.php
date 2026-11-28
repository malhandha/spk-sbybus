<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AhpProfile extends Model
{
    protected $fillable = [
        'operator_id',
        'route_id',
        'vehicle_type',
        'profile_name',
        'consistency_ratio',
        'validation_status',
        'validated_at',
    ];

    protected function casts(): array
    {
        return [
            'consistency_ratio' => 'decimal:8',
            'validated_at' => 'datetime',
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

    public function comparisons(): HasMany
    {
        return $this->hasMany(AhpComparison::class, 'profile_id');
    }

    public function weights(): HasMany
    {
        return $this->hasMany(AhpWeight::class, 'profile_id');
    }

    public function calculationRuns(): HasMany
    {
        return $this->hasMany(CalculationRun::class, 'profile_id');
    }
}
