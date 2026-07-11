<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialAccount extends Model
{
    protected $table = 'tbl_SocialAccounts';

    protected $fillable = ['nUserID', 'sProvider', 'sProviderUserID', 'sProviderEmail'];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }
}
