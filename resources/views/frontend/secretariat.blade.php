@extends('layouts.master')
@php
    $secData = \App\Http\Controllers\Admin\SecretariatPageController::getPageData();
    $ss = $secData['settings'];

    $responsibilities = collect($secData['responsibilities'])
        ->filter(fn ($i) => (bool) ($i['is_active'] ?? true))
        ->values();

    $secretariatStaff = collect($secData['staff'])
        ->filter(fn ($i) => (bool) ($i['is_active'] ?? true))
        ->values();

    $contactItems = collect($secData['contacts'])
        ->filter(fn ($i) => (bool) ($i['is_active'] ?? true))
        ->values();

    $heroBtns = [];
    foreach ([1, 2, 3] as $bNum) {
        $bTxt = trim((string) ($ss["btn{$bNum}_text"] ?? ''));
        $bUrl = trim((string) ($ss["btn{$bNum}_url"] ?? ''));
        if ($bTxt !== '' && $bUrl !== '') {
            $heroBtns[] = [$bTxt, $bUrl];
        }
    }

    $heroImgUrl = \App\Http\Controllers\Admin\SecretariatPageController::resolveAssetUrl($ss['hero_image'] ?? 'images/headquater.svg', 'images/headquater.svg');
    $hqImgUrl   = \App\Http\Controllers\Admin\SecretariatPageController::resolveAssetUrl($ss['hq_image'] ?? 'images/secretariat.svg', 'images/secretariat.svg');
@endphp
@section('title', $ss['meta_title'])
@section('meta_description', $ss['meta_description'])

