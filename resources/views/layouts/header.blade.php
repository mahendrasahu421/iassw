@php
    $currentUser = auth()->user();
    $topbarItems = \App\Models\NavigationItem::getTree('topbar', $currentUser);
    $mainNavItems = \App\Models\NavigationItem::getTree('main', $currentUser);
    $sigShowDeveloping = \App\Models\Setting::get('sig_show_developing', '1') === '1';
    $dynamicSigMenuItems = \App\Models\Content::where('type', 'sig')
        ->where('published', true)
        ->orderBy('sort')
        ->orderBy('id')
        ->get()
        ->map(function ($row) {
            $d = is_array($row->data) ? $row->data : [];
            $title = trim((string) ($d['title'] ?? ''));
            if ($title === '') {
                return null;
            }
            $slug = trim((string) ($d['slug'] ?? '')) ?: \Illuminate\Support\Str::slug($title);
            $statusRaw = strtolower(trim((string) ($d['status'] ?? '')));
            $isActive =
                $statusRaw !== ''
                    ? str_contains($statusRaw, 'active') || str_contains($statusRaw, 'final')
                    : trim(strip_tags((string) ($d['purpose'] ?? ''))) !== '';
            return [
                'title' => $title,
                'url' => '/sigs/' . $slug,
                'is_active' => $isActive,
            ];
        })
        ->filter(fn($item) => $item !== null && ($item['is_active'] || $sigShowDeveloping))
        ->values();
    $socialSettings = \App\Models\Setting::where('group', 'social')->pluck('value', 'key');
    $topbarSocialLinks = [
        [
            'label' => 'f',
            'aria' => 'Facebook',
            'url' => trim((string) ($socialSettings['social_facebook'] ?? '')),
        ],
        [
            'label' => 'in',
            'aria' => 'LinkedIn',
            'url' => trim((string) ($socialSettings['social_linkedin'] ?? '')),
        ],
        [
            'label' => 'RSS',
            'aria' => 'RSS',
            'url' => trim((string) ($socialSettings['social_rss'] ?? '')),
        ],
        [
            'label' => 'X',
            'aria' => 'X',
            'url' => trim((string) ($socialSettings['social_x'] ?? '')),
        ],
    ];
@endphp

