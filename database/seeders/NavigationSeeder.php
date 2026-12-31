<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles
        $roles = [
            ['name' => 'Super Administrator', 'slug' => 'superadmin', 'description' => 'Full administrative control over all system modules, roles, and menus.'],
            ['name' => 'Administrator',       'slug' => 'admin',      'description' => 'Manages content, publications, and site navigation.'],
            ['name' => 'Editor',              'slug' => 'editor',     'description' => 'Can create, edit, and publish content articles and news.'],
            ['name' => 'Member',              'slug' => 'member',     'description' => 'Accredited IASSW institutional or individual members with access to exclusive modules.'],
            ['name' => 'Normal User',         'slug' => 'user',       'description' => 'Registered general public user.'],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['slug' => $r['slug']], $r);
        }

        // 2. Ensure superadmin and admin accounts are seeded
        User::updateOrCreate(
            ['email' => 'superadmin@iassw.org'],
            [
                'name'     => 'Super Administrator',
                'password' => Hash::make('SuperAdmin@2026!'),
                'role'     => 'superadmin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@iassw.org'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('Admin@2026!'),
                'role'     => 'admin',
            ]
        );

        // Seed demo accounts for testing different roles
        User::updateOrCreate(
            ['email' => 'editor@iassw.org'],
            [
                'name'     => 'Elena Rostova (Editor)',
                'password' => Hash::make('editor12345'),
                'role'     => 'editor',
            ]
        );

        User::updateOrCreate(
            ['email' => 'member@iassw.org'],
            [
                'name'     => 'Prof. David Chen (Member)',
                'password' => Hash::make('member12345'),
                'role'     => 'member',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@iassw.org'],
            [
                'name'     => 'Sarah Jenkins (Normal User)',
                'password' => Hash::make('user12345'),
                'role'     => 'user',
            ]
        );

        // 3. Clear existing navigation items to re-seed cleanly
        NavigationItem::truncate();

        // ========================================================
        // TOPBAR NAVIGATION ITEMS
        // ========================================================
        $topbars = [
            [
                'title'         => 'Join E-Learning',
                'slug'          => 'e-learning',
                'url'           => '/e-learning',
                'location'      => 'topbar',
                'sort_order'    => 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => 'IASSW E-Learning Portal',
                'page_subtitle' => 'Global pedagogical resources, masterclasses, and digital modules for social work educators.',
                'hero_badge'    => 'Online Capacity Building',
            ],
            [
                'title'         => 'IASSW Governance',
                'slug'          => 'board-members',
                'url'           => '/board-members',
                'location'      => 'topbar',
                'sort_order'    => 2,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => 'IASSW Governance',
                'page_subtitle' => 'Meet the international leaders and educators guiding the strategic vision of IASSW.',
                'hero_badge'    => 'Global Governance',
            ],
            [
                'title'         => 'Podcasts',
                'slug'          => 'podcasts',
                'url'           => '/podcasts',
                'location'      => 'topbar',
                'sort_order'    => 3,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => 'IASSW Podcast Series',
                'page_subtitle' => 'Engaging audio dialogues featuring educators, researchers, and practitioners worldwide.',
                'hero_badge'    => 'Conversations & Ideas',
            ],
            [
                'title'         => 'Contact Us',
                'slug'          => 'contact',
                'url'           => '/contact',
                'location'      => 'topbar',
                'sort_order'    => 4,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => 'Contact IASSW Secretariat',
                'page_subtitle' => 'Reach out to our global administration for membership, partnerships, and academic queries.',
                'hero_badge'    => 'Global Communications',
            ],
        ];

        foreach ($topbars as $tb) {
            NavigationItem::create($tb);
        }

        // ========================================================
        // MAIN NAVIGATION HIERARCHY (Parents & Submenu Pages)
        // ========================================================

        // 1. ABOUT US
        $aboutParent = NavigationItem::create([
            'title'         => 'About Us',
            'slug'          => 'about',
            'url'           => '/about',
            'location'      => 'main',
            'sort_order'    => 1,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'About IASSW',
            'page_subtitle' => 'Promoting worldwide excellence in social work education, scholarship, and ethical practice since 1928.',
            'hero_badge'    => 'Global Academic Leadership',
        ]);

        $aboutChildren = [
            ['title' => 'Who We Are', 'slug' => 'about/who-we-are', 'url' => '/about/who-we-are', 'subtitle' => 'The worldwide association of schools of social work and educators.', 'badge' => 'Organizational Profile'],
            ['title' => 'Our History', 'slug' => 'about/history', 'url' => '/about/history', 'subtitle' => 'Tracing nearly a century of international solidarity and curricular development since 1928.', 'badge' => 'Since 1928'],
            ['title' => 'IASSW Presidents', 'slug' => 'about/presidents', 'url' => '/about/presidents', 'subtitle' => 'Honoring the visionaries and educators who shaped the international federation over decades.', 'badge' => 'Presidents Archive'],
            ['title' => 'IASSW Governance', 'slug' => 'about/governance', 'url' => '/about/governance', 'subtitle' => 'Constitution, bylaws, executive nominations, and global leadership structures.', 'badge' => 'Executive Governance'],
            ['title' => 'IASSW Secretariat', 'slug' => 'about/secretariat', 'url' => '/about/secretariat', 'subtitle' => 'Central administrative hub handling member services, archives, and regional liaison.', 'badge' => 'Operations'],
            ['title' => 'Committees, Taskforces & SIGs', 'slug' => 'about/committees', 'url' => '/about/committees', 'subtitle' => 'Working groups addressing human rights, ethics, decolonial pedagogy, and sustainability.', 'badge' => 'Working Groups'],
            ['title' => 'Global Representation and United Nations Partnerships', 'slug' => 'about/representation', 'url' => '/about/representation', 'subtitle' => 'IASSW representation at the United Nations and consultative status with ECOSOC.', 'badge' => 'UN & International Bodies'],
            ['title' => 'Statements & Positions', 'slug' => 'about/statements', 'url' => '/about/statements', 'subtitle' => 'Official declarations on social justice, environmental emergencies, and pedagogical standards.', 'badge' => 'Policy Declarations', 'is_active' => false],
        ];

        foreach ($aboutChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $aboutParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'is_active'     => $child['is_active'] ?? true,
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 2. MEMBERS
        $membersParent = NavigationItem::create([
            'title'         => 'Members',
            'slug'          => 'members',
            'url'           => '/members',
            'location'      => 'main',
            'sort_order'    => 2,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'IASSW Global Membership',
            'page_subtitle' => 'Connect your university, tertiary department, or faculty with the world’s premier academic community.',
            'hero_badge'    => 'Academic Membership',
        ]);

        $membersChildren = [
            ['title' => 'Why Join IASSW?', 'slug' => 'members/why-join', 'url' => '/members/why-join', 'subtitle' => 'Explore the transformative benefits of international accreditation alignment, joint research, and grants.', 'badge' => 'Member Benefits', 'roles' => ['public', 'member', 'user', 'editor', 'admin', 'superadmin']],
            ['title' => 'Membership Categories', 'slug' => 'members/categories', 'url' => '/members/categories', 'subtitle' => 'Institutional, associate, individual, student, and developing country fee tiers.', 'badge' => 'Tiers & Dues', 'roles' => ['public', 'member', 'user', 'editor', 'admin', 'superadmin']],
            ['title' => 'Join or Renew Membership', 'slug' => 'members/join', 'url' => '/members/join', 'subtitle' => 'Register your school or renew your annual affiliation online with instant verification.', 'badge' => 'Registration Portal', 'roles' => ['public', 'member', 'user', 'editor', 'admin', 'superadmin']],
            ['title' => 'Member Recognition and Awards', 'slug' => 'awards', 'url' => '/awards', 'subtitle' => 'Katherine Kendall Award, Younghusband Lecture, and international member honours.', 'badge' => 'Global Honours', 'roles' => ['public', 'member', 'user', 'editor', 'admin', 'superadmin']],
            ['title' => 'Membership FAQs', 'slug' => 'members/faq', 'url' => '/members/faq', 'subtitle' => 'Common questions regarding certification, payment options, and regional association inclusions.', 'badge' => 'Help & FAQ', 'roles' => ['public', 'member', 'user', 'editor', 'admin', 'superadmin']],
            ['title' => 'Member-Only Resources & Directory', 'slug' => 'members/portal', 'url' => '/members/portal', 'subtitle' => 'Exclusive member directory, voting documents, and confidential research grants repository.', 'badge' => 'Members Exclusive', 'roles' => ['member', 'editor', 'admin', 'superadmin']],
        ];

        foreach ($membersChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $membersParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => $child['roles'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 3. REGIONS
        $regionsParent = NavigationItem::create([
            'title'         => 'Regions',
            'slug'          => 'regions',
            'url'           => '/regions',
            'location'      => 'main',
            'sort_order'    => 3,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'IASSW Global Regions',
            'page_subtitle' => 'Our international federation operates across five autonomous continental bodies.',
            'hero_badge'    => 'Continental Networks',
        ]);

        $regionsChildren = [
            ['title' => 'IASSW Regions', 'slug' => 'regions/overview', 'url' => '/regions/overview', 'subtitle' => 'Connecting social work education and advancing collaboration across continents.', 'badge' => 'Regional Network'],
            ['title' => 'Africa (ASSWA)', 'slug' => 'regions/africa', 'url' => '/regions/africa', 'subtitle' => 'Association of Schools of Social Work in Africa (ASSWA).', 'badge' => 'Region 01'],
            ['title' => 'Asia-Pacific (APASWE)', 'slug' => 'regions/asia-pacific', 'url' => '/regions/asia-pacific', 'subtitle' => 'Asian and Pacific Association for Social Work Education (APASWE).', 'badge' => 'Region 02'],
            ['title' => 'Europe (EASSW)', 'slug' => 'regions/europe', 'url' => '/regions/europe', 'subtitle' => 'European Association of Schools of Social Work (EASSW).', 'badge' => 'Region 03'],
            ['title' => 'Latin America (ALAEITS)', 'slug' => 'regions/latin-america', 'url' => '/regions/latin-america', 'subtitle' => 'Latin American Association of Education and Research in Social Work.', 'badge' => 'Region 04'],
            ['title' => 'North America (NACASSW)', 'slug' => 'regions/north-america', 'url' => '/regions/north-america', 'subtitle' => 'North American and Caribbean Association of Schools of Social Work.', 'badge' => 'Region 05'],
        ];

        foreach ($regionsChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $regionsParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 4. NEWS AND EVENTS
        $newsParent = NavigationItem::create([
            'title'         => 'News and Events',
            'slug'          => 'news-events',
            'url'           => '/news-events',
            'location'      => 'main',
            'sort_order'    => 4,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'News & Events Hub',
            'page_subtitle' => 'Stay informed with live editorial feeds, academic calls for papers, and international webinars.',
            'hero_badge'    => 'Dispatches & Media',
        ]);

        $newsChildren = [
            ['title' => 'IASSW News & Announcements', 'slug' => 'news-events/announcements', 'url' => '/news-events/announcements', 'subtitle' => 'Global headlines, press releases, and executive board communications.', 'badge' => 'Live Feed'],
            ['title' => "President's Update", 'slug' => 'news-events/presidents-update', 'url' => '/news-events/presidents-update', 'subtitle' => 'Bimonthly strategic letters and reflections from the IASSW President.', 'badge' => 'Leadership Column'],
            ['title' => 'IASSW in the News', 'slug' => 'news-events/in-the-news', 'url' => '/news-events/in-the-news', 'subtitle' => 'Global press coverage, investigative commentaries, and editorial citations.', 'badge' => 'Media Press'],
            ['title' => 'Events Calendar', 'slug' => 'news-events/events-calendar', 'url' => '/news-events/events-calendar', 'subtitle' => 'Comprehensive international schedule of seminars, masterclasses, and panels.', 'badge' => 'Global Calendar'],
            ['title' => 'World Conferences (SWESD)', 'slug' => 'news-events/conferences', 'url' => '/news-events/conferences', 'subtitle' => 'Biennial World Conferences on Social Work, Education and Social Development.', 'badge' => 'SWESD World Summit'],
            ['title' => 'World Social Work Day', 'slug' => 'news-events/world-social-work-day', 'url' => '/news-events/world-social-work-day', 'subtitle' => 'Annual global celebration showcasing community resilience and advocacy.', 'badge' => 'WSWD Global Day'],
        ];

        foreach ($newsChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $newsParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 5. RESEARCH AND PROJECTS
        $researchParent = NavigationItem::create([
            'title'         => 'Research and Projects',
            'slug'          => 'research-projects',
            'url'           => '/research-projects',
            'location'      => 'main',
            'sort_order'    => 5,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'Research & Global Projects',
            'page_subtitle' => 'Advancing cross-border scholarly partnerships, field experiments, and development projects.',
            'hero_badge'    => 'Scholarly Innovation',
        ]);

        $researchChildren = [
            ['title' => 'IASSW Grants', 'slug' => 'research-projects/funded-projects', 'url' => '/research-projects/funded-projects', 'subtitle' => 'Transnational research initiatives receiving seed funding and academic mentorship from IASSW.', 'badge' => 'IASSW Grants'],
            ['title' => 'Current Projects', 'slug' => 'research-projects/current-projects', 'url' => '/research-projects/current-projects', 'subtitle' => 'Ongoing collaborative research and educational initiatives advancing social work globally.', 'badge' => 'Active Initiatives'],
            ['title' => 'International Projects', 'slug' => 'research-projects/other-projects', 'url' => '/research-projects/other-projects', 'subtitle' => 'Collaborative multi-university studies tackling eco-social work, migration, and disaster recovery.', 'badge' => 'Global Collaborations'],
        ];

        foreach ($researchChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $researchParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 6. SIGS (SPECIAL INTEREST GROUPS)
        $sigsParent = NavigationItem::create([
            'title'         => 'SIGs',
            'slug'          => 'sigs',
            'url'           => '/sigs',
            'location'      => 'main',
            'sort_order'    => 6,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'Special Interest Groups (SIGs)',
            'page_subtitle' => 'Global academic communities dedicated to deep, thematic social work pedagogical inquiry.',
            'hero_badge'    => 'Scholarly Networks',
        ]);

        $sigsChildren = [
            ['title' => 'Special Interest Groups', 'slug' => 'sigs/overview', 'url' => '/sigs/overview', 'subtitle' => 'How IASSW Special Interest Groups organize transnational study and publish reports.', 'badge' => 'Special Interest Groups'],
            ['title' => 'Indigenous Knowledge Systems', 'slug' => 'sigs/indigenous-knowledge', 'url' => '/sigs/indigenous-knowledge', 'subtitle' => 'Centering First Nations, Aboriginal, and tribal epistemologies in tertiary social work curricula.', 'badge' => 'SIG Group 01'],
            ['title' => 'Digital Transformation in Social Work', 'slug' => 'sigs/digital-transformation', 'url' => '/sigs/digital-transformation', 'subtitle' => 'AI ethics, digital classrooms, tele-practice standards, and automated welfare distribution.', 'badge' => 'SIG Group 02'],
            ['title' => 'Climate Justice and Eco-Social Transformation', 'slug' => 'sigs/climate-justice', 'url' => '/sigs/climate-justice', 'subtitle' => 'Pedagogy for climate migration, community disaster preparedness, and environmental stewardship.', 'badge' => 'SIG Group 03'],
            ['title' => 'Migration, Displacement & Refugees', 'slug' => 'sigs/migration-displacement', 'url' => '/sigs/migration-displacement', 'subtitle' => 'Protecting displaced populations, cross-border asylum rights, and integration curricula.', 'badge' => 'SIG Group 04'],
            ['title' => 'Ageing, Care & Intergenerational Relations', 'slug' => 'sigs/ageing-care', 'url' => '/sigs/ageing-care', 'subtitle' => 'Curriculum development for rapidly ageing societies and community eldercare systems.', 'badge' => 'SIG Group 05'],
            ['title' => 'Mental Health and Self-Care in Academia', 'slug' => 'sigs/mental-health', 'url' => '/sigs/mental-health', 'subtitle' => 'Trauma-informed pedagogy, secondary traumatic stress reduction, and faculty wellbeing.', 'badge' => 'SIG Group 06'],
            ['title' => 'Gender Equality, Women and Girls', 'slug' => 'sigs/gender-equality', 'url' => '/sigs/gender-equality', 'subtitle' => 'Eradicating gender-based violence, promoting female leadership in social work faculties.', 'badge' => 'SIG Group 07'],
            ['title' => 'Gender and Sexual Diversity', 'slug' => 'sigs/gender-diversity', 'url' => '/sigs/gender-diversity', 'subtitle' => 'Inclusion of LGBTQIA+ human rights in tertiary standards and clinical methodologies.', 'badge' => 'SIG Group 08'],
            ['title' => 'Social Innovation & Community Development', 'slug' => 'sigs/social-innovation', 'url' => '/sigs/social-innovation', 'subtitle' => 'Micro-enterprise incubators, participatory budgeting, and sustainable development.', 'badge' => 'SIG Group 09'],
        ];

        foreach ($sigsChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $sigsParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 7. RESOURCES
        $resourcesParent = NavigationItem::create([
            'title'         => 'Resources',
            'slug'          => 'resources',
            'url'           => '/resources',
            'location'      => 'main',
            'sort_order'    => 7,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'Knowledge & Resource Center',
            'page_subtitle' => 'Curriculum guidelines, statements of ethics, monographs, and academic archives.',
            'hero_badge'    => 'Global Repository',
        ]);

        $resourcesChildren = [
            ['title' => 'Resource Hub', 'slug' => 'resources/search', 'url' => '/resources/search', 'subtitle' => 'Filter by academic discipline, regional origin, publication year, and document type.', 'badge' => 'Resource Hub'],
            ['title' => 'Browse Curated Collections', 'slug' => 'resources/browse', 'url' => '/resources/browse', 'subtitle' => 'Explore official declarations, ethics statements, and textbook recommendations.', 'badge' => 'Curated Collections'],
            ['title' => 'Contribute a Resource', 'slug' => 'resources/contribute', 'url' => '/resources/contribute', 'subtitle' => 'Submit syllabi, research papers, or pedagogical toolkits to the global library.', 'badge' => 'Submissions', 'roles' => ['member', 'editor', 'admin', 'superadmin']],
        ];

        foreach ($resourcesChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $resourcesParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => $child['roles'] ?? ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }

        // 8. PARTNERSHIPS
        $partnershipsParent = NavigationItem::create([
            'title'         => 'Partnerships',
            'slug'          => 'partnerships',
            'url'           => '/partnerships',
            'location'      => 'main',
            'sort_order'    => 8,
            'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
            'page_title'    => 'Global Partnerships & Alliances',
            'page_subtitle' => 'Collaborating across continents with academic, humanitarian, and multilateral agencies.',
            'hero_badge'    => 'International Alliances',
        ]);

        $partnershipsChildren = [
            ['title' => 'Partnerships', 'slug' => 'partnerships/overview', 'url' => '/partnerships/overview', 'subtitle' => 'How IASSW builds enduring international partnerships to advance human rights.', 'badge' => 'Partnerships'],
            ['title' => 'Our Global Partners (ICSW, IFSW)', 'slug' => 'partnerships/our-partners', 'url' => '/partnerships/our-partners', 'subtitle' => 'The Global Tripartite alliance for social work education and social welfare.', 'badge' => 'Global Tripartite'],
            ['title' => 'IASSW at United Nations', 'slug' => 'partnerships/united-nations', 'url' => '/partnerships/united-nations', 'subtitle' => 'Official ECOSOC, UNICEF, and UNESCO consultative status representation.', 'badge' => 'UN Consultative Status'],
            ['title' => 'Current Partnerships', 'slug' => 'partnerships/global-partnerships', 'url' => '/partnerships/global-partnerships', 'subtitle' => 'Cross-border academic networks, student exchanges, and joint international collaborations.', 'badge' => 'Current Partnerships'],
        ];

        foreach ($partnershipsChildren as $idx => $child) {
            NavigationItem::create([
                'title'         => $child['title'],
                'slug'          => $child['slug'],
                'url'           => $child['url'],
                'parent_id'     => $partnershipsParent->id,
                'location'      => 'main',
                'sort_order'    => $idx + 1,
                'roles'         => ['public', 'member', 'user', 'editor', 'admin', 'superadmin'],
                'page_title'    => $child['title'],
                'page_subtitle' => $child['subtitle'],
                'hero_badge'    => $child['badge'],
            ]);
        }
    }
}
