@extends('layouts.master')

@section('title', $region['title'].' | IASSW')
@section('meta_description', $region['subtitle'])

@push('styles')
<link rel="stylesheet" href="{{ asset('css/region-detail.css') }}?v=2.1">
@endpush

@section('content')
@php
    $abbr = strtoupper(trim((string) ($region['abbr'] ?? '')));
    $coverImg = !empty($region['image'])
        ? \App\Models\Content::img($region['image'])
        : asset('images/iassw-regions/regions-'.$slug.'.svg');
    $heroBgImg = asset('images/iassw-regions/regions-'.$slug.'.svg');
    $logoUrl = !empty($region['logo']) ? \App\Models\Content::img($region['logo']) : null;
    $presPhoto = !empty($region['president_photo']) ? \App\Models\Content::img($region['president_photo']) : null;
    $websiteUrl = trim((string) ($region['website_url'] ?? ''));
    $badgeText = trim((string) ($region['badge'] ?? 'Active Network'));
    $introClean = trim(html_entity_decode(strip_tags((string) ($region['text'] ?? '')), ENT_QUOTES, 'UTF-8'));
    $defaultFocus = [
        [
            'title' => 'Social Work Education',
            'desc' => 'Advancing high-quality curricula, accreditation benchmarks, and pedagogical innovation across accredited institutions in ' . $region['title'] . '.',
            'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
        ],
        [
            'title' => 'Research & Knowledge Exchange',
            'desc' => 'Fostering cross-national research partnerships, conferences, peer-reviewed publications, and shared academic resources.',
            'icon' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>',
        ],
        [
            'title' => 'Human Rights & Social Justice',
            'desc' => 'Championing inclusive social development, ethical standards, and community-centred practice aligned with IASSW global values.',
            'icon' => '<path d="M12 3v18"/><path d="M5 7h14"/><path d="M5 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L5 7z"/><path d="M19 7l-2.5 5.5a2.5 2.5 0 0 0 5 0L19 7z"/><path d="M8 21h8"/>',
        ],
    ];
    $siblingsList = $otherRegions ?? collect();
    $establishedFact = match ($slug) {
        'north-america' => 'Est. 1992',
        'europe' => 'NASSW & EERSW',
        'latin-america' => 'EN / ES Bilingual',
        'asia-pacific' => '~20 Countries',
        default => 'Pan-African',
    };
@endphp

