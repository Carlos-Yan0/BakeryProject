<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['product_quantity', 'unit_price', 'product_id'])]
class Order_items extends Model
{
    use HasFactory;

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    
    protected function casts(): array
    {
        return [
            'product_quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
        ];
    }
}
