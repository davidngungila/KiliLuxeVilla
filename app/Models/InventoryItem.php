<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'name', 'category', 'unit', 'quantity', 'reorder_level', 'unit_cost',
        'supplier_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'reorder_level' => 'decimal:2',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->latest();
    }

    public function categoryLabel(): string
    {
        return config('mis.inventory_categories.' . $this->category, ucfirst((string) $this->category));
    }

    public function isLow(): bool
    {
        return (float) $this->quantity <= (float) $this->reorder_level;
    }

    public function stockValue(): float
    {
        return round((float) $this->quantity * (float) $this->unit_cost, 2);
    }

    public function applyMovement(string $type, float $qty): void
    {
        $this->quantity = match ($type) {
            'in' => (float) $this->quantity + $qty,
            'out' => (float) $this->quantity - $qty,
            'adjust' => $qty,
            default => (float) $this->quantity,
        };
        $this->save();
    }
}
