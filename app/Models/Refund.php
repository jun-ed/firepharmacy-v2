<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $table = 'tbl_Refunds';

    protected $fillable = ['nPaymentID', 'sRazorpayRefundID', 'dAmount', 'sReason', 'sStatus'];

    protected $casts = ['dAmount' => 'decimal:2'];

    public function Payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class, 'nPaymentID');
    }
}
