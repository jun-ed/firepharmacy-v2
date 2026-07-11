<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DrugSchedule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_Products';

    protected $fillable = [
        'nPharmacyID', 'nCategoryID', 'nManufacturerID', 'sName', 'sSlug', 'sSKU',
        'sShortDescription', 'sDescription', 'sComposition', 'sDosageForm', 'sPackSize',
        'dMRP', 'dSellingPrice', 'dTaxRate', 'sHSNCode', 'bRequiresPrescription',
        'sDrugSchedule', 'nStockQuantity', 'nLowStockThreshold', 'sMainImage',
        'bIsActive', 'nSortOrder',
    ];

    protected $casts = [
        'dMRP'                  => 'decimal:2',
        'dSellingPrice'         => 'decimal:2',
        'dTaxRate'              => 'decimal:2',
        'bRequiresPrescription' => 'boolean',
        'sDrugSchedule'         => DrugSchedule::class,
        'nStockQuantity'        => 'integer',
        'nLowStockThreshold'    => 'integer',
        'bIsActive'             => 'boolean',
        'nSortOrder'            => 'integer',
    ];

    public function Category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'nCategoryID');
    }

    public function Manufacturer(): BelongsTo
    {
        return $this->belongsTo(Manufacturer::class, 'nManufacturerID');
    }

    public function Pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'nPharmacyID');
    }

    public function Images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'nProductID');
    }

    /** Active, listable products only. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('bIsActive', true);
    }

    /** Products currently purchasable (active + in stock). */
    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('nStockQuantity', '>', 0);
    }

    /** Discount percentage off MRP, for the UI. */
    public function DiscountPercent(): int
    {
        if ($this->dMRP <= 0 || $this->dSellingPrice >= $this->dMRP) {
            return 0;
        }

        return (int) round((($this->dMRP - $this->dSellingPrice) / $this->dMRP) * 100);
    }

    /** True when stock has fallen to/below the low-stock threshold. */
    public function IsLowStock(): bool
    {
        return $this->nStockQuantity <= $this->nLowStockThreshold;
    }
}
