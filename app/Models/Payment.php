<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $table = 'tbl_Payments';

    protected $fillable = [
        'nOrderID', 'sGateway', 'sRazorpayOrderID', 'sRazorpayPaymentID',
        'sRazorpaySignature', 'dAmount', 'sCurrency', 'sMethod', 'sStatus', 'jRawResponse',
    ];

    protected $casts = [
        'dAmount'      => 'decimal:2',
        'jRawResponse' => 'array',
    ];

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'nOrderID');
    }

    public function Refunds(): HasMany
    {
        return $this->hasMany(Refund::class, 'nPaymentID');
    }
}
