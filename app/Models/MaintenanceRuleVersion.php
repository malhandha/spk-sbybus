<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceRuleVersion extends Model
{
    protected $fillable = [
        'maintenance_rule_id',
        'changed_by',
        'interval_type',
        'interval_value',
        'warning_threshold',
        'effective_from',
        'change_notes',
    ];

    protected function casts(): array
    {
        return [
            'interval_value' => 'decimal:2',
            'warning_threshold' => 'decimal:2',
            'effective_from' => 'datetime',
        ];
    }

    public function maintenanceRule(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRule::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class, 'rule_version_id');
    }
}
