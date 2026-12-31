<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AdminMockDataService
{
    /**
     * Return mock Dashboard KPI statistics.
     */
    public static function getDashboardStats(): array
    {
        return [
            'counts' => [
                'president'     => 15,
                'history'       => 8,
                'governance'    => 14,
                'benefit'       => 6,
                'category'      => 4,
                'member_award'  => 5,
                'faq'           => 12,
                'region'        => 5,
                'regional_news' => 15,
                'sig'           => 9,
                'research_area' => 6,
                'project'       => 11,
                'episode'       => 16,
                'news'          => 248,
                'resource'      => 86,
                'newsletter'    => 42,
            ],
            'newsCount'          => 214,
            'totalNewsCount'     => 248,
            'totalMembersCount'  => 1280,
            'activeMembersCount' => 1150,
        ];
    }

    /**
     * Return curated mock posts for Posts Manager.
     */
    public static function getMockPosts(int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        $rawItems = [
            [
                'ID' => 101,
                'clean_title' => 'IASSW General Assembly & Global Social Work Conference 2026 Announced',
                'post_title' => 'IASSW General Assembly & Global Social Work Conference 2026 Announced',
                'post_section' => 'conferences',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-10-28 10:30:00'),
                'author_name' => 'Prof. Antoinette Lombard',
                'categories_list' => ['Conferences & Gatherings', 'Global News'],
                'tags_list' => ['swesd2026', 'conference', 'assembly'],
                'thumbnail_url' => asset('news-images/news-1.svg'),
                'is_members_only' => false,
                'document_url' => null,
                'external_url' => null,
            ],
            [
                'ID' => 102,
                'clean_title' => "President's Quarterly Global Address: Advancing Social Justice & Human Rights",
                'post_title' => "President's Quarterly Global Address: Advancing Social Justice & Human Rights",
                'post_section' => 'presidents-update',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-10-24 14:15:00'),
                'author_name' => 'Prof. Antoinette Lombard',
                'categories_list' => ["President's Update", 'Policy & Advocacy'],
                'tags_list' => ['president', 'globalagenda'],
                'thumbnail_url' => asset('news-images/news-2.svg'),
                'is_members_only' => false,
                'document_url' => null,
                'external_url' => null,
            ],
            [
                'ID' => 103,
                'clean_title' => 'Updated Global Standards for Social Work Education & Training (2026 Edition)',
                'post_title' => 'Updated Global Standards for Social Work Education & Training (2026 Edition)',
                'post_section' => 'resource',
                'post_status' => 'publish',
                'post_type' => 'resource',
                'post_date' => Carbon::parse('2026-10-19 09:00:00'),
                'author_name' => 'Education Committee',
                'categories_list' => ['IASSW Global Documents', 'Education & Training'],
                'tags_list' => ['curriculum', 'standards', 'accreditation'],
                'thumbnail_url' => asset('news-images/news-3.svg'),
                'is_members_only' => true,
                'document_url' => 'https://uat.iassw-aiets.org/documents/Global_Standards_2026.pdf',
                'external_url' => null,
            ],
            [
                'ID' => 104,
                'clean_title' => 'Call for International Small Project Grants & Research Proposals 2026–2027',
                'post_title' => 'Call for International Small Project Grants & Research Proposals 2026–2027',
                'post_section' => 'news',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-10-15 11:20:00'),
                'author_name' => 'Research Committee',
                'categories_list' => ['Research & Scholarship', 'Announcements'],
                'tags_list' => ['grants', 'research', 'funding'],
                'thumbnail_url' => asset('news-images/news-4.svg'),
                'is_members_only' => false,
                'document_url' => null,
                'external_url' => null,
            ],
            [
                'ID' => 105,
                'clean_title' => 'UN ECOSOC Consultative Briefing: Social Welfare Policy & Climate Action',
                'post_title' => 'UN ECOSOC Consultative Briefing: Social Welfare Policy & Climate Action',
                'post_section' => 'announcements',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-10-10 16:45:00'),
                'author_name' => 'Dr. Sabine Bährer-Kohler',
                'categories_list' => ['Global Advocacy', 'Policy & Advocacy'],
                'tags_list' => ['unitednations', 'ecosoc', 'climatejustice'],
                'thumbnail_url' => asset('news-images/news-5.svg'),
                'is_members_only' => false,
                'document_url' => null,
                'external_url' => null,
            ],
            [
                'ID' => 106,
                'clean_title' => 'Special Interest Group on Disaster Intervention & Climate Justice Webinar Series',
                'post_title' => 'Special Interest Group on Disaster Intervention & Climate Justice Webinar Series',
                'post_section' => 'events-calendar',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-10-05 15:00:00'),
                'author_name' => 'SIG Disaster Lead',
                'categories_list' => ['Events & Webinars', 'Research & Scholarship'],
                'tags_list' => ['disasterintervention', 'webinar'],
                'thumbnail_url' => asset('news-images/news-6.svg'),
                'is_members_only' => false,
                'document_url' => null,
                'external_url' => null,
            ],
            [
                'ID' => 107,
                'clean_title' => 'World Social Work Day 2026: Poster & Multilingual Joint Declaration Released',
                'post_title' => 'World Social Work Day 2026: Poster & Multilingual Joint Declaration Released',
                'post_section' => 'world-social-work-day',
                'post_status' => 'publish',
                'post_type' => 'post',
                'post_date' => Carbon::parse('2026-09-28 12:00:00'),
                'author_name' => 'Joint Global Secretariat',
                'categories_list' => ['World Social Work Day', 'Global Documents'],
                'tags_list' => ['wswd2026', 'ifsw', 'icsw'],
                'thumbnail_url' => asset('news-images/news-1.svg'),
                'is_members_only' => false,
                'document_url' => 'https://uat.iassw-aiets.org/documents/WSWD_2026_Poster.pdf',
                'external_url' => null,
            ],
            [
                'ID' => 108,
                'clean_title' => 'IASSW Annual Activity Report & Financial Statements (FY 2025–2026)',
                'post_title' => 'IASSW Annual Activity Report & Financial Statements (FY 2025–2026)',
                'post_section' => 'resource',
                'post_status' => 'publish',
                'post_type' => 'resource',
                'post_date' => Carbon::parse('2026-09-20 18:30:00'),
                'author_name' => 'IASSW Treasurer',
                'categories_list' => ['Publications', 'Resources'],
                'tags_list' => ['annualreport', 'financials'],
                'thumbnail_url' => asset('news-images/news-2.svg'),
                'is_members_only' => true,
                'document_url' => 'https://uat.iassw-aiets.org/documents/Annual_Report_2025_2026.pdf',
                'external_url' => null,
            ],
        ];

        $postObjects = array_map(function ($item) {
            return new class($item) {
                protected array $attributes;

                public function __construct(array $attrs)
                {
                    $this->attributes = $attrs;
                }

                public function __get($key)
                {
                    return $this->attributes[$key] ?? null;
                }

                public function __isset($key)
                {
                    return isset($this->attributes[$key]);
                }

                public function getMeta($key, $default = null)
                {
                    return $this->attributes[$key] ?? $default;
                }
            };
        }, $rawItems);

        $total = 248; // Realistic static total count
        return new LengthAwarePaginator(
            $postObjects,
            $total,
            $perPage,
            $page,
            ['path' => url('/admin/news')]
        );
    }

    /**
     * Return curated mock categories for Category Manager.
     */
    public static function getMockCategories(): Collection
    {
        $cats = [
            ['term_id' => 1, 'name' => 'Global News & Updates', 'slug' => 'news', 'description' => 'Official IASSW news, stories, and global updates.', 'count' => 64, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Global News & Updates', 'breadcrumb' => 'Global News & Updates'],
            ['term_id' => 2, 'name' => 'Conferences & Events', 'slug' => 'conferences', 'description' => 'World Conferences (SWESD) and regional symposiums.', 'count' => 38, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Conferences & Events', 'breadcrumb' => 'Conferences & Events'],
            ['term_id' => 3, 'name' => 'Resources & Repository', 'slug' => 'resources', 'description' => 'Scholarly resources, PDFs, toolkits, and documents.', 'count' => 86, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Resources & Repository', 'breadcrumb' => 'Resources & Repository'],
            ['term_id' => 4, 'name' => 'Curriculum Standards & Education', 'slug' => 'education', 'description' => 'Curriculum guides, educational standards, and accreditation.', 'count' => 28, 'depth' => 1, 'parent' => 3, 'tree_label' => '— Curriculum Standards & Education', 'breadcrumb' => 'Resources › Education'],
            ['term_id' => 5, 'name' => 'Research & Scholarship', 'slug' => 'research', 'description' => 'Academic research projects, grants, and scholarly reports.', 'count' => 32, 'depth' => 1, 'parent' => 3, 'tree_label' => '— Research & Scholarship', 'breadcrumb' => 'Resources › Research'],
            ['term_id' => 6, 'name' => "President's Updates & Letters", 'slug' => 'presidents-update', 'description' => 'Executive letters and quarterly updates from the President.', 'count' => 24, 'depth' => 0, 'parent' => 0, 'tree_label' => "President's Updates & Letters", 'breadcrumb' => "President's Updates"],
            ['term_id' => 7, 'name' => 'Policy & UN Advocacy', 'slug' => 'global-advocacy', 'description' => 'UN consultative representation and international policy advocacy.', 'count' => 19, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Policy & UN Advocacy', 'breadcrumb' => 'Policy & UN Advocacy'],
            ['term_id' => 8, 'name' => 'Special Interest Groups (SIGs)', 'slug' => 'sigs', 'description' => 'International working group bulletins and workshops.', 'count' => 21, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Special Interest Groups (SIGs)', 'breadcrumb' => 'Special Interest Groups'],
            ['term_id' => 9, 'name' => 'Members Zone (Exclusive)', 'slug' => 'members-zone', 'description' => 'Restricted documents, ballots, and curricula for members.', 'count' => 18, 'depth' => 0, 'parent' => 0, 'tree_label' => 'Members Zone (Exclusive)', 'breadcrumb' => 'Members Zone'],
        ];

        return collect(array_map(fn($c) => (object) $c, $cats));
    }

    /**
     * Return curated mock tags.
     */
    public static function getMockTags(): Collection
    {
        $tags = [
            ['term_id' => 201, 'name' => 'swesd2026', 'slug' => 'swesd2026', 'count' => 18, 'description' => 'World Conference 2026'],
            ['term_id' => 202, 'name' => 'curriculum', 'slug' => 'curriculum', 'count' => 24, 'description' => 'Social work educational curriculum'],
            ['term_id' => 203, 'name' => 'unitednations', 'slug' => 'unitednations', 'count' => 22, 'description' => 'UN ECOSOC consultative status'],
            ['term_id' => 204, 'name' => 'grants', 'slug' => 'grants', 'count' => 14, 'description' => 'Small projects and research grants'],
            ['term_id' => 205, 'name' => 'wswd2026', 'slug' => 'wswd2026', 'count' => 12, 'description' => 'World Social Work Day global agenda'],
            ['term_id' => 206, 'name' => 'climatejustice', 'slug' => 'climatejustice', 'count' => 16, 'description' => 'Environmental & disaster social work'],
            ['term_id' => 207, 'name' => 'presidentsupdate', 'slug' => 'presidentsupdate', 'count' => 19, 'description' => 'Official communications'],
        ];

        return collect(array_map(fn($t) => (object) $t, $tags));
    }

    /**
     * Return curated mock members for Members Directory.
     */
    public static function getMockMembers(int $perPage = 20, int $page = 1): LengthAwarePaginator
    {
        $rawMembers = [
            [
                'arm_member_id' => 1001,
                'arm_display_name' => 'University of Pretoria - Department of Social Work',
                'arm_user_login' => 'up_pretoria',
                'arm_user_email' => 'socialwork@up.ac.za',
                'arm_user_registered' => '2023-01-12 10:14:00',
                'arm_primary_status' => 1,
                'plan_ids' => [1],
                'plan_name' => 'Category A - Institutional Member (Full)',
                'country' => 'South Africa',
            ],
            [
                'arm_member_id' => 1002,
                'arm_display_name' => 'Columbia University School of Social Work',
                'arm_user_login' => 'columbia_ssw',
                'arm_user_email' => 'dean-office@socialwork.columbia.edu',
                'arm_user_registered' => '2022-02-05 14:22:00',
                'arm_primary_status' => 1,
                'plan_ids' => [1],
                'plan_name' => 'Category A - Institutional Member (Full)',
                'country' => 'United States',
            ],
            [
                'arm_member_id' => 1003,
                'arm_display_name' => 'Tata Institute of Social Sciences (TISS)',
                'arm_user_login' => 'tiss_mumbai',
                'arm_user_email' => 'registrar@tiss.edu',
                'arm_user_registered' => '2021-03-20 09:45:00',
                'arm_primary_status' => 1,
                'plan_ids' => [2],
                'plan_name' => 'Category B - Institutional Member (Full)',
                'country' => 'India',
            ],
            [
                'arm_member_id' => 1004,
                'arm_display_name' => 'London School of Economics - Dept of Social Policy',
                'arm_user_login' => 'lse_socpolicy',
                'arm_user_email' => 'socialpolicy.dept@lse.ac.uk',
                'arm_user_registered' => '2022-08-14 11:30:00',
                'arm_primary_status' => 1,
                'plan_ids' => [1],
                'plan_name' => 'Category A - Institutional Member (Full)',
                'country' => 'United Kingdom',
            ],
            [
                'arm_member_id' => 1005,
                'arm_display_name' => 'University of Melbourne - Social Work Faculty',
                'arm_user_login' => 'unimelb_sw',
                'arm_user_email' => 'health-socialwork@unimelb.edu.au',
                'arm_user_registered' => '2023-11-19 16:10:00',
                'arm_primary_status' => 1,
                'plan_ids' => [1],
                'plan_name' => 'Category A - Institutional Member (Full)',
                'country' => 'Australia',
            ],
            [
                'arm_member_id' => 1006,
                'arm_display_name' => 'Pontificia Universidad Católica de Chile',
                'arm_user_login' => 'puc_chile',
                'arm_user_email' => 'trabajosocial@uc.cl',
                'arm_user_registered' => '2024-04-08 13:50:00',
                'arm_primary_status' => 1,
                'plan_ids' => [2],
                'plan_name' => 'Category B - Institutional Member (Full)',
                'country' => 'Chile',
            ],
            [
                'arm_member_id' => 1007,
                'arm_display_name' => 'Prof. Antoinette Lombard',
                'arm_user_login' => 'antoinette_lombard',
                'arm_user_email' => 'antoinette.lombard@up.ac.za',
                'arm_user_registered' => '2018-01-10 12:00:00',
                'arm_primary_status' => 1,
                'plan_ids' => [3],
                'plan_name' => 'Individual Life Member',
                'country' => 'South Africa',
            ],
            [
                'arm_member_id' => 1008,
                'arm_display_name' => 'Dr. David Jones',
                'arm_user_login' => 'david_jones',
                'arm_user_email' => 'david.jones@socialwork.org',
                'arm_user_registered' => '2020-03-15 17:35:00',
                'arm_primary_status' => 1,
                'plan_ids' => [4],
                'plan_name' => 'Individual Standard Member',
                'country' => 'United Kingdom',
            ],
            [
                'arm_member_id' => 1009,
                'arm_display_name' => 'Prof. Sabine Bährer-Kohler',
                'arm_user_login' => 'sabine_bk',
                'arm_user_email' => 'sabine.baehrer@un-ecosoc.ch',
                'arm_user_registered' => '2019-06-22 08:40:00',
                'arm_primary_status' => 1,
                'plan_ids' => [4],
                'plan_name' => 'Individual Standard Member',
                'country' => 'Switzerland',
            ],
        ];

        $memberObjects = array_map(function ($item) {
            return new class($item) {
                protected array $attributes;

                public function __construct(array $attrs)
                {
                    $this->attributes = $attrs;
                }

                public function __get($key)
                {
                    return $this->attributes[$key] ?? null;
                }

                public function __isset($key)
                {
                    return isset($this->attributes[$key]);
                }

                public function getPlanNamesAttribute(): array
                {
                    return [$this->attributes['plan_name'] ?? 'Institutional Member'];
                }

                public function getRegisteredFormattedAttribute(): string
                {
                    return Carbon::parse($this->attributes['arm_user_registered'])->format('d/m/y');
                }
            };
        }, $rawMembers);

        $total = 1280; // Realistic static total count
        return new LengthAwarePaginator(
            $memberObjects,
            $total,
            $perPage,
            $page,
            ['path' => url('/admin/members')]
        );
    }

    /**
     * Return mock CMS items for a given CMS type.
     */
    public static function getMockCmsItems(string $type, int $perPage = 25, int $page = 1): LengthAwarePaginator
    {
        $mockPresets = [
            'president' => [
                [
                    'name' => 'Prof. Antoinette Lombard',
                    'term' => 'President (2024 – 2028)',
                    'country' => 'University of Pretoria, South Africa',
                    'tag' => 'Current President',
                    'text' => 'Head of the Department of Social Work and Criminology, University of Pretoria. Leading the Global Agenda for Social Work.',
                    'is_current' => true,
                    'qualifications' => 'PhD (Social Work), MA (SW), BSocSc',
                    'languages' => 'English, Afrikaans',
                    'research' => 'Social development, developmental social work, community development, environmental social work.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'name' => 'Prof. Annamaria Campanini',
                    'term' => 'President (2016 – 2024)',
                    'country' => 'University of Milano-Bicocca, Italy',
                    'tag' => 'Immediate Past President',
                    'text' => 'Professor in Social Work at University of Milano-Bicocca. Strengthened global educational standards and European regional cooperation.',
                    'is_current' => false,
                    'qualifications' => 'PhD (Sociology & Social Work)',
                    'languages' => 'Italian, English, French',
                    'research' => 'Social work education, evaluation, family policies, systemic social work.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'name' => 'Prof. Vimla Nadkarni',
                    'term' => 'President (2012 – 2016)',
                    'country' => 'Tata Institute of Social Sciences, India',
                    'tag' => 'Past President',
                    'text' => 'Founding Dean of the School of Social Work, Tata Institute of Social Sciences (TISS). Championed social development in the Global South.',
                    'is_current' => false,
                    'qualifications' => 'PhD, MSW, MA',
                    'languages' => 'English, Hindi, Marathi',
                    'research' => 'Health and human rights, HIV/AIDS, social work education in developing nations.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'name' => 'Prof. Angelina Yuen-Tsang',
                    'term' => 'President (2008 – 2012)',
                    'country' => 'Hong Kong Polytechnic University, Hong Kong',
                    'tag' => 'Past President',
                    'text' => 'Vice President of Hong Kong Polytechnic University. Championed collaborative research and disaster response training in Asia.',
                    'is_current' => false,
                    'qualifications' => 'PhD, MSW, BSocSc',
                    'languages' => 'English, Cantonese, Mandarin',
                    'research' => 'Community development, capacity building, disaster intervention.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 4
                ],
                [
                    'name' => 'Prof. Abye Tasse',
                    'term' => 'President (2004 – 2008)',
                    'country' => 'Ethiopia / France',
                    'tag' => 'Past President',
                    'text' => 'Catalyst for the expansion of accredited social work education across East Africa and Francophone universities worldwide.',
                    'is_current' => false,
                    'qualifications' => 'PhD (Sociology)',
                    'languages' => 'French, English, Amharic',
                    'research' => 'Migration, international social work, higher education capacity in Africa.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 5
                ],
                [
                    'name' => 'Prof. Katherine A. Kendall',
                    'term' => 'Honorary Life President (1971 – 1975)',
                    'country' => 'Columbia University, United States',
                    'tag' => 'Honorary Life President',
                    'text' => 'Architect of international social work education and lifelong champion of global curricula and cross-border accreditation.',
                    'is_current' => false,
                    'qualifications' => 'PhD, MSW',
                    'languages' => 'English, French',
                    'research' => 'International social welfare, curriculum standards, history of social work.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 6
                ],
                [
                    'name' => 'Dr. René Sand',
                    'term' => 'President (1935 – 1946)',
                    'country' => 'University of Brussels, Belgium',
                    'tag' => 'Founding Leader',
                    'text' => 'Pioneer of social medicine and health equity. Guiding force through the founding decades of IASSW and post-war international welfare.',
                    'is_current' => false,
                    'qualifications' => 'MD, Prof. of Social Medicine',
                    'languages' => 'French, English',
                    'research' => 'Social medicine, international welfare coordination, public health.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 7
                ],
                [
                    'name' => 'Jane Addams',
                    'term' => 'Honorary Founder (1928 – 1935)',
                    'country' => 'Hull House, Chicago, United States',
                    'tag' => 'Founding President & Nobel Laureate',
                    'text' => 'Nobel Peace Prize Laureate (1931), Founder of Hull House, and First President of the International Committee of Schools of Social Work.',
                    'is_current' => false,
                    'qualifications' => 'Nobel Peace Prize Laureate (1931), BA',
                    'languages' => 'English',
                    'research' => 'Settlement movement, peace advocacy, urban social reform.',
                    'resource_url' => '/resources',
                    'published' => true,
                    'sort' => 8
                ],
            ],
            'region' => [
                [
                    'code' => 'REGION 01',
                    'abbr' => 'ASSWA',
                    'title' => 'Africa (ASSWA)',
                    'subtitle' => 'Association of Schools of Social Work in Africa',
                    'text' => 'Uniting higher education institutions and faculties across 28 African nations advancing Afrocentric social work education.',
                    'link' => 'Visit ASSWA Hub',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'code' => 'REGION 02',
                    'abbr' => 'APASWE',
                    'title' => 'Asia and the Pacific (APASWE)',
                    'subtitle' => 'Asian and Pacific Association for Social Work Education',
                    'text' => 'Spanning East Asia, South Asia, Southeast Asia, Oceania and Australasia representing over 195 member schools.',
                    'link' => 'Visit APASWE Hub',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'code' => 'REGION 03',
                    'abbr' => 'EASSW',
                    'title' => 'Europe (EASSW)',
                    'subtitle' => 'European Association of Schools of Social Work',
                    'text' => 'Connecting more than 240 European universities and faculties developing Bologna-compliant social work curricula.',
                    'link' => 'Visit EASSW Hub',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'code' => 'REGION 04',
                    'abbr' => 'ALAEITS',
                    'title' => 'Latin America (ALAEITS)',
                    'subtitle' => 'Latin American Association of Teaching and Research in Social Work',
                    'text' => 'Fostering critical social work scholarship, human rights advocacy, and university partnerships across Central and South America.',
                    'link' => 'Visit ALAEITS Hub',
                    'published' => true,
                    'sort' => 4
                ],
                [
                    'code' => 'REGION 05',
                    'abbr' => 'NACASSW',
                    'title' => 'North America & Caribbean (NACASSW)',
                    'subtitle' => 'North American & Caribbean Association of Schools of Social Work',
                    'text' => 'Collaborative network uniting accredited colleges in Canada, the United States, Puerto Rico, and the Caribbean.',
                    'link' => 'Visit NACASSW Hub',
                    'published' => true,
                    'sort' => 5
                ],
            ],
            'benefit' => [
                [
                    'num' => '01',
                    'title' => 'Accredited Curricular Frameworks',
                    'text' => 'Direct access to global standards, accredited curriculum models, and educational competencies recognised by UN and international bodies.',
                    'link' => 'Explore Curricula',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'num' => '02',
                    'title' => 'General Assembly Voting Rights',
                    'text' => 'Official voting credentials for institutional delegates to elect global executive officers, approve constitutional amendments, and shape policy.',
                    'link' => 'Read Bylaws',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'num' => '03',
                    'title' => 'UN Consultative Representation',
                    'text' => 'Direct access to IASSW team delegations and colloquia at the United Nations Headquarters in New York, Geneva, and Vienna.',
                    'link' => 'UN Advocacy',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'num' => '04',
                    'title' => 'International Research Grants',
                    'text' => 'Eligibility to apply for annual IASSW small project and cross-border academic research grants up to $10,000.',
                    'link' => 'Apply for Grants',
                    'published' => true,
                    'sort' => 4
                ],
                [
                    'num' => '05',
                    'title' => 'Global Member Directory Listing',
                    'text' => 'Prominent listing in the official IASSW Global Registry of Schools of Social Work, enhancing international institutional visibility.',
                    'link' => 'Search Directory',
                    'published' => true,
                    'sort' => 5
                ],
                [
                    'num' => '06',
                    'title' => 'Discounted World Conference Access',
                    'text' => 'Substantial registration fee reductions for faculty and students at the biennial World Conference on Social Work and Social Development.',
                    'link' => 'SWESD 2026',
                    'published' => true,
                    'sort' => 6
                ],
            ],
            'faq' => [
                [
                    'q' => 'Who is eligible for IASSW Institutional Membership?',
                    'a' => 'Universities, colleges, faculties, and tertiary institutes offering recognised social work qualifications or tertiary social work education degrees.',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'q' => 'How are institutional membership tiers classified?',
                    'a' => 'Dues are categorized into Category A, Category B, and Category C based on the official World Bank classification of country GDP per capita.',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'q' => 'Can individual educators and researchers join IASSW?',
                    'a' => 'Yes, individual memberships are available for academic faculty, practitioners, independent scholars, and doctoral candidates globally.',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'q' => 'How does an institution designate its official voting delegate?',
                    'a' => 'Upon annual membership renewal or enrollment, the dean or department head designates one voting representative via the online member portal.',
                    'published' => true,
                    'sort' => 4
                ],
            ],
            'history' => [
                [
                    'date' => '1928',
                    'title' => 'Founding of IASSW at the Paris World Conference',
                    'text' => 'Under the leadership of Jane Addams and Dr. René Sand, delegates from 51 schools across Europe and the Americas establish the International Committee.',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'date' => '1950',
                    'title' => 'United Nations Consultative Status Granted',
                    'text' => 'IASSW formally achieves consultative status with the UN Economic and Social Council (ECOSOC) and UNICEF in Geneva and New York.',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'date' => '2001',
                    'title' => 'Adoption of the First Global Standards Framework',
                    'text' => 'Jointly formulated with IFSW and endorsed in Adelaide, setting the world’s first unified benchmark for social work qualification degrees.',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'date' => '2020 – 2026',
                    'title' => 'Global Standards 2026 & Digital Decolonisation',
                    'text' => 'Launch of revised Global Standards, climate justice frameworks, and expanded digital pedagogy repository spanning 1,200+ universities.',
                    'published' => true,
                    'sort' => 4
                ],
            ],
            'governance' => [
                [
                    'tag' => 'Executive Committee',
                    'title' => 'Executive Board of Officers (2024–2028)',
                    'text' => 'Comprising the President, Vice-President, Secretary, Treasurer, and Regional Presidents steering strategic global initiatives.',
                    'color' => '#1e3a8a',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'tag' => 'Global Assembly',
                    'title' => 'Biennial General Assembly',
                    'text' => 'The supreme constitutional authority of IASSW, convened biennially during the World Conference on Social Work Education.',
                    'color' => '#0d9488',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'tag' => 'Standing Committee',
                    'title' => 'International Educational Policy & Standards Committee',
                    'text' => 'Tasked with maintaining, reviewing, and accrediting international curricular frameworks and ethical social work competencies.',
                    'color' => '#b45309',
                    'published' => true,
                    'sort' => 3
                ],
            ],
            'category' => [
                [
                    'tag' => 'Category A',
                    'title' => 'Category A: High-Income Economies',
                    'text' => 'Designed for institutions located in countries classified as High-Income by the World Bank. Full institutional membership rights.',
                    'tier' => '$550 / Year',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'tag' => 'Category B',
                    'title' => 'Category B: Upper-Middle Income Economies',
                    'text' => 'Tailored for academic institutions in Upper-Middle Income economies with full delegate privileges and grant eligibility.',
                    'tier' => '$350 / Year',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'tag' => 'Category C',
                    'title' => 'Category C: Low & Lower-Middle Income Economies',
                    'text' => 'Concessional subsidized membership fee ensuring inclusive access for colleges and faculties across developing regions.',
                    'tier' => '$150 / Year',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'tag' => 'Individual',
                    'title' => 'Individual Academic & Practitioner Member',
                    'text' => 'Open to professors, educators, researchers, and PhD candidates worldwide.',
                    'tier' => '$95 / Year',
                    'published' => true,
                    'sort' => 4
                ],
            ],
            'member_award' => [
                [
                    'tag' => 'Global Honor',
                    'name' => 'Katherine A. Kendall Memorial Award',
                    'affil' => 'Conferred by IASSW Executive Board',
                    'note' => 'Awarded biennially to an educator who has made distinguished international contributions to social work education.',
                    'link' => 'View Laureates',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'tag' => 'Distinguished Lecture',
                    'name' => 'Eileen Younghusband Memorial Lecture',
                    'affil' => 'World Social Work Conference',
                    'note' => 'Keynote academic oration delivered at the biennial world conference by a globally recognized scholar.',
                    'link' => 'Read Orations',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'tag' => 'Distinguished Service',
                    'name' => 'IASSW Service Recognition Award',
                    'affil' => 'Board of Directors',
                    'note' => 'Recognizing sustained leadership, capacity-building, and cross-border partnership development across the five regions.',
                    'link' => 'Nomination Criteria',
                    'published' => true,
                    'sort' => 3
                ],
            ],
            'sig' => [
                [
                    'title' => 'Disaster Intervention, Climate Justice & Ecology',
                    'text' => 'Focusing on community resilience, climate displacement, and integrating ecosocial models into curriculum standards.',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'title' => 'Social Work in Health, Mental Health & Well-Being',
                    'text' => 'Collaborative global network advancing interprofessional education and psychiatric social work curricula.',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'title' => 'Human Rights, Policy & UN Advocacy',
                    'text' => 'Coordinating international policy position papers and student briefings at UN ECOSOC colloquia.',
                    'published' => true,
                    'sort' => 3
                ],
                [
                    'title' => 'Field Education & Practicum Innovations',
                    'text' => 'Developing best practices for clinical supervision, practicum evaluation, and cross-border digital placements.',
                    'published' => true,
                    'sort' => 4
                ],
                [
                    'title' => 'Decolonisation & Indigenous Knowledge Systems',
                    'text' => 'Advancing culturally grounded paradigms and indigenous pedagogies across tertiary social work curricula.',
                    'published' => true,
                    'sort' => 5
                ],
            ],
            'research_area' => [
                [
                    'title' => 'Decolonising Social Work Curricula in the Global South',
                    'text' => 'Multi-university qualitative inquiry exploring indigenous pedagogical frameworks across Africa and Latin America.',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'title' => 'AI, Digital Pedagogy & Ethical Practice in Higher Education',
                    'text' => 'Examining ethical challenges, algorithmic bias, and innovative simulation tools in modern social work training.',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'title' => 'Climate Justice & Community Displacement Resilience',
                    'text' => 'Cross-regional action research on frontline community disaster intervention and policy adaptation.',
                    'published' => true,
                    'sort' => 3
                ],
            ],
            'project' => [
                [
                    'title' => 'IASSW Global Social Work Education Census 2026',
                    'text' => 'Comprehensive multi-year global census documenting accredited institutions, faculty ratios, and graduate outputs.',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'title' => 'North-South Collaborative Doctoral Mentorship Programme',
                    'text' => 'Fostering joint PhD supervision and cross-continental research fellowships for doctoral scholars.',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'title' => 'Emergency Social Work Curriculum Initiative (Conflict Zones)',
                    'text' => 'Rapid curriculum adaptors and trauma-informed psychosocial educational materials for crisis regions.',
                    'published' => true,
                    'sort' => 3
                ],
            ],
            'episode' => [
                [
                    'title' => 'Ep. 18: Decolonising Social Work Education — Perspectives from the Global South',
                    'text' => 'In-depth discussion on centering indigenous methodologies within accredited university degree programmes.',
                    'host' => 'Prof. Antoinette Lombard',
                    'date' => 'October 2026',
                    'topic' => 'Curriculum Decolonisation',
                    'featured' => true,
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'title' => 'Ep. 17: The 2026 Global Standards — What Universities Need to Know',
                    'text' => 'Detailed breakdown of the revised benchmarks for institutional accreditation and practicum hours.',
                    'host' => 'Dr. Lynne Healy',
                    'date' => 'September 2026',
                    'topic' => 'Global Standards',
                    'featured' => true,
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'title' => 'Ep. 16: Frontline Social Workers in Disaster & Climate Displacement',
                    'text' => 'Practical insights and field guidelines from disaster relief coordinators in the Asia-Pacific region.',
                    'host' => 'Prof. David Jones',
                    'date' => 'August 2026',
                    'topic' => 'Climate Justice',
                    'featured' => false,
                    'published' => true,
                    'sort' => 3
                ],
            ],
            'resource' => [
                [
                    'type' => 'Global Standards',
                    'title' => 'Global Standards for Social Work Education and Training (2026 Framework)',
                    'text' => 'Official benchmark criteria adopted by the IASSW General Assembly for university programme accreditation.',
                    'meta' => '2026 • PDF • 4.2 MB',
                    'url' => 'https://uat.iassw-aiets.org/documents/Global_Standards_2026.pdf',
                    'published' => true,
                    'sort' => 1
                ],
                [
                    'type' => 'Curriculum Guide',
                    'title' => 'Climate Justice & Ecological Social Work: Faculty Teaching Toolkit',
                    'text' => 'Curricular modules, reading syllabi, and case studies for undergraduate and postgraduate social work degrees.',
                    'meta' => '2026 • PDF • 2.6 MB',
                    'url' => 'https://uat.iassw-aiets.org/documents/Climate_Justice_Toolkit.pdf',
                    'published' => true,
                    'sort' => 2
                ],
                [
                    'type' => 'UN Policy Brief',
                    'title' => 'UN ECOSOC Consultative Briefing: Advancing Social Protection Floors',
                    'text' => 'Policy report presented to the 64th Session of the United Nations Commission for Social Development.',
                    'meta' => '2025 • PDF • 1.9 MB',
                    'url' => 'https://uat.iassw-aiets.org/documents/UN_ECOSOC_Briefing.pdf',
                    'published' => true,
                    'sort' => 3
                ],
            ],
        ];

        $items = $mockPresets[$type] ?? [
            [
                'title' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #1',
                'name' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #1',
                'tag' => 'Official Standard',
                'code' => 'MOD-01',
                'date' => 'October 2026',
                'q' => 'General Inquiry regarding ' . ucfirst(str_replace('_', ' ', $type)),
                'a' => 'Curated benchmark content and official documentation for client demonstration.',
                'text' => 'Curated benchmark content and official documentation for client demonstration.',
                'link' => 'View Document',
                'meta' => 'Official Guidelines',
                'type' => 'Standard Policy',
                'published' => true,
                'sort' => 1
            ],
            [
                'title' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #2',
                'name' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #2',
                'tag' => 'Academic Framework',
                'code' => 'MOD-02',
                'date' => 'September 2026',
                'q' => 'Accreditation Criteria for ' . ucfirst(str_replace('_', ' ', $type)),
                'a' => 'Institutional guidelines and approved regional collaborative frameworks.',
                'text' => 'Institutional guidelines and approved regional collaborative frameworks.',
                'link' => 'Read Guidelines',
                'meta' => 'Academic Framework',
                'type' => 'Educational Guide',
                'published' => true,
                'sort' => 2
            ],
            [
                'title' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #3',
                'name' => ucfirst(str_replace('_', ' ', $type)) . ' Standard Module Entry #3',
                'tag' => 'Regional Framework',
                'code' => 'MOD-03',
                'date' => 'August 2026',
                'q' => 'International Partnership on ' . ucfirst(str_replace('_', ' ', $type)),
                'a' => 'Comprehensive procedural notes and cross-border collaboration standards.',
                'text' => 'Comprehensive procedural notes and cross-border collaboration standards.',
                'link' => 'Explore More',
                'meta' => 'Partnership Accord',
                'type' => 'Global Accord',
                'published' => true,
                'sort' => 3
            ],
        ];

        $idCounter = 1;
        $objects = array_map(function ($item) use (&$idCounter) {
            $id = $idCounter++;
            return new class($item, $id) {
                public int $id;
                public bool $published;
                public int $sort;
                public Carbon $published_at;
                public array $data;

                public function __construct(array $data, int $id)
                {
                    $this->id = $id;
                    $this->published = $data['published'] ?? true;
                    $this->sort = $data['sort'] ?? 0;
                    $this->published_at = Carbon::now()->subDays($id * 3);
                    $this->data = $data;
                }

                public function __get($key)
                {
                    return $this->data[$key] ?? null;
                }
            };
        }, $items);

        return new LengthAwarePaginator(
            $objects,
            count($objects),
            $perPage,
            $page,
            ['path' => url('/admin/content/' . $type)]
        );
    }
}
