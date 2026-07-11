<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Runtime-editable key/value site settings. Values fall back to config
 * ('firepharmacy.*') when a key is not present in the table.
 */
class Setting extends Model
{
    protected $table = 'tbl_Settings';

    protected $fillable = ['sKey', 'jValue'];

    protected $casts = ['jValue' => 'array'];

    /** Read a setting, falling back to a default. Cached for the request lifetime. */
    public static function Get(string $sKey, mixed $default = null): mixed
    {
        $laValues = Cache::remember('settings.all', 300, fn () => static::query()->pluck('jValue', 'sKey')->all());

        return $laValues[$sKey] ?? $default;
    }

    /** Create or update a setting and clear the cache. */
    public static function Put(string $sKey, mixed $value): void
    {
        static::updateOrCreate(['sKey' => $sKey], ['jValue' => $value]);
        Cache::forget('settings.all');
    }
}
