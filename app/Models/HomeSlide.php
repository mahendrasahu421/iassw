<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'media_type',
        'image_path',
        'images',
        'video_url',
        'badge_text',
        'title',
        'title_highlight',
        'subtitle',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'images'     => 'array',
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => \Illuminate\Support\Facades\Cache::forget('iassw_home_slides_v1'));
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('iassw_home_slides_v1'));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public static function resolveAssetUrl(?string $path): string
    {
        $path = trim((string) ($path ?? ''));
        if ($path === '') {
            return asset('images/hero.svg');
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'storage/') || str_starts_with($path, 'images/') || str_starts_with($path, 'uploads/')) {
            return asset($path);
        }
        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }
        return asset('storage/' . ltrim($path, '/'));
    }

    public function getImageUrlAttribute(): string
    {
        $paths = $this->all_image_paths;
        return self::resolveAssetUrl($paths[0] ?? $this->image_path);
    }

    /**
     * All raw image paths assigned to this slide (deduplicated, preserving order).
     */
    public function getAllImagePathsAttribute(): array
    {
        $list = [];
        if (is_array($this->images)) {
            foreach ($this->images as $p) {
                $p = trim((string) $p);
                if ($p !== '' && !in_array($p, $list, true)) {
                    $list[] = $p;
                }
            }
        }
        $primary = trim((string) ($this->image_path ?? ''));
        if ($primary !== '' && !in_array($primary, $list, true)) {
            array_unshift($list, $primary);
        }
        return $list;
    }

    /**
     * Resolved public URLs for all images on this slide.
     */
    public function getAllImageUrlsAttribute(): array
    {
        $paths = $this->all_image_paths;
        if (empty($paths)) {
            return [asset('images/hero.svg')];
        }
        return array_map(fn ($p) => self::resolveAssetUrl($p), $paths);
    }

    public function getVideoSourceUrlAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }
        if (str_starts_with($url, 'storage/') || str_starts_with($url, 'uploads/')) {
            return asset($url);
        }
        return asset('storage/' . ltrim($url, '/'));
    }

    public function getYoutubeIdAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|shorts)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public function getIsDirectVideoAttribute(): bool
    {
        if ($this->media_type !== 'video' || !$this->video_url) {
            return false;
        }
        return $this->youtube_id === null;
    }
}
