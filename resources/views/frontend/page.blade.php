@extends('layouts.master')
@section('title', ($navItem->page_title ?? $navItem->title) . ' – IASSW AIETS')
@section('meta_description', $navItem->page_subtitle ?? 'International Association of Schools of Social Work')

@section('content')
    {{-- Hero Section --}}
    @php
        $pageHeroMap = [
            'research-projects/funded-projects' => 'research-projects/IASSW-Grants-research-projects.svg',
            'research-projects/current-projects' => 'research-projects/Current-Projects-research-projects.svg',
            'research-projects/other-projects' =>
                'research-projects/IASSW-International-Projects-research-projects.svg',
            'partnerships/overview' => 'partnerships/partnerships-overview.svg',
            'partnerships/our-partners' => 'partnerships/our-partners-Patnership.svg',
            'partnerships/united-nations' => 'partnerships/united-nations-patneship.svg',
            'partnerships/global-partnerships' => 'partnerships/global-partnerships-Patnership.svg',
            'regions/europe' => 'iassw-regions/regions-europe.svg',
            'regions/latin-america' => 'iassw-regions/regions-latin-america.svg',
            'regions/north-america' => 'iassw-regions/regions-north-america.svg',
        ];
        $navSlugKey = trim((string) ($navItem->slug ?? ''), '/');
        $navUrlKey = trim((string) ($navItem->url ?? ''), '/');
        $pageHeroImg = $pageHeroMap[$navSlugKey] ?? ($pageHeroMap[$navUrlKey] ?? 'about-hero.svg');
    @endphp
    <section class="site-hero phero" style="--img:url('{{ asset('images/' . $pageHeroImg) }}')">
        <div class="wrap in site-hero__frame">
            @if (!empty($navItem->hero_badge))
                <span class="pill site-hero__badge">
                    {{ $navItem->hero_badge }}
                </span>
            @endif

            <h1>
                {{ $navItem->page_title ?? $navItem->title }}
            </h1>

            @if (!empty($navItem->page_subtitle))
                <p>
                    {{ $navItem->page_subtitle }}
                </p>
            @endif

            <div class="site-hero__actions">
                @if ($navItem->parent)
                    <a class="cta cta-o" href="{{ url($navItem->parent->url) }}">
                        ← Back to {{ $navItem->parent->title }}
                    </a>
                @else
                    <a class="cta cta-o" href="{{ url('/members') }}">
                        Join IASSW
                    </a>
                @endif
                <a class="cta cta-w" href="{{ url('/contact') }}">
                    Contact Secretariat
                </a>
            </div>
        </div>
    </section>

    {{-- Breadcrumbs & Access Bar --}}
    @php
        $roles = $navItem->roles ?? ['public'];
        $isPublic = in_array('public', $roles);
        $isMemberOnly = in_array('member', $roles) && !$isPublic;
        $pageBcItems = [];
        if ($navItem->parent) {
            $pageBcItems[] = ['label' => $navItem->parent->title, 'url' => url($navItem->parent->url)];
        }
        $pageBcItems[] = ['label' => $navItem->title];
        if ($isPublic) {
            $pageBcBadge = 'Public Access';
            $pageBcIcon = '🌐';
        } elseif ($isMemberOnly) {
            $pageBcBadge = 'Accredited Members';
            $pageBcIcon = '🔒';
        } else {
            $pageBcBadge = 'Authorised Access';
            $pageBcIcon = '🛡️';
        }
    @endphp
    @include('partials.breadcrumb', [
        'items' => $pageBcItems,
        'badge' => $pageBcBadge,
        'badgeIcon' => $pageBcIcon,
    ])

    {{-- Main Page Layout --}}
    <section class="sec" style="padding: 50px 0 80px; background: #fff;">
        <div class="wrap" style="display: grid; grid-template-columns: 320px 1fr; gap: 40px; align-items: start;">

            {{-- Sidebar --}}
            <aside style="display: flex; flex-direction: column; gap: 24px;">
                {{-- Sibling Menu Card --}}
                @if (isset($siblings) && $siblings->count() > 1)
                    <div
                        style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                        <div
                            style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; margin-bottom: 14px;">
                            {{ $navItem->parent ? $navItem->parent->title : 'Section Pages' }}
                        </div>
                        <ul
                            style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 4px;">
                            @foreach ($siblings as $sibling)
                                @php
                                    $isActive = $sibling->id === $navItem->id;
                                @endphp
                                <li>
                                    <a href="{{ url($sibling->url) }}"
                                        style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; border-radius: 8px; font-size: 14px; font-weight: {{ $isActive ? '700' : '500' }}; text-decoration: none; transition: all 0.2s; background: {{ $isActive ? '#0c4c81' : 'transparent' }}; color: {{ $isActive ? '#fff' : '#334155' }};">
                                        <span>{{ $sibling->title }}</span>
                                        @if ($isActive)
                                            <span style="font-size: 16px;">›</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Membership CTA Card --}}
                <div
                    style="background: linear-gradient(135deg, #0c4c81 0%, #1e3a8a 100%); color: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 4px 15px rgba(12,76,129,0.15);">
                    <span
                        style="background: rgba(255,255,255,0.2); font-size: 11px; text-transform: uppercase; font-weight: 700; padding: 4px 10px; border-radius: 20px; display: inline-block; margin-bottom: 12px;">
                        Global Community
                    </span>
                    <h3 style="font-size: 18px; font-weight: 700; margin: 0 0 8px; color: #fff;">Join IASSW Today</h3>
                    <p style="font-size: 13px; line-height: 1.6; color: rgba(255,255,255,0.85); margin-bottom: 18px;">
                        Become an accredited member institution or individual educator to access research grants, global
                        networks, and UN consultative forums.
                    </p>
                    <a href="{{ url('/members') }}" class="cta cta-o"
                        style="display: block; text-align: center; height: 42px; line-height: 42px; font-size: 13px; font-weight: 700; text-decoration: none;">
                        Explore Membership
                    </a>
                </div>

                {{-- Quick Contact Card --}}
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px;">
                    <h4 style="font-size: 15px; font-weight: 700; color: #1e293b; margin: 0 0 10px;">Questions or
                        Submissions?</h4>
                    <p style="font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 14px;">
                        Our international Secretariat is here to support academic institutions and researchers worldwide.
                    </p>
                    <a href="{{ url('/contact') }}"
                        style="color: var(--blue, #058cd9); font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <span>Contact Secretariat</span> →
                    </a>
                </div>
            </aside>

            {{-- Main Content Column --}}
            <article style="background: #fff; min-height: 500px;">
                @php
                    $matchedRegionRecord = null;
                    $currentPagePath = '/' . ltrim(trim((string) ($navItem->url ?? ($navItem->slug ?? ''))), '/');
                    if (str_starts_with($currentPagePath, '/regions/')) {
                        $matchedRegionRecord = \App\Models\Content::where('type', 'region')
                            ->where('published', true)
                            ->get()
                            ->first(function ($r) use ($currentPagePath) {
                                $ru = '/' . ltrim(trim((string) ($r->data['page_url'] ?? '')), '/');
                                return $ru !== '/' && strtolower($ru) === strtolower($currentPagePath);
                            });
                    }
                @endphp

                @if ($matchedRegionRecord)
                    @include('partials.region-profile-styles')
                    <div style="margin-bottom: 32px;">
                        @include('partials.region-profile-section', [
                            'regionRecord' => $matchedRegionRecord,
                            'showExploreLink' => false,
                        ])
                    </div>
                @endif

                @if (!empty($navItem->page_content))
                    {{-- Dynamic Database Content --}}
                    <div class="page-rendered-content" style="font-size: 16px; line-height: 1.8; color: #334155;">
                        {!! $navItem->page_content !!}
                    </div>
                @else
                    {{-- Rich Default Standalone Page Layout --}}
                    <div>
                        {{-- Introduction Section --}}
                        <div style="margin-bottom: 36px; padding-bottom: 28px; border-bottom: 1px solid #e2e8f0;">
                            <span class="pill" style="margin-bottom: 12px; display: inline-block;">
                                {{ $navItem->hero_badge ?? 'IASSW Global Initiative' }}
                            </span>
                            <h2
                                style="font-size: 28px; font-weight: 800; color: #0f172a; margin: 0 0 16px; line-height: 1.3;">
                                {{ $navItem->page_title ?? $navItem->title }}
                            </h2>
                            <p style="font-size: 17px; line-height: 1.7; color: #475569; margin: 0;">
                                {{ $navItem->page_subtitle ?? 'Advancing international standards and collaborative excellence across social work education, research, and policy development worldwide.' }}
                            </p>
                        </div>

                        {{-- Feature / Highlight Cards --}}
                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 36px;">
                            <div
                                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">🎓</div>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 8px;">Global
                                    Standards</h4>
                                <p style="font-size: 14px; line-height: 1.6; color: #64748b; margin: 0;">
                                    Aligned with UNESCO and international social development benchmarks to uphold teaching
                                    and curricular rigour.
                                </p>
                            </div>

                            <div
                                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">🌍</div>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 8px;">5 Global
                                    Regions</h4>
                                <p style="font-size: 14px; line-height: 1.6; color: #64748b; margin: 0;">
                                    Connecting Africa, Asia-Pacific, Europe, Latin America, and North America in
                                    collaborative leadership.
                                </p>
                            </div>

                            <div
                                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">🤝</div>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0 0 8px;">UN
                                    Consultative Status</h4>
                                <p style="font-size: 14px; line-height: 1.6; color: #64748b; margin: 0;">
                                    Representing social work education before the United Nations in New York, Geneva,
                                    Vienna, and Bangkok.
                                </p>
                            </div>
                        </div>

                        {{-- Detailed Content Section --}}
                        <div style="margin-bottom: 36px; line-height: 1.8; color: #334155; font-size: 16px;">
                            <h3 style="font-size: 22px; font-weight: 700; color: #0f172a; margin: 28px 0 14px;">Overview
                                &amp; Objectives</h3>
                            <p>
                                The <strong>{{ $navItem->title }}</strong> initiative reflects IASSW's enduring commitment
                                to empowering social work educators, researchers, and community advocates across the globe.
                                Through structured pedagogical exchange, regional partnerships, and international
                                conferences, IASSW addresses urgent humanitarian challenges and advances systemic social
                                justice.
                            </p>
                            <p>
                                As our global network continues to expand, this dedicated programme provides accredited
                                institutions with the necessary frameworks, curriculum toolkits, and consultative resources
                                to respond to local and transnational social transformations.
                            </p>

                            <h3 style="font-size: 22px; font-weight: 700; color: #0f172a; margin: 28px 0 14px;">Key
                                Participation &amp; Engagement</h3>
                            <ul style="padding-left: 20px; margin-bottom: 24px;">
                                <li style="margin-bottom: 8px;"><strong>Curriculum Development:</strong> Best-practice
                                    guidelines for bachelors, masters, and doctoral social work programmes.</li>
                                <li style="margin-bottom: 8px;"><strong>Faculty Exchange &amp; Mentorship:</strong> Direct
                                    connections between senior researchers and emerging international scholars.</li>
                                <li style="margin-bottom: 8px;"><strong>Decolonial &amp; Indigenous Methodologies:</strong>
                                    Honouring local contexts and traditional knowledge systems.</li>
                                <li style="margin-bottom: 8px;"><strong>Special Interest Working Groups:</strong>
                                    Collaborative research on climate justice, digital practice, and migration.</li>
                            </ul>
                        </div>

                        {{-- Member Exclusive Callout if Member Page --}}
                        @if (in_array('member', $navItem->roles ?? []))
                            <div
                                style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 24px; margin-bottom: 36px;">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                                    <span style="font-size: 20px;">🌟</span>
                                    <h4 style="font-size: 17px; font-weight: 700; color: #166534; margin: 0;">Accredited
                                        Member Benefits Active</h4>
                                </div>
                                <p style="font-size: 14px; line-height: 1.6; color: #15803d; margin: 0 0 14px;">
                                    You are viewing this content with verified credentials. You have full access to download
                                    institutional guidelines, submit research grant proposals, and participate in SIG
                                    elections.
                                </p>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <a href="{{ url('/resources') }}" class="cta cta-o"
                                        style="font-size: 13px; height: 38px; padding: 0 18px;">Access Full Document
                                        Repository</a>
                                    <a href="{{ url('/contact') }}" class="cta cta-w"
                                        style="font-size: 13px; height: 38px; padding: 0 18px; border: 1px solid #bbf7d0; color: #166534;">Inquire
                                        with Working Committee</a>
                                </div>
                            </div>
                        @endif

                        {{-- Next / Previous Sibling Navigator --}}
                        @if (isset($siblings) && $siblings->count() > 1)
                            @php
                                $siblingList = $siblings->values();
                                $currentIndex = $siblingList->search(fn($item) => $item->id === $navItem->id);
                                $prevItem = $currentIndex > 0 ? $siblingList->get($currentIndex - 1) : null;
                                $nextItem =
                                    $currentIndex !== false && $currentIndex < $siblingList->count() - 1
                                        ? $siblingList->get($currentIndex + 1)
                                        : null;
                            @endphp

                            <div
                                style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 40px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
                                @if ($prevItem)
                                    <a href="{{ url($prevItem->url) }}"
                                        style="text-decoration: none; display: block; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; transition: border-color 0.2s;">
                                        <div style="font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px;">
                                            ‹ PREVIOUS</div>
                                        <div style="font-size: 14px; font-weight: 700; color: #0c4c81;">
                                            {{ $prevItem->title }}</div>
                                    </a>
                                @else
                                    <div></div>
                                @endif

                                @if ($nextItem)
                                    <a href="{{ url($nextItem->url) }}"
                                        style="text-decoration: none; display: block; text-align: right; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; transition: border-color 0.2s;">
                                        <div style="font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px;">
                                            NEXT ›</div>
                                        <div style="font-size: 14px; font-weight: 700; color: #0c4c81;">
                                            {{ $nextItem->title }}</div>
                                    </a>
                                @endif
                            </div>
                        @endif

                    </div>
                @endif
            </article>

        </div>
    </section>
@endsection
