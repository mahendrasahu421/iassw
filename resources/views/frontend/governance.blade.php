@extends('layouts.master')
@php
    $gov = \App\Http\Controllers\Admin\GovernancePageController::getPageData();
    $gs = $gov['settings'];

    // All sections on /about/governance are managed dynamically via Admin -> Governance Page (/admin/governance-page)
    $structures = collect($gov['structures'])->filter(fn($i) => (bool) ($i['is_active'] ?? true))->values();

    $officers = collect($gov['officers'])
        ->filter(fn($i) => (bool) ($i['is_active'] ?? true))
        ->values()
        ->map(function ($o) {
            return [
                'name' => $o['name'] ?? '',
                'role' => $o['role'] ?? '',
                'section' => !empty($o['section']) ? $o['section'] : 'Executive Officers',
                'institution' => $o['institution'] ?? '',
                'bio' => $o['bio'] ?? '',
                'image_url' => !empty($o['image'])
                    ? \App\Http\Controllers\Admin\GovernancePageController::resolveAssetUrl($o['image'])
                    : null,
                'tag_color' => !empty($o['tag_color']) ? $o['tag_color'] : '#0c4c81',
                'contact_url' => \App\Http\Controllers\Admin\GovernancePageController::resolveLinkUrl(
                    '',
                    $o['contact_url'] ?? '/about/secretariat',
                ),
            ];
        });

    $roles = collect($gov['roles'])->filter(fn($i) => (bool) ($i['is_active'] ?? true))->values();
    $documents = collect($gov['documents'])->filter(fn($i) => (bool) ($i['is_active'] ?? true))->values();

    $heroBtns = [];
    foreach ([1, 2, 3] as $bNum) {
        $bTxt = trim((string) ($gs["btn{$bNum}_text"] ?? ''));
        $bUrl = trim((string) ($gs["btn{$bNum}_url"] ?? ''));
        if ($bTxt !== '' && $bUrl !== '') {
            $heroBtns[] = [$bTxt, $bUrl];
        }
    }
    $heroImgUrl = \App\Http\Controllers\Admin\GovernancePageController::resolveAssetUrl(
        $gs['hero_image'] ?? 'images/Governance-about-us.svg',
    );
