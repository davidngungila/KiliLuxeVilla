<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeywordMetric extends Model
{
    protected $fillable = [
        'keyword_id', 'date', 'position', 'impressions', 'clicks', 'ctr', 'source',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'position' => 'float',
            'ctr' => 'float',
            'impressions' => 'integer',
            'clicks' => 'integer',
        ];
    }

    public function keyword(): BelongsTo
    {
        return $this->belongsTo(Keyword::class);
    }
}
