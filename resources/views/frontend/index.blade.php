@extends('layouts.master')

@section('content')
    @php
        $homeSettings = \App\Http\Controllers\Admin\HomePageController::getSettings();

        $heroSlides = collect();
        try {
            $heroSlides = \Illuminate\Support\Facades\Cache::remember('iassw_home_slides_v1', 600, function () {
                return \App\Models\HomeSlide::active()->get();
            });
        } catch (\Throwable $e) {
            $heroSlides = collect();
        }

        if ($heroSlides->isEmpty()) {
            $heroSlides = collect([
                new \App\Models\HomeSlide([
                    'media_type' => 'image',
                    'image_path' => 'images/hero.svg',
                    'video_url' => null,
                    'badge_text' => null,
                    'title' => 'Advancing Global',
                    'title_highlight' => 'Social Work Excellence',
                    'subtitle' =>
                        'Promoting excellence in social work education, research and scholarship in pursuit of a more just and equitable world.',
                    'primary_btn_text' => 'About IASSW',
                    'primary_btn_url' => '/about',
                    'secondary_btn_text' => 'Become a Member',
                    'secondary_btn_url' => '/members',
                    'is_active' => true,
                ]),
            ]);
        }

        // Expand each active slide into renderable hero frames (1 frame per image on multi-image slides, or 1 frame per video slide)
        $heroFrames = [];
        foreach ($heroSlides as $slide) {
            if ($slide->media_type === 'video' && $slide->video_url) {
                $heroFrames[] = [
                    'media_type' => 'video',
                    'image_url' => $slide->image_path ? $slide->image_url : null,
                    'video_source_url' => $slide->video_source_url,
                    'youtube_id' => $slide->youtube_id,
                    'badge_text' => $slide->badge_text,
                    'title' => $slide->title,
                    'title_highlight' => $slide->title_highlight,
                    'subtitle' => $slide->subtitle,
                    'primary_btn_text' => $slide->primary_btn_text,
                    'primary_btn_url' => $slide->primary_btn_url,
                    'secondary_btn_text' => $slide->secondary_btn_text,
                    'secondary_btn_url' => $slide->secondary_btn_url,
                ];
            } else {
                foreach ($slide->all_image_urls as $imgUrl) {
                    $heroFrames[] = [
                        'media_type' => 'image',
                        'image_url' => $imgUrl,
                        'video_source_url' => null,
                        'youtube_id' => null,
                        'badge_text' => $slide->badge_text,
                        'title' => $slide->title,
                        'title_highlight' => $slide->title_highlight,
                        'subtitle' => $slide->subtitle,
                        'primary_btn_text' => $slide->primary_btn_text,
                        'primary_btn_url' => $slide->primary_btn_url,
                        'secondary_btn_text' => $slide->secondary_btn_text,
                        'secondary_btn_url' => $slide->secondary_btn_url,
                    ];
                }
            }
        }

        $pillarIcons = [
            '<path d="M2 9l10-5 10 5-10 5z" /><path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5" />',
            '<circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" />',
            '<circle cx="11" cy="11" r="7" /><path d="M21 21l-5-5" />',
            '<circle cx="12" cy="12" r="9" /><path d="M12 3v18M3 12h18" /><circle cx="12" cy="12" r="3" />',
        ];
    @endphp

    @include('partials.hero-slider', [
        'heroId' => 'homeHero',
        'heroFrames' => $heroFrames,
        'autoplay' => $homeSettings['slider_autoplay'],
        'interval' => $homeSettings['slider_interval'],
    ])

    {{-- ================= 2. DYNAMIC ABOUT / WHO WE ARE SECTION ================= --}}
    <section class="about-sec" id="about">
        <div class="wrap">
            <div class="about-wrap">
                @if (!empty($homeSettings['about_pill']))
                    <span class="pill">{{ $homeSettings['about_pill'] }}</span>
                @endif
                <h2>
                    {{ $homeSettings['about_heading'] }}
                    @if (!empty($homeSettings['about_heading_accent']))
                        <span>{{ $homeSettings['about_heading_accent'] }}</span>
                    @endif
                </h2>
                <p>{{ $homeSettings['about_description'] }}</p>
            </div>

            <div class="pillars">
                @foreach ($homeSettings['about_pillars'] as $pIdx => $pillar)
                    <a class="pillar" href="{{ url($pillar['link_url'] ?: '/about') }}">
                        <div class="ico"><svg viewBox="0 0 24 24">{!! $pillarIcons[$pIdx % 4] !!}</svg></div>
                        <h3>{{ $pillar['title'] }}</h3>
                        <p>{{ $pillar['desc'] }}</p>
                        <div class="foot"><span class="link">{{ $pillar['link_text'] ?: 'Learn More' }}</span></div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 3. DYNAMIC LATEST NEWS & ANNOUNCEMENTS ================= --}}
    @php
        $homeLatestPosts = \Illuminate\Support\Facades\Cache::remember('iassw_home_latest_posts_v1', 300, function () {
            return \App\Models\WpPost::published()
                ->posts()
                ->with('meta')
                ->orderByDesc('post_date')
                ->orderByDesc('ID')
                ->take(5)
                ->get();
        });
        $heroNewsPost = $homeLatestPosts->first();
        $gridNewsPosts = $homeLatestPosts->slice(1, 4)->values();
    @endphp
    <section class="news">
        <div class="wrap">
            <div class="news-top">
                <div>
                    <span class="pill">{{ $homeSettings['news_pill'] }}</span>
                    <h2>{{ $homeSettings['news_heading'] }}</h2>
                </div>
                <a class="vall" href="{{ url('/news-events#news') }}">View All News &rarr;</a>
            </div>
            <div class="news-grid">
                <!-- Left: Single Big Box -->
                <div class="news-left">
                    @if ($heroNewsPost)
                        @php
                            $heroThumb = $heroNewsPost->thumbnail_url ?: asset('images/news-1.svg');
                            $heroUrl =
                                $heroNewsPost->post_type === 'resource'
                                    ? url('/resources/' . ($heroNewsPost->post_name ?: $heroNewsPost->ID))
                                    : url('/news/' . ($heroNewsPost->post_name ?: $heroNewsPost->ID));
                        @endphp
                        <a class="card feat feat--lg" href="{{ $heroUrl }}">
                            <div class="img" style="background-image: url('{{ $heroThumb }}')"
                                data-images="{{ $heroThumb }}">
                                <span
                                    class="tag tag--gold">{{ strtoupper($heroNewsPost->primary_category ?: 'FEATURED UPDATE') }}</span>
                                <div class="feat-content">
                                    <small>{{ $heroNewsPost->formatted_date }} • IASSW</small>
                                    <h3>{{ $heroNewsPost->clean_title }}</h3>
                                </div>
                            </div>
                        </a>
                    @endif
                </div>

                <!-- Right: 4 Boxes (2x2 Grid) -->
                <div class="news-right">
                    <div class="news-subgrid">
                        @foreach ($gridNewsPosts as $gp)
                            @php
                                $gpThumb = $gp->thumbnail_url ?: asset('images/news-1.svg');
                                $gpUrl =
                                    $gp->post_type === 'resource'
                                        ? url('/resources/' . ($gp->post_name ?: $gp->ID))
                                        : url('/news/' . ($gp->post_name ?: $gp->ID));
                            @endphp
                            <a class="card feat feat--sm" href="{{ $gpUrl }}">
                                <div class="img" style="background-image: url('{{ $gpThumb }}')">
                                    <span
                                        class="tag tag--blue">{{ strtoupper($gp->primary_category ?: 'NEWS & UPDATE') }}</span>
                                    <div class="feat-content">
                                        <small>{{ $gp->formatted_date }}</small>
                                        <h4>{{ \Illuminate\Support\Str::limit($gp->clean_title, 78) }}</h4>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 4. DYNAMIC UPCOMING EVENTS & CALLS ================= --}}
    @php
        $cmsEvents = \App\Models\Content::where('type', 'event')
            ->where('published', true)
            ->orderBy('sort')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();
    @endphp
    <section class="events">
        <div class="wrap">
            <div class="sec-head">
                <span class="pill">{{ $homeSettings['events_pill'] }}</span>
                <h2>{{ $homeSettings['events_heading'] }}</h2>
                <p>{{ $homeSettings['events_subtitle'] }}</p>
            </div>
            <div class="filters fl" data-filter=".ev-grid" style="justify-content:center">
                <button class="on" data-f="all">All Event</button>
                <button data-f="Conference">Conferences</button>
                <button data-f="Webinar">Webinars</button>
                <button data-f="Seminar">Seminars</button>
                <button data-f="Call for Papers">Calls for Papers</button>
            </div>
            <div class="ev-grid">
                @if ($cmsEvents->isNotEmpty())
                    @foreach ($cmsEvents as $eIdx => $ev)
                        @php
                            $ed = $ev->data ?? [];
                            $evType = $ed['type'] ?? 'Webinar';
                            $evTagColor = match (strtolower($evType)) {
                                'conference' => 'var(--navy)',
                                'call for papers' => 'var(--gold)',
                                default => 'var(--blue)',
                            };
                            $dateStr = trim(
                                implode(' ', array_filter([$ed['month'] ?? '', $ed['day'] ?? '', $ed['year'] ?? ''])),
                            );
                            $evImgRaw = trim((string) ($ed['image'] ?? ''));
                            $frameImg = $evImgRaw !== ''
                                ? (\Illuminate\Support\Str::startsWith($evImgRaw, ['http://', 'https://']) ? $evImgRaw : asset(ltrim($evImgRaw, '/')))
                                : asset('images/frame-' . (($eIdx % 3) + 1) . '.svg');
                            $evDetailsUrl = !empty($ed['url']) ? $ed['url'] : url('/news-events#events');
                        @endphp
                        <article class="card ev" data-t="{{ $evType }}">
                            <div class="ph">
                                <img src="{{ $frameImg }}" alt="{{ $ed['title'] ?? 'IASSW Event' }}" loading="lazy">
                                <span class="tag" style="background:{{ $evTagColor }}">{{ $evType }}</span>
                            </div>
                            <div class="b">
                                <h3>{{ $ed['title'] ?? 'Upcoming IASSW Event' }}</h3>
                                @if ($dateStr || !empty($ed['time']))
                                    <div class="meta">📅
                                        {{ trim($dateStr . (!empty($ed['time']) ? ' • ' . $ed['time'] : '')) }}</div>
                                @endif
                                @if (!empty($ed['mode']) || !empty($ed['series']))
                                    <div class="meta">📍 {{ $ed['mode'] ?? $ed['series'] }}</div>
                                @endif
                                <p>{{ \Illuminate\Support\Str::limit(trim(strip_tags($ed['text'] ?? '')), 155) }}</p>
                            </div>
                            <div class="foot">
                                <span class="link" style="--x:0">{{ $ed['note'] ?: 'Registration Open' }}</span>
                                <a class="mini" href="{{ $evDetailsUrl }}">Event Details</a>
                            </div>
                        </article>
                    @endforeach
                @else
                    <article class="card ev" data-t="Webinar">
                        <div class="ph">
                            <img src="{{ asset('images/frame-1.svg') }}"
                                alt="Global Social Work Ethics &amp; Practice Dialogue" loading="lazy">
                            <span class="tag" style="background:var(--blue)">Webinar</span>
                        </div>
                        <div class="b">
                            <h3>Global Social Work Ethics &amp; Practice Dialogue</h3>
                            <div class="meta">📅 November 18, 2026 • 14:00 UTC</div>
                            <div class="meta">📍 Zoom Platform (Virtual)</div>
                            <p>A moderated international roundtable discussing ethical dilemmas in disaster response and
                                social work education across diverse cultural contexts.</p>
                        </div>
                        <div class="foot"><span class="link" style="--x:0">Registration Open</span><a class="mini"
                                href="{{ url('/news-events#events') }}">Registration Details</a></div>
                    </article>
                    <article class="card ev" data-t="Call for Papers">
                        <div class="ph">
                            <img src="{{ asset('images/frame-2.svg') }}" alt="Special Issue on Social Protection"
                                loading="lazy">
                            <span class="tag" style="background:var(--gold)">Call for Papers</span>
                        </div>
                        <div class="b">
                            <h3>Special Issue on Social Protection &amp; Sustainable Development</h3>
                            <div class="meta">📅 Submission Deadline: Dec 15, 2026</div>
                            <div class="meta">📍 IASSW Partner Journals</div>
                            <p>Inviting academic manuscripts, empirical studies, and pedagogical innovations addressing
                                universal social protection schemes and community resilience.</p>
                        </div>
                        <div class="foot"><span class="link" style="--x:0">Open Submission</span><a class="mini"
                                href="{{ url('/news-events#events') }}">View all guidelines</a></div>
                    </article>
                    <article class="card ev" data-t="Conference">
                        <div class="ph">
                            <img src="{{ asset('images/frame-3.svg') }}"
                                alt="Asia-Pacific Regional Social Work Education Seminar" loading="lazy">
                            <span class="tag" style="background:var(--navy)">Conference</span>
                        </div>
                        <div class="b">
                            <h3>Asia-Pacific Regional Social Work Education Seminar</h3>
                            <div class="meta">📅 January 22–24, 2027</div>
                            <div class="meta">📍 Bangkok, Thailand &amp; Hybrid</div>
                            <p>Convening regional educators and UN ESCAP representatives to discuss curriculum harmonisation
                                and community-based welfare innovations.</p>
                        </div>
                        <div class="foot"><span class="link" style="--x:0">Early Bird Open</span><a class="mini"
                                href="{{ url('/news-events#events') }}">Registration Details</a></div>
                    </article>
                @endif
            </div>
            <div class="ctr"><a class="cta cta-o" href="{{ url('/news-events#events') }}">View All Events</a></div>
        </div>
    </section>

    {{-- ================= 5. EXPLORE KNOWLEDGE & RESOURCES ================= --}}
    <section class="res">
        <div class="wrap">
            <div class="sec-head">
                <span class="pill">{{ $homeSettings['resources_pill'] }}</span>
                <h2>{{ $homeSettings['resources_heading'] }}</h2>
                <p>{{ $homeSettings['resources_subtitle'] }}</p>
            </div>
            <div class="res-grid">
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M2 9l10-5 10 5-10 5z" />
                            <path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5" />
                        </svg></div>
                    <h3>Social Work Education &amp; Training</h3>
                    <p>Curriculum frameworks, faculty development tools, and pedagogical best practices for tertiary
                        institutions.</p>
                    <div class="feat-note">📌 Featured: Global Social Work Statement of Ethical Principles</div>
                    <div class="foot"><a class="link" href="{{ route('resources.category', 'education') }}">Explore
                            Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M6 3h9l4 4v14H6z" />
                            <path d="M14 3v5h5M9 13h7M9 17h7" />
                        </svg></div>
                    <h3>IASSW Global Documents</h3>
                    <p>Official declarations, organisational bylaws, guidelines, and international statements on social work
                        education.</p>
                    <div class="feat-note">📌 Featured: Global Standards for Social Work Education and Training</div>
                    <div class="foot"><a class="link"
                            href="{{ route('resources.category', 'global-documents') }}">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M21 21l-5-5" />
                        </svg></div>
                    <h3>Research &amp; Scholarship</h3>
                    <p>Transnational research publications, comparative studies, and academic grants documentation.</p>
                    <div class="feat-note">📌 Featured: International Journal of Social Work Education</div>
                    <div class="foot"><a class="link" href="{{ route('resources.category', 'research') }}">Explore
                            Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <path d="M4 4h7a3 3 0 013 3v13a2 2 0 00-2-2H4zM20 4h-6M20 4v14h-6" />
                        </svg></div>
                    <h3>Publications</h3>
                    <p>Books, newsletters, conference proceedings, and special edition reports published by IASSW members.
                    </p>
                    <div class="feat-note">📌 Featured: IASSW Quarterly Newsletters &amp; Monographs</div>
                    <div class="foot"><a class="link"
                            href="{{ route('resources.category', 'publications') }}">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18" />
                        </svg></div>
                    <h3>Policy &amp; Advocacy</h3>
                    <p>Briefs submitted to the United Nations ECOSOC, human rights declarations, and social protection
                        papers.</p>
                    <div class="feat-note">📌 Featured: UN Consultative Status Position Papers</div>
                    <div class="foot"><a class="link"
                            href="{{ route('resources.category', 'policy-advocacy') }}">Explore Resources</a></div>
                </article>
                <article class="card rc">
                    <div class="ico"><svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="M10 9l5 3-5 3z" />
                        </svg></div>
                    <h3>Webinars &amp; Multimedia</h3>
                    <p>Recorded webinars, podcast episodes, and video tutorials on social work education and UN day
                        commemorations.</p>
                    <div class="feat-note">📌 Featured: IASSW &amp; Power Us Joint Webinars &amp; UN Days</div>
                    <div class="foot"><a class="link"
                            href="{{ route('resources.category', 'webinars-multimedia') }}">Explore Resources</a></div>
                </article>
            </div>
            <div class="ctr"><a class="cta cta-o" href="{{ url('/resources') }}">Explore All Resources</a></div>
        </div>
    </section>

@endsection
