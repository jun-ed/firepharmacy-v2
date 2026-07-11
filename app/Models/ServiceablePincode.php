<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceablePincode extends Model
{
    protected $table = 'tbl_ServiceablePincodes';

    protected $fillable = [
        'sPincode', 'sCity', 'sState', 'nPharmacyID',
        'bIsServiceable', 'bCODAvailable', 'dDeliveryFee', 'nETADays',
    ];

    protected $casts = [
        'bIsServiceable' => 'boolean',
        'bCODAvailable'  => 'boolean',
        'dDeliveryFee'   => 'decimal:2',
        'nETADays'       => 'integer',
    ];
}
