<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'name', 'email', 'phone', 'country', 'city', 'id_type', 'id_number',
        'date_of_birth', 'address', 'preferences', 'notes', 'marketing_consent',
        'blacklisted', 'caution_note', 'total_stays',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'marketing_consent' => 'boolean',
            'blacklisted' => 'boolean',
            'total_stays' => 'integer',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(GuestDocument::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function isRepeat(): bool
    {
        return $this->total_stays > 1;
    }

    public function recalcStays(): void
    {
        $count = $this->reservations()->whereIn('status', ['checked_in', 'checked_out'])->count();
        $this->forceFill(['total_stays' => $count])->save();
    }
}
