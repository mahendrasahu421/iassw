<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = ['type', 'data', 'sort', 'published', 'published_at', 'source'];

    protected $casts = ['data' => 'array', 'published' => 'boolean', 'published_at' => 'datetime'];

    /**
     * Published rows of a type as POSITIONAL arrays, in the field order of config/cms.php.
     * (the Blade pages read $row[0], $row[1] ...)
     */
    public static function rows(string $type, ?int $limit = null): array
    {
        $fields = array_keys(config("cms.$type.fields", []));
        $q = static::where('type', $type)->where('published', true)
            ->orderBy('sort')->orderByDesc('published_at')->orderBy('id');
        if ($limit) {
            $q->limit($limit);
        }

        return $q->get()->map(function ($c) use ($fields) {
            return array_map(fn ($f) => $c->data[$f] ?? '', $fields);
        })->values()->all();
    }

    /** Image URL: uploaded file (storage/.. or uploads/..) or a file in public/images. */
    public static function img(?string $value): string
    {
        if (! $value) {
            return asset('images/placeholder.png');
        }
        if (str_starts_with($value, 'http')) {
            return $value;
        }
        if (str_starts_with(ltrim($value, '/'), 'images/')) {
            return asset(ltrim($value, '/'));
        }
        if (str_starts_with($value, 'storage/') || str_starts_with($value, 'uploads/')) {
            return asset($value);
        }
        if (str_starts_with($value, '/storage/') || str_starts_with($value, '/uploads/')) {
            return asset(ltrim($value, '/'));
        }

        return asset('images/' . $value);
    }

    /** Document/File URL: resolves storage/ or uploads/ or absolute URLs. */
    public static function file(?string $value): string
    {
        if (! $value) {
            return '#';
        }
        if (str_starts_with($value, 'http')) {
            return $value;
        }
        if (str_starts_with($value, 'storage/') || str_starts_with($value, 'uploads/')) {
            return asset($value);
        }
        if (str_starts_with($value, '/storage/') || str_starts_with($value, '/uploads/')) {
            return asset(ltrim($value, '/'));
        }

        return asset('storage/' . ltrim($value, '/'));
    }

    /** Extract YouTube 11-char Video ID from any standard URL. */
    public static function youtubeId(?string $url): ?string
    {
        if (!$url) return null;
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            return $match[1];
        }
        if (strlen(trim($url)) === 11) {
            return trim($url);
        }
        return null;
    }

    /** Convert standard Spotify episode / track / show URL to Spotify Embed iframe URL. */
    public static function spotifyEmbedUrl(?string $url): ?string
    {
        if (!$url) return null;
        if (str_contains($url, 'open.spotify.com/embed/')) {
            return $url;
        }
        if (str_contains($url, 'open.spotify.com/episode/')) {
            return preg_replace('%open\.spotify\.com/episode/([a-zA-Z0-9]+)%', 'open.spotify.com/embed/episode/$1', $url);
        }
        if (str_contains($url, 'open.spotify.com/show/')) {
            return preg_replace('%open\.spotify\.com/show/([a-zA-Z0-9]+)%', 'open.spotify.com/embed/show/$1', $url);
        }
        return $url;
    }
}
