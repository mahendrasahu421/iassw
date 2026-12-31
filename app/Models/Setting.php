<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const CACHE_KEY = 'iassw_settings_all_v1';

    /** @var array<string, array{value: mixed, type: string, group: string}>|null */
    protected static ?array $memoryCache = null;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
        'description',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        static::$memoryCache = null;
        try {
            Cache::forget(static::CACHE_KEY);
        } catch (\Throwable $e) {
            // Ignore cache backend errors
        }
    }

    /**
     * Load all settings once per request / cache TTL (turns 20+ per-page queries into 0).
     */
    protected static function allCached(): array
    {
        if (static::$memoryCache !== null) {
            return static::$memoryCache;
        }

        try {
            static::$memoryCache = Cache::remember(static::CACHE_KEY, 3600, function () {
                $map = [];
                foreach (static::all(['key', 'value', 'type', 'group']) as $row) {
                    $map[$row->key] = [
                        'value' => $row->value,
                        'type'  => $row->type ?? 'text',
                        'group' => $row->group ?? 'general',
                    ];
                }
                return $map;
            });
        } catch (\Throwable $e) {
            $map = [];
            foreach (static::all(['key', 'value', 'type', 'group']) as $row) {
                $map[$row->key] = [
                    'value' => $row->value,
                    'type'  => $row->type ?? 'text',
                    'group' => $row->group ?? 'general',
                ];
            }
            static::$memoryCache = $map;
        }

        return static::$memoryCache;
    }

    /**
     * Get a setting by key with an optional default.
     */
    public static function get(string $key, $default = null)
    {
        $all = static::allCached();
        if (!isset($all[$key])) {
            return $default;
        }

        $entry = $all[$key];

        return match ($entry['type']) {
            'boolean' => filter_var($entry['value'], FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $entry['value'],
            'json'    => json_decode((string) $entry['value'], true),
            default   => $entry['value'] ?? $default,
        };
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, $value, string $group = 'general', string $type = 'text', ?string $label = null, ?string $description = null): self
    {
        $saveValue = is_array($value) ? json_encode($value) : (string) $value;

        $model = static::updateOrCreate(
            ['key' => $key],
            [
                'group'       => $group,
                'value'       => $saveValue,
                'type'        => $type,
                'label'       => $label ?? ucwords(str_replace('_', ' ', $key)),
                'description' => $description,
            ]
        );

        static::clearCache();

        return $model;
    }

    /**
     * Retrieve all settings grouped by their category.
     */
    public static function getAllGrouped(): array
    {
        $grouped = [];
        foreach (static::allCached() as $key => $entry) {
            $grouped[$entry['group']][$key] = $entry['value'];
        }

        return $grouped;
    }
}
