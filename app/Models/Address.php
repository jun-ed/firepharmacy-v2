<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $table = 'tbl_Addresses';

    protected $fillable = [
        'nUserID', 'sLabel', 'sRecipientName', 'sPhone', 'sLine1', 'sLine2',
        'sLandmark', 'sCity', 'sState', 'sPincode', 'bIsDefault',
    ];

    protected $casts = ['bIsDefault' => 'boolean'];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }

    /** One-line formatted address for display and order snapshots. */
    public function FormattedLine(): string
    {
        return collect([$this->sLine1, $this->sLine2, $this->sLandmark, $this->sCity, $this->sState, $this->sPincode])
            ->filter()
            ->implode(', ');
    }
}
