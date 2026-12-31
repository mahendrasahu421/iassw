@extends('layouts.master')
@section('title', 'Statements & Policy Positions – IASSW AIETS')
@section('meta_description', 'Access official policy statements, the Global Definition of Social Work, Educational Standards, and Ethical Principles issued by IASSW.')

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'about-standards.svg',
        'h1b' => 'Statements & Positions',
        'p' => 'Official normative standards, ethical charters, and international policy resolutions formulated by IASSW.',
        'btns' => [['Core Normative Standards', '#normative-docs'], ['Policy Declarations', '#policy-papers']],
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    <div class="about-breadcrumbs-strip">
        <div class="container about-breadcrumbs-inner">
            <ul class="about-breadcrumbs-list" aria-label="Breadcrumb">
                <li>
                    <a href="{{ url('/') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Home
                    </a>
                </li>
                <li class="about-breadcrumbs-separator">/</li>
                <li>
                    <a href="{{ url('/about') }}">About Us</a>
                </li>
                <li class="about-breadcrumbs-separator">/</li>
                <li class="about-breadcrumbs-current">Statements &amp; Positions</li>
            </ul>

            <span class="about-breadcrumbs-badge">
                📜 Normative Standards
            </span>
        </div>
    </div>

    {{-- ================= 2. IASSW'S OWN STATEMENTS & POSITIONS ================= --}}
    <section class="sec sec-statements-own" id="normative-docs">
        <div class="container">
            <div class="statements-head">
                <span class="statements-pill">Regional Network</span>
                <h2 class="statements-title">IASSW's Own Statements &amp; Positions</h2>
            </div>

            @php
                $ownStatements = [
                    [
                        'badge' => 'Official Statement',
                        'title' => 'IASSW Advocacy Statement on Human Rights',
                        'desc' => 'Guidelines supporting applied, emancipatory, and co-constructed research methodologies that bridge academic scholarship with grassroots community welfare.',
                        'meta' => 'PDF Document Available',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Policy Position',
                        'title' => 'Concept Note on Human Rights',
                        'desc' => 'Theoretical and operational framework guiding schools of social work in integrating human rights-based approaches into teaching, research, and field practice.',
                        'meta' => 'PDF Document Available',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Research Standard',
                        'title' => 'IASSW Statement on Social Work Research',
                        'desc' => 'Guidelines supporting applied, emancipatory, and co-constructed research methodologies that bridge academic scholarship with grassroots community welfare.',
                        'meta' => 'PDF Document Available',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Standalone Position',
                        'title' => 'Message for Peaceful Engagement — Opposing Racism, Discrimination & Violence',
                        'desc' => 'Standalone advocacy statement opposing all forms of racism, xenophobia, discrimination, and violence, calling for global social cohesion and inclusive education.',
                        'meta' => 'Standalone Page',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                ];
            @endphp

            <div class="statements-cards-grid">
                @foreach($ownStatements as $item)
                    <article class="statement-card">
                        <div class="statement-card-body">
                            <span class="statement-badge">{{ $item['badge'] }}</span>
                            <h3 class="statement-card-title">{{ $item['title'] }}</h3>
                            <p class="statement-card-desc">{{ $item['desc'] }}</p>
                        </div>
                        <div class="statement-card-footer">
                            <span class="statement-card-meta">{{ $item['meta'] }}</span>
                            <a class="statement-card-link" href="{{ $item['url'] }}">
                                {!! $item['link_text'] !!}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 3. FOUNDATIONAL GLOBAL DOCUMENTS ================= --}}
    <section class="sec sec-foundational-docs" id="policy-papers">
        <div class="container">
            <div class="foundational-head">
                <span class="foundational-pill">Global Reference Hub</span>
                <h2 class="foundational-title">Foundational Global Documents</h2>
            </div>

            @php
                $foundationalDocs = [
                    [
                        'badge' => 'Global Definition',
                        'title' => 'Global Definition of Social Work',
                        'desc' => 'Adopted by IASSW & IFSW, defining social work as a practice-based profession promoting social change, problem-solving, and human liberation.',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Ethical Principles',
                        'title' => 'Ethics in Social Work, Statement of Principles',
                        'desc' => 'Foundational ethical principles guiding professional conduct, human rights respect, and moral responsibility across international social work.',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Education Standards',
                        'title' => 'Global Standards for Social Work Education and Training',
                        'desc' => 'Benchmark criteria for curriculum design, field education, institutional capacity, and quality assurance in social work programmes worldwide.',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Clinical Definition',
                        'title' => 'IASSW Definition on Clinical Social Work',
                        'desc' => 'Scope and specialised competencies for clinical social work practice, mental health assessment, and psychotherapeutic interventions.',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                    [
                        'badge' => 'Global Agenda',
                        'title' => 'Global Agenda for Social Work and Social Development',
                        'desc' => 'Ten-year commitment (2012–2022 and renewed decades) uniting social work organisations worldwide around four key pillars: human dignity, environmental sustainability, social inequalities, and human relationships.',
                        'link_text' => 'Read Document &rarr;',
                        'url' => url('/resources'),
                    ],
                ];
            @endphp

            <div class="statements-cards-grid">
                @foreach($foundationalDocs as $item)
                    <article class="statement-card">
                        <div class="statement-card-body">
                            <span class="statement-badge">{{ $item['badge'] }}</span>
                            <h3 class="statement-card-title">{{ $item['title'] }}</h3>
                            <p class="statement-card-desc">{{ $item['desc'] }}</p>
                        </div>
                        <div class="statement-card-footer statement-card-footer--start">
                            <a class="statement-card-link" href="{{ $item['url'] }}">
                                {!! $item['link_text'] !!}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 4. JOIN OUR NETWORK BANNER ================= --}}
    {{-- @include('partials.network-banner') --}}

@endsection
