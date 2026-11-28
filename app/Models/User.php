<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'operator_id',
        'approved_by',
        'name',
        'email',
        'password',
        'status',
        'approved_at',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    public function assessmentSessions(): HasMany
    {
        return $this->hasMany(AssessmentSession::class);
    }

    public function calculationRuns(): HasMany
    {
        return $this->hasMany(CalculationRun::class, 'calculated_by');
    }
    public function routeAccesses(): HasMany
{
    return $this->hasMany(UserRouteAccess::class);
}

public function maintenanceRecords(): HasMany
{
    return $this->hasMany(MaintenanceRecord::class, 'performed_by');
}

public function changedMaintenanceRuleVersions(): HasMany
{
    return $this->hasMany(MaintenanceRuleVersion::class, 'changed_by');
}
}
