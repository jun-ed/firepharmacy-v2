<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouponUsage extends Model
{
    protected $table = 'tbl_CouponUsages';

    protected $fillable = ['nCouponID', 'nUserID', 'nOrderID', 'dDiscountAmount'];

    protected $casts = ['dDiscountAmount' => 'decimal:2'];

    public function Coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'nCouponID');
    }

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'nOrderID');
    }
}
