<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    protected $fillable = [
        'bus_id',
        'maintenance_rule_id',
        'rule_version_id',
        'performed_by',
        'service_odometer',
        'performed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_odometer' => 'decimal:2',
            'performed_at' => 'date',
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function maintenanceRule(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRule::class);
    }

    public function ruleVersion(): BelongsTo
    {
        return $this->belongsTo(
            MaintenanceRuleVersion::class,
            'rule_version_id'
        );
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
