<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'name', 'tag', 'category', 'location', 'condition', 'purchase_cost',
        'purchased_on', 'supplier_id', 'warranty_until', 'notes', 'active',
    ];

    protected function casts(): array
    {
        return [
            'purchased_on' => 'date',
            'warranty_until' => 'date',
            'purchase_cost' => 'decimal:2',
            'active' => 'boolean',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function categoryLabel(): string
    {
        return config('mis.asset_categories.' . $this->category, ucfirst((string) $this->category));
    }

    public function conditionLabel(): string
    {
        return config('mis.asset_conditions.' . $this->condition, ucfirst((string) $this->condition));
    }

    public function conditionTone(): string
    {
        return [
            'new' => 'green',
            'good' => 'blue',
            'fair' => 'amber',
            'poor' => 'red',
            'damaged' => 'red',
        ][$this->condition] ?? 'ink';
    }
}
