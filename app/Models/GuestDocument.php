<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestDocument extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'guest_id', 'type', 'number', 'file_path', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
        ];
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function typeLabel(): string
    {
        return [
            'passport' => 'Passport',
            'national_id' => 'National ID',
            'visa' => 'Visa',
            'other' => 'Other',
        ][$this->type] ?? ucfirst((string) $this->type);
    }
}
