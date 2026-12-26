<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'reference', 'guest_id', 'enquiry_id', 'guest_name', 'guest_email', 'guest_phone',
        'source', 'status', 'check_in', 'check_out', 'adults', 'children', 'nights',
        'nightly_rate', 'subtotal', 'extras_total', 'discount', 'tax', 'total', 'paid',
        'balance', 'security_deposit', 'deposit_settled', 'currency', 'promo_code',
        'extras', 'special_requests', 'internal_notes', 'created_by', 'confirmed_at',
        'cancelled_at', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'nightly_rate' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'extras_total' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'paid' => 'decimal:2',
            'balance' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'deposit_settled' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(Enquiry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stay(): HasOne
    {
        return $this->hasOne(Stay::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(ReservationStatusHistory::class)->latest();
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function sourceLabel(): string
    {
        return config('mis.reservation_sources.' . $this->source, ucfirst((string) $this->source));
    }

    public function statusLabel(): string
    {
        return config('mis.reservation_statuses.' . $this->status, ucfirst((string) $this->status));
    }

    public function statusTone(): string
    {
        return [
            'enquiry' => 'slate',
            'pending' => 'amber',
            'confirmed' => 'green',
            'checked_in' => 'blue',
            'checked_out' => 'purple',
            'cancelled' => 'red',
        ][$this->status] ?? 'ink';
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed', 'checked_in'], true);
    }

    public function balanceDue(): float
    {
        return round((float) $this->total - (float) $this->paid, 2);
    }

    public function logStatus(string $status, ?string $note = null): void
    {
        $this->statusHistory()->create([
            'status' => $status,
            'note' => $note,
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Recalculate derived money fields from the stored totals.
     */
    public function recalc(): void
    {
        $this->paid = round((float) $this->payments()->sum('amount'), 2);
        $this->balance = round((float) $this->total - (float) $this->paid, 2);
    }

    /**
     * Apply a PricingService quote breakdown onto the reservation.
     *
     * @param  array<string,mixed>  $quote
     */
    public function applyQuote(array $quote): void
    {
        $nights = max(1, (int) $quote['nights']);

        $this->nights = (int) $quote['nights'];
        $this->nightly_rate = round((float) $quote['room_total'] / $nights, 2);
        $this->subtotal = (float) $quote['subtotal'];
        $this->extras_total = (float) $quote['extras_total'];
        $this->discount = (float) $quote['discount'];
        $this->tax = (float) $quote['tax'];
        $this->total = (float) $quote['total'];
        $this->promo_code = $quote['promo']->code ?? null;
        $this->balance = round($this->total - (float) $this->paid, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'checked_in']);
    }

    public function scopeArrivingOn(Builder $query, string $date): Builder
    {
        return $query->whereDate('check_in', $date)->whereIn('status', ['confirmed', 'pending']);
    }

    public function scopeDepartingOn(Builder $query, string $date): Builder
    {
        return $query->whereDate('check_out', $date)->whereIn('status', ['checked_in', 'confirmed']);
    }

    /**
     * Detect a date-range clash against other active bookings and owner blocks.
     *
     * @return array{reservations: \Illuminate\Support\Collection, blocks: \Illuminate\Support\Collection}
     */
    public static function clashes(string $checkIn, string $checkOut, ?int $ignoreId = null): array
    {
        $reservations = static::query()
            ->active()
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->get();

        $blocks = ReservationBlock::query()
            ->where('start_date', '<', $checkOut)
            ->where('end_date', '>', $checkIn)
            ->get();

        return ['reservations' => $reservations, 'blocks' => $blocks];
    }

    public static function nextReference(): string
    {
        $prefix = 'KLV-' . now()->format('y');
        $last = static::query()->where('reference', 'like', $prefix . '%')->orderByDesc('id')->first();
        $seq = $last ? ((int) substr($last->reference, -4)) + 1 : 1;

        return $prefix . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
