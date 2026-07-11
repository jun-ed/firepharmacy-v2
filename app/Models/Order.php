<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'tbl_Orders';

    protected $fillable = [
        'sOrderNumber', 'nUserID', 'nPharmacyID', 'nAddressID', 'jAddressSnapshot',
        'dSubtotal', 'dDiscountAmount', 'dTaxAmount', 'dShippingFee', 'dTotal',
        'nCouponID', 'bRequiresPrescription', 'sPaymentStatus', 'sOrderStatus', 'dtPlacedAt',
    ];

    protected $casts = [
        'jAddressSnapshot'      => 'array',
        'dSubtotal'             => 'decimal:2',
        'dDiscountAmount'       => 'decimal:2',
        'dTaxAmount'            => 'decimal:2',
        'dShippingFee'          => 'decimal:2',
        'dTotal'                => 'decimal:2',
        'bRequiresPrescription' => 'boolean',
        'sPaymentStatus'        => PaymentStatus::class,
        'sOrderStatus'          => OrderStatus::class,
        'dtPlacedAt'            => 'datetime',
    ];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }

    public function Address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'nAddressID');
    }

    public function Coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'nCouponID');
    }

    public function Items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'nOrderID');
    }

    public function StatusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'nOrderID');
    }

    public function Payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'nOrderID');
    }

    public function Prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'nOrderID');
    }
}
