@extends('layouts.master')
@section('title', $resource['title'] . ' – Resources – IASSW AIETS')

@section('content')
    <style>
        .article-body p { margin-bottom: 18px; line-height: 1.8; color: #334155; }
        .article-body h2, .article-body h3, .article-body h4 { color: var(--navy); margin-top: 32px; margin-bottom: 14px; font-weight: 700; }
        .article-body ul, .article-body ol { margin-left: 24px; margin-bottom: 20px; line-height: 1.8; color: #334155; }
        .article-body li { margin-bottom: 8px; }
        .article-body img { max-width: 100%; height: auto; border-radius: 8px; margin: 16px 0; }
        .article-body blockquote { border-left: 4px solid var(--gold); background: #f8fafc; padding: 18px 24px; margin: 26px 0; border-radius: 0 8px 8px 0; font-style: italic; color: #1e293b; font-size: 1.05rem; line-height: 1.7; }
        
        .res-download-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef4fa 100%);
            border: 1.5px solid #cbd5e1;
            border-left: 5px solid #0c4c81;
            border-radius: 10px;
            padding: 20px 24px;
            margin: 20px 0 28px;
        }
        .res-download-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #0c4c81;
            color: #ffffff !important;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(12, 76, 129, 0.2);
            cursor: pointer;
        }
        .res-download-btn:hover {
            background: #083459;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(12, 76, 129, 0.3);
        }

        .res-lang-pill:hover {
            border-color: #0c4c81 !important;
            background: #f0f7ff !important;
            color: #0c4c81 !important;
            transform: translateY(-1px);
        }

        @keyframes resModalPop {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 900px) {
            .res-single-layout {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    {{-- Top Header Block (Same as News Page) --}}
    <div style="background:var(--tint);padding:40px 0 32px;border-bottom:1px solid var(--line)">
        <div class="wrap" style="max-width:1120px;margin:0 auto;padding:0 24px">
            @php
                $resWpPost = \App\Models\WpPost::with('meta')->find($resource['id']);
                $resCmsRow = !$resWpPost ? \App\Models\Content::find($resource['id']) : null;
                $isResMembersOnly = false;
                if ($resWpPost) {
                    $isResMembersOnly = $resWpPost->is_members_only;
                } elseif ($resCmsRow && is_array($resCmsRow->data)) {
                    $isResMembersOnly = !empty($resCmsRow->data['is_members_only']) || ($resCmsRow->data['access_level'] ?? '') === 'members';
                }
                $canAccessRes = !$isResMembersOnly || (auth()->check() && auth()->user()->isMember());
            @endphp

            {{-- Category & Status Badges --}}
            <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px;flex-wrap:wrap">
                <a href="{{ $resource['category_url'] }}" style="display:inline-block;padding:4px 12px;background:#eef4fa;color:#336ba3;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px;text-decoration:none">
                    {{ $resource['category'] }}
                </a>
                <span style="display:inline-block;padding:4px 12px;background:#fef3c7;color:#92400e;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                    {{ $resource['badge'] }}
                </span>
                @if($isResMembersOnly)
                    @if($canAccessRes)
                        <span style="display:inline-block;padding:4px 12px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                            🔓 Member Access Unlocked
                        </span>
                    @else
                        <span style="display:inline-block;padding:4px 12px;background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                            🔒 Members Only
                        </span>
                    @endif
                @else
                    <span style="display:inline-block;padding:4px 12px;background:#ecfdf5;color:#065f46;font-size:12px;font-weight:700;border-radius:20px;text-transform:uppercase;letter-spacing:0.5px">
                        🔓 Open Access
                    </span>
                @endif
                @if(!empty($resourceDocuments) && count($resourceDocuments) > 1)
                    <span style="display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#1e40af;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;border:1px solid #bfdbfe">
                        🌐 Available in {{ count($resourceDocuments) }} Languages
                    </span>
                @elseif(!empty($resourceDocuments) && count($resourceDocuments) === 1)
                    <span style="display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#1e40af;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;border:1px solid #bfdbfe">
                        📄 Verified Document Available
                    </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 style="font-size:clamp(24px, 4vw, 36px);line-height:1.25;color:var(--navy);margin-bottom:16px;max-width:920px;font-weight:800">
                {{ $resource['title'] }}
            </h1>

            {{-- Meta Bar --}}
            <div style="display:flex;gap:18px;font-size:13px;color:var(--soft);align-items:center;flex-wrap:wrap">
                <span>📅 {{ $resource['date'] }}</span>
                <span>•</span>
                <span>🏛️ IASSW AIETS</span>
                <span>•</span>
                <span>🏷️ {{ $resource['type'] }}</span>
                <span>•</span>
                <span>📄 {{ $resource['format'] }}</span>
                @if(!empty($resource['meta']))
                    <span>•</span>
                    <span>📊 {{ $resource['meta'] }}</span>
                @endif
            </div>
        </div>
    </div>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Resources & Knowledge', 'url' => url('/resources')],
            ['label' => $resource['category'], 'url' => $resource['category_url']],
            ['label' => $resource['title']],
        ],
        'badge' => $resource['category'] ?? 'Resource',
        'badgeIcon' => '📄',
    ])

    {{-- Main Section: 2 Columns (Article + Sidebar) --}}
    <section class="sec">
        <div class="wrap res-single-layout" style="max-width:1120px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:1fr 340px;gap:40px;align-items:start">
            
            {{-- Left Column: Article Body & Media Showcase --}}
            <article class="card" style="padding:32px;background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.05);overflow:hidden">
                
                @if($canAccessRes)
                {{-- Media 1: Responsive Video Player if available --}}
                @if(!empty($resource['video_url']))
                    <div class="res-single-video-card" style="margin:-32px -32px 28px;background:#000;position:relative">
                        <div class="res-single-video-wrap" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden">
                            <iframe src="{{ $resource['video_url'] }}" 
                                    title="{{ $resource['title'] }}" 
                                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen></iframe>
                        </div>
                        <div style="padding:10px 18px;background:#0f172a;color:#94a3b8;font-size:12px;display:flex;justify-content:space-between;align-items:center">
                            <span style="color:#f8fafc;font-weight:600">🎥 High-Definition Webinar Presentation</span>
                            <span>International Association of Schools of Social Work</span>
                        </div>
                    </div>
                @elseif(!empty($resource['flyer_image']))
                    {{-- Media 2: Top Bleed Image / Flyer (Same as News Page) --}}
                    <div style="margin:-32px -32px 28px;max-height:420px;overflow:hidden;background:#f1f5f9;display:flex;align-items:center;justify-content:center">
                        <img src="{{ $resource['flyer_image'] }}" 
                             alt="{{ $resource['title'] }}" 
                             style="width:100%;height:auto;max-height:420px;display:block;object-fit:cover" />
                    </div>
                @endif

               

                {{-- Reading Content Body --}}
                <div class="article-body">
                    {!! $resource['body_html'] !!}
                </div>
                @else
                    {{-- Members-Only Resource Gate --}}
                    @if(!empty($resource['flyer_image']))
                        <div style="margin:-32px -32px 28px;max-height:420px;overflow:hidden;background:#f1f5f9;display:flex;align-items:center;justify-content:center">
                            <img src="{{ $resource['flyer_image'] }}" 
                                 alt="{{ $resource['title'] }}" 
                                 style="width:100%;height:auto;max-height:420px;display:block;object-fit:cover" />
                        </div>
                    @endif

                    <div class="article-body" style="position:relative;margin-bottom:24px">
                        <p style="font-size:17px;color:#334155;line-height:1.8;">
                            {{ \Illuminate\Support\Str::limit(strip_tags($resource['body_html']), 260) }}
                        </p>
                        <div style="height:60px;background:linear-gradient(to bottom, rgba(255,255,255,0), #ffffff);margin-top:-40px;position:relative;z-index:2"></div>
                    </div>

                    <div style="background:linear-gradient(135deg, #0f294a 0%, #0c4c81 100%);border-radius:14px;padding:36px 32px;color:#ffffff;text-align:center;box-shadow:0 10px 30px rgba(12,76,129,0.18);margin-bottom:28px;border:1px solid rgba(255,255,255,0.12)">
                        <div style="width:64px;height:64px;border-radius:50%;background:rgba(245,158,11,0.2);border:2px solid #f59e0b;display:inline-flex;align-items:center;justify-content:center;font-size:28px;margin-bottom:16px">
                            🔒
                        </div>
                        <div style="display:inline-block;padding:4px 14px;background:rgba(245,158,11,0.2);color:#fcd34d;border-radius:20px;font-size:11.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:10px">
                            Members-Only Resource &amp; Document
                        </div>
                        <h3 style="font-size:24px;font-weight:800;color:#ffffff;margin:0 0 12px">
                            Unlock Full Resource &amp; Official PDF Downloads
                        </h3>
                        <p style="font-size:15px;color:#cbd5e1;line-height:1.7;max-width:580px;margin:0 auto 24px">
                            This resource, webinar recording, and downloadable PDF documentation are restricted to active IASSW institutional and individual members.
                        </p>
                        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
                            <a href="{{ route('member.login', ['redirect' => request()->getRequestUri()]) }}"
                               style="display:inline-flex;align-items:center;gap:8px;background:#f59e0b;color:#0f172a;font-weight:800;font-size:14.5px;padding:12px 26px;border-radius:8px;text-decoration:none;box-shadow:0 4px 14px rgba(245,158,11,0.35)">
                                🔑 Member Log In to Download &amp; Read
                            </a>
                            <a href="{{ url('/members') }}"
                               style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.12);color:#ffffff;border:1.5px solid rgba(255,255,255,0.35);font-weight:700;font-size:14.5px;padding:12px 24px;border-radius:8px;text-decoration:none">
                                🎓 Become an IASSW Member
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Social Share & Citation Bar --}}
                <div style="margin-top:36px;padding-top:24px;border-top:1px solid var(--line)">
                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
                        <div>
                            <span style="font-size:12px;font-weight:700;text-transform:uppercase;color:var(--soft);display:block;margin-bottom:8px">
                                Share This Publication:
                            </span>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($resource['title']) }}&url={{ urlencode(url()->current()) }}" 
                                   target="_blank" 
                                   style="padding:6px 14px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:#0f172a;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                                    𝕏 Post
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" 
                                   target="_blank" 
                                   style="padding:6px 14px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:#0a66c2;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                                    in LinkedIn
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                                   target="_blank" 
                                   style="padding:6px 14px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:#1877f2;font-size:12px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                                    f Facebook
                                </a>
                                <button type="button" 
                                        id="copyResourceLink" 
                                        style="padding:6px 14px;border-radius:6px;border:1px solid #0c4c81;background:#f0f7ff;color:#0c4c81;font-size:12px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px">
                                    🔗 Copy Citation Link
                                </button>
                            </div>
                        </div>

                        <div>
                            <a href="{{ $resource['category_url'] }}" style="padding:8px 16px;border-radius:6px;border:1px solid #336ba3;color:#336ba3;font-size:13px;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:6px">
                                More in {{ $resource['category'] }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Previous / Next Resource Navigation (Exact Same Structure as News Page) --}}
                @if($prev || $next)
                    <div style="margin-top:36px;padding-top:20px;border-top:1px solid var(--line);display:grid;grid-template-columns:1fr 1fr;gap:20px">
                        @if($prev)
                            <a href="{{ $prev['url'] }}" style="text-decoration:none;display:flex;flex-direction:column;gap:4px">
                                <span style="font-size:12px;color:var(--soft);display:flex;align-items:center;gap:4px">&larr; Previous Resource</span>
                                <span style="font-size:14px;font-weight:600;color:var(--navy);line-height:1.4">{{ Str::limit($prev['title'], 55) }}</span>
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if($next)
                            <a href="{{ $next['url'] }}" style="text-decoration:none;display:flex;flex-direction:column;gap:4px;text-align:right">
                                <span style="font-size:12px;color:var(--soft);display:flex;align-items:center;justify-content:flex-end;gap:4px">Next Resource &rarr;</span>
                                <span style="font-size:14px;font-weight:600;color:var(--navy);line-height:1.4">{{ Str::limit($next['title'], 55) }}</span>
                            </a>
                        @endif
                    </div>
                @endif

                {{-- Navigation Back Action Buttons --}}
                <div style="margin-top:28px;padding-top:20px;border-top:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px">
                    <a href="{{ url('/resources') }}" class="cta cta-o" style="display:inline-flex;align-items:center;gap:8px">
                        &larr; Back to Resources Hub
                    </a>
                    <a href="{{ $resource['category_url'] }}" class="cta cta-l">
                        Browse Full Category
                    </a>
                </div>
            </article>

            {{-- Right Column: Sidebar (Exact Same Design Elements as News Page) --}}
            <aside style="display:flex;flex-direction:column;gap:24px">
                
                {{-- Widget 1: Document Details / Metadata Sheet --}}
                <div class="card" style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3">
                        <h3 style="font-size:16px;color:var(--navy);margin:0;font-weight:700">
                            Resource Specifications
                        </h3>
                        <span style="font-size:11px;color:#059669;font-weight:700;background:#ecfdf5;padding:2px 8px;border-radius:10px">Verified</span>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:10px;font-size:13px">
                        <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0">
                            <span style="color:#64748b">Format</span>
                            <span style="font-weight:600;color:var(--navy)">{{ $resource['type'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0">
                            <span style="color:#64748b">Thematic Area</span>
                            <span style="font-weight:600;color:var(--navy)">{{ $resource['category'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0">
                            <span style="color:#64748b">Publication Year</span>
                            <span style="font-weight:600;color:var(--navy)">{{ $resource['date'] }}</span>
                        </div>
                        @if(!empty($resourceDocuments))
                            <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0;align-items:flex-start">
                                <span style="color:#64748b">Available Editions</span>
                                <div style="text-align:right">
                                    <span style="font-weight:700;color:var(--navy);display:block">{{ count($resourceDocuments) }} {{ count($resourceDocuments) > 1 ? 'Editions' : 'Edition' }}</span>
                                    <small style="color:#64748b;font-size:11px">
                                        {{ implode(', ', array_slice(array_column($resourceDocuments, 'title'), 0, 4)) }}{{ count($resourceDocuments) > 4 ? '...' : '' }}
                                    </small>
                                </div>
                            </div>
                        @endif
                        <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0">
                            <span style="color:#64748b">Access Rights</span>
                            @if($isResMembersOnly)
                                <span style="font-weight:700;color:#b45309">🔒 Members Only</span>
                            @else
                                <span style="font-weight:700;color:#059669">🔓 Open Access (Free)</span>
                            @endif
                        </div>
                        <div style="display:flex;justify-content:space-between;padding-bottom:8px;border-bottom:1px dashed #e2e8f0">
                            <span style="color:#64748b">Publishing Body</span>
                            <span style="font-weight:600;color:var(--navy)">IASSW AIETS</span>
                        </div>
                    </div>

                    @if(!empty($resourceDocuments))
                        <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0">
                            @if(!$canAccessRes)
                                <a href="{{ route('member.login', ['redirect' => request()->getRequestUri()]) }}" class="cta cta-l" style="width:100%;text-align:center;display:block;cursor:pointer;border:none;text-decoration:none;background:#f59e0b;color:#0f172a">
                                    🔒 Log In to Download &rarr;
                                </a>
                            @elseif(count($resourceDocuments) > 1)
                                <button type="button" class="cta cta-l open-lang-modal-btn" style="width:100%;text-align:center;display:block;cursor:pointer;border:none">
                                    Select Edition &amp; Download &darr;
                                </button>
                            @else
                                <a href="{{ $resourceDocuments[0]['download_url'] }}" class="cta cta-l" style="width:100%;text-align:center;display:block;cursor:pointer;border:none;text-decoration:none">
                                    Download Document &darr;
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Widget 2: Resource Channels (Same as News Channels in News Page) --}}
                @if(!empty($resourceChannels))
                    <div class="card" style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3">
                            <h3 style="font-size:16px;color:var(--navy);margin:0;font-weight:700">
                                Resource Channels
                            </h3>
                            <span style="font-size:11px;color:var(--soft)">6 Categories</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:6px">
                            @foreach ($resourceChannels as $ch)
                                @php
                                    $isCurrent = ($resource['category_slug'] ?? '') === $ch['slug'];
                                @endphp
                                <a href="{{ $ch['url'] }}" 
                                   style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;font-size:13px;text-decoration:none;transition:background .2s;{{ $isCurrent ? 'background:#eef4fa;color:#336ba3;font-weight:700;border-left:3px solid #336ba3' : 'color:var(--navy);background:#f8fafc' }}">
                                    <span style="display:flex;align-items:center;gap:8px;font-weight:600">
                                        <span>{{ $ch['icon'] }}</span>
                                        <span>{{ $ch['name'] }}</span>
                                    </span>
                                    <span style="background:{{ $isCurrent ? '#336ba3' : '#eef4fa' }};color:{{ $isCurrent ? '#fff' : '#336ba3' }};font-size:11px;font-weight:700;padding:2px 8px;border-radius:12px">
                                        {{ $ch['count'] }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Widget 3: Recent Publications (Same as Recent News in News Page) --}}
                @if(!empty($recentResources) && $recentResources->isNotEmpty())
                    <div class="card" style="padding:22px;background:#fff;border-radius:12px;border:1px solid var(--line);box-shadow:0 2px 8px rgba(0,0,0,0.03)">
                        <h3 style="font-size:16px;color:var(--navy);margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #336ba3;font-weight:700">
                            Recent Resources &amp; Media
                        </h3>
                        <div style="display:flex;flex-direction:column;gap:14px">
                            @foreach ($recentResources as $recent)
                                <div style="display:flex;flex-direction:column;gap:4px">
                                    <span style="font-size:11px;color:var(--soft)">📅 {{ $recent['date'] }}</span>
                                    <a href="{{ $recent['url'] }}" style="font-size:13px;font-weight:600;color:var(--navy);text-decoration:none;line-height:1.4">
                                        {{ Str::limit($recent['title'], 70) }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Widget 4: Curricular Support & Secretariat Inquiries --}}
                <div class="card" style="padding:22px;background:linear-gradient(135deg, #0c4c81, #0284c7);color:#fff;border-radius:12px;border:0;box-shadow:0 4px 14px rgba(12,76,129,0.2)">
                    <h3 style="font-size:16px;color:#fff;margin:0 0 8px;font-weight:700">
                        Need Academic Assistance?
                    </h3>
                    <p style="font-size:13px;line-height:1.6;opacity:0.92;margin:0 0 16px">
                        Are you an educator looking for curriculum benchmarks or translation rights? Connect with the IASSW International Secretariat.
                    </p>
                    <a href="{{ url('/contact') }}" class="btn btn-light btn-sm fw-bold w-100 py-2" style="border-radius:6px;color:#0c4c81">
                        Contact Secretariat &rarr;
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- Bottom Dedicated Related Resources Section (Exact Same Design as News Page Related Section) --}}
    @if(isset($related) && $related->isNotEmpty())
        <section class="sec sec--tint" style="border-top:1px solid var(--line);padding:50px 0 60px">
            <div class="wrap" style="max-width:1120px;margin:0 auto;padding:0 24px">
                <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:28px;flex-wrap:wrap;gap:16px">
                    <div>
                        <span class="pill">Related Intelligence</span>
                        <h2 style="font-size:clamp(22px, 3vw, 28px);color:var(--navy);margin-top:8px">Related Resources &amp; Publications</h2>
                        <p style="color:var(--soft);margin-top:4px;font-size:14px">Explore more verified scholarly documents, research briefs, and session recordings.</p>
                    </div>
                    <a href="{{ url('/resources') }}" class="cta cta-o" style="height:40px;display:inline-flex;align-items:center;gap:6px">
                        View All Resources &rarr;
                    </a>
                </div>

                <div class="g g3">
                    @foreach ($related as $i => $rel)
                        @php
                            $relCat = $rel['category'] ?? 'Research & Scholarship';
                            $relDate = $rel['date'] ?? '2024';
                            $relTitle = $rel['title'];
                            $relExcerpt = $rel['excerpt'] ?? 'Explore verified scholarly resources from IASSW.';
                            $relImg = $rel['thumbnail'] ?? asset('images/resource-curated-' . (($i % 3) + 1) . '.png');
                        @endphp
                        <article class="card">
                            <div class="media" style="--img:url('{{ $relImg }}');height:190px"></div>
                            <div class="cb" style="display:flex;flex-direction:column;flex:1">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;font-size:12px">
                                    <span style="color:var(--soft)">{{ $relDate }}</span>
                                    <span style="background:#eef4fa;color:#336ba3;font-weight:600;padding:2px 8px;border-radius:10px;font-size:11px">{{ $relCat }}</span>
                                </div>
                                <h3 style="font-size:16px;line-height:1.4;margin-bottom:8px">
                                    <a href="{{ $rel['url'] }}" style="color:inherit;text-decoration:none">
                                        {{ Str::limit($relTitle, 65) }}
                                    </a>
                                </h3>
                                <p style="font-size:13px;color:var(--soft);line-height:1.6;flex:1">
                                    {{ Str::limit($relExcerpt, 110) }}
                                </p>
                            </div>
                            <div class="foot">
                                <a class="link" href="{{ $rel['url'] }}">View Resource &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Interactive Multi-Language Download Modal --}}
    @if(!empty($resourceDocuments) && count($resourceDocuments) > 1)
        <div id="languageDownloadModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,0.65);z-index:99999;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(3px);">
            <div style="background:#ffffff;border-radius:14px;max-width:580px;width:100%;box-shadow:0 20px 45px rgba(0,0,0,0.3);overflow:hidden;animation:resModalPop 0.25s ease;">
                <div style="padding:22px 26px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;background:#f8fafc;">
                    <div>
                        <span style="font-size:11px;font-weight:700;color:#0c4c81;text-transform:uppercase;letter-spacing:0.5px;display:block;margin-bottom:4px">
                            🌐 Multi-Language Document Download
                        </span>
                        <h3 style="margin:0;font-size:18px;font-weight:800;color:var(--navy);">
                            Select Document Language Edition
                        </h3>
                    </div>
                    <button type="button" class="close-lang-modal-btn" style="background:none;border:none;font-size:22px;line-height:1;color:#64748b;cursor:pointer;padding:4px 8px;border-radius:6px;">✕</button>
                </div>
                
                <div style="padding:24px 26px;max-height:60vh;overflow-y:auto;">
                    <p style="font-size:13.5px;color:#475569;margin-bottom:18px;line-height:1.5;">
                        Please choose your preferred language to download the official verified publication for <strong>"{{ $resource['title'] }}"</strong>:
                    </p>

                    <div style="display:flex;flex-direction:column;gap:10px;">
                        @foreach($resourceDocuments as $idx => $doc)
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;border-radius:10px;border:1.5px solid #e2e8f0;background:#ffffff;transition:all 0.2s;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <span style="font-size:24px;line-height:1">{{ $doc['flag'] }}</span>
                                    <div>
                                        <div style="font-size:14px;font-weight:700;color:#0f172a;">
                                            {{ $doc['title'] }}@if(!empty($doc['native']) && $doc['native'] !== $doc['title']) <span style="font-weight:500;color:#64748b;">({{ $doc['native'] }})</span>@endif
                                            @if($idx === 0)
                                                <span style="font-size:10px;background:#eef4fa;color:#0c4c81;padding:2px 6px;border-radius:4px;font-weight:700;margin-left:4px;">PRIMARY</span>
                                            @endif
                                        </div>
                                        <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                            {{ strtoupper($doc['ext']) }} Document &bull; Official Verified File
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ $doc['download_url'] }}" 
                                   style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:6px;background:{{ $idx === 0 ? '#0c4c81' : '#f1f5f9' }};color:{{ $idx === 0 ? '#fff' : '#0c4c81' }} !important;font-size:12.5px;font-weight:700;text-decoration:none;transition:all 0.2s;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                                    Download &darr;
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="padding:16px 26px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#64748b;">
                    <span>🔒 Official IASSW Open Access Academic License</span>
                    <button type="button" class="close-lang-modal-btn" style="padding:6px 14px;border:1px solid #cbd5e1;background:#fff;border-radius:6px;font-size:12px;font-weight:600;color:#475569;cursor:pointer;">Cancel</button>
                </div>
            </div>
        </div>
    @endif

@if(!empty($resourceDocuments) && count($resourceDocuments) > 1)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('copyResourceLink')?.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
        } catch {
            IasswDialogs.notify('Copy the resource link from your address bar.', 'info');
            return;
        }
        IasswDialogs.notify('Resource link copied to clipboard!', 'success');
    });

    const modal = document.getElementById('languageDownloadModal');
    const openBtns = document.querySelectorAll('.open-lang-modal-btn');
    const closeBtns = document.querySelectorAll('.close-lang-modal-btn');

    if (!modal) return;

    openBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            modal.style.display = 'flex';
        });
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            modal.style.display = 'none';
        });
    });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.style.display === 'flex') {
            modal.style.display = 'none';
        }
    });
});
</script>
@endpush
@endif

@endsection
