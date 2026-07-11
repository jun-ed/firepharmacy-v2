<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $table = 'tbl_ProductImages';

    protected $fillable = ['nProductID', 'sPath', 'nSortOrder'];

    protected $casts = ['nSortOrder' => 'integer'];

    public function Product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'nProductID');
    }
}
