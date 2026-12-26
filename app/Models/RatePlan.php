<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class RatePlan extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'name', 'slug', 'base_nightly', 'weekend_nightly', 'cleaning_fee',
        'extra_guest_fee', 'extra_guest_after', 'max_guests', 'tax_percent',
        'long_stay_discount_percent', 'long_stay_min_nights', 'currency',
        'is_default', 'active', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'base_nightly' => 'decimal:2',
            'weekend_nightly' => 'decimal:2',
            'cleaning_fee' => 'decimal:2',
            'extra_guest_fee' => 'decimal:2',
            'tax_percent' => 'decimal:2',
            'long_stay_discount_percent' => 'decimal:2',
            'is_default' => 'boolean',
            'active' => 'boolean',
        ];
    }

    public function seasons(): HasMany
    {
        return $this->hasMany(RateSeason::class)->orderByDesc('priority')->orderBy('start_date');
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true)->where('active', true);
    }

    /**
     * The effective nightly rate for a date, considering active seasons.
     */
    public function nightlyRateFor(\DateTimeInterface|string $date): float
    {
        $day = Carbon::parse($date);

        $season = $this->seasons()
            ->where('active', true)
            ->whereDate('start_date', '<=', $day)
            ->whereDate('end_date', '>=', $day)
            ->orderByDesc('priority')
            ->first();

        if ($season && (float) $season->nightly_rate > 0) {
            return (float) $season->nightly_rate;
        }

        $isWeekend = in_array((int) $day->dayOfWeek, [5, 6], true); // Fri & Sat nights

        if ($isWeekend && (float) $this->weekend_nightly > 0) {
            return (float) $this->weekend_nightly;
        }

        return (float) $this->base_nightly;
    }

    public static function current(): ?self
    {
        return static::query()->default()->first() ?? static::query()->where('active', true)->first();
    }
}
