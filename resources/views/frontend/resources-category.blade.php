@extends('layouts.master')
@section('title', $meta['name'] . ' – Resources – IASSW AIETS')

@section('content')
    <main class="res-category-page">
        <!-- ================= 1. CATEGORY HERO ================= -->
        <section class="site-hero res-cat-hero">
            <div class="wrap site-hero__frame">
                <div class="res-cat-hero__content site-hero__copy">
                    <span class="res-cat-hero__badge site-hero__badge">{{ $meta['badge'] }}</span>
                    <h1 class="res-cat-hero__title">{{ $meta['name'] }}</h1>
                    <p class="res-cat-hero__subtitle">{{ $meta['subtitle'] }}</p>
                    <p class="res-cat-hero__desc">{{ $meta['description'] }}</p>
                </div>

                <!-- Category Switcher Tabs -->
                <div class="res-cat-tabs-wrap">
                    <div class="res-cat-tabs">
                        <a href="{{ route('resources.category', 'global-documents') }}"
                            class="res-cat-tab {{ $category === 'global-documents' ? 'active' : '' }}">
                            📜 Global Documents
                        </a>
                        <a href="{{ route('resources.category', 'education') }}"
                            class="res-cat-tab {{ $category === 'education' ? 'active' : '' }}">
                            🎓 Education &amp; Training
                        </a>
                        <a href="{{ route('resources.category', 'research') }}"
                            class="res-cat-tab {{ $category === 'research' ? 'active' : '' }}">
                            📑 Research &amp; Scholarship
                        </a>
                        <a href="{{ route('resources.category', 'publications') }}"
                            class="res-cat-tab {{ $category === 'publications' ? 'active' : '' }}">
                            📚 Publications
                        </a>
                        <a href="{{ route('resources.category', 'policy-advocacy') }}"
                            class="res-cat-tab {{ $category === 'policy-advocacy' ? 'active' : '' }}">
                            ⚖️ Policy &amp; Advocacy
                        </a>
                        <a href="{{ route('resources.category', 'webinars-multimedia') }}"
                            class="res-cat-tab {{ in_array($category, ['webinars-multimedia', 'joint-webinars', 'un-days']) ? 'active' : '' }}">
                            🎥 Webinars &amp; Multimedia
                        </a>
                        <a href="{{ url('/resources') }}#all-resources" class="res-cat-tab res-cat-tab--all">
                            &larr; All Categories
                        </a>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.breadcrumb', [
            'items' => [['label' => 'Resources', 'url' => url('/resources')], ['label' => $meta['name']]],
            'badge' => $meta['badge'] ?? 'Resource Category',
            'badgeIcon' => '📚',
        ])

        <!-- ================= 2. CATEGORY TOOLBAR & SEARCH ================= -->
        <section class="res-cat-toolbar-sec">
            <div class="wrap">
                <div class="res-cat-toolbar">
                    <div class="res-cat-toolbar__count">
                        <span class="count-pill">{{ $totalCount }}</span>
                        <span>Resources in <strong>{{ $meta['name'] }}</strong></span>
                    </div>

                    <form action="{{ route('resources.category', $category) }}" method="GET" class="res-cat-search-form">
                        <div class="res-cat-search-box">
                            <span class="search-icon">🔍</span>
                            <input type="text" name="q" value="{{ $searchQuery }}"
                                placeholder="Search in {{ $meta['name'] }}..." class="res-cat-search-input">
                            @if (!empty($searchQuery))
                                <a href="{{ route('resources.category', $category) }}" class="res-cat-clear-btn"
                                    title="Clear filter">&times;</a>
                            @endif
                            <button type="submit" class="res-cat-search-btn">Search</button>
                        </div>
                    </form>
                </div>

                @if (!empty($searchQuery))
                    <div class="alert alert-info d-flex align-items-center justify-content-between mt-3 mb-0"
                        style="border-radius: 8px;">
                        <div>
                            <strong>Search filter active:</strong> Found {{ $totalCount }} record(s) matching
                            "<em>{{ $searchQuery }}</em>".
                        </div>
                        <a href="{{ route('resources.category', $category) }}"
                            class="btn btn-sm btn-outline-secondary">Clear Search</a>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= 3. RESOURCES GRID ================= -->
        <section class="res-cat-grid-sec">
            <div class="wrap">
                @if ($pagedItems->count() > 0)
                    <div class="res-thematic-grid">
                        @foreach ($pagedItems as $item)
                            <article class="res-thematic-card">
                                <div class="res-thematic-card__media">
                                    <img src="{{ $item['thumbnail'] }}" alt="{{ $item['title'] }}" loading="lazy"
                                        onerror="this.onerror=null; this.src='{{ asset('images/resource-curated-1.png') }}';">

                                    @if ($item['has_video'])
                                        <div class="res-thematic-card__play-badge" title="Watch Video">
                                            <svg viewBox="0 0 24 24" width="22" height="22" fill="#ffffff">
                                                <path d="M8 5v14l11-7z" />
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="res-thematic-card__top-badges">
                                        <span
                                            class="badge-type {{ $item['has_video'] ? 'badge-type--video' : 'badge-type--doc' }}">
                                            {{ $item['has_video'] ? '🎥 Video' : ($item['has_pdf'] ? '📄 PDF' : '📄 Doc') }}
                                        </span>
                                        @if (!empty($item['is_new']))
                                            <span class="badge-new">NEW</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="res-thematic-card__body">
                                    <div class="res-thematic-card__meta">
                                        <span class="meta-date">{{ $item['meta'] }}</span>
                                    </div>

                                    <h3 class="res-thematic-card__title">
                                        <a href="{{ route('resources.show', $item['id']) }}">
                                            {{ $item['title'] }}
                                        </a>
                                    </h3>

                                    <p class="res-thematic-card__desc">
                                        {{ $item['desc'] }}
                                    </p>
                                </div>

                                <div class="res-thematic-card__footer">
                                    <a href="{{ route('resources.show', $item['id']) }}" class="btn-res-thematic-link">
                                        <span>{{ $item['action_label'] }}</span>
                                        <span class="arrow">&rarr;</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Pagination Component --}}
                    @if ($pagedItems->hasPages())
                        <div class="res-pagination-wrap mt-5"
                            style="display: flex; gap: 6px; align-items: center; justify-content: center; padding: 20px 0;">
                            @if ($pagedItems->onFirstPage())
                                <span class="pg-link disabled"
                                    style="opacity: 0.45; padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #94a3b8; pointer-events: none; background: #fff;">&lsaquo;
                                    Previous</span>
                            @else
                                <a href="{{ $pagedItems->previousPageUrl() }}" class="pg-link"
                                    style="padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #0c4c81; text-decoration: none; font-weight: 600; background: #fff;">&lsaquo;
                                    Previous</a>
                            @endif

                            @foreach ($pagedItems->getUrlRange(1, $pagedItems->lastPage()) as $page => $url)
                                @if ($page == $pagedItems->currentPage())
                                    <span class="pg-link on"
                                        style="padding: 9px 16px; border: 1px solid #0c4c81; border-radius: 8px; font-size: 13px; color: #fff; background: #0c4c81; font-weight: 700;">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="pg-link"
                                        style="padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #334155; text-decoration: none; font-weight: 600; background: #fff;">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($pagedItems->hasMorePages())
                                <a href="{{ $pagedItems->nextPageUrl() }}" class="pg-link"
                                    style="padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #0c4c81; text-decoration: none; font-weight: 600; background: #fff;">Next
                                    &rsaquo;</a>
                            @else
                                <span class="pg-link disabled"
                                    style="opacity: 0.45; padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #94a3b8; pointer-events: none; background: #fff;">Next
                                    &rsaquo;</span>
                            @endif
                        </div>
                    @endif
                @else
                    <div class="text-center py-5 bg-white rounded border my-4">
                        <div style="font-size: 48px; margin-bottom: 14px;">🔍</div>
                        <h3 class="fw-bold text-dark mb-2">No resources found in this category</h3>
                        <p class="text-muted small mb-4">No records matched your search query. Try searching with different
                            terms or view all resources.</p>
                        <a href="{{ route('resources.category', $category) }}"
                            class="btn btn-outline-primary btn-sm px-4 me-2">Clear Filter</a>
                        <a href="{{ url('/resources') }}" class="btn btn-primary btn-sm px-4">Browse All Resources</a>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= 4. BOTTOM CTA BANNER ================= -->
        <section class="res-cat-cta-sec">
            <div class="wrap text-center">
                <span class="res-badge-pill"
                    style="background: rgba(255,255,255,0.15); color: #fff; margin-bottom: 12px; display: inline-block;">Global
                    Scholarly Network</span>
                <h2 style="color: #fff; font-size: 28px; font-weight: 800; margin-bottom: 12px;">Looking for Curriculum
                    &amp; Research Materials?</h2>
                <p
                    style="color: rgba(255,255,255,0.85); max-width: 650px; margin: 0 auto 24px; font-size: 15px; line-height: 1.6;">
                    IASSW curates open-access webinars, academic conference proceedings, and global social work standards
                    for universities and practitioners worldwide.
                </p>
                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('resources.search') }}" class="btn-res-cta" style="background: #e59b12;">Resource
                        Hub</a>
                    <a href="{{ url('/resources') }}" class="btn btn-outline-light"
                        style="padding: 13px 28px; font-weight: 600; border-radius: 6px;">View All Thematic Hubs</a>
                </div>
            </div>
        </section>
    </main>
@endsection
