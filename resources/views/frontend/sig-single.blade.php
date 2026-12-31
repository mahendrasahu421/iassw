@extends('layouts.master')
@section('title', ($sig['full_title'] ?? $sig['title']) . ' – IASSW AIETS')
@section('meta_description', $sig['summary'] ?: $sig['title'])

@section('content')
<style>
  .sigd-page, .sigd-page * { box-sizing: border-box; }
  .sigd-page {
    background: #f4f7fb;
    color: #0f172a;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    padding-bottom: 64px;
  }
  .sigd-hero {
    background: linear-gradient(125deg, #071b3b 0%, #0d366b 55%, #0c588d 100%);
    color: #ffffff;
    padding: 54px 0 48px;
    position: relative;
  }
  .sigd-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 4px;
    background: linear-gradient(90deg, #0284c7, #f59e0b, #0284c7);
  }
  .sigd-wrap {
    max-width: 1180px;
    margin: 0 auto;
    padding: 0 20px;
  }
  .sigd-crumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #bae6fd;
    margin-bottom: 16px;
  }
  .sigd-crumb a { color: #e0f2fe; text-decoration: none; }
  .sigd-crumb a:hover { text-decoration: underline; }
  .sigd-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 13px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 14px;
  }
  .sigd-status--active {
    background: rgba(34, 197, 94, 0.2);
    border: 1px solid rgba(74, 222, 128, 0.5);
    color: #bbf7d0;
  }
  .sigd-status--dev {
    background: rgba(245, 158, 11, 0.22);
    border: 1px solid rgba(251, 191, 36, 0.5);
    color: #fde68a;
  }
  .sigd-hero h1 {
    margin: 0 0 12px;
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    line-height: 1.2;
    color: #ffffff;
    max-width: 920px;
  }
  .sigd-hero-sub {
    margin: 0;
    font-size: 15.5px;
    line-height: 1.6;
    color: rgba(241, 245, 249, 0.9);
    max-width: 820px;
  }

  .sigd-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.85fr) minmax(280px, 0.9fr);
    gap: 28px;
    align-items: start;
    padding-top: 34px;
  }
  .sigd-main {
    display: flex;
    flex-direction: column;
    gap: 22px;
  }
  .sigd-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 26px 28px;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
  }
  .sigd-sec-title {
    margin: 0 0 14px;
    font-size: 20px;
    font-weight: 800;
    color: #0b2247;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 12px;
    border-bottom: 1px solid #eef2f6;
  }
  .sigd-sec-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #eff6ff;
    color: #0369a1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  /* Restore rich-text typography & bullet lists (overriding style.css global ul reset) */
  .sigd-rich p {
    margin: 0 0 13px;
    font-size: 15px;
    line-height: 1.72;
    color: #334155;
  }
  .sigd-rich p:last-child { margin-bottom: 0; }
  .sigd-rich ul {
    list-style: disc outside !important;
    margin: 10px 0 4px 22px !important;
    padding: 0 !important;
  }
  .sigd-rich ol {
    list-style: decimal outside !important;
    margin: 10px 0 4px 22px !important;
    padding: 0 !important;
  }
  .sigd-rich li {
    list-style-type: inherit !important;
    margin-bottom: 9px;
    font-size: 15px;
    line-height: 1.65;
    color: #334155;
    padding-left: 4px;
  }
  .sigd-rich li:last-child { margin-bottom: 0; }
  .sigd-rich a {
    color: #0369a1;
    font-weight: 600;
    text-decoration: underline;
  }

  /* Leadership cards inside rich Leadership block */
  .sig-leader-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #0284c7;
    border-radius: 12px;
    padding: 18px 20px;
    margin-top: 14px;
  }
  .sig-leader-card:first-child { margin-top: 0; }
  .sig-leader-role {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #0369a1;
    margin-bottom: 4px;
  }
  .sig-leader-card h4 {
    margin: 0 0 8px;
    font-size: 17.5px;
    font-weight: 800;
    color: #0f172a;
  }
  .sig-leader-meta {
    margin-bottom: 8px;
  }
  .sig-mem-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    background: #e0f2fe;
    color: #075985;
    border: 1px solid #bae6fd;
  }
  .sig-mem-badge--pending {
    background: #fef08a;
    color: #854d0e;
    border: 1px solid #facc15;
  }
  .sig-leader-affil {
    font-weight: 600;
    color: #1e293b !important;
    font-size: 14px !important;
    margin-bottom: 8px !important;
  }

  /* Contact items */
  .sig-contact-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 12px;
    font-size: 14.5px;
    line-height: 1.65;
    color: #334155;
  }
  .sig-contact-item:last-child { margin-bottom: 0; }
  .sig-contact-item strong { color: #0f172a; }

  /* Pending yellow notice */
  .sigd-pending-banner {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: #fef9c3;
    border: 1px solid #facc15;
    color: #854d0e;
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1.5;
  }

  /* Sidebar */
  .sigd-side {
    display: flex;
    flex-direction: column;
    gap: 20px;
    position: sticky;
    top: 24px;
  }
  .sigd-side-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
  }
  .sigd-side-card h3 {
    margin: 0 0 12px;
    font-size: 15px;
    font-weight: 800;
    color: #0b2247;
    padding-bottom: 10px;
    border-bottom: 1px solid #eef2f6;
  }
  .sigd-nav-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .sigd-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    transition: all 0.15s ease;
    line-height: 1.35;
  }
  .sigd-nav-link:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0369a1;
  }
  .sigd-nav-link.is-current {
    background: #0c4c81;
    border-color: #0c4c81;
    color: #ffffff;
  }
  .sigd-cta-card {
    background: linear-gradient(135deg, #0b2247 0%, #0c4c81 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 22px;
  }
  .sigd-cta-card h3 {
    margin: 0 0 8px;
    font-size: 16.5px;
    font-weight: 800;
    color: #ffffff;
  }
  .sigd-cta-card p {
    margin: 0 0 16px;
    font-size: 13.5px;
    line-height: 1.55;
    color: rgba(226, 232, 240, 0.9);
  }
  .sigd-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 10px 16px;
    border-radius: 10px;
    background: #e09f1f;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    margin-bottom: 8px;
  }
  .sigd-cta-btn:hover { background: #c98c14; color: #ffffff; }
  .sigd-cta-btn--ghost {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.25);
    margin-bottom: 0;
  }
  .sigd-cta-btn--ghost:hover { background: rgba(255, 255, 255, 0.22); }

  @media (max-width: 960px) {
    .sigd-layout { grid-template-columns: 1fr; }
    .sigd-side { position: static; }
  }
  @media (max-width: 640px) {
    .sigd-card { padding: 20px 18px; }
  }
