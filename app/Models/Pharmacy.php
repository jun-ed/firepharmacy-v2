<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A physical dispensing store. Single default row today; the nullable
 * nPharmacyID foreign keys elsewhere let this grow into multi-pharmacy.
 */
class Pharmacy extends Model
{
    protected $table = 'tbl_Pharmacies';

    protected $fillable = [
        'sName', 'sLicenseNumber', 'sGSTIN', 'sLine1', 'sCity',
        'sState', 'sPincode', 'sPhone', 'sEmail', 'bIsActive',
    ];

    protected $casts = [
        'bIsActive' => 'boolean',
    ];

    public function Products(): HasMany
    {
        return $this->hasMany(Product::class, 'nPharmacyID');
    }
}
