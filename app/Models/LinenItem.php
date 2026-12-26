<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;

class LinenItem extends Model
{
    use EncryptsRouteKey;

    protected $fillable = ['name', 'category', 'total', 'in_use', 'in_laundry', 'damaged', 'notes'];

    public function available(): int
    {
        return max(0, $this->total - $this->in_use - $this->in_laundry - $this->damaged);
    }
}
