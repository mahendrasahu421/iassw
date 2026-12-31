@extends('layouts.master')
@section('title', $post->seo_title ?: $post->clean_title . ' – IASSW AIETS')
@if (!empty($post->seo_description))
    @section('meta_description', $post->seo_description)
@endif
@if (!empty($post->seo_keywords))
    @section('meta_keywords', $post->seo_keywords)
@endif
@if (!empty($post->seo_canonical_url))
    @section('canonical_url', $post->seo_canonical_url)
@endif

@section('content')
    <style>
        .article-body {
            font-size: 16px;
            line-height: 1.85;
            color: #2c3e50;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .article-body p {
            margin-bottom: 18px;
            line-height: 1.85;
            text-align: left;
        }

        .article-body p.article-lead {
            font-size: 17.5px;
            font-weight: 600;
            color: #0c4c81;
            line-height: 1.7;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 22px;
        }

        .article-body .article-signature {
            margin-top: 28px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            color: #0f172a;
            line-height: 1.6;
        }

        .article-body .article-signature strong {
            color: #0c4c81;
            font-size: 16.5px;
            display: block;
        }

        .article-body h2,
        .article-body h3,
        .article-body h4 {
            color: var(--navy);
            margin-top: 28px;
            margin-bottom: 14px;
            font-weight: 700;
        }

        .article-body ul,
        .article-body ol {
            margin-left: 24px;
            margin-bottom: 20px;
            list-style: disc outside !important;
        }

        .article-body ol {
            list-style: decimal outside !important;
        }

        .article-body li {
            display: list-item !important;
            margin-bottom: 8px;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 12px 8px 12px 0;
        }

        .article-body img.an1 {
            width: 20px;
            height: 20px;
            vertical-align: -3px;
            margin: 0 6px 0 0;
            display: inline-block;
            border-radius: 0;
        }

        .article-body .iassw-attached-doc {
            margin-top: 24px;
        }

        .article-body .iassw-attached-doc a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            background: #eef4fa;
            color: #0c4c81;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14.5px;
            text-decoration: none;
            transition: background .2s;
        }

        .article-body .iassw-attached-doc a:hover {
            background: #dbeafe;
        }

        @media (max-width: 900px) {
            .news-single-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <div style="background:var(--tint);padding:40px 0 32px;border-bottom:1px solid var(--line)">
        <div class="wrap" style="max-width:1120px;margin:0 auto;padding:0 24px">
            @php
                $isMembersOnly = $post->is_members_only;
                $canAccess = $post->canBeAccessedBy(auth()->user());
            @endphp
            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:12px">
                <div
                    style="display:inline-block;padding:4px 12px;background:#eef4fa;color:#336ba3;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                    {{ $post->primary_category }}
                </div>
                @if ($isMembersOnly)
                    @if ($canAccess)
                        <span
                            style="display:inline-block;padding:4px 12px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                            🔓 Member Access Unlocked
                        </span>
                    @else
                        <span
                            style="display:inline-block;padding:4px 12px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                            🔒 Members Only
                        </span>
                    @endif
                @else
                    <span
                        style="display:inline-block;padding:4px 12px;background:#ecfdf5;color:#065f46;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                        🔓 Open Access
                    </span>
                @endif
            </div>
            <h1
                style="font-size:clamp(24px, 4vw, 36px);line-height:1.25;color:var(--navy);margin-bottom:16px;max-width:900px">
                {{ $post->clean_title }}
            </h1>
            <div style="display:flex;gap:18px;font-size:13px;color:var(--soft);align-items:center;flex-wrap:wrap">
                <span>📅 {{ $post->formatted_date }}</span>
                <span>•</span>
                <span>🏛️ IASSW AIETS</span>
                @if (!empty($post->categories_list))
                    <span>•</span>
                    <span>🏷️ {{ implode(', ', $post->categories_list) }}</span>
                @endif
            </div>
        </div>
    </div>

    @include('partials.breadcrumb', [
        'items' => [['label' => 'News & Events', 'url' => url('/news-events')], ['label' => $post->clean_title]],
        'badge' => $post->primary_category ?? 'News & Updates',
        'badgeIcon' => '📰',
    ])

    <section class="sec">
        <div class="wrap news-single-grid"
            style="max-width:1120px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:1fr 340px;gap:40px;align-items:start">
            {{-- Main Article Content --}}
            <article class="card"
                style="padding:32px;background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.05);overflow:hidden">
                @if ($post->thumbnail_url)
                    <div style="margin:-32px -32px 28px;max-height:440px;overflow:hidden">
                        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->clean_title }}"
                            style="width:100%;height:auto;display:block;object-fit:cover" />
                    </div>
                @endif

                @if ($canAccess)
                    <div class="article-body" style="font-size:16px;line-height:1.8;color:#2c3e50">
                        {!! $post->post_content !!}
                    </div>
                @else
                    {{-- Teaser Preview + Members-Only Paywall Gate --}}
                    <div class="article-body"
                        style="font-size:16px;line-height:1.8;color:#2c3e50;position:relative;margin-bottom:24px">
                        <p style="font-size:17px;color:#334155;line-height:1.8;">
                            {{ $post->clean_excerpt }}
                        </p>
                        <div
                            style="height:60px;background:linear-gradient(to bottom, rgba(255,255,255,0), #ffffff);margin-top:-40px;position:relative;z-index:2">
                        </div>
                    </div>

                    <div
                        style="background:linear-gradient(135deg, #0f294a 0%, #0c4c81 100%);border-radius:14px;padding:36px 32px;color:#ffffff;text-align:center;box-shadow:0 10px 30px rgba(12,76,129,0.18);margin-bottom:28px;border:1px solid rgba(255,255,255,0.12)">
                        <div
                            style="width:64px;height:64px;border-radius:50%;background:rgba(245,158,11,0.2);border:2px solid #f59e0b;display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:16px">
                            🔒
                        </div>
                        <div
                            style="display:inline-block;padding:4px 14px;background:rgba(245,158,11,0.2);color:#fcd34d;border-radius:20px;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px">
                            Exclusive IASSW Member Content
                        </div>
                        <h3 style="font-size:24px;font-weight:800;color:#ffffff;margin:0 0 12px">
                            This Content is Reserved for Active IASSW Members
                        </h3>
                        <p style="font-size:15px;color:#cbd5e1;line-height:1.7;max-width:580px;margin:0 auto 24px">
                            Full access to this publication, newsletter, and attached downloadable resources is an exclusive
                            benefit for registered schools of social work and individual IASSW members.
                        </p>
                        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
                            <a href="{{ route('member.login', ['redirect' => request()->getRequestUri()]) }}"
                                style="display:inline-flex;align-items:center;gap:8px;background:#f59e0b;color:#0f172a;font-weight:800;font-size:14.5px;padding:12px 26px;border-radius:8px;text-decoration:none;box-shadow:0 4px 14px rgba(245,158,11,0.35)">
                                🔑 Member Log In to Unlock
                            </a>
                            <a href="{{ url('/members') }}"
                                style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.12);color:#ffffff;border:1.5px solid rgba(255,255,255,0.35);font-weight:700;font-size:14.5px;padding:12px 24px;border-radius:8px;text-decoration:none">
                                🎓 Become an IASSW Member
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Share Bar --}}
                <div class="article-share-bar">
                    <span class="share-label">Share:</span>
                    <div class="share-links">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                            target="_blank" rel="noopener noreferrer" class="share-link" aria-label="Share on Facebook"
                            title="Share on Facebook">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M14 8h3V4h-3a4 4 0 0 0-4 4v2H7v4h3v8h4v-8h3l1-4h-4V8z" />
                            </svg>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                            target="_blank" rel="noopener noreferrer" class="share-link" aria-label="Share on LinkedIn"
                            title="Share on LinkedIn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M5 9h3v10H5zM6.5 4a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6zM10 9h3v1.4c.5-.9 1.6-1.6 3.1-1.6 3 0 3.9 1.9 3.9 4.6V19h-3v-5c0-1.3-.3-2.3-1.7-2.3-1.5 0-2.3 1-2.3 2.4V19h-3z" />
                            </svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->clean_title) }}"
                            target="_blank" rel="noopener noreferrer" class="share-link" aria-label="Share on X (Twitter)"
                            title="Share on X">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Discussion & Comments Section --}}
                <section class="article-comments-sec" id="comments">
                    @if (session('comment_success'))
                        <div class="comment-alert-success">
                            ✓ {{ session('comment_success') }}
                        </div>
                    @endif

                    @if (isset($errors) && $errors->any())
                        <div class="comment-alert-error">
                            <ul style="margin:0;padding-left:18px">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h3 class="comments-heading">
                        <svg class="comments-icon" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span>Discussion &amp; Comments ({{ $post->comments ? $post->comments->count() : 0 }})</span>
                    </h3>

                    @if ($post->comments && $post->comments->isNotEmpty())
                        <div class="comments-list">
                            @foreach ($post->comments as $comment)
                                <div class="comment-item">
                                    <div class="comment-item__avatar">
                                        {{ $comment->initials }}
                                    </div>
                                    <div class="comment-item__body">
                                        <div class="comment-item__header">
                                            <span class="comment-item__author">{{ $comment->comment_author }}</span>
                                            <span class="comment-item__date">{{ $comment->formatted_date }}</span>
                                        </div>
                                        <p class="comment-item__text">{{ $comment->comment_content }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="comment-empty-state">
                            No comments yet. Be the first to share your perspective!
                        </div>
                    @endif

                    <hr class="comments-divider">

                    <h4 class="comment-form-heading">Leave a Comment</h4>

                    <form action="{{ route('news.comment.store', $post->post_name ?: $post->ID) }}#comments" method="POST"
                        class="comment-form">
                        @csrf
                        <div class="comment-form__row">
                            <div>
                                <label for="comment_author"
                                    style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Your
                                    Name <span style="color:#e11d48">*</span></label>
                                <input type="text" id="comment_author" name="name" class="comment-form__input"
                                    placeholder="e.g. Dr. Jane Smith" value="{{ old('name', old('comment_author')) }}"
                                    required>
                            </div>
                            <div>
                                <label for="comment_author_email"
                                    style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Your
                                    Email Address <span style="color:#e11d48">*</span></label>
                                <input type="email" id="comment_author_email" name="email"
                                    class="comment-form__input" placeholder="e.g. jane@university.edu"
                                    value="{{ old('email', old('comment_author_email')) }}" required>
                            </div>
                        </div>

                        <div style="margin-bottom:14px">
                            <label for="comment_content"
                                style="display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Your
                                Thoughts or Feedback <span style="color:#e11d48">*</span></label>
                            <textarea id="comment_content" name="comment" rows="4" class="comment-form__textarea"
                                placeholder="Write your thoughts or feedback here..." required>{{ old('comment', old('comment_content')) }}</textarea>
                        </div>

                        <button type="submit" class="btn-post-comment">
                            Post Comment
                        </button>
                    </form>
                </section>

                {{-- Previous / Next Article Navigation --}}
                @if ($prevPost || $nextPost)
                    <div
                        style="margin-top:36px;padding-top:20px;border-top:1px solid var(--line);display:grid;grid-template-columns:1fr 1fr;gap:20px">
                        @if ($prevPost)
                            <a href="{{ route('news.show', $prevPost->post_name ?: $prevPost->ID) }}"
                                style="text-decoration:none;display:flex;flex-direction:column;gap:4px">
                                <span
                                    style="font-size:12px;color:var(--soft);display:flex;align-items:center;gap:4px">&larr;
                                    Previous Article</span>
                                <span
                                    style="font-size:14px;font-weight:600;color:var(--navy);line-height:1.4">{{ Str::limit($prevPost->clean_title, 55) }}</span>
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if ($nextPost)
                            <a href="{{ route('news.show', $nextPost->post_name ?: $nextPost->ID) }}"
                                style="text-decoration:none;display:flex;flex-direction:column;gap:4px;text-align:right">
                                <span
                                    style="font-size:12px;color:var(--soft);display:flex;align-items:center;justify-content:flex-end;gap:4px">Next
                                    Article &rarr;</span>
                                <span
                                    style="font-size:14px;font-weight:600;color:var(--navy);line-height:1.4">{{ Str::limit($nextPost->clean_title, 55) }}</span>
                            </a>
                        @endif
                    </div>
                @endif

                <div
                    style="margin-top:28px;padding-top:20px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
                    <a href="{{ url('/news-events#news') }}" class="cta cta-o"
                        style="display:inline-flex;align-items:center;gap:8px">
                        &larr; Back to News &amp; Events
                    </a>
                    <a href="{{ url('/news-events') }}" class="cta cta-l">
                        Explore All Updates
                    </a>
                </div>
            </article>

            {{-- Sidebar --}}
            <aside style="display:flex;flex-direction:column;gap:24px">
                {{-- News & Events Sections --}}
                @if (!empty($sectionCategories))
                    <div class="card"
                        style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                        <div
                            style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3">
                            <h3 style="font-size:16px;color:var(--navy);margin:0;font-weight:700">
                                News &amp; Events Channels
                            </h3>
                            <span style="font-size:11px;color:var(--soft)">6 Sections</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:6px">
                            @foreach ($sectionCategories as $sec)
                                <a href="{{ $sec['url'] }}"
                                    style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;font-size:13px;color:var(--navy);text-decoration:none;transition:background .2s;background:#f8fafc">
                                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                                        <span>{{ $sec['icon'] }}</span>
                                        <span>{{ $sec['name'] }}</span>
                                    </span>
                                    <span
                                        style="background:#eef4fa;color:#336ba3;font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px">
                                        {{ $sec['count'] }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- All Post Categories --}}
                @if (!empty($categories) && $categories->isNotEmpty())
                    <div class="card"
                        style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                        <div
                            style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3">
                            <h3 style="font-size:16px;color:var(--navy);margin:0;font-weight:700">
                                All Post Categories
                            </h3>
                            <span style="font-size:11px;color:var(--soft)">{{ $categories->count() }} Categories</span>
                        </div>
                        <div
                            style="display:flex;flex-direction:column;gap:4px;max-height:460px;overflow-y:auto;padding-right:4px">
                            @foreach ($categories as $cat)
                                @php
                                    $isCurrentCat = in_array($cat->slug, $currentPostCategorySlugs ?? []);
                                @endphp
                                <a href="{{ url('/news-events?category=' . $cat->slug) }}"
                                    style="display:flex;justify-content:space-between;align-items:center;padding:7px 10px;border-radius:6px;font-size:13px;text-decoration:none;transition:all .15s;{{ $isCurrentCat ? 'background:#eef4fa;color:#336ba3;font-weight:700;border-left:3px solid #336ba3' : 'color:var(--navy);background:transparent;border-bottom:1px dashed #eef2f6' }}">
                                    <span>{{ $cat->name }} @if ($isCurrentCat)
                                            <small style="font-size:10px;color:#336ba3;margin-left:4px">● Current</small>
                                        @endif
                                    </span>
                                    <span
                                        style="background:{{ $isCurrentCat ? '#336ba3' : '#f1f5f9' }};color:{{ $isCurrentCat ? '#fff' : '#475569' }};font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px">{{ $cat->count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Recent News --}}
                <div class="card"
                    style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                    <h3
                        style="font-size:16px;color:var(--navy);margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3;font-weight:700">
                        Recent News &amp; Updates
                    </h3>
                    <div style="display:flex;flex-direction:column;gap:14px">
                        @foreach ($recentPosts as $recent)
                            <div style="display:flex;flex-direction:column;gap:4px">
                                <span style="font-size:11px;color:var(--soft)">📅 {{ $recent->formatted_date }}</span>
                                <a href="{{ route('news.show', $recent->post_name ?: $recent->ID) }}"
                                    style="font-size:13px;font-weight:600;color:var(--navy);text-decoration:none;line-height:1.4">
                                    {{ Str::limit($recent->clean_title, 70) }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>

    {{-- Dedicated Related Posts Section --}}
    @if (isset($relatedPosts) && $relatedPosts->isNotEmpty())
        <section class="sec sec--tint" style="border-top:1px solid var(--line);padding:50px 0 60px">
            <div class="wrap" style="max-width:1120px;margin:0 auto;padding:0 24px">
                <div
                    style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:28px;flex-wrap:wrap;gap:16px">
                    <div>
                        <span class="pill">Related Intelligence</span>
                        <h2 style="font-size:clamp(22px, 3vw, 28px);color:var(--navy);margin-top:8px">Related News &amp;
                            Announcements</h2>
                        <p style="color:var(--soft);margin-top:4px;font-size:14px">Explore more scholarly articles,
                            regional initiatives, and announcements related to this topic.</p>
                    </div>
                    <a href="{{ url('/news-events#news') }}" class="cta cta-o"
                        style="height:40px;display:inline-flex;align-items:center;gap:6px">
                        View All News &rarr;
                    </a>
                </div>

                <div class="g g3">
                    @foreach ($relatedPosts as $i => $rel)
                        @php
                            $relCat = $rel->primary_category;
                            $relDate = $rel->formatted_date;
                            $relTitle = $rel->clean_title;
                            $relExcerpt = $rel->clean_excerpt;
                            $relImg = $rel->thumbnail_url ?: asset('images/news-' . (($i % 3) + 1) . '.svg');
                        @endphp
                        <article class="card">
                            <div class="media" style="--img:url('{{ $relImg }}');height:190px"></div>
                            <div class="cb" style="display:flex;flex-direction:column;flex:1">
                                <div
                                    style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;font-size:12px">
                                    <span style="color:var(--soft)">{{ $relDate }}</span>
                                    <span
                                        style="background:#eef4fa;color:#336ba3;font-weight:600;padding:2px 8px;border-radius:10px;font-size:11px">{{ $relCat }}</span>
                                </div>
                                <h3 style="font-size:16px;line-height:1.4;margin-bottom:8px">
                                    <a href="{{ route('news.show', $rel->post_name ?: $rel->ID) }}"
                                        style="color:inherit;text-decoration:none">
                                        {{ Str::limit($relTitle, 65) }}
                                    </a>
                                </h3>
                                <p style="font-size:13px;color:var(--soft);line-height:1.6;flex:1">
                                    {{ Str::limit($relExcerpt, 110) }}
                                </p>
                            </div>
                            <div class="foot">
                                <a class="link" href="{{ route('news.show', $rel->post_name ?: $rel->ID) }}">Read Story
                                    &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
