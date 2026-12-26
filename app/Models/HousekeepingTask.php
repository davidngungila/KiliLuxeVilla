<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HousekeepingTask extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'reservation_id', 'stay_id', 'title', 'type', 'location', 'status',
        'priority', 'due_date', 'assigned_to', 'started_at', 'completed_at',
        'checklist', 'photos', 'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'checklist' => 'array',
            'photos' => 'array',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function typeLabel(): string
    {
        return config('mis.housekeeping_types.' . $this->type, ucfirst((string) $this->type));
    }

    public function statusLabel(): string
    {
        return config('mis.housekeeping_statuses.' . $this->status, ucfirst((string) $this->status));
    }

    public function statusTone(): string
    {
        return [
            'dirty' => 'red',
            'cleaning' => 'amber',
            'inspected' => 'blue',
            'ready' => 'green',
            'done' => 'green',
        ][$this->status] ?? 'ink';
    }

    public static function defaultChecklist(): array
    {
        return [
            'bedrooms' => ['Beds made', 'Linen changed', 'Surfaces dusted', 'Floors cleaned'],
            'bathrooms' => ['Fixtures cleaned', 'Towels replaced', 'Toiletries restocked'],
            'kitchen' => ['Counters cleaned', 'Dishes washed', 'Fridge checked'],
            'living' => ['Living area tidied', 'Floors mopped', 'Balcony swept'],
            'outdoor' => ['Pool skimmed', 'Pool chemicals checked', 'Garden tidied'],
        ];
    }
}
