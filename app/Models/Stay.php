<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stay extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'reservation_id', 'guest_id', 'checked_in_at', 'checked_in_by',
        'checked_out_at', 'checked_out_by', 'guest_count', 'arrival_time',
        'departure_time', 'early_check_in', 'late_check_out', 'checkin_checklist',
        'checkout_checklist', 'checkout_photos', 'damage_notes', 'damage_charge',
        'deposit_held', 'deposit_returned', 'key_issued', 'access_notes',
        'housekeeping_status', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'checkin_checklist' => 'array',
            'checkout_checklist' => 'array',
            'checkout_photos' => 'array',
            'early_check_in' => 'boolean',
            'late_check_out' => 'boolean',
            'damage_charge' => 'decimal:2',
            'deposit_held' => 'decimal:2',
            'deposit_returned' => 'decimal:2',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function checkedOutBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null && $this->checked_out_at === null;
    }

    public static function defaultCheckinChecklist(): array
    {
        return [
            'keys_handed_over', 'welcome_tour', 'air_conditioning_working',
            'pool_clean', 'wifi_details_shared', 'towels_and_linen_ready',
            'welcome_amenities_stocked', 'inventory_count_agreed',
        ];
    }

    public static function defaultCheckoutChecklist(): array
    {
        return [
            'keys_returned', 'rooms_inspected', 'inventory_count_verified',
            'no_damage_found', 'linen_collected', 'pool_and_garden_checked',
            'deposit_settled', 'lost_and_found_checked',
        ];
    }
}
