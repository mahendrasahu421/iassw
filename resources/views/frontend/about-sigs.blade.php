@extends('layouts.master')
@section('title', 'Special Interest Groups – About IASSW AIETS')
@section('meta_description', 'IASSW Special Interest Groups (SIGs) are member-driven, thematic platforms promoting dialogue, innovation, knowledge exchange and collaborative learning in social work.')

@section('content')
<style>
  .asig-page, .asig-page * { box-sizing: border-box; }
  .asig-page {
    background: #f4f7fb;
    color: #0f172a;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  }

  /* ================= HERO ================= */
  .asig-hero {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(ellipse 60% 80% at 88% 20%, rgba(56, 189, 248, 0.24) 0%, transparent 60%),
      radial-gradient(ellipse 45% 65% at 10% 90%, rgba(244, 167, 36, 0.16) 0%, transparent 55%),
      linear-gradient(125deg, #061a47 0%, #0b3a6f 52%, #0c588d 100%);
    color: #ffffff;
    padding: 64px 0 60px;
  }
  .asig-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 26px 26px;
    mask-image: linear-gradient(to bottom, rgba(0,0,0,0.45), transparent);
    pointer-events: none;
  }
  .asig-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 4px;
    background: linear-gradient(90deg, #0284c7 0%, #f4a724 50%, #38bdf8 100%);
  }
  .asig-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
    position: relative;
    z-index: 1;
  }
  .asig-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(280px, 0.78fr);
    gap: 44px;
    align-items: center;
  }
  .asig-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #e0f2fe;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    margin-bottom: 16px;
    backdrop-filter: blur(6px);
  }
  .asig-pill-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #f4a724;
    box-shadow: 0 0 0 3px rgba(244, 167, 36, 0.26);
  }
  .asig-hero h1 {
    margin: 0 0 14px;
    font-size: clamp(30px, 3.8vw, 46px);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.14;
    letter-spacing: -0.02em;
  }
  .asig-hero-lead {
    margin: 0 0 26px;
    font-size: 16.5px;
    line-height: 1.65;
    color: rgba(241, 245, 249, 0.92);
    max-width: 640px;
  }
  .asig-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }
  .asig-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
  }
  .asig-btn--gold {
    background: #f4a724;
    color: #061a47;
    box-shadow: 0 10px 24px rgba(244, 167, 36, 0.28);
  }
  .asig-btn--gold:hover {
    background: #e09612;
    color: #061a47;
    transform: translateY(-2px);
    box-shadow: 0 14px 28px rgba(244, 167, 36, 0.35);
  }
  .asig-btn--glass {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.32);
    color: #ffffff;
    backdrop-filter: blur(6px);
  }
  .asig-btn--glass:hover {
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
    transform: translateY(-2px);
  }

  /* Hero Right Stats Panel */
  .asig-hero-panel {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 20px;
    padding: 24px;
    backdrop-filter: blur(12px);
    box-shadow: 0 24px 48px rgba(3, 12, 33, 0.28);
  }
  .asig-hero-panel-head {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #bae6fd;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .asig-hero-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
  }
  .asig-stat-box {
    background: rgba(6, 26, 71, 0.42);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 14px;
    padding: 15px 14px;
  }
  .asig-stat-num {
    font-size: 26px;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 4px;
  }
  .asig-stat-num--gold { color: #fcd34d; }
  .asig-stat-lbl {
    font-size: 12px;
    color: rgba(226, 232, 240, 0.85);
    font-weight: 500;
    line-height: 1.3;
  }

  /* ================= OVERVIEW SECTION ================= */
  .asig-sec {
    padding: 64px 0;
  }
  .asig-sec--white {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
  }
  .asig-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #0284c7;
    background: #e0f2fe;
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 12px;
  }
  .asig-overview-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.38fr) minmax(300px, 0.86fr);
    gap: 32px;
    align-items: start;
  }
  .asig-purpose-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
  }
  .asig-purpose-accent {
    height: 5px;
    background: linear-gradient(90deg, #061a47 0%, #0c4c81 55%, #0284c7 100%);
  }
  .asig-purpose-inner {
    padding: 36px 38px 38px;
  }
  .asig-purpose-inner h2 {
    margin: 0 0 20px;
    font-size: clamp(24px, 2.4vw, 30px);
    font-weight: 800;
    color: #0b2247;
    line-height: 1.24;
    letter-spacing: -0.015em;
  }
  .asig-rich p {
    margin: 0 0 16px;
    font-size: 15.5px;
    line-height: 1.78;
    color: #334155;
  }
  .asig-rich p:first-child {
    font-size: 16.5px;
    color: #1e293b;
    font-weight: 500;
  }
  .asig-rich p:last-child { margin-bottom: 0; }
  .asig-rich ul, .asig-rich ol {
    margin: 12px 0 16px 22px;
    padding: 0;
  }
  .asig-rich ul { list-style: disc outside !important; }
  .asig-rich ol { list-style: decimal outside !important; }
  .asig-rich li {
    list-style-type: inherit !important;
    margin-bottom: 8px;
    font-size: 15px;
    line-height: 1.65;
    color: #334155;
  }
  .asig-rich a {
    color: #0369a1;
    font-weight: 600;
    text-decoration: underline;
  }

  /* Values Column */
  .asig-values-stack {
    display: flex;
    flex-direction: column;
    gap: 14px;
  }
  .asig-values-heading {
    margin: 0 0 4px;
    font-size: 14px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #475569;
    padding-left: 2px;
  }
  .asig-val-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.035);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }
  .asig-val-card:hover {
    transform: translateY(-2px);
    border-color: #bae6fd;
    box-shadow: 0 10px 24px rgba(12, 76, 129, 0.09);
  }
  .asig-val-ico {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .asig-val-ico--blue { background: #e0f2fe; color: #0284c7; }
  .asig-val-ico--teal { background: #ccfbf1; color: #0f766e; }
  .asig-val-ico--amber { background: #fef3c7; color: #b45309; }
  .asig-val-ico--indigo { background: #e0e7ff; color: #4338ca; }
  .asig-val-text strong {
    display: block;
    font-size: 15px;
    font-weight: 700;
    color: #0b2247;
    margin-bottom: 4px;
    line-height: 1.3;
  }
  .asig-val-text span {
    display: block;
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.5;
  }

  /* ================= CURRENT SIGs GRID ================= */
  .asig-sec-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 34px;
  }
  .asig-sec-head h2 {
    margin: 0 0 8px;
    font-size: clamp(24px, 2.8vw, 34px);
    font-weight: 800;
    color: #0b2247;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }
  .asig-sec-head p {
    margin: 0;
    font-size: 15.5px;
    color: #475569;
    max-width: 720px;
    line-height: 1.6;
  }
  .asig-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 999px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #0c4c81;
    font-size: 13px;
    font-weight: 800;
    white-space: nowrap;
  }
  .asig-count-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #16a34a;
  }

  .asig-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
  }
  .asig-sig-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.045);
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    text-decoration: none;
    color: inherit;
    height: 100%;
  }
  .asig-sig-card:hover {
    transform: translateY(-5px);
    border-color: #7dd3fc;
    box-shadow: 0 18px 36px rgba(12, 76, 129, 0.12);
    color: inherit;
  }
  .asig-sig-stripe {
    height: 5px;
    background: linear-gradient(90deg, #0b2247, #0284c7);
  }
  .asig-sig-card:nth-child(2) .asig-sig-stripe { background: linear-gradient(90deg, #0284c7, #06b6d4); }
  .asig-sig-card:nth-child(3) .asig-sig-stripe { background: linear-gradient(90deg, #0f766e, #14b8a6); }
  .asig-sig-card:nth-child(4) .asig-sig-stripe { background: linear-gradient(90deg, #4338ca, #6366f1); }
  .asig-sig-card:nth-child(5) .asig-sig-stripe { background: linear-gradient(90deg, #b45309, #f4a724); }
  .asig-sig-card:nth-child(6) .asig-sig-stripe { background: linear-gradient(90deg, #15803d, #22c55e); }

  .asig-sig-body {
    padding: 24px 24px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }
  .asig-sig-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
  }
  .asig-sig-ico {
    width: 46px;
    height: 46px;
    border-radius: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #0c4c81;
    border: 1px solid #dbeafe;
  }
  .asig-sig-card:nth-child(2) .asig-sig-ico { background: #ecfeff; color: #0e7490; border-color: #cffafe; }
  .asig-sig-card:nth-child(3) .asig-sig-ico { background: #f0fdfa; color: #0f766e; border-color: #ccfbf1; }
  .asig-sig-card:nth-child(4) .asig-sig-ico { background: #eef2ff; color: #4338ca; border-color: #e0e7ff; }
  .asig-sig-card:nth-child(5) .asig-sig-ico { background: #fffbeb; color: #b45309; border-color: #fde68a; }
  .asig-sig-card:nth-child(6) .asig-sig-ico { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }

  .asig-sig-pills {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
  }
  .asig-sig-num {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.06em;
    color: #94a3b8;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
  }
  .asig-sig-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    background: #ecfdf5;
    color: #15803d;
    border: 1px solid #bbf7d0;
  }
  .asig-sig-card h3 {
    margin: 0 0 10px;
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.32;
    transition: color 0.16s ease;
  }
  .asig-sig-card:hover h3 { color: #0c4c81; }
  .asig-sig-desc {
    margin: 0 0 14px;
    font-size: 14px;
    color: #475569;
    line-height: 1.62;
    flex: 1;
  }
  .asig-pending-note {
    display: inline-flex;
    align-items: flex-start;
    gap: 6px;
    background: #fef9c3;
    border: 1px solid #fde047;
    color: #854d0e;
    border-radius: 9px;
    padding: 7px 10px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
    margin-top: 2px;
  }
  .asig-sig-foot {
    padding: 14px 24px 20px;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13.5px;
    font-weight: 700;
    color: #0c4c81;
    background: #fafcff;
    transition: background 0.18s ease, color 0.18s ease;
  }
  .asig-sig-card:hover .asig-sig-foot {
    background: #0c4c81;
    color: #ffffff;
  }
  .asig-sig-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #e0f2fe;
    color: #0c4c81;
    font-size: 14px;
    transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
  }
  .asig-sig-card:hover .asig-sig-arrow {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    transform: translateX(3px);
  }

  /* ================= PARTICIPATION PILLARS STRIP ================= */
  .asig-pillars {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-top: 40px;
  }
  .asig-pillar {
    background: linear-gradient(135deg, #061a47 0%, #0c4c81 100%);
    color: #ffffff;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: 0 10px 26px rgba(6, 26, 71, 0.16);
  }
  .asig-pillar-ico {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    background: rgba(244, 167, 36, 0.2);
    border: 1px solid rgba(244, 167, 36, 0.4);
    color: #fcd34d;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .asig-pillar h4 {
    margin: 0 0 5px;
    font-size: 15.5px;
    font-weight: 700;
    color: #ffffff;
  }
  .asig-pillar p {
    margin: 0;
    font-size: 13.5px;
    color: rgba(226, 232, 240, 0.88);
    line-height: 1.5;
  }

  @media (max-width: 1024px) {
    .asig-hero-grid { grid-template-columns: 1fr; gap: 30px; }
    .asig-overview-grid { grid-template-columns: 1fr; }
    .asig-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .asig-pillars { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .asig-hero { padding: 46px 0 44px; }
    .asig-sec { padding: 44px 0; }
    .asig-purpose-inner { padding: 24px 20px; }
    .asig-grid { grid-template-columns: 1fr; }
    .asig-hero-stats { grid-template-columns: 1fr 1fr; }
  }
</style>

<div class="asig-page">
  {{-- ================= 1. HERO SECTION ================= --}}
  <section class="site-hero asig-hero">
    <div class="asig-wrap site-hero__frame">
      <div class="asig-hero-grid">
        <div>
          <span class="asig-pill site-hero__badge">
            <span class="asig-pill-dot" aria-hidden="true"></span>
            About Us &bull; Thematic Platforms
          </span>
          <h1>Special Interest Groups</h1>
          <p class="asig-hero-lead">
            Purpose, scope, core values, and leadership principles of IASSW’s member-driven Special Interest Groups (SIGs) connecting educators, researchers, practitioners, and students across regions.
          </p>
          <div class="asig-hero-actions site-hero__actions">
            <a href="#current-sigs" class="asig-btn asig-btn--gold">Explore Current SIGs &rarr;</a>
            <a href="{{ route('sigs') }}" class="asig-btn asig-btn--glass">Full SIGs Directory</a>
          </div>
        </div>

        <aside class="asig-hero-panel" aria-label="SIGs At a Glance">
          <div class="asig-hero-panel-head">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            SIG Network At a Glance
          </div>
          <div class="asig-hero-stats">
            <div class="asig-stat-box">
              <div class="asig-stat-num asig-stat-num--gold">{{ $activeSigs->count() }}</div>
              <div class="asig-stat-lbl">Established &amp; Active SIGs</div>
            </div>
            <div class="asig-stat-box">
              <div class="asig-stat-num">5</div>
              <div class="asig-stat-lbl">Global IASSW Regions</div>
            </div>
            <div class="asig-stat-box">
              <div class="asig-stat-num">Open</div>
              <div class="asig-stat-lbl">Voluntary Participation</div>
            </div>
            <div class="asig-stat-box">
              <div class="asig-stat-num">Member</div>
              <div class="asig-stat-lbl">Led by Convenors</div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  {{-- ================= 2. BREADCRUMB STRIP ================= --}}
  @include('partials.breadcrumb', [
      'items' => [
          ['label' => 'About Us', 'url' => route('about')],
          ['label' => 'Special Interest Groups'],
      ],
      'badge' => 'Thematic Platforms',
      'badgeIcon' => '🌐',
  ])

  {{-- ================= 3. PURPOSE, SCOPE & GUIDING VALUES ================= --}}
  <section class="asig-sec">
    <div class="asig-wrap">
      <div class="asig-overview-grid">
        <article class="asig-purpose-card">
          <div class="asig-purpose-accent"></div>
          <div class="asig-purpose-inner">
            <span class="asig-kicker">Overview &amp; Mandate</span>
            <h2>{{ $sigSettings['sig_about_heading'] ?? 'Purpose, Scope & Guiding Principles' }}</h2>
            <div class="asig-rich">
              {!! $sigSettings['sig_about_body'] ?? '' !!}
            </div>
          </div>
        </article>

        <div class="asig-values-stack">
          <div class="asig-values-heading">Core Guiding Values</div>

          <div class="asig-val-card">
            <span class="asig-val-ico asig-val-ico--blue" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/></svg>
            </span>
            <div class="asig-val-text">
              <strong>Social Justice &amp; Human Rights</strong>
              <span>Advancing equitable global social work education, research, and practice.</span>
            </div>
          </div>

          <div class="asig-val-card">
            <span class="asig-val-ico asig-val-ico--teal" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <div class="asig-val-text">
              <strong>Inclusion &amp; Diversity</strong>
              <span>Welcoming diverse regional, cultural, and interdisciplinary perspectives.</span>
            </div>
          </div>

          <div class="asig-val-card">
            <span class="asig-val-ico asig-val-ico--amber" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
            </span>
            <div class="asig-val-text">
              <strong>Sustainability</strong>
              <span>Supporting responsive engagement with UN and global development agendas.</span>
            </div>
          </div>

          <div class="asig-val-card">
            <span class="asig-val-ico asig-val-ico--indigo" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <div class="asig-val-text">
              <strong>Respectful Collaboration</strong>
              <span>Voluntary participation led by IASSW member Convenors and Co-Convenors.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 4. CURRENT SPECIAL INTEREST GROUPS ================= --}}
  <section class="asig-sec asig-sec--white" id="current-sigs">
    <div class="asig-wrap">
      <div class="asig-sec-head">
        <div>
          <span class="asig-kicker">Established &amp; Active</span>
          <h2>Current Special Interest Groups</h2>
          <p>{{ $sigSettings['sig_about_list_intro'] ?? 'The following SIGs are currently being established, and invitations to participate have been issued:' }}</p>
        </div>
        <span class="asig-count-badge">
          <span class="asig-count-dot" aria-hidden="true"></span>
          {{ $activeSigs->count() }} Active SIGs
        </span>
      </div>

      <div class="asig-grid">
        @foreach($activeSigs as $idx => $sig)
          <a href="{{ $sig['url'] }}" class="asig-sig-card">
            <div class="asig-sig-stripe"></div>
            <div class="asig-sig-body">
              <div class="asig-sig-meta">
                <span class="asig-sig-ico" aria-hidden="true">
                  @switch($idx % 6)
                    @case(0)
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                      @break
                    @case(1)
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
                      @break
                    @case(2)
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                      @break
                    @case(3)
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                      @break
                    @case(4)
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                      @break
                    @default
                      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                  @endswitch
                </span>
                <div class="asig-sig-pills">
                  <span class="asig-sig-num">SIG {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                  <span class="asig-sig-status">● Active</span>
                </div>
              </div>

              <h3>{{ $sig['title'] }}</h3>

              @if(!empty($sig['summary']))
                <p class="asig-sig-desc">{{ $sig['summary'] }}</p>
              @else
                <p class="asig-sig-desc">{{ \Illuminate\Support\Str::limit(strip_tags($sig['purpose'] ?? ''), 155) }}</p>
              @endif

              @if(!empty($sig['pending_note']))
                <div class="asig-pending-note">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:2px;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                  <span>{{ $sig['pending_note'] }}</span>
                </div>
              @endif
            </div>

            <div class="asig-sig-foot">
              <span>Explore Purpose &amp; Leadership</span>
              <span class="asig-sig-arrow" aria-hidden="true">&rarr;</span>
            </div>
          </a>
        @endforeach
      </div>

      {{-- Compact Participation Pillars --}}
      <div class="asig-pillars">
        <div class="asig-pillar">
          <span class="asig-pillar-ico" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
          </span>
          <div>
            <h4>Open Participation</h4>
            <p>IASSW membership is not required to participate; non-members with relevant interests are warmly welcomed.</p>
          </div>
        </div>
        <div class="asig-pillar">
          <span class="asig-pillar-ico" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
          </span>
          <div>
            <h4>Member-Led Governance</h4>
            <p>Each SIG is led by a Convenor or Co-Convenors who are active IASSW members supporting collaboration.</p>
          </div>
        </div>
        <div class="asig-pillar">
          <span class="asig-pillar-ico" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
          </span>
          <div>
            <h4>Global–Local Impact</h4>
            <p>Contributing research, dialogue, events, and policy perspectives to global social work education.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 5. BOTTOM CTA BAND ================= --}}
  @include('partials.band', [
    'small' => 'Special Interest Groups Hub',
    'h'     => 'Explore Full SIG Details & Convenor Contacts',
    'p'     => 'View each SIG’s purpose, activities, membership guidance, leadership and contact information in the SIGs directory.',
    'btns'  => [
      ['Visit Special Interest Groups Directory →', route('sigs')],
      ['Become an IASSW Member →', route('members.join')],
    ],
  ])
</div>
@endsection
