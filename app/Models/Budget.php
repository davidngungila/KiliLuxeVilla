<?php

namespace App\Models;

use App\Models\Concerns\EncryptsRouteKey;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use EncryptsRouteKey;

    protected $fillable = ['category', 'period', 'amount', 'currency', 'notes'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function categoryLabel(): string
    {
        return config('mis.expense_categories.' . $this->category, ucfirst((string) $this->category));
    }
}
