@extends('layouts.master')
@section('title', 'IASSW Presidents (1928 – Present) – IASSW AIETS')
@section('meta_description', 'Meet the distinguished international educators and leaders who have guided the International Association of Schools of Social Work from 1928 to the present day.')

@section('content')
    @php
        $allPresidents = \App\Models\Content::where('type', 'president')
            ->where('published', true)
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $currentPresRecord = $allPresidents->first(fn($p) => !empty($p->data['is_current'])) ?: $allPresidents->first();
        $honoraryPresRecord = $allPresidents->first(function ($p) {
            $d = $p->data ?? [];
            return stripos((string) ($d['term'] ?? ''), 'Honorary') !== false
                || stripos((string) ($d['tag'] ?? ''), 'Honorary') !== false;
        });

        $pastRecords = $allPresidents
            ->filter(function ($p) use ($currentPresRecord, $honoraryPresRecord) {
                if ($currentPresRecord && $p->id === $currentPresRecord->id) return false;
                if ($honoraryPresRecord && $p->id === $honoraryPresRecord->id) return false;
                return true;
            })
            ->values();

        // Honorary President first, then all historical presidents in chronological order
        $historicalRecords = collect();
        if ($honoraryPresRecord) {
            $historicalRecords->push($honoraryPresRecord);
        }
        $historicalRecords = $historicalRecords->merge($pastRecords)->values();

        $cp = $currentPresRecord ? $currentPresRecord->data : [];
        $cpName = $cp['name'] ?? 'Prof. Antoinette Lombard';
        $cpTerm = str_replace(' - ', '–', str_replace(' – ', '–', $cp['term'] ?? 'Current President (2024–2028)'));
        $cpSub = $cp['country'] ?? 'President, 2024–2028 • University of Pretoria, South Africa';
        $cpSubLines = array_values(array_filter(array_map('trim', preg_split('/[•|\r\n]+/', $cpSub))));
        $rawBio = trim(
            strip_tags(
                $cp['text'] ??
                    'Professor of Social Work at the University of Pretoria, South Africa. Also affiliated with ASSWA, ASASWEI, and ICSD. Under her leadership, IASSW continues its mission of global academic excellence and social development.',
            ),
        );
        $cpBio = str_replace(
            ', championing decolonial curriculum reform, eco-social justice, and sustainable community empowerment.',
            '.',
            $rawBio,
        );
        $rawImg = $cp['image'] ?? 'president-1.svg';
        if ($rawImg === 'president.svg') {
            $rawImg = 'president-1.svg';
        }
        $cpImg = \App\Models\Content::img($rawImg);
        $cpQual = $cp['qualifications'] ?? 'PhD, MA, BSocSc (Social Work)';
        $cpLang = $cp['languages'] ?? 'English, Afrikaans';
        $cpRes = trim(
            strip_tags(
                $cp['research'] ??
                    'Developmental and environmental social work, disaster risk management, child participation, and international social work',
            ),
        );

        $cleanBioFn = function (string $html): string {
            $html = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $html);
            $html = preg_replace('/\s+style="[^"]*"/i', '', $html);
            $html = preg_replace('/\s+class="[^"]*"/i', '', $html);
            $html = preg_replace('/\s+data-[a-z0-9_-]+="[^"]*"/i', '', $html);
            $html = preg_replace('/<p[^>]*>(?:\s|&nbsp;|\xC2\xA0|<br\s*\/?>)*<\/p>/i', '', $html);
            $html = trim($html);
            if ($html !== '' && strip_tags($html) === $html) {
                $html = '<p>' . nl2br(e($html)) . '</p>';
            }
            return $html;
        };
    @endphp

    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'IASSW_Presidents.svg',
        'h1b' => 'IASSW Presidents',
        'p' => 'Honouring nearly a century of visionary international leadership in social work education, human rights, and global academic cooperation.',
        'btns' => [
            ['Current President Spotlight', '#current-president'],
            ['A History of Leadership', '#historical-presidents'],
        ],
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'IASSW Presidents'],
        ],
        'badge' => 'Leadership History',
        'badgeIcon' => '🎖️',
    ])

    {{-- ================= 2. CURRENT PRESIDENT SPOTLIGHT (DYNAMIC FIGMA MATCH) ================= --}}
    @if ($currentPresRecord)
        <section class="current-president-spotlight-sec" id="current-president">
            <div class="container">
                <div class="president-hero-card">
                    <div class="president-hero-avatar-box">
                        <img src="{{ $cpImg }}" alt="{{ $cpName }}" class="president-hero-avatar"
                            onerror="this.src='{{ asset('images/president-1.svg') }}'">
                    </div>

                    <div class="president-hero-info-col">
                        <span class="president-hero-term-badge">{{ $cpTerm }}</span>

                        <h2 class="president-hero-name">{{ $cpName }}</h2>

                        <div class="president-hero-sub">
                            @foreach ($cpSubLines as $subLine)
                                <div class="president-hero-sub-line">{{ $subLine }}</div>
                            @endforeach
                        </div>

                        <p class="president-hero-bio">
                            {{ $cpBio }}
                        </p>

                        <div class="president-hero-details-list">
                            @if (!empty($cpQual))
                                <div class="president-info-box">
                                    <div class="president-info-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                            <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5" />
                                        </svg>
                                    </div>
                                    <div class="president-info-content">
                                        <span class="president-info-label">Qualifications:</span>
                                        <span class="president-info-val">{{ $cpQual }}</span>
                                    </div>
                                </div>
                            @endif

                            @if (!empty($cpLang))
                                <div class="president-info-box">
                                    <div class="president-info-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="2" y1="12" x2="22" y2="12" />
                                            <path
                                                d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                        </svg>
                                    </div>
                                    <div class="president-info-content">
                                        <span class="president-info-label">Languages:</span>
                                        <span class="president-info-val">{{ $cpLang }}</span>
                                    </div>
                                </div>
                            @endif

                            @if (!empty($cpRes))
                                <div class="president-info-box president-info-box--full">
                                    <div class="president-info-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <circle cx="12" cy="12" r="6" />
                                            <circle cx="12" cy="12" r="2" />
                                        </svg>
                                    </div>
                                    <div class="president-info-content">
                                        <span class="president-info-label">Research &amp; Practice Interests:</span>
                                        <span class="president-info-val">{{ $cpRes }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= 3. HISTORICAL PRESIDENTS ROSTER (DYNAMIC) ================= --}}
    <section class="presidents-section" id="historical-presidents">
        <div class="container">
            <div class="sh" style="margin-bottom: 36px;">
                <div>
                    <span class="pill">Leadership Legacy</span>
                    <h2>A History of Leadership</h2>
                    <p>Honorary President and past Presidents who shaped IASSW from 1928 to the present day.</p>
                </div>
                <a class="vall" href="{{ url('/about/history') }}">Explore History Timeline &rarr;</a>
            </div>

            <div class="history-presidents-grid">
                @foreach ($historicalRecords as $record)
                    @php
                        $d = $record->data ?? [];
                        $pName = $d['name'] ?? 'Distinguished President';
                        $pRole = $d['term'] ?? 'Past President';
                        $pCountry = $d['country'] ?? '';
                        $pBioHtml = $cleanBioFn((string) ($d['text'] ?? ''));
                        $pDescPlain = trim(strip_tags($pBioHtml));
                        $pDescExcerpt = \Illuminate\Support\Str::limit($pDescPlain, 155);
                        $pTag = $d['tag'] ?? '';
                        $pImgUrl = \App\Models\Content::img($d['image'] ?: 'president-1.svg');
                        $pResUrl = !empty($d['resource_url']) ? url($d['resource_url']) : url('/resources');
                    @endphp
                    <article class="history-pres-card">
                        <div class="history-pres-card-media" style="background-image: url('{{ $pImgUrl }}');">
                            @if (!empty($pTag))
                                <span class="history-pres-card-tag">{{ $pTag }}</span>
                            @endif
                        </div>
                        <div class="history-pres-card-body">
                            <h3 class="history-pres-card-name">{{ $pName }}</h3>
                            <div class="history-pres-card-role">{{ $pRole }}</div>
                            @if (!empty($pCountry))
                                <div class="history-pres-card-country">📍 {{ $pCountry }}</div>
                            @endif
                            <p class="history-pres-card-desc"
                                style="font-size: 13.5px; color: #64748b; line-height: 1.55; margin-bottom: 18px; flex-grow: 1;">
                                {{ $pDescExcerpt }}
                            </p>

                            <template id="bio-tpl-{{ $record->id }}">{!! $pBioHtml !!}</template>

                            <div class="history-pres-card-actions">
                                <a href="{{ $pResUrl }}" class="btn-pres-outline">View Resource</a>
                                <button type="button" class="btn-pres-solid open-bio-btn"
                                    data-tpl="bio-tpl-{{ $record->id }}"
                                    data-name="{{ $pName }}"
                                    data-role="{{ $pRole }}"
                                    data-country="{{ $pCountry }}"
                                    data-desc="{{ $pDescPlain }}"
                                    data-img="{{ $pImgUrl }}"
                                    data-res-url="{{ $pResUrl }}">
                                    See Bio
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </section>

    {{-- ================= 4. BIO MODAL POPUP ================= --}}
    <div class="pres-bio-modal" id="bioModal" aria-hidden="true">
        <div class="pres-bio-modal-card">
            <button type="button" class="pres-bio-modal-close" id="closeBioModal" aria-label="Close">&times;</button>
            <div class="pres-bio-modal-head">
                <img src="{{ asset('images/president-1.svg') }}" alt="President" class="pres-bio-modal-avatar"
                    id="modalAvatar">
                <div>
                    <h3 class="pres-bio-modal-title" id="modalName">President Name</h3>
                    <div class="pres-bio-modal-sub" id="modalRole">President Term</div>
                    <div style="font-size: 12.5px; color: #64748b;" id="modalCountry">Country</div>
                </div>
            </div>
            <div class="pres-bio-modal-body" id="modalDesc" style="max-height: 55vh; overflow-y: auto;">
                Biography and legacy description details.
            </div>
            <div class="pres-bio-modal-footer">
                <a href="{{ url('/resources') }}" id="modalResBtn" class="cta cta-o"
                    style="padding: 8px 18px; font-size: 13px;">View Historical Resources</a>
            </div>
        </div>
    </div>

    {{-- ================= 5. JOIN OUR NETWORK BANNER ================= --}}
    @include('partials.network-banner')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('bioModal');
            const closeBtn = document.getElementById('closeBioModal');
            const modalName = document.getElementById('modalName');
            const modalRole = document.getElementById('modalRole');
            const modalCountry = document.getElementById('modalCountry');
            const modalDesc = document.getElementById('modalDesc');
            const modalAvatar = document.getElementById('modalAvatar');
            const modalResBtn = document.getElementById('modalResBtn');

            document.querySelectorAll('.open-bio-btn').forEach(button => {
                button.addEventListener('click', function() {
                    modalName.textContent = this.dataset.name;
                    modalRole.textContent = this.dataset.role;
                    modalCountry.textContent = this.dataset.country ? ('📍 ' + this.dataset
                        .country) : '';
                    const tpl = this.dataset.tpl ? document.getElementById(this.dataset.tpl) : null;
                    if (tpl) {
                        modalDesc.innerHTML = tpl.innerHTML;
                    } else {
                        modalDesc.textContent = this.dataset.desc || '';
                    }
                    modalDesc.scrollTop = 0;
                    modalAvatar.src = this.dataset.img;
                    if (modalResBtn && this.dataset.resUrl) {
                        modalResBtn.href = this.dataset.resUrl;
                    }
                    modal.classList.add('active');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            closeBtn.addEventListener('click', function() {
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                    modal.setAttribute('aria-hidden', 'true');
                }
            });

            const bioParam = new URLSearchParams(window.location.search).get('bio');
            if (bioParam) {
                const targetBtn = document.querySelector('.open-bio-btn[data-tpl="bio-tpl-' + bioParam.replace(/[^0-9]/g, '') + '"]');
                if (targetBtn) {
                    targetBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetBtn.click();
                }
            }
        });
    </script>
@endpush
