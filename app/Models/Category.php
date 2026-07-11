<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'tbl_Categories';

    protected $fillable = [
        'nParentID', 'sName', 'sSlug', 'sDescription', 'sImage', 'bIsActive', 'nSortOrder',
    ];

    protected $casts = [
        'bIsActive'  => 'boolean',
        'nSortOrder' => 'integer',
    ];

    public function Parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'nParentID');
    }

    public function Children(): HasMany
    {
        return $this->hasMany(Category::class, 'nParentID');
    }

    public function Products(): HasMany
    {
        return $this->hasMany(Product::class, 'nCategoryID');
    }

    /** Only active categories. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('bIsActive', true);
    }
}