<div class="region-detail">
    {{-- 1. Hero Banner --}}
    <section class="rd-hero">
        <div class="rd-hero-bg" style="background-image: url('{{ $heroBgImg }}');" aria-hidden="true"></div>
        <div class="rd-hero-scrim" aria-hidden="true"></div>
        <div class="rd-hero-dots" aria-hidden="true"></div>

        <div class="rd-container rd-hero-grid">
            <div>
                <div class="rd-hero-pills">
                    <span class="rd-hero-pill">{{ $region['code'] ?? 'IASSW REGION' }}</span>
                    @if($abbr !== '')
                        <span class="rd-hero-pill rd-hero-pill--gold">{{ $abbr }}</span>
                    @endif
                    <span class="rd-hero-pill">{{ $badgeText }}</span>
                </div>

                <h1 class="rd-hero-title">{{ $region['title'] }}</h1>
                <p class="rd-hero-subtitle">{{ $region['subtitle'] }}</p>

                <div class="rd-hero-actions">
                    @if($websiteUrl !== '')
                        <a class="rd-btn rd-btn--gold" href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">
                            <span>Visit {{ $abbr }} Website</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    @endif
                    <a class="rd-btn rd-btn--glass" href="{{ route('regions') }}">
                        <span>&larr; All IASSW Regions</span>
                    </a>
                    <a class="rd-btn rd-btn--glass" href="{{ route('members.join') }}">
                        <span>Join IASSW</span>
                    </a>
                </div>
            </div>

            @if($logoUrl)
                <div class="rd-hero-logo-card">
                    <div class="rd-hero-logo-wrap">
                        <img src="{{ $logoUrl }}" alt="{{ $abbr }} Official Logo">
                    </div>
                    <div class="rd-hero-logo-caption">{{ $abbr }} Regional Association</div>
                </div>
            @endif
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Regions', 'url' => route('regions')],
            ['label' => $region['title']],
        ],
        'badge' => 'Regional Association • ' . $abbr,
        'badgeIcon' => '🌍',
    ])

    {{-- 2. Main Two-Column Body --}}
    <main class="rd-main">
        <div class="rd-container rd-layout">
            {{-- LEFT COLUMN --}}
            <div class="rd-col-left">
                {{-- About Card --}}
                <article class="rd-card" aria-labelledby="region-about-title">
                    <span class="rd-pill">About the Association</span>
                    <h2 id="region-about-title" class="rd-card-title">{{ $region['subtitle'] }}</h2>
                    <p class="rd-lead">{{ $introClean }}</p>

                    @if(!empty($region['notes']))
                        <div class="rd-note-bar">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <span>{{ $region['notes'] }}</span>
                        </div>
                    @endif

                    @if(!empty($region['spanish_text']))
                        <details class="rd-es-details" lang="es">
                            <summary>Español &mdash; {{ $region['spanish_title'] ?? $abbr }}</summary>
                            <div class="rd-es-body">
                                @if(!empty($region['spanish_subtitle']))
                                    <h3>{{ $region['spanish_subtitle'] }}</h3>
                                @endif
                                <p>{{ html_entity_decode(strip_tags($region['spanish_text']), ENT_QUOTES, 'UTF-8') }}</p>
                                @if(!empty($region['spanish_president']))
                                    <p style="margin-bottom:0;"><strong>Presidencia:</strong> {{ $region['spanish_president'] }}</p>
                                @endif
                            </div>
                        </details>
                    @endif
                </article>

                {{-- Visual Cover Showcase Card --}}
                <article class="rd-visual-card">
                    <div class="rd-visual-media">
                        <img src="{{ $coverImg }}" alt="{{ $region['title'] }} Regional Representation" loading="lazy">
                        <div class="rd-visual-overlay">
                            <strong>{{ $region['title'] }}</strong>
                            <span>Part of the global federation of five autonomous IASSW regional networks</span>
                        </div>
                    </div>
                </article>

                {{-- Region-Specific Rich Cards (or Smart Default Focus Cards) --}}
                @hasSection('region_resources')
                    @yield('region_resources')
                @else
                    <article class="rd-card">
                        <span class="rd-pill">Core Focus Areas</span>
                        <h2 class="rd-card-title">How {{ $abbr }} Advances Social Work Education</h2>
                        <div class="rd-subgrid-3">
                            @foreach($defaultFocus as $item)
                                <div class="rd-mini-card">
                                    <div class="rd-mini-icon">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                                    </div>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        @if($slug === 'north-america' && is_file(public_path('images/regions-profiles/nacassw-president-speaking.jpg')))
                            <div class="rd-gallery-2">
                                <div class="rd-gallery-item">
                                    <img src="{{ asset('images/regions-profiles/nacassw-president-speaking.jpg') }}" alt="Professor Golam M. Mathbor speaking" loading="lazy">
                                    <div class="rd-gallery-cap">NACASSW Leadership &amp; Academic Representation</div>
                                </div>
                                @if(is_file(public_path('images/regions-profiles/nacassw-logo-map.png')))
                                    <div class="rd-gallery-item rd-gallery-item--contain">
                                        <img src="{{ asset('images/regions-profiles/nacassw-logo-map.png') }}" alt="NACASSW Regional Map Emblem" loading="lazy">
                                        <div class="rd-gallery-cap">USA, Canada &amp; the Caribbean Network</div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </article>
                @endif

                @if(filled($navItem?->page_content))
                    <article class="rd-card page-rendered-content">{!! $navItem->page_content !!}</article>
                @endif
            </div>

            {{-- RIGHT SIDEBAR --}}
            <aside class="rd-col-right">
                {{-- Regional President Spotlight Card --}}
                @if(!empty($region['president_name']) || $presPhoto)
                    <div id="regional-president" class="rd-pres-card">
                        @if($presPhoto)
                            <div class="rd-pres-media">
                                <span class="rd-pres-badge">Regional President</span>
                                <img src="{{ $presPhoto }}" alt="{{ $region['president_name'] ?: $abbr.' President' }}" loading="lazy">
                            </div>
                        @endif
                        <div class="rd-pres-body">
                            @if(!$presPhoto)
                                <span class="rd-hero-pill rd-hero-pill--gold" style="margin-bottom:10px;">Regional President</span>
                            @endif
                            <h2 class="rd-pres-name">{{ $region['president_name'] }}</h2>
                            <p class="rd-pres-role">President, {{ $region['subtitle'] }}</p>
                            @if(!empty($region['president_affiliation']))
                                <p class="rd-pres-affil">{{ $region['president_affiliation'] }}</p>
                            @endif
                            @if(!empty($region['president_bio']))
                                <p class="rd-pres-bio">{{ html_entity_decode(strip_tags($region['president_bio']), ENT_QUOTES, 'UTF-8') }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Connect & Quick Links Card --}}
                <div class="rd-side-card">
                    <h3 class="rd-side-title">Connect with {{ $abbr }}</h3>
                    <div class="rd-side-actions">
                        @if($websiteUrl !== '')
                            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer" class="rd-btn rd-btn--primary">
                                <span>Visit Official Website</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            </a>
                        @endif
                        <a href="{{ route('members.join') }}" class="rd-btn rd-btn--gold">Join IASSW Membership</a>
                        <a href="{{ url('/contact') }}" class="rd-btn rd-btn--outline">Contact Secretariat</a>
                    </div>
                </div>

                {{-- Explore Other Regions with Real Logos --}}
                @if($siblingsList->isNotEmpty())
                    <nav class="rd-side-card" aria-label="Other IASSW regions">
                        <h3 class="rd-side-title">Other IASSW Regions</h3>
                        <div class="rd-other-list">
                            @foreach($siblingsList as $sib)
                                @php
                                    $sd = $sib->data ?? [];
                                    $sUrl = !empty($sd['page_url']) ? url($sd['page_url']) : url('/regions');
                                    $sLogo = !empty($sd['logo']) ? \App\Models\Content::img($sd['logo']) : null;
                                @endphp
                                <a href="{{ $sUrl }}" class="rd-other-item">
                                    <div class="rd-other-logo">
                                        @if($sLogo)
                                            <img src="{{ $sLogo }}" alt="{{ $sd['abbr'] ?? 'Region' }} Logo" loading="lazy">
                                        @else
                                            <span style="font-size:11px;font-weight:800;color:#0c4c81;">{{ $sd['abbr'] ?? 'REG' }}</span>
                                        @endif
                                    </div>
                                    <div class="rd-other-meta">
                                        <span class="rd-other-name">{{ $sd['title'] ?? '' }}</span>
                                        <span class="rd-other-sub">{{ $sd['president_name'] ?? ($sd['badge'] ?? 'Regional Association') }}</span>
                                    </div>
                                    <span class="rd-other-arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </nav>
                @endif
            </aside>
        </div>
    </main>

    {{-- 4. Bottom Global Network Banner --}}
    @include('partials.network-banner')
</div>
@endsection
