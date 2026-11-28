<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    protected $fillable = [
        'route_code',
        'route_name',
        'description',
        'status',
    ];

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }

    public function userRouteAccesses(): HasMany
{
    return $this->hasMany(UserRouteAccess::class);
}

    public function ahpProfiles(): HasMany
    {
        return $this->hasMany(AhpProfile::class);
    }

    public function assessmentSessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class);
    }

    public function calculationRuns(): HasMany
    {
        return $this->hasMany(CalculationRun::class);
    }
}
