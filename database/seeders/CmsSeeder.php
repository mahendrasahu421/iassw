<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

/** Loads the website content that is shown in the Figma design (from data/cms.json). Safe to re-run. */
class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(__DIR__ . '/data/cms.json'), true);

        foreach ($data as $type => $rows) {
            Content::where('type', $type)->whereNull('source')->delete();
            foreach ($rows as $i => $row) {
                Content::create(['type' => $type, 'data' => $row, 'sort' => $i, 'published' => true, 'published_at' => now()]);
            }
            $this->command->line(sprintf('  %-16s %d items', $type, count($rows)));
        }
    }
}
