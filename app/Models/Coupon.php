<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CouponType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    protected $table = 'tbl_Coupons';

    protected $fillable = [
        'sCode', 'sType', 'dValue', 'dMinOrderAmount', 'dMaxDiscount',
        'nUsageLimit', 'nUsedCount', 'nPerUserLimit', 'dtStartsAt', 'dtExpiresAt', 'bIsActive',
    ];

    protected $casts = [
        'sType'           => CouponType::class,
        'dValue'          => 'decimal:2',
        'dMinOrderAmount' => 'decimal:2',
        'dMaxDiscount'    => 'decimal:2',
        'nUsageLimit'     => 'integer',
        'nUsedCount'      => 'integer',
        'nPerUserLimit'   => 'integer',
        'dtStartsAt'      => 'datetime',
        'dtExpiresAt'     => 'datetime',
        'bIsActive'       => 'boolean',
    ];

    public function Usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class, 'nCouponID');
    }
}
