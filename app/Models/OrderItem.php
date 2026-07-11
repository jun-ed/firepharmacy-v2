<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'tbl_OrderItems';

    protected $fillable = [
        'nOrderID', 'nProductID', 'sProductName', 'sSKU', 'dUnitPrice',
        'dTaxRate', 'nQuantity', 'dLineTotal', 'bRequiresPrescription',
    ];

    protected $casts = [
        'dUnitPrice'            => 'decimal:2',
        'dTaxRate'              => 'decimal:2',
        'nQuantity'             => 'integer',
        'dLineTotal'            => 'decimal:2',
        'bRequiresPrescription' => 'boolean',
    ];

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'nOrderID');
    }

    public function Product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'nProductID');
    }
}
