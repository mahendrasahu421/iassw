@extends('layouts.master')
@section('title', 'Special Interest Groups (SIGs) – IASSW AIETS')
@section('meta_description', "IASSW's Special Interest Groups (SIGs) provide opportunities for people with shared thematic interests to connect, exchange knowledge and collaborate across regions and contexts.")

@section('content')
<style>
  .sig-page, .sig-page * { box-sizing: border-box; }
  .sig-page {
    background: #f8fafc;
    color: #0f172a;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }
  .sig-hero {
    background: linear-gradient(125deg, #071b3b 0%, #0d366b 55%, #0c588d 100%);
    color: #ffffff;
    padding: 64px 20px 58px;
    position: relative;
    overflow: hidden;
  }
  .sig-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 4px;
    background: linear-gradient(90deg, #0284c7, #f59e0b, #0284c7);
  }
  .sig-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .sig-crumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #bae6fd;
    margin-bottom: 18px;
  }
  .sig-crumb a { color: #e0f2fe; text-decoration: none; }
  .sig-crumb a:hover { text-decoration: underline; }
  .sig-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 13px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.13);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #e0f2fe;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 14px;
  }
  .sig-hero h1 {
    margin: 0 0 14px;
    font-size: clamp(28px, 3.8vw, 42px);
    font-weight: 800;
    line-height: 1.18;
    color: #ffffff;
    letter-spacing: -0.02em;
  }
  .sig-hero-lead {
    margin: 0 0 12px;
    max-width: 820px;
    font-size: 16px;
    line-height: 1.65;
    color: rgba(241, 245, 249, 0.92);
  }
  .sig-hero-lead a {
    color: #fde68a;
    font-weight: 700;
    text-decoration: underline;
  }
  .sig-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
  }
  .sig-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.18s ease;
  }
  .sig-btn--gold { background: #e09f1f; color: #ffffff; }
  .sig-btn--gold:hover { background: #c98c14; color: #ffffff; }
  .sig-btn--glass {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #ffffff;
  }
  .sig-btn--glass:hover { background: rgba(255, 255, 255, 0.22); color: #ffffff; }

  .sig-sec { padding: 54px 0; }
  .sig-sec--alt { background: #ffffff; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }

  .sig-sec-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 28px;
  }
  .sig-kicker {
    display: inline-block;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #0369a1;
    margin-bottom: 6px;
  }
  .sig-sec-head h2 {
    margin: 0 0 6px;
    font-size: clamp(22px, 2.6vw, 30px);
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.015em;
  }
  .sig-sec-head p {
    margin: 0;
    color: #475569;
    font-size: 15px;
    max-width: 720px;
    line-height: 1.55;
  }
  .sig-count-chip {
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    background: #eff6ff;
    color: #0369a1;
    border: 1px solid #bae6fd;
    white-space: nowrap;
  }

  .sig-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
  }
  .sig-grid--two {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .sig-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.045);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .sig-card:hover {
    transform: translateY(-3px);
    border-color: #7dd3fc;
    box-shadow: 0 14px 32px rgba(12, 76, 129, 0.10);
  }
  .sig-card-bar {
    height: 6px;
    background: linear-gradient(90deg, #0b2247 0%, #0284c7 65%, #f59e0b 100%);
  }
  .sig-card-bar--dev {
    background: linear-gradient(90deg, #64748b 0%, #94a3b8 100%);
  }
  .sig-card-img {
    width: 100%;
    height: 170px;
    object-fit: cover;
    display: block;
  }
  .sig-card-body {
    padding: 22px 22px 18px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }
  .sig-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
  }
  .sig-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.02em;
  }
  .sig-badge--active {
    background: #ecfdf5;
    color: #15803d;
    border: 1px solid #bbf7d0;
  }
  .sig-badge--dev {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #cbd5e1;
  }
  .sig-num {
    font-size: 12px;
    font-weight: 800;
    color: #94a3b8;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
  }
  .sig-card h3 {
    margin: 0 0 10px;
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.32;
  }
  .sig-card h3 a {
    color: inherit;
    text-decoration: none;
  }
  .sig-card h3 a:hover { color: #0369a1; }
  .sig-card-desc {
    margin: 0 0 16px;
    font-size: 14px;
    color: #475569;
    line-height: 1.6;
    flex: 1;
  }
  .sig-pending-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fef9c3;
    color: #854d0e;
    border: 1px solid #fde047;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 14px;
    line-height: 1.35;
  }
  .sig-card-foot {
    padding: 14px 22px 18px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .sig-card-cta {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    color: #0369a1;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.16s ease;
  }
  .sig-card-cta:hover {
    background: #0369a1;
    border-color: #0369a1;
    color: #ffffff;
  }
  .sig-card-cta--muted {
    background: #f8fafc;
    border-color: #e2e8f0;
    color: #475569;
  }
  .sig-card-cta--muted:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  .sig-info-box {
    background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
    border: 1px solid #bfdbfe;
    border-radius: 16px;
    padding: 24px 26px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 34px;
  }
  .sig-info-box p {
    margin: 0;
    font-size: 14.5px;
    color: #1e3a5f;
    line-height: 1.6;
    max-width: 780px;
  }
  .sig-info-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    background: #0c4c81;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
  }
  .sig-info-link:hover { background: #093b66; color: #ffffff; }

  @media (max-width: 1024px) {
    .sig-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 640px) {
    .sig-grid, .sig-grid--two { grid-template-columns: 1fr; }
    .sig-hero { padding: 48px 0 44px; }
    .sig-sec { padding: 38px 0; }
  }
</style>

<div class="sig-page">
  <!-- Hero -->
  <section class="site-hero sig-hero">
    <div class="sig-wrap site-hero__frame">
      <span class="sig-pill site-hero__badge">IASSW Thematic Platforms</span>
      <h1>{{ $sigSettings['sig_hub_heading'] ?? 'Special Interest Groups' }}</h1>
      <p class="sig-hero-lead">
        {{ $sigSettings['sig_hub_intro_1'] ?? 'IASSW’s Special Interest Groups (SIGs) provide opportunities for people with shared thematic interests to connect, exchange knowledge and collaborate across regions and contexts.' }}
      </p>
      @if(!empty($sigSettings['sig_hub_intro_2']))
        <p class="sig-hero-lead">
          {{ $sigSettings['sig_hub_intro_2'] }}
        </p>
      @endif
      <div class="sig-hero-actions site-hero__actions">
        <a href="#current-sigs" class="sig-btn sig-btn--gold">Explore Current SIGs &rarr;</a>
        <a href="{{ route('about.sigs') }}" class="sig-btn sig-btn--glass">Purpose &amp; Guiding Principles (About Us)</a>
      </div>
    </div>
  </section>

  @include('partials.breadcrumb', [
      'items' => [
          ['label' => 'Special Interest Groups'],
      ],
      'badge' => 'Thematic Platforms',
      'badgeIcon' => '🌐',
  ])

  <!-- Section 1: Current Special Interest Groups -->
  <section class="sig-sec" id="current-sigs">
    <div class="sig-wrap">
      <div class="sig-info-box">
        <p>
          For a broader overview of the purpose, scope and guiding principles of IASSW’s SIGs, visit
          <strong>Special Interest Groups</strong> under <strong>About Us</strong>.
        </p>
        <a href="{{ route('about.sigs') }}" class="sig-info-link">
          <span>Visit About Us &rarr; SIG Overview</span>
        </a>
      </div>

      <div class="sig-sec-head">
        <div>
          <span class="sig-kicker">Established &amp; Active</span>
          <h2>Current Special Interest Groups</h2>
          <p>Invitations to participate have been prepared and issued for the following Special Interest Groups. Select any group to view its full purpose, activities, membership guidance, leadership, and convenor contact details.</p>
        </div>
        <span class="sig-count-chip">{{ $activeSigs->count() }} Active SIGs</span>
      </div>

      <div class="sig-grid">
        @foreach($activeSigs as $idx => $sig)
          <article class="sig-card">
            <div class="sig-card-bar"></div>
            @if(!empty($sig['image_url']))
              <img src="{{ $sig['image_url'] }}" alt="{{ $sig['title'] }}" class="sig-card-img">
            @endif
            <div class="sig-card-body">
              <div class="sig-card-top">
                <span class="sig-badge sig-badge--active">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
                  Active SIG
                </span>
                <span class="sig-num">SIG {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
              </div>
              <h3><a href="{{ $sig['url'] }}">{{ $sig['title'] }}</a></h3>
              <p class="sig-card-desc">{{ $sig['summary'] ?: \Illuminate\Support\Str::limit(strip_tags($sig['purpose']), 165) }}</p>
              @if(!empty($sig['pending_note']))
                <div class="sig-pending-chip">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                  <span>{{ $sig['pending_note'] }}</span>
                </div>
              @endif
            </div>
            <div class="sig-card-foot">
              <a href="{{ $sig['url'] }}" class="sig-card-cta">
                <span>View Purpose, Leadership &amp; Contact</span>
                <span>&rarr;</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Section 2: Remaining SIG Themes in Development (Auto-hides if unpublished before go-live) -->
  @if($developingSigs->isNotEmpty())
  <section class="sig-sec sig-sec--alt" id="developing-sigs">
    <div class="sig-wrap">
      <div class="sig-sec-head">
        <div>
          <span class="sig-kicker" style="color:#64748b;">Work in Progress</span>
          <h2>Additional SIG Themes Under Development</h2>
          <p>The following thematic areas have been identified and are currently being developed. Individual SIG pages will be published as their invitations and leadership details are finalised.</p>
        </div>
        <span class="sig-count-chip" style="background:#f1f5f9;color:#475569;border-color:#cbd5e1;">{{ $developingSigs->count() }} In Development</span>
      </div>

      <div class="sig-grid sig-grid--two">
        @foreach($developingSigs as $sig)
          <article class="sig-card">
            <div class="sig-card-bar sig-card-bar--dev"></div>
            <div class="sig-card-body">
              <div class="sig-card-top">
                <span class="sig-badge sig-badge--dev">In Development</span>
              </div>
              <h3><a href="{{ $sig['url'] }}">{{ $sig['title'] }}</a></h3>
              <p class="sig-card-desc">{{ $sig['summary'] }}</p>
            </div>
            <div class="sig-card-foot">
              <a href="{{ $sig['url'] }}" class="sig-card-cta sig-card-cta--muted">
                <span>Theme Status &amp; Updates</span>
                <span>&rarr;</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @include('partials.band', [
    'small' => 'Participate & Collaborate',
    'h'     => 'Join an IASSW Special Interest Group',
    'p'     => 'IASSW membership is not required to join a SIG; however, non-members are warmly invited to join IASSW to participate in decision-making and leadership.',
    'btns'  => [
      ['Become an IASSW Member →', route('members.join')],
      ['About IASSW SIGs →', route('about.sigs')],
    ],
  ])
</div>
@endsection
