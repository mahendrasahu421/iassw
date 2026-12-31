@extends('layouts.master')
@section('title', 'IASSW Regions – IASSW AIETS')

@section('content')
    @php
        $cmsRegions = \App\Models\Content::where('type', 'region')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $defaultRegions = array_values(config('regions'));

        if ($cmsRegions->isNotEmpty()) {
            $regions = $cmsRegions->values()->map(function ($rec, $idx) use ($defaultRegions) {
                $d = $rec->data ?? [];
                $fallback = collect($defaultRegions)->firstWhere('abbr', $d['abbr'] ?? '') ?? $defaultRegions[$idx] ?? $defaultRegions[0];
                $rawTitle = $d['title'] ?? $fallback['title'];
                if (preg_match('/^(.+?)\s*[—–-]\s*([A-Z0-9]+)$/', trim($rawTitle), $m)) {
                    $rawTitle = trim($m[1]) . ' (' . trim($m[2]) . ')';
                }
                return [
                    'code' => $d['code'] ?? $fallback['code'],
                    'abbr' => $d['abbr'] ?? $fallback['abbr'],
                    'title' => $rawTitle,
                    'subtitle' => $d['subtitle'] ?? $fallback['subtitle'],
                    'text' => trim(html_entity_decode(strip_tags((string) ($d['text'] ?? $fallback['text'])), ENT_QUOTES, 'UTF-8')),
                    'badge' => $d['badge'] ?? 'Active Network',
                    'link' => $d['link'] ?? $fallback['link'],
                    'page_url' => !empty($d['page_url']) ? url($d['page_url']) : url($fallback['page_url']),
                    'image' => !empty($d['image']) ? \App\Models\Content::img($d['image']) : asset('images/' . $fallback['image']),
                    'logo' => !empty($d['logo']) ? \App\Models\Content::img($d['logo']) : null,
                    'president_name' => $d['president_name'] ?? $fallback['president_name'],
                    'president_affiliation' => $d['president_affiliation'] ?? $fallback['president_affiliation'],
                    'president_photo' => !empty($d['president_photo']) ? \App\Models\Content::img($d['president_photo']) : (!empty($fallback['president_photo']) ? asset('images/' . $fallback['president_photo']) : null),
                    'website_url' => $d['website_url'] ?? $fallback['website_url'],
                ];
            })->all();
        } else {
            $regions = array_map(function ($r) {
                $r['page_url'] = url($r['page_url']);
                $r['image'] = asset('images/' . $r['image']);
                $r['badge'] = 'Active Network';
                $r['president_photo'] = !empty($r['president_photo']) ? asset('images/' . $r['president_photo']) : null;
                return $r;
            }, $defaultRegions);
        }

        $cmsPillars = \App\Models\Content::where('type', 'region_pillar')->where('published', true)->orderBy('sort')->get();
        $pillarIcons = [
            '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
            '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>',
            '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            '<path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L5 7z"/><path d="M19 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L19 7z"/><path d="M8 21h8"/>',
        ];
        if ($cmsPillars->isNotEmpty()) {
            $pillars = $cmsPillars->values()->map(fn($p) => [
                $p->data['title'] ?? '',
                trim(html_entity_decode(strip_tags((string) ($p->data['text'] ?? '')), ENT_QUOTES, 'UTF-8')),
            ])->all();
        } else {
            $pillars = [
                ['Education & Capacity', 'Enhancing curriculum development and training educators through pedagogical workshops and faculty exchanges.'],
                ['Research & Knowledge', 'Coordinating cross-regional research initiatives, publishing peer-reviewed insights, and documenting best practices.'],
                ['Regional Collaboration', 'Connecting institutions across borders through biennial congresses, student fellowships, and collaborative grants.'],
                ['Social Justice Advocacy', 'Advancing global human rights, environmental justice, and anti-oppressive social work policy before UN agencies.'],
            ];
        }

        $cmsNews = \App\Models\Content::where('type', 'regional_news')->where('published', true)->orderBy('sort')->take(3)->get();
        if ($cmsNews->isNotEmpty()) {
            $news = $cmsNews->values()->map(function ($n, $i) {
                $nd = $n->data ?? [];
                $rawDate = trim((string) ($nd['date'] ?? ''));
                $ts = $rawDate !== '' ? strtotime($rawDate) : false;
                $fmtDate = $ts ? date('d/m/y', $ts) : $rawDate;
                return [
                    $nd['tag'] ?? 'REGIONAL',
                    $fmtDate,
                    $nd['title'] ?? '',
                    trim(html_entity_decode(strip_tags((string) ($nd['text'] ?? '')), ENT_QUOTES, 'UTF-8')),
                    !empty($nd['image']) ? \App\Models\Content::img($nd['image']) : asset('images/regional-news-' . (($i % 3) + 1) . '.svg'),
                ];
            })->all();
        } else {
            $news = [
                ['AFRICA', '14/10/26', 'ASSWA Announces Biennial Pan-African Curriculum Harmonisation Workshop', 'Deans and educators from 18 nations convened in Nairobi to establish unified regional standards for clinical field placement.', asset('images/regional-news-1.svg')],
                ['EUROPE', '28/11/26', 'EASSW Releases Policy Guidance on Climate Migration Pedagogies', 'New academic guidelines provide European universities with integrated frameworks for preparing social workers in environmental resettlement contexts.', asset('images/regional-news-2.svg')],
                ['ASIA-PACIFIC', '12/09/26', 'APASWE Concludes Joint International Research Consortium in Manila', 'Over 240 delegates participated in multi-country panel discussions focusing on post-disaster community resiliency and indigenous knowledge.', asset('images/regional-news-3.svg')],
            ];
        }
    @endphp

    <style>
        .rhub-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 26px;
            align-items: stretch;
        }
        .rhub-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .rhub-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 42px rgba(12, 76, 129, 0.14);
            border-color: #93c5fd;
        }
        .rhub-media {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 210px;
            padding: 50px 28px 24px;
            overflow: hidden;
            background: linear-gradient(145deg, #f8fbff 0%, #eef5fc 100%);
            border-bottom: 1px solid #e2e8f0;
            text-decoration: none;
        }
        .rhub-media img {
            max-width: 100%;
            max-height: 128px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.3s ease;
        }
        .rhub-card:hover .rhub-media img {
            transform: scale(1.05);
        }
        .rhub-code {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 4px 11px;
            border-radius: 999px;
            background: #0c4c81;
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .rhub-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            padding: 4px 11px;
            border-radius: 999px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 10.5px;
            font-weight: 800;
        }
        .rhub-body {
            padding: 20px 22px 22px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .rhub-title {
            margin: 0 0 4px;
            font-size: 19px;
            font-weight: 800;
            color: #0e2240;
            line-height: 1.26;
        }
        .rhub-title a { color: inherit; text-decoration: none; }
        .rhub-title a:hover { color: #0c4c81; }
        .rhub-sub {
            font-size: 12.8px;
            font-weight: 700;
            color: #0284c7;
            margin-bottom: 10px;
            line-height: 1.38;
        }
        .rhub-desc {
            margin: 0 0 18px;
            font-size: 13.8px;
            line-height: 1.66;
            color: #475569;
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }
        .rhub-pres {
            display: flex;
            align-items: center;
            gap: 16px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e6f2fc 100%);
            border: 1px solid #cce3f6;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 18px;
        }
        .rhub-pres img {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center top;
            border: 3px solid #fff;
            box-shadow: 0 6px 16px rgba(12, 76, 129, 0.18);
            flex-shrink: 0;
        }
        .rhub-pres-role {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #0369a1;
            margin-bottom: 3px;
        }
        .rhub-pres-name {
            font-size: 15px;
            font-weight: 800;
            color: #0e2240;
            line-height: 1.28;
            margin-bottom: 4px;
        }
        .rhub-pres-affil {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.42;
        }
        .rhub-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid #eef2f6;
            margin-top: auto;
        }
        .rhub-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #0c4c81;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.16s ease;
        }
        .rhub-btn:hover { background: #093b66; color: #fff; }
        .rhub-ext {
            font-size: 12.5px;
            font-weight: 700;
            color: #0284c7;
            text-decoration: none;
        }
        .rhub-ext:hover { text-decoration: underline; }

        /* Upgraded KPI cards */
        .rhub-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }
        .rhub-kpi {
            background: linear-gradient(155deg, #0b2350 0%, #0c4c81 100%);
            color: #fff;
            border-radius: 16px;
            padding: 26px 22px;
            box-shadow: 0 12px 28px rgba(11, 35, 80, 0.18);
            text-align: center;
        }
        .rhub-kpi b {
            display: block;
            font-size: 2.15rem;
            font-weight: 800;
            color: #fde047;
            line-height: 1.1;
            margin-bottom: 6px;
        }
        .rhub-kpi small {
            display: block;
            font-size: 0.95rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 4px;
        }
        .rhub-kpi span {
            font-size: 0.8rem;
            color: rgba(226, 232, 240, 0.85);
        }

        /* Upgraded Pillar cards */
        .rhub-pillars {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }
        .rhub-pillar {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 26px 22px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .rhub-pillar:hover {
            transform: translateY(-4px);
            border-color: #93c5fd;
        }
        .rhub-pillar-ico {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0c4c81 0%, #0284c7 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .rhub-pillar h3 {
            margin: 0 0 8px;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0e2240;
        }
        .rhub-pillar p {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.6;
            color: #475569;
        }

        @media (max-width: 1024px) {
            .rhub-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .rhub-kpis, .rhub-pillars { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .rhub-grid, .rhub-kpis, .rhub-pillars { grid-template-columns: 1fr; }
        }
    </style>

    {{-- 1. HERO --}}
    <section class="site-hero rhero">
        <div class="wrap site-hero__frame">
            <div>
                <span class="pill site-hero__badge">● Global Regional Governance</span>
                <h1>IASSW Regions</h1>
                <h3>Connecting social work education and advancing global collaboration across regions.</h3>
                <p>IASSW works through its five autonomous regional networks to strengthen social work education, empowering localised leadership, contextual curriculum design, and cross-border relevance while shaping international standards.</p>
                <div class="site-hero__actions">
                    <a class="cta cta-g" href="#regions">Explore Regions ⌄</a>
                    <a class="cta cta-l" href="{{ route('regions.overview') }}">Overview Directory</a>
                </div>
            </div>
            <div class="mapcard">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <b>Five Interconnected Regional Hubs</b>
                    <span class="pill" style="font-size:11px">UN Consultative</span>
                </div>
                <div class="map">
                    <img src="{{ asset('images/region-map.svg') }}" alt="World Map with IASSW Regions Highlighted" />
                </div>
                <div class="mstat">
                    <div><b>5</b><span>Regions</span></div>
                    <div><b>100+</b><span>Countries</span></div>
                    <div><b>1928</b><span>Founding Year</span></div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [['label' => 'Regions']],
        'badge' => 'Five Global Regions',
        'badgeIcon' => '🌍',
    ])

    {{-- 2. VISUAL 5-REGION CARDS GRID --}}
    <section class="sec sec--tint" id="regions">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Regional Structure',
                'h' => 'IASSW Around the World',
                'p' => 'Our international federation operates through five autonomous continental bodies, empowering localised leadership, contextual curriculum design, and cross-border cooperation.',
            ])

            <div class="rhub-grid">
                @foreach ($regions as $r)
                    <article class="rhub-card">
                        <a href="{{ $r['page_url'] }}" class="rhub-media">
                            @if (!empty($r['logo']))
                                <img src="{{ $r['logo'] }}" alt="{{ $r['abbr'] }} Official Logo" loading="lazy">
                            @else
                                <span style="font-size:1.8rem;font-weight:800;color:#0c4c81;letter-spacing:0.04em;">{{ $r['abbr'] }}</span>
                            @endif
                            <span class="rhub-code">{{ $r['code'] }}</span>
                            <span class="rhub-badge">{{ $r['badge'] }}</span>
                        </a>

                        <div class="rhub-body">
                            <h3 class="rhub-title">
                                <a href="{{ $r['page_url'] }}">{{ $r['title'] }}</a>
                            </h3>
                            <div class="rhub-sub">{{ $r['subtitle'] }}</div>
                            <p class="rhub-desc">{{ $r['text'] }}</p>

                            @if (!empty($r['president_name']))
                                <div class="rhub-pres">
                                    @if (!empty($r['president_photo']))
                                        <img src="{{ $r['president_photo'] }}" alt="{{ $r['president_name'] }}" loading="lazy">
                                    @endif
                                    <div style="min-width:0;">
                                        <div class="rhub-pres-role">Regional President</div>
                                        <div class="rhub-pres-name">{{ $r['president_name'] }}</div>
                                        @if (!empty($r['president_affiliation']))
                                            <div class="rhub-pres-affil">{{ $r['president_affiliation'] }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="rhub-foot">
                                <a class="rhub-btn" href="{{ $r['page_url'] }}">
                                    <span>Explore {{ $r['abbr'] }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                                @if (!empty($r['website_url']))
                                    <a class="rhub-ext" href="{{ $r['website_url'] }}" target="_blank" rel="noopener noreferrer">Website &nearr;</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    
    {{-- 4. GLOBAL PRESENCE KPI STRIP --}}
    <section class="sec sec--tint">
        <div class="wrap">
            @include('partials.head', [
                'c' => 'ctr',
                'pill' => 'Global Presence',
                'h' => 'A Global Network, Connected by Purpose',
                'p' => 'Bridging continental diversity to establish unified global standards for ethical, human-centred social work.',
            ])
            <div class="rhub-kpis">
                <div class="rhub-kpi"><b>5</b><small>Regional Networks</small><span>Autonomous leadership bodies</span></div>
                <div class="rhub-kpi"><b>100+</b><small>Global Representation</small><span>Active nations represented worldwide</span></div>
                <div class="rhub-kpi"><b>500+</b><small>Social Work Schools</small><span>Accredited member institutions</span></div>
                <div class="rhub-kpi"><b>UN</b><small>ECOSOC Consultative</small><span>Voice at the United Nations</span></div>
            </div>
        </div>
    </section>

    {{-- 5. PILLARS OF IMPACT --}}
    <section class="sec">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Pillars of Impact',
                'h' => 'Strengthening Social Work Education Globally',
            ])
            <div class="rhub-pillars">
                @foreach ($pillars as $idx => $pillar)
                    <div class="rhub-pillar">
                        <div class="rhub-pillar-ico">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $pillarIcons[$idx % count($pillarIcons)] !!}</svg>
                        </div>
                        <h3>{{ $pillar[0] }}</h3>
                        <p>{{ $pillar[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. REGIONAL NEWS & ACTIVITIES --}}
    <section class="sec sec--tint">
        <div class="wrap">
            @include('partials.head', [
                'pill' => 'Updates From The Field',
                'h' => 'Regional News & Activities',
                'all' => ['View All News & Events', url('/news-events')],
            ])
            <div class="g g3">
                @foreach ($news as $n)
                    <article class="card" style="border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 10px 26px rgba(15,23,42,0.06);">
                        <div class="media" style="--img:url('{{ $n[4] }}');height:200px;">
                            <span class="tag" style="background:#0c4c81;border-radius:999px;padding:4px 12px;font-size:11px;font-weight:700;">{{ $n[0] }}</span>
                        </div>
                        <div class="cb">
                            @if(!empty($n[1]))
                                <div class="date" style="font-size:12px;color:#0284c7;font-weight:700;">{{ $n[1] }}</div>
                            @endif
                            <h3 style="color:#0e2240;">{{ $n[2] }}</h3>
                            <p>{{ $n[3] }}</p>
                        </div>
                        <div class="foot"><a class="link" href="{{ url('/news-events') }}">Read More &rarr;</a></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.band', [
        'small' => 'Join the Global Dialogue',
        'h' => "Explore IASSW's Global Network",
        'p' => 'Discover regional organisations, collaborative initiatives, and opportunities to connect with the global social work education community.',
        'btns' => [['Explore All Regions →', '#regions']],
    ])
@endsection
