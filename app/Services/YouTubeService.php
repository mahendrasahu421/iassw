<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class YouTubeService
{
    public function getChannelId(): string
    {
        return trim((string) Setting::get('youtube_channel_id', ''));
    }

    public function getChannelUrl(): string
    {
        $url = trim((string) Setting::get('youtube_channel_url', ''));
        $cid = $this->getChannelId();
        if ($cid !== '' && ($url === '' || $url === 'https://www.youtube.com/@iassw')) {
            return 'https://www.youtube.com/channel/' . $cid;
        }
        return $url ?: 'https://www.youtube.com/@iassw';
    }

    /**
     * Fetch latest videos from the configured YouTube Channel ID via public YouTube Atom feed (cached 30 min).
     */
    public function getLatestVideos(int $limit = 9): array
    {
        $channelId = $this->getChannelId();
        if ($channelId === '') {
            return [];
        }

        return Cache::remember("iassw_yt_videos_{$channelId}_{$limit}", 1800, function () use ($channelId, $limit) {
            try {
                $resp = Http::timeout(6)->get('https://www.youtube.com/feeds/videos.xml', [
                    'channel_id' => $channelId,
                ]);
                if (!$resp->successful()) {
                    return [];
                }

                $xml = @simplexml_load_string($resp->body());
                if (!$xml || !isset($xml->entry)) {
                    return [];
                }

                $videos = [];
                foreach ($xml->entry as $entry) {
                    $yt = $entry->children('http://www.youtube.com/xml/schemas/2015');
                    $videoId = (string) ($yt->videoId ?? '');
                    if ($videoId === '') {
                        continue;
                    }
                    $media = $entry->children('http://search.yahoo.com/mrss/');
                    $desc = isset($media->group->description) ? (string) $media->group->description : '';

                    $videos[] = [
                        'id'           => $videoId,
                        'title'        => (string) $entry->title,
                        'url'          => 'https://www.youtube.com/watch?v=' . $videoId,
                        'embed_url'    => 'https://www.youtube.com/embed/' . $videoId . '?rel=0',
                        'thumbnail'    => 'https://i.ytimg.com/vi/' . $videoId . '/hqdefault.jpg',
                        'published_at' => (string) $entry->published,
                        'description'  => \Illuminate\Support\Str::limit(trim($desc), 140),
                    ];
                    if (count($videos) >= $limit) {
                        break;
                    }
                }
                return $videos;
            } catch (\Throwable $e) {
                return [];
            }
        });
    }
}