@endphp
@section('title', $gs['meta_title'])
@section('meta_description', $gs['meta_description'])

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'imgUrl' => $heroImgUrl,
        'h1b' => $gs['hero_title'],
        'p' => $gs['hero_subtitle'],
        'btns' => $heroBtns,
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
                <li class="about-breadcrumbs-current">{{ $gs['hero_title'] }}</li>
            </ul>

            @if (!empty($gs['breadcrumb_badge']))
                <span class="about-breadcrumbs-badge">
                    ⚖️ {{ $gs['breadcrumb_badge'] }}
                </span>
            @endif
        </div>
    </div>

    {{-- ================= 2. HIERARCHICAL GOVERNANCE FLOW DIAGRAM ================= --}}
    @if ($structures->isNotEmpty())
        <section class="gov-structure-sec" id="structure">
            <div class="container">
                <div class="gov-structure-header">
                    @if (!empty($gs['structure_badge']))
                        <span class="gov-structure-badge">{{ $gs['structure_badge'] }}</span>
                    @endif
                    <h2 class="gov-structure-title">{{ $gs['structure_heading'] }}</h2>
                    @if (!empty($gs['structure_subtitle']))
                        <p class="gov-structure-subtitle">{{ $gs['structure_subtitle'] }}</p>
                    @endif
                </div>

                <div class="gov-structure-grid">
                    @foreach ($structures as $str)
                        @php
                            $iconStyle = ($str['icon_style'] ?? 'blue') === 'mint' ? 'icon-mint' : 'icon-blue';
                            $iconType = $str['icon_type'] ?? 'assembly';
                        @endphp
                        <article class="gov-structure-card">
                            <div class="gov-structure-icon {{ $iconStyle }}" aria-hidden="true">
                                @if ($iconType === 'board')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 3v2M8.5 4.2l1 1.5M15.5 4.2l-1 1.5" />
                                        <circle cx="12" cy="9.5" r="2.2" />
                                        <path d="M8.2 18.5c0-2.1 1.7-3.5 3.8-3.5s3.8 1.4 3.8 3.5" />
                                        <path d="M12 15v3.5" />
                                        <circle cx="6.5" cy="11.5" r="1.7" />
                                        <path d="M3.5 18.5c0-1.7 1.2-2.8 3-2.8" />
                                        <circle cx="17.5" cy="11.5" r="1.7" />
                                        <path d="M20.5 18.5c0-1.7-1.2-2.8-3-2.8" />
                                    </svg>
                                @elseif($iconType === 'executive')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M4 17h16M4.5 14.5L3.5 8l4.5 3.5L12 6.5l4 5L20.5 8l-1 6.5H4.5z" />
                                        <circle cx="3.5" cy="7" r="0.8" fill="currentColor" />
                                        <circle cx="12" cy="5.5" r="0.8" fill="currentColor" />
                                        <circle cx="20.5" cy="7" r="0.8" fill="currentColor" />
                                    </svg>
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 3l3.5 3.5M6.5 3.5v3h-3" />
                                        <path d="M21 3l-3.5 3.5M17.5 3.5v3h3" />
                                        <path d="M3 21l3.5-3.5M6.5 20.5v-3h-3" />
                                        <path d="M21 21l-3.5-3.5M17.5 20.5v-3h3" />
                                        <circle cx="12" cy="9.5" r="2" />
                                        <path d="M9 15.5c0-1.6 1.3-2.5 3-2.5s3 .9 3 2.5" />
                                        <circle cx="7.5" cy="10.5" r="1.4" />
                                        <path d="M5.5 15c0-1.1.8-1.8 2-1.8" />
                                        <circle cx="16.5" cy="10.5" r="1.4" />
                                        <path d="M18.5 15c0-1.1-.8-1.8-2-1.8" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="gov-structure-card-title">{{ $str['title'] }}</h3>
                            @if (!empty($str['meta']))
                                <div class="gov-structure-card-meta">{{ $str['meta'] }}</div>
                            @endif
                            <p class="gov-structure-card-desc">{{ $str['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 3. BOARD OF DIRECTORS & EXECUTIVE OFFICERS (SYNCED FROM /admin/content/board_member) ================= --}}
    @if ($officers->isNotEmpty())
        @php
            $boardSections = $officers->pluck('section')->unique()->values();
        @endphp
        <section class="sec sec--tint" id="board-members">
            <div class="container">
                <div class="sh"
                    style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:16px;">
                    <div>
                        @if (!empty($gs['board_pill']))
                            <span class="pill">{{ $gs['board_pill'] }}</span>
                        @endif
                        <h2>{{ $gs['board_heading'] }}</h2>
                        @if (!empty($gs['board_subtitle']))
                            <p>{{ $gs['board_subtitle'] }}</p>
                        @endif
                    </div>
                    @if ($boardSections->count() > 1)
                        <div class="gov-board-filters" style="display:flex;flex-wrap:wrap;gap:8px;">
                            <button type="button" class="gov-bf-btn active" data-gov-filter="all"
                                style="padding:8px 16px;border-radius:999px;border:1px solid #0c4c81;background:#0c4c81;color:#fff;font-size:13px;font-weight:700;cursor:pointer;">
                                All ({{ $officers->count() }})
                            </button>
                            @foreach ($boardSections as $secName)
                                @php $secCount = $officers->where('section', $secName)->count(); @endphp
                                <button type="button" class="gov-bf-btn" data-gov-filter="{{ $secName }}"
                                    style="padding:8px 16px;border-radius:999px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:13px;font-weight:700;cursor:pointer;">
                                    {{ $secName }} ({{ $secCount }})
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="g g3" id="govBoardGrid">
                    @foreach ($officers as $officer)
                        <article class="card gov-board-item" data-gov-section="{{ $officer['section'] }}">
                            @if ($officer['image_url'])
                                <div class="gov-board-photo"
                                    style="position:relative;width:100%;aspect-ratio:6/5;background:#eef4fa;overflow:hidden;border-bottom:1px solid #e2e8f0;">
                                    <img src="{{ $officer['image_url'] }}" alt="{{ $officer['name'] }}" loading="lazy"
                                        style="width:100%;height:100%;object-fit:cover;object-position:center top;display:block;">
                                </div>
                            @endif
                            <div class="cb">
                                
                                <h3>{{ $officer['name'] }}</h3>
                                <div style="margin-bottom:8px;">
                                    <span class="tag"
                                        style="position:static;display:inline-block;background: {{ $officer['tag_color'] }}; color: #fff; font-size: 11.5px; padding: 4px 10px;">{{ $officer['role'] }}</span>
                                </div>
                                @if (!empty($officer['institution']))
                                    <div class="sub-t"
                                        style="color: var(--blue); font-size: 13px; font-weight: 600; margin-bottom: 8px;">
                                        📍 {{ $officer['institution'] }}
                                    </div>
                                @endif
                                @if (!empty($officer['bio']))
                                    <p>{{ $officer['bio'] }}</p>
                                @endif
                            </div>
                            <div class="foot" style="display:flex;justify-content:space-between;align-items:center;">
                                <span
                                    style="font-size:11.5px;font-weight:600;color:#64748b;">{{ $officer['section'] }}</span>
                                <a class="mini" href="{{ $officer['contact_url'] }}">Contact Office &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 4. ROLES & RESPONSIBILITIES ================= --}}
    @if ($roles->isNotEmpty())
        <section class="gov-structure-sec" id="roles">
            <div class="container">
                <div class="gov-structure-header">
                    @if (!empty($gs['roles_badge']))
                        <span class="gov-structure-badge">{{ $gs['roles_badge'] }}</span>
                    @endif
                    <h2 class="gov-structure-title">{{ $gs['roles_heading'] }}</h2>
                    @if (!empty($gs['roles_subtitle']))
                        <p class="gov-structure-subtitle">{{ $gs['roles_subtitle'] }}</p>
                    @endif
                </div>

                <div class="gov-structure-grid">
                    @foreach ($roles as $rol)
                        @php
                            $iconStyle = ($rol['icon_style'] ?? 'blue') === 'mint' ? 'icon-mint' : 'icon-blue';
                            $iconType = $rol['icon_type'] ?? 'assembly';
                            $bullets = is_array($rol['items'] ?? null) ? $rol['items'] : [];
                        @endphp
                        <article class="gov-structure-card">
                            <div class="gov-structure-icon {{ $iconStyle }}" aria-hidden="true">
                                @if ($iconType === 'board')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 3v2M8.5 4.2l1 1.5M15.5 4.2l-1 1.5" />
                                        <circle cx="12" cy="9.5" r="2.2" />
                                        <path d="M8.2 18.5c0-2.1 1.7-3.5 3.8-3.5s3.8 1.4 3.8 3.5" />
                                        <path d="M12 15v3.5" />
                                        <circle cx="6.5" cy="11.5" r="1.7" />
                                        <path d="M3.5 18.5c0-1.7 1.2-2.8 3-2.8" />
                                        <circle cx="17.5" cy="11.5" r="1.7" />
                                        <path d="M20.5 18.5c0-1.7-1.2-2.8-3-2.8" />
                                    </svg>
                                @elseif($iconType === 'executive')
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M4 17h16M4.5 14.5L3.5 8l4.5 3.5L12 6.5l4 5L20.5 8l-1 6.5H4.5z" />
                                        <circle cx="3.5" cy="7" r="0.8" fill="currentColor" />
                                        <circle cx="12" cy="5.5" r="0.8" fill="currentColor" />
                                        <circle cx="20.5" cy="7" r="0.8" fill="currentColor" />
                                    </svg>
                                @else
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 3l3.5 3.5M6.5 3.5v3h-3" />
                                        <path d="M21 3l-3.5 3.5M17.5 3.5v3h3" />
                                        <path d="M3 21l3.5-3.5M6.5 20.5v-3h-3" />
                                        <path d="M21 21l-3.5-3.5M17.5 20.5v-3h3" />
                                        <circle cx="12" cy="9.5" r="2" />
                                        <path d="M9 15.5c0-1.6 1.3-2.5 3-2.5s3 .9 3 2.5" />
                                        <circle cx="7.5" cy="10.5" r="1.4" />
                                        <path d="M5.5 15c0-1.1.8-1.8 2-1.8" />
                                        <circle cx="16.5" cy="10.5" r="1.4" />
                                        <path d="M18.5 15c0-1.1-.8-1.8-2-1.8" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="gov-structure-card-title" style="margin-bottom: 14px;">{{ $rol['title'] }}</h3>
                            <ul class="gov-structure-card-list">
                                @foreach ($bullets as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 5. OFFICIAL GOVERNANCE DOCUMENTS & REPORTS ================= --}}
    @if ($documents->isNotEmpty())
        <section class="gov-docs-sec" id="documents">
            <div class="container">
                <div class="gov-docs-inner">
                    <div class="gov-docs-header">
                        @if (!empty($gs['docs_badge']))
                            <span class="gov-structure-badge">{{ $gs['docs_badge'] }}</span>
                        @endif
                        <h2 class="gov-structure-title">{{ $gs['docs_heading'] }}</h2>
                        @if (!empty($gs['docs_subtitle']))
                            <p class="gov-docs-subtitle">{{ $gs['docs_subtitle'] }}</p>
                        @endif
                    </div>

                    <div class="gov-docs-grid">
                        @foreach ($documents as $doc)
                            @php
                                $docHref = \App\Http\Controllers\Admin\GovernancePageController::resolveLinkUrl(
                                    $doc['file_path'] ?? '',
                                    $doc['url'] ?? '/resources',
                                );
                                $isFileOrExt =
                                    !empty($doc['file_path']) ||
                                    (\Illuminate\Support\Str::startsWith($docHref, ['http://', 'https://']) &&
                                        !str_starts_with($docHref, url('/')));
                            @endphp
                            <a href="{{ $docHref }}" class="gov-doc-card"
                                @if ($isFileOrExt) target="_blank" rel="noopener noreferrer" @endif>
                                <div class="gov-doc-card-left">
                                    <div class="gov-doc-file-icon" aria-hidden="true">
                                        <svg width="28" height="36" viewBox="0 0 30 38" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M0 4C0 1.79086 1.79086 0 4 0H20L30 10V34C30 36.2091 28.2091 38 26 38H4C1.79086 38 0 36.2091 0 34V4Z"
                                                fill="#0066CC" />
                                            <path d="M20 0L30 10H22C20.8954 10 20 9.10457 20 8V0Z" fill="#66B2FF" />
                                            <rect x="7.5" y="18.5" width="15" height="2" rx="1"
                                                fill="#FFFFFF" />
                                            <rect x="7.5" y="23" width="15" height="2" rx="1"
                                                fill="#FFFFFF" />
                                            <rect x="7.5" y="27.5" width="10.5" height="2" rx="1"
                                                fill="#FFFFFF" />
                                        </svg>
                                    </div>
                                    <div class="gov-doc-card-text">
                                        <h4 class="gov-doc-card-title">{{ $doc['title'] }}</h4>
                                        @if (!empty($doc['meta']))
                                            <div class="gov-doc-card-sub">{{ $doc['meta'] }}</div>
                                        @endif
                                    </div>
                                </div>
                                <span class="gov-doc-card-arrow" aria-hidden="true">
                                    <svg width="24" height="12" viewBox="0 0 24 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 6H22.5M22.5 6L18.5 2.2M22.5 6L18.5 9.8" stroke="#D99B26"
                                            stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 6. JOIN OUR NETWORK BANNER ================= --}}
    @include('partials.network-banner')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btns = document.querySelectorAll('.gov-bf-btn');
            var cards = document.querySelectorAll('.gov-board-item');
            btns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var target = btn.getAttribute('data-gov-filter');
                    btns.forEach(function(b) {
                        var isAct = b === btn;
                        b.classList.toggle('active', isAct);
                        b.style.background = isAct ? '#0c4c81' : '#fff';
                        b.style.color = isAct ? '#fff' : '#334155';
                        b.style.borderColor = isAct ? '#0c4c81' : '#cbd5e1';
                    });
                    cards.forEach(function(card) {
                        var sec = card.getAttribute('data-gov-section');
                        card.style.display = (target === 'all' || sec === target) ? '' :
                            'none';
                    });
                });
            });
        });
    </script>
@endsection
