<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use EncryptsRouteKey;

    protected $fillable = ['name', 'category', 'contact_name', 'phone', 'email', 'address', 'notes', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
