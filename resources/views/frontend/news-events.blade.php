@extends('layouts.master')
@section('title', 'News & Events – IASSW AIETS')

@section('content')
    @php
        $selectedCategory = $selectedCategory ?? request('category', 'all');
        $isViewAll = $isViewAll ?? request()->boolean('view_all') || request()->has('page');

        if (!isset($newsPosts)) {
            $newsQuery = \App\Models\WpPost::published()->posts()->with('meta')->orderByDesc('post_date');
            if ($selectedCategory && $selectedCategory !== 'all') {
                $newsQuery->filterTopic($selectedCategory);
            }
            $newsPosts = $newsQuery->paginate(12)->withQueryString();
        }

        $pressList =
            $pressList ??
            \App\Models\Content::where('type', 'press')
                ->where('published', true)
                ->orderBy('sort')
                ->orderByDesc('published_at')
                ->get();
        $eventsList =
            $eventsList ??
            \App\Models\Content::where('type', 'event')
                ->where('published', true)
                ->orderBy('sort')
                ->orderByDesc('published_at')
                ->get();
        $presidentUpdates =
            $presidentUpdates ??
            \App\Models\Content::where('type', 'president_update')->where('published', true)->orderBy('sort')->get();
        $conferences =
            $conferences ??
            \App\Models\Content::where('type', 'conference')->where('published', true)->orderBy('sort')->get();
        $wswd = $wswd ?? \App\Models\Content::where('type', 'wswd')->where('published', true)->first();
    @endphp

    @php
        $heroImgByPath = [
            'news-events' => 'iassw-news-events-main.svg',
            'news-events/announcements' => 'iassw-news-events-announcements.svg',
            'news-events/presidents-update' => 'iassw-news-events-presidents-update.svg',
            'news-events/in-the-news' => 'iassw-in-the-news.svg',
            'news-events/events-calendar' => 'iassw-events-calendar.svg',
            'news-events/conferences' => 'iassw-word-conferences.svg',
            'news-events/world-social-work-day' => 'iassw-world-social-work-day.svg',
        ];
        $heroImg = $heroImgByPath[$rawPath ?? ''] ?? ($currentMeta['hero_img'] ?? 'iassw-news-events-main.svg');
        $heroBadge = $currentMeta['badge'] ?? 'Global Academic Leadership';
        $heroTitle = $currentMeta['title'] ?? 'Advancing Social Work Education Worldwide';
        $heroDesc =
            $currentMeta['desc'] ??
            'Discover the latest updates, initiatives and global accreditation frameworks from the international social work education community.';
    @endphp

    @include('partials.hero', [
        'img' => $heroImg,
        'badge' => $heroBadge,
        'h1b' => $heroTitle,
        'p' => $heroDesc,
        'btns' => [
            ['All Updates', url('/news-events')],
            ['President’s Update', url('/news-events/presidents-update')],
            ['World Conferences', url('/news-events/conferences')],
        ],
    ])

    @include('partials.breadcrumb', [
        'items' =>
            !empty($currentMeta['title']) && strtolower($currentMeta['title']) !== 'news & announcements'
                ? [['label' => 'News & Events', 'url' => url('/news-events')], ['label' => $currentMeta['title']]]
                : [['label' => 'News & Events']],
        'badge' => $currentMeta['badge'] ?? 'Global Intelligence',
        'badgeIcon' => '📰',
    ])

    <section class="news-events-sec" id="news">
        <div class="wrap">
            <div class="news-sec-header">
                <div class="news-sec-header__left">
                    <span class="news-sec-badge">{{ $currentMeta['badge'] ?? 'Global Intelligence' }}</span>
                    <h2 class="news-sec-title">{{ $currentMeta['title'] ?? 'News & Announcements' }}</h2>
                    <p class="news-sec-desc">
                        {{ $currentMeta['desc'] ?? 'Stay informed about the latest developments, initiatives, scholarly consensus, and announcements from IASSW.' }}
                    </p>
                </div>
                @php
                    $filterBaseUrl = !empty($isAnnouncementsOnly)
                        ? url('/' . ($rawPath ?? 'news-events/announcements'))
                        : url('/news-events');
                @endphp
                @include('partials.news-category-filters', [
                    'activeCategories' => $activeCategories ?? collect(),
                    'selectedCategory' => $selectedCategory ?? 'all',
                    'filterBaseUrl' => $filterBaseUrl,
                    'filterAnchor' => '#news',
                ])
            </div>

            <div class="news-cards-grid" id="newsGrid">
                @forelse ($newsPosts as $i => $post)
                    @php
                        $rawCat = $post->primary_category;
                        $date = $post->formatted_date;
                        $title = $post->clean_title;
                        $text = $post->clean_excerpt;
                        $imgUrl = $post->thumbnail_url ?: asset('images/news-' . (($i % 3) + 1) . '.svg');

                        $badgeLabel = \Illuminate\Support\Str::limit($rawCat ?: 'News', 26);
                        $badgeClass = 'default';
                        $committee = $post->primary_category ?: 'IASSW Editorial';

                        if (
                            stripos($title, 'grant') !== false ||
                            stripos($title, 'scheme') !== false ||
                            stripos($title, 'application') !== false
                        ) {
                            $committee = 'Research Committee';
                        } elseif (
                            stripos($title, 'standard') !== false ||
                            stripos($title, 'education') !== false ||
                            stripos($title, 'curriculum') !== false
                        ) {
                            $committee = 'Curriculum Board';
                        } elseif (
                            stripos($title, 'un ') !== false ||
                            stripos($title, 'statement') !== false ||
                            stripos($title, 'council') !== false ||
                            stripos($title, 'delegation') !== false
                        ) {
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
                            <img src="{{ $imgUrl }}" alt="{{ $title }}" loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('images/news-' . (($i % 3) + 1) . '.svg') }}';" />
                            <span class="news-card__badge news-card__badge--{{ $badgeClass }}">{{ $badgeLabel }}</span>
                            @if ($post->is_members_only)
                                <span
                                    style="position:absolute; top:12px; right:12px; background:linear-gradient(135deg,#f59e0b,#d97706); color:#fff; font-size:10.5px; font-weight:800; padding:4px 10px; border-radius:999px; box-shadow:0 4px 10px rgba(0,0,0,0.22); letter-spacing:0.3px;">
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
                            @if ($hasDeadline)
                                <span class="news-card__deadline">{{ $deadlineText }}</span>
                            @else
                                <span class="news-card__read-time">{{ $readTime }}</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="news-empty-state">
                        <div class="news-empty-state__icon">📰</div>
                        <h4 class="news-empty-state__title">No data available</h4>
                        <p class="news-empty-state__desc">There are currently no records or announcements available in this
                            section.</p>
                        <a href="{{ url('/news-events') }}#news" class="btn btn-sm btn-primary"
                            style="background:#0c4c81; color:#fff; padding:8px 22px; border-radius:6px; font-weight:600;">Browse
                            All News</a>
                    </div>
                @endforelse
            </div>

            @if (!empty($isAnnouncementsOnly))
                @if ($newsPosts->hasPages())
                    <div style="margin-top: 44px;">
                        {{ $newsPosts->links('partials.pagination') }}
                    </div>
                @endif
            @elseif ($newsPosts->count() > 0)
                <div class="news-sec-view-all-wrap">
                    <a href="{{ route('news.all', ['category' => $selectedCategory ?? 'all']) }}"
                        class="btn-view-all-news">
                        VIEW ALL NEWS &amp; ANNOUNCEMENTS
                    </a>
                </div>
            @endif
        </div>
    </section>

    @if (empty($isAnnouncementsOnly))
        <section class="sec" id="president">
            <div class="wrap pres-box">
                <div class="card pb"><span class="pill" style="font-size:11px">From the President</span>
                    <div class="avatar" style="margin-top:16px">
                        <img src="{{ asset('images/president-round.svg') }}"
                            alt="Prof. Antoinette Lombard, President of IASSW" />
                    </div>
                    <h3>Prof. Antoinette Lombard</h3>
                    <p style="font-size:13px;color:var(--soft)">President, International Association of Schools of Social
                        Work
                    </p>
                    <q>“In a polycrisis world, social work education is not merely a technical discipline; it is an ethical
                        pledge for collective human dignity and structural transformation.”</q><a class="link"
                        href="{{ url('/about#presidents') }}">Full Bio & Credentials</a>
                </div>
                <div><span class="pill">Executive Communiqué</span>
                    <h2 style="margin:10px 0">President's Update</h2>
                    <p style="color:var(--soft);margin-bottom:20px">A quarterly message reviewing academic resilience,
                        international accreditation updates, and our joint human rights agenda with United Nations agencies.
                    </p>
                    @php
                        $orderedPresUpdates = $presidentUpdates
                            ? $presidentUpdates
                                ->sortByDesc(function ($u) {
                                    $isLatest = !empty($u->data['is_latest']) ? 1 : 0;
                                    $ts = $u->published_at ? $u->published_at->timestamp : 0;
                                    return sprintf('%d-%012d', $isLatest, $ts);
                                })
                                ->values()
                            : collect();
                        $latestUpdate = $orderedPresUpdates->first();
                        $archivedUpdates = $latestUpdate
                            ? $orderedPresUpdates->where('id', '!=', $latestUpdate->id)->values()
                            : collect();
                    @endphp
                    @if ($latestUpdate)
                        @php
                            $latestDate = preg_replace(
                                '/^Published:\s*/i',
                                '',
                                (string) ($latestUpdate->data['date'] ??
                                    ($latestUpdate->published_at ? $latestUpdate->published_at->format('d/m/y') : '')),
                            );
                            $latestDesc = $latestUpdate->data['text'] ?? ($latestUpdate->data['excerpt'] ?? '');
                            $lPdf = trim((string) ($latestUpdate->data['pdf_url'] ?? ''));
                            $hasLatestPdf = $lPdf !== '' && $lPdf !== '#';
                        @endphp
                        <div class="card">
                            <div class="cb"><span class="tag"
                                    style="background:#2a9d6a">{{ $latestUpdate->data['edition_tag'] ?? 'Latest Edition' }}</span>
                                <span class="date" style="font-size:12px">{{ $latestDate }}</span>
                                <h3>{{ $latestUpdate->data['title'] ?? '' }}</h3>
                                <p>{{ $latestDesc }}</p><br>
                                <div style="display:flex;gap:12px;flex-wrap:wrap">
                                    <a class="cta cta-g"
                                        href="{{ !empty($latestUpdate->data['url']) ? url($latestUpdate->data['url']) : '#' }}"
                                        style="height:44px">Read the Full Update</a>
                                    @if ($hasLatestPdf)
                                        @php
                                            $lPdfUrl = str_starts_with($lPdf, 'http')
                                                ? $lPdf
                                                : asset(ltrim($lPdf, '/'));
                                        @endphp
                                        <a class="cta cta-l" href="{{ $lPdfUrl }}" download target="_blank"
                                            rel="noopener noreferrer" style="height:44px">Download Statement (PDF)</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($archivedUpdates->isNotEmpty())
                        <div class="pres-updates-archive">
                            <div class="pres-updates-archive__head">
                                <span class="pres-updates-archive__title">Previous Presidential Updates</span>
                                <a href="{{ url('/news-events/presidents-update') }}" class="pres-updates-archive__link">
                                    View All Archive &gt;
                                </a>
                            </div>
                            <div class="pres-updates-archive__list">
                                @foreach ($archivedUpdates as $arch)
                                    @php
                                        $archTitle = $arch->data['title'] ?? '';
                                        $archDate = preg_replace(
                                            '/^Published:\s*/i',
                                            '',
                                            (string) ($arch->data['date'] ??
                                                ($arch->published_at ? $arch->published_at->format('d/m/y') : '')),
                                        );
                                        $archUrl = !empty($arch->data['url']) ? url($arch->data['url']) : '#';
                                        $rawPdf = trim((string) ($arch->data['pdf_url'] ?? ''));
                                        $hasArchPdf = $rawPdf !== '' && $rawPdf !== '#';
                                        $archDownload = $hasArchPdf
                                            ? (str_starts_with($rawPdf, 'http')
                                                ? $rawPdf
                                                : asset(ltrim($rawPdf, '/')))
                                            : $archUrl;
                                    @endphp
                                    <div class="pres-update-card">
                                        <div class="pres-update-card__left">
                                            <span class="pres-update-card__dot"></span>
                                            <div class="pres-update-card__content">
                                                <a href="{{ $archUrl }}" class="pres-update-card__title">
                                                    {{ $archTitle }}
                                                </a>
                                                <span class="pres-update-card__date">
                                                    Published: {{ $archDate }}
                                                </span>
                                            </div>
                                        </div>
                                        <a href="{{ $archDownload }}" class="pres-update-card__download"
                                            @if ($hasArchPdf) download target="_blank" rel="noopener noreferrer" title="Download Statement (PDF)" @else title="Read Full Update" @endif
                                            aria-label="{{ $hasArchPdf ? 'Download ' : 'Read ' }}{{ $archTitle }}">
                                            @if ($hasArchPdf)
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="7 10 12 15 17 10"></polyline>
                                                    <line x1="12" y1="15" x2="12" y2="3">
                                                    </line>
                                                </svg>
                                            @else
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <line x1="5" y1="12" x2="19" y2="12">
                                                    </line>
                                                    <polyline points="12 5 19 12 12 19"></polyline>
                                                </svg>
                                            @endif
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="sec sec--tint" id="press">
            <div class="wrap">
                @include('partials.head', [
                    'pill' => 'Global Press & Citations',
                    'h' => 'IASSW in the News',
                    'p' =>
                        'Media coverage, independent scholarly features, and international reporting highlighting IASSW policy advocacy.',
                    'all' => ['View All Media Coverage', url('/news-events/in-the-news')],
                ])
                <div class="g g3">
                    @forelse ($pressList as $p)
                        @php
                            if ($p instanceof \App\Models\WpPost) {
                                $source = str_contains($p->post_title, 'UN')
                                    ? 'UN Delegation'
                                    : (str_contains($p->post_title, 'EASSW')
                                        ? 'EASSW Media'
                                        : (str_contains($p->post_title, 'IFSW')
                                            ? 'IFSW Press'
                                            : 'Global Press'));
                                $pDate = $p->formatted_date;
                                $pTitle = $p->clean_title;
                                $pText = $p->clean_excerpt;
                                $pUrl = route('news.show', $p->post_name ?: $p->ID);
                                $pImg = $p->thumbnail_url;
                            } else {
                                $source = $p->data['source'] ?? 'Global Press';
                                $pDate =
                                    $p->data['date'] ?? ($p->published_at ? $p->published_at->format('d/m/y') : '');
                                $pTitle = $p->data['title'] ?? '';
                                $pText = $p->data['text'] ?? '';
                                $pUrl = !empty($p->data['url']) ? url($p->data['url']) : '#';
                                $pImg = null;
                            }
                        @endphp
                        <article class="card">
                            @if (!empty($pImg))
                                <div class="media" style="--img:url('{{ $pImg }}');height:160px"></div>
                            @endif
                            <div class="cb">
                                <div style="display:flex;justify-content:space-between;font-size:12px">
                                    <b style="color:var(--navy)">{{ $source }}</b>
                                    <span style="color:var(--soft)">{{ $pDate }}</span>
                                </div>
                                <h3 style="margin-top:14px">
                                    <a href="{{ $pUrl }}"
                                        style="color:inherit;text-decoration:none">{{ Str::limit($pTitle, 75) }}</a>
                                </h3>
                                <p>{{ Str::limit($pText, 140) }}</p>
                            </div>
                            <div class="foot"><a class="link" href="{{ $pUrl }}">Read Article &rarr;</a>
                            </div>
                        </article>
                    @empty
                        <p style="grid-column: 1 / -1; text-align: center; color: var(--soft); padding: 30px;">No press
                            coverage entries found.</p>
                    @endforelse
                </div>
                <div class="ctr" style="margin-top:28px">
                    <a class="cta cta-o" href="{{ url('/news-events/in-the-news') }}">VIEW ALL MEDIA &amp; PRESS
                        ARTICLES</a>
                </div>
            </div>
        </section>

        <section class="sec" id="events">
            <div class="wrap">
                <div class="sh">
                    <div><span class="pill">Academic Calendars</span>
                        <h2>Upcoming Events &amp; Webinars</h2>
                        <p>Participate in international colloquia, accredited professional workshops, and policy webinars.
                        </p>
                    </div>
                    <div class="fl" data-filter="#evGrid">
                        <button class="on" data-f="all">All Events</button>
                        <button data-f="Webinar">Webinars</button>
                        <button data-f="Seminar">Seminars</button>
                        <button data-f="Conference">Conferences</button>
                    </div>
                </div>
                <div class="g g3" id="evGrid">
                    @forelse ($eventsList as $e)
                        @php
                            if ($e instanceof \App\Models\WpPost) {
                                $titleLower = strtolower($e->post_title);
                                $eType = str_contains($titleLower, 'webinar')
                                    ? 'Webinar'
                                    : (str_contains($titleLower, 'conference')
                                        ? 'Conference'
                                        : 'Seminar');
                                $eMode = str_contains($titleLower, 'webinar')
                                    ? 'Online Webinar'
                                    : 'International Seminar';
                                $eMonth = $e->post_date ? $e->post_date->format('M') : 'Nov';
                                $eDay = $e->post_date ? $e->post_date->format('d') : '01';
                                $eYear = $e->post_date ? $e->post_date->format('Y') : '2024';
                                $eTime = '';
                                $eSeries = str_contains($titleLower, 'webinar')
                                    ? 'Webinar Series'
                                    : 'Colloquium & Seminars';
                                $eTitle = $e->clean_title;
                                $eText = $e->clean_excerpt;
                                $eNote = 'Registration Open';
                                $eLink = route('news.show', $e->post_name ?: $e->ID);
                            } else {
                                $eType = $e->data['type'] ?? 'Webinar';
                                $eMode = $e->data['mode'] ?? 'Online';
                                $eMonth =
                                    $e->data['month'] ?? ($e->published_at ? $e->published_at->format('M') : 'Nov');
                                $eDay = $e->data['day'] ?? ($e->published_at ? $e->published_at->format('d') : '01');
                                $eYear =
                                    $e->data['year'] ?? ($e->published_at ? $e->published_at->format('Y') : '2026');
                                $eTime = $e->data['time'] ?? '';
                                $eSeries = $e->data['series'] ?? 'Webinar Series';
                                $eTitle = $e->data['title'] ?? '';
                                $eText = $e->data['text'] ?? '';
                                $eNote = $e->data['note'] ?? '';
                                $eLink = !empty($e->data['link']) ? url($e->data['link']) : '#';
                            }
                        @endphp
                        <article class="card ev" data-t="{{ $eType }}">
                            <div class="cb">
                                <div style="display:flex;gap:14px;align-items:center;margin-bottom:12px">
                                    <div class="dt">
                                        <small>{{ $eMonth }}</small>{{ $eDay }}<small>{{ $eYear }}</small>
                                    </div>
                                    <div style="font-size:12px;color:var(--soft)">{{ $eMode }}@if (!empty($eTime))
                                            <br>{{ $eTime }}
                                        @endif
                                    </div>
                                </div>
                                <span class="sub-t">{{ $eSeries }}</span>
                                <h3><a href="{{ $eLink }}"
                                        style="color:inherit;text-decoration:none">{{ Str::limit($eTitle, 70) }}</a></h3>
                                <p>{{ Str::limit(strip_tags($eText), 140) }}</p>
                            </div>
                            <div class="foot">
                                <a class="link" href="{{ $eLink }}">View Event Details &rarr;</a>
                                <small style="color:var(--soft)">{{ $eNote }}</small>
                            </div>
                        </article>
                    @empty
                        <p style="grid-column: 1 / -1; text-align: center; color: var(--soft); padding: 30px;">No upcoming
                            events currently scheduled.</p>
                    @endforelse
                </div>
                <div class="ctr" style="margin-top:28px">
                    <a class="cta cta-o" href="{{ url('/news-events/events-calendar') }}">VIEW ALL SCHEDULED EVENTS &amp;
                        WEBINARS</a>
                </div>
            </div>
        </section>

        <section class="sec sec--tint" id="conferences">
            <div class="wrap">
                @include('partials.head', [
                    'c' => 'ctr',
                    'pill' => 'Global Gatherings',
                    'h' => 'Conferences & Global Gatherings',
                    'p' =>
                        'Major international congresses co-organised by IASSW bringing together deans, professors, researchers, and global agencies.',
                ])
                @php
                    $flagshipConf = $conferences
                        ? $conferences->firstWhere(fn($c) => !empty($c->data['is_flagship'])) ?? $conferences->first()
                        : null;
                    $regionalConfs =
                        $conferences && $flagshipConf ? $conferences->where('id', '!=', $flagshipConf->id) : collect();
                @endphp
                @if ($flagshipConf)
                    <div class="dark"><span class="tag"
                            style="background:var(--gold)">{{ $flagshipConf->data['tag'] ?? 'Flagship' }}</span>
                        <h3>{{ $flagshipConf->data['title'] ?? '' }}</h3>
                        <p>{{ $flagshipConf->data['text'] ?? '' }}</p><a class="cta cta-o"
                            href="{{ !empty($flagshipConf->data['link']) ? url($flagshipConf->data['link']) : '#' }}">EXPLORE
                            CONFERENCE & SUBMIT ABSTRACT</a> <a class="cta cta-w" href="{{ url('/news/15539') }}">View
                            Past
                            2024 Plenary Proceedings</a>
                    </div>
                @endif
                @if ($regionalConfs->isNotEmpty())
                    <div class="g g2">
                        @foreach ($regionalConfs as $rc)
                            @php
                                $tag = $rc->data['tag'] ?? 'Upcoming';
                                $tagBg = str_contains(strtolower($tag), 'proceeding') ? '#2a9d6a' : 'var(--blue)';
                            @endphp
                            <article class="card">
                                <div class="cb"><span class="tag"
                                        style="background:{{ $tagBg }}">{{ $tag }}</span>
                                    <small>{{ $rc->data['meta'] ?? '' }}</small>
                                    <h3>{{ $rc->data['title'] ?? '' }}</h3>
                                    <p>{{ $rc->data['text'] ?? '' }}</p>
                                </div>
                                <div class="foot"><a class="link"
                                        href="{{ !empty($rc->data['link']) ? url($rc->data['link']) : '#' }}">{{ str_contains(strtolower($tag), 'proceeding') ? 'View Proceedings Archive' : 'Explore Conference' }}
                                        &rarr;</a></div>
                            </article>
                        @endforeach
                    </div>
                @endif
                <p class="ctr" style="font-size:14px;color:var(--soft)">Looking for historical proceedings and
                    declarations
                    dating back to 1928? <a class="link" href="{{ url('/about#history') }}">Access IASSW Historical
                        Archive</a></p>
            </div>
        </section>

        <section class="wswd-section" id="wswd">
            <div class="wrap">
                @php
                    $wTitle = $wswd->data['title'] ?? 'World Social Work Day';
                    $wQuote =
                        $wswd->data['quote'] ??
                        '“Celebrating social work, collective action and a more just and inclusive world.”';
                    $wDesc1 =
                        $wswd->data['desc1'] ??
                        'Observed annually on the third Tuesday of March, World Social Work Day is the key global platform highlighting the contributions of the social work profession to societal resilience and systemic wellbeing.';
                    $wDesc2 =
                        $wswd->data['desc2'] ??
                        'Co-organised through the global tripartite partnership between IASSW, the International Federation of Social Workers (IFSW), and the International Council on Social Welfare (ICSW).';
                    $wThemeTitle = $wswd->data['theme_title'] ?? 'Buen Vivir: Shared Future for Transformative Change';
                    $wThemeSub =
                        $wswd->data['theme_sub'] ??
                        'Translated into over 70 languages by member institutions worldwide.';
                    $wImg =
                        !empty($wswd->data['image']) && $wswd->data['image'] !== 'wswd.svg'
                            ? \App\Models\Content::img($wswd->data['image'])
                            : asset('images/wswd-card-clean.png');
                    $wBtn1Text = $wswd->data['button_text_1'] ?? 'VIEW PAST CELEBRATIONS & POSTERS';
                    $wBtn1Url = $wswd->data['button_url_1'] ?? '/news/15290';
                    $wBtn2Text = $wswd->data['button_text_2'] ?? 'EXPLORE WORLD SOCIAL WORK DAY';
                    $wBtn2Url = $wswd->data['button_url_2'] ?? '/news/15276';
                @endphp
                <div class="wswd-grid">
                    <!-- Left Column: Content -->
                    <div class="wswd-content">
                        <span class="wswd-eyebrow">Global Joint Observance</span>
                        <h2 class="wswd-title">{{ $wTitle }}</h2>
                        <div class="wswd-quote">{{ $wQuote }}</div>
                        <p class="wswd-desc">{{ $wDesc1 }}</p>
                        <p class="wswd-desc wswd-desc--partners">
                            Co-organised through the global tripartite partnership between <strong>IASSW</strong> ,
                            <strong>the
                                International Federation of Social Workers (IFSW)</strong> , and <strong>the International
                                Council on Social Welfare (ICSW)</strong> .
                        </p>

                        <div class="wswd-tags">
                            <span class="wswd-tag">IASSW Education</span>
                            <span class="wswd-tag">IFSW Practitioners</span>
                            <span class="wswd-tag">ICSW Social Welfare</span>
                            <span class="wswd-tag-meta">Tripartite Global Agenda</span>
                        </div>

                        <div class="wswd-actions">
                            <a href="{{ !empty($wBtn2Url) ? url($wBtn2Url) : url('/news/15276') }}"
                                class="btn-wswd-primary">
                                {{ $wBtn2Text }}
                            </a>
                            <a href="{{ !empty($wBtn1Url) ? url($wBtn1Url) : url('/news/15290') }}"
                                class="btn-wswd-outline">
                                {{ $wBtn1Text }}
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Visual Poster Card -->
                    <div class="wswd-visual-wrap">
                        <div class="wswd-ambient-gold"></div>
                        <div class="wswd-ambient-slate"></div>

                        <div class="wswd-card">
                            <div class="wswd-card__media">
                                <img src="{{ $wImg }}" alt="{{ $wThemeTitle }}" loading="lazy"
                                    onerror="this.onerror=null; this.src='{{ asset('images/wswd-card-poster.png') }}';" />
                                <div class="wswd-card__overlay">
                                    <span class="wswd-card__badge">Official Global Theme</span>
                                    <h3 class="wswd-card__theme-title">{{ $wThemeTitle }}</h3>
                                    <p class="wswd-card__theme-sub">{{ $wThemeSub }}</p>
                                </div>
                            </div>
                            <div class="wswd-card__footer">
                                <a href="{{ url('/news/15290') }}" class="wswd-card__link">High-Res Vector Posters</a>
                                <a href="{{ url('/news/15276') }}" class="wswd-card__link">Download All Translations</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="dk"><small style="color:var(--gold)">●</small>
            <h2>Stay Connected with IASSW</h2>
            <p>Subscribe to receive our monthly scholarly bulletin, global conference alerts, UN delegation updates, and
                grant
                application calls directly to your inbox.</p>
            <form onsubmit="event.preventDefault()"><input type="email"
                    placeholder="Enter your institutional email address..."><button>SUBSCRIBE</button></form>
            <p style="font-size:12px;margin-top:12px">I agree to the privacy policy and receiving educational communiqués.
                Unsubscribe at any time.</p>
        </section>
    @endif
@endsection
