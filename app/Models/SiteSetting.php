<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Simple per-request cache to avoid repeated DB queries from Blade.
     *
     * @var array<string, string|null>|null
     */
    protected static ?array $cache = null;

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (static::$cache === null) {
            static::$cache = static::query()->pluck('value', 'key')->all();
        }

        return static::$cache[$key] ?? $default;
    }

    /**
     * @param array<string, string|null> $pairs
     */
    public static function setMany(array $pairs): void
    {
        $rows = [];
        $now = now();

        foreach ($pairs as $key => $value) {
            $rows[] = [
                'key' => $key,
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        static::query()->upsert($rows, ['key'], ['value', 'updated_at']);

        // Reset cache so subsequent reads within the same request are fresh.
        static::$cache = null;
    }
}
