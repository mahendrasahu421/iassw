@extends('layouts.master')
@section('title', 'Membership – International Association of Schools of Social Work (IASSW)')

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endpush

@section('content')
    @php
        $pillars = [
            [
                'num' => '1.',
                'title' => 'Governance & Participation',
                'desc' =>
                    'Participate directly in IASSW governance through international elections, regional councils, and voting at the biennial General Assembly.',
                'link_text' => 'Democratic Representation',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>',
            ],
            [
                'num' => '2.',
                'title' => 'Reduced Congress Fees',
                'desc' =>
                    'Receive significant registration fee reductions for the biennial IASSW World Congress on Social Work, Education and Social Development.',
                'link_text' => 'Up to 30% Congress Savings',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/></svg>',
            ],
            [
                'num' => '3.',
                'title' => 'Projects & Funds',
                'desc' =>
                    'Eligibility to apply for competitive IASSW project grants, curriculum innovation funding, cross-national research seed money, and regional study initiatives.',
                'link_text' => 'Grants up to $10,000 USD',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 15h2a2 2 0 1 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 17"/><path d="m7 21 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a2 2 0 0 0-2.8-2.8L13 15"/><circle cx="18" cy="5" r="3"/></svg>',
            ],
            [
                'num' => '4.',
                'title' => 'Worldwide Network',
                'desc' =>
                    'Connect with social work educators across 100+ nations through regional seminars, faculty exchanges, Special Interest Groups (SIGs), and collaborative networks.',
                'link_text' => '12 Global Special Interest Groups',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
            ],
            [
                'num' => '5.',
                'title' => 'UN Participation',
                'desc' =>
                    'Eligibility for nomination to represent IASSW at United Nations commissions and proceedings in New York, Geneva, Vienna, Nairobi, and Bangkok.',
                'link_text' => 'ECOSOC & UNICEF Advocacy',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="2" x2="22" y1="20" y2="20"/><line x1="12" x2="12" y1="4" y2="20"/><line x1="6" x2="6" y1="10" y2="20"/><line x1="18" x2="18" y1="10" y2="20"/><path d="m2 10 10-6 10 6"/></svg>',
            ],
            [
                'num' => '6.',
                'title' => 'Publications & Resources',
                'desc' =>
                    'Receive access to IASSW peer publications, the flagship international magazine Social Dialogue, curriculum guidelines, archives, and research databases.',
                'link_text' => 'Full Archive & Journal Access',
                'link_url' => route('members.why-join'),
                'svg' =>
                    '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
            ],
        ];

        $categories = [
            [
                'badge' => 'INSTITUTIONAL',
                'sub_tag' => 'GDP-Tiered',
                'icon_img' => asset('images/membership/school-membership.png'),
                'title' => 'School Membership',
                'desc' =>
                    'For university faculties, departments, colleges, and accredited institutions offering professional social work education diplomas, bachelors, masters, or doctorates.',
                'footer_left' => 'Institutional vote included',
                'link' => route('members.categories') . '#school',
            ],
            [
                'badge' => 'EDUCATOR / PRACTITIONER',
                'sub_tag' => 'GDP-Tiered',
                'icon_img' => asset('images/membership/individual-membership.png'),
                'title' => 'Individual Membership',
                'desc' =>
                    'For individual social work educators, researchers, deans, academic field instructors, and allied professionals engaged in tertiary social work education.',
                'footer_left' => 'Annual renewable',
                'link' => route('members.categories') . '#individual',
            ],
            [
                'badge' => 'INDIVIDUAL LIFE',
                'sub_tag' => 'Recommended',
                'icon_img' => asset('images/membership/life-membership.png'),
                'title' => 'Individual Life Membership',
                'desc' =>
                    'For distinguished educators and scholars seeking enduring lifetime involvement, sustained governance eligibility, and lifelong access to all publications.',
                'footer_left' => 'Institutional vote included',
                'link' => route('members.categories') . '#life',
            ],
            [
                'badge' => 'EDUCATOR / PRACTITIONER',
                'sub_tag' => 'GDP-Tiered',
                'icon_img' => asset('images/membership/affiliate-membership.png'),
                'title' => 'Affiliate Membership',
                'desc' =>
                    'For non-governmental organisations, social development institutes, field practicum agencies, and foundations sharing IASSW’s commitment to social development.',
                'footer_left' => 'Cross-sector cooperation',
                'link' => route('members.categories') . '#affiliate',
            ],
            [
                'badge' => 'EMERGING SCHOLARS',
                'sub_tag' => 'Subsidised',
                'icon_img' => asset('images/membership/student-membership.png'),
                'title' => 'Student Membership',
                'desc' =>
                    'For undergraduate, graduate, and doctoral students currently enrolled in verified degree-granting social work education programmes worldwide.',
                'footer_left' => 'Proof of enrolment needed',
                'link' => route('members.categories') . '#student',
            ],
        ];

        $figmaSteps = [
            ['01', 'Create Account', 'Register institutional or individual portal profile'],
            ['02', 'Complete Application', 'Provide institutional details & programme credentials'],
            ['03', 'Make Payment', 'Direct wire transfer, card, or invoice request'],
            ['04', 'Confirmation', 'Secretariat verifies status & issues official receipt'],
            ['05', 'Welcome to IASSW', 'Access global portal, voting keys, & resources'],
        ];

        $people = [
            [
                'badge' => 'KENDALL AWARDEE',
                'name' => 'Prof. Mariko Tanaka, Ph.D.',
                'org' => 'Sophia University, Tokyo • Asian & Pacific Region',
                'desc' =>
                    'Honoured with the Katherine A. Kendall Award for exceptional leadership in standardising cross-border clinical practicums across Southeast Asia.',
                'meta' => 'IASSW Member since 2004',
                'action' => 'Read Citation →',
                'img' => asset('images/member-1.png'),
            ],
            [
                'badge' => 'PROJECT LEAD',
                'name' => 'Dr. Kwame Mensah',
                'org' => 'University of Ghana, Legon • ASSWA Region',
                'desc' =>
                    'Directing the IASSW-funded initiative on Indigenous Pedagogies and Community-Led Climate Resilience in West Africa.',
                'meta' => 'Funded Project Grantee',
                'action' => 'View Project →',
                'img' => asset('images/member-2.png'),
            ],
            [
                'badge' => 'KENDALL AWARDEE',
                'name' => 'Prof. Elena Rostova',
                'org' => 'University of Helsinki • EASSW Region',
                'desc' =>
                    'Lead author of the updated 2025 Global Social Work Education Standards presented before the United Nations Commission on Social Development.',
                'meta' => 'UN Team Member',
                'action' => 'Read Briefing →',
                'img' => asset('images/member-3.png'),
            ],
        ];

        $faqs = [
            [
                'q' => 'How can I pay for a membership?',
                'a' => '<p class="mb-2">We provide multiple secure payment pathways:</p>
                    <ul class="mb-0 ps-3" style="line-height: 1.7;">
                      <li><strong>Credit / Debit Card:</strong> instant online checkout via secure payment gateway supporting Visa, MasterCard, and American Express.</li>
                      <li><strong>Institutional Bank Wire / SWIFT:</strong> For universities paying via direct electronic fund transfer. Our IBAN and SWIFT routing details will be generated upon invoice creation.</li>
                      <li><strong>Formal University Invoice:</strong> We issue stamped PDF invoices containing tax registration numbers and procurement references upon request.</li>
                    </ul>',
            ],
            [
                'q' => 'What should I do if I receive an error while signing up?',
                'a' =>
                    '<p class="mb-0">Refresh the page and try again. If the issue persists, please clear your browser cache or reach out to our Secretariat team with a screenshot and your registration details at <a href="mailto:secretariat@iassw-aiets.org" class="text-primary fw-semibold">secretariat@iassw-aiets.org</a>.</p>',
            ],
            [
                'q' => "What if I don't have an Invoice Number?",
                'a' =>
                    '<p class="mb-0">An official invoice number is automatically assigned immediately upon completing your online registration or renewal. If your institution requires a formal pro-forma invoice prior to issuing funds, please email <a href="mailto:finance@iassw-aiets.org" class="text-primary fw-semibold">finance@iassw-aiets.org</a> to request a stamped voucher within 48 hours.</p>',
            ],
            [
                'q' => 'How do the GDP-based fee tiers work?',
                'a' =>
                    '<p class="mb-0">IASSW categorises countries based on the latest Gross National Income (GNI) per capita index into progressive fee tiers. This ensures universities and scholars from lower-income and developing economies enjoy highly subsidised membership dues, safeguarding universal access to global academic resources.</p>',
            ],
            [
                'q' => 'How can I get help with institutional membership registration?',
                'a' =>
                    '<p class="mb-0">Our administrative secretariat is available Monday through Friday. Please email <a href="mailto:invoicing@iassw-aiets.org" class="text-primary fw-semibold">invoicing@iassw-aiets.org</a> or call +32 2 230 34 00 for personalized onboarding and invoice generation assistance.</p>',
            ],
        ];
    @endphp

    <style>
        /* =========================================================
         IASSW MEMBERSHIP PORTAL PAGE (FIGMA NODE 1221:5954)
         ========================================================= */

        /* Global Container and Typography */
        .members-page-wrapper {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            background: #ffffff;
        }

        .members-wrap {
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .badge-pill-light {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 50px;
            background: #eef5fc;
            color: #0284c7;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            letter-spacing: 0.3px;
        }

        .section-title {
            font-size: clamp(28px, 3.5vw, 36px);
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .section-desc {
            font-size: 15.5px;
            color: #64748b;
            line-height: 1.6;
            max-width: 740px;
        }

        /* 1. HERO SECTION */
        .members-hero {
            position: relative;
            min-height: 560px;
            display: flex;
            align-items: center;
            background: linear-gradient(90deg, rgba(8, 20, 48, 0.94) 0%, rgba(8, 20, 48, 0.82) 42%, rgba(8, 20, 48, 0.38) 78%, rgba(8, 20, 48, 0.15) 100%),
                url('{{ asset('images/Membership-IASSW.svg') }}') center right / cover no-repeat;
            padding: 90px 0 80px;
            
        }

        .members-hero-content {
            max-width: 620px;
            position: relative;
            z-index: 2;
        }

        .members-hero-title {
            color: #f59e0b;
            font-size: clamp(42px, 5.5vw, 60px);
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.08;
            margin-bottom: 18px;
        }

        .members-hero-sub {
            color: #ffffff;
            font-size: 18.5px;
            line-height: 1.6;
            font-weight: 400;
            margin-bottom: 32px;
            opacity: 0.95;
        }

        .members-hero-btns {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
        }

        .btn-hero-primary {
            background: #f4a724;
            color: #111827;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 26px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: none;
            box-shadow: 0 4px 12px rgba(244, 167, 36, 0.3);
        }

        .btn-hero-primary:hover {
            background: #e69500;
            color: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(244, 167, 36, 0.4);
        }

        .btn-hero-secondary {
            background: #ffffff;
            color: #0c4c81;
            font-weight: 700;
            font-size: 15px;
            padding: 12px 26px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: 1px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .btn-hero-secondary:hover {
            background: #f1f5f9;
            color: #0c4c81;
            transform: translateY(-2px);
        }

        /* 2. WHY JOIN IASSW (6 PILLARS) */
        .sec-why-join {
            padding: 80px 0;
            background: #ffffff;
        }

        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        @media (max-width: 991px) {
            .pillars-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .pillars-grid {
                grid-template-columns: 1fr;
            }
        }

        .pillar-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 26px 24px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .pillar-box:hover {
            border-color: #0284c7;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.1);
        }

        .pillar-icon-sq {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .pillar-box-title {
            font-size: 17.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            line-height: 1.35;
        }

        .pillar-box-desc {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            margin-bottom: 20px;
        }

        .pillar-box-footer {
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
            margin-top: auto;
        }

        .pillar-footer-link {
            font-size: 13.5px;
            font-weight: 600;
            color: #0284c7;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .pillar-footer-link:hover {
            color: #0369a1;
            text-decoration: underline;
        }

        /* 3. MEMBERSHIP CATEGORIES (5 CARDS) */
        .sec-categories {
            padding: 80px 0;
            background: #f8fafc;
        }

        .categories-grid-top {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        .categories-grid-bottom {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            max-width: 800px;
            margin: 0 auto;
        }

        @media (max-width: 991px) {

            .categories-grid-top,
            .categories-grid-bottom {
                grid-template-columns: repeat(2, 1fr);
                max-width: 100%;
            }
        }

        @media (max-width: 640px) {

            .categories-grid-top,
            .categories-grid-bottom {
                grid-template-columns: 1fr;
            }
        }

        .category-card-figma {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px 22px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .category-card-figma:hover {
            border-color: #0284c7;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.1);
        }

        .cat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cat-badge-gold {
            background: #e69500;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            padding: 3px 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .cat-sub-tag {
            color: #94a3b8;
            font-size: 12px;
            font-weight: 500;
        }

        .cat-icon-sq {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 16px 0 14px;
        }

        .cat-title {
            font-size: 18.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .cat-desc {
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.55;
            margin-bottom: 20px;
        }

        .cat-footer {
            border-top: 1px solid #f1f5f9;
            padding-top: 14px;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .cat-vote-status {
            color: #0284c7;
            font-size: 13px;
            font-weight: 500;
        }

        .cat-learn-more {
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.15s;
        }

        .cat-learn-more:hover {
            color: #0284c7;
            text-decoration: underline;
        }

        /* 4. SPLIT ACTION / TESTIMONIAL HUB */
        .sec-hub {
            padding: 80px 0;
            background: #ffffff;
        }

        .split-hub-container {
            display: grid;
            grid-template-columns: 460px 1fr;
            gap: 48px;
            align-items: center;
        }

        @media (max-width: 991px) {
            .split-hub-container {
                grid-template-columns: 1fr;
                gap: 36px;
            }
        }

        .quote-photo-card {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }

        .quote-photo-card img {
            height: 380px;
            width: 100%;
            object-fit: cover;
            display: block;
        }

        .quote-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 24px 22px 18px;
            background: linear-gradient(180deg, transparent 0%, rgba(217, 119, 6, 0.95) 75%);
        }

        .quote-text {
            color: #ffffff;
            font-size: 15px;
            font-style: italic;
            line-height: 1.5;
            font-weight: 500;
            margin-bottom: 8px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        .quote-author-link {
            color: #38bdf8;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .quote-author-link:hover {
            text-decoration: underline;
        }

        .invoice-request-box {
            background: #eef5fc;
            border-radius: 10px;
            padding: 18px 20px;
            margin-top: 16px;
        }

        .invoice-box-title {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .invoice-box-desc {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.5;
            margin: 0;
        }

        .portal-actions-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        @media (max-width: 640px) {
            .portal-actions-grid {
                grid-template-columns: 1fr;
            }
        }

        .action-portal-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }

        .badge-portal-tag {
            background: #0284c7;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            padding: 3px 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: inline-block;
            align-self: flex-start;
        }

        .portal-box-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin: 12px 0 8px;
        }

        .portal-box-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .btn-portal-action {
            background: #f59e0b;
            color: #0f172a;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 8px;
            padding: 10px 18px;
            text-align: center;
            display: block;
            width: 100%;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-portal-action:hover {
            background: #d97706;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* 5. FIVE SIMPLE STEPS WORKFLOW */
        .sec-steps {
            padding: 80px 0;
            background: #f8fafc;
        }

        .workflow-track-figma {
            position: relative;
            margin: 40px 0 20px;
        }

        .workflow-line-figma {
            position: absolute;
            top: 35px;
            left: 8%;
            right: 8%;
            height: 2px;
            background: #cbd5e1;
            z-index: 1;
        }

        .workflow-steps-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            position: relative;
            z-index: 2;
        }

        @media (max-width: 900px) {
            .workflow-steps-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 24px;
            }

            .workflow-line-figma {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .workflow-steps-grid {
                grid-template-columns: 1fr;
            }
        }

        .workflow-step-figma {
            text-align: center;
        }

        .workflow-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #0284c7;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        .workflow-step-figma.active .workflow-circle {
            background: #0284c7;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(2, 132, 199, 0.35);
        }

        .workflow-step-title {
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .workflow-step-desc {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.45;
        }

        /* 6. MEMBER RECOGNITION & ACHIEVEMENTS */
        .sec-recognition {
            padding: 80px 0;
            background: #ffffff;
        }

        .recog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        @media (max-width: 991px) {
            .recog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .recog-grid {
                grid-template-columns: 1fr;
            }
        }

        .recog-card-figma {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
            transition: all 0.25s ease;
        }

        .recog-card-figma:hover {
            border-color: #0284c7;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(2, 132, 199, 0.1);
        }

        .recog-img-wrap {
            position: relative;
            height: 220px;
            overflow: hidden;
            background: #f1f5f9;
        }

        .recog-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .recog-badge-top {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #e69500;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            padding: 3px 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .recog-card-body {
            padding: 20px 20px 14px;
            flex-grow: 1;
        }

        .recog-name {
            font-size: 17.5px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .recog-org {
            color: #0284c7;
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .recog-desc {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 0;
        }

        .recog-card-footer {
            border-top: 1px solid #f1f5f9;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .recog-meta {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }

        .recog-link {
            font-size: 12.5px;
            font-weight: 700;
            color: #0284c7;
            text-decoration: none;
            transition: color 0.15s;
        }

        .recog-link:hover {
            color: #0369a1;
            text-decoration: underline;
        }

        /* 7. FAQS SECTION */
        .sec-faq {
            padding: 80px 0;
            background: #f8fafc;
        }

        .faq-section-grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 48px;
        }

        @media (max-width: 991px) {
            .faq-section-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        .support-card-light {
            background: #eef5fc;
            border-radius: 12px;
            padding: 24px 22px;
        }

        .support-header-flex {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }

        .support-icon-sq {
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: #0284c7;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .support-card-title {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.3px;
            margin: 0;
        }

        .support-card-sub {
            font-size: 12px;
            color: #64748b;
        }

        .support-card-desc {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.55;
            margin: 14px 0 16px;
        }

        .support-card-contacts {
            border-top: 1px solid #dce8f5;
            padding-top: 14px;
            font-size: 12.5px;
            color: #0f172a;
            line-height: 1.8;
        }

        .support-card-contacts a {
            color: #0284c7;
            text-decoration: none;
            font-weight: 500;
        }

        .support-card-contacts a:hover {
            text-decoration: underline;
        }

        .info-footnote-box {
            background: #eef5fc;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.5;
            margin-top: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .faq-accordion-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 10px;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }

        .faq-accordion-btn {
            width: 100%;
            text-align: left;
            padding: 16px 20px;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            gap: 16px;
        }

        .faq-accordion-btn:hover {
            color: #0284c7;
        }

        .faq-accordion-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0284c7;
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .faq-accordion-content {
            display: none;
            padding: 0 20px 18px;
            font-size: 13.5px;
            color: #64748b;
            line-height: 1.6;
        }

        .faq-accordion-item.active .faq-accordion-content {
            display: block;
        }

        .faq-accordion-item.active .faq-accordion-icon {
            transform: rotate(45deg);
        }

        /* 8. GLOBAL CTA BANNER */
        .members-cta-banner {
            position: relative;
            background: #035397;
            padding: 85px 0;
            overflow: hidden;
            text-align: center;
        }

        .members-cta-map {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('{{ asset('images/member-banner-map.png') }}') center center / cover no-repeat;
            opacity: 0.16;
            pointer-events: none;
        }

        .members-cta-pill {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .members-cta-title {
            color: #ffffff;
            font-weight: 800;
            font-size: clamp(24px, 3.8vw, 36px);
            letter-spacing: -0.5px;
            text-transform: uppercase;
            margin-bottom: 14px;
            line-height: 1.25;
        }

        .members-cta-sub {
            color: rgba(255, 255, 255, 0.85);
            font-size: 15.5px;
            line-height: 1.6;
            max-width: 720px;
            margin: 0 auto 32px;
        }

        .members-cta-btns {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 16px;
        }

        .btn-cta-cyan {
            background: #38bdf8;
            color: #0f172a;
            font-weight: 700;
            font-size: 14.5px;
            padding: 12px 32px;
            border-radius: 8px;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-cta-cyan:hover {
            background: #7dd3fc;
            color: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.4);
        }

        .btn-cta-gold {
            background: #f59e0b;
            color: #0f172a;
            font-weight: 700;
            font-size: 14.5px;
            padding: 12px 32px;
            border-radius: 8px;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-cta-gold:hover {
            background: #d97706;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4);
        }
    </style>

    <div class="members-page-wrapper">

        <!-- ========================================================
           1. HERO SECTION (Figma Node 1221:5954)
           ======================================================== -->
        <section class="site-hero members-hero">
            <div class="members-wrap site-hero__frame">
                <div class="members-hero-content site-hero__copy">
                    <h1 class="members-hero-title">Membership</h1>
                    <p class="members-hero-sub">
                        Join a worldwide network of social work educators, professionals and organisations committed to
                        advancing social work education. We unite schools across five continents to foster academic quality,
                        human rights, and social justice.
                    </p>
                    <div class="members-hero-btns site-hero__actions">
                        <a href="{{ route('members.join') }}" class="btn-hero-primary">
                            Join / Renew Membership
                        </a>
                        <a href="#faq" class="btn-hero-secondary">
                            Membership FAQs
                        </a>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.breadcrumb', [
            'items' => [['label' => 'Members']],
            'badge' => 'Global Membership Network',
            'badgeIcon' => '🌍',
        ])

        <!-- ========================================================
           2. WHY JOIN IASSW? (6 Core Pillars)
           ======================================================== -->
        <section class="sec-why-join" id="why">
            <div class="members-wrap">
                <div style="text-align: center; margin-bottom: 48px;">
                    <span class="badge-pill-light">Global Impact &amp; Collegiality</span>
                    <h2 class="section-title">Why Join IASSW?</h2>
                    <p class="section-desc" style="margin: 0 auto;">
                        Membership connects people with a worldwide community of social work educators and provides
                        institutional development opportunities, scholarly publications, international project funding, and
                        participation in global forums.
                    </p>
                </div>

                <div class="pillars-grid">
                    @foreach ($pillars as $p)
                        <div class="pillar-box">
                            <div>
                                <div class="pillar-icon-sq">
                                    {!! $p['svg'] !!}
                                </div>
                                <h3 class="pillar-box-title">{{ $p['num'] }} {{ $p['title'] }}</h3>
                                <p class="pillar-box-desc">{{ $p['desc'] }}</p>
                            </div>
                            <div class="pillar-box-footer">
                                <a href="{{ $p['link_url'] }}" class="pillar-footer-link">{{ $p['link_text'] }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ========================================================
           3. MEMBERSHIP CATEGORIES (5 Core Pathways)
           ======================================================== -->
        <section class="sec-categories" id="categories">
            <div class="members-wrap">
                <div style="text-align: center; margin-bottom: 40px;">
                    <span class="badge-pill-light">Institutional &amp; Individual Pathways</span>
                    <h2 class="section-title">Membership Categories</h2>
                    <p class="section-desc" style="margin: 0 auto 8px;">
                        Choose the membership category that best fits your role or organisation.
                    </p>
                    <p style="color: #0284c7; font-size: 13.5px; font-weight: 600; margin: 0;">
                        Fees follow Country GDP tiers for global equity &amp; inclusion
                    </p>
                </div>

                <!-- Row 1: Top 3 Categories -->
                <div class="categories-grid-top">
                    @foreach (array_slice($categories, 0, 3) as $c)
                        <div class="category-card-figma">
                            <div>
                                <div class="cat-card-header">
                                    <span class="cat-badge-gold">{{ $c['badge'] }}</span>
                                    <span class="cat-sub-tag">{{ $c['sub_tag'] }}</span>
                                </div>
                                <div class="cat-icon-sq">
                                    <img src="{{ $c['icon_img'] }}" alt="{{ $c['title'] }}"
                                        style="width: 24px; height: 24px; object-fit: contain;">
                                </div>
                                <h3 class="cat-title">{{ $c['title'] }}</h3>
                                <p class="cat-desc">{{ $c['desc'] }}</p>
                            </div>
                            <div class="cat-footer">
                                <span class="cat-vote-status">{{ $c['footer_left'] }}</span>
                                <a href="{{ $c['link'] }}" class="cat-learn-more">Learn More &gt;</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Row 2: Bottom 2 Categories Centered -->
                <div class="categories-grid-bottom">
                    @foreach (array_slice($categories, 3, 2) as $c)
                        <div class="category-card-figma">
                            <div>
                                <div class="cat-card-header">
                                    <span class="cat-badge-gold">{{ $c['badge'] }}</span>
                                    <span class="cat-sub-tag">{{ $c['sub_tag'] }}</span>
                                </div>
                                <div class="cat-icon-sq">
                                    <img src="{{ $c['icon_img'] }}" alt="{{ $c['title'] }}"
                                        style="width: 24px; height: 24px; object-fit: contain;">
                                </div>
                                <h3 class="cat-title">{{ $c['title'] }}</h3>
                                <p class="cat-desc">{{ $c['desc'] }}</p>
                            </div>
                            <div class="cat-footer">
                                <span class="cat-vote-status">{{ $c['footer_left'] }}</span>
                                <a href="{{ $c['link'] }}" class="cat-learn-more">Learn More &gt;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ========================================================
           4. SPLIT ACTION / TESTIMONIAL & PORTAL HUB
           ======================================================== -->
        <section class="sec-hub">
            <div class="members-wrap">
                <div class="split-hub-container">
                    <!-- Left: Member Quote & Invoice Requests -->
                    <div>
                        <div class="quote-photo-card">
                            <img src="{{ asset('images/members-quote.png') }}" alt="IASSW Member Voice">
                            <div class="quote-overlay">
                                <p class="quote-text">&ldquo;Our collective capacity to safeguard human rights begins in our
                                    lecture halls and practicum placements.&rdquo;</p>
                                <a href="{{ route('members.why-join') }}" class="quote-author-link">IASSW Executive Board
                                    Statement</a>
                            </div>
                        </div>
                        <div class="invoice-request-box">
                            <h4 class="invoice-box-title">INSTITUTIONAL INVOICE REQUESTS</h4>
                            <p class="invoice-box-desc">Need an official formal pro-forma invoice for your university
                                procurement office or government finance board? Our secretariat processes bespoke requests
                                within 48 hours.</p>
                        </div>
                    </div>

                    <!-- Right: Why Join & Dual Action Hub -->
                    <div>
                        <span class="badge-pill-light">Global Impact &amp; Collegiality</span>
                        <h2 class="section-title" style="margin-top: 8px; margin-bottom: 12px;">Why Join IASSW?</h2>
                        <p class="section-desc" style="margin-bottom: 28px;">
                            Membership connects people with a worldwide community of social work educators and provides
                            institutional development opportunities, scholarly publications, international project funding,
                            and participation in global forums.
                        </p>

                        <div class="portal-actions-grid">
                            <!-- Card 1: Join IASSW -->
                            <div class="action-portal-box">
                                <div>
                                    <span class="badge-portal-tag">NEW MEMBERS</span>
                                    <h3 class="portal-box-title">JOIN IASSW</h3>
                                    <p class="portal-box-desc">Become a member and connect with a global network of social
                                        work educators, researchers and leaders.</p>
                                </div>
                                <a href="{{ route('members.join') }}" class="btn-portal-action">JOIN NOW</a>
                            </div>

                            <!-- Card 2: Renew Membership -->
                            <div class="action-portal-box">
                                <div>
                                    <span class="badge-portal-tag">EXISTING MEMBERS</span>
                                    <h3 class="portal-box-title">RENEW MEMBERSHIP</h3>
                                    <p class="portal-box-desc">Continue your connection with the IASSW community,
                                        uninterrupted voting status and journal access.</p>
                                </div>
                                <a href="{{ route('members.join') }}?action=renew" class="btn-portal-action">RENEW NOW</a>
                            </div>
                        </div>

                        <div
                            style="display: flex; align-items: center; gap: 8px; margin-top: 18px; color: #16a34a; font-size: 13px; font-weight: 500;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            <span>Instant digital receipt &amp; certificate of institutional standing provided upon
                                completion.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================
           5. FIVE SIMPLE STEPS TO GLOBAL MEMBERSHIP
           ======================================================== -->
        <section class="sec-steps">
            <div class="members-wrap">
                <div style="text-align: center; margin-bottom: 40px;">
                    <span class="badge-pill-light">Registration Workflow</span>
                    <h2 class="section-title">Five Simple Steps to Global Membership</h2>
                </div>

                <div class="workflow-track-figma">
                    <div class="workflow-line-figma"></div>
                    <div class="workflow-steps-grid">
                        @foreach ($figmaSteps as $idx => $step)
                            <div class="workflow-step-figma {{ $idx === 0 ? 'active' : '' }}">
                                <div class="workflow-circle">
                                    {{ $step[0] }}
                                </div>
                                <h4 class="workflow-step-title">{{ $step[1] }}</h4>
                                <p class="workflow-step-desc">{{ $step[2] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================
           6. MEMBER RECOGNITION & ACHIEVEMENTS
           ======================================================== -->
        <section class="sec-recognition" id="recognition">
            <div class="members-wrap">
                <div style="text-align: center; margin-bottom: 48px;">
                    <span class="badge-pill-light">Community Excellence</span>
                    <h2 class="section-title">Member Recognition &amp; Achievements</h2>
                    <p class="section-desc" style="margin: 0 auto;">
                        Discover the contributions, achievements and recognition of members across the global social work
                        education community.
                    </p>
                </div>

                <div class="recog-grid">
                    @foreach ($people as $idx => $p)
                        <div class="recog-card-figma">
                            <div>
                                <div class="recog-img-wrap">
                                    <img src="{{ $p['img'] }}" alt="{{ $p['name'] }}">
                                    <span class="recog-badge-top">{{ $p['badge'] }}</span>
                                </div>
                                <div class="recog-card-body">
                                    <h3 class="recog-name">{{ $p['name'] }}</h3>
                                    <div class="recog-org">{{ $p['org'] }}</div>
                                    <p class="recog-desc">{{ $p['desc'] }}</p>
                                </div>
                            </div>
                            <div class="recog-card-footer">
                                <span class="recog-meta">{{ $p['meta'] }}</span>
                                <a href="{{ route('members.recognition') }}" class="recog-link">{{ $p['action'] }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ========================================================
           7. MEMBERSHIP FAQS
           ======================================================== -->
        <section class="sec-faq" id="faq">
            <div class="members-wrap">
                <div class="faq-section-grid">
                    <!-- Left: Support Card & Info Footnote -->
                    <div>
                        <span class="badge-pill-light">Assistance &amp; Transparency</span>
                        <h2 class="section-title" style="font-size: 30px; margin-bottom: 12px;">Membership FAQs</h2>
                        <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin-bottom: 24px;">
                            Find answers to common procedural questions regarding payment mechanisms, registration
                            troubleshooting, institutional invoicing, and our global GDP equity system.
                        </p>

                        <div class="support-card-light">
                            <div class="support-header-flex">
                                <div class="support-icon-sq">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect width="20" height="16" x="2" y="4" rx="2" />
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="support-card-title">NEED SECRETARIAT SUPPORT?</h4>
                                    <span class="support-card-sub">IASSW Central Secretariat</span>
                                </div>
                            </div>
                            <p class="support-card-desc">
                                Our administrative officers are available Monday through Friday to issue invoices, verify
                                institutional credentials, and answer questions.
                            </p>
                            <div class="support-card-contacts">
                                <div><strong>Email:</strong> <a
                                        href="mailto:secretariat@iassw-aiets.org">secretariat@iassw-aiets.org</a></div>
                                <div><strong>Invoicing:</strong> <a
                                        href="mailto:finance@iassw-aiets.org">finance@iassw-aiets.org</a></div>
                            </div>
                        </div>

                        <div class="info-footnote-box">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0284c7"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                style="flex-shrink: 0; margin-top: 2px;">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 16v-4" />
                                <path d="M12 8h.01" />
                            </svg>
                            <span>IASSW uses the Gross National Income per capita index to ensure developing regions have
                                proportional and affordable fee schedules.</span>
                        </div>
                    </div>

                    <!-- Right: Accordion Items -->
                    <div>
                        @foreach ($faqs as $i => $item)
                            <div class="faq-accordion-item {{ $i === 0 ? 'active' : '' }}">
                                <button type="button" class="faq-accordion-btn">
                                    <span>{{ $item['q'] }}</span>
                                    <span class="faq-accordion-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" y1="8" x2="12" y2="16" />
                                            <line x1="8" y1="12" x2="16" y2="12" />
                                        </svg>
                                    </span>
                                </button>
                                <div class="faq-accordion-content">
                                    {!! $item['a'] !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================
           8. GLOBAL CTA BANNER
           ======================================================== -->
        <section class="members-cta-banner">
            <div class="members-cta-map"></div>
            <div class="members-wrap position-relative" style="z-index: 2;">
                <div class="members-cta-pill">
                    Global Fellowship of Schools &amp; Scholars
                </div>
                <h2 class="members-cta-title">
                    BE PART OF THE GLOBAL SOCIAL WORK EDUCATION COMMUNITY
                </h2>
                <p class="members-cta-sub">
                    Connect, participate and contribute to the future of social work education. Uniting institutions across
                    the globe to elevate human rights and curriculum innovation.
                </p>
                <div class="members-cta-btns">
                    <a href="{{ route('members.join') }}" class="btn-cta-cyan">
                        JOIN IASSW
                    </a>
                    <a href="{{ url('/contact') }}" class="btn-cta-gold">
                        CONTACT SECRETARIAT
                    </a>
                </div>
            </div>
        </section>

    </div>

    <!-- FAQ Accordion JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqButtons = document.querySelectorAll('.faq-accordion-btn');
            faqButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const item = this.closest('.faq-accordion-item');
                    const isActive = item.classList.contains('active');

                    document.querySelectorAll('.faq-accordion-item').forEach(other => {
                        if (other !== item) {
                            other.classList.remove('active');
                        }
                    });

                    if (isActive) {
                        item.classList.remove('active');
                    } else {
                        item.classList.add('active');
                    }
                });
            });
        });
    </script>
@endsection
