@extends('layouts.master')

@php
    $d = $item->data ?? [];
    $pageTitle = $d['title'] ?? ($d['name'] ?? ($isTaskforce ? 'Joint Taskforce' : 'Standing Committee'));
    $subtitle = trim((string) ($d['subtitle'] ?? ''));
    $introRaw = $isTaskforce ? (string) ($d['body'] ?? '') : (string) ($d['intro'] ?? '');
    $heroDesc = $subtitle !== ''
        ? $subtitle
        : \Illuminate\Support\Str::limit(trim(strip_tags($introRaw)), 200);
    $badgeText = $isTaskforce
        ? 'Joint IASSW–IFSW Taskforce'
        : ('Standing Committee' . ($committeeIndex ? ' #' . $committeeIndex : ''));
    $ctaUrl = !empty($d['cta_link_url']) ? url($d['cta_link_url']) : '';
    $ctaLabel = !empty($d['cta_link_label']) ? $d['cta_link_label'] : 'Explore Related Resource';

    $renderParagraphs = function (?string $text): string {
        $text = trim((string) $text);
        if ($text === '') return '';
        if (preg_match('/<(p|ul|ol|li|h[1-6]|div|strong|em|a)\b/i', $text)) {
            return $text;
        }
        $paras = preg_split('/\R{2,}/', $text);
        return implode('', array_map(fn($p) => '<p>' . nl2br(e(trim($p))) . '</p>', array_filter($paras, fn($p) => trim($p) !== '')));
    };

    $renderBullets = function (?string $text): string {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R+/', (string) $text))));
        if (empty($lines)) return '';
        $lis = array_map(fn($l) => '<li>' . e(ltrim($l, "•-* \t")) . '</li>', $lines);
        return '<ul>' . implode('', $lis) . '</ul>';
    };

    $heroBtns = [['All Committees & Taskforces', url('/about/committees')]];
    if ($ctaUrl !== '') {
        array_unshift($heroBtns, [$ctaLabel, $ctaUrl]);
    }
@endphp

