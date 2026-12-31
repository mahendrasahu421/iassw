@extends('layouts.master')
@section('title', 'IASSW Regions Overview – IASSW AIETS')

@section('content')
    <style>
        .rov-sec,
        .rov-sec * {
            box-sizing: border-box;
        }
        .rov-sec {
            background: #f8fafc;
            padding: 0 20px 84px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .rov-wrap {
            max-width: 1200px;
            margin: 0 auto;
        }
        /* Overlapping KPI strip */
        .rov-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            transform: translateY(-28px);
            margin-bottom: 18px;
        }
        .rov-kpi {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
            text-align: center;
        }
        .rov-kpi strong {
            display: block;
            font-size: 1.7rem;
            font-weight: 800;
            color: #0c4c81;
            line-height: 1.15;
        }
        .rov-kpi span {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .rov-head {
            text-align: center;
            max-width: 720px;
            margin: 12px auto 38px;
        }
        .rov-eyebrow {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .rov-title {
            margin: 0 0 10px;
            font-size: clamp(1.9rem, 3vw, 2.45rem);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }
        .rov-lead {
            margin: 0;
            font-size: 1rem;
            line-height: 1.65;
            color: #475569;
        }
        .rov-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 26px;
            align-items: stretch;
        }
        .rov-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .rov-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 42px rgba(12, 76, 129, 0.14);
            border-color: #93c5fd;
        }
        .rov-media {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 210px;
            padding: 50px 28px 24px;
            overflow: hidden;
            background: linear-gradient(145deg, #f8fbff 0%, #eef5fc 100%);
            border-bottom: 1px solid #e2e8f0;
            flex-shrink: 0;
            text-decoration: none;
        }
        .rov-media img {
            max-width: 100%;
            max-height: 128px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            transition: transform 0.3s ease;
        }
        .rov-card:hover .rov-media img {
            transform: scale(1.05);
        }
        .rov-media-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 4px 11px;
            border-radius: 999px;
            background: #0c4c81;
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .rov-media-reach {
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
        .rov-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 20px 22px 22px;
        }
        .rov-card-title {
            margin: 0 0 5px;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.26;
        }
        .rov-card-title a {
            color: inherit;
            text-decoration: none;
        }
        .rov-card-title a:hover {
            color: #0c4c81;
        }
        .rov-assoc {
            margin: 0 0 12px;
            font-size: 12.8px;
            font-weight: 700;
            color: #0284c7;
            line-height: 1.38;
        }
        .rov-desc {
            margin: 0 0 18px;
            font-size: 13.8px;
            line-height: 1.66;
            color: #475569;
            display: -webkit-box;
            -webkit-line-clamp: 6;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }
        .rov-pres {
            display: flex;
            align-items: center;
            gap: 16px;
            background: linear-gradient(135deg, #f0f7ff 0%, #e6f2fc 100%);
            border: 1px solid #cce3f6;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 18px;
        }
        .rov-pres img {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center top;
            border: 3px solid #ffffff;
            box-shadow: 0 6px 16px rgba(12, 76, 129, 0.18);
            flex-shrink: 0;
        }
        .rov-pres-role {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: #0369a1;
            margin-bottom: 3px;
        }
        .rov-pres-name {
            font-size: 15px;
            font-weight: 800;
            color: #0e2240;
            line-height: 1.28;
            margin-bottom: 4px;
        }
        .rov-pres-affil {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.42;
        }
        .rov-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid #eef2f6;
            margin-top: auto;
        }
        .rov-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #0c4c81;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.16s ease;
            white-space: nowrap;
        }
        .rov-btn:hover {
            background: #093b66;
            color: #ffffff;
        }
        .rov-ext {
            font-size: 12.5px;
            font-weight: 700;
            color: #0284c7;
            text-decoration: none;
            white-space: nowrap;
        }
        .rov-ext:hover {
            text-decoration: underline;
        }
        .rov-empty {
            text-align: center;
            padding: 48px 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            color: #64748b;
            font-size: 15px;
        }
        @media (max-width: 1024px) {
            .rov-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .rov-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .rov-grid,
            .rov-kpis {
                grid-template-columns: 1fr;
            }
            .rov-kpis {
                transform: translateY(-16px);
            }
            .rov-media {
                height: 195px;
            }
        }
    </style>

    {{-- ================= 1. HERO BANNER ================= --}}
    <section class="site-hero phero" style="--img:url('{{ asset('images/IASSW_Regions_Overview.svg') }}')">
        <div class="wrap in site-hero__frame">
            <span class="pill site-hero__badge">Overview</span>
            <h1>IASSW Regions</h1>
            <p>Connecting social work education and advancing collaboration across five autonomous continental associations.</p>
            <div class="site-hero__actions">
                <a class="cta cta-o" href="{{ url('/regions') }}">&larr; Regions Hub</a>
                <a class="cta cta-w" href="{{ url('/contact') }}">Contact Secretariat</a>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [['label' => 'Regions', 'url' => url('/regions')], ['label' => 'IASSW Regions']],
        'badge' => 'Global Regional Network',
        'badgeIcon' => '🌐',
    ])

    {{-- ================= 2. KPI STRIP + CARDS GRID ================= --}}
    <section class="rov-sec" id="iassw-regions">
        <div class="rov-wrap">
            <div class="rov-kpis">
                <div class="rov-kpi">
                    <strong>{{ $regions->count() ?: 5 }}</strong>
                    <span>Autonomous Regions</span>
                </div>
                <div class="rov-kpi">
                    <strong>100+</strong>
                    <span>Countries Represented</span>
                </div>
                <div class="rov-kpi">
                    <strong>500+</strong>
                    <span>Member Schools</span>
                </div>
                <div class="rov-kpi">
                    <strong>1928</strong>
                    <span>Year Established</span>
                </div>
            </div>

            <div class="rov-head">
                <span class="rov-eyebrow">Global Structure</span>
                <h2 class="rov-title">Explore All IASSW Regional Associations</h2>
                <p class="rov-lead">Each regional association promotes culturally grounded social work education, leadership, and international partnership within its continent.</p>
            </div>

            @if ($regions->isNotEmpty())
                <div class="rov-grid">
                    @foreach ($regions as $record)
                        @php
                            $d = $record->data ?? [];
                            $title = trim((string) ($d['title'] ?? ''));
                            $abbr = trim((string) ($d['abbr'] ?? ''));
                            $subtitle = trim((string) ($d['subtitle'] ?? ''));
                            $desc = trim(html_entity_decode(strip_tags((string) ($d['text'] ?? '')), ENT_QUOTES, 'UTF-8'));
                            $badge = trim((string) ($d['badge'] ?? 'Active Network'));
                            $code = trim((string) ($d['code'] ?? $abbr));
                            $ctaLabel = trim((string) ($d['link'] ?? ($abbr ? 'Explore ' . $abbr : 'Explore')));
                            $pageUrl = !empty($d['page_url']) ? url($d['page_url']) : (!empty($d['website_url']) ? $d['website_url'] : url('/regions'));
                            $websiteUrl = trim((string) ($d['website_url'] ?? ''));
                            $imgUrl = !empty($d['image']) ? \App\Models\Content::img($d['image']) : asset('images/IASSW_Regions_Overview.svg');
                            $logoUrl = !empty($d['logo']) ? \App\Models\Content::img($d['logo']) : null;
                            $presPhoto = !empty($d['president_photo']) ? \App\Models\Content::img($d['president_photo']) : null;
                        @endphp
                        <article class="rov-card">
                            <a href="{{ $pageUrl }}" class="rov-media">
                                @if($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="{{ $abbr }} Official Logo" loading="lazy">
                                @else
                                    <span style="font-size:1.8rem;font-weight:800;color:#0c4c81;letter-spacing:0.04em;">{{ $abbr }}</span>
                                @endif
                                <span class="rov-media-badge">{{ $code }}</span>
                                <span class="rov-media-reach">{{ $badge }}</span>
                            </a>

                            <div class="rov-body">
                                <h3 class="rov-card-title">
                                    <a href="{{ $pageUrl }}">{{ $title }}</a>
                                </h3>
                                @if ($subtitle !== '')
                                    <div class="rov-assoc">{{ $subtitle }}</div>
                                @endif
                                @if ($desc !== '')
                                    <p class="rov-desc">{{ $desc }}</p>
                                @endif

                                @if (!empty($d['president_name']) || $presPhoto)
                                    <div class="rov-pres">
                                        @if ($presPhoto)
                                            <img src="{{ $presPhoto }}" alt="{{ $d['president_name'] ?? 'President' }}" loading="lazy">
                                        @endif
                                        <div style="min-width:0;">
                                            <div class="rov-pres-role">Regional President</div>
                                            <div class="rov-pres-name">{{ $d['president_name'] ?? '' }}</div>
                                            @if (!empty($d['president_affiliation']))
                                                <div class="rov-pres-affil">{{ $d['president_affiliation'] }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="rov-foot">
                                    <a href="{{ $pageUrl }}" class="rov-btn">
                                        <span>{{ $ctaLabel }}</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                    @if ($websiteUrl !== '')
                                        <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer" class="rov-ext">Website &nearr;</a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rov-empty">
                    No published regions found yet. Add regions in Admin &rarr; IASSW Regions.
                </div>
            @endif
        </div>
    </section>

    {{-- ================= 3. JOIN OUR NETWORK BANNER ================= --}}
    @include('partials.network-banner')
@endsection
