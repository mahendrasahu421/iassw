@extends('layouts.master')
@section('title', 'Research & Projects – IASSW AIETS')

@section('content')
    @php
        $areas = [
            [
                'Social Work Education',
                'Curriculum design, field practicum methodologies, accreditation frameworks, and pedagogical innovations adapted to regional contexts.',
            ],
            [
                'Research & Knowledge',
                'Comparative international methodologies, open-access scholarly journals, doctoral training symposia, and South-North academic dialogues.',
            ],
            [
                'International Collaboration',
                'Upholding universal rights charters, climate displacement research, indigenous welfare paradigms, and anti-oppressive practice rubrics.',
            ],
            [
                'Social Justice Advocacy',
                'Upholding universal rights charters, climate displacement research, indigenous welfare paradigms, and anti-oppressive practice rubrics.',
            ],
        ];
    @endphp
    @include('partials.hero', [
        'img' => 'research-projects/IASSW-Research-Projects.svg',
        'h1b' => 'Research & Projects',
        'p' =>
            'Advancing Knowledge. Connecting Communities. Shaping Social Work Education. Explore research initiatives, funded projects and international collaborations supporting social work education, research and practice around the world.',
        'btns' => [['Explore Project', '#projects'], ['Discover IASSW Research', '#intro']],
    ])

    @include('partials.breadcrumb', [
        'items' => [['label' => 'Research & Projects']],
        'badge' => 'Global Research Initiatives',
        'badgeIcon' => '🔬',
    ])

    <section class="sec" id="intro">
        <div class="wrap intro">
            <div><span class="sub-t" style="color:var(--gold)">Institutional Purpose</span>
                <h2>Research for Global Social Work Education</h2>
                <p>At the International Association of Schools of Social Work (IASSW), research serves as an essential
                    foundation for advancing educational quality, ethical pedagogy, and social justice. As an international
                    NGO representing over 500 member institutions and thousands of social work educators worldwide, IASSW
                    champions enquiry that addresses systemic human vulnerabilities. Through competitive small-grant
                    schemes, multilateral research taskforces, and institutional partnerships, IASSW provides platforms for
                    scholarly exchange across regional boundaries. Our collaborative projects support curriculum innovation,
                    indigenous knowledge integration, and evidence-informed policies that empower vulnerable communities.
                </p>
                <div class="chips">
                    <div class="chip">Evidence-informed education</div>
                    <div class="chip">Transnational scholarly solidarity</div>
                </div>
            </div>
            <div class="gov">
                <h3>Scholarly Governance</h3><small>IASSW Research Committee Oversight</small>
                <p>All supported projects undergo rigorous peer review led by the IASSW Research Committee, ensuring ethical
                    human subject standards, equitable cross-continental authorship, and open knowledge dissemination.</p>
                <ul>
                    <li>Small Grants Scheme for cross-regional educator initiatives.</li>
                    <li>Consultative status projects with UN ECOSOC commissions.</li>
                    <li>Decolonising pedagogy toolkits & joint declarations.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="sec sec--tint" id="projects">
        <div class="wrap">
            @include('partials.head', [
                'c' => 'ctr',
                'pill' => 'Category Navigation',
                'h' => 'Explore Our Projects',
                'p' =>
                    'Browse IASSW grants, current initiatives, and international projects conducted in partnership with regional associations and global agencies.',
            ])
            <div class="g g3">
                <article class="card">
                    <div class="media"
                        style="--img:url('{{ asset('images/research-projects/IASSW-Grants-research-projects.svg') }}');height:240px">
                        <span class="tag" style="background:var(--gold)">IASSW GRANTS</span></div>
                    <div class="cb">
                        <h3>IASSW Grants</h3>
                        <p>Discover grant-supported initiatives that contribute to international social work education,
                            research, and collaboration.</p>
                    </div>
                    <div class="foot"><a class="link" href="{{ url('/research-projects/funded-projects') }}">Explore
                            IASSW Grants</a></div>
                </article>
                <article class="card">
                    <div class="media"
                        style="--img:url('{{ asset('images/research-projects/Current-Projects-research-projects.svg') }}');height:240px">
                        <span class="tag" style="background:var(--blue)">ACTIVE INITIATIVES</span></div>
                    <div class="cb">
                        <h3>Current Projects</h3>
                        <p>Explore ongoing research initiatives and collaborative projects actively advancing social work
                            education worldwide.</p>
                    </div>
                    <div class="foot"><a class="link" href="{{ url('/research-projects/current-projects') }}">Explore
                            Current Projects</a></div>
                </article>
                <article class="card">
                    <div class="media"
                        style="--img:url('{{ asset('images/research-projects/IASSW-International-Projects-research-projects.svg') }}');height:240px">
                        <span class="tag" style="background:var(--navy)">GLOBAL COLLABORATION</span></div>
                    <div class="cb">
                        <h3>International Projects</h3>
                        <p>Explore international collaborative research projects relevant to social work education,
                            practice, and policy.</p>
                    </div>
                    <div class="foot"><a class="link" href="{{ url('/research-projects/other-projects') }}">Explore
                            International Projects</a></div>
                </article>
            </div>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Thematic Focus',
                'h' => 'Areas of Research & Collaboration',
                'p' =>
                    'Broad research themes uniting educators, deans, and researchers across our worldwide network.',
            ])
            <div class="g g4">
                @foreach ($areas as $a)
                    <div class="pillar" style="height:auto;min-height:300px">
                        <div class="ico"><svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="8" />
                                <path d="M12 8v8M8 12h8" />
                            </svg></div>
                        <h3>{{ $a[0] }}</h3>
                        <p>{{ $a[1] }}</p>
                        <div class="foot"><span class="link" style="color:var(--navy)">Thematic Domain</span></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($action->isNotEmpty())
        <section class="sec sec--tint">
            <div class="wrap">
                @include('partials.head', [
                    'pill' => 'Category Navigation',
                    'h' => 'Discover Research in Action',
                    'all' => ['View All Funded Projects', route('research-projects.directory', 'funded-projects')],
                ])
                <div class="g g3">
                    @foreach ($action as $slug => $project)
                        <article class="card">
                            <div class="media"
                                style="background:linear-gradient(130deg, {{ $project['colors'] }});height:230px"></div>
                            <div class="cb">
                                <div class="prog"><span>{{ $project['cycle'] }}</span><b>{{ $project['status'] }}</b>
                                </div>
                                <h3>{{ $project['title'] }}</h3>
                                <p>{{ $project['summary'] }}</p>
                            </div>
                            <div class="foot"><a class="link"
                                    href="{{ route('research-projects.directory', ['funded-projects', $slug]) }}">Read
                                    More</a></div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.band', [
        'small' => 'Connect & Engage',
        'h' => 'Explore Research. Inspire Change.',
        'p' => 'Discover initiatives and collaborations that contribute to the future of social work education.',
        'btns' => [
            ['IASSW Grants →', url('/research-projects/funded-projects')],
            ['Current Projects →', url('/research-projects/current-projects')],
        ],
    ])
@endsection
