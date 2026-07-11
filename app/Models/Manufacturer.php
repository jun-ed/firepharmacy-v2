<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Manufacturer extends Model
{
    protected $table = 'tbl_Manufacturers';

    protected $fillable = ['sName', 'sSlug'];

    public function Products(): HasMany
    {
        return $this->hasMany(Product::class, 'nManufacturerID');
    }
}
