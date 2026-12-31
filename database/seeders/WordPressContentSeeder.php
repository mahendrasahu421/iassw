<?php

namespace Database\Seeders;

use App\Models\Content;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Turns the imported WordPress data (IASSW_posts) into website content:
 *   WP posts (publish)      -> News & Announcements
 *   WP resource (publish)   -> Resources
 *   WP wswebinars (publish) -> Events
 * Run AFTER WordPressDumpSeeder. Re-running replaces only rows with source = 'wp'.
 */
class WordPressContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('IASSW_posts') || ! DB::table('IASSW_posts')->exists()) {
            $this->command->warn('IASSW_posts is empty - run WordPressDumpSeeder first. Skipped.');
            return;
        }

        Content::where('source', 'wp')->delete();

        $clean = fn (?string $h) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/\[[^\]]+\]/', ' ', (string) $h)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $make = function (string $type, array $data, $date, int $sort) {
            return ['type' => $type, 'data' => json_encode($data, JSON_UNESCAPED_UNICODE), 'sort' => $sort, 'published' => true,
                'published_at' => $date, 'source' => 'wp', 'created_at' => now(), 'updated_at' => now()];
        };

        $count = ['news' => 0, 'resource' => 0, 'event' => 0];
        $batch = [];
        $flush = function () use (&$batch) {
            if ($batch) {
                DB::table('contents')->insert($batch);
                $batch = [];
            }
        };

        DB::table('IASSW_posts')->whereIn('post_type', ['post', 'resource', 'wswebinars'])->where('post_status', 'publish')
            ->orderByDesc('post_date')->orderBy('ID')->select(['post_type', 'post_title', 'post_content', 'post_excerpt', 'post_date'])
            ->chunk(500, function ($posts) use (&$batch, &$count, $clean, $make, $flush) {
                foreach ($posts as $p) {
                    $title = $clean($p->post_title);
                    if ($title === '') {
                        continue;
                    }
                    $text = Str::limit($clean($p->post_excerpt) ?: $clean($p->post_content) ?: $title, 220);
                    $d = $p->post_date ? Carbon::parse($p->post_date) : now();

                    if ($p->post_type === 'post') {
                        $batch[] = $make('news', ['category' => 'Announcements', 'date' => $d->format('F j, Y'), 'byline' => 'IASSW',
                            'title' => $title, 'text' => $text, 'image' => ''], $d, 100);
                        $count['news']++;
                    } elseif ($p->post_type === 'resource') {
                        $batch[] = $make('resource', ['type' => 'Resource', 'title' => $title, 'text' => $text,
                            'meta' => $d->format('Y') . ' • Global', 'url' => ''], $d, 100);
                        $count['resource']++;
                    } else {
                        $batch[] = $make('event', ['type' => 'Webinar', 'mode' => 'Online', 'month' => $d->format('M'), 'day' => $d->format('d'),
                            'year' => $d->format('Y'), 'time' => '', 'series' => 'Webinar', 'title' => $title, 'text' => $text, 'note' => ''], $d, 100);
                        $count['event']++;
                    }
                    if (count($batch) >= 200) {
                        $flush();
                    }
                }
            });
        $flush();

        $this->command->info(sprintf('Imported from WordPress: %d news, %d resources, %d events.', $count['news'], $count['resource'], $count['event']));
    }
}
