@extends('layouts.master')
@section('title', 'About IASSW – IASSW AIETS')

@section('content')
    @php
        $heroFrames = [];
        foreach (['about-hero.png'] as $image) {
            $heroFrames[] = [
                'media_type' => 'image',
                'image_url' => asset('images/' . $image),
                'title' => 'About IASSW',
                'subtitle' => 'Connecting social work educators and advancing social work education worldwide.',
                'primary_btn_text' => 'Discover Who We Are',
                'primary_btn_url' => '/about/who-we-are',
                'secondary_btn_text' => 'Explore Our History',
                'secondary_btn_url' => '/about/history',
            ];
        }
    @endphp
    @include('partials.hero-slider', ['heroId' => 'aboutHero', 'heroFrames' => $heroFrames])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us'],
        ],
        'badge' => 'Global Academic Voice Since 1928',
        'badgeIcon' => '🏛️',
    ])

    {{-- ============ SECTION 2: WHO WE ARE (ABOUT US FIGMA UI) ============ --}}
    <section class="sec about-who-sec" id="who">
        <div class="wrap">
            <div class="about-who-grid">
                <div class="about-who-content">
                    <span class="about-who-pill">Who We Are</span>
                    <h2 class="about-who-title">The International Association of Schools of Social Work (IASSW)</h2>
                    <p class="about-who-desc">
                        The International Association of Schools of Social Work (IASSW) is the worldwide association of
                        schools of social work, tertiary-level social work educational programmes, and social work
                        educators.
                    </p>
                    <p class="about-who-desc about-who-desc--last">
                        IASSW promotes the development of social work education throughout the world, develops standards
                        for social work education, encourages international exchange, and provides a global voice for
                        social work educators.
                    </p>
                    <a class="about-who-btn" href="{{ url('/about/who-we-are') }}">Discover Who We Are</a>
                </div>

                <div class="about-who-card">
                    <div class="about-who-card__media">
                        <img src="{{ asset('images/about-standards.svg') }}"
                             alt="IASSW AIETS – Global Academic Standards"
                             loading="lazy">
                    </div>
                    <div class="about-who-card__footer">
                        <h3>Global Academic Standards</h3>
                        <p>Supporting accredited social work schools across all five global regions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $history = \App\Models\Content::rows('history', 3) ?: [
            [
                '1928',
                'First International Conference',
                'Tracing roots to Paris in 1928, establishing the international committee for schools of social work.',
                'history-1.svg',
            ],
            [
                'Post-WWII',
                'Reconstitution & UN Status',
                'Reconstituted to rebuild welfare systems globally and achieve official consultative status with the UN.',
                'history-2.svg',
            ],
            [
                'Present Day',
                'Global Accreditation & Standards',
                'Uniting hundreds of university schools worldwide with robust global educational standards and ethics.',
                'history-3.svg',
            ],
        ];
        $presRecords = \App\Models\Content::where('type', 'president')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->limit(3)
            ->get();
        $gov = \App\Models\Content::rows('governance', 3) ?: [
            [
                'Supreme Body',
                'General Assembly',
                'Comprises all members, meeting during World Conferences to vote on policies and elect officers.',
                'var(--blue)',
            ],
            [
                'Policy & Oversight',
                'Board of Directors',
                'Governs the association between assemblies, featuring regional representatives from all 5 global zones.',
                'var(--blue)',
            ],
            [
                'Executive Officers',
                'Executive Committee',
                'Includes President, Vice-President, Treasurer, and Secretary managing operational execution.',
                'var(--blue)',
            ],
        ];
    @endphp

    <section class="sec sec--tint" id="history">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Journey Since 1928',
                'h' => 'Our History & Heritage',
                'all' => ['Explore all Our History', url('/about/history')],
            ])
            <div class="g g3">
                @foreach ($history as $x)
                    <article class="card">
                        <div class="media" style="--img:url('{{ \App\Models\Content::img($x[3] ?? 'history-1.svg') }}')"></div>
                        <div class="cb"><span class="date">{{ $x[0] }}</span>
                            <h3>{{ $x[1] }}</h3>
                            <p>{{ strip_tags($x[2]) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec" id="presidents">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Leadership History',
                'h' => 'IASSW Presidents',
                'all' => ['View All Presidents', url('/about/presidents')],
            ])
            <div class="g g3">
                @foreach ($presRecords as $i => $rec)
                    @php
                        $pd = $rec->data ?? [];
                        $pImg = \App\Models\Content::img($pd['image'] ?? 'president-1.svg');
                        $isCurr = !empty($pd['is_current']) || $i === 0;
                    @endphp
                    <article class="card pres">
                        <div class="media" style="--img:url('{{ $pImg }}')">
                            @if ($isCurr && !empty($pd['tag']))
                                <span class="tag" style="background:var(--gold)">{{ $pd['tag'] }}</span>
                            @elseif ($i === 0)
                                <span class="tag" style="background:var(--gold)">Current President</span>
                            @endif
                        </div>
                        <div class="cb">
                            <h3>{{ $pd['name'] ?? '' }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($pd['text'] ?? ''), 120) }}</p>
                        </div>
                        <div class="foot">
                            <span class="date">{{ $pd['term'] ?? '' }}</span>
                            <a class="mini" href="{{ url('/about/presidents') }}">View Bio</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec sec--tint" id="governance">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Constitutional Structure',
                'h' => 'IASSW Governance',
                'all' => ['Explore Governance', url('/about/governance')],
            ])
            <div class="g g3">
                @foreach ($gov as $x)
                    <article class="card">
                        <div class="cb"><span class="tag"
                                style="background:{{ $x[3] }}">{{ $x[0] }}</span>
                            <h3>{{ $x[1] }}</h3>
                            <p>{{ $x[2] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec" id="secretariat">
        <div class="wrap split">
            <div>
                <span class="pill">Administration Office</span>
                <h2>IASSW Secretariat</h2>
                <p>The IASSW Secretariat coordinates international operations, institutional memberships, board meetings,
                    and global communications.</p>
                <div class="ct">✉ Official Email: secretariat@iassw-aiets.org</div>
                <div class="ct">🌐 Official Website: www.iassw-aiets.org</div><br>
                <a class="cta cta-o" href="{{ url('/about/secretariat') }}">Contact Secretariat &rarr;</a>
            </div>
            <div class="photo" style="--img:url('{{ asset('images/headquater.svg') }}')"><b>Global Academic
                    Standards<small>Supporting accredited social work schools across all five global regions.</small></b>
            </div>
        </div>
    </section>
    <section class="sec sec--committees" id="committees">
        <div class="wrap">
            <div class="sh">
                <div>
                    <span class="pill">Collaborative Networks</span>
                    <h2>Committees, Taskforces &amp; Special Interest Groups</h2>
                </div>
                <a class="btn-explore-group" href="{{ url('/sigs') }}">Explore All Group &rarr;</a>
            </div>

            @php
                $committees = [
                    [
                        'tag' => 'Education',
                        'img' => 'history-1.svg',
                        'title' => 'Education Committee',
                        'desc' =>
                            'Focuses on global standards, curriculum guidelines, and innovative pedagogical approaches in social work education.',
                        'link' => 'Explore Committee',
                        'url' => url('/about/committees'),
                    ],
                    [
                        'tag' => 'Education',
                        'img' => 'history-1.svg',
                        'title' => 'Research & Publications',
                        'desc' =>
                            'Promotes international research collaboration and oversees academic journals supported by IASSW.',
                        'link' => 'Explore Publications',
                        'url' => url('/research-projects'),
                    ],
                    [
                        'tag' => 'Education',
                        'img' => 'history-1.svg',
                        'title' => 'Special Interest Groups (SIGs)',
                        'desc' =>
                            'Member-led groups focusing on specialised themes such as ageing, mental health, and child welfare.',
                        'link' => 'Explore SIGs',
                        'url' => url('/sigs'),
                    ],
                ];
            @endphp
            <div class="g g3">
                @foreach ($committees as $committee)
                    <article class="card committee-card">
                        <div class="media" style="--img:url('{{ asset('images/' . $committee['img']) }}')">
                            <span class="tag tag--edu">{{ $committee['tag'] }}</span>
                        </div>
                        <div class="cb">
                            <h3>{{ $committee['title'] }}</h3>
                            <p>{{ $committee['desc'] }}</p>
                        </div>
                        <div class="foot">
                            <a class="link" href="{{ $committee['url'] }}">{{ $committee['link'] }} &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec sec--representation" id="representation">
        <div class="wrap">
            <div class="sh">
                <div>
                    <span class="pill">International Presence</span>
                    <h2>Global Representation and United Nations Partnerships</h2>
                </div>
                <a class="btn-explore-group" href="{{ url('/about/representation') }}">Explore Global Representation &rarr;</a>
            </div>
            @php
                $regions = [
                    [
                        'name' => 'Africa',
                        'desc' =>
                            'Supporting educational development and professional standards across African universities.',
                        'is_un' => false,
                    ],
                    [
                        'name' => 'Asia-Pacific',
                        'desc' => 'Fostering academic exchange, regional conferences, and curriculum innovation.',
                        'is_un' => false,
                    ],
                    [
                        'name' => 'Europe',
                        'desc' => 'Collaborating through EASSW on Bologna process alignment and research.',
                        'is_un' => false,
                    ],
                    [
                        'name' => 'Latin America',
                        'desc' => 'Advancing critical social work education and participatory community practice.',
                        'is_un' => false,
                    ],
                    [
                        'name' => 'North America',
                        'desc' => 'Connecting schools in Canada and the USA with global educational networks.',
                        'is_un' => false,
                    ],
                    [
                        'name' => 'United Nations Status',
                        'desc' => 'IASSW maintains official consultative status with the United Nations globally.',
                        'tag' => 'UN Representation',
                        'is_un' => true,
                    ],
                ];
            @endphp
            <div class="rep-grid">
                @foreach ($regions as $region)
                    <div class="rep-card {{ $region['is_un'] ? 'rep-card--un' : '' }}">
                        @if ($region['is_un'] && !empty($region['tag']))
                            <span class="rep-card__tag">{{ $region['tag'] }}</span>
                        @endif
                        <div class="rep-card__header">
                            @if ($region['is_un'])
                                <img class="rep-card__icon" src="{{ asset('images/us-flag-round.svg') }}" alt="UN Status"
                                    width="20" height="20">
                            @else
                                <img class="rep-card__icon" src="{{ asset('images/globe-icon.svg') }}"
                                    alt="{{ $region['name'] }}" width="20" height="20">
                            @endif
                            <h3 class="rep-card__title">{{ $region['name'] }}</h3>
                        </div>
                        <p class="rep-card__desc">{{ $region['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ STATEMENTS & POLICY POSITIONS ============ -->
    <section class="sec sec--statements" id="statements">
        <div class="wrap">
            <div class="sh">
                <div>
                    <span class="pill">Official Resources</span>
                    <h2>Statements &amp; Policy Positions</h2>
                </div>
                <a class="btn-explore-group" href="{{ url('/about/statements') }}">View Statements &amp; Positions &rarr;</a>
            </div>
            @php
                $statements = [
                    [
                        'tag' => 'Educational Standard',
                        'title' => 'Global Standards for Social Work Education and Training',
                        'desc' => 'Defines international benchmarks for curriculum design and field practicum quality.',
                        'link' => url('/resources'),
                    ],
                    [
                        'tag' => 'Ethical Principles',
                        'title' => 'Global Social Work Statement of Ethical Principles',
                        'desc' => 'Outlines core ethical commitments to human rights and professional integrity.',
                        'link' => url('/resources'),
                    ],
                ];
            @endphp
            <div class="stmt-list">
                @foreach ($statements as $stmt)
                    <div class="stmt-card">
                        <div class="stmt-card__content">
                            <span class="stmt-tag">{{ $stmt['tag'] }}</span>
                            <h3 class="stmt-card__title">{{ $stmt['title'] }}</h3>
                            <p class="stmt-card__desc">{{ $stmt['desc'] }}</p>
                        </div>
                        <a href="{{ $stmt['link'] }}" class="btn-statement">Read Statement</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ TOGETHER, ADVANCING SOCIAL WORK EDUCATION BANNER ============ -->
    <section class="about-banner">
        <div class="wrap about-banner__wrap">
            <h2 class="about-banner__title">Together, Advancing Social Work Education</h2>
            <p class="about-banner__desc">Discover how IASSW connects social work educators, advances knowledge and supports
                a more just and equitable world.</p>
            <div class="about-banner__actions">
                <a href="{{ url('/about') }}" class="btn-banner-gold">Explore IASSW &rarr;</a>
                <a href="{{ url('/members') }}" class="btn-banner-light">Become a Member &rarr;</a>
            </div>
        </div>
    </section>
@endsection
