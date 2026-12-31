{{-- ============ JOIN OUR GLOBAL NETWORK BANNER (FIGMA DESIGN) ============ --}}
@php
    $pill = $pill ?? 'Join Our Network';
    $title = $title ?? 'Join Our Global Network';
    $desc = $desc ?? 'Connect your school, faculty, or practice with thousands of social work educators worldwide. Gain voting rights, grant access, and collaborative research opportunities.';
    $btn1_text = $btn1_text ?? 'Become a Member';
    $btn1_url = $btn1_url ?? url('/members/join');
    $btn2_text = $btn2_text ?? null;
    $btn2_url = $btn2_url ?? null;
@endphp
<section class="who-network-banner" id="join-network">
    <div class="who-network-inner">
        
        {{-- Pill Badge --}}
        <span class="who-network-pill">
            {{ $pill }}
        </span>

        {{-- Main Headline --}}
        <h2 class="who-network-title">
            {{ $title }}
        </h2>

        {{-- Subtitle / Description --}}
        <p class="who-network-desc">
            {{ $desc }}
        </p>

        {{-- Action Button(s) --}}
        <div class="who-network-actions">
            <a href="{{ $btn1_url }}" class="who-network-btn who-network-btn--gold">
                {{ $btn1_text }}
            </a>
            @if(!empty($btn2_text))
                <a href="{{ $btn2_url }}" class="who-network-btn who-network-btn--blue">
                    {{ $btn2_text }}
                </a>
            @endif
        </div>

    </div>
</section>
