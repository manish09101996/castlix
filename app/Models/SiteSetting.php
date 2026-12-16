<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'castlix_site_settings';

    protected $fillable = [
        'group',
        'key',
        'label',
        'type',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function allSettings(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return static::pluck('value', 'key')->all();
        });
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $settings = static::allSettings();
        $val = $settings[$key] ?? null;

        return ($val !== null && $val !== '') ? $val : $default;
    }

    public static function getImageUrl(string $key, ?string $default = null): ?string
    {
        $value = static::getValue($key);
        if (! $value) {
            return $default;
        }

        if (Str::startsWith($value, ['http://', 'https://', '/'])) {
            return $value;
        }

        if (Str::startsWith($value, 'images/')) {
            return asset($value);
        }

        return asset('storage/' . ltrim($value, '/'));
    }
}
