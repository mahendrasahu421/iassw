<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin & Superadmin login for /admin/login
        User::updateOrCreate(
            ['email' => 'superadmin@iassw.org'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('SuperAdmin@2026!'),
                'role' => 'superadmin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@iassw.org'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin@2026!'),
                'role' => 'admin',
            ]
        );

        $this->call(CmsSeeder::class);             // content of the Figma pages
        $this->call(WordPressDumpSeeder::class);   // old WordPress tables (needs database/seeders/sql/iassw_dump.sql)
        $this->call(WordPressContentSeeder::class); // WP posts -> News / Resources / Events
        $this->call(NewsEventsContentSeeder::class);
    }
}
