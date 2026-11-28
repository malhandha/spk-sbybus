<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentSession extends Model
{
    protected $fillable = [
        'user_id',
        'operator_id',
        'route_id',
        'vehicle_type',
        'assessment_name',
        'assessed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'assessed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(BusAssessment::class, 'session_id');
    }

    public function calculationRuns(): HasMany
    {
        return $this->hasMany(CalculationRun::class, 'session_id');
    }
}
