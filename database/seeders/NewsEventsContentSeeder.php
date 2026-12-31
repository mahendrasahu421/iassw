<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class NewsEventsContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure diverse categorized news items
        $newsItems = [
            [
                'category' => 'Announcements',
                'date' => 'October 4, 2026',
                'byline' => 'Curriculum Board • 4 min read',
                'title' => 'Revised Global Standards for Social Work Education and Training Adopted',
                'text' => 'Following international regional consultations across five continents, the IASSW General Assembly has ratified the updated framework prioritizing indigenous pedagogies...',
                'image' => 'news-1.svg'
            ],
            [
                'category' => 'Global Advocacy',
                'date' => 'September 28, 2026',
                'byline' => 'UN Representative Team • 3 min read',
                'title' => 'IASSW Delegation Delivers Joint Statement at UN Human Rights Council',
                'text' => 'Representing over 500 accredited universities, the IASSW UN team urged member states to enshrine community-led climate resilience into national welfare...',
                'image' => 'news-2.svg'
            ],
            [
                'category' => 'Research',
                'date' => 'September 15, 2026',
                'byline' => 'Research Committee • Deadline: Dec 1',
                'title' => 'Call for Applications: 2027 IASSW International Small Grants Scheme',
                'text' => 'Funding opportunities up to $10,000 USD are now open for cross-regional collaborative projects focused on innovative teaching modules and South-South research...',
                'image' => 'news-3.svg'
            ],
            [
                'category' => 'Education',
                'date' => 'October 12, 2026',
                'byline' => 'Academic Standards Committee • 5 min read',
                'title' => 'Digital Field Practicum Accreditation Guidelines Released for 2027',
                'text' => 'New pedagogical benchmarks established for hybrid and simulated clinical practicum across accredited social work university faculties.',
                'image' => 'news-2.svg'
            ],
            [
                'category' => 'Education',
                'date' => 'September 5, 2026',
                'byline' => 'Curriculum Taskforce • 4 min read',
                'title' => 'Indigenous Knowledge Systems Integrated into Core Regional Curricula',
                'text' => 'Collaborative teaching frameworks ratified to embed decolonial perspectives and first-nations methodologies across member schools worldwide.',
                'image' => 'news-1.svg'
            ],
            [
                'category' => 'Global Advocacy',
                'date' => 'August 30, 2026',
                'byline' => 'UN Geneva Delegation • 3 min read',
                'title' => 'Universal Social Protection Floors: Joint Submission to UN ECOSOC',
                'text' => 'IASSW and global civil society partners present comprehensive evidence on the transformative economic return of public social welfare investment.',
                'image' => 'news-3.svg'
            ],
            [
                'category' => 'Research',
                'date' => 'August 14, 2026',
                'byline' => 'Research Committee • 4 min read',
                'title' => 'Global Survey on Climate Justice Education Published in Leading Journal',
                'text' => 'Empirical analysis covering 180 social work schools assesses disaster preparedness and climate curriculum integration across frontline regions.',
                'image' => 'news-1.svg'
            ],
        ];

        foreach ($newsItems as $i => $item) {
            Content::updateOrCreate(
                ['type' => 'news', 'data->title' => $item['title']],
                [
                    'type' => 'news',
                    'data' => $item,
                    'sort' => $i,
                    'published' => true,
                    'published_at' => now()->subDays($i * 5),
                ]
            );
        }

        // 2. President's Updates
        Content::where('type', 'president_update')->delete();
        $presUpdates = [
            [
                'edition_tag' => 'Latest Edition',
                'date' => 'September 30, 2026',
                'title' => 'Strengthening Resilient Pedagogies: Academic Solidarity across Regions',
                'text' => 'Colleagues and educators, as we navigate compounding socio-economic disruptions and ecological crises, our commitment to universal human rights remains unwavering. This quarter, our focus has centered on amplifying non-Western knowledge systems and building mutual South-North institutional capacity.',
                'pdf_url' => '#',
                'is_latest' => true
            ],
            [
                'edition_tag' => 'Mid-Year Report',
                'date' => 'June 15, 2026',
                'title' => 'Advancing Decolonization in Field Practice',
                'text' => 'Reflecting on international consultative rounds and curriculum transformations spearheaded by ASSWA, APASWE, and ALAEITS regional networks.',
                'pdf_url' => '#',
                'is_latest' => false
            ],
            [
                'edition_tag' => 'Annual Communiqué',
                'date' => 'March 18, 2026',
                'title' => 'World Social Work Day Message: Buen Vivir & Transformative Education',
                'text' => 'Celebrating the contributions of social work scholars worldwide toward collective wellbeing and planetary social justice.',
                'pdf_url' => '#',
                'is_latest' => false
            ],
        ];

        foreach ($presUpdates as $i => $pu) {
            Content::create([
                'type' => 'president_update',
                'data' => $pu,
                'sort' => $i,
                'published' => true,
                'published_at' => now()->subDays($i * 60),
            ]);
        }

        // 3. Conferences
        Content::where('type', 'conference')->delete();
        $conferences = [
            [
                'tag' => 'Flagship',
                'meta' => 'July 2028 • Biennial Gathering',
                'title' => 'Joint World Conference on Social Work, Education and Social Development (SWSD 2028)',
                'text' => 'The premier biennial gathering of the global social work profession, co-organized by IASSW, IFSW and ICSW.',
                'link' => '#',
                'is_flagship' => true
            ],
            [
                'tag' => 'Upcoming',
                'meta' => 'May 14-17, 2027 • Helsinki, Finland',
                'title' => 'European EASSW Conference: Social Justice in Nordic Welfare Models',
                'text' => 'Exploring policy transitions, social economy models, and integration pathways for displaced families across Europe.',
                'link' => '#',
                'is_flagship' => false
            ],
            [
                'tag' => 'Proceedings Available',
                'meta' => 'Oct 2025 • Bangkok, Thailand (Past)',
                'title' => 'APASWE Regional Assembly: Climate Displacement in Island Nations',
                'text' => 'Official conference resolutions and 46 scholarly peer-reviewed papers now deposited in open access repository.',
                'link' => '#',
                'is_flagship' => false
            ]
        ];

        foreach ($conferences as $i => $conf) {
            Content::create([
                'type' => 'conference',
                'data' => $conf,
                'sort' => $i,
                'published' => true,
                'published_at' => now()->subDays($i * 30),
            ]);
        }

        // 4. World Social Work Day (WSWD)
        Content::where('type', 'wswd')->delete();
        Content::create([
            'type' => 'wswd',
            'data' => [
                'title' => 'World Social Work Day',
                'quote' => '“Celebrating social work, collective action and a more just and inclusive world.”',
                'desc1' => 'Observed annually on the third Tuesday of March, World Social Work Day is the key global platform highlighting the contributions of the social work profession to societal resilience and systemic wellbeing.',
                'desc2' => 'Co-organized through the global tripartite partnership between IASSW, the International Federation of Social Workers (IFSW), and the International Council on Social Welfare (ICSW).',
                'theme_title' => 'Buen Vivir: Shared Future for Transformative Change',
                'theme_sub' => 'Translated into over 70 languages by member institutions worldwide.',
                'image' => 'wswd.svg',
                'button_text_1' => 'VIEW PAST CELEBRATIONS & POSTERS',
                'button_url_1' => '#',
                'button_text_2' => 'EXPLORE WORLD SOCIAL WORK DAY',
                'button_url_2' => '#',
            ],
            'sort' => 0,
            'published' => true,
            'published_at' => now(),
        ]);
    }
}
