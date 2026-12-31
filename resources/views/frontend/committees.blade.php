@extends('layouts.master')
@section('title', 'Committees, Taskforces & SIGs – IASSW AIETS')
@section('meta_description', 'Explore IASSW Standing Committees, Joint IASSW–IFSW Taskforces, and Special Interest Groups (SIGs) advancing global social work education, research, and solidarity.')

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'img' => 'IASSW-Committees-Taskforces-SIGs.svg',
        'h1b' => 'Committees, Taskforces & SIGs',
        'p' => 'Collaborative global academic networks focusing on educational standards, international projects, research, human rights, communications, language inclusion, and Special Interest Groups.',
        'btns' => [['Standing Committees', '#standing-committees'], ['Special Interest Groups (SIGs)', url('/sigs')]],
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'Committees, Taskforces & SIGs'],
        ],
        'badge' => 'Collaborative Networks',
        'badgeIcon' => '🔬',
    ])

    {{-- ================= 2. STANDING COMMITTEES, TASKFORCES & SIGs (ORIGINAL CARD UI, DEDICATED DETAIL PAGES) ================= --}}
    <section class="sec committee-explore-section" id="standing-committees">
        <div class="container">
            {{-- Centered Filter Bar --}}
            <div class="committee-filter-wrapper">
                <div class="committee-filter-bar" role="tablist" aria-label="Committee Categories">
                    <button type="button" class="committee-filter-btn active" data-filter="all">All Groups</button>
                    <button type="button" class="committee-filter-btn" data-filter="committee">Standing Committees</button>
                    <button type="button" class="committee-filter-btn" data-filter="taskforce">Current Taskforces</button>
                    <button type="button" class="committee-filter-btn" data-filter="sigs">Special Interest Groups</button>
                </div>
            </div>

            @php
                $cards = [];

                // 1. All 6 Standing Committees in exact required sequence from CMS
                foreach ($committees ?? [] as $idx => $cm) {
                    $d = $cm->data ?? [];
                    $cTitle = $d['title'] ?? ($d['name'] ?? 'Standing Committee');
                    $cSlug = trim((string) ($d['slug'] ?? '')) ?: \Illuminate\Support\Str::slug($cTitle ?: ('committee-' . $cm->id));
                    $cSubtitle = trim((string) ($d['subtitle'] ?? ''));
                    $cIntroPlain = trim(strip_tags((string) ($d['intro'] ?? '')));
                    $cSummaryShort = \Illuminate\Support\Str::limit($cIntroPlain ?: $cSubtitle, 175);

                    $cards[] = [
                        'id'          => 'cm-' . $cm->id,
                        'badge'       => 'Standing Committee #' . ($idx + 1),
                        'category'    => 'committee',
                        'title'       => $cTitle,
                        'desc'        => $cSummaryShort,
                        'type'        => !empty($d['chair']) ? ('Chair: ' . $d['chair']) : 'Standing Committee',
                        'detail_url'  => route('about.committees.show', $cSlug),
                        'link_label'  => 'Explore Details',
                    ];
                }

                // 2. Joint IASSW–IFSW Taskforces from CMS
                foreach ($taskforces ?? [] as $tf) {
                    $td = $tf->data ?? [];
                    $tTitle = $td['title'] ?? 'Joint Taskforce';
                    $tSlug = trim((string) ($td['slug'] ?? '')) ?: \Illuminate\Support\Str::slug($tTitle ?: ('taskforce-' . $tf->id));
                    $tBody = (string) ($td['body'] ?? '');
                    $tSummaryShort = \Illuminate\Support\Str::limit(trim(strip_tags($tBody)), 175);

                    $cards[] = [
                        'id'          => 'tf-' . $tf->id,
                        'badge'       => 'Joint IASSW–IFSW Taskforce',
                        'category'    => 'taskforce',
                        'title'       => $tTitle,
                        'desc'        => $tSummaryShort,
                        'type'        => 'Current Taskforce',
                        'detail_url'  => route('about.committees.show', $tSlug),
                        'link_label'  => 'Explore Details',
                    ];
                }

                // 3. Dedicated Special Interest Groups (SIGs) Card linking to /sigs
                $sigTotal = isset($establishedSigs) ? $establishedSigs->count() : 0;
                $cards[] = [
                    'id'          => 'sigs-overview',
                    'badge'       => 'Thematic Networks',
                    'category'    => 'sigs',
                    'title'       => 'Special Interest Groups (SIGs)',
                    'desc'        => 'Special Interest Groups connect IASSW members across regions around shared thematic priorities in social work education, research, and practice.',
                    'type'        => $sigTotal > 0 ? ($sigTotal . ' Active SIGs') : 'Global SIGs',
                    'detail_url'  => url('/sigs'),
                    'link_label'  => 'Explore Page',
                ];
            @endphp

            <div class="committee-cards-grid" id="committeeGrid">
                @foreach($cards as $cm)
                    <article class="committee-card" data-category="{{ $cm['category'] }}">
                        <div>
                            <div class="committee-card-header">
                                <span class="committee-theme-badge">{{ $cm['badge'] }}</span>
                                <div class="committee-icon-box" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" fill="#0284c7" />
                                        <path d="M6 16c0-2.5 2.5-4 6-4s6 1.5 6 4" stroke="#0284c7" stroke-width="2"/>
                                        <rect x="4" y="17" width="16" height="3" rx="1.5" fill="#0284c7" />
                                    </svg>
                                </div>
                            </div>
                            <div class="committee-card-body">
                                <h3 class="committee-card-title">
                                    <a href="{{ $cm['detail_url'] }}" style="color: inherit; text-decoration: none;">{{ $cm['title'] }}</a>
                                </h3>
                                <p class="committee-card-desc">{{ $cm['desc'] }}</p>
                            </div>
                        </div>
                        <div class="committee-card-footer">
                            <span class="committee-card-type">{{ $cm['type'] }}</span>
                            <a class="committee-card-link" href="{{ $cm['detail_url'] }}">
                                {{ $cm['link_label'] }} &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= 3. GET INVOLVED IN IASSW COMMITTEES BANNER ================= --}}
    @include('partials.network-banner', [
        'pill' => 'Join Our Network',
        'title' => 'Get Involved in IASSW Committees',
        'desc' => 'Members are cordially invited to contribute their expertise to our committees, taskforces, and special interest groups. Reach out to join peer consultations today.',
        'btn1_text' => 'Become a Member',
        'btn1_url' => url('/members/join'),
        'btn2_text' => 'Contact Secretariat',
        'btn2_url' => url('/about/secretariat'),
    ])

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.committee-filter-btn');
        const cards = document.querySelectorAll('.committee-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');

                cards.forEach(card => {
                    const category = card.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endpush