<!-- ============ HEADER ============ -->
<header class="header" id="header">
    <div class="topbar">
        <div class="container topbar__inner">
            <div class="topbar__social">
                @foreach ($topbarSocialLinks as $sLink)
                    @if ($sLink['url'] !== '' && $sLink['url'] !== '#')
                        @php
                            $isExternal = \Illuminate\Support\Str::startsWith($sLink['url'], ['http://', 'https://']);
                            $href = $isExternal ? $sLink['url'] : url($sLink['url']);
                        @endphp
                        <a href="{{ $href }}" aria-label="{{ $sLink['aria'] }}"
                            title="{{ $sLink['aria'] }}"@if ($isExternal) target="_blank" rel="noopener noreferrer" @endif>{{ $sLink['label'] }}</a>
                    @endif
                @endforeach
            </div>
            <nav class="topbar__links" aria-label="Utility">
                @foreach ($topbarItems as $index => $tItem)
                    @if ($index > 0)
                        <span>|</span>
                    @endif
                    <a href="{{ url($tItem->url) }}">{{ $tItem->title }}</a>
                @endforeach
                @if ($topbarItems->isNotEmpty())
                    <span>|</span>
                @endif
                @auth
                    <a href="{{ route('members.portal') }}" style="font-weight: 700; color: #fbbf24;">Member Portal</a>
                @else
                    <a href="{{ route('member.login') }}" style="font-weight: 700; color: #fbbf24;">Login</a>
                @endauth
                @include('partials.language-switcher', ['variant' => 'topbar'])
            </nav>
        </div>
    </div>

    <div class="navbar">
        <div class="container navbar__inner">
            <a href="{{ url('/') }}" class="logo notranslate" translate="no">
                <img src="{{ asset('images/logo.svg') }}" alt="IASSW AIETS"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
                <span class="logo__text">IASSW<br>AIETS</span>
            </a>

            <nav class="nav" id="nav" aria-label="Main">
                <ul class="nav__list">
                    @foreach ($mainNavItems as $navItem)
                        @php
                            $urlClean = trim($navItem->url, '/');
                            $isActive = $urlClean !== '' && Request::is($urlClean . '*');
                            $isSigsNav = $urlClean === 'sigs';
                            $hasSub = $isSigsNav ? true : $navItem->children->isNotEmpty();
                        @endphp
                        <li class="nav__item {{ $hasSub ? 'has-sub' : '' }} {{ $isActive ? 'active' : '' }}">
                            <a href="{{ url($navItem->url) }}">{{ $navItem->title }}</a>
                            @if ($isSigsNav)
                                <ul class="sub">
                                    <li><a href="{{ route('sigs') }}">Special Interest Groups</a></li>
                                    @foreach ($dynamicSigMenuItems as $dynSig)
                                        <li><a href="{{ url($dynSig['url']) }}">{{ $dynSig['title'] }}</a></li>
                                    @endforeach
                                </ul>
                            @elseif($hasSub)
                                <ul class="sub">
                                    @foreach ($navItem->children as $child)
                                        <li><a href="{{ url($child->url) }}">{{ $child->title }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="nav__actions-bar">
                    @auth
                        @if (in_array($currentUser->role, ['superadmin', 'admin', 'editor']))
                            {{-- Admins work from backend (/admin) — no complex admin tool dropdown in frontend --}}
                            <div class="nav__user-menu" style="display: flex; align-items: center; gap: 8px;">
                                <a href="{{ url('/admin') }}" class="btn btn--login nav__login"
                                    style="background: #0c4c81; color: #ffffff; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    ADMIN PANEL
                                </a>
                                <form method="POST" action="{{ route('admin.logout') }}" class="nav__logout-form"
                                    style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="nav__logout-btn" title="Sign Out">
                                        <svg viewBox="0 0 24 24" width="13" height="13" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            <polyline points="16 17 21 12 16 7" />
                                            <line x1="21" y1="12" x2="9" y2="12" />
                                        </svg>
                                        <span>LOGOUT</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            {{-- Logged-in Members / Regular Users --}}
                            <div class="nav__user-menu">
                                <div class="nav__user-dropdown">
                                    <a href="{{ route('members.portal') }}" class="nav__user-chip"
                                        title="{{ $currentUser->name }} — Open Dashboard">
                                        <span
                                            class="nav__user-avatar">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</span>
                                        <span
                                            class="nav__user-name">{{ \Illuminate\Support\Str::limit($currentUser->name, 18) }}</span>
                                        <svg class="nav__user-arrow" viewBox="0 0 10 6" width="9" height="6"
                                            fill="currentColor">
                                            <path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" fill="none"
                                                stroke-linecap="round" />
                                        </svg>
                                    </a>

                                    <div class="nav__user-dropdown-card">
                                        <div class="nav__user-card-head">
                                            <div class="nav__user-card-name">{{ $currentUser->name }}</div>
                                            <div class="nav__user-card-email">{{ $currentUser->email }}</div>
                                            <div class="nav__user-card-role">
                                                <span class="nav__user-badge nav__user-badge--member">ACTIVE MEMBER</span>
                                            </div>
                                        </div>
                                        <div class="nav__user-card-divider"></div>
                                        <a href="{{ route('members.portal') }}" class="nav__user-card-link">
                                            <span class="icon">🎓</span> Dashboard
                                        </a>
                                        <a href="{{ url('/resources?access=members') }}" class="nav__user-card-link">
                                            <span class="icon">🔒</span> Exclusive Resources
                                        </a>
                                        <a href="{{ url('/members') }}" class="nav__user-card-link">
                                            <span class="icon">📇</span> Membership Overview
                                        </a>
                                        <div class="nav__user-card-divider"></div>
                                        <form method="POST" action="{{ route('member.logout') }}"
                                            style="margin: 0; padding: 4px;">
                                            @csrf
                                            <button type="submit" class="nav__user-card-logout">
                                                <span>🚪</span> Sign Out / Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('members.join') }}" class="btn btn--login nav__login">BECOME A MEMBER</a>
                    @endauth
                </div>
            </nav>

            <button class="burger" id="burger" aria-label="Toggle menu" aria-expanded="false"
                aria-controls="nav">☰</button>
        </div>
    </div>
</header>
