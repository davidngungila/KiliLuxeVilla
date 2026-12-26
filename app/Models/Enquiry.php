<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use EncryptsRouteKey;

    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'country',
        'guest_type',
        'check_in',
        'check_out',
        'adults',
        'children',
        'message',
        'newsletter',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
            'newsletter' => 'boolean',
        ];
    }
}
