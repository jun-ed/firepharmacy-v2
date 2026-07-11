<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $table = 'tbl_Carts';

    protected $fillable = ['nUserID', 'sSessionID', 'nPharmacyID'];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }

    public function Items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'nCartID');
    }
}
