@extends('layouts.master')
@section('title', 'Research & Scholarship – IASSW AIETS')

@section('content')
    @php
        $items = [
            [
                'Research Report',
                'Global Trends in Social Work Education 2024',
                'A comprehensive review of global developments in social work education, highlighting key trends, challenges and opportunities.',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Journal Article',
                'Social Work Education and Climate Justice',
                'Exploring the role of social work in addressing climate justice and human rights.',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Working Paper',
                'Indigenous Perspectives on Social Work Practice',
                'A comprehensive review of global developments in social work education, highlighting key trends, challenges and opportunities.',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Research Report',
                'Strengthening Field Education Globally',
                'Digital Transformation in Social Work Education',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Conference Paper',
                'AI and Social Work Education: Emerging Possibilities',
                'Examining the potential and ethical considerations of AI in social work education.',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Policy Paper',
                'Community-Led Social Work Education Models',
                'Learning from community-led approaches to social work education.',
                '2024 • Global • PDF • 3.4 MB',
            ],
            [
                'Webinar Recording',
                'Reimagining Social Work Education for a Just Future',
                'A webinar featuring global perspectives on the future of social work education.',
                '2024 • Video • 45 mins',
            ],
            [
                'Research Brief',
                'Mental Health and Wellbeing in Social Work Education',
                'Key findings and recommendations for strengthening mental health support.',
                '2024 • PDF • 1.1 MB',
            ],
            [
                'Case Study',
                'Social Work Education in Fragile Contexts',
                'Case studies and lessons learned from fragile and humanitarian settings.',
                '2023 • Case Study • PDF • 2.0 MB',
            ],
        ];
        $cats = [
            ['IASSW Global Documents', 24],
            ['Research & Scholarship', 243],
            ['Publications', 128],
            ['Education & Training', '06'],
            ['Policy, Advocacy & Engagement', 58],
            ['Webinars & Multimedia', 72],
        ];
    @endphp
    @include('partials.hero', [
        'cls' => 'phero--light',
        'img' => 'hero-research.jpg',
        'h1' => 'Research & Scholarship',
        'p' =>
            'Explore the latest research, studies and scholarly work in social work education and practice from around the world.',
        'btns' => [['Explore Our Work', '#list']],
    ])

    @include('partials.breadcrumb', [
        'items' => [['label' => 'Resources', 'url' => url('/resources')], ['label' => 'Research & Scholarship']],
        'badge' => 'Scholarly Publications',
        'badgeIcon' => '📑',
    ])

    <section class="sec sec--sm" id="list">
        <div class="wrap">
            <div class="bar2"><span style="border-color:var(--line);color:var(--soft)">🔍 Search research, publication,
                    authors...</span><span>Region ⌄</span><span>Resource Type ⌄</span><span>Year ⌄</span><span>Language
                    ⌄</span><span>Advanced Filters</span></div>
            <div class="lay">
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px"><span>Showing 1–10 of 243
                            resources</span><span>Sort by: Most Recent ⌄</span></div>
                    @foreach ($items as $x)
                        <article class="card rit">
                            <div class="ic">📄</div>
                            <div><span class="tag" style="background:var(--blue)">{{ $x[0] }}</span>
                                <h3>{{ $x[1] }}</h3>
                                <p>{{ $x[2] }}</p><small>{{ $x[3] }}</small>
                            </div><a class="dl" href="#">⤓ DOWNLOAD</a>
                        </article>
                    @endforeach
                    <div class="pg"><a class="on" href="#">1</a><a href="#">2</a><a
                            href="#">3</a><a href="#">4</a><a href="#">5</a><a href="#">...</a><a
                            href="#">25</a><a href="#">›</a></div>
                </div>
                <aside>
                    <div class="side">
                        <h4>Resource Categories</h4>
                        <ul>
                            @foreach ($cats as $c)
                                <li><span>{{ $c[0] }}</span><b>{{ $c[1] }}</b></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="side">
                        <h4>Refine Your Search</h4>
                        @foreach (['Region' => 'Select region', 'Resource Type' => 'Select type', 'Year' => 'Select year', 'Language' => 'Select language'] as $l => $ph)
                            <label>{{ $l }}</label>
                            <div class="sel">{{ $ph }}</div>
                        @endforeach
                        <div style="display:flex;gap:10px"><a class="cta cta-o" href="#"
                                style="height:36px;font-size:11px;flex:1;padding:0">APPLY FILTERS</a><a class="cta cta-l"
                                href="#" style="height:36px;font-size:11px;flex:1;padding:0">CLEAR ALL</a></div>
                    </div>
                    <div class="side">
                        <h4>Featured Resource</h4>
                        <div class="media"
                            style="--img:url('{{ asset('images/featured-resource.jpg') }}');height:130px;border-radius:6px">
                        </div><span class="tag"
                            style="background:#fff;color:var(--ink);border:1px solid var(--line);margin-top:8px">Global
                            Document</span>
                        <h4 style="color:var(--ink);margin:8px 0 4px">IASSW Strategic Plan 2025–2030</h4>
                        <p style="font-size:12px;color:var(--mute2)">Our roadmap for a stronger, more inclusive and
                            impactful global community.</p><small>PDF • 2.8 MB</small><br><a class="dl" href="#"
                            style="display:block;text-align:center;margin-top:10px">⤓ DOWNLOAD</a>
                    </div>
                    <div class="side side--blue" id="contribute">
                        <h4>Contribute to Knowledge</h4>
                        <p style="font-size:13px;margin-bottom:12px">Share your research, publications and work with our
                            global community.</p><a class="cta cta-o" href="#"
                            style="height:36px;font-size:11px">CONTRIBUTE A RESOURCE →</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
