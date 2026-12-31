<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WpPost extends Model
{
    protected $table = 'iassw_posts';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'post_author',
        'post_date',
        'post_date_gmt',
        'post_content',
        'post_title',
        'post_excerpt',
        'post_status',
        'comment_status',
        'ping_status',
        'post_password',
        'post_name',
        'to_ping',
        'pinged',
        'post_modified',
        'post_modified_gmt',
        'post_content_filtered',
        'post_parent',
        'guid',
        'menu_order',
        'post_type',
        'post_mime_type',
        'comment_count',
    ];

    protected $casts = [
        'post_date' => 'datetime',
        'post_modified' => 'datetime',
    ];

    protected static function booted(): void
    {
        $clear = function (self $post) {
            try {
                Cache::forget('iassw_home_latest_posts_v1');
                Cache::forget('iassw_news_active_categories_v1');
                Cache::forget('iassw_news_db_categories');
                Cache::forget('iassw_news_category_counts');
                Cache::forget('iassw_news_all_counts');
                Cache::forget("iassw_post_thumb_{$post->ID}");
                Cache::forget("iassw_post_cats_{$post->ID}");
                Cache::forget("iassw_post_cat_slugs_{$post->ID}");
            } catch (\Throwable $e) {
                // ignore
            }
        };
        static::saved($clear);
        static::deleted($clear);
    }

    /**
     * Postmeta relation.
     */
    public function meta(): HasMany
    {
        return $this->hasMany(WpPostMeta::class, 'post_id', 'ID');
    }

    /**
     * Post comments relation.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(WpComment::class, 'comment_post_ID', 'ID')
            ->where('comment_approved', '1')
            ->orderBy('comment_date', 'asc');
    }

    /**
     * Get specific meta value.
     */
    public function getMeta(string $key, $default = null)
    {
        $item = $this->meta->firstWhere('meta_key', $key);
        return $item ? $item->meta_value : $default;
    }

    /**
     * Set or update meta value.
     */
    public function setMeta(string $key, $value): void
    {
        $item = WpPostMeta::where('post_id', $this->ID)->where('meta_key', $key)->first();
        if ($item) {
            $item->update(['meta_value' => $value]);
        } else {
            WpPostMeta::create([
                'post_id' => $this->ID,
                'meta_key' => $key,
                'meta_value' => $value,
            ]);
        }
        try {
            Cache::forget("iassw_post_thumb_{$this->ID}");
            Cache::forget('iassw_home_latest_posts_v1');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Thumbnail image URL from attachment, meta, or content (cached per post to eliminate N+1 queries).
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $cacheKey = "iassw_post_thumb_{$this->ID}";
        try {
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                return $cached === '__NONE__' ? null : $cached;
            }
        } catch (\Throwable $e) {
            // fallback
        }

        $resolved = null;

        // 1. Direct meta thumbnail url if stored
        $directUrl = $this->getMeta('_thumbnail_url');
        if (!empty($directUrl)) {
            $resolved = $directUrl;
        }

        // 2. Standard WordPress _thumbnail_id (fetch only guid column instead of full row)
        if ($resolved === null) {
            $thumbId = $this->getMeta('_thumbnail_id');
            if ($thumbId) {
                $guid = static::where('ID', $thumbId)->value('guid');
                if (!empty($guid)) {
                    $resolved = $guid;
                }
            }
        }

        // 3. Try to find image embedded in post_content
        if ($resolved === null && !empty($this->post_content) && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $this->post_content, $matches)) {
            $resolved = $matches[1];
        }

        try {
            Cache::put($cacheKey, $resolved ?? '__NONE__', 600);
        } catch (\Throwable $e) {
            // ignore
        }

        return $resolved;
    }

    /**
     * Attached document URL (PDF, DOC, PPT) from meta or post_content.
     */
    public function getDocumentUrlAttribute(): ?string
    {
        $metaDoc = $this->getMeta('_document_file_url');
        if (!empty($metaDoc)) {
            return $metaDoc;
        }

        if (!empty($this->post_content) && preg_match('/(?:href|src)=["\']([^"\']+\.(?:pdf|doc|docx|ppt|pptx|xls|xlsx))["\']/i', $this->post_content, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * External resource or video URL from meta or post_content.
     */
    public function getExternalUrlAttribute(): ?string
    {
        $metaExt = $this->getMeta('_external_url');
        if (!empty($metaExt)) {
            return $metaExt;
        }

        if (!empty($this->post_content) && preg_match('/(?:youtube\.com\/(?:embed\/|watch\?v=)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $this->post_content, $m)) {
            return 'https://www.youtube.com/watch?v=' . $m[1];
        }

        return null;
    }

    /**
     * Resource sub-category slug.
     */
    public function getResourceCategoryAttribute(): string
    {
        return (string) $this->getMeta('_resource_category', 'global-documents');
    }

    /**
     * Content Access Level: 'public' (Free / Open Access) or 'members' (Members Only).
     */
    public function getAccessLevelAttribute(): string
    {
        $metaAccess = $this->getMeta('_access_level');
        if ($metaAccess === 'members' || $metaAccess === 'public') {
            return $metaAccess;
        }

        $catSlugs = array_map('strtolower', $this->categories_slugs);
        if (in_array('members-zone', $catSlugs)) {
            return 'members';
        }

        return 'public';
    }

    /**
     * Whether this post/resource is restricted to active IASSW Members.
     */
    public function getIsMembersOnlyAttribute(): bool
    {
        return $this->access_level === 'members';
    }

    /**
     * Check if the given user (or current guest) is allowed to access the full content & downloads.
     */
    public function canBeAccessedBy(?User $user = null): bool
    {
        if (!$this->is_members_only) {
            return true;
        }

        return $user && ($user->isMember() || $user->canAccessAdminPanel());
    }

    /**
     * Unified Post Section Type (news, resource, newsletter, announcements, presidents-update, events-calendar, in-the-news, conferences, world-social-work-day).
     */
    public function getPostSectionAttribute(): string
    {
        $metaType = $this->getMeta('_post_section_type');
        if (!empty($metaType)) {
            return $metaType;
        }

        if ($this->post_type === 'resource') {
            return 'resource';
        }

        $catSlugs = array_map('strtolower', $this->categories_slugs);
        if (in_array('resources', $catSlugs) || in_array('global-documents', $catSlugs) || in_array('publications', $catSlugs)) {
            return 'resource';
        }
        if (in_array('newsletter', $catSlugs) || in_array('iassw-un-ny-newsletters', $catSlugs)) {
            return 'newsletter';
        }
        if (in_array('presidents-update', $catSlugs)) {
            return 'presidents-update';
        }
        if (in_array('events-calendar', $catSlugs) || in_array('workshops', $catSlugs)) {
            return 'events-calendar';
        }
        if (in_array('in-the-news', $catSlugs)) {
            return 'in-the-news';
        }
        if (in_array('conferences', $catSlugs)) {
            return 'conferences';
        }
        if (in_array('world-social-work-day', $catSlugs) || in_array('wswd-2021', $catSlugs) || in_array('wswd2023', $catSlugs)) {
            return 'world-social-work-day';
        }
        if (in_array('announcements', $catSlugs)) {
            return 'announcements';
        }

        return 'news';
    }

    /**
     * Human-readable label for the post's target section.
     */
    public function getPostSectionLabelAttribute(): string
    {
        $map = [
            'news' => 'News & Updates',
            'announcements' => 'Announcement',
            'resource' => 'Resource / Document',
            'newsletter' => 'Newsletter',
            'presidents-update' => "President's Update",
            'events-calendar' => 'Event / Webinar',
            'in-the-news' => 'IASSW in the News',
            'conferences' => 'Conference',
            'world-social-work-day' => 'World Social Work Day',
        ];

        return $map[$this->post_section] ?? 'News & Updates';
    }

    /**
     * Cleaned decoded title.
     */
    public function getCleanTitleAttribute(): string
    {
        return trim(html_entity_decode(strip_tags((string) $this->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    /**
     * Cleaned decoded excerpt.
     */
    public function getCleanExcerptAttribute(): string
    {
        $raw = !empty($this->post_excerpt) ? $this->post_excerpt : $this->post_content;
        $noShortcodes = preg_replace('/\[[^\]]+\]/', ' ', (string) $raw);
        $clean = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($noShortcodes), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        return Str::limit($clean, 170);
    }

    /**
     * Formatted publication date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->post_date ? Carbon::parse($this->post_date)->format('d/m/y') : '';
    }

    /**
     * Categories list (names) associated with this post.
     */
    public function getCategoriesListAttribute(): array
    {
        return Cache::remember("iassw_post_cats_{$this->ID}", 600, function () {
            return DB::table('iassw_term_relationships as tr')
                ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                ->where('tr.object_id', $this->ID)
                ->whereIn('tt.taxonomy', ['category', 'resource_category'])
                ->pluck('t.name')
                ->toArray();
        });
    }

    /**
     * Categories slugs associated with this post.
     */
    public function getCategoriesSlugsAttribute(): array
    {
        return Cache::remember("iassw_post_cat_slugs_{$this->ID}", 600, function () {
            return DB::table('iassw_term_relationships as tr')
                ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                ->where('tr.object_id', $this->ID)
                ->whereIn('tt.taxonomy', ['category', 'resource_category'])
                ->pluck('t.slug')
                ->toArray();
        });
    }

    /**
     * Category term_taxonomy_ids associated with this post.
     */
    public function getCategoriesTaxonomyIdsAttribute(): array
    {
        return DB::table('iassw_term_relationships as tr')
            ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
            ->where('tr.object_id', $this->ID)
            ->where('tt.taxonomy', 'category')
            ->pluck('tr.term_taxonomy_id')
            ->map(fn($id) => (int) $id)
            ->toArray();
    }

    /**
     * Tags list (names) associated with this post.
     */
    public function getTagsListAttribute(): array
    {
        return DB::table('iassw_term_relationships as tr')
            ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
            ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
            ->where('tr.object_id', $this->ID)
            ->where('tt.taxonomy', 'post_tag')
            ->pluck('t.name')
            ->toArray();
    }

    /**
     * Tag term_taxonomy_ids associated with this post.
     */
    public function getTagsTaxonomyIdsAttribute(): array
    {
        return DB::table('iassw_term_relationships as tr')
            ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
            ->where('tr.object_id', $this->ID)
            ->where('tt.taxonomy', 'post_tag')
            ->pluck('tr.term_taxonomy_id')
            ->map(fn($id) => (int) $id)
            ->toArray();
    }

    /**
     * Synchronize post categories and maintain term_taxonomy counts.
     */
    public function syncCategories(array $newTtIds): void
    {
        $newTtIds = array_values(array_unique(array_filter(array_map('intval', $newTtIds))));
        $oldTtIds = $this->categories_taxonomy_ids;

        $toRemove = array_diff($oldTtIds, $newTtIds);
        $toAdd = array_diff($newTtIds, $oldTtIds);

        if (!empty($toRemove)) {
            DB::table('iassw_term_relationships')
                ->where('object_id', $this->ID)
                ->whereIn('term_taxonomy_id', $toRemove)
                ->delete();
            DB::table('iassw_term_taxonomy')
                ->whereIn('term_taxonomy_id', $toRemove)
                ->where('count', '>', 0)
                ->decrement('count');
        }

        if (!empty($toAdd)) {
            $inserts = [];
            foreach ($toAdd as $ttId) {
                $inserts[] = [
                    'object_id' => $this->ID,
                    'term_taxonomy_id' => $ttId,
                    'term_order' => 0,
                ];
            }
            DB::table('iassw_term_relationships')->insertOrIgnore($inserts);
            DB::table('iassw_term_taxonomy')
                ->whereIn('term_taxonomy_id', $toAdd)
                ->increment('count');
        }

        try {
            Cache::forget("iassw_post_cats_{$this->ID}");
            Cache::forget("iassw_post_cat_slugs_{$this->ID}");
            Cache::forget('iassw_home_latest_posts_v1');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Synchronize post tags (from array of term_taxonomy_ids and/or comma-separated tag names).
     */
    public function syncTags(array $tagTtIds = [], ?string $newTagsCsv = null): void
    {
        $finalTtIds = array_values(array_unique(array_filter(array_map('intval', $tagTtIds))));

        if (!empty($newTagsCsv)) {
            $rawNames = array_filter(array_map('trim', explode(',', $newTagsCsv)));
            foreach ($rawNames as $tagName) {
                $tagSlug = Str::slug($tagName);
                if (empty($tagSlug)) {
                    continue;
                }

                $existing = DB::table('iassw_terms as t')
                    ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
                    ->where('tt.taxonomy', 'post_tag')
                    ->where('t.slug', $tagSlug)
                    ->select('tt.term_taxonomy_id')
                    ->first();

                if ($existing) {
                    $finalTtIds[] = (int) $existing->term_taxonomy_id;
                } else {
                    $termRow = DB::table('iassw_terms')->where('slug', $tagSlug)->first();
                    $termId = $termRow ? $termRow->term_id : DB::table('iassw_terms')->insertGetId([
                        'name' => $tagName,
                        'slug' => $tagSlug,
                        'term_group' => 0,
                    ]);

                    $newTtId = DB::table('iassw_term_taxonomy')->insertGetId([
                        'term_id' => $termId,
                        'taxonomy' => 'post_tag',
                        'description' => '',
                        'parent' => 0,
                        'count' => 0,
                    ]);

                    $finalTtIds[] = (int) $newTtId;
                }
            }
        }

        $finalTtIds = array_values(array_unique($finalTtIds));
        $oldTtIds = $this->tags_taxonomy_ids;

        $toRemove = array_diff($oldTtIds, $finalTtIds);
        $toAdd = array_diff($finalTtIds, $oldTtIds);

        if (!empty($toRemove)) {
            DB::table('iassw_term_relationships')
                ->where('object_id', $this->ID)
                ->whereIn('term_taxonomy_id', $toRemove)
                ->delete();
            DB::table('iassw_term_taxonomy')
                ->whereIn('term_taxonomy_id', $toRemove)
                ->where('count', '>', 0)
                ->decrement('count');
        }

        if (!empty($toAdd)) {
            $inserts = [];
            foreach ($toAdd as $ttId) {
                $inserts[] = [
                    'object_id' => $this->ID,
                    'term_taxonomy_id' => $ttId,
                    'term_order' => 0,
                ];
            }
            DB::table('iassw_term_relationships')->insertOrIgnore($inserts);
            DB::table('iassw_term_taxonomy')
                ->whereIn('term_taxonomy_id', $toAdd)
                ->increment('count');
        }

        try {
            Cache::forget("iassw_post_cats_{$this->ID}");
            Cache::forget("iassw_post_cat_slugs_{$this->ID}");
            Cache::forget('iassw_home_latest_posts_v1');
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Primary category name for display.
     */
    public function getPrimaryCategoryAttribute(): string
    {
        $cats = $this->categories_list;
        foreach ($cats as $cat) {
            if (strcasecmp($cat, 'Featured') !== 0 && strcasecmp($cat, 'Uncategorized') !== 0) {
                return $cat;
            }
        }
        return $cats[0] ?? $this->post_section_label;
    }

    /**
     * Scopes
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('post_status', 'publish');
    }

    public function scopePosts(Builder $query): Builder
    {
        return $query->whereIn('post_type', ['post', 'resource', 'resources', 'articles', 'announcements']);
    }

    public function scopeWebinars(Builder $query): Builder
    {
        return $query->where('post_type', 'wswebinars');
    }

    public function scopeResources(Builder $query): Builder
    {
        return $query->where('post_type', 'resource');
    }

    /**
     * Filter posts by access level ('members' or 'public').
     */
    public function scopeFilterAccess(Builder $query, string $access): Builder
    {
        $access = strtolower(trim($access));
        if ($access === 'members') {
            return $query->where(function ($w) {
                $w->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_postmeta as pm')
                        ->whereColumn('pm.post_id', 'iassw_posts.ID')
                        ->where('pm.meta_key', '_access_level')
                        ->where('pm.meta_value', 'members');
                })->orWhereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('iassw_term_relationships as tr')
                        ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                        ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                        ->whereColumn('tr.object_id', 'iassw_posts.ID')
                        ->where('tt.taxonomy', 'category')
                        ->where('t.slug', 'members-zone');
                });
            });
        }

        if ($access === 'public') {
            return $query->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('iassw_postmeta as pm')
                    ->whereColumn('pm.post_id', 'iassw_posts.ID')
                    ->where('pm.meta_key', '_access_level')
                    ->where('pm.meta_value', 'members');
            })->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('iassw_term_relationships as tr')
                    ->join('iassw_term_taxonomy as tt', 'tr.term_taxonomy_id', '=', 'tt.term_taxonomy_id')
                    ->join('iassw_terms as t', 'tt.term_id', '=', 't.term_id')
                    ->whereColumn('tr.object_id', 'iassw_posts.ID')
                    ->where('tt.taxonomy', 'category')
                    ->where('t.slug', 'members-zone');
            });
        }

        return $query;
    }

    public function scopeFilterCategory(Builder $query, string $category): Builder
    {
        if (empty($category) || strtolower($category) === 'all') {
            return $query;
        }

        // Resolve matching term_ids and recursively collect all multi-level child term_ids
        $allTax = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->whereIn('tt.taxonomy', ['category', 'resource_category'])
            ->select('t.term_id', 't.name', 't.slug', 'tt.parent', 'tt.term_taxonomy_id')
            ->get();

        $catSlug = Str::slug($category);
        $exactMatchTermIds = [];
        $partialMatchTermIds = [];
        $childrenByParent = [];
        $termTaxonomyMap = [];

        foreach ($allTax as $row) {
            $p = (int) $row->parent;
            $tid = (int) $row->term_id;
            $childrenByParent[$p][] = $tid;
            $termTaxonomyMap[$tid][] = (int) $row->term_taxonomy_id;

            if (strtolower((string) $row->slug) === $catSlug || strtolower((string) $row->slug) === strtolower($category)) {
                $exactMatchTermIds[] = $tid;
            } elseif (stripos((string) $row->name, $category) !== false) {
                $partialMatchTermIds[] = $tid;
            }
        }

        // Prefer exact slug matches so e.g. "news" doesn't also pull "Newsletter 2025" or "Covid-19 News".
        $matchedTermIds = !empty($exactMatchTermIds) ? $exactMatchTermIds : $partialMatchTermIds;

        // BFS to collect all descendant sub-categories (Level 2, Level 3, etc.)
        $queue = $matchedTermIds;
        $allTargetTermIds = array_fill_keys($matchedTermIds, true);
        while (!empty($queue)) {
            $curr = array_shift($queue);
            if (!empty($childrenByParent[$curr])) {
                foreach ($childrenByParent[$curr] as $childId) {
                    if (!isset($allTargetTermIds[$childId])) {
                        $allTargetTermIds[$childId] = true;
                        $queue[] = $childId;
                    }
                }
            }
        }
        $targetIds = array_keys($allTargetTermIds);

        $ttIds = [];
        foreach ($targetIds as $tid) {
            if (!empty($termTaxonomyMap[$tid])) {
                foreach ($termTaxonomyMap[$tid] as $ttid) {
                    $ttIds[] = $ttid;
                }
            }
        }

        if (empty($ttIds)) {
            return $query->whereRaw('0 = 1');
        }

        return $query->whereIn('iassw_posts.ID', function ($sub) use ($ttIds) {
            $sub->select('object_id')
                ->from('iassw_term_relationships')
                ->whereIn('term_taxonomy_id', $ttIds);
        });
    }

    public function scopeFilterTag(Builder $query, string $tag): Builder
    {
        if (empty($tag) || strtolower($tag) === 'all') {
            return $query;
        }

        $tagSlug = Str::slug($tag);
        $ttIds = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'post_tag')
            ->where(function ($w) use ($tag, $tagSlug) {
                $w->where('t.slug', $tagSlug)
                  ->orWhere('t.name', 'like', '%' . $tag . '%');
            })
            ->pluck('tt.term_taxonomy_id')
            ->toArray();

        if (empty($ttIds)) {
            return $query->whereRaw('0 = 1');
        }

        return $query->whereIn('iassw_posts.ID', function ($sub) use ($ttIds) {
            $sub->select('object_id')
                ->from('iassw_term_relationships')
                ->whereIn('term_taxonomy_id', $ttIds);
        });
    }

    /**
     * Helper to check if post has any of the given category slugs or _post_section_type meta.
     * Uses fast non-correlated subqueries on indexed term_taxonomy_id rather than slow full scans.
     */
    protected function applyCategoryOrMetaMatch(Builder $w, array $slugs, array $metaTypes = []): void
    {
        $ttIds = DB::table('iassw_terms as t')
            ->join('iassw_term_taxonomy as tt', 't.term_id', '=', 'tt.term_id')
            ->whereIn('t.slug', $slugs)
            ->whereIn('tt.taxonomy', ['category', 'resource_category'])
            ->pluck('tt.term_taxonomy_id')
            ->toArray();

        if (!empty($ttIds)) {
            $w->orWhereIn('iassw_posts.ID', function ($sub) use ($ttIds) {
                $sub->select('object_id')
                    ->from('iassw_term_relationships')
                    ->whereIn('term_taxonomy_id', $ttIds);
            });
        }

        if (!empty($metaTypes)) {
            $w->orWhereIn('iassw_posts.ID', function ($sub) use ($metaTypes) {
                $sub->select('post_id')
                    ->from('iassw_postmeta')
                    ->where('meta_key', '_post_section_type')
                    ->whereIn('meta_value', $metaTypes);
            });
        }
    }

    /**
     * Scope to filter posts by section/category topic (announcements, president, in-the-news, events, conferences, wswd, resources, newsletter).
     */
    public function scopeFilterTopic(Builder $query, string $category): Builder
    {
        $slug = strtolower(trim($category));
        if (empty($slug) || $slug === 'all') {
            return $query;
        }

        switch ($slug) {
            case 'presidents-update':
            case 'president':
            case 'presidents':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%president%')
                      ->orWhere('post_title', 'LIKE', '%presidential%');
                    $this->applyCategoryOrMetaMatch($w, ['presidents-update', 'newsletter', 'iassw-un-ny-newsletters'], ['presidents-update', 'newsletter']);
                });

            case 'newsletter':
            case 'newsletters':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%newsletter%')
                      ->orWhere('post_title', 'LIKE', '%bulletin%');
                    $this->applyCategoryOrMetaMatch($w, ['newsletter', 'iassw-un-ny-newsletters'], ['newsletter']);
                });

            case 'resource':
            case 'resources':
                return $query->where(function ($w) {
                    $w->where('post_type', 'resource');
                    $this->applyCategoryOrMetaMatch($w, ['resources', 'global-documents', 'publications', 'education', 'research'], ['resource']);
                });

            case 'events-calendar':
            case 'events':
            case 'event':
            case 'webinars':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%webinar%')
                      ->orWhere('post_title', 'LIKE', '%workshop%')
                      ->orWhere('post_title', 'LIKE', '%colloquium%')
                      ->orWhere('post_title', 'LIKE', '%seminar%')
                      ->orWhere('post_title', 'LIKE', '%calendar%');
                    $this->applyCategoryOrMetaMatch($w, ['events-calendar', 'workshops', 'webinars'], ['events-calendar']);
                });

            case 'conferences':
            case 'conference':
            case 'swesd':
            case 'swsd':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%conference%')
                      ->orWhere('post_title', 'LIKE', '%swsd%')
                      ->orWhere('post_title', 'LIKE', '%swesd%')
                      ->orWhere('post_title', 'LIKE', '%biennial%')
                      ->orWhere('post_title', 'LIKE', '%congress%')
                      ->orWhere('post_title', 'LIKE', '%symposium%');
                    $this->applyCategoryOrMetaMatch($w, ['conferences', 'iswed2021'], ['conferences']);
                });

            case 'world-social-work-day':
            case 'wswd':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%world social work day%')
                      ->orWhere('post_title', 'LIKE', '%wswd%');
                    $this->applyCategoryOrMetaMatch($w, ['world-social-work-day', 'wswd-2021', 'wswd2023', 'wdwd2022'], ['world-social-work-day']);
                });

            case 'in-the-news':
            case 'press':
            case 'media':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%in the news%')
                      ->orWhere('post_title', 'LIKE', '%press%')
                      ->orWhere('post_title', 'LIKE', '%newsletter%')
                      ->orWhere('post_title', 'LIKE', '%statement%')
                      ->orWhere('post_title', 'LIKE', '%media%');
                    $this->applyCategoryOrMetaMatch($w, ['in-the-news', 'newsletter', 'iassw-un-ny-newsletters'], ['in-the-news', 'newsletter']);
                });

            case 'announcements':
                return $query->where(function ($w) {
                    $this->applyCategoryOrMetaMatch($w, ['announcements', 'news'], ['announcements', 'news']);
                });

            case 'education':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%education%')
                      ->orWhere('post_title', 'LIKE', '%curriculum%')
                      ->orWhere('post_title', 'LIKE', '%training%')
                      ->orWhere('post_title', 'LIKE', '%teaching%')
                      ->orWhere('post_title', 'LIKE', '%standards%');
                    $this->applyCategoryOrMetaMatch($w, ['education', 'covid-19-teaching'], ['education']);
                });

            case 'research':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%research%')
                      ->orWhere('post_title', 'LIKE', '%scholar%')
                      ->orWhere('post_title', 'LIKE', '%study%')
                      ->orWhere('post_title', 'LIKE', '%grant%')
                      ->orWhere('post_title', 'LIKE', '%journal%');
                    $this->applyCategoryOrMetaMatch($w, ['research', 'research-reports'], ['research']);
                });

            case 'global-advocacy':
            case 'advocacy':
                return $query->where(function ($w) {
                    $w->where('post_title', 'LIKE', '%un %')
                      ->orWhere('post_title', 'LIKE', '%united nations%')
                      ->orWhere('post_title', 'LIKE', '%advocacy%')
                      ->orWhere('post_title', 'LIKE', '%human rights%')
                      ->orWhere('post_title', 'LIKE', '%statement%')
                      ->orWhere('post_title', 'LIKE', '%policy%');
                    $this->applyCategoryOrMetaMatch($w, ['global-advocacy', 'consultation-on-next-global-agenda-2020-2030'], ['global-advocacy']);
                });

            case 'news':
            case 'news-and-updates':
                return $query->filterCategory('news');

            case 'featured':
                return $query->filterCategory('featured');

            case 'members-zone':
                return $query->filterCategory('members-zone');

            default:
                return $query->filterCategory($slug);
        }
    }

    /**
     * Get the clean URL slug or fallback to ID.
     */
    public function getSlugAttribute(): string
    {
        return !empty($this->post_name) ? (string) $this->post_name : (string) $this->ID;
    }

    /**
     * Use post_name (slug) for route-model binding and route generation.
     */
    public function getRouteKeyName(): string
    {
        return 'post_name';
    }

    /**
     * Return slug for route parameters (fallback to ID).
     */
    public function getRouteKey(): mixed
    {
        return !empty($this->post_name) ? $this->post_name : $this->ID;
    }

    /**
     * Get the canonical frontend URL for this post/resource.
     */
    public function getFrontendUrlAttribute(): string
    {
        $slug = $this->slug;
        if ($this->post_type === 'resource' || $this->post_section === 'resource') {
            return url('/resources/' . $slug);
        }
        return url('/news/' . $slug);
    }

    /**
     * Get the SEO Meta Title (Yoast / SEOPress / custom or auto-generated).
     */
    public function getSeoTitleAttribute(): string
    {
        $val = $this->getMeta('_yoast_wpseo_title') 
            ?: $this->getMeta('_seopress_titles_title') 
            ?: $this->getMeta('_seo_title');
        if (!empty($val)) {
            return (string) $val;
        }
        return $this->clean_title ? ($this->clean_title . ' – IASSW AIETS') : '';
    }

    /**
     * Get the SEO Meta Description (Yoast / SEOPress / custom or excerpt fallback).
     */
    public function getSeoDescriptionAttribute(): string
    {
        $val = $this->getMeta('_yoast_wpseo_metadesc') 
            ?: $this->getMeta('_seopress_titles_desc') 
            ?: $this->getMeta('_seo_description');
        if (!empty($val)) {
            return (string) $val;
        }
        return (string) ($this->clean_excerpt ?: \Illuminate\Support\Str::limit(strip_tags($this->post_content), 155));
    }

    /**
     * Get the SEO Focus Keywords (Yoast / SEOPress / custom or tags fallback).
     */
    public function getSeoKeywordsAttribute(): string
    {
        $val = $this->getMeta('_yoast_wpseo_focuskw') 
            ?: $this->getMeta('_seopress_analysis_target_kw') 
            ?: $this->getMeta('_seo_keywords');
        if (!empty($val)) {
            return (string) $val;
        }
        $tags = $this->tags_list;
        return !empty($tags) ? implode(', ', array_slice($tags, 0, 5)) : '';
    }

    /**
     * Get the SEO Canonical URL.
     */
    public function getSeoCanonicalUrlAttribute(): string
    {
        $val = $this->getMeta('_seopress_robots_canonical') 
            ?: $this->getMeta('_seo_canonical_url');
        if (!empty($val)) {
            return (string) $val;
        }
        return $this->frontend_url;
    }
}
