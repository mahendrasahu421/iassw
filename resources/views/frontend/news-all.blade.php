@extends('layouts.master')
@section('title', 'News & Announcements – IASSW AIETS')

@section('content')
<main class="news-all-page">
    <!-- ================= 1. FIRST SECTION / HERO BANNER (Standard Site-Wide Size) ================= -->
    @include('partials.hero', [
        'img' => 'hero-news.svg',
        'badge' => 'Global Academic Leadership',
        'h1b' => 'Advancing Social Work Education Worldwide',
        'p' => 'Discover the latest updates, initiatives and global accreditation frameworks from the international social work education community.',
        'btns' => [
            ['All Updates', url('/news-events/all?category=all')],
            ['President’s Update', url('/news-events/presidents-update')],
            ['World Conferences', url('/news-events/conferences')]
        ],
    ])

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'News & Events', 'url' => url('/news-events')],
            ['label' => 'All News & Announcements'],
        ],
        'badge' => 'Global Intelligence',
        'badgeIcon' => '📰',
    ])

    <!-- ================= 2. SECOND SECTION: NEWS & ANNOUNCEMENTS (Matches Shared Screenshot) ================= -->
    <section class="news-all-grid-sec" id="news">
        <div class="wrap">
            <!-- Section Header (Matches Screenshot) -->
            <div class="news-sec-header">
                <div class="news-sec-header__left">
                    <span class="news-sec-badge">{{ $pageBadge ?? 'Global Intelligence' }}</span>
                    <h2 class="news-sec-title">{{ $pageTitle ?? 'News & Announcements' }}</h2>
                    <p class="news-sec-desc">{{ $pageDesc ?? 'Stay informed about the latest developments, initiatives, scholarly consensus, and announcements from IASSW.' }}</p>
                </div>
                @include('partials.news-category-filters', [
                    'activeCategories' => $activeCategories ?? collect(),
                    'selectedCategory' => $selectedCategory ?? 'all',
                    'filterBaseUrl' => route('news.all'),
                    'filterAnchor' => '#news',
                ])
            </div>

            @if($newsPosts->count() > 0)
                <div class="news-cards-grid" id="newsAllGrid">
                    @foreach ($newsPosts as $i => $post)
                        @php
                            $rawCat = $post->primary_category;
                            $date = $post->formatted_date;
                            $title = $post->clean_title;
                            $text = $post->clean_excerpt;
                            $imgUrl = $post->thumbnail_url ?: asset('images/news-' . (($i % 3) + 1) . '.svg');

                            $badgeLabel = \Illuminate\Support\Str::limit($rawCat ?: 'News', 26);
                            $badgeClass = 'default';
                            $committee = $post->primary_category ?: 'IASSW Editorial';

                            if (stripos($title, 'grant') !== false || stripos($title, 'scheme') !== false || stripos($title, 'application') !== false) {
                                $committee = 'Research Committee';
                            } elseif (stripos($title, 'standard') !== false || stripos($title, 'education') !== false || stripos($title, 'curriculum') !== false) {
                                $committee = 'Curriculum Board';
                            } elseif (stripos($title, 'un ') !== false || stripos($title, 'statement') !== false || stripos($title, 'council') !== false || stripos($title, 'delegation') !== false) {
                                $committee = 'UN Representative Team';
                            }

                            $hasDeadline = false;
                            $deadlineText = '';
                            if (preg_match('/(deadline|apply by|applications|grant|small grants)/i', $title)) {
                                $hasDeadline = true;
                                $deadlineText = 'Deadline: Dec 1';
                            }

                            $wordCount = str_word_count(strip_tags($post->post_content ?? $text));
                            $readMinutes = max(2, min(7, ceil($wordCount / 180)));
                            $readTime = $readMinutes . ' min read';
                        @endphp
                        <article class="news-card">
                            <div class="news-card__media">
                                <img src="{{ $imgUrl }}" 
                                     alt="{{ $title }}" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='{{ asset('images/news-' . (($i % 3) + 1) . '.svg') }}';" />
                                <span class="news-card__badge news-card__badge--{{ $badgeClass }}">{{ $badgeLabel }}</span>
                                @if($post->is_members_only)
                                    <span style="position:absolute; top:12px; right:12px; background:linear-gradient(135deg,#f59e0b,#d97706); color:#fff; font-size:10.5px; font-weight:800; padding:4px 10px; border-radius:999px; box-shadow:0 4px 10px rgba(0,0,0,0.22); letter-spacing:0.3px;">
                                        🔒 Members Only
                                    </span>
                                @endif
                            </div>
                            <div class="news-card__body">
                                <div class="news-card__meta">
                                    <span class="news-card__date">{{ $date }}</span>
                                    <span class="news-card__committee">{{ $committee }}</span>
                                </div>
                                <h3 class="news-card__title">
                                    <a href="{{ route('news.show', $post->post_name ?: $post->ID) }}">{{ $title }}</a>
                                </h3>
                                <p class="news-card__desc">{{ $text }}</p>
                            </div>
                            <div class="news-card__footer">
                                <a href="{{ route('news.show', $post->post_name ?: $post->ID) }}" class="news-card__read-link">
                                    Read More
                                </a>
                                @if($hasDeadline)
                                    <span class="news-card__deadline">{{ $deadlineText }}</span>
                                @else
                                    <span class="news-card__read-time">{{ $readTime }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Full Pagination Controls Enabled on this Dedicated Page --}}
                <div style="margin-top: 48px;">
                    {{ $newsPosts->links('partials.pagination') }}
                </div>
            @else
                {{-- Appropriate Empty State Message When No Data Is Available --}}
                <div class="news-empty-state">
                    <div class="news-empty-state__icon">📰</div>
                    <h3 class="news-empty-state__title">No data available</h3>
                    <p class="news-empty-state__desc">There are currently no records or announcements available in this section.</p>
                    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                        <a href="{{ route('news.all', ['category' => 'all']) }}" class="btn btn-sm btn-primary" style="background:#0c4c81; color:#fff; padding:10px 24px; border-radius:6px; font-weight:600; text-decoration:none;">View All News</a>
                    </div>
                </div>
            @endif
        </div>
    </section>
</main>
@endsection