@section('content')
    {{-- ================= 1. STANDARD HERO BANNER ================= --}}
    @include('partials.hero', [
        'imgUrl' => $heroImgUrl,
        'h1b' => $ss['hero_title'],
        'p' => $ss['hero_subtitle'],
        'btns' => $heroBtns,
    ])

    {{-- ================= DEDICATED BREADCRUMBS STRIP ================= --}}
    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'About Us', 'url' => url('/about')],
            ['label' => 'IASSW Secretariat & Operations'],
        ],
        'badge' => $ss['breadcrumb_badge'] ?: 'Administrative Headquarters',
        'badgeIcon' => '🏢',
    ])

    {{-- ================= 2. HEADQUARTERS & INSTITUTIONAL HOST ================= --}}
    <section class="secretariat-hq-section" id="headquarters">
        <div class="container">
            <div class="secretariat-hq-grid">
                <div class="secretariat-hq-content">
                    @if(!empty($ss['hq_pill']))
                        <span class="secretariat-hq-pill">{{ $ss['hq_pill'] }}</span>
                    @endif
                    <h2 class="secretariat-hq-title">
                        {{ $ss['hq_heading'] }}
                    </h2>
                    @if(!empty($ss['hq_para1']))
                        <p class="secretariat-hq-text">
                            {!! $ss['hq_para1'] !!}
                        </p>
                    @endif
                    @if(!empty($ss['hq_para2']))
                        <p class="secretariat-hq-text secretariat-hq-text--last">
                            {!! $ss['hq_para2'] !!}
                        </p>
                    @endif
                </div>

                <div class="secretariat-hq-visual-card">
                    <img src="{{ $hqImgUrl }}" alt="{{ $ss['hq_caption_title'] ?: 'IASSW Secretariat Headquarters' }}" class="secretariat-hq-photo">
                    <div class="secretariat-hq-caption">
                        <h3 class="secretariat-hq-caption-title">{{ $ss['hq_caption_title'] }}</h3>
                        <p class="secretariat-hq-caption-sub">{{ $ss['hq_caption_sub'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= 3. CORE RESPONSIBILITIES ================= --}}
    @if($responsibilities->isNotEmpty())
    <section class="secretariat-resp-section" id="responsibilities">
        <div class="container">
            <div class="secretariat-resp-header">
                <h2 class="secretariat-resp-title">{{ $ss['resp_heading'] }}</h2>
                @if(!empty($ss['resp_subtitle']))
                    <p class="secretariat-resp-subtitle">{{ $ss['resp_subtitle'] }}</p>
                @endif
            </div>

            <div class="secretariat-resp-grid">
                @foreach($responsibilities as $resp)
                    @php
                        $iconStyle = ($resp['icon_style'] ?? 'blue') === 'mint' ? 'secretariat-resp-icon--mint' : 'secretariat-resp-icon--blue';
                        $iconType  = $resp['icon_type'] ?? 'members';
                    @endphp
                    <article class="secretariat-resp-card">
                        <div class="secretariat-resp-icon {{ $iconStyle }}" aria-hidden="true">
                            @if($iconType === 'governance')
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                    <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z" fill="#0c4a7d"/>
                                    <path d="M14 2v6h6" fill="#63a4d8"/>
                                    <line x1="8" y1="11.8" x2="16" y2="11.8" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                    <line x1="8" y1="15" x2="16" y2="15" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                    <line x1="8" y1="18.2" x2="13" y2="18.2" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                            @elseif($iconType === 'comms')
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                    <path d="M13.5 4.2L20 10.7l-6.8 4.4-4.3-4.3 4.6-6.6z" fill="#0c4a7d"/>
                                    <path d="M12.5 3.2a1 1 0 0 1 1.4 0l7.1 7.1a1 1 0 0 1-1.4 1.4l-7.1-7.1a1 1 0 0 1 0-1.4z" fill="#0c4a7d"/>
                                    <path d="M5.2 13.5l2.5-2.5 3.6 3.6-2.5 2.5a1.8 1.8 0 0 1-2.5 0l-1.1-1.1a1.8 1.8 0 0 1 0-2.5z" fill="#0c4a7d"/>
                                    <path d="M7.5 16.8l1.6 2.8a1 1 0 0 1-1.7 1l-1.8-3" stroke="#0c4a7d" stroke-width="1.8" stroke-linecap="round"/>
                                    <line x1="18.5" y1="4.5" x2="20.2" y2="3.2" stroke="#0c4a7d" stroke-width="1.5" stroke-linecap="round"/>
                                    <line x1="20.2" y1="6.8" x2="22" y2="6.2" stroke="#0c4a7d" stroke-width="1.5" stroke-linecap="round"/>
                                    <line x1="16.2" y1="2.8" x2="16.8" y2="1.2" stroke="#0c4a7d" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            @else
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                    <circle cx="10.5" cy="6.5" r="2.8" fill="#0c4a7d"/>
                                    <path d="M5.5 14c0-2.2 2.2-3.6 5-3.6s5 1.4 5 3.6v0.8h-10V14z" fill="#0c4a7d"/>
                                    <path d="M18.8 10.5l1.7 1.7-2.4 2.4h-1.7v-1.7l2.4-2.4z" fill="#0c4a7d"/>
                                    <rect x="4" y="16.5" width="14" height="4.2" rx="2.1" stroke="#0c4a7d" stroke-width="1.5" fill="#ffffff"/>
                                    <circle cx="6.7" cy="18.6" r="0.85" fill="#0c4a7d"/>
                                    <circle cx="9.5" cy="18.6" r="0.85" fill="#0c4a7d"/>
                                    <circle cx="12.3" cy="18.6" r="0.85" fill="#0c4a7d"/>
                                    <circle cx="15.1" cy="18.6" r="0.85" fill="#0c4a7d"/>
                                </svg>
                            @endif
                        </div>
                        <h3 class="secretariat-resp-card-title">{{ $resp['title'] }}</h3>
                        <p class="secretariat-resp-card-desc">
                            {{ $resp['description'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= 4. VERIFIED SECRETARIAT LEADERSHIP & STAFF ================= --}}
    @if($secretariatStaff->isNotEmpty())
    <section class="secretariat-staff-section" id="staff">
        <div class="container">
            <div class="secretariat-staff-header">
                <h2 class="secretariat-staff-title">{{ $ss['staff_heading'] }}</h2>
                @if(!empty($ss['staff_subtitle']))
                    <p class="secretariat-staff-subtitle">{{ $ss['staff_subtitle'] }}</p>
                @endif
            </div>

            <div class="secretariat-staff-grid">
                @foreach($secretariatStaff as $staff)
                    @php
                        $staffImgUrl = \App\Http\Controllers\Admin\SecretariatPageController::resolveAssetUrl($staff['image'] ?? 'images/president-1.svg', 'images/president-1.svg');
                    @endphp
                    <article class="secretariat-staff-card">
                        <div class="secretariat-staff-photo-wrap">
                            <img src="{{ $staffImgUrl }}" alt="{{ $staff['name'] }}" class="secretariat-staff-photo">
                        </div>
                        <div class="secretariat-staff-body">
                            <h3 class="secretariat-staff-name">{{ $staff['name'] }}</h3>
                            <div class="secretariat-staff-role">{{ $staff['role'] }}</div>
                            @if(!empty($staff['description']))
                                <p class="secretariat-staff-desc">{{ $staff['description'] }}</p>
                            @endif
                        </div>
                        @if(!empty($staff['footer_role']))
                            <div class="secretariat-staff-footer">
                                <strong class="secretariat-staff-footer-label">Role:</strong> {{ $staff['footer_role'] }}
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= 5. OFFICIAL CONTACT CHANNELS & INTERACTIVE FORM ================= --}}
    <section class="secretariat-contact-banner" id="inquiry-form">
        <div class="container">
            <div class="secretariat-contact-grid">
                {{-- Left Column: Official Contact Details --}}
                <div class="secretariat-contact-left">
                    @if(!empty($ss['contact_pill']))
                        <span class="secretariat-contact-pill">{{ $ss['contact_pill'] }}</span>
                    @endif
                    <h2 class="secretariat-contact-title">{{ $ss['contact_heading'] }}</h2>
                    @if(!empty($ss['contact_desc']))
                        <p class="secretariat-contact-desc">{{ $ss['contact_desc'] }}</p>
                    @endif

                    @if($contactItems->isNotEmpty())
                        <div class="secretariat-contact-items">
                            @foreach($contactItems as $cnt)
                                @php
                                    $cntHref = \App\Http\Controllers\Admin\SecretariatPageController::resolveContactHref($cnt['url'] ?? '', $cnt['value'] ?? '');
                                @endphp
                                <div class="secretariat-contact-item">
                                    <div class="secretariat-contact-icon-box" aria-hidden="true">
                                        @if(($cnt['icon_type'] ?? 'mail') === 'headset')
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 13v-1a8 8 0 0 1 16 0v1" stroke="#e5a01d" stroke-width="1.8" stroke-linecap="round"/>
                                                <rect x="3" y="12" width="3.2" height="5.5" rx="1.5" stroke="#e5a01d" stroke-width="1.6"/>
                                                <rect x="17.8" y="12" width="3.2" height="5.5" rx="1.5" stroke="#e5a01d" stroke-width="1.6"/>
                                                <path d="M19 17.5v1a2.5 2.5 0 0 1-2.5 2.5H13" stroke="#e5a01d" stroke-width="1.6" stroke-linecap="round"/>
                                                <rect x="8.5" y="9.5" width="7" height="5" rx="1.5" stroke="#e5a01d" stroke-width="1.4"/>
                                                <circle cx="10.8" cy="12" r="0.6" fill="#e5a01d"/>
                                                <circle cx="13.2" cy="12" r="0.6" fill="#e5a01d"/>
                                            </svg>
                                        @else
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                                <rect x="3" y="5" width="18" height="14" rx="2" fill="#e5a01d"/>
                                                <path d="M3.5 6.5L12 12.5L20.5 6.5" stroke="#cbd5e1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="secretariat-contact-item-text">
                                        <div class="secretariat-contact-item-label">{{ $cnt['label'] }}</div>
                                        <a href="{{ $cntHref }}" class="secretariat-contact-item-link">{{ $cnt['value'] }}</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right Column: Secretariat Contact CTA Box --}}
                <div class="secretariat-cta-box">
                    <h3 class="secretariat-cta-title">{{ $ss['form_title'] }}</h3>
                    @if(!empty($ss['form_desc']))
                        <p class="secretariat-cta-desc">{{ $ss['form_desc'] }}</p>
                    @endif

                    @if(session('secretariat_ok'))
                        <div style="background: rgba(16, 185, 129, 0.16); border: 1px solid rgba(52, 211, 153, 0.55); color: #ecfdf5; padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 14px; line-height: 1.5;">
                            {{ session('secretariat_ok') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background: rgba(239, 68, 68, 0.16); border: 1px solid rgba(248, 113, 113, 0.55); color: #fef2f2; padding: 12px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13.5px; line-height: 1.5;">
                            @foreach($errors->all() as $err)
                                <div>{{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form class="secretariat-cta-form" action="{{ route('about.secretariat.contact') }}" method="POST">
                        @csrf
                        {{-- Honeypot spam protection --}}
                        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;" aria-hidden="true">
                        <input type="text" name="name" class="secretariat-cta-input" placeholder="Your Name" aria-label="Your Name" value="{{ old('name') }}" required>
                        <input type="email" name="email" class="secretariat-cta-input" placeholder="Your Email Address" aria-label="Your Email Address" value="{{ old('email') }}" required>
                        <textarea name="message" class="secretariat-cta-textarea" placeholder="Your Message or Enquiry" aria-label="Your Message or Enquiry" required>{{ old('message') }}</textarea>
                        @include('partials.recaptcha', ['action' => 'secretariat'])
                        <button type="submit" class="secretariat-cta-submit">
                            {{ $ss['form_btn_text'] ?: 'Send Message to Secretariat' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
