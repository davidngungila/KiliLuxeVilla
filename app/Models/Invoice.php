<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'number', 'reservation_id', 'guest_id', 'guest_name', 'guest_email',
        'guest_phone', 'type', 'status', 'issue_date', 'due_date', 'subtotal',
        'discount', 'tax', 'total', 'amount_paid', 'balance', 'currency',
        'notes', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'tax' => 'decimal:2',
            'total' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'balance' => 'decimal:2',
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

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function statusLabel(): string
    {
        return [
            'draft' => 'Draft',
            'unpaid' => 'Unpaid',
            'partial' => 'Partially paid',
            'paid' => 'Paid',
            'refunded' => 'Refunded',
            'cancelled' => 'Cancelled',
        ][$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusTone(): string
    {
        return [
            'draft' => 'slate',
            'unpaid' => 'amber',
            'partial' => 'blue',
            'paid' => 'green',
            'refunded' => 'purple',
            'cancelled' => 'red',
        ][$this->status] ?? 'ink';
    }

    public function recalc(): void
    {
        $paid = round((float) $this->payments()->sum('amount'), 2);
        $this->amount_paid = $paid;
        $this->balance = round((float) $this->total - $paid, 2);
        $this->status = match (true) {
            $this->status === 'cancelled' => 'cancelled',
            $paid <= 0 => 'unpaid',
            $this->balance <= 0.009 => 'paid',
            default => 'partial',
        };
        $this->save();
    }

    public static function nextNumber(string $type = 'invoice'): string
    {
        $prefix = ($type === 'receipt' ? 'RCT-' : 'INV-') . now()->format('y');
        $last = static::query()->where('number', 'like', $prefix . '%')->orderByDesc('id')->first();
        $seq = $last ? ((int) substr($last->number, -4)) + 1 : 1;

        return $prefix . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
