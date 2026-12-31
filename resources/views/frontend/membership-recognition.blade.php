@extends('layouts.master')
@section('title', 'Member Recognition, Awards & Profiles – IASSW AIETS')
@section('meta_description',
    'Celebrating the achievements, research contributions, and global impact of our member
    institutions and educators worldwide. Explore testimonials, awards, and member directories.')

@section('content')
    <style>
        /* ==========================================================================
             MEMBER RECOGNITION, AWARDS & PROFILES — EXACT FIGMA MATCH (Node 1505:4361)
             ========================================================================== */

        :root {
            --rec-navy-900: #182e63;
            --rec-navy-800: #20419e;
            --rec-navy-700: #0c4c81;
            --rec-blue-brand: #058cd9;
            --rec-gold-cta: #dda200;
            --rec-gold-quote: #f5b400;
            --rec-dark-text: #111827;
            --rec-slate-text: #6b788f;
            --rec-card-border: #e2e8f0;
        }

        .rec-container {
            width: 100%;
            max-width: 1230px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- 1. HERO SECTION --- */
        .rec-hero-section {
          position: relative;
            min-height: 560px;
            display: flex;
            align-items: center;
            background-image: url('{{ asset('images/membership/IASSW_Member_Recognition_Generic_Awards.svg') }}');
            background: linear-gradient(135deg, #182e63 0%, #20419e 50%, #182e63 100%);
           
        }

        .rec-hero-collage {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/IASSW_Member_Recognition_Generic_Awards.svg') }}');
            background-size: cover;
            background-position: center center;
            opacity: 0.95;
            pointer-events: none;
        }

        .rec-hero-texture {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 252px;
            background-image: url('{{ asset('images/membership/why-join/dotted-texture.svg') }}');
            background-repeat: repeat-x;
            background-position: top center;
            opacity: 0.20;
            pointer-events: none;
        }

        .rec-hero-content {
            position: relative;
            z-index: 2;
            max-width: 1120px;
        }

        .rec-hero-title {
            font-size: clamp(34px, 4.2vw, 54px);
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: -0.6px;
            margin: 0 0 18px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .rec-hero-desc {
            font-size: clamp(16px, 1.55vw, 19px);
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.92);
            margin: 0;
            max-width: 960px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
        }

        /* --- 2. BREADCRUMB BAR --- */
        .rec-breadcrumb-bar {
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
            font-size: 14px;
            min-height: 44px;
            display: flex;
            align-items: center;
        }

        .rec-breadcrumb-list {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .rec-breadcrumb-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #64748b;
        }

        .rec-breadcrumb-list a {
            color: #64748b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
            font-family: 'Inter', sans-serif;
        }

        .rec-breadcrumb-list a:hover {
            color: #234193;
        }

        .rec-breadcrumb-list .sep {
            color: #94a3b8;
            font-size: 14px;
        }

        .rec-breadcrumb-list .current {
            color: #234193;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
        }

        /* --- SHARED PILL BADGE --- */
        .rec-pill-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 20px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e3a8a;
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 14px;
            font-family: 'Inter', sans-serif;
        }

        /* --- 3. SECTION 1: WHAT OUR MEMBERS SAY (TESTIMONIALS) --- */
        .rec-testimonials-section {
            background: #ffffff;
            padding: 80px 0 90px;
        }

        .rec-sec-header-center {
            text-align: center;
            max-width: 980px;
            margin: 0 auto 50px;
        }

        .rec-sec-title {
            font-size: clamp(28px, 3.2vw, 38px);
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
            line-height: 1.22;
            margin: 0 0 12px;
            font-family: 'Inter', sans-serif;
        }

        .rec-sec-subtitle {
            font-size: 17.5px;
            color: #6b788f;
            line-height: 1.55;
            margin: 0 auto;
            max-width: 920px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .rec-testimonials-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        @media (max-width: 900px) {
            .rec-testimonials-grid {
                grid-template-columns: 1fr;
                gap: 22px;
            }
        }

        .rec-testimonial-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 38px 38px 34px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 315px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .rec-testimonial-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1);
        }

        .rec-quote-icon {
            width: 44px;
            height: 34px;
            margin-bottom: 26px;
            color: #f5b400;
            flex-shrink: 0;
        }

        .rec-quote-text {
            font-size: 16px;
            line-height: 1.55;
            color: #111827;
            font-weight: 400;
            margin: 0 0 30px;
            font-family: 'Inter', sans-serif;
        }

        .rec-author-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: auto;
        }

        .rec-author-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #e0f2fe;
            color: #0f172a;
            font-size: 15px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-family: 'Inter', sans-serif;
        }

        .rec-author-name {
            font-size: 15.5px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .rec-author-affil {
            font-size: 13px;
            color: #334155;
            font-weight: 400;
            line-height: 1.38;
            margin: 2px 0 0;
            font-family: 'Inter', sans-serif;
        }

        /* --- 4. SECTION 2: IASSW AWARDS & HONORS --- */
        .rec-awards-section {
            background: #f2f8fd;
            padding: 75px 0 85px;
        }

        .rec-sec-header-left {
            text-align: left;
            margin-bottom: 36px;
        }

        .rec-awards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        @media (max-width: 991px) {
            .rec-awards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .rec-awards-grid {
                grid-template-columns: 1fr;
            }
        }

        .rec-award-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px 28px 34px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .rec-award-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
        }

        .rec-award-iconbox {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            flex-shrink: 0;
        }

        .rec-award-iconbox--blue {
            background: #e8f1fb;
            color: #0b5394;
        }

        .rec-award-iconbox--mint {
            background: #eaf8f6;
            color: #0b5394;
        }

        .rec-award-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
            margin: 0 0 14px;
            font-family: 'Inter', sans-serif;
        }

        .rec-award-desc {
            font-size: 14.5px;
            color: #64748b;
            line-height: 1.58;
            margin: 0;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        /* --- 5. SECTION 3: DIRECTORY ENTRY COUNTS TABLE --- */
        .rec-directory-section {
            background: #ffffff;
            padding: 80px 0 88px;
        }

        .rec-directory-heading {
            text-align: center;
            font-size: clamp(28px, 3.2vw, 38px);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0 0 42px;
            font-family: 'Inter', sans-serif;
        }

        .rec-table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }

        .rec-dir-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 620px;
            font-family: 'Inter', sans-serif;
        }

        .rec-dir-table thead tr {
            background: #000000;
            color: #ffffff;
        }

        .rec-dir-table th {
            padding: 24px 20px;
            font-size: 17px;
            font-weight: 700;
            color: #ffffff;
            text-align: left;
            border-right: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
        }

        .rec-dir-table th:last-child {
            border-right: none;
        }

        .rec-dir-table th.col-category {
            width: 64%;
        }

        .rec-dir-table th.col-count {
            width: 19%;
        }

        .rec-dir-table th.col-action {
            width: 17%;
        }

        .rec-dir-table tbody tr {
            background: #ffffff;
            border-bottom: 1px solid #cbd5e1;
            transition: background-color 0.15s ease;
        }

        .rec-dir-table tbody tr:last-child {
            border-bottom: none;
        }

        .rec-dir-table tbody tr:hover {
            background: #f8fafc;
        }

        .rec-dir-table td {
            padding: 30px 20px;
            font-size: 15px;
            font-weight: 700;
            color: #111827;
            border-right: 1px solid #cbd5e1;
            vertical-align: middle;
        }

        .rec-dir-table td:last-child {
            border-right: none;
        }

        .rec-dir-link {
            color: #111827;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease;
        }

        .rec-dir-link:hover {
            color: #0c4c81;
            text-decoration: underline;
        }

        /* --- 6. SECTION 4: SEARCH THE GLOBAL MEMBER DIRECTORIES CTA --- */
        .rec-portal-cta-section {
            position: relative;
            background-color: #0c4c81;
            padding: 75px 0 85px;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        .rec-portal-cta-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('images/membership/why-join/world-map-pattern.png') }}');
            background-size: cover;
            background-position: center;
            opacity: 0.12;
            pointer-events: none;
        }

        .rec-portal-cta-inner {
            position: relative;
            z-index: 2;
            max-width: 860px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .rec-portal-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 22px;
            border-radius: 999px;
            background: rgba(12, 76, 129, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.8);
            color: #60a5fa;
            font-size: 13.5px;
            font-weight: 700;
            margin-bottom: 18px;
            font-family: 'Inter', sans-serif;
        }

        .rec-portal-title {
            font-size: clamp(28px, 3.6vw, 38px);
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            line-height: 1.22;
            margin: 0 0 14px;
            font-family: 'Inter', sans-serif;
        }

        .rec-portal-desc {
            font-size: 16px;
            color: #dbeafe;
            line-height: 1.55;
            max-width: 680px;
            margin: 0 auto 32px;
            font-weight: 400;
            font-family: 'Inter', sans-serif;
        }

        .rec-portal-btns {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-rec-gold {
            background: #dda200;
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            min-width: 248px;
            height: 52px;
            padding: 0 32px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
            font-family: 'Inter', sans-serif;
        }

        .btn-rec-gold:hover {
            background: #c79100;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.24);
        }

        @media (max-width: 640px) {
            .rec-hero-section {
                min-height: 360px;
                padding: 64px 0 60px;
            }

            .rec-testimonials-section,
            .rec-awards-section,
            .rec-directory-section,
            .rec-portal-cta-section {
                padding: 56px 0 64px;
            }

            .rec-testimonial-card {
                padding: 28px 24px 26px;
                min-height: auto;
            }

            .btn-rec-gold {
                width: 100%;
            }
        }
    </style>

    {{-- 1. HERO SECTION (Figma Node 1505:4430) --}}
    <section class="site-hero rec-hero-section">
        <div class="rec-hero-collage" aria-hidden="true"></div>
        <div class="rec-hero-texture" aria-hidden="true"></div>

        <div class="rec-container site-hero__frame">
            <div class="rec-hero-content site-hero__copy">
                <h1 class="rec-hero-title">Member Recognition,<br> Awards &amp; Profiles</h1>
                <p class="rec-hero-desc">
                    Celebrating the achievements, research contributions, and global impact<br> of our member institutions
                    and
                    educators worldwide.Explore testimonials,<br> awards, and member directories.
                </p>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Members', 'url' => route('members')],
            ['label' => 'Member Recognition, Awards & Profiles'],
        ],
        'badge' => 'Global Recognition',
        'badgeIcon' => '🏆',
    ])

    {{-- 3. SECTION 1: WHAT OUR MEMBERS SAY (2x2 TESTIMONIALS GRID) --}}
    <section class="rec-testimonials-section" id="testimonials">
        <div class="rec-container">
            <div class="rec-sec-header-center">
                <div class="rec-pill-badge">Voices from Our Global Community</div>
                <h2 class="rec-sec-title">What Our Members Say</h2>
                <p class="rec-sec-subtitle">
                    Discover how membership in IASSW fosters international collaboration, research grants, and professional
                    growth.
                </p>
            </div>

            @php
                $testimonials = [
                    [
                        'quote' =>
                            '“I appreciate the notices IASSW sends out on conferences and calls for manuscripts. One such notice led a Ghanaian colleague of mine and I to submit a manuscript for publication in a text on Social Work Education in Africa. We now have a chapter in this book thanks to the IASSW.”',
                        'initials' => 'LM',
                        'name' => 'Lawrence Murphy, MA',
                        'affiliation' => 'Worldwide Therapy Online, Canada',
                    ],
                    [
                        'quote' =>
                            '“Very excited to be one of the recipients of the IASSW International Project which allowed me to have a great network and do impactful research. Being a member of this large professional network allowed me to update and contribute to the profession in many ways.”',
                        'initials' => 'KT',
                        'name' => 'Dr. Kiran Thampi',
                        'affiliation' => 'Rajagiri College of Social Sciences (Autonomous), India',
                    ],
                    [
                        'quote' =>
                            '“IASSW helps social work faculty worldwide to keep abreast of international social work education developments and provides faculty with multiple ways to get involved in cross national education and research initiatives and funding opportunities.”',
                        'initials' => 'MF',
                        'name' => 'Mary Ann Forgey',
                        'affiliation' => 'Fordham University Graduate School of Social Service, New York',
                    ],
                    [
                        'quote' =>
                            '“Being part of the IASSW allows us to define together how we want Social Work to be in today\'s and future societies.”',
                        'initials' => 'FR',
                        'name' => 'Dr. Francisco Ródenas-Rigla',
                        'affiliation' => 'University of Valencia, Spain',
                    ],
                ];
            @endphp

            <div class="rec-testimonials-grid">
                @foreach ($testimonials as $item)
                    <article class="rec-testimonial-card">
                        <div>
                            {{-- Gold Double Quote Mark SVG --}}
                            <svg class="rec-quote-icon" viewBox="0 0 44 34" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M13.6 0C6.2 4.6 1.8 11.4 1.8 19.8V31c0 1.7 1.3 3 3 3h10.4c1.7 0 3-1.3 3-3V20.6c0-1.7-1.3-3-3-3H9.6c.5-4.4 3.2-8.2 7.4-10.8L13.6 0zm24 0c-7.4 4.6-11.8 11.4-11.8 19.8V31c0 1.7 1.3 3 3 3h10.4c1.7 0 3-1.3 3-3V20.6c0-1.7-1.3-3-3-3h-5.6c.5-4.4 3.2-8.2 7.4-10.8L37.6 0z" />
                            </svg>
                            <p class="rec-quote-text">{{ $item['quote'] }}</p>
                        </div>

                        <div class="rec-author-row">
                            <div class="rec-author-avatar" aria-hidden="true">{{ $item['initials'] }}</div>
                            <div>
                                <h3 class="rec-author-name">{{ $item['name'] }}</h3>
                                <p class="rec-author-affil">{{ $item['affiliation'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. SECTION 2: IASSW AWARDS & HONORS (2-COLUMN GRID) --}}
    <section class="rec-awards-section" id="awards-honors">
        <div class="rec-container">
            <div class="rec-sec-header-left">
                <div class="rec-pill-badge">Honouring Distinction</div>
                <h2 class="rec-sec-title" style="margin-bottom: 0;">IASSW Awards &amp; Honours</h2>
            </div>

            <div class="rec-awards-grid">
                {{-- Card 1: Katherine Kendall Award --}}
                <article class="rec-award-card">
                    <div class="rec-award-iconbox rec-award-iconbox--blue" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L13.8 5.6L17.8 6.2L14.9 9L15.6 13L12 11.1L8.4 13L9.1 9L6.2 6.2L10.2 5.6L12 2Z"
                                fill="#0b5394" />
                            <path d="M8 14H16L15 19H9L8 14Z" fill="#0b5394" />
                            <rect x="7" y="20" width="10" height="2" rx="1" fill="#0b5394" />
                        </svg>
                    </div>
                    <h3 class="rec-award-title">Katherine Kendall Award</h3>
                    <p class="rec-award-desc">
                        Named in honour of Honorary President Katherine A. Kendall, this prestigious award recognises
                        individuals who have made outstanding contributions to international social work education.
                    </p>
                </article>

                {{-- Card 2: Distinguished Educator Honors --}}
                <article class="rec-award-card">
                    <div class="rec-award-iconbox rec-award-iconbox--blue" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="#0b5394">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                    </div>
                    <h3 class="rec-award-title">Distinguished Educator Honours</h3>
                    <p class="rec-award-desc">
                        Recognising exceptional leadership, curriculum development, and advocacy for human rights and social
                        justice across member schools worldwide.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- 5. SECTION 3: DIRECTORY ENTRY COUNTS TABLE --}}
    <section class="rec-directory-section" id="directory-counts">
        <div class="rec-container">
            <h2 class="rec-directory-heading">Directory Entry Counts</h2>

            @php
                $directoryRows = [
                    ['category' => 'School Members', 'count' => 470, 'slug' => 'school'],
                    ['category' => 'Individual Members', 'count' => 250, 'slug' => 'individual'],
                    ['category' => 'Individual Life Members', 'count' => 61, 'slug' => 'life'],
                    ['category' => 'Affiliate Members', 'count' => 8, 'slug' => 'affiliate'],
                    ['category' => 'Student Members', 'count' => 8, 'slug' => 'student'],
                ];
                $directoryBaseUrl = auth()->check() ? route('members.portal') : route('member.login');
            @endphp

            <div class="rec-table-wrap">
                <table class="rec-dir-table">
                    <thead>
                        <tr>
                            <th scope="col" class="col-category">Membership Directory Category</th>
                            <th scope="col" class="col-count">Active Entry Count</th>
                            <th scope="col" class="col-action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($directoryRows as $row)
                            <tr>
                                <td>{{ $row['category'] }}</td>
                                <td>{{ $row['count'] }}</td>
                                <td>
                                    <a href="{{ $directoryBaseUrl }}?category={{ $row['slug'] }}" class="rec-dir-link">
                                        View Directory
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 6. SECTION 4: SEARCH THE GLOBAL MEMBER DIRECTORIES CTA BANNER --}}
    <section class="rec-portal-cta-section">
        <div class="rec-portal-cta-bg" aria-hidden="true"></div>
        <div class="rec-portal-cta-inner">
            <div class="rec-portal-pill">Member Portal</div>
            <h2 class="rec-portal-title">Search the Global Member Directories</h2>
            <p class="rec-portal-desc">
                Are you a member looking to connect with partner institutions, faculty members, or global peers? Log in to
                access the full searchable member database.
            </p>
            <div class="rec-portal-btns">
                <a href="{{ route('members.join') }}" class="btn-rec-gold">Join IASSW Today</a>
                <a href="{{ url('/') }}" class="btn-rec-gold">Back to Home</a>
            </div>
        </div>
    </section>
@endsection
