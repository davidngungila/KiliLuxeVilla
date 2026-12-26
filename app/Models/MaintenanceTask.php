<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceTask extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'title', 'category', 'priority', 'status', 'location', 'asset_id',
        'description', 'photos', 'assigned_to', 'supplier_id', 'estimated_cost',
        'actual_cost', 'scheduled', 'scheduled_date', 'due_date', 'resolved_at',
        'resolution_notes', 'reported_by', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'scheduled' => 'boolean',
            'scheduled_date' => 'date',
            'due_date' => 'date',
            'resolved_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
            'actual_cost' => 'decimal:2',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class)->latest();
    }

    public function categoryLabel(): string
    {
        return config('mis.maintenance_categories.' . $this->category, ucfirst((string) $this->category));
    }

    public function statusLabel(): string
    {
        return config('mis.maintenance_statuses.' . $this->status, ucfirst((string) $this->status));
    }

    public function statusTone(): string
    {
        return [
            'open' => 'amber',
            'in_progress' => 'blue',
            'resolved' => 'green',
            'deferred' => 'slate',
        ][$this->status] ?? 'ink';
    }

    public function priorityTone(): string
    {
        return [
            'low' => 'slate',
            'medium' => 'blue',
            'high' => 'amber',
            'urgent' => 'red',
        ][$this->priority] ?? 'ink';
    }

    public function isOverdue(): bool
    {
        return $this->due_date
            && ! in_array($this->status, ['resolved'], true)
            && $this->due_date->isPast();
    }
}
