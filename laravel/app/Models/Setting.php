<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Read a setting with a default; cached for the request-friendly lifetime. */
    public static function get(string $key, ?string $default = null): ?string
    {
        return Cache::remember('setting:' . $key, 3600, function () use ($key, $default) {
            $row = static::where('key', $key)->first();

            return $row?->value ?? $default;
        });
    }

    /** Write (or create) a setting and clear its cache. */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('setting:' . $key);
    }
}
