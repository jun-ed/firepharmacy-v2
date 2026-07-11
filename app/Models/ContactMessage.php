<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'tbl_ContactMessages';

    protected $fillable = ['sName', 'sEmail', 'sPhone', 'sSubject', 'sMessage', 'bIsRead'];

    protected $casts = ['bIsRead' => 'boolean'];
}
