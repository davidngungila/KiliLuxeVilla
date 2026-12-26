<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'inventory_item_id', 'type', 'quantity', 'unit_cost', 'reference', 'notes', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return ['in' => 'Stock in', 'out' => 'Stock out', 'adjust' => 'Adjustment'][$this->type] ?? $this->type;
    }
}
