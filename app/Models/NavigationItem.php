<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class NavigationItem extends Model
{
    /** @var array<string, \Illuminate\Database\Eloquent\Collection> */
    protected static array $treeMemoryCache = [];

    protected $fillable = [
        'title',
        'slug',
        'url',
        'parent_id',
        'location',
        'sort_order',
        'icon',
        'roles',
        'is_active',
        'page_title',
        'page_subtitle',
        'hero_badge',
        'page_content',
    ];

    protected $casts = [
        'roles' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saved(fn() => static::clearTreeCache());
        static::deleted(fn() => static::clearTreeCache());
    }

    public static function clearTreeCache(): void
    {
        static::$treeMemoryCache = [];
        foreach (['main', 'header', 'footer', 'sidebar', 'top'] as $loc) {
            try {
                Cache::forget("iassw_nav_tree_{$loc}_v1");
            } catch (\Throwable $e) {
                // ignore
            }
        }
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(NavigationItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    /**
     * Check if a given user (or guest) can view this navigation item.
     */
    public function isVisibleFor(?User $user): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $roles = $this->roles ?? ['public'];

        // If 'public' is permitted, anyone can see it
        if (in_array('public', $roles)) {
            return true;
        }

        // If user is guest and 'public' is not permitted, cannot view
        if (!$user) {
            return false;
        }

        // Superadmin has access to everything
        if ($user->role === 'superadmin') {
            return true;
        }

        // Check if user's specific role is permitted
        return in_array($user->role, $roles);
    }

    /**
     * Get the active navigation tree for a given location, filtered by current user permissions.
     */
    public static function getTree(string $location = 'main', ?User $user = null)
    {
        if (!isset(static::$treeMemoryCache[$location])) {
            try {
                static::$treeMemoryCache[$location] = Cache::remember("iassw_nav_tree_{$location}_v1", 3600, function () use ($location) {
                    return self::where('location', $location)
                        ->whereNull('parent_id')
                        ->where('is_active', true)
                        ->with([
                            'children' => function ($q) {
                                $q->where('is_active', true)->orderBy('sort_order', 'asc');
                            }
                        ])
                        ->orderBy('sort_order', 'asc')
                        ->get();
                });
            } catch (\Throwable $e) {
                static::$treeMemoryCache[$location] = self::where('location', $location)
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->with([
                        'children' => function ($q) {
                            $q->where('is_active', true)->orderBy('sort_order', 'asc');
                        }
                    ])
                    ->orderBy('sort_order', 'asc')
                    ->get();
            }
        }

        $items = static::$treeMemoryCache[$location];

        // Filter items and their children by user visibility (clone parents so cached relation isn't mutated)
        return $items->filter(fn($parent) => $parent->isVisibleFor($user))
            ->map(function ($parent) use ($user) {
                $cloned = clone $parent;
                if ($parent->relationLoaded('children') && $parent->children->isNotEmpty()) {
                    $cloned->setRelation('children', $parent->children->filter(fn($child) => $child->isVisibleFor($user))->values());
                }
                return $cloned;
            })
            ->values();
    }
}
