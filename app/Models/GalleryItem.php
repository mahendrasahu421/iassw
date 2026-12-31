<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'gallery_category_id',
        'category',
        'media_type',
        'image_path',
        'video_url',
        'caption',
        'event_date',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'gallery_category_id' => 'integer',
        'event_date'          => 'date',
        'sort_order'          => 'integer',
        'is_active'           => 'boolean',
    ];

    public function categoryRecord()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('event_date')->orderByDesc('id');
    }

    public function getIsVideoAttribute(): bool
    {
        return strtolower((string) ($this->media_type ?? 'image')) === 'video';
    }

    public function getYoutubeIdAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_\-]{11})/i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public function getVimeoIdAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public function getVideoPlayUrlAttribute(): ?string
    {
        $url = trim((string) ($this->video_url ?? ''));
        if ($url === '') {
            return null;
        }
        if ($yt = $this->youtube_id) {
            return 'https://www.youtube.com/embed/' . $yt . '?rel=0';
        }
        if ($vm = $this->vimeo_id) {
            return 'https://player.vimeo.com/video/' . $vm;
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }
        return asset('storage/' . ltrim($url, '/'));
    }

    public function getIsEmbedVideoAttribute(): bool
    {
        return $this->youtube_id !== null || $this->vimeo_id !== null;
    }

    public function getImageUrlAttribute(): string
    {
        $p = trim((string) ($this->image_path ?? ''));
        if ($p !== '') {
            if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, '/')) {
                return $p;
            }
            return asset('storage/' . ltrim($p, '/'));
        }

        if ($this->is_video && $this->youtube_id) {
            return 'https://i.ytimg.com/vi/' . $this->youtube_id . '/hqdefault.jpg';
        }

        return asset('images/resource-curated-1.png');
    }
}
