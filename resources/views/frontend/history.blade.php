@extends('layouts.master')
@section('title', 'Our History & Founding – IASSW AIETS')
@section('meta_description', 'Founded in 1928, the International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators that promotes excellence in social work education, research and scholarship, and fosters collaboration across regions.')

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'Our_History_Founding_Aboutus.svg',
        'h1b' => 'Our History & Founding',
        'p' => 'Founded in 1928, the International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators that promotes excellence in social work education, research and scholarship, and fosters collaboration across regions.',
        'btns' => [['Chronological Milestones', '#timeline'], ['Archival Gallery', '#gallery'], ['Presidents & Leadership', '#presidents-leadership']],
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Our History'],
        ],
        'badge' => 'Living Archival Heritage',
        'badgeIcon' => '📜',
    ])

    {{-- ================= 2. ROOTS OF GLOBAL SOLIDARITY (FIGMA FRAME 99) ================= --}}
    <section class="about-intro-section" id="roots">
        <div class="container about-intro-grid">
            <div>
                <span class="about-intro-badge">Roots of Global Solidarity</span>
                <h2 class="about-intro-title">From Paris 1928 to a Global Organisation</h2>
                <p class="about-intro-lead">
                    Founded in 1928, the International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators that promotes excellence in social work education, research and scholarship, and fosters collaboration across regions.
                </p>
                <p style="color: #64748b; font-size: 15px; line-height: 1.7; margin-bottom: 24px;">
                    The IASSW was founded in Paris, France, in 1928 at the First International Conference of Social Work, initially as the International Committee of Schools of Social Work (ICSSW). Having represented the interests of social work education and the values of the profession globally for almost 100 years, IASSW now spans all five regions: Africa, Asia-Pacific, Europe, Latin America, and North America and the Caribbean.
                </p>

                <blockquote class="about-intro-quote">
                    "The archives of the IASSW are held at the Social Welfare History Archive at the University of Minnesota, Minneapolis in the U.S.A."
                    <span class="about-intro-quote-author">Social Welfare History Archive — University of Minnesota</span>
                </blockquote>
            </div>

            <div class="about-stats-pills">
                <div class="about-stat-box">
                    <div class="about-stat-number">1928</div>
                    <div class="about-stat-label">Founded in Paris</div>
                </div>
                <div class="about-stat-box">
                    <div class="about-stat-number">1947</div>
                    <div class="about-stat-label">UN ECOSOC Consultative Status</div>
                </div>
                <div class="about-stat-box">
                    <div class="about-stat-number">404</div>
                    <div class="about-stat-label">Members (June 2026)</div>
                </div>
                <div class="about-stat-box">
                    <div class="about-stat-number">258</div>
                    <div class="about-stat-label">Member Schools Across 5 Regions</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 3. VERIFIED HISTORICAL MILESTONES (FIGMA FRAME 1221:5490) ================= --}}
    <section class="milestones-section" id="timeline">
        <div class="container">
            {{-- Centered Header --}}
            <div class="milestones-header">
                <span class="milestones-badge">Chronological Evolution</span>
                <h2 class="milestones-title">Our Historical Journey</h2>
                <p class="milestones-subtitle">Explore the foundational eras, policies, programmes, and advocacy that shaped IASSW’s global institutional footprint.</p>
            </div>

            {{-- 2-Column Continuous Timeline --}}
            <div class="milestones-timeline">

                {{-- Milestone 1: Founding and the Early Years --}}
                <div class="milestone-row">
                    <div class="milestone-year">1928 – 1939</div>
                    <div class="milestone-marker"></div>
                    <div class="milestone-card">
                        <span class="milestone-card-year-mobile">1928 – 1939</span>
                        <h3 class="milestone-card-title">Founding and the Early Years</h3>
                        <p class="milestone-card-desc">
                            The International Association of Schools of Social Work (IASSW) is a global organisation of schools of social work and educators. It has represented the interests of social work education and the values of the profession globally for almost 100 years. IASSW was initiated at the first International Conference of Social Work, held in Paris in 1928. This landmark gathering, attended by over 2,400 delegates from 42 countries, also resulted in the establishment of two partner organisations, the International Council on Social Welfare (ICSW) and the International Federation of Social Workers (IFSW). In 1929, the first president, Alice Salomon, led an organisational meeting in Berlin; at this early meeting, seven European countries along with the International Labour Organization (ILO) were represented. Participants agreed that the organisation’s purpose was to encourage the exchange of ideas and information, document social work education, and organise international conferences and seminars. These remain among its key purposes.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            The leadership group soon expanded to include North Americans; 46 schools from 10 countries agreed to be founding members. By 1939, there were 75 members in 18 countries. Accomplishments during the 1930s included participation in two international congresses (1932 in Frankfurt and 1936 in London) and an important collaboration with the ILO to establish a documentation centre on social work education.
                        </p>
                        <span class="milestone-tag">Founding President: Alice Salomon</span>
                    </div>
                </div>

                {{-- Milestone 2: The War Years and Postwar Recovery --}}
                <div class="milestone-row">
                    <div class="milestone-year">1939 – 1950</div>
                    <div class="milestone-marker"></div>
                    <div class="milestone-card">
                        <span class="milestone-card-year-mobile">1939 – 1950</span>
                        <h3 class="milestone-card-title">The War Years and Postwar Recovery</h3>
                        <p class="milestone-card-desc">
                            Progress was severely interrupted by World War II. Member schools in Germany withdrew after the IASSW leadership repeatedly rejected calls for the resignation of Alice Salomon over her partly Jewish heritage (and, no doubt, her advocacy for pacifism and gender equality). The outbreak of war led to the cancellation of plans for a 1940 conference and disrupted most international communications. Salomon, still president, was expelled from Germany and lived in exile in the United States. Many schools in Europe were destroyed, and social workers were engaged in rebuilding in the late 1940s.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            By 1946, the association’s secretary began to reach out to former leaders to revive the organisation. A major accomplishment was the granting of consultative status as an NGO with the United Nations Economic and Social Council (ECOSOC) in 1947. To this day, IASSW retains its consultative status and has the distinction of being among the first NGOs accredited by ECOSOC. After a modest gathering in 1948 in the U.S., the first true postwar conference was held in Paris in 1950 under the second president, René Sand of Belgium.
                        </p>
                        <span class="milestone-tag">1947 UN ECOSOC Consultative Status &bull; René Sand</span>
                    </div>
                </div>

                {{-- Milestone 3: An Increasingly Global Organisation --}}
                <div class="milestone-row">
                    <div class="milestone-year">1950s – 2026</div>
                    <div class="milestone-marker"></div>
                    <div class="milestone-card">
                        <span class="milestone-card-year-mobile">1950s – 2026</span>
                        <h3 class="milestone-card-title">An Increasingly Global Organisation</h3>
                        <p class="milestone-card-desc">
                            In the 1950s, 1960s, and 1970s, IASSW moved beyond its European and North American roots. The 1956 Board included members from Australia, Guatemala, India, and Japan. By 1966, there were member schools in 46 countries and World Conferences had been held in Asia and Latin America. The first conference in Africa was held in Nairobi in 1974. With the growth in the number of newly independent nations came recognition of the role of social work in the development and initiation of new social work training programmes in Africa, Asia, and the Caribbean.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            The move to expand around the globe has continued. Following the end of the Cold War, new member schools emerged in Eastern Europe and Russia, in many cases assisted by IASSW through training seminars. This was followed by the re-establishment of social work education in China. By June 2026, IASSW membership totalled 404 across all membership categories, including 258 member schools from all five regions: Africa, Asia-Pacific, Europe, Latin America, and North America and the Caribbean. These successive developments underscore the relevance of social work education in addressing social issues faced by all countries and the enduring value of international collaboration.
                        </p>
                        <span class="milestone-tag">June 2026: 404 Members &bull; 258 Schools &bull; 5 Regions</span>
                    </div>
                </div>

                {{-- Milestone 4: Policies and Programmes --}}
                <div class="milestone-row">
                    <div class="milestone-year">1950 – Present</div>
                    <div class="milestone-marker"></div>
                    <div class="milestone-card">
                        <span class="milestone-card-year-mobile">1950 – Present</span>
                        <h3 class="milestone-card-title">Policies and Programmes</h3>
                        <p class="milestone-card-desc">
                            IASSW, in collaboration with the International Federation of Social Work (IFSW), has adopted a revised Global Definition of Social Work, the Global Social Work Statement of Ethical Principles, and the Global Standards for Social Work Education and Training. In 2012, with both IFSW and the International Council for Social Welfare (ICSW), IASSW committed to the Global Agenda for Social Work and Social Development, a statement of policy priorities and an agenda for action globally and locally. This document guides the work of the association’s representatives with the United Nations in New York and Geneva.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            IASSW fulfils its educational mission through a number of programmes. A biennial conference to share new research and practice has been held regularly since 1950. The journal <em>International Social Work</em>, co-sponsored by IASSW, ICSW and IFSW and published by SAGE, was first published in 1958 and continues to disseminate global research. IASSW collaborates with SpringerBriefs on the <em>Advancing Social Work Series</em>, which brings together international scholarship on social work practice, policy, research and education. IASSW also provides a platform for diverse international perspectives on contemporary issues in social work education, research and practice through <em>Social Dialogue</em>, a free online magazine.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            Advances in digital technology have created new opportunities for IASSW to connect the global social work education community through webinars and shared events, including World Social Work Day activities across regions and countries. Through grants and jointly funded initiatives with regional partners, IASSW creates opportunities for schools and educators across borders to collaborate on innovative projects that strengthen social work education, research, policy and practice and respond to shared global challenges.
                        </p>
                        <span class="milestone-tag">Global Standards &bull; Publications &bull; International Grants</span>
                    </div>
                </div>

                {{-- Milestone 5: Advocacy --}}
                <div class="milestone-row">
                    <div class="milestone-year">1947 – Present</div>
                    <div class="milestone-marker"></div>
                    <div class="milestone-card">
                        <span class="milestone-card-year-mobile">1947 – Present</span>
                        <h3 class="milestone-card-title">Advocacy</h3>
                        <p class="milestone-card-desc">
                            IASSW is committed to advocacy for human rights, equity, diversity, and inclusion. A key vehicle for this advocacy is the team of representatives at the United Nations Headquarters in New York, which has consistently participated in UN and NGO meetings since 1947. IASSW is also represented at the UN in Geneva and works closely with ICSW and IFSW in both UN settings to strengthen the collective voice of social work. Through its <a href="{{ url('/about/committees') }}" style="color:#0284c7; font-weight:600; text-decoration:underline;">Human Rights, Social Justice and Global Solidarity Committee</a>, IASSW combines advocacy with education to advance human rights, social justice and global solidarity. As IASSW continues to evolve, representing social work education in international bodies, promoting quality education, and strengthening international collaboration remain its enduring goals.
                        </p>
                        <p class="milestone-card-desc" style="margin-top: 10px;">
                            <em>The archives of the IASSW are held at the Social Welfare History Archive at the University of Minnesota, Minneapolis in the U.S.A.</em>
                        </p>
                        <span class="milestone-tag">UN New York &amp; Geneva &bull; Human Rights &amp; Solidarity</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ================= 4. ARCHIVAL GALLERY (FIGMA FRAME 1221:5390) ================= --}}
    <section class="archival-gallery-sec" id="gallery">
        <div class="container">
            <div class="sh ctr">
                <div>
                    <span class="pill">Visual Heritage</span>
                    <h2>Archival Gallery</h2>
                    <p>Click any vintage photograph to inspect archival details and provenance.</p>
                </div>
            </div>

            @php
                $archivalItems = [
                    [
                        'img' => 'history-1.svg',
                        'badge' => 'Paris 1928 • Founding Assembly',
                        'title' => 'First International Conference of Social Work',
                        'desc' => 'The historic gathering in Paris that united social work educators to establish the International Committee of Schools of Social Work under Dr Alice Salomon.',
                        'url' => url('/resources')
                    ],
                    [
                        'img' => 'history-2.svg',
                        'badge' => 'Lake Success, NY • UN ECOSOC 1947',
                        'title' => 'United Nations Consultative Status Ratification',
                        'desc' => 'Official accord granting consultative status to IASSW at the UN Economic and Social Council in 1947.',
                        'url' => url('/resources')
                    ],
                    [
                        'img' => 'history-3.svg',
                        'badge' => 'International Congress • Standard Setting',
                        'title' => 'Global Curriculum & Practicum Congresses',
                        'desc' => 'Presidents and deans conferring on curriculum benchmarking, Global Standards, and field instruction ethics.',
                        'url' => url('/resources')
                    ]
                ];
            @endphp

            <div class="archival-gallery-grid">
                @foreach($archivalItems as $item)
                    <article class="archival-card">
                        <div class="archival-card-media" style="background-image: url('{{ asset('images/' . $item['img']) }}');">
                            <span class="archival-card-badge">{{ $item['badge'] }}</span>
                        </div>
                        <div class="archival-card-body">
                            <h3 class="archival-card-title">{{ $item['title'] }}</h3>
                            <p class="archival-card-desc">{{ $item['desc'] }}</p>
                            <a href="{{ $item['url'] }}" class="archival-card-link">
                                Inspect Archival Document &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 5. PRESIDENTS & GOVERNANCE (FIGMA FRAME 1221:5558) ================= --}}
    @if (isset($featuredPresidents) && $featuredPresidents->isNotEmpty())
        <section class="history-presidents-sec" id="presidents-leadership">
            <div class="container">
                <div class="sh">
                    <div>
                        <span class="pill">Institutional Leadership</span>
                        <h2>Presidents &amp; Governance</h2>
                        <p>IASSW has been guided by distinguished presidents across almost 100 years of leadership.</p>
                    </div>
                    <a class="vall" href="{{ url('/about/presidents') }}">View All Presidents &rarr;</a>
                </div>

                <div class="history-presidents-grid">
                    @foreach ($featuredPresidents as $pres)
                        @php
                            $d = $pres->data ?? [];
                            $pName = $d['name'] ?? 'Distinguished President';
                            $rawTerm = trim(str_replace([' - ', ' – '], '–', (string) ($d['term'] ?? '')));
                            $pRole = $rawTerm !== ''
                                ? (stripos($rawTerm, 'President') !== false ? $rawTerm : 'President (' . $rawTerm . ')')
                                : (!empty($d['is_current']) ? 'Current President' : 'Past President');
                            $rawCountry = trim((string) ($d['country'] ?? ''));
                            $pCountry = str_contains($rawCountry, '•')
                                ? trim((string) \Illuminate\Support\Str::afterLast($rawCountry, '•'))
                                : $rawCountry;
                            $pImg = \App\Models\Content::img(!empty($d['image']) ? $d['image'] : 'president-1.svg');
                            $pTag = trim((string) ($d['tag'] ?? ''));
                            $pResUrl = !empty($d['resource_url']) ? url($d['resource_url']) : url('/about/presidents');
                            $pBioUrl = !empty($d['is_current'])
                                ? url('/about/presidents')
                                : url('/about/presidents') . '?bio=' . $pres->id;
                        @endphp
                        <article class="history-pres-card">
                            <div class="history-pres-card-media" style="background-image: url('{{ $pImg }}');">
                                @if ($pTag !== '')
                                    <span class="history-pres-card-tag">{{ $pTag }}</span>
                                @endif
                            </div>
                            <div class="history-pres-card-body">
                                <h3 class="history-pres-card-name">{{ $pName }}</h3>
                                <div class="history-pres-card-role">{{ $pRole }}</div>
                                @if ($pCountry !== '')
                                    <div class="history-pres-card-country">📍 {{ $pCountry }}</div>
                                @endif

                                <div class="history-pres-card-actions">
                                    <a href="{{ $pResUrl }}" class="btn-pres-outline">View Resource</a>
                                    <a href="{{ $pBioUrl }}" class="btn-pres-solid">See Bio</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 6. JOIN OUR GLOBAL NETWORK BANNER (FIGMA FRAME 1221:5481) ================= --}}
    @include('partials.network-banner')

@endsection
