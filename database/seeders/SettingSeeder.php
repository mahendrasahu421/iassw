<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Company & Organization Info
            [
                'group'       => 'company',
                'key'         => 'company_name',
                'value'       => 'International Association of Schools of Social Work',
                'label'       => 'Organization Legal Name',
                'type'        => 'text',
                'description' => 'Full legal title of the organization or association.',
            ],
            [
                'group'       => 'company',
                'key'         => 'company_short_name',
                'value'       => 'IASSW AIETS',
                'label'       => 'Short Brand / Acronym',
                'type'        => 'text',
                'description' => 'Used in header logos, mobile titlebars, and concise badges.',
            ],
            [
                'group'       => 'company',
                'key'         => 'tagline',
                'value'       => 'Promoting social justice, human rights, and excellence in social work education globally.',
                'label'       => 'Mission Tagline',
                'type'        => 'text',
                'description' => 'Featured slogan displayed across banners and official materials.',
            ],
            [
                'group'       => 'company',
                'key'         => 'about_brief',
                'value'       => 'Founded in 1928, IASSW is the worldwide association of schools of social work, tertiary-level social work educational programmes, and educators across all five global continents.',
                'label'       => 'Organization Summary',
                'type'        => 'textarea',
                'description' => 'Concise boilerplate description used in footers and press bios.',
            ],
            [
                'group'       => 'company',
                'key'         => 'founded_year',
                'value'       => '1928',
                'label'       => 'Founding Year',
                'type'        => 'text',
                'description' => 'Year established at the Paris International Conference.',
            ],
            [
                'group'       => 'company',
                'key'         => 'org_type',
                'value'       => 'Global Academic NGO & Federation',
                'label'       => 'Organization Classification',
                'type'        => 'text',
                'description' => 'Legal non-profit academic status.',
            ],
            [
                'group'       => 'company',
                'key'         => 'un_status',
                'value'       => 'Special Consultative Status with UN ECOSOC & UNICEF (New York, Geneva, Vienna)',
                'label'       => 'United Nations Status',
                'type'        => 'text',
                'description' => 'Official UN credentials and consultative representations.',
            ],
            [
                'group'       => 'company',
                'key'         => 'official_languages',
                'value'       => 'English, French, Spanish',
                'label'       => 'Official Working Languages',
                'type'        => 'text',
                'description' => 'Languages officially recognized in general assemblies.',
            ],

            // Contact & Secretariat
            [
                'group'       => 'contact',
                'key'         => 'secretariat_address',
                'value'       => 'Rue Belliard 40, 1040 Brussels, Belgium',
                'label'       => 'Secretariat Headquarters Address',
                'type'        => 'text',
                'description' => 'Official physical registered office of the Secretariat.',
            ],
            [
                'group'       => 'contact',
                'key'         => 'contact_email',
                'value'       => 'secretariat@iassw-aiets.org',
                'label'       => 'Primary Inquiries Email',
                'type'        => 'text',
                'description' => 'Receives member communications, inquiries, and applications.',
            ],
            [
                'group'       => 'contact',
                'key'         => 'president_email',
                'value'       => 'president@iassw-aiets.org',
                'label'       => 'Presidential Office Email',
                'type'        => 'text',
                'description' => 'Official executive leadership correspondence channel.',
            ],
            [
                'group'       => 'contact',
                'key'         => 'support_phone',
                'value'       => '+32 2 230 34 00',
                'label'       => 'Secretariat Telephone',
                'type'        => 'text',
                'description' => 'International direct dialing telephone line.',
            ],
            [
                'group'       => 'contact',
                'key'         => 'working_hours',
                'value'       => 'Monday – Friday: 09:00 – 17:00 (Central European Time)',
                'label'       => 'Operational Hours',
                'type'        => 'text',
                'description' => 'Times when secretariat officers are available.',
            ],

            // Social & Web Links
            [
                'group'       => 'social',
                'key'         => 'social_facebook',
                'value'       => 'https://facebook.com/iassw',
                'label'       => 'Facebook Profile',
                'type'        => 'text',
                'description' => 'Official Facebook page URL.',
            ],
            [
                'group'       => 'social',
                'key'         => 'social_linkedin',
                'value'       => 'https://linkedin.com/company/iassw',
                'label'       => 'LinkedIn Profile',
                'type'        => 'text',
                'description' => 'Official LinkedIn institutional page URL.',
            ],
            [
                'group'       => 'social',
                'key'         => 'social_x',
                'value'       => 'https://x.com/iassw_aiets',
                'label'       => 'X (formerly Twitter)',
                'type'        => 'text',
                'description' => 'Official X profile handle/link.',
            ],
            [
                'group'       => 'social',
                'key'         => 'social_rss',
                'value'       => '/rss',
                'label'       => 'RSS News Feed URL',
                'type'        => 'text',
                'description' => 'Syndication feed link.',
            ],
            [
                'group'       => 'social',
                'key'         => 'social_youtube',
                'value'       => 'https://youtube.com/@iassw',
                'label'       => 'YouTube Channel',
                'type'        => 'text',
                'description' => 'Video channel for lectures and conference recordings.',
            ],

            // SEO & Analytics
            [
                'group'       => 'seo',
                'key'         => 'meta_title',
                'value'       => 'IASSW AIETS – Advancing Global Social Work Excellence',
                'label'       => 'Default Meta Title',
                'type'        => 'text',
                'description' => 'Primary title displayed in Google search results and browser tabs.',
            ],
            [
                'group'       => 'seo',
                'key'         => 'meta_description',
                'value'       => 'IASSW is the global voice of social work education, uniting university schools across five continents to advance human rights, social justice, and accredited standards.',
                'label'       => 'Default Meta Description',
                'type'        => 'textarea',
                'description' => 'Search snippet summary shown in Google search previews.',
            ],
            [
                'group'       => 'seo',
                'key'         => 'meta_keywords',
                'value'       => 'social work education, IASSW, AIETS, global standards, human rights, accredited schools, UNESCO, social justice',
                'label'       => 'Meta Keywords',
                'type'        => 'text',
                'description' => 'Comma-separated search tags.',
            ],
            [
                'group'       => 'seo',
                'key'         => 'google_analytics_id',
                'value'       => 'G-IASSW2026GLOBAL',
                'label'       => 'Google Analytics Measurement ID',
                'type'        => 'text',
                'description' => 'GA4 tracking property tag (e.g. G-XXXXXXXXXX).',
            ],

            // System & Maintenance
            [
                'group'       => 'system',
                'key'         => 'maintenance_mode',
                'value'       => '0',
                'label'       => 'Maintenance Mode Active',
                'type'        => 'boolean',
                'description' => 'When active, visitors see an under-maintenance splash screen.',
            ],
            [
                'group'       => 'system',
                'key'         => 'maintenance_message',
                'value'       => 'IASSW portal is undergoing scheduled maintenance to upgrade academic resources. We will be back online shortly.',
                'label'       => 'Maintenance Screen Message',
                'type'        => 'textarea',
                'description' => 'Message displayed to visitors during maintenance.',
            ],
            [
                'group'       => 'system',
                'key'         => 'registration_enabled',
                'value'       => '1',
                'label'       => 'Public Member Registration Open',
                'type'        => 'boolean',
                'description' => 'Allow new users and institutions to apply online.',
            ],
            [
                'group'       => 'system',
                'key'         => 'newsletter_enabled',
                'value'       => '1',
                'label'       => 'Newsletter Subscription Bar Active',
                'type'        => 'boolean',
                'description' => 'Enable or disable the newsletter bar above the footer.',
            ],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(
                ['key' => $s['key']],
                $s
            );
        }
    }
}
