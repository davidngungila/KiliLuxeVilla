<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Promo extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'code', 'type', 'value', 'valid_from', 'valid_to', 'min_nights',
        'usage_limit', 'used_count', 'active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_to' => 'date',
            'value' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function scopeRedeemable(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function isValidFor(int $nights, float $subtotal): bool
    {
        if (! $this->active) {
            return false;
        }

        $today = Carbon::today();

        if ($this->valid_from && $today->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_to && $today->gt($this->valid_to)) {
            return false;
        }

        if ($nights < (int) $this->min_nights) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= (int) $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function discountFor(float $subtotal): float
    {
        $value = (float) $this->value;

        return $this->type === 'percent'
            ? round($subtotal * ($value / 100), 2)
            : min($value, $subtotal);
    }
}
