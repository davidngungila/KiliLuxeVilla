<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RateSeason extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'rate_plan_id', 'name', 'start_date', 'end_date', 'nightly_rate',
        'min_nights', 'priority', 'active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'nightly_rate' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(RatePlan::class, 'rate_plan_id');
    }
}
