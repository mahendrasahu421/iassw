@extends('layouts.master')
@section('title', 'Executive Board Members – IASSW AIETS')

@section('content')
    @php
        $cmsBoard = \App\Models\Content::where('type', 'board_member')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $defaultOfficers = [
            [
                'name' => 'Prof. Antoinette Lombard',
                'photo' => 'president-1.svg',
                'role' => 'President (2024–2028)',
                'affiliation' => 'University of Pretoria, South Africa',
                'bio' => 'Providing global executive leadership, championing decolonial social work education, and directing international partnerships across all regions.',
                'badge_bg' => 'var(--blue)',
            ],
            [
                'name' => 'Prof. Barbara Shank',
                'photo' => 'president-2.svg',
                'role' => 'Secretary (2024–2028)',
                'affiliation' => 'University of St. Thomas, USA',
                'bio' => 'Overseeing organisational governance, bylaws, executive records, and General Assembly coordination across the federation.',
                'badge_bg' => 'var(--navy)',
            ],
            [
                'name' => 'Prof. P.K. Shajahan',
                'photo' => 'president-3.svg',
                'role' => 'Treasurer (2024–2028)',
                'affiliation' => 'Tata Institute of Social Sciences, India',
                'bio' => 'Directing financial stewardship, international research grant distribution, and capacity development funding mechanisms.',
                'badge_bg' => 'var(--orange)',
                'badge_color' => '#000',
            ],
        ];

        $defaultRegional = [
            [
                'name' => 'Kgomotso Jongman',
                'photo' => null,
                'role' => 'Vice-President, Africa (ASSWA)',
                'affiliation' => 'Association for the Schools of Social Work in Africa',
                'bio' => 'Advancing pan-African curriculum standards, indigenous knowledge systems, and south-south academic networks across African member institutions.',
            ],
            [
                'name' => 'Dr. David Rose',
                'photo' => 'regions/dr-david-rose.png',
                'role' => 'Vice-President, Asia-Pacific (APASWE)',
                'affiliation' => 'Department of Social Work',
                'bio' => 'Leading the Asian and Pacific Association for Social Work Education in fostering regional cooperation, advancing social justice standards, and supporting academic leadership.',
            ],
            [
                'name' => 'EASSW President',
                'photo' => null,
                'role' => 'Vice-President, Europe (EASSW)',
                'affiliation' => 'European Association of Schools of Social Work',
                'bio' => 'Guiding European qualification frameworks, academic exchange, and joint research symposiums across member schools.',
            ],
            [
                'name' => 'ALAEITS President',
                'photo' => null,
                'role' => 'Vice-President, Latin America (ALAEITS)',
                'affiliation' => 'Latin American Association for Education and Research in Social Work',
                'bio' => 'Strengthening critical social pedagogy, human rights protection, and regional collaboration across Latin America and the Caribbean.',
            ],
            [
                'name' => 'NACASSW President',
                'photo' => null,
                'role' => 'Vice-President, North America (NACASSW)',
                'affiliation' => 'North American and Caribbean Association of Schools of Social Work',
                'bio' => 'Promoting institutional accreditation alignment, antiracist pedagogy, and scholarly exchange across the USA, Canada, and the Caribbean.',
            ],
        ];

        if ($cmsBoard->isNotEmpty()) {
            $officers = $cmsBoard->filter(fn($item) => ($item->data['section'] ?? 'Executive Officers') === 'Executive Officers');
            $regional = $cmsBoard->filter(fn($item) => ($item->data['section'] ?? '') === 'Regional Representatives');
            $membersAtLarge = $cmsBoard->filter(fn($item) => ($item->data['section'] ?? '') === 'Members-at-Large');
        } else {
            $officers = collect();
            $regional = collect();
            $membersAtLarge = collect();
        }
    @endphp

    <style>
        .bm-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .bm-photo-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 6 / 5;
            background: #eef4fa;
            overflow: hidden;
            border-bottom: 1px solid #e2e8f0;
        }
        .bm-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
        }
        .bm-role-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            background: #e1f2fc;
            color: #0c4c81;
            margin-bottom: 10px;
        }
        .bm-body {
            padding: 22px 24px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .bm-name {
            margin: 0 0 4px;
            font-size: 1.2rem;
            font-weight: 800;
            color: #0e2240;
            line-height: 1.3;
        }
        .bm-affiliation {
            font-size: 0.88rem;
            font-weight: 600;
            color: #058cd9;
            margin-bottom: 12px;
        }
        .bm-bio {
            margin: 0;
            font-size: 0.92rem;
            line-height: 1.62;
            color: #475569;
        }
    </style>

    @include('partials.hero', [
        'img' => 'about-hero.svg',
        'h1' => 'Leadership &',
        'h1b' => 'Executive Board',
        'p' => 'Meet the distinguished international social work educators and leaders guiding the governance, advocacy, and strategic direction of IASSW worldwide.',
        'btns' => [['Executive Officers', '#officers'], ['Regional Representatives', '#regional-reps']],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Board Members'],
        ],
        'badge' => 'Executive Leadership',
        'badgeIcon' => '🏛️',
    ])

    <!-- Executive Officers -->
    <section class="sec" id="officers">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Global Governance',
                'h' => 'Executive Officers',
                'p' => 'Elected by the General Assembly to oversee organisational strategy, international representation, and academic initiatives.',
            ])

            <div class="g g3">
                @if ($cmsBoard->isNotEmpty())
                    @foreach ($officers as $item)
                        @php $d = $item->data ?? []; @endphp
                        <article class="bm-card">
                            @if (!empty($d['photo']))
                                <div class="bm-photo-wrap">
                                    <img src="{{ \App\Models\Content::img($d['photo']) }}" alt="{{ $d['name'] ?? 'Board Member' }}">
                                </div>
                            @endif
                            <div class="bm-body">
                                @if (!empty($d['role']))
                                    <div><span class="bm-role-badge">{{ $d['role'] }}</span></div>
                                @endif
                                <h3 class="bm-name">{{ $d['name'] ?? '' }}</h3>
                                @if (!empty($d['affiliation']))
                                    <div class="bm-affiliation">{{ $d['affiliation'] }}</div>
                                @endif
                                <p class="bm-bio">{{ $d['bio'] ?? '' }}</p>
                            </div>
                        </article>
                    @endforeach
                @else
                    @foreach ($defaultOfficers as $o)
                        <article class="bm-card">
                            <div class="bm-photo-wrap">
                                <img src="{{ asset('images/' . $o['photo']) }}" alt="{{ $o['name'] }}">
                            </div>
                            <div class="bm-body">
                                <div><span class="bm-role-badge">{{ $o['role'] }}</span></div>
                                <h3 class="bm-name">{{ $o['name'] }}</h3>
                                <div class="bm-affiliation">{{ $o['affiliation'] }}</div>
                                <p class="bm-bio">{{ $o['bio'] }}</p>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Regional Representatives -->
    <section class="sec sec--tint" id="regional-reps">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Continental Leadership',
                'h' => 'Regional Representatives &amp; Vice-Presidents',
                'p' => 'Representing Africa (ASSWA), Asia-Pacific (APASWE), Europe (EASSW), Latin America (ALAEITS), and North America (NACASSW) on the IASSW Board.',
            ])

            <div class="g g3">
                @if ($cmsBoard->isNotEmpty() && $regional->isNotEmpty())
                    @foreach ($regional as $item)
                        @php $d = $item->data ?? []; @endphp
                        <article class="bm-card">
                            @if (!empty($d['photo']))
                                <div class="bm-photo-wrap">
                                    <img src="{{ \App\Models\Content::img($d['photo']) }}" alt="{{ $d['name'] ?? 'Regional Representative' }}">
                                </div>
                            @endif
                            <div class="bm-body">
                                @if (!empty($d['role']))
                                    <div><span class="bm-role-badge">{{ $d['role'] }}</span></div>
                                @endif
                                <h3 class="bm-name">{{ $d['name'] ?? '' }}</h3>
                                @if (!empty($d['affiliation']))
                                    <div class="bm-affiliation">{{ $d['affiliation'] }}</div>
                                @endif
                                <p class="bm-bio">{{ $d['bio'] ?? '' }}</p>
                            </div>
                        </article>
                    @endforeach
                @else
                    @foreach ($defaultRegional as $r)
                        <article class="bm-card">
                            @if (!empty($r['photo']))
                                <div class="bm-photo-wrap">
                                    <img src="{{ asset('images/' . $r['photo']) }}" alt="{{ $r['name'] }}">
                                </div>
                            @endif
                            <div class="bm-body">
                                <div><span class="bm-role-badge">{{ $r['role'] }}</span></div>
                                <h3 class="bm-name">{{ $r['name'] }}</h3>
                                <div class="bm-affiliation">{{ $r['affiliation'] }}</div>
                                <p class="bm-bio">{{ $r['bio'] }}</p>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    @if ($membersAtLarge->isNotEmpty())
        <!-- Members-at-Large -->
        <section class="sec" id="members-at-large">
            <div class="wrap">
                @include('partials.head', [
                    'pill' => 'Board Directors',
                    'h' => 'Members-at-Large',
                    'p' => 'Elected global representatives serving on the IASSW Board of Directors.',
                ])

                <div class="g g3">
                    @foreach ($membersAtLarge as $item)
                        @php $d = $item->data ?? []; @endphp
                        <article class="bm-card">
                            @if (!empty($d['photo']))
                                <div class="bm-photo-wrap">
                                    <img src="{{ \App\Models\Content::img($d['photo']) }}" alt="{{ $d['name'] ?? 'Member-at-Large' }}">
                                </div>
                            @endif
                            <div class="bm-body">
                                @if (!empty($d['role']))
                                    <div><span class="bm-role-badge">{{ $d['role'] }}</span></div>
                                @endif
                                <h3 class="bm-name">{{ $d['name'] ?? '' }}</h3>
                                @if (!empty($d['affiliation']))
                                    <div class="bm-affiliation">{{ $d['affiliation'] }}</div>
                                @endif
                                <p class="bm-bio">{{ $d['bio'] ?? '' }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