</style>

<div class="sigd-page">
  <section class="site-hero sigd-hero">
    <div class="sigd-wrap site-hero__frame">
      <span class="sigd-status {{ $sig['is_active'] ? 'sigd-status--active' : 'sigd-status--dev' }} site-hero__badge">
        {{ $sig['is_active'] ? '● Established Special Interest Group' : '● Theme Under Development' }}
      </span>
      <h1>{{ $sig['full_title'] }}</h1>
      @if(!empty($sig['summary']))
        <p class="sigd-hero-sub">{{ $sig['summary'] }}</p>
      @endif
    </div>
  </section>

  @include('partials.breadcrumb', [
      'items' => [
          ['label' => 'Special Interest Groups', 'url' => route('sigs')],
          ['label' => $sig['title']],
      ],
      'badge' => $sig['is_active'] ? 'Established SIG' : 'Theme Under Development',
      'badgeIcon' => '🌐',
  ])

  <div class="sigd-wrap">
    <div class="sigd-layout">
      <div class="sigd-main">
        @if(!empty($sig['pending_note']) && $sig['is_active'])
          <div class="sigd-pending-banner">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:2px;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div><strong>Note:</strong> {{ $sig['pending_note'] }}</div>
          </div>
        @endif

        @if(!$sig['is_active'] && trim(strip_tags($sig['purpose'])) === '')
          <section class="sigd-card">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </span>
              <span>SIG Invitation &amp; Content In Progress</span>
            </h2>
            <div class="sigd-rich">
              <p>This Special Interest Group theme is currently under development. Detailed purpose, activities, membership guidance, and convenor contact details will be published here as soon as the official SIG invitation is finalised.</p>
              <p>In the meantime, please explore our <a href="{{ route('sigs') }}">currently established Special Interest Groups</a> or learn more about the <a href="{{ route('about.sigs') }}">purpose and guiding principles of IASSW SIGs</a>.</p>
            </div>
          </section>
        @else
          @if(trim(strip_tags($sig['purpose'])) !== '')
          <section class="sigd-card" id="purpose">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
              </span>
              <span>Purpose</span>
            </h2>
            <div class="sigd-rich">{!! $sig['purpose'] !!}</div>
          </section>
          @endif

          @if(trim(strip_tags($sig['activities'])) !== '')
          <section class="sigd-card" id="activities">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              </span>
              <span>Activities</span>
            </h2>
            <div class="sigd-rich">{!! $sig['activities'] !!}</div>
          </section>
          @endif

          @if(trim(strip_tags($sig['membership'])) !== '')
          <section class="sigd-card" id="membership">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              </span>
              <span>Membership</span>
            </h2>
            <div class="sigd-rich">{!! $sig['membership'] !!}</div>
          </section>
          @endif

          @if(trim(strip_tags($sig['leadership'])) !== '')
          <section class="sigd-card" id="leadership">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
              </span>
              <span>Leadership</span>
            </h2>
            <div class="sigd-rich">{!! $sig['leadership'] !!}</div>
          </section>
          @endif

          @if(trim(strip_tags($sig['contact'])) !== '')
          <section class="sigd-card" id="contact">
            <h2 class="sigd-sec-title">
              <span class="sigd-sec-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              </span>
              <span>Contact</span>
            </h2>
            <div class="sigd-rich">{!! $sig['contact'] !!}</div>
          </section>
          @endif
        @endif
      </div>

      <!-- Sticky Right Sidebar -->
      <aside class="sigd-side">
        <div class="sigd-side-card">
          <h3>Current Special Interest Groups</h3>
          <div class="sigd-nav-list">
            @foreach($activeSigs as $item)
              <a href="{{ $item['url'] }}" class="sigd-nav-link {{ $item['slug'] === $sig['slug'] ? 'is-current' : '' }}">
                <span>{{ $item['title'] }}</span>
                <span>&rarr;</span>
              </a>
            @endforeach
          </div>
        </div>

        <div class="sigd-cta-card">
          <h3>Participate &amp; Join IASSW</h3>
          <p>IASSW membership is not required to participate in a SIG. Non-members are invited to join IASSW to participate in decision-making and leadership.</p>
          <a href="{{ route('members.join') }}" class="sigd-cta-btn">Become an IASSW Member &rarr;</a>
          <a href="{{ route('about.sigs') }}" class="sigd-cta-btn sigd-cta-btn--ghost">About Special Interest Groups</a>
        </div>
      </aside>
    </div>
  </div>
</div>
@endsection
