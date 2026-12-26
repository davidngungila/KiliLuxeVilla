<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'module', 'auditable_type', 'auditable_id',
        'description', 'ip', 'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Persist an audit entry for the given action and optional subject.
     */
    public static function record(string $action, mixed $subject = null, ?string $description = null): void
    {
        $request = request();

        static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $subject ? class_basename($subject) : null,
            'auditable_type' => $subject ? $subject::class : null,
            'auditable_id' => $subject?->getKey(),
            'description' => $description,
            'ip' => $request?->ip(),
            'user_agent' => mb_substr((string) $request?->userAgent(), 0, 255),
        ]);
    }
}
