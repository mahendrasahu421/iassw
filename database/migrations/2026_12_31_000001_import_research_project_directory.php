<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $catalogue = require config_path('research_projects.php');
        $rows = [];
        $now = now();
        foreach ($catalogue as $slug => $data) {
            [$data['color_start'], $data['color_end']] = array_map('trim', explode(',', $data['colors']));
            unset($data['colors']);
            $data['slug'] = $slug;
            $data['category'] = ucfirst($data['category']);
            if ($slug === 'international-small-grants-call') {
                $data['checklist'] = implode("\n", [
                    'Active IASSW membership. Lead applicants and partners must hold active school or individual membership.',
                    'Multi-country collaboration. Build a partnership across two or more countries.',
                    'Global standards alignment. Show how the project contributes to social work education, human rights or eco-social justice.',
                    'Shareable deliverables. Plan a final report and an open educational resource for the IASSW Knowledge Hub.',
                ]);
            }
            $rows[] = [
                'type' => 'research_project', 'source' => 'directory_import',
                'data' => json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'sort' => count($rows) + 1, 'published' => true, 'published_at' => $now,
                'created_at' => $now, 'updated_at' => $now,
            ];
        }
        DB::table('contents')->insert($rows);
    }

    public function down(): void
    {
        DB::table('contents')->where('type', 'research_project')->where('source', 'directory_import')->delete();
    }
};
