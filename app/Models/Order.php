<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
#[Fillable(['total', 'user_id'])]
class Order extends Model
{
    use HasFactory;

    public function items(): HasMany
    {
        return $this->hasMany(Order_items::class);
    }

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
        ];
    }
}
