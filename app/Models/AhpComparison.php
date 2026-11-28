<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhpComparison extends Model
{
    protected $fillable = [
        'profile_id',
        'criterion_a_id',
        'criterion_b_id',
        'comparison_value',
    ];

    protected function casts(): array
    {
        return [
            'comparison_value' => 'decimal:8',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(AhpProfile::class, 'profile_id');
    }

    public function criterionA(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criterion_a_id');
    }

    public function criterionB(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criterion_b_id');
    }
}
