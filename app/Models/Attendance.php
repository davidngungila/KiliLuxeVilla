<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use EncryptsRouteKey;

    protected $table = 'attendance';

    protected $fillable = ['user_id', 'work_date', 'clock_in', 'clock_out', 'hours', 'status', 'notes'];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'hours' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return [
            'present' => 'Present',
            'absent' => 'Absent',
            'leave' => 'On leave',
            'off' => 'Day off',
        ][$this->status] ?? ucfirst((string) $this->status);
    }
}
