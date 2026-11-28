<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpWeight extends Model
{
    protected $fillable = [
        'profile_id',
        'criterion_id',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:10',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(AhpProfile::class, 'profile_id');
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criterion_id');
    }
}
