<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationBlock extends Model
{
    use EncryptsRouteKey;

    protected $fillable = ['start_date', 'end_date', 'type', 'reason', 'created_by'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function typeLabel(): string
    {
        return [
            'owner' => 'Owner use',
            'maintenance' => 'Maintenance',
            'other' => 'Other',
        ][$this->type] ?? ucfirst((string) $this->type);
    }
}
