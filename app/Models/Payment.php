<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'reservation_id', 'invoice_id', 'guest_id', 'type', 'method',
        'amount', 'currency', 'reference', 'paid_on', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_on' => 'date',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function typeLabel(): string
    {
        return config('mis.payment_types.' . $this->type, ucfirst((string) $this->type));
    }

    public function methodLabel(): string
    {
        return config('mis.payment_methods.' . $this->method, ucfirst((string) $this->method));
    }

    public function isInflow(): bool
    {
        return ! in_array($this->type, ['refund'], true) && (float) $this->amount >= 0;
    }
}
