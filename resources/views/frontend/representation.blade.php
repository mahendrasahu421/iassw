@extends('layouts.master')
@section('title', 'Global Representation and United Nations Partnerships – IASSW AIETS')
@section('meta_description', 'Discover how IASSW collaborates with five continental regional associations and maintains official consultative status at the United Nations since 1947.')

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'IASSW_Global_Representation_UN_Partnership.svg',
        'h1b' => 'Global Representation and United Nations Partnerships',
        'p' =>
            'Connecting schools of social work, regional associations, and global delegates across Africa, Asia-Pacific, Europe, Latin America, and North America with active representation at the United Nations since 1947.',
        'btns' => [['Regional Associations', '#regions'], ['United Nations Status', '#un-status']],
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    <div class="about-breadcrumbs-strip">
        <div class="container about-breadcrumbs-inner">
            <ul class="about-breadcrumbs-list" aria-label="Breadcrumb">
                <li>
                    <a href="{{ url('/') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            <polyline points="9 22 9 12 15 12 15 22" />
                        </svg>
                        Home
                    </a>
                </li>
                <li class="about-breadcrumbs-separator">/</li>
                <li>
                    <a href="{{ url('/about') }}">About Us</a>
                </li>
                <li class="about-breadcrumbs-separator">/</li>
                <li class="about-breadcrumbs-current">Global Representation and United Nations Partnerships</li>
            </ul>

            <span class="about-breadcrumbs-badge">
                🌍 International Presence
            </span>
        </div>
    </div>

    {{-- ================= 2. A TRULY GLOBAL ASSOCIATION (INTRO) ================= --}}
    <section class="sec sec-global-intro" id="global-association">
        <div class="container">
            <div class="global-assoc-header">
                <h2 class="global-assoc-title">A Truly Global Association</h2>
                <p class="global-assoc-desc">
                    IASSW’s global membership is organised into five regional associations, each operating as an independent body that advances social work education and represents its part of the world on the IASSW Board of Directors. Through regional collaboration and continuous UN advocacy, we champion human rights, social justice, and sustainable development.
                </p>
            </div>
        </div>
    </section>

    {{-- ================= 3. IASSW REGIONS & ASSOCIATIONS ================= --}}
    <section class="sec sec-regions-network" id="regions">
        <div class="container">
            <div class="regions-section-head">
                <span class="regions-network-pill">Regional Network</span>
                <h2 class="regions-section-title">IASSW Regions &amp; Associations</h2>
            </div>

            @php
                $regionalCouncils = [
                    [
                        'title' => 'Africa — ASSWA',
                        'desc' => 'Association for the Schools of Social Work in Africa (ASSWA) advances social work education across the continent, grounded in human rights and social justice. Sub-regional body: ASASWEI (South Africa).',
                        'footer_left' => 'President: Dr Corlie Gilomee',
                        'link_text' => 'Visit ASSWA &rarr;',
                        'url' => url('/regions/africa'),
                    ],
                    [
                        'title' => 'Asia-Pacific — APASWE',
                        'desc' => 'Asian and Pacific Association for Social Work Education (APASWE) represents ~283 member schools across ~20 countries and regions, promoting quality education and regional research.',
                        'footer_left' => 'President: Mohd Haizzan',
                        'link_text' => 'Visit APASWE &rarr;',
                        'url' => url('/regions/asia-pacific'),
                    ],
                    [
                        'title' => 'Europe — EASSW',
                        'desc' => 'Brings together 300+ schools and universities across Europe. Sub-regional bodies include NASSW (Nordic) and EEsRASSW (Eastern Europe). Represents education with the European Commission.',
                        'footer_left' => 'President: Christos Panagiotopoulos',
                        'link_text' => 'Visit EASSW &rarr;',
                        'url' => url('/regions'),
                    ],
                    [
                        'title' => 'Latin America — ALAEITS',
                        'desc' => 'Latin American Association of Education and Research in Social Work (ALAEITS) coordinates teaching and research across Latin America and the Caribbean in support of regional social struggles.',
                        'footer_left' => 'President: Dr Carmita Álvarez Santana',
                        'link_text' => 'Visit ALAEITS &rarr;',
                        'url' => url('/regions'),
                    ],
                    [
                        'title' => 'North America & Caribbean — NACASSW',
                        'desc' => 'North American and Caribbean Association of Schools of Social Work. Presidency rotates among Canada, the Caribbean, and the United States. Representatives include Halaevalu Vakalahi (CSWE) and Yvonne Woods (University of the Virgin Islands).',
                        'footer_left' => 'President: Golam Mathbor',
                        'link_text' => 'Visit NACASSW &rarr;',
                        'url' => url('/regions'),
                    ],
                ];
                $dohaNewsUrl = url('/news/iassw-strengthens-global-partnerships-through-a-successful-panel-discussion-at-the-second-world-summit-for-social-development-in-doha');
                $dohaDocUrl = asset('documents/doha-round-table-2-statement.docx');
            @endphp

            <div class="regions-cards-grid">
                @foreach ($regionalCouncils as $reg)
                    <article class="region-card">
                        <div class="region-card-body">
                            <div class="region-icon-box" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" fill="#0284c7" />
                                    <path d="M6 16c0-2.5 2.5-4 6-4s6 1.5 6 4" stroke="#0284c7" stroke-width="2"/>
                                    <rect x="4" y="17" width="16" height="3" rx="1.5" fill="#0284c7" />
                                </svg>
                            </div>
                            <h3 class="region-card-title">{{ $reg['title'] }}</h3>
                            <p class="region-card-desc">{{ $reg['desc'] }}</p>
                        </div>
                        <div class="region-card-footer">
                            <span class="region-card-meta">{{ $reg['footer_left'] }}</span>
                            <a class="region-card-link" href="{{ $reg['url'] }}">
                                {!! $reg['link_text'] !!}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 4. IASSW UN REPRESENTATION (ORIGINAL HEADER & PHOTO CARDS + STRUCTURED DEC 23 CONTENT) ================= --}}
    <style>
        .un-details-stack {
            max-width: 1080px;
            margin: 50px auto 0;
            display: flex;
            flex-direction: column;
            gap: 28px;
            text-align: left;
        }
        .un-detail-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 26px rgba(15, 23, 42, 0.05);
        }
        .un-detail-accent {
            height: 4px;
            background: linear-gradient(90deg, #0c4c81 0%, #0284c7 65%, #38bdf8 100%);
        }
        .un-detail-accent--gold {
            background: linear-gradient(90deg, #061a47 0%, #0c4c81 55%, #f4a724 100%);
        }
        .un-detail-accent--teal {
            background: linear-gradient(90deg, #0f766e 0%, #0d9488 60%, #2dd4bf 100%);
        }
        .un-detail-inner {
            padding: 32px 36px;
        }
        .un-detail-card--featured {
            background: linear-gradient(145deg, #f5f9ff 0%, #ffffff 60%, #fffdf5 100%);
            border-color: #bfdbfe;
        }
        .un-detail-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }
        .un-detail-meta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 13px;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .un-detail-meta--gold {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .un-detail-meta--teal {
            background: #ccfbf1;
            color: #115e59;
        }
        .un-detail-card h3 {
            margin: 0 0 14px;
            font-size: clamp(19px, 2.2vw, 23px);
            font-weight: 800;
            color: #0b2247;
            line-height: 1.28;
            letter-spacing: -0.01em;
        }
        .un-detail-card p {
            margin: 0 0 14px;
            font-size: 15px;
            line-height: 1.74;
            color: #334155;
        }
        .un-detail-card p:last-child { margin-bottom: 0; }

        /* NGO Committee pills */
        .un-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 18px 0 22px;
        }
        .un-topic-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #f1f5f9;
            border: 1px solid #dbe4ee;
            color: #1e3a5f;
            font-size: 12.5px;
            font-weight: 600;
        }
        .un-topic-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0284c7;
        }

        /* Guiding policy bar */
        .un-policy-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin: 16px 0 22px;
        }
        .un-policy-item {
            flex: 1 1 240px;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.5;
        }
        .un-policy-item strong {
            display: block;
            color: #0b2247;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 2px;
        }

        /* Current Representatives grid */
        .un-subhead {
            margin: 22px 0 12px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #0c4c81;
        }
        .un-reps-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        .un-rep-chip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-top: 3px solid #0c4c81;
            border-radius: 12px;
            padding: 15px 16px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #334155;
        }
        .un-rep-chip--main {
            background: #fffdf5;
            border-color: #fde68a;
            border-top-color: #f4a724;
        }
        .un-rep-chip strong {
            display: block;
            color: #0b2247;
            font-size: 14px;
            margin-bottom: 4px;
        }
        .un-rep-tag {
            display: inline-block;
            margin-top: 6px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 11px;
            font-weight: 700;
        }
        .un-geneva-note {
            margin-top: 16px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            color: #075985;
            font-size: 13.5px;
            line-height: 1.55;
        }

        /* Doha full statement expandable box */
        .un-rt2-panel {
            margin-top: 22px;
            padding: 24px 26px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .un-rt2-panel[hidden] { display: none !important; }
        .un-rt2-panel h4 {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 800;
            color: #0b2247;
        }
        .un-rt2-session {
            margin: 0 0 16px;
            font-size: 14px;
            color: #475569;
            font-style: italic;
            line-height: 1.55;
        }
        .un-rt2-orgs {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin: 8px 0 18px;
        }
        .un-rt2-org-pill {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.35;
        }
        .un-rt2-text {
            font-size: 14.8px;
            line-height: 1.78;
            color: #1e293b;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
        }

        /* Quote box for April 22 Hearing */
        .un-detail-quote {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #0c4c81;
            border-radius: 0 12px 12px 0;
            padding: 20px 24px;
            margin: 16px 0 20px;
        }
        .un-detail-quote ul {
            list-style: disc outside !important;
            margin: 10px 0 14px 22px !important;
            padding: 0 !important;
        }
        .un-detail-quote li {
            list-style-type: disc !important;
            margin-bottom: 8px;
            font-size: 14.8px;
            line-height: 1.65;
            color: #334155;
        }

        /* Signature box */
        .un-detail-sig {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 14px;
            line-height: 1.55;
            color: #475569;
        }
        .un-detail-sig strong {
            color: #0b2247;
            font-size: 15px;
        }

        /* Action buttons */
        .un-detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
        }
        .un-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 19px;
            border-radius: 9px;
            background: #0c4c81;
            color: #ffffff !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            border: 1px solid #0c4c81;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .un-detail-btn:hover {
            background: #093b66;
            border-color: #093b66;
            transform: translateY(-1px);
        }
        .un-detail-btn--gold {
            background: #f4a724;
            border-color: #f4a724;
            color: #061a47 !important;
        }
        .un-detail-btn--gold:hover {
            background: #e09612;
            border-color: #e09612;
            color: #061a47 !important;
        }
        .un-detail-btn--outline {
            background: #ffffff;
            color: #0c4c81 !important;
            border: 1px solid #bfdbfe;
        }
        .un-detail-btn--outline:hover {
            background: #eff6ff;
            border-color: #7dd3fc;
            color: #0c4c81 !important;
        }

        /* Event highlights strip for WSWD card */
        .un-event-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 16px 0 22px;
        }
        .un-event-stat {
            background: #f0fdfa;
            border: 1px solid #99f6e4;
            border-radius: 12px;
            padding: 12px 14px;
        }
        .un-event-stat small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0f766e;
            margin-bottom: 3px;
        }
        .un-event-stat strong {
            display: block;
            font-size: 14.5px;
            font-weight: 800;
            color: #0b2247;
            line-height: 1.3;
        }

        /* Doha linked news preview card */
        .un-doha-news-card {
            margin-top: 20px;
            padding: 18px 20px;
            border-radius: 13px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .un-doha-news-card h4 {
            margin: 0 0 4px;
            font-size: 15.5px;
            font-weight: 700;
            color: #0b2247;
            line-height: 1.35;
        }
        .un-doha-news-card span {
            font-size: 12.5px;
            color: #64748b;
        }

        @media (max-width: 960px) {
            .un-reps-grid, .un-event-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .un-detail-inner { padding: 22px 20px; }
            .un-reps-grid, .un-event-stats { grid-template-columns: 1fr; }
            .un-rt2-panel { padding: 18px 16px; }
            .un-detail-quote { padding: 16px 16px; }
        }
    </style>

    <section class="sec sec-un-representation" id="un-status">
        <div class="container">
            {{-- Original Section Header --}}
            <div class="un-rep-header">
                <span class="un-rep-pill">UN Consultative NGO Status Since 1947</span>
                <h2 class="un-rep-title">IASSW UN Representation</h2>
                <p class="un-rep-desc">
                    The International Association of Schools of Social Work (IASSW) is a non-governmental organisation that has held consultative status with the United Nations Economic and Social Council (ECOSOC) since 1947 and was among the earliest non-governmental organisations to be granted this status. IASSW maintains teams of representatives in New York and Geneva.
                </p>
                <p class="un-rep-named">
                    <strong>Main Representative to the UN (New York):</strong> Dr. Lynne M. Healy &mdash; University of Connecticut School of Social Work.
                </p>
            </div>

            {{-- Original 2-Column Photo Cards --}}
            <div class="un-rep-cards-grid">
                {{-- Card 1: New York --}}
                <article class="un-rep-card">
                    <div class="un-rep-card-media">
                        <img src="{{ asset('images/un-new-york.png') }}" alt="UN Representation — New York" loading="lazy">
                    </div>
                    <div class="un-rep-card-body">
                        <h3 class="un-rep-card-title">UN Representation &mdash; New York</h3>
                        <p class="un-rep-card-desc">
                            Active engagement with ECOSOC sessions, NGO committees (Migration, Women, Social Development, Mental Health, Aging, Working Group on Girls), and policy advocacy.
                        </p>
                    </div>
                    <div class="un-rep-card-footer">
                        <a href="#un-mandate" class="un-rep-card-link">
                            Explore Mandate &amp; Team &rarr;
                        </a>
                    </div>
                </article>

                {{-- Card 2: Bangkok --}}
                <article class="un-rep-card">
                    <div class="un-rep-card-media">
                        <img src="{{ asset('images/un-bangkok.png') }}" alt="UN Representation — Bangkok" loading="lazy">
                    </div>
                    <div class="un-rep-card-body">
                        <h3 class="un-rep-card-title">UN Representation &mdash; Bangkok</h3>
                        <p class="un-rep-card-desc">
                            Regional UN ESCAP collaboration and Asia-Pacific social welfare policy advocacy.
                        </p>
                    </div>
                    <div class="un-rep-card-footer">
                        <a href="{{ url('/partnerships') }}" class="un-rep-card-link">
                            Visit Details &rarr;
                        </a>
                    </div>
                </article>
            </div>

            {{-- Structured Cards for Dec 23 Lynne Healy Revisions & Doha Statement --}}
            <div class="un-details-stack">

                {{-- 1. Mandate, NGO Committees, Partners & Current Representatives --}}
                <article class="un-detail-card" id="un-mandate">
                    <div class="un-detail-accent"></div>
                    <div class="un-detail-inner">
                        <div class="un-detail-top">
                            <span class="un-detail-meta">UN Headquarters &bull; New York &amp; Geneva</span>
                            <span class="un-detail-meta un-detail-meta--gold">Consultative Status Since 1947</span>
                        </div>
                        <h3>Mandate, NGO Committees &amp; Current UN Representatives</h3>
                        <p>
                            The IASSW representatives at United Nations (UN) headquarters in New York are active in NGO committees and participate in UN meetings. As permitted through our consultative status with ECOSOC, representatives attend UN meetings of interest to IASSW, organise side events at UN Commissions, including the Commission on Social Development, the Commission on the Status of Women, and the High Level Political Forum, submit policy statements for the Association, and advocate for social work values and priorities. Members participate actively in NGO Committees including the Committees on Migration, Women, Social Development, Mental Health, Aging, the Working Group on Girls and other bodies that focus on children.
                        </p>

                        <div class="un-chip-row" aria-label="Active NGO Committees">
                            <span class="un-topic-pill">Migration</span>
                            <span class="un-topic-pill">Women</span>
                            <span class="un-topic-pill">Social Development</span>
                            <span class="un-topic-pill">Mental Health</span>
                            <span class="un-topic-pill">Aging</span>
                            <span class="un-topic-pill">Working Group on Girls &amp; Children</span>
                        </div>

                        <p>
                            These committee memberships provide additional opportunities for co-sponsorship of side events with other NGOs, and involvement in advocacy with member states on global policy issues. In our work, the team often collaborates with the International Council on Social Welfare (ICSW) and the International Federation of Social Workers (IFSW). We are guided by the mission and policy statements of the IASSW, especially the Global Agenda for Social Work and Social Development (IASSW &amp; IFSW, 2012) and the Global Social Work Statement of Ethical Principles (IASSW &amp; IFSW, 2018), and report regularly to the Board of Directors.
                        </p>

                        <div class="un-policy-bar">
                            <div class="un-policy-item">
                                <strong>Key Collaborators</strong>
                                International Council on Social Welfare (ICSW) &amp; International Federation of Social Workers (IFSW)
                            </div>
                            <div class="un-policy-item">
                                <strong>Guiding Frameworks</strong>
                                Global Agenda for Social Work &amp; Social Development (2012) &bull; Statement of Ethical Principles (2018)
                            </div>
                        </div>

                        <div class="un-subhead">Current Volunteer UN Representatives (New York)</div>
                        <div class="un-reps-grid">
                            <div class="un-rep-chip">
                                <strong>Fordham University</strong>
                                Shirley Gatenio-Gabel<br>Marciana Popescu
                            </div>
                            <div class="un-rep-chip">
                                <strong>Hunter College</strong>
                                Martha Bragin
                            </div>
                            <div class="un-rep-chip">
                                <strong>Rutgers University</strong>
                                Rebecca Davis
                            </div>
                            <div class="un-rep-chip un-rep-chip--main">
                                <strong>University of Connecticut</strong>
                                Rebecca Thomas<br>Catherine Medina<br>Lynne Healy
                                <div><span class="un-rep-tag">Main Representative</span></div>
                            </div>
                        </div>

                        <div class="un-geneva-note">
                            <strong>Geneva Representation:</strong> IASSW is currently exploring a replacement for the previous representative in Geneva, who has left academia.
                        </div>
                    </div>
                </article>

                {{-- 2. Featured Doha Round Table 2 Joint Statement + Full Inline Reader + Internal News Link --}}
                <article class="un-detail-card un-detail-card--featured" id="doha-statement">
                    <div class="un-detail-accent un-detail-accent--gold"></div>
                    <div class="un-detail-inner">
                        <div class="un-detail-top">
                            <span class="un-detail-meta un-detail-meta--gold">5 November 2025 &bull; Doha, Qatar</span>
                            <span class="un-detail-meta">Second World Summit for Social Development</span>
                        </div>
                        <h3>Joint Statement at Round Table 2 of the Second World Summit for Social Development, Doha</h3>
                        <p>
                            IASSW, in collaboration with international social work and social development organisations and academic institutions, contributed a joint statement to Round Table 2 of the Second World Summit for Social Development in Doha.
                        </p>
                        <p>
                            The statement emphasised the importance of integrated and effective social policies, smarter social spending, investment in the care and support pillar, and strengthening the social development workforce to advance just, inclusive and sustainable development.
                        </p>

                        <div class="un-detail-actions">
                            <button type="button" class="un-detail-btn un-detail-btn--gold" id="toggleRt2Btn" aria-expanded="false" aria-controls="rt2FullStatement">
                                Read Full Statement &darr;
                            </button>
                            <a href="{{ $dohaDocUrl }}" class="un-detail-btn" download>
                                Download Statement (.docx)
                            </a>
                        </div>

                        {{-- Expandable Full Round Table 2 Statement (from attached Word doc) --}}
                        <div class="un-rt2-panel" id="rt2FullStatement" hidden>
                            <h4>Round Table 2: Interventions from the Floor</h4>
                            <div style="font-size:13px;font-weight:700;color:#0c4c81;margin-bottom:8px;">5 November 2025</div>
                            <p class="un-rt2-session">
                                <strong>Title of the session:</strong> “Assessing progress and addressing gaps and challenges in the implementation of the commitments of the Copenhagen Declaration on Social Development and its Programme of Action and giving momentum towards the implementation of the 2030 Agenda for Sustainable Development”
                            </p>

                            <div style="font-size:12.5px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;color:#475569;">Submitted by</div>
                            <div class="un-rt2-orgs">
                                <span class="un-rt2-org-pill">International Association of Schools of Social Work</span>
                                <span class="un-rt2-org-pill">International Council for Social Welfare</span>
                                <span class="un-rt2-org-pill">International Consortium for Social Development</span>
                                <span class="un-rt2-org-pill">International Federation of Social Workers</span>
                                <span class="un-rt2-org-pill">Centre for Social Development in Africa, University of Johannesburg</span>
                                <span class="un-rt2-org-pill">Centre for Social Development, Washington University</span>
                                <span class="un-rt2-org-pill">Danish Centre for Welfare Studies, University of Southern Denmark</span>
                                <span class="un-rt2-org-pill">ICSD member, Social Work and Social Development Research Alliance, Charles Sturt University, Australia</span>
                            </div>

                            <div class="un-rt2-text">
                                <p>
                                    In the face of multiple crises, transitions and resource constraints, the question is no longer whether to reform social policy, but <em>how</em> to design social policy in ways that are both integrated and effective. In many countries, the composition and level of public spending do not reflect long-term development priorities and implementation challenges that could close the gap between policy intentions and outcomes. This can be improved by enhancing the <strong>quality of spending</strong> by making it <em>smarter</em>. This entails: 1) Making investments in human capital that could yield measurable economic and social returns. 2) Recognising that smarter spending could redirect resources to education, health, mental health, social protection and housing, benefiting particularly left behind populations. There is an urgent need to recognise and integrate the social and community service sectors as a core component of the care and support pillar — alongside other social and economic sectors. Such a holistic and integrated approach could improve the quality of life of the population in all its human dimensions. It could also reduce vulnerability, build resilience, and empower individuals, communities and societies. Investing in the care and support pillar is therefore not a peripheral cost but is a vital and worthy investment creating a virtuous cycle of inclusive growth and development. Greater investments are needed in strengthening the social development workforce and in promoting decent work. Finally, <strong>enhancing complementarity in social spending</strong> through improving the synergies among the social, economic and environmental sectors is essential to foster innovation, build long-term productivity, and create the foundations for just, inclusive and sustainable development.
                                </p>
                            </div>
                        </div>

                        {{-- Linked Doha Panel Discussion News Article (Internal Route) --}}
                        <div class="un-doha-news-card">
                            <div style="flex:1 1 320px;">
                                <h4>IASSW Strengthens Global Partnerships through a Successful Panel Discussion at the Second World Summit for Social Development in Doha</h4>
                                <span>Global News Item &bull; 10 November 2025 &bull; Related Summit Coverage</span>
                            </div>
                            <a href="{{ $dohaNewsUrl }}" class="un-detail-btn un-detail-btn--outline">
                                Read Article &rarr;
                            </a>
                        </div>
                    </div>
                </article>

                {{-- 3. Statement at the Hearing Session on the Second World Social Development Summit --}}
                <article class="un-detail-card" id="hearing-statement">
                    <div class="un-detail-accent"></div>
                    <div class="un-detail-inner">
                        <div class="un-detail-top">
                            <span class="un-detail-meta">22 April 2025 &bull; UN Headquarters</span>
                            <span class="un-detail-meta">Official Hearing Statement</span>
                        </div>
                        <h3>Statement at the Hearing Session on the Second World Social Development Summit</h3>

                        <blockquote class="un-detail-quote">
                            <p>My name is Lynne Healy and I am the main representative to the UN for the International Association of Schools of Social Work. Our organisation has been accredited by ECOSOC since 1947 and is active across a number of areas at the UN, including Migration, Status of Women, Working Group on Girls, Aging, Mental Health, and Social Development. I am an active member of the NGO Committee for Social Development. Social work is a broad profession with expertise and involvements in many areas related to the Copenhagen pillars and commitments. Today, I want to focus on the third, and sometimes neglected, pillar of social integration. I commend the inclusion of social integration in the Food for Thought paper. In the current climate, an emphasis on social integration is crucial. Among the relevant and important statements that need to be retained and enhanced in the zero draft are:</p>
                            <ul>
                                <li>The need to reduce inequalities within and between countries. In spite of the commitments made in SDGs 5 and 10, inequality has worsened. This includes a worsening of gender inequality and the need to strengthen efforts to achieve gender equality in all areas.</li>
                                <li>Advancing measures to eliminate racism and discrimination. Hand in hand with this is the promise to address hate speech and disinformation. The growth in disinformation is hampering meaningful discussions and joint work to address pressing social problems. Hate speech and disinformation further strain social cohesion.</li>
                            </ul>
                            <p>I applaud the emphasis on human rights in the document. The SDGs have been criticised for muting the importance of human rights. It is essential to centre a human rights approach to development and to mine the valuable data on progress and shortcomings available through treaty body reviews.</p>
                            <p>The success of the Second World Social Summit as an event and perhaps even more so in implementation depends on meaningful involvement of NGOs and the wider civil society. The 1995 Copenhagen summit was a highly inclusive and participatory event. The international social work organisations played significant roles in this event. The IASSW encourages the co-facilitators to ensure avenues for meaningful NGO engagement in the remaining months leading up to the Summit, in the Summit itself, and in follow-up activities.</p>
                            <p>Finally, I support the call for strengthening the Commission for Social Development as the primary body for follow up on the Summit and more broadly on the social development agenda of the United Nations.</p>
                            <p>Thank you for this opportunity and know that we are anxious to hear soon from the co-facilitators on the means of engagement.</p>
                        </blockquote>

                        <div class="un-detail-sig">
                            <div>
                                <strong>Lynne M. Healy, Ph.D.</strong><br>
                                Main Representative to the UN, International Association of Schools of Social Work<br>
                                Board of Trustees Distinguished Professor Emerita, University of Connecticut School of Social Work, Hartford, CT
                            </div>
                            <a href="https://webtv.un.org/en/asset/k1l/k1lvx0bijs" target="_blank" rel="noopener noreferrer" class="un-detail-btn un-detail-btn--outline">
                                Watch on UN Web TV &rarr;
                            </a>
                        </div>
                    </div>
                </article>

                {{-- 4. World Social Work Day Celebrations at the United Nations, New York --}}
                <article class="un-detail-card" id="wswd-un">
                    <div class="un-detail-accent un-detail-accent--teal"></div>
                    <div class="un-detail-inner">
                        <div class="un-detail-top">
                            <span class="un-detail-meta un-detail-meta--teal">4 April 2025 &bull; New York</span>
                            <span class="un-detail-meta">Social Work Day at the UN</span>
                        </div>
                        <h3>World Social Work Day Celebrations at the United Nations, New York</h3>

                        <div class="un-event-stats">
                            <div class="un-event-stat">
                                <small>Date</small>
                                <strong>4 April 2025</strong>
                            </div>
                            <div class="un-event-stat">
                                <small>Attendance</small>
                                <strong>500+ Participants</strong>
                            </div>
                            <div class="un-event-stat">
                                <small>Venue</small>
                                <strong>UN HQ, New York</strong>
                            </div>
                            <div class="un-event-stat">
                                <small>Keynote</small>
                                <strong>Dr. Lynne Healy</strong>
                            </div>
                        </div>

                        <p>On April 4, 2025, the United Nations Headquarters in New York City buzzled with energy as over 500 individuals gathered for the highly anticipated Social Work Day at the UN. The event reflected on the rich history of social work within the UN and was a visionary look at its evolving role in today’s world. The day kicked off with warm and inspiring welcoming remarks from Dr. Shirley Gatenio Gabel, Co-Chair of the Planning Committee from IASSW, and Dr. Sergei Zelenev from ICSW. Their enthusiasm set the tone for an event filled with meaningful dialogue and purpose. Rebecca Thomas from IASSW-UConn, also part of the Planning Committee, contributed to the collaborative spirit of the event.</p>
                        <p>High-level UN representatives offered insights and reflections including Ambassador Omar Hilale of Morocco, Charles Katoanga from UN DESA, and Pär Liljert from the International Organization for Migration (IOM). Each speaker underscored the critical role of social work in advancing global well-being.</p>
                        <p>The highlight of the day was the keynote address delivered by Dr. Lynne Healy, who captivated attendees with her talk titled “Social Work at the United Nations: Looking Back to Go Forward.” She eloquently reminded us that the founders of the UN turned to social workers as essential peacebuilders during the aftermath of World War II, emphasising the profound impact our profession has had on shaping a better world.</p>
                        <p>Following this inspiring keynote, a dynamic panel discussion brought together thought leaders including Martha Bragin from IASSW &amp; Hunter College, Stephanie Asare from IFSW &amp; World Bank/NASW, and Gloria Kirwan from ICSW – Royal College of Surgeons in Ireland. They shared their incredible journeys and provided invaluable insights on diving into global projects with organisations like the World Bank, USAID, and UNICEF, inspiring attendees to envision their own paths in international social work.</p>
                        <p>The day concluded with an uplifting summary from Megan Fujita of CSWE, who encouraged everyone to hold onto hope for the future and to spread that hope to the communities they serve. This year’s theme beautifully intertwined historical reflection with forward-thinking strategies, inspiring us all to engage more deeply in global social work and advocacy within international policy. Social Work Day 2025 was not just an event; it was a celebration of resilience, community, and the promise of a better tomorrow through the power of social work!</p>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('toggleRt2Btn');
            var panel = document.getElementById('rt2FullStatement');
            if (!btn || !panel) return;
            btn.addEventListener('click', function () {
                var isHidden = panel.hasAttribute('hidden');
                if (isHidden) {
                    panel.removeAttribute('hidden');
                    btn.setAttribute('aria-expanded', 'true');
                    btn.innerHTML = 'Hide Full Statement &uarr;';
                } else {
                    panel.setAttribute('hidden', '');
                    btn.setAttribute('aria-expanded', 'false');
                    btn.innerHTML = 'Read Full Statement &darr;';
                }
            });
        });
    </script>
@endsection
