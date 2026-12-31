<?php

/*
| Every editable content type of the website.
| ORDER OF 'fields' = ORDER of the values the Blade pages read (positional), so don't reorder.
| field types: text | textarea | date_text | select | checkbox | image | hidden
| 'group' only controls the admin sidebar.
*/
return [
    'news' => [
        'label' => 'News & Announcements',
        'group' => 'News & Events',
        'icon' => 'fa fa-newspaper',
        'fields' => [
            'category' => ['Category', 'select', ['Announcements', 'Education', 'Research', 'Global Advocacy']],
            'date' => ['Date (e.g. October 4, 2026)', 'text'],
            'byline' => ['Byline (e.g. Curriculum Board • 4 min read)', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Summary', 'textarea'],
            'image' => ['Image', 'image']
        ]
    ],
    'press' => [
        'label' => 'IASSW in the News',
        'group' => 'News & Events',
        'icon' => 'fa fa-bullhorn',
        'fields' => [
            'source' => ['Source', 'text'],
            'date' => ['Date', 'text'],
            'title' => ['Headline', 'text'],
            'text' => ['Summary', 'textarea']
        ]
    ],
    'event' => [
        'label' => 'Events',
        'group' => 'News & Events',
        'icon' => 'fa fa-calendar-check',
        'fields' => [
            'type' => ['Filter type', 'select', ['Webinar', 'Conference', 'Seminar']],
            'mode' => ['Mode (Online / In Person)', 'text'],
            'month' => ['Month (Nov)', 'text'],
            'day' => ['Day (12)', 'text'],
            'year' => ['Year', 'text'],
            'time' => ['Time / Place', 'text'],
            'series' => ['Series label', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Description', 'textarea'],
            'note' => ['Footer note', 'text']
        ]
    ],
    'president_update' => [
        'label' => "President's Updates",
        'group' => 'News & Events',
        'icon' => 'fa fa-file-signature',
        'fields' => [
            'edition_tag' => ['Edition Tag (e.g. Latest Edition)', 'text'],
            'date' => ['Date', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Message / Text', 'textarea'],
            'pdf_url' => ['Download PDF URL', 'text'],
            'is_latest' => ['Is Latest Edition', 'checkbox']
        ]
    ],
    'conference' => [
        'label' => 'Conferences',
        'group' => 'News & Events',
        'icon' => 'fa fa-globe',
        'fields' => [
            'tag' => ['Tag (e.g. Flagship / Upcoming)', 'text'],
            'meta' => ['Meta (e.g. July 2028 • Biennial)', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Description', 'textarea'],
            'link' => ['Link URL', 'text'],
            'is_flagship' => ['Is Flagship', 'checkbox']
        ]
    ],
    'wswd' => [
        'label' => 'World Social Work Day',
        'group' => 'News & Events',
        'icon' => 'fa fa-hands-helping',
        'fields' => [
            'title' => ['Title', 'text'],
            'quote' => ['Quote', 'textarea'],
            'desc1' => ['Description 1', 'textarea'],
            'desc2' => ['Description 2', 'textarea'],
            'theme_title' => ['Theme Title', 'text'],
            'theme_sub' => ['Theme Subtitle', 'text'],
            'image' => ['Poster Image', 'image'],
            'button_text_1' => ['Button 1 Text', 'text'],
            'button_url_1' => ['Button 1 URL', 'text'],
            'button_text_2' => ['Button 2 Text', 'text'],
            'button_url_2' => ['Button 2 URL', 'text']
        ]
    ],
    'history' => [
        'label' => 'History timeline',
        'group' => 'About',
        'icon' => 'fa fa-landmark',
        'fields' => [
            'date' => ['Period (1928)', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea'],
            'image' => ['Image', 'image']
        ]
    ],
    'president' => [
        'label' => 'Presidents',
        'group' => 'About',
        'icon' => 'fa fa-user-tie',
        'fields' => [
            'name' => ['Full Name (e.g. Prof. Antoinette Lombard)', 'text'],
            'term' => ['Role & Term (e.g. President (2024 – 2028))', 'text'],
            'country' => ['Country / Affiliation (e.g. University of Pretoria, South Africa)', 'text'],
            'tag' => ['Corner Badge / Tag (e.g. Founding President, Immediate Past President)', 'text'],
            'text' => ['Biography / Description', 'textarea'],
            'image' => ['Portrait Photo', 'image'],
            'is_current' => ['Set as Current President Spotlight (Top Card)', 'checkbox'],
            'qualifications' => ['Qualifications (Spotlight Only, e.g. PhD, MA, BSocSc)', 'text'],
            'languages' => ['Languages (Spotlight Only, e.g. English, Afrikaans)', 'text'],
            'research' => ['Research & Practice Interests (Spotlight Only)', 'textarea'],
            'resource_url' => ['Resource Button URL (Default: /resources)', 'text']
        ]
    ],
    'governance' => [
        'label' => 'Governance bodies',
        'group' => 'About',
        'icon' => 'fa fa-balance-scale',
        'fields' => [
            'tag' => ['Tag', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea'],
            'color' => ['Colour', 'hidden']
        ]
    ],
    'board_member' => [
        'label' => 'Board Members',
        'group' => 'About',
        'icon' => 'fa fa-id-badge',
        'fields' => [
            'name' => ['Full Name (as it should appear on the website)', 'text'],
            'photo' => ['Photo (High-res head-and-shoulders JPEG)', 'image'],
            'role' => ['IASSW Board Role (Official title & term, e.g. Vice-President, Asia and the Pacific (2026-2030))', 'text'],
            'affiliation' => ['University and Country (Official university name & country)', 'text'],
            'bio' => ['Brief Biography (One paragraph in third person, max 100 words)', 'textarea'],
            'section' => ['Board Group', 'select', ['Executive Officers', 'Regional Representatives', 'Members-at-Large']],
        ]
    ],
    'committee' => [
        'label' => 'Standing Committees',
        'group' => 'About',
        'icon' => 'fa fa-sitemap',
        'fields' => [
            'title' => ['Committee Name', 'text'],
            'subtitle' => ['Tagline / Subheading', 'text'],
            'slug' => ['Anchor Slug (e.g. global-standards-committee)', 'text'],
            'intro' => ['Introduction (paragraphs separated by blank lines)', 'textarea'],
            'scope_heading' => ['Optional Scope Heading (e.g. Scope of Work)', 'text'],
            'scope_body' => ['Scope / Portfolio Details (HTML or plain text)', 'textarea'],
            'does_heading' => ['What the Committee Does — Heading', 'text'],
            'does_bullets' => ['What the Committee Does (one bullet per line)', 'textarea'],
            'extra_heading' => ['Optional Extra Section Heading (e.g. Position Statements and Transformative Action)', 'text'],
            'extra_body' => ['Optional Extra Section Content', 'textarea'],
            'activities_heading' => ['Activities Section Heading (e.g. Activities and Outputs)', 'text'],
            'activities_intro' => ['Activities Intro Line', 'text'],
            'activities_bullets' => ['Activities / Resources (one bullet per line)', 'textarea'],
            'cta_heading' => ['Optional Policy / Resource Box Heading', 'text'],
            'cta_text' => ['Optional Policy / Resource Box Description', 'textarea'],
            'cta_link_label' => ['Optional Policy / Resource Link Label', 'text'],
            'cta_link_url' => ['Optional Policy / Resource Link URL', 'text'],
            'chair' => ['Chair Name', 'text'],
            'co_chair' => ['Co-chair Name', 'text'],
            'contact_email' => ['Contact Email', 'text'],
        ]
    ],
    'taskforce' => [
        'label' => 'Joint Taskforces',
        'group' => 'About',
        'icon' => 'fa fa-hands-helping',
        'fields' => [
            'title' => ['Taskforce Title', 'text'],
            'slug' => ['Anchor Slug', 'text'],
            'body' => ['Description (paragraphs separated by blank lines)', 'textarea'],
        ]
    ],
    'benefit' => [
        'label' => 'Why Join IASSW (Benefits)',
        'group' => 'Members',
        'icon' => 'fa fa-star',
        'fields' => [
            'num' => ['Display Order / Number (e.g. 1)', 'text'],
            'title' => ['Benefit Card Title', 'text'],
            'text' => ['Description', 'textarea'],
            'bullets' => ['Optional Bullet Points (one bullet per line)', 'textarea'],
            'link' => ['Footer Link Label (e.g. Explore SIGs)', 'text'],
            'link_url' => ['Footer Link URL (e.g. /sigs or /resources)', 'text'],
            'icon' => ['Card Icon Style', 'select', ['globe', 'funding', 'un', 'groups', 'governance', 'heart', 'award', 'discount', 'book']],
        ]
    ],
    'category' => [
        'label' => 'Membership categories',
        'group' => 'Members',
        'icon' => 'fa fa-tags',
        'fields' => [
            'tag' => ['Tag', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea'],
            'tier' => ['Footer note', 'text']
        ]
    ],
    'member_award' => [
        'label' => 'Member recognition',
        'group' => 'Members',
        'icon' => 'fa fa-award',
        'fields' => [
            'tag' => ['Badge', 'text'],
            'name' => ['Name', 'text'],
            'affil' => ['Institution / Region', 'text'],
            'note' => ['Note', 'text'],
            'link' => ['Link label', 'text'],
            'image' => ['Photo', 'image']
        ]
    ],
    'faq' => [
        'label' => 'Membership FAQs',
        'group' => 'Members',
        'icon' => 'fa fa-question-circle',
        'fields' => [
            'q' => ['Question', 'text'],
            'a' => ['Answer', 'textarea']
        ]
    ],
    'region' => [
        'label' => 'IASSW Regions',
        'group' => 'Regions',
        'icon' => 'fa fa-globe-americas',
        'fields' => [
            'code' => ['Code (REGION 01)', 'text'],
            'abbr' => ['Abbreviation (e.g. ASSWA)', 'text'],
            'title' => ['Region Name (e.g. Africa (ASSWA))', 'text'],
            'subtitle' => ['Regional Association (Official name and acronym)', 'text'],
            'text' => ['Brief Introduction (50-100 words)', 'textarea'],
            'link' => ['Explore Link Label', 'text'],
            'image' => ['Cover Image', 'image'],
            'logo' => ["Association's Logo (SVG or transparent PNG)", 'image'],
            'president_name' => ['Regional President — Full Name', 'text'],
            'president_affiliation' => ['Regional President — University and Country', 'text'],
            'president_photo' => ['Regional President — Photo (Head-and-shoulders JPEG)', 'image'],
            'website_url' => ['Official Website URL ("Visit regional website" link)', 'text'],
            'page_url' => ['Internal Region Page URL (e.g. /regions/africa)', 'text'],
            'badge' => ['Network / Schools Badge (e.g. Active Network, ~283 Schools, 300+ Schools)', 'text'],
            'president_bio' => ['Regional President — Short Bio / Note (Optional)', 'textarea'],
            'notes' => ['Additional Notes / Sub-regions (Optional)', 'text'],
            'spanish_title' => ['Spanish Region Title (Optional — e.g. ALAEITS)', 'text'],
            'spanish_subtitle' => ['Spanish Association Name (Optional)', 'text'],
            'spanish_text' => ['Spanish Introduction (Optional)', 'textarea'],
            'spanish_president' => ['Spanish President Details (Optional)', 'text'],
        ]
    ],
    'region_pillar' => [
        'label' => 'Region pillars',
        'group' => 'Regions',
        'icon' => 'fa fa-cubes',
        'fields' => [
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea']
        ]
    ],
    'regional_news' => [
        'label' => 'Regional news',
        'group' => 'Regions',
        'icon' => 'fa fa-map-marker-alt',
        'fields' => [
            'tag' => ['Region tag', 'text'],
            'date' => ['Date', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea'],
            'image' => ['Image', 'image']
        ]
    ],
    'research_area' => [
        'label' => 'Research areas',
        'group' => 'Research & Projects',
        'icon' => 'fa fa-microscope',
        'fields' => [
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea']
        ]
    ],
    'project' => [
        'label' => 'Projects',
        'group' => 'Research & Projects',
        'icon' => 'fa fa-flask',
        'fields' => [
            'title' => ['Title', 'text'],
            'text' => ['Text', 'textarea'],
            'image' => ['Image', 'image']
        ]
    ],
    'research_project' => [
        'label' => 'Research Projects',
        'group' => 'Research & Projects',
        'icon' => 'fa fa-flask',
        'fields' => [
            'title' => ['Project title', 'text'],
            'category' => ['Collection', 'select', ['Funded', 'Other']],
            'status' => ['Project status', 'select', ['Active', 'Completed', 'Call Open']],
            'scope' => ['Countries / scope', 'text'],
            'cycle' => ['Cycle / grant (optional)', 'text'],
            'summary' => ['Card summary', 'plain_textarea'],
            'overview' => ['Detail page overview (optional)', 'plain_textarea'],
            'checklist' => ['Eligibility requirements (optional, one per line)', 'plain_textarea'],
            'image' => ['Project cover (optional)', 'image'],
            'color_start' => ['Cover gradient start', 'color', '#20496c'],
            'color_end' => ['Cover gradient end', 'color', '#528685'],
        ],
        'rules' => [
            'title' => 'required|string|max:255',
            'category' => 'required|in:Funded,Other',
            'status' => 'required|in:Active,Completed,Call Open',
            'scope' => 'required|string|max:500',
            'cycle' => 'nullable|string|max:200',
            'summary' => 'required|string|max:3000',
            'color_start' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/D'],
            'color_end' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/D'],
        ],
    ],
    'sig' => [
        'label' => 'SIGs',
        'group' => 'SIGs',
        'icon' => 'fa fa-users-cog',
        'fields' => [
            'title' => ['Short Title', 'text'],
            'full_title' => ['Official Page Heading', 'text'],
            'slug' => ['URL Slug (e.g. indigenous-knowledge)', 'text'],
            'status' => ['Launch Status', 'select', ['Active', 'In Development']],
            'text' => ['Card Summary / Short Intro', 'textarea'],
            'purpose' => ['Purpose', 'textarea'],
            'activities' => ['Activities', 'textarea'],
            'membership' => ['Membership', 'textarea'],
            'leadership' => ['Leadership (Convenors & Bios)', 'textarea'],
            'contact' => ['Contact Details', 'textarea'],
            'pending_note' => ['Outstanding Note (Optional)', 'text'],
            'image' => ['Cover Image (Optional)', 'image']
        ]
    ],
    'resource' => [
        'label' => 'Resources',
        'group' => 'Resources & Podcasts',
        'icon' => 'fa fa-folder-open',
        'fields' => [
            'type' => ['Type (Research Report…)', 'text'],
            'title' => ['Title', 'text'],
            'text' => ['Description', 'textarea'],
            'meta' => ['Meta (2024 • Global • PDF)', 'text'],
            'url' => ['File / link URL', 'text']
        ]
    ],
    'episode' => [
        'label' => 'Podcast Episodes',
        'group' => 'Resources & Podcasts',
        'icon' => 'fa fa-microphone-alt',
        'fields' => [
            'title' => ['Title', 'text'],
            'text' => ['Description / Shownotes', 'textarea'],
            'host' => ['Host / Speaker', 'text'],
            'date' => ['Date (e.g. July 15, 2026)', 'text'],
            'topic' => ['Topic / Category', 'select', ['Education', 'Technology', 'Climate Justice', 'Environment', 'Migration', 'Gender Equality', 'Human Rights', 'Global Advocacy', 'Research & Practice', 'General']],
            'featured' => ['Featured Episode', 'checkbox'],
            'media_type' => ['Media Platform / Source', 'select', ['YouTube', 'Spotify', 'Audio', 'Video']],
            'media_url' => ['Media URL / Embed Link (YouTube watch/embed link, Spotify episode/show link, or stream URL)', 'text'],
            'access_level' => ['Access Level (Free vs Paid Members)', 'select', ['Free (Public)', 'Members Only (Paid Members)']],
            'duration' => ['Duration (e.g. 22:48 or 45 mins)', 'text'],
            'image' => ['Cover Artwork / Thumbnail', 'image'],
        ]
    ],
];
