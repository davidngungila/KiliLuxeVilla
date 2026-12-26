<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use EncryptsRouteKey;

    protected $table = 'feedback';

    protected $fillable = [
        'reservation_id', 'guest_id', 'guest_name', 'rating', 'cleanliness_rating',
        'service_rating', 'comments', 'status', 'published', 'needs_follow_up', 'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'cleanliness_rating' => 'integer',
            'service_rating' => 'integer',
            'published' => 'boolean',
            'needs_follow_up' => 'boolean',
            'submitted_at' => 'datetime',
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

    public function statusLabel(): string
    {
        return [
            'new' => 'New',
            'reviewed' => 'Reviewed',
            'published' => 'Published',
        ][$this->status] ?? ucfirst((string) $this->status);
    }
}
