<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $table = 'tbl_CartItems';

    protected $fillable = ['nCartID', 'nProductID', 'nQuantity'];

    protected $casts = ['nQuantity' => 'integer'];

    public function Cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'nCartID');
    }

    public function Product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'nProductID');
    }

    /** Line subtotal at the product's current selling price. */
    public function LineTotal(): float
    {
        return (float) ($this->Product?->dSellingPrice ?? 0) * $this->nQuantity;
    }
}
