<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('podcast_categories')) {
            Schema::create('podcast_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('slug', 120)->unique();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        $defaults = [
            ['name' => 'Education', 'description' => 'Social work education, curriculum innovation, decolonizing pedagogy, and academic standards.', 'sort_order' => 1],
            ['name' => 'Technology', 'description' => 'Digital transformation, AI ethics, online learning, and virtual practice in social work.', 'sort_order' => 2],
            ['name' => 'Climate Justice', 'description' => 'Eco-social transformation, climate resilience, and environmental justice.', 'sort_order' => 3],
            ['name' => 'Environment', 'description' => 'Environmental social work, green social work, and community sustainability.', 'sort_order' => 4],
            ['name' => 'Migration', 'description' => 'Migration, displacement, refugees, and human mobility across regions.', 'sort_order' => 5],
            ['name' => 'Gender Equality', 'description' => 'Gender justice, women and girls in higher education, and inclusive leadership.', 'sort_order' => 6],
            ['name' => 'Human Rights', 'description' => 'Global human rights, dignity, peace, and ethical social work practice.', 'sort_order' => 7],
            ['name' => 'Global Advocacy', 'description' => 'UN engagement, international policy, and global social development agendas.', 'sort_order' => 8],
            ['name' => 'Research & Practice', 'description' => 'Evidence-based research, fieldwork supervision, and community partnerships.', 'sort_order' => 9],
            ['name' => 'General', 'description' => 'General IASSW dialogues, announcements, and cross-cutting podcast episodes.', 'sort_order' => 10],
        ];

        $now = now();
        $nextOrder = 11;

        foreach ($defaults as $row) {
            $slug = Str::slug($row['name']) ?: 'category';
            $exists = DB::table('podcast_categories')
                ->where('slug', $slug)
                ->orWhere('name', $row['name'])
                ->exists();

            if (!$exists) {
                DB::table('podcast_categories')->insert([
                    'name'        => $row['name'],
                    'slug'        => $slug,
                    'description' => $row['description'],
                    'sort_order'  => $row['sort_order'],
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        // Also seed any existing distinct episode topics from contents table
        if (Schema::hasTable('contents')) {
            $episodes = DB::table('contents')->where('type', 'episode')->get(['data']);
            foreach ($episodes as $ep) {
                $data = is_string($ep->data) ? json_decode($ep->data, true) : (array) $ep->data;
                $topic = trim((string) ($data['topic'] ?? ''));
                if ($topic === '') {
                    continue;
                }
                $slug = Str::slug($topic) ?: 'topic-' . $nextOrder;
                $exists = DB::table('podcast_categories')
                    ->whereRaw('LOWER(name) = ?', [strtolower($topic)])
                    ->orWhere('slug', $slug)
                    ->exists();
                if (!$exists) {
                    DB::table('podcast_categories')->insert([
                        'name'        => $topic,
                        'slug'        => $slug,
                        'description' => null,
                        'sort_order'  => $nextOrder++,
                        'is_active'   => true,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('podcast_categories');
    }
};
