@extends('layouts.master')
@section('title', 'The IASSW Statement on Social Work Research – IASSW AIETS')
@section('meta_description', 'Approved by the IASSW Research Committee and adopted by the IASSW General Assembly in Panama on 4 April 2024.')

@section('content')
    @include('partials.hero', [
        'img' => 'about-hero.svg',
        'h1b' => 'The IASSW Statement on Social Work Research',
        'p' => 'Approved by the IASSW Research Committee and adopted by the IASSW General Assembly in Panama on 4 April 2024.',
        'btns' => [['Back to Research Committee', route('about.committees.show', 'research-committee')], ['Explore All Committees', url('/about/committees')]],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Committees & Taskforces', 'url' => url('/about/committees')],
            ['label' => 'IASSW Statement on Social Work Research'],
        ],
        'badge' => 'Adopted 4 April 2024',
        'badgeIcon' => '📑',
    ])

    <style>
        .rs-section {
            padding: 56px 0 76px;
            background: #f8fafc;
        }
        .rs-card {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 42px 46px;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        }
        .rs-meta-banner {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 4px solid #0c4c81;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 28px;
            color: #0c4c81;
            font-size: 15px;
            font-style: italic;
            font-weight: 600;
        }
        .rs-card p {
            color: #1e293b;
            font-size: 16px;
            line-height: 1.85;
            margin: 0 0 18px;
        }
        .rs-card ul {
            margin: 0 0 22px;
            padding-left: 24px !important;
            list-style: disc outside !important;
            list-style-type: disc !important;
            color: #1e293b;
            font-size: 15.5px;
            line-height: 1.8;
        }
        .rs-card ul li {
            list-style: disc outside !important;
            list-style-type: disc !important;
            margin-bottom: 10px;
        }
        .rs-footer-bar {
            margin-top: 32px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            align-items: center;
        }
        .rs-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #0c4c81;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 20px;
            border-radius: 8px;
        }
        .rs-back-btn:hover { background: #07355c; }
        @media (max-width: 768px) {
            .rs-card { padding: 26px 20px; }
        }
    </style>

    <section class="rs-section">
        <div class="container">
            <article class="rs-card">
                <div class="rs-meta-banner">
                    Approved by the IASSW Research Committee and adopted by the IASSW General Assembly in Panama on 4 April 2024.
                </div>

                <p>
                    Following its core mandate of promoting and enhancing social work education and training globally, IASSW is committed to strengthening social work research (SWR). This Statement is aligned with the social development aims of the <em>Global Definition of Social Work</em> (2014), jointly adopted by IASSW and IFSW, and takes into account the United Nations Sustainable Development Goals (2015) and related global and local challenges.
                </p>

                <p>
                    Given social work’s commitment to sociopolitical, economic and environmental justice, human rights, and working towards more egalitarian societies, social work researchers cannot remain entirely neutral and uninvolved. Research endeavours are further guided by the <em>Global Social Work Statement of Ethical Principles</em> (2018), the <em>Global Standards for Social Work Education and Training</em> (2020) and the <em>Global Agenda for Social Work and Social Development</em> (2012). These frameworks affirm that the principles of human rights, social justice, respect for diversities and contextual relevance provide social work with its mandate. Social work research maintains a critical stance even in relation to these value-based principles.
                </p>

                <p>
                    The purpose of social work research is to develop knowledge, theory, social policies, practice interventions and evaluation in support of the mission and purposes of social work as a practice-based profession and scientific field. Specifically, social work research serves multiple purposes for the profession, policymakers, communities and social work clients, including:
                </p>

                <ul>
                    <li>encouraging and facilitating an understanding of individual, interpersonal, social, socioeconomic and structural issues and their resulting challenges and consequences;</li>
                    <li>promoting the assessment of the needs and resources of people in their natural, built, socioeconomic, ecological, cultural, religious and sociopolitical environments and within changing local, regional and global contexts;</li>
                    <li>informing the development, implementation and evaluation of programmes, new problem-solving approaches, services and policies, especially those affecting marginalised, vulnerable and oppressed populations;</li>
                    <li>enhancing social well-being and quality of life, promoting sustainable development, and advancing human rights and social, economic and environmental justice;</li>
                    <li>assessing the status, structural composition, service-delivery role and impact of social work service organisations within the broader national socioeconomic context and in relation to other service entities; and</li>
                    <li>encouraging social work theory development and new approaches to social work research.</li>
                </ul>

                <p>
                    Social work research activities are ultimately mechanisms for promoting survival, growth, evaluation, theory development and excellence in social work practice, services and education. Such research is underpinned by the principles of critical social research, empowerment, social justice, decolonisation, indigenisation and human rights. It also critically recognises the interconnectedness of neoliberal, colonial and Western ideologies with the ever-changing contexts in which social work takes place.
                </p>

                <p>
                    Recognising the practice–teaching–research nexus in social work means that research must form an integral part of social work education at undergraduate, graduate, postgraduate and postdoctoral levels. It is essential for practice to be informed by research and for research to contribute to theory development. It is equally important that lessons from practice are incorporated into research and teaching endeavours.
                </p>

                <p>
                    Overcoming divisions between education and research and between research and practice, and bringing together teaching, research, community engagement and field education in meaningful ways, are crucial elements of social work research.
                </p>

                <p>
                    Contextually responsive and relevant research must inform pedagogical strategies and outcomes and contribute to building a research- and evidence-informed professional culture.
                </p>

                <p>
                    Social work research upholds the ethical standards of scientific inquiry and aims to promote social justice, individual and community well-being, and human dignity as core values underlying human rights and social responsibility. The principles of doing no harm, maintaining confidentiality and safely managing personal information are crucial. The ethical stance in social work research promotes the best interests of society, clients, and vulnerable, oppressed and/or disadvantaged groups and calls for participatory approaches in education, research and practice.
                </p>

                <p>
                    Social work research strives to maintain sound methodological principles by using a wide variety of methodologies and methods and embracing plurality, diversity, multiple realities or truths, co-production, and different ways of investigating and knowing. Critical analysis of different contexts of inquiry, informed by diverse epistemologies and incorporating qualitative, quantitative, multimethod and mixed-method research approaches, is essential in social work research.
                </p>

                <p>
                    Drawing on multimethod, comparative, interdisciplinary, transdisciplinary and international approaches, social work research generates critical and innovative knowledge. It encourages innovative and creative research methods and methodologies and seeks to address challenges facing the profession in collaboration with communities, individuals, academia and civil society.
                </p>

                <p>
                    Social work research favours research and knowledge generation through practice and action. Consequently, social work research, knowledge implementation and dissemination occur within dynamic and dialectical networks that bring together social work educators, researchers, practitioners, students, professionals, policymakers and service users. The dissemination of social work research is an important part of learning, teaching, stakeholder feedback and strengthening the profession.
                </p>

                <div class="rs-footer-bar">
                    <a href="{{ route('about.committees.show', 'research-committee') }}" class="rs-back-btn">&larr; Back to Research Committee</a>
                    <span style="font-size:14px; color:#64748b;">
                        Enquiries: <a href="mailto:communication@iassw-aiets.org" style="color:#0284c7; font-weight:600;">communication@iassw-aiets.org</a>
                    </span>
                </div>
            </article>
        </div>
    </section>
@endsection