@section('title', $pageTitle . ' – IASSW AIETS')
@section('meta_description', $heroDesc)

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'hero.svg',
        'h1b' => $pageTitle,
        'p' => $heroDesc,
        'btns' => $heroBtns,
    ])

    {{-- ================= 2. DEDICATED BREADCRUMBS STRIP (IMMEDIATELY BELOW HERO) ================= --}}
    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Committees, Taskforces & SIGs', 'url' => url('/about/committees')],
            ['label' => $pageTitle],
        ],
        'badge' => $badgeText,
        'badgeIcon' => $isTaskforce ? '🤝' : '🏛️',
    ])

    <style>
        .cm-detail-section {
            padding: 52px 0 76px;
            background: #f8fafc;
        }
        .cm-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 32px;
            align-items: start;
        }
        .cm-detail-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 38px 42px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        }
        .cm-detail-eyebrow {
            display: inline-block;
            background: #e0f2fe;
            color: #0c4c81;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        .cm-detail-title {
            font-size: 28px;
            line-height: 1.28;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 10px;
        }
        .cm-detail-subtitle {
            font-size: 16.5px;
            font-weight: 600;
            color: #0c4c81;
            margin: 0 0 22px;
            line-height: 1.55;
        }
        .cm-meta-strip {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 24px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #0c4c81;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 14.5px;
            color: #1e293b;
        }
        .cm-meta-strip a {
            color: #0284c7;
            font-weight: 600;
            text-decoration: underline;
        }
        .cm-tf-intro {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 4px solid #0c4c81;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 24px;
            font-size: 15px;
            line-height: 1.75;
            color: #1e3a5f;
        }
        .cm-detail-body p {
            color: #1e293b;
            font-size: 15.8px;
            line-height: 1.82;
            margin: 0 0 16px;
        }
        .cm-detail-body h3 {
            font-size: 19px;
            font-weight: 700;
            color: #0c4c81;
            margin: 28px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e2e8f0;
        }
        .cm-detail-body ul {
            margin: 0 0 20px !important;
            padding-left: 24px !important;
            list-style: disc outside !important;
            list-style-type: disc !important;
            color: #1e293b;
            font-size: 15.5px;
            line-height: 1.78;
        }
        .cm-detail-body ul li {
            display: list-item !important;
            list-style: disc outside !important;
            list-style-type: disc !important;
            margin-bottom: 8px;
        }
        .cm-detail-body a {
            color: #0284c7;
            text-decoration: underline;
        }
        .cm-cta-callout {
            margin-top: 26px;
            padding: 20px 22px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 4px solid #0c4c81;
            border-radius: 10px;
        }
        .cm-cta-callout h4 {
            margin: 0 0 8px;
            font-size: 16.5px;
            font-weight: 700;
            color: #0c4c81;
        }
        .cm-cta-callout p {
            margin: 0;
            font-size: 15px;
            color: #1e293b;
            line-height: 1.7;
        }
        .cm-detail-footer {
            margin-top: 32px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            align-items: center;
        }
        .cm-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #0c4c81;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 20px;
            border-radius: 8px;
        }
        .cm-btn-back:hover { background: #07355c; }
        .cm-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            color: #0c4c81 !important;
            border: 1.5px solid #0c4c81;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 8px;
        }
        .cm-btn-secondary:hover { background: #eff6ff; }

        .cm-sidebar-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            margin-bottom: 20px;
        }
        .cm-sidebar-heading {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #0c4c81;
            margin: 0 0 14px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .cm-sidebar-list {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .cm-sidebar-list a {
            display: block;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13.8px;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            line-height: 1.4;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .cm-sidebar-list a:hover {
            background: #f1f5f9;
            color: #0c4c81;
        }
        .cm-sidebar-list a.active {
            background: #e0f2fe;
            color: #0c4c81;
            font-weight: 700;
        }

        @media (max-width: 992px) {
            .cm-detail-grid { grid-template-columns: 1fr; }
            .cm-detail-card { padding: 26px 22px; }
        }
    </style>

    <section class="cm-detail-section">
        <div class="container">
            <div class="cm-detail-grid">
                {{-- Main Content Column --}}
                <article class="cm-detail-card">
                    <span class="cm-detail-eyebrow">{{ $badgeText }}</span>
                    <h2 class="cm-detail-title">{{ $pageTitle }}</h2>

                    @if($subtitle !== '')
                        <p class="cm-detail-subtitle">{{ $subtitle }}</p>
                    @endif

                    @if(!$isTaskforce && (!empty($d['chair']) || !empty($d['co_chair']) || !empty($d['contact_email'])))
                        <div class="cm-meta-strip">
                            @if(!empty($d['chair']))
                                <div><strong>Chair:</strong> {{ $d['chair'] }}</div>
                            @endif
                            @if(!empty($d['co_chair']))
                                <div><strong>Co-chair:</strong> {{ $d['co_chair'] }}</div>
                            @endif
                            @if(!empty($d['contact_email']))
                                <div><strong>Contact:</strong> <a href="mailto:{{ $d['contact_email'] }}">{{ $d['contact_email'] }}</a></div>
                            @endif
                        </div>
                    @endif

                    <div class="cm-detail-body">
                        @if($isTaskforce)
                            @if(!empty($taskforceIntro))
                                <div class="cm-tf-intro">{{ $taskforceIntro }}</div>
                            @endif
                            {!! $renderParagraphs($d['body'] ?? '') !!}
                        @else
                            @if(!empty($d['intro']))
                                {!! $renderParagraphs($d['intro']) !!}
                            @endif

                            @if(!empty($d['scope_body']))
                                <h3>{{ $d['scope_heading'] ?: 'Scope of Work' }}</h3>
                                {!! $renderParagraphs($d['scope_body']) !!}
                            @endif

                            @if(!empty($d['does_bullets']))
                                <h3>{{ $d['does_heading'] ?: 'What the Committee Does' }}</h3>
                                {!! $renderBullets($d['does_bullets']) !!}
                            @endif

                            @if(!empty($d['extra_body']))
                                <h3>{{ $d['extra_heading'] ?: 'Key Focus Areas' }}</h3>
                                {!! $renderParagraphs($d['extra_body']) !!}
                            @endif

                            @if(!empty($d['activities_bullets']) || !empty($d['activities_intro']))
                                <h3>{{ $d['activities_heading'] ?: 'Activities and Outputs' }}</h3>
                                @if(!empty($d['activities_intro']))
                                    <p>{{ $d['activities_intro'] }}</p>
                                @endif
                                @if(!empty($d['activities_bullets']))
                                    {!! $renderBullets($d['activities_bullets']) !!}
                                @endif
                            @endif

                            @if(!empty($d['cta_heading']) || !empty($d['cta_text']))
                                <div class="cm-cta-callout">
                                    @if(!empty($d['cta_heading']))
                                        <h4>{{ $d['cta_heading'] }}</h4>
                                    @endif
                                    @if(!empty($d['cta_text']))
                                        <p>{{ $d['cta_text'] }}</p>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>

                    <div class="cm-detail-footer">
                        <a href="{{ url('/about/committees') }}" class="cm-btn-back">&larr; Back to All Committees &amp; Taskforces</a>
                        @if($ctaUrl !== '')
                            <a href="{{ $ctaUrl }}" class="cm-btn-secondary">{{ $ctaLabel }} &rarr;</a>
                        @endif
                    </div>
                </article>

                {{-- Sidebar Navigation Column --}}
                <aside>
                    @if(isset($committees) && $committees->isNotEmpty())
                        <div class="cm-sidebar-card">
                            <h3 class="cm-sidebar-heading">Standing Committees</h3>
                            <ul class="cm-sidebar-list">
                                @foreach($committees as $cm)
                                    @php
                                        $cd = $cm->data ?? [];
                                        $cSlug = trim((string) ($cd['slug'] ?? '')) ?: \Illuminate\Support\Str::slug((string) ($cd['title'] ?? 'committee-' . $cm->id));
                                    @endphp
                                    <li>
                                        <a href="{{ route('about.committees.show', $cSlug) }}" class="{{ (int)$cm->id === (int)$item->id ? 'active' : '' }}">
                                            {{ $cd['title'] ?? ($cd['name'] ?? 'Committee') }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(isset($taskforces) && $taskforces->isNotEmpty())
                        <div class="cm-sidebar-card">
                            <h3 class="cm-sidebar-heading">Joint IASSW–IFSW Taskforces</h3>
                            <ul class="cm-sidebar-list">
                                @foreach($taskforces as $tf)
                                    @php
                                        $td = $tf->data ?? [];
                                        $tSlug = trim((string) ($td['slug'] ?? '')) ?: \Illuminate\Support\Str::slug((string) ($td['title'] ?? 'taskforce-' . $tf->id));
                                    @endphp
                                    <li>
                                        <a href="{{ route('about.committees.show', $tSlug) }}" class="{{ (int)$tf->id === (int)$item->id ? 'active' : '' }}">
                                            {{ $td['title'] ?? 'Joint Taskforce' }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="cm-sidebar-card">
                        <h3 class="cm-sidebar-heading">Related Networks</h3>
                        <ul class="cm-sidebar-list">
                            <li><a href="{{ url('/sigs') }}">Special Interest Groups (SIGs) &rarr;</a></li>
                            <li><a href="{{ url('/about/research-statement') }}">Statement on Social Work Research &rarr;</a></li>
                            <li><a href="{{ url('/about/secretariat') }}">Contact IASSW Secretariat &rarr;</a></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- ================= 3. GET INVOLVED BANNER ================= --}}
    @include('partials.network-banner', [
        'pill' => 'Join Our Network',
        'title' => 'Get Involved in IASSW Committees',
        'desc' => 'Members are cordially invited to contribute their expertise to our committees, taskforces, and special interest groups. Reach out to join peer consultations today.',
        'btn1_text' => 'Become a Member',
        'btn1_url' => url('/members/join'),
        'btn2_text' => 'Contact Secretariat',
        'btn2_url' => url('/about/secretariat'),
    ])
@endsection
