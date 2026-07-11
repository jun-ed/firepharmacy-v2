<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    protected $table = 'tbl_OrderStatusHistories';

    protected $fillable = ['nOrderID', 'sStatus', 'nChangedBy', 'sNote'];

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'nOrderID');
    }

    public function ChangedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nChangedBy');
    }
}
