<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PodcastCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Return active podcast category names (with safe fallback if table not yet migrated).
     */
    public static function activeNames(?string $includeCurrent = null): array
    {
        $fallback = [
            'Education',
            'Technology',
            'Climate Justice',
            'Environment',
            'Migration',
            'Gender Equality',
            'Human Rights',
            'Global Advocacy',
            'Research & Practice',
            'General',
        ];

        try {
            if (!Schema::hasTable('podcast_categories')) {
                $names = $fallback;
            } else {
                $names = static::active()->pluck('name')->all();
                if (empty($names)) {
                    $names = $fallback;
                }
            }
        } catch (\Throwable $e) {
            $names = $fallback;
        }

        if ($includeCurrent !== null && trim($includeCurrent) !== '') {
            $cur = trim($includeCurrent);
            $already = collect($names)->contains(fn ($n) => strcasecmp($n, $cur) === 0);
            if (!$already) {
                $names[] = $cur;
            }
        }

        return $names;
    }
}
