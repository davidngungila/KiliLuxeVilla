<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Keyword extends Model
{
    protected $fillable = [
        'phrase', 'group', 'intent', 'priority', 'target_page', 'source', 'competitors',
    ];

    protected function casts(): array
    {
        return [
            'competitors' => 'array',
        ];
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(KeywordMetric::class);
    }

    /** Most recent snapshot, newest first. */
    public function latestMetric(): ?KeywordMetric
    {
        return $this->metrics()->orderByDesc('date')->first();
    }

    public static function groups(): array
    {
        return [
            'primary' => 'Primary keywords',
            'location' => 'Location keywords',
            'commercial' => 'Commercial keywords',
        ];
    }

    public static function intents(): array
    {
        return [
            'informational' => 'Informational',
            'commercial' => 'Commercial',
            'transactional' => 'Transactional',
            'navigational' => 'Navigational',
        ];
    }

    public static function priorities(): array
    {
        return ['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'];
    }
}
