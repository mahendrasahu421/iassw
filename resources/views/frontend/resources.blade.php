@extends('layouts.master')
@section('title', 'Resources & Knowledge – IASSW AIETS')

@section('content')

    <!-- ================= 1. HERO BANNER (RESOURCES & KNOWLEDGE) ================= -->
    <section class="site-hero phero res-hero" style="--img:url('{{ asset('images/iassw-resources/resources-main.svg') }}'); background: var(--img) center / cover no-repeat, #0c4c81;">
        <div class="wrap site-hero__frame">
            <div class="res-hero__inner site-hero__copy">
                
                <h1 class="res-hero__title">
                    <span class="res-hero__title-white">Resources  &amp;</span><br>
                    <span class="res-hero__title-accent">Knowledge Hub</span>
                </h1>
                <p class="res-hero__desc">
                    Explore verified official documents, global educational guidelines, research publications, and high-impact webinars from IASSW and international partner networks.
                </p>
                <div class="res-hero__actions site-hero__actions">
                    <a href="#curated" class="btn-res-gold">EXPLORE CURATED RESOURCES</a>
                    <a href="#all-resources" class="btn-res-white">BROWSE ALL RESOURCES</a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Resources & Knowledge'],
        ],
        'badge' => 'Global Knowledge Hub',
        'badgeIcon' => '📚',
    ])

    <!-- ================= 2. FLOATING SEARCH BOX (SCREENSHOT 1) ================= -->
    <div class="res-search-container">
        <div class="wrap">
            <div class="res-search-card">
                <form action="{{ url('/resources') }}#all-resources" method="GET" class="m-0">
                    <div class="res-search-card__top">
                        <div class="res-search-input-wrap">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text" 
                                   name="q" 
                                   value="{{ request('q', $searchQuery ?? '') }}" 
                                   placeholder="Search reports, publications, webinars and educational resources..."
                                   autocomplete="off">
                            @if(request('category') && request('category') !== 'all')
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                        </div>
                        <button type="submit" class="btn-res-search-submit">
                            SEARCH
                        </button>
                    </div>

                    <div class="res-search-card__bottom">
                        <span class="res-popular-label">Popular Searches:</span>
                        <a href="{{ url('/resources?q=Global+Standards') }}#all-resources" class="res-popular-tag">“Global Standards”</a>
                        <a href="{{ url('/resources?q=Social+Work+Research') }}#all-resources" class="res-popular-tag">“Social Work Research”</a>
                        <a href="{{ url('/resources?q=Ethics') }}#all-resources" class="res-popular-tag">“Ethics”</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= 3. CURATED COLLECTION SECTION (SCREENSHOT 2) ================= -->
    <section class="res-curated-section" id="curated">
        <div class="wrap">
            <div class="res-sec-head">
                <span class="res-badge-pill">Curated Collection</span>
                <h2 class="res-sec-title">Explore Our Special Interest Groups</h2>
                <p class="res-sec-desc">
                    Verified official documents, global educational guidelines, and high-impact webinars from IASSW.
                </p>
            </div>

            <!-- Dynamic Section Filter for Special Interest Groups & Curated Hub -->
            @if(isset($curatedFilters) && count($curatedFilters) > 0)
                <div class="res-curated-filter-bar">
                    @foreach($curatedFilters as $filterKey => $filterInfo)
                        <button type="button" 
                                class="res-curated-filter-btn {{ $filterKey === 'all' ? 'active' : '' }}" 
                                data-filter="{{ $filterKey }}">
                            {{ $filterInfo['label'] }}
                            @if(isset($filterInfo['count']) && $filterInfo['count'] > 0)
                                <span class="res-curated-filter-count">({{ $filterInfo['count'] }})</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @endif

            <div class="res-cards-grid" id="curated-cards-grid">
                @if(isset($curatedItems) && $curatedItems->isNotEmpty())
                    @foreach($curatedItems as $card)
                        <article class="res-card-item res-curated-card-wrapper" 
                                 data-tags="{{ implode(' ', $card['filter_tags'] ?? ['all']) }}">
                            <div class="res-card-item__media">
                                <img src="{{ $card['image'] }}" 
                                     alt="{{ $card['title'] }}" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='{{ asset('images/resource-curated-1.png') }}';">
                                <span class="res-card-item__media-badge" style="background: {{ $card['badge_color'] ?? '#0284c7' }};">
                                    {{ $card['badge'] }}
                                </span>
                            </div>
                            <div class="res-card-item__body">
                                <span class="res-card-item__cat">{{ $card['category'] }}</span>
                                <h3 class="res-card-item__title">
                                    <a href="{{ $card['url'] }}" style="color: inherit; text-decoration: none;">
                                        {{ $card['title'] }}
                                    </a>
                                </h3>
                                <p class="res-card-item__desc">
                                    {{ $card['desc'] }}
                                </p>
                            </div>
                            <div class="res-card-item__footer">
                                <a href="{{ $card['url'] }}" class="res-card-action-link">
                                    {{ $card['action_label'] ?? 'Read More →' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                @else
                    <!-- Fallback static items -->
                    <article class="res-card-item res-curated-card-wrapper" data-tags="all standards">
                        <div class="res-card-item__media">
                            <img src="{{ asset('images/resource-curated-1.png') }}" alt="Global Standards for Social Work Education and Training">
                            <span class="res-card-item__media-badge">PDF Document</span>
                        </div>
                        <div class="res-card-item__body">
                            <span class="res-card-item__cat">Global Standards</span>
                            <h3 class="res-card-item__title">Global Standards for Social Work Education and Training</h3>
                            <p class="res-card-item__desc">
                                Defines international benchmarks for curriculum design, faculty excellence, and field practicum quality.
                            </p>
                        </div>
                        <div class="res-card-item__footer">
                            <a href="{{ url('/resources?q=Global+Standards') }}#all-resources" class="res-card-action-link">
                                Read More &rarr;
                            </a>
                        </div>
                    </article>
                    <article class="res-card-item res-curated-card-wrapper" data-tags="all standards ethics">
                        <div class="res-card-item__media">
                            <img src="{{ asset('images/resource-curated-2.png') }}" alt="Global Social Work Statement of Ethical Principles">
                            <span class="res-card-item__media-badge" style="background: #0284c7;">Ethics Statement</span>
                        </div>
                        <div class="res-card-item__body">
                            <span class="res-card-item__cat">Ethical Framework</span>
                            <h3 class="res-card-item__title">Global Social Work Statement of Ethical Principles</h3>
                            <p class="res-card-item__desc">
                                Outlines core ethical commitments to human rights, social justice, and professional integrity across global contexts.
                            </p>
                        </div>
                        <div class="res-card-item__footer">
                            <a href="{{ url('/resources?q=Ethics') }}#all-resources" class="res-card-action-link">
                                View Resource &rarr;
                            </a>
                        </div>
                    </article>
                    <article class="res-card-item res-curated-card-wrapper" data-tags="all webinars">
                        <div class="res-card-item__media">
                            <img src="{{ asset('images/resource-curated-3.png') }}" alt="IASSW & Power Us Joint Webinars 2023">
                            <span class="res-card-item__media-badge">Video Series</span>
                        </div>
                        <div class="res-card-item__body">
                            <span class="res-card-item__cat">Collaborative Webinars</span>
                            <h3 class="res-card-item__title">IASSW &amp; Power Us Joint Webinars 2023</h3>
                            <p class="res-card-item__desc">
                                Recorded sessions exploring user involvement, experiential knowledge, and inclusion in social work education.
                            </p>
                        </div>
                        <div class="res-card-item__footer">
                            <a href="{{ route('resources.category', 'joint-webinars') }}" class="res-card-action-link">
                                Watch Webinar &rarr;
                            </a>
                        </div>
                    </article>
                @endif
            </div>

            <div id="curated-empty-notice" style="display: none; margin-top: 24px; text-align: center; padding: 36px 20px; background: #ffffff; border-radius: 12px; border: 1px dashed #cbd5e1;">
                <p style="margin: 0; color: #64748b; font-weight: 600;">No resources found under this section category.</p>
            </div>
        </div>
    </section>

    <!-- ================= 4. BROWSE RESOURCES BY CATEGORY ================= -->
    <section class="res-categories-section" id="thematic-hubs">
        <div class="wrap">
            <div class="res-sec-head">
                <span class="res-badge-pill">Thematic Hubs</span>
                <h2 class="res-sec-title">Browse Resources by Category</h2>
                <p class="res-sec-desc">
                    Find relevant publications, policy papers, webinars and field curriculum tools categorized by global themes.
                </p>
            </div>

            <div class="res-category-grid">
                <!-- Cat 1: IASSW Global Documents -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">IASSW Global Documents</h3>
                    <p class="res-cat-card__desc">
                        Official standards, ethical principles, global definitions, and other foundational documents.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">14 Verified Items</span>
                        <a href="{{ route('resources.category', 'global-documents') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>

                <!-- Cat 2: Social Work Education & Training -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">Social Work Education &amp; Training</h3>
                    <p class="res-cat-card__desc">
                        Educational standards, e-learning modules, teaching resources, and curriculum training guides.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">22 Verified Items</span>
                        <a href="{{ route('resources.category', 'education') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>

                <!-- Cat 3: Research & Scholarship -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">Research &amp; Scholarship</h3>
                    <p class="res-cat-card__desc">
                        Research projects, scholarly work, research-related publications, and knowledge-sharing initiatives.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">18 Verified Items</span>
                        <a href="{{ route('resources.category', 'research') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>

                <!-- Cat 4: Publications -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">Publications</h3>
                    <p class="res-cat-card__desc">
                        IASSW publications, Social Dialogue magazine issues, and relevant books or scholarly journals.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">35 Verified Items</span>
                        <a href="{{ route('resources.category', 'publications') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>

                <!-- Cat 5: Policy & Advocacy -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">Policy &amp; Advocacy</h3>
                    <p class="res-cat-card__desc">
                        Official policy statements, ethical principles, global advocacy resources, and social development documents.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">12 Verified Items</span>
                        <a href="{{ route('resources.category', 'policy-advocacy') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>

                <!-- Cat 6: Webinars & Multimedia -->
                <div class="res-cat-card">
                    <div class="res-cat-card__icon-box">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <h3 class="res-cat-card__title">Webinars &amp; Multimedia</h3>
                    <p class="res-cat-card__desc">
                        Webinars, video recordings, podcasts, educational workshops, and multimedia resources.
                    </p>
                    <div class="res-cat-card__footer">
                        <span class="res-cat-card__count">28 Verified Items</span>
                        <a href="{{ route('resources.category', 'webinars-multimedia') }}" class="res-cat-card__link">
                            Explore Category &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 5. ALL RESOURCES REPOSITORY & SEARCH RESULTS ================= -->
    <section class="res-recent-section" id="all-resources">
        <div class="wrap">
            <div class="res-recent-head">
                <div>
                    <span class="res-badge-pill" style="margin-bottom: 8px;">Knowledge Repository</span>
                    <h2 style="font-size: 28px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
                        @if(!empty($searchQuery))
                            Search Results for "{{ $searchQuery }}"
                        @elseif(($selectedCategory ?? 'all') !== 'all')
                            Resources in {{ ucwords(str_replace('-', ' ', $selectedCategory)) }}
                        @else
                            Recently Added Resources
                        @endif
                    </h2>
                    <p style="font-size: 14px; color: #64748b; margin: 0;">
                        Showing {{ $pagedItems->firstItem() ?? 0 }}–{{ $pagedItems->lastItem() ?? 0 }} of {{ $pagedItems->total() }} records from the international database.
                    </p>
                </div>

                <!-- Category Filter Pills -->
                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    <a href="{{ url('/resources') }}#all-resources" 
                       class="btn-res-outline-head {{ ($selectedCategory ?? 'all') === 'all' && empty($searchQuery) ? 'active bg-primary text-white border-primary' : '' }}"
                       style="{{ ($selectedCategory ?? 'all') === 'all' && empty($searchQuery) ? 'background: #0c4c81; color: #fff !important; border-color: #0c4c81;' : '' }}">
                        All ({{ $categoryCounts['all'] ?? 21 }})
                    </a>
                    <a href="{{ url('/resources?category=joint-webinars') }}#all-resources" 
                       class="btn-res-outline-head"
                       style="{{ ($selectedCategory ?? '') === 'joint-webinars' ? 'background: #0c4c81; color: #fff !important; border-color: #0c4c81;' : '' }}">
                        Joint Webinars ({{ $categoryCounts['joint-webinars'] ?? 10 }})
                    </a>
                    <a href="{{ url('/resources?category=un-days') }}#all-resources" 
                       class="btn-res-outline-head"
                       style="{{ ($selectedCategory ?? '') === 'un-days' ? 'background: #0c4c81; color: #fff !important; border-color: #0c4c81;' : '' }}">
                        UN Days ({{ $categoryCounts['un-days'] ?? 9 }})
                    </a>
                    <a href="{{ url('/resources?category=other-resources') }}#all-resources" 
                       class="btn-res-outline-head"
                       style="{{ ($selectedCategory ?? '') === 'other-resources' ? 'background: #0c4c81; color: #fff !important; border-color: #0c4c81;' : '' }}">
                        Other ({{ $categoryCounts['other-resources'] ?? 2 }})
                    </a>
                    <a href="{{ url('/resources?category=global-documents') }}#all-resources" 
                       class="btn-res-outline-head"
                       style="{{ ($selectedCategory ?? '') === 'global-documents' ? 'background: #0c4c81; color: #fff !important; border-color: #0c4c81;' : '' }}">
                        Global Documents ({{ $categoryCounts['global-documents'] ?? 9 }})
                    </a>
                </div>
            </div>

            @if(!empty($searchQuery))
                <div class="alert alert-info d-flex align-items-center justify-content-between mb-4" style="border-radius: 8px;">
                    <div>
                        <strong>Search filter active:</strong> Found {{ $items->count() }} result(s) matching "<em>{{ $searchQuery }}</em>".
                    </div>
                    <a href="{{ url('/resources') }}#all-resources" class="btn btn-sm btn-outline-secondary">Clear Search</a>
                </div>
            @endif

            <div class="res-main-grid row g-4">
                <!-- Left: Resources List -->
                <div class="res-main-col col-lg-8">
                    <div class="res-recent-list">
                        @forelse($pagedItems as $item)
                            <article class="res-recent-card">
                                @if(!empty($item['thumbnail']))
                                    <div class="res-recent-card__thumb-box">
                                        <a href="{{ $item['url'] }}" class="res-recent-card__thumb-link">
                                            <img src="{{ $item['thumbnail'] }}" 
                                                 alt="{{ $item['title'] }}" 
                                                 loading="lazy" 
                                                 onerror="this.onerror=null; this.src='{{ asset('images/resource-curated-1.png') }}';">
                                            @if(!empty($item['has_video']))
                                                <span class="res-recent-card__play-badge">▶</span>
                                            @endif
                                        </a>
                                    </div>
                                @endif
                                <div class="res-recent-card__info">
                                    <div class="res-recent-card__top">
                                        @if(!empty($item['is_new']))
                                            <span class="badge bg-warning text-dark fw-bold me-1" style="font-size: 10px; letter-spacing: 0.5px;">NEW</span>
                                        @endif
                                        <span class="res-tag-status res-tag-status--new">
                                            {{ $item['badge'] }}
                                        </span>
                                        <span class="badge bg-light text-secondary border" style="font-size: 11px;">
                                            {{ $item['category'] }}
                                        </span>
                                        <span class="res-recent-card__date">
                                            {{ $item['meta'] }}
                                        </span>
                                    </div>
                                    <h3 class="res-recent-card__title">
                                        <a href="{{ $item['url'] }}" style="color: inherit; text-decoration: none;">
                                            {{ $item['icon'] }} {{ $item['title'] }}
                                        </a>
                                    </h3>
                                    <p class="res-recent-card__desc">
                                        {{ $item['desc'] }}
                                    </p>
                                </div>
                                <div class="res-recent-card__actions">
                                    <a href="{{ $item['url'] }}" class="btn-res-view">
                                        {{ $item['action_label'] }} &rarr;
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="text-center py-5 bg-white rounded border">
                                <div style="font-size: 40px; margin-bottom: 12px;">🔍</div>
                                <h4 class="fw-bold text-dark">No resources found</h4>
                                <p class="text-muted small">No items matched your search query. Try different keywords or clear the filter.</p>
                                <a href="{{ url('/resources') }}#all-resources" class="btn btn-primary btn-sm px-4">View All Resources</a>
                            </div>
                        @endforelse
                    </div>

                    {{-- Dynamic Pagination Component --}}
                    @if(isset($pagedItems) && $pagedItems->hasPages())
                        <div class="res-pagination-wrap mt-4" style="display: flex; gap: 6px; align-items: center; justify-content: center; padding: 20px 0;">
                            {{-- Previous Page Link --}}
                            @if ($pagedItems->onFirstPage())
                                <span class="pg-link disabled" style="opacity: 0.45; padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #94a3b8; pointer-events: none; background: #fff;">&lsaquo; Previous</span>
                            @else
                                <a href="{{ $pagedItems->previousPageUrl() }}" class="pg-link" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0c4c81; text-decoration: none; font-weight: 700; background: #fff; transition: all 0.2s;">&lsaquo; Previous</a>
                            @endif

                            {{-- Numbered Page Links --}}
                            @foreach ($pagedItems->getUrlRange(1, $pagedItems->lastPage()) as $page => $url)
                                @if ($page == $pagedItems->currentPage())
                                    <span class="pg-link on" style="padding: 9px 16px; background: #0c4c81; border: 1px solid #0c4c81; border-radius: 8px; font-size: 13px; color: #ffffff; font-weight: 700; box-shadow: 0 2px 6px rgba(12, 76, 129, 0.2);">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="pg-link" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0c4c81; text-decoration: none; font-weight: 600; background: #fff; transition: all 0.2s;">{{ $page }}</a>
                                @endif
                            @endforeach

                            {{-- Next Page Link --}}
                            @if ($pagedItems->hasMorePages())
                                <a href="{{ $pagedItems->nextPageUrl() }}" class="pg-link" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0c4c81; text-decoration: none; font-weight: 700; background: #fff; transition: all 0.2s;">Next &rsaquo;</a>
                            @else
                                <span class="pg-link disabled" style="opacity: 0.45; padding: 9px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; color: #94a3b8; pointer-events: none; background: #fff;">Next &rsaquo;</span>
                            @endif
                        </div>
                    @endif
                </div>

                                <!-- Right: Featured Strategic Plan & Contribute Sidebar (Screenshot 3) -->
                <div class="res-sidebar-col col-lg-4">
                    <!-- Featured Resource Widget -->
                    <div class="res-featured-widget card border-0 shadow-sm mb-4">
                        <div class="res-featured-widget__banner">
                            <span class="res-featured-widget__badge badge bg-primary position-absolute">Featured Strategic Doc</span>
                        </div>
                        <div class="res-featured-widget__body card-body p-4">
                            <span class="res-featured-widget__tag badge bg-warning text-dark mb-2">Global Roadmap</span>
                            <h4 class="res-featured-widget__title fw-bold mb-2 text-dark">IASSW Strategic Plan 2025-2030</h4>
                            <p class="res-featured-widget__desc text-muted small mb-3">
                                Comprehensive roadmap for advancing global social work curricula, human rights benchmarks, and worldwide academic solidarity.
                            </p>
                            <a href="{{ url('/resources?q=Strategic+Plan') }}#all-resources" class="res-featured-widget__btn btn btn-outline-primary btn-sm w-100 fw-bold py-2">
                                Access Strategic Plan &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Contribute Knowledge Widget -->
                    <div class="res-contribute-widget card border-0 shadow-sm p-4 text-white">
                        <h4 class="res-contribute-widget__title fw-bold mb-2 text-white">Contribute Knowledge</h4>
                        <p class="res-contribute-widget__desc small mb-3">
                            Are you a social work educator or researcher? Submit your reports, papers, and webinar presentations to our international committee.
                        </p>
                        <a href="{{ route('resources.contribute') }}" class="res-contribute-widget__btn btn btn-light btn-sm fw-bold text-primary w-100 py-2">
                            Submit a Resource &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= 6. CALL TO ACTION BAND ================= -->
    <section class="res-cta-band">
        <div class="wrap">
            <span class="res-cta-pill">Worldwide Academic Solidarity</span>
            <h2 class="res-cta-title">BE PART OF THE GLOBAL KNOWLEDGE NETWORK</h2>
            <p class="res-cta-desc">
                Connect, publish and contribute to the future of social work education. Uniting scholars, schools and practitioners across five continents.
            </p>
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="{{ route('resources.contribute') }}" class="btn-res-cta">CONTRIBUTE A RESOURCE</a>
                <a href="{{ url('/members') }}" class="btn-res-white" style="box-shadow: 0 4px 14px rgba(0,0,0,0.25);">BECOME A MEMBER</a>
            </div>
        </div>
    </section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.res-curated-filter-btn');
    const cards = document.querySelectorAll('.res-curated-card-wrapper');
    const emptyNotice = document.getElementById('curated-empty-notice');

    if (!filterBtns.length || !cards.length) return;

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            let visibleCount = 0;

            cards.forEach(card => {
                const tagsStr = card.getAttribute('data-tags') || '';
                const tags = tagsStr.split(' ').filter(Boolean);

                if (filter === 'all' || tags.includes(filter)) {
                    card.style.display = 'flex';
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(6px)';
                    requestAnimationFrame(() => {
                        card.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    });
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (emptyNotice) {
                emptyNotice.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });
    });

    // Check URL query param or hash for automatic filter trigger
    const urlParams = new URLSearchParams(window.location.search);
    const initialFilter = urlParams.get('sig_filter');
    if (initialFilter) {
        const targetBtn = document.querySelector(`.res-curated-filter-btn[data-filter="${initialFilter}"]`);
        if (targetBtn) {
            targetBtn.click();
        }
    }
});
</script>
@endpush

@endsection
