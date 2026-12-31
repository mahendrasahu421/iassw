<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class AboutUsContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update Presidents (exact terms & names from Antoinette's About Us table, British English)
        $presidentsUpdates = [
            ['match' => 'Katherine',   'sort' => 1,  'name' => 'Katherine A. Kendall',       'term' => 'Honorary President (1978–2010)', 'country' => 'United States',                'tag' => 'Honorary President'],
            ['match' => 'Salomon',     'sort' => 2,  'name' => 'Alice Salomon',              'term' => '1928/29–1946',                   'country' => 'Germany; later United States', 'tag' => 'Founding President'],
            ['match' => 'Sand',        'sort' => 3,  'name' => 'René Sand',                  'term' => '1946–1953',                      'country' => 'Belgium',                      'tag' => ''],
            ['match' => 'Jongh',       'sort' => 4,  'name' => 'Jan Floris de Jongh',        'term' => '1954–1961',                      'country' => 'Netherlands',                  'tag' => ''],
            ['match' => 'Younghusband','sort' => 5,  'name' => 'Dame Eileen Younghusband',   'term' => '1961–1968',                      'country' => 'United Kingdom',               'tag' => ''],
            ['match' => 'Stein',       'sort' => 6,  'name' => 'Herman D. Stein',            'term' => '1968–1976',                      'country' => 'United States',                'tag' => ''],
            ['match' => 'Huws Jones',  'sort' => 7,  'name' => 'Robin Huws Jones',           'term' => '1976–1980',                      'country' => 'United Kingdom',               'tag' => ''],
            ['match' => 'Schiller',    'sort' => 8,  'name' => 'Heinrich Schiller',          'term' => '1980–1988',                      'country' => 'Germany',                      'tag' => ''],
            ['match' => 'Garber',      'sort' => 9,  'name' => 'Ralph Garber',               'term' => '1988–1996',                      'country' => 'Canada',                       'tag' => ''],
            ['match' => 'Dominelli',   'sort' => 10, 'name' => 'Lena Dominelli',             'term' => '1996–2004',                      'country' => 'United Kingdom',               'tag' => ''],
            ['match' => 'Tasse',       'sort' => 11, 'name' => 'Abye Tasse',                 'term' => '2004–2008',                      'country' => 'Ethiopia',                     'tag' => ''],
            ['match' => 'Yuen',        'sort' => 12, 'name' => 'Angelina Yuen',              'term' => '2008–2012',                      'country' => 'Hong Kong',                    'tag' => ''],
            ['match' => 'Nadkarni',    'sort' => 13, 'name' => 'Vimla Nadkarni',             'term' => '2012–2016',                      'country' => 'India',                        'tag' => ''],
            ['match' => 'Campanini',   'sort' => 14, 'name' => 'Annamaria Campanini',        'term' => '2016–2024',                      'country' => 'Italy',                        'tag' => 'Immediate Past President'],
        ];

        $existingPresidents = Content::where('type', 'president')->get();
        foreach ($presidentsUpdates as $pu) {
            $row = $existingPresidents->first(fn($r) => stripos((string) ($r->data['name'] ?? ''), $pu['match']) !== false);
            if ($row) {
                $d = is_array($row->data) ? $row->data : [];
                $d['name'] = $pu['name'];
                $d['term'] = $pu['term'];
                $d['country'] = $pu['country'];
                if ($pu['tag'] !== '') {
                    $d['tag'] = $pu['tag'];
                }
                if ($pu['match'] === 'Katherine') {
                    $d['text'] = 'In recognition of her exceptional contribution to IASSW and social work education globally, Katherine A. Kendall served as Honorary President from 1978 to 2010.';
                }
                $row->data = $d;
                $row->sort = $pu['sort'];
                $row->save();
            }
        }

        // 2. Seed all 6 Standing Committees in EXACT Official Sequence (British English)
        Content::where('type', 'committee')->delete();

        $committees = [
            [
                'title' => 'Global Standards Committee',
                'subtitle' => 'Advancing the Global Standards for Social Work Education and Training',
                'slug' => 'global-standards-committee',
                'intro' => "Guided by IASSW’s vision — “Excellence in social work education, research and scholarship across the globe, in pursuit of a more just and equitable world” — the Global Standards Committee contributes to realising this vision through the dissemination, implementation, contextualisation, continuous development and scholarly use of the Global Standards for Social Work Education and Training (GSSWET 2020).\n\nThe Committee supports the GSSWET as a globally shared framework for quality enhancement, curriculum development and educational innovation. It recognises cultural and linguistic diversity, local epistemologies and realities, and national educational regulations. Through a counter-hegemonic approach, the Committee values diverse knowledge systems and promotes knowledge exchange, capacity-building, partnerships and evidence-informed practice across regions and institutions.",
                'scope_heading' => 'Scope of Work',
                'scope_body' => 'The Committee works across diverse educational and regional contexts. Its scope includes educational quality; curriculum and pedagogical development; research and scholarship; digital and blended learning; peer learning and review; multilingual accessibility; and collaboration with educational institutions, regional bodies and relevant international partners.',
                'does_heading' => 'What the Committee Does',
                'does_bullets' => implode("\n", [
                    'promotes awareness, understanding and contextually appropriate implementation of the Global Standards;',
                    'supports quality enhancement through curriculum development, reflection, self-assessment, peer learning and review;',
                    'facilitates knowledge exchange and capacity-building among students, social work educators and practitioners, people and communities with lived experience, educational institutions, professional associations and other relevant partners;',
                    'advances research, scholarship and innovation in social work education, including digital and blended learning;',
                    'strengthens collaboration among IASSW structures, regional and national associations, universities, IFSW and other relevant organisations and networks; and',
                    'contributes to the review and continuing development of the Global Standards in response to emerging issues, experiences and developments in social work education.',
                ]),
                'extra_heading' => '',
                'extra_body' => '',
                'activities_heading' => 'Activities and Resources',
                'activities_intro' => "The Committee's activities and resources will include, where relevant:",
                'activities_bullets' => implode("\n", [
                    'international and regional webinars, seminars and conference presentations;',
                    'e-learning modules, teaching resources and pedagogical guidance;',
                    'peer-review, self-assessment and quality-enhancement tools;',
                    'multilingual materials, shared terminology and translation guidance;',
                    'scholarly publications, special issues, edited volumes and other research outputs;',
                    'implementation experiences and good-practice case studies from different regions;',
                    'partnerships and joint academic activities with regional and institutional partners; and',
                    'technical guidance and recommendations supporting the future development or revision of the GSSWET.',
                ]),
                'cta_heading' => '',
                'cta_text' => '',
                'cta_link_label' => '',
                'cta_link_url' => '',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
            [
                'title' => 'International Projects Committee',
                'subtitle' => 'Advancing international collaboration through funded projects',
                'slug' => 'international-projects-committee',
                'intro' => "The International Projects Committee supports the development of international and cross-cultural collaboration in social work education, research, policy and practice. It oversees IASSW’s funding processes for projects that advance the Association’s mission, respond to regional and global priorities and generate relevant and transferable knowledge and resources.\n\nThe Committee encourages innovative collaboration among schools of social work and other partners across countries and regions. It also supports jointly funded initiatives undertaken with IASSW’s regional associations and partner organisations. This includes jointly funded collaborative research with the European Association of Schools of Social Work (EASSW).",
                'scope_heading' => '',
                'scope_body' => '',
                'does_heading' => 'What the Committee Does',
                'does_bullets' => implode("\n", [
                    "contributes to developing calls for proposals aligned with IASSW's mission, strategic priorities and available funding;",
                    "coordinates, where relevant, joint calls for proposals and project selection processes with IASSW's regional associations and other partners;",
                    'reviews project proposals against the applicable eligibility and funding criteria;',
                    'assesses the quality, relevance, innovation, feasibility and expected outcomes of proposed projects;',
                    'considers the international and cross-cultural nature of the collaboration, the diversity of participating partners and the potential transferability of project outcomes;',
                    "promotes regional and thematic diversity within IASSW's portfolio of funded projects;",
                    'makes recommendations to the IASSW Board on projects to be funded within approved budgetary limits;',
                    'oversees project progress, reporting and compliance with funding requirements;',
                    'reviews academic, activity and financial reports submitted by funded projects;',
                    'promotes the dissemination and application of project findings, resources and other outputs;',
                    "ensures that IASSW's contribution is appropriately acknowledged in publications and materials arising from funded projects;",
                    'coordinates with the Communications and Publications Committee to strengthen the visibility and accessibility of project activities and outputs; and',
                    'draws lessons from completed projects to inform future funding priorities and processes.',
                ]),
                'extra_heading' => '',
                'extra_body' => '',
                'activities_heading' => 'Activities and Outputs',
                'activities_intro' => "The Committee's activities and outputs will include, where relevant:",
                'activities_bullets' => implode("\n", [
                    'calls for proposals for international projects and collaborative research;',
                    'jointly funded calls and collaborative projects with regional associations and partner organisations;',
                    'application guidelines, eligibility criteria and assessment processes;',
                    'peer review and assessment of submitted proposals;',
                    'recommendations to the Board on the allocation of project funding;',
                    'communication with successful applicants regarding implementation and reporting requirements;',
                    'monitoring of project progress, expenditure and agreed outputs;',
                    'review of interim progress reports and final academic and financial reports;',
                    'summaries, reports and resources arising from funded projects;',
                    'dissemination of project outcomes through the IASSW website, publications, conferences, webinars and other platforms;',
                    'records of funded and completed projects;',
                    'reporting on the regional and thematic reach of IASSW-funded projects; and',
                    'recommendations for strengthening future international project funding and collaboration.',
                ]),
                'cta_heading' => 'International Projects and Funding Opportunities',
                'cta_text' => 'Current calls for proposals, eligibility requirements, application procedures and reports from funded projects are available on the Research and Projects page.',
                'cta_link_label' => 'View funding opportunities and completed international projects',
                'cta_link_url' => '/research-projects',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
            [
                'title' => 'Research Committee',
                'subtitle' => 'Connecting research, education and practice globally',
                'slug' => 'research-committee',
                'intro' => "The IASSW Research Committee promotes the development, conduct and dissemination of social work research that strengthens social work education, practice, policy and social development globally. It works to create an interconnected research ecosystem in which research, education and practice are mutually reinforcing and collectively contribute to social justice, human rights and improved lives for individuals and communities.\n\nThe Committee recognises that research must inform social work practice and education, while knowledge and experience arising from practice, communities and people with lived experience must inform research and teaching. Its work values diverse epistemologies, local and Indigenous knowledge, culturally responsive approaches and methodological diversity.",
                'scope_heading' => '',
                'scope_body' => '',
                'does_heading' => 'What the Committee Does',
                'does_bullets' => implode("\n", [
                    'strengthens the place of research within social work education, practice and policy;',
                    'promotes the integration of research, teaching, field education, practice and community engagement;',
                    'supports ethical, participatory, contextually relevant and justice-oriented approaches to research;',
                    'encourages methodological and epistemological diversity, including Indigenous and local knowledge and knowledge grounded in lived experience;',
                    'facilitates collaboration and knowledge exchange among researchers, educators, practitioners, policymakers, students, communities and people who use social work services;',
                    'promotes the dissemination and application of research findings through publications, conferences and digital platforms;',
                    'supports international and cross-regional research networks and partnerships;',
                    'advocates for funding and resources that strengthen social work research and education;',
                    'recognises excellence in research and in the integration of research, education and practice;',
                    'supports the preservation and accessibility of social work research knowledge; and',
                    'identifies emerging research priorities relevant to social work education and global social challenges.',
                ]),
                'extra_heading' => '',
                'extra_body' => '',
                'activities_heading' => 'Activities and Outputs',
                'activities_intro' => "The Committee's activities and outputs will include, where relevant:",
                'activities_bullets' => implode("\n", [
                    'research dialogues, seminars, webinars and conference activities;',
                    'international and cross-regional research networks and collaborative projects;',
                    'research capacity-building initiatives;',
                    'scholarly publications, special issues and edited volumes;',
                    'resources supporting research-informed education, practice and policy;',
                    'knowledge-mobilisation activities that make research accessible to diverse audiences;',
                    'advocacy and recommendations concerning research funding and resources;',
                    'initiatives recognising research excellence and preserving research knowledge; and',
                    'recommendations on emerging research priorities and opportunities for collaboration.',
                ]),
                'cta_heading' => 'IASSW Statement on Social Work Research',
                'cta_text' => "The Committee's work is guided by the IASSW Statement on Social Work Research, approved by the IASSW Research Committee and adopted by the IASSW General Assembly in Panama on 4 April 2024.",
                'cta_link_label' => 'Read the IASSW Statement on Social Work Research',
                'cta_link_url' => '/about/research-statement',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
            [
                'title' => 'Committee on Human Rights, Social Justice and Global Solidarity',
                'subtitle' => 'Advancing principled dialogue and transformative action',
                'slug' => 'human-rights-committee',
                'intro' => "The Human Rights, Social Justice and Global Solidarity Committee brings together representatives from IASSW’s five regions and the IASSW Executive. It provides sustained, principled and informed guidance on global atrocities, injustices and human rights violations, supporting IASSW to respond ethically, transparently and consistently with its social work values.\n\nThe Committee promotes contextual understanding, constructive dialogue and solidarity across IASSW’s diverse global membership. Its work seeks to unite rather than divide, recognise power imbalances and create space for different perspectives, experiences and knowledge systems.",
                'scope_heading' => '',
                'scope_body' => '',
                'does_heading' => 'What the Committee Does',
                'does_bullets' => implode("\n", [
                    'monitors and contextualises emerging global injustices, crises and human rights concerns relevant to social work and social work education;',
                    'promotes epistemic justice by recognising Global South, Indigenous and local knowledge systems and the knowledge of people with lived experience;',
                    'facilitates inclusive dialogue and constructive debate across countries and regions;',
                    'examines the implications of global issues for social work education, research, policy and practice;',
                    'supports educators and practitioners in preparing students for justice-oriented social work, peacebuilding, conflict transformation and ethical responses to displacement, violence and humanitarian crises;',
                    'promotes the integration of human rights, social justice and global solidarity into curricula, pedagogy, research and field education;',
                    'collaborates with IASSW committees, Special Interest Groups, regional bodies and relevant partners; and',
                    'identifies opportunities for research, collective action and focused task groups.',
                ]),
                'extra_heading' => 'Position Statements and Transformative Action',
                'extra_body' => "The Committee develops contextually informed and inclusive position statements on global issues requiring an IASSW response. These statements are grounded in social work ethics and human rights principles and consider the implications for social work education, research and practice.\n\nWhere appropriate, position statements are accompanied by calls to action that encourage dialogue, cross-regional collaboration and transformative engagement.",
                'activities_heading' => 'Activities and Outputs',
                'activities_intro' => "The Committee's activities and outputs will include, where relevant:",
                'activities_bullets' => implode("\n", [
                    'position statements and calls to action;',
                    'dialogue forums, webinars, podcasts and conference activities;',
                    'opportunities to share experiences and perspectives across countries and regions;',
                    'educational resources, case studies and guidance for curricula, pedagogy, research and field education;',
                    'collaborative teaching and research initiatives; and',
                    'recommendations for further research, collective action or the establishment of focused task groups.',
                ]),
                'cta_heading' => '',
                'cta_text' => '',
                'cta_link_label' => '',
                'cta_link_url' => '',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
            [
                'title' => 'Communications and Publications Committee',
                'subtitle' => "Coordinating IASSW’s publications, communications and global visibility",
                'slug' => 'communications-and-publications-committee',
                'intro' => "The Communications and Publications Committee coordinates IASSW’s communications, publications, website content and organisational visibility. It works to ensure that information published by IASSW is accurate, current, accessible and aligned with the Association’s mission, values and global identity.",
                'scope_heading' => 'Scope of Work',
                'scope_body' => implode("\n", [
                    "The Committee operates through portfolios, each led by a portfolio coordinator and team. The Chair, Co-chair and portfolio coordinators collectively constitute the overarching Committee. Collectively, the Committee's scope includes:",
                    "Strategic Communications and Planning :: Communications strategy, President's Update, annual calendar and coordination of major organisational messaging",
                    'Website and Digital Content :: Website structure, content placement, updating, accessibility, review and archiving',
                    'Publications and Editorial Coordination :: Social Dialogue, SpringerBriefs, International Social Work, the IASSW Annual Report and other publication initiatives',
                    'Conferences, Webinars and Events :: Communication planning, promotion, digital resources and events, including World Social Work Day',
                    'Projects, Research and Partnership Visibility :: Visibility of funded projects, research outputs and partnerships, including acknowledgement of IASSW support',
                    'Brand, Marketing and Visual Identity :: IASSW logo use, visual identity, templates, promotional materials and marketing resources',
                    'Monitoring, Evaluation and Reach :: Communications analytics, relevance, audience reach, regional representation and reporting',
                    'Multilingual Accessibility :: Coordination with the Language Committee on multilingual content and inclusive communication',
                ]),
                'does_heading' => '',
                'does_bullets' => '',
                'extra_heading' => '',
                'extra_body' => '',
                'activities_heading' => '',
                'activities_intro' => '',
                'activities_bullets' => '',
                'cta_heading' => '',
                'cta_text' => '',
                'cta_link_label' => '',
                'cta_link_url' => '',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
            [
                'title' => 'Language Committee',
                'subtitle' => 'Advancing linguistic inclusion and equitable participation',
                'slug' => 'language-committee',
                'intro' => 'The Language Committee promotes linguistic inclusion across IASSW and supports the Association in implementing its Language Policy at all levels. It advises on multilingual access, participation, translation priorities, quality assurance and the responsible use of language technologies.',
                'scope_heading' => '',
                'scope_body' => '',
                'does_heading' => 'What the Committee Does',
                'does_bullets' => implode("\n", [
                    'highlights the importance of linguistic inclusion and encourages implementation of the Language Policy throughout IASSW;',
                    'works with IASSW officers to identify and prioritise documents and website content for translation;',
                    "advises on the use of IASSW's official languages and relevant regional languages;",
                    'supports quality-assurance processes for translations, including appropriate review, updating and acknowledgement of translators and reviewers;',
                    'promotes opportunities for members to participate and contribute in languages other than English;',
                    'participates in planning IASSW conferences and other events to identify translation and interpretation needs;',
                    'advises event organisers on multilingual plenaries, workshops, presentations, abstracts and participant support;',
                    'supports the distribution of guidance to speakers and presenters on linguistically inclusive communication;',
                    'advises on the appropriate and responsible use of AI-assisted translation, interpretation, captioning and other language technologies;',
                    'promotes human review of official translations for linguistic accuracy, contextual relevance and consistency with social work terminology;',
                    'recommends safeguards concerning privacy, confidentiality, copyright, bias and the use of sensitive information in language technologies;',
                    'contributes to the development and periodic updating of implementation guidelines for multilingual and AI-assisted communication; and',
                    'monitors the implementation of the Language Policy and recommends improvements in response to changing needs, resources and technologies.',
                ]),
                'extra_heading' => '',
                'extra_body' => '',
                'activities_heading' => 'Activities and Outputs',
                'activities_intro' => "The Committee's activities and outputs will include, where relevant:",
                'activities_bullets' => implode("\n", [
                    'guidance and recommendations on the responsible use and human review of AI-assisted translation and other language technologies;',
                    'recommendations on priorities for translating key IASSW documents and digital content;',
                    'coordination with translators, language reviewers and social work educators to ensure translation quality;',
                    'guidance on multilingual communication and participation;',
                    'recommendations to event organisers on official and regional language provision;',
                    'support for multilingual submissions, presentations and knowledge exchange;',
                    "periodic review of language needs across IASSW's regions and membership; and",
                    'recommendations to the Board on the implementation and further development of the Language Policy.',
                ]),
                'cta_heading' => 'IASSW Language Policy',
                'cta_text' => "The Committee's work is guided by the IASSW Language Policy.",
                'cta_link_label' => 'Read the IASSW Language Policy',
                'cta_link_url' => '/resources?q=Language+Policy',
                'chair' => '',
                'co_chair' => '',
                'contact_email' => 'communication@iassw-aiets.org',
            ],
        ];

        foreach ($committees as $idx => $item) {
            Content::create([
                'type' => 'committee',
                'data' => $item,
                'sort' => $idx + 1,
                'published' => true,
                'published_at' => now(),
            ]);
        }

        // 3. Seed Joint IASSW–IFSW Taskforces & Introduction
        Setting::set(
            'about_taskforces_intro',
            'Two joint taskforces, comprising representatives of IASSW and IFSW, are working collaboratively on two major initiatives: developing AI-related standards linked to the Global Standards for Social Work Education and Training (2020) and reviewing the Global Social Work Statement of Ethical Principles (2018). Their work began in December 2026 and will involve extensive consultation with IASSW and IFSW members globally, as well as with other relevant stakeholders. Each taskforce will submit its proposed substantive output, together with an accompanying report documenting the process, consultations and recommendations. The outputs will be presented to the IASSW and IFSW Boards in Paris in June 2028 for consideration and finalisation.',
            'about'
        );

        Content::where('type', 'taskforce')->delete();

        $taskforces = [
            [
                'title' => 'Joint IASSW–IFSW Taskforce on AI and the Global Standards',
                'slug' => 'taskforce-ai-global-standards',
                'body' => "The Taskforce is examining the implications of artificial intelligence and related emerging digital developments for social work education and training.\n\nIt will develop proposed AI-related standards as an addendum to the Global Standards for Social Work Education and Training (GSSWET). It will also identify where targeted additions or cross-references could strengthen the existing Standards and connect them with the proposed addendum. An accompanying report will document the process and consultations undertaken.",
            ],
            [
                'title' => 'Joint IASSW–IFSW Taskforce on the Global Social Work Statement of Ethical Principles',
                'slug' => 'taskforce-ethical-principles',
                'body' => "The Taskforce is undertaking a comprehensive review of the Global Social Work Statement of Ethical Principles, adopted in 2018. The review will preserve and build upon social work's fundamental values while addressing contemporary and emerging ethical issues, with particular attention to artificial intelligence and emerging technologies; war, armed conflict and political violence; and environmental and climate justice. Its principal outputs will be a proposed revised Global Social Work Statement of Ethical Principles and an accompanying report outlining the review process, principal issues considered, consultations undertaken, rationale for significant changes and recommendations for implementation and dissemination.",
            ],
        ];

        foreach ($taskforces as $idx => $tf) {
            Content::create([
                'type' => 'taskforce',
                'data' => $tf,
                'sort' => $idx + 1,
                'published' => true,
                'published_at' => now(),
            ]);
        }
    }
}
