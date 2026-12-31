@extends('layouts.master')
@section('title', 'Podcasts – IASSW AIETS')

@section('content')
@php
  $episodes = $episodes ?? \App\Models\Content::where('type', 'episode')->where('published', true)->orderBy('sort')->orderByDesc('published_at')->orderByDesc('id')->get();
  $totalEpisodes = $totalEpisodes ?? $episodes->count();
  $selectedTopic = $selectedTopic ?? request('topic', 'all');
  $selectedMedia = $selectedMedia ?? request('media', 'all');
  $selectedAccess = $selectedAccess ?? request('access', 'all');
  $searchQuery = $searchQuery ?? request('q', '');
  $topicCounts = $topicCounts ?? [];

  if (empty($topicCounts)) {
    $allList = \App\Models\Content::where('type', 'episode')->where('published', true)->get();
    foreach ($allList as $epItem) {
      $top = trim($epItem->data['topic'] ?? 'General');
      if ($top) {
        $topicCounts[$top] = ($topicCounts[$top] ?? 0) + 1;
      }
    }
  }

  $isAuthMember = auth()->check() && (auth()->user()->isMember() || auth()->user()->canAccessAdminPanel());
@endphp

<style>
  /* =========================================================
     IASSW Latest Podcast Episodes — Self-Contained Modern UI
     ========================================================= */
  .pod-sec, .pod-sec * {
    box-sizing: border-box;
  }
  .pod-sec {
    background: #f5f8fc;
    padding: 56px 20px 72px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: #0f172a;
  }
  .pod-wrap {
    max-width: 1180px;
    margin: 0 auto;
  }
  .pod-hidden {
    display: none !important;
  }

  /* Section Header Row */
  .pod-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 22px;
  }
  .pod-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0284c7;
    margin-bottom: 6px;
  }
  .pod-title-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
  }
  .pod-heading {
    margin: 0;
    font-size: clamp(1.65rem, 3vw, 2.05rem);
    font-weight: 800;
    color: #0b2247;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }
  .pod-count-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    background: #e0f2fe;
    color: #0369a1;
    font-size: 12px;
    font-weight: 700;
  }
  .pod-sub {
    margin: 6px 0 0;
    font-size: 14.5px;
    color: #475569;
    line-height: 1.5;
  }

  /* Media Segmented Switcher */
  .pod-media-tabs {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    padding: 5px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .pod-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #475569;
    text-decoration: none;
    transition: all 0.16s ease;
    white-space: nowrap;
  }
  .pod-tab:hover {
    background: #f1f5f9;
    color: #0b2247;
  }
  .pod-tab.active {
    background: #0c4c81;
    color: #ffffff;
    box-shadow: 0 3px 10px rgba(12, 76, 129, 0.24);
  }
  .pod-tab svg { flex-shrink: 0; }

  /* Toolbar: Access Pills + Search */
  .pod-toolbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 12px 16px;
    margin-bottom: 24px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
  }
  .pod-access-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .pod-access-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    margin-right: 4px;
  }
  .pod-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 13px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    color: #334155;
    background: #f8fafc;
    border: 1px solid #dbe2ea;
    transition: all 0.15s ease;
  }
  .pod-chip:hover {
    background: #eef4fa;
    border-color: #94a3b8;
    color: #0b2247;
  }
  .pod-chip.active {
    background: #0b2247;
    color: #ffffff;
    border-color: #0b2247;
  }
  .pod-search {
    position: relative;
    flex: 0 1 300px;
    width: 100%;
    min-width: 220px;
  }
  .pod-search input {
    width: 100%;
    padding: 9px 40px 9px 14px;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    font-size: 13.5px;
    font-family: inherit;
    color: #0f172a;
    background: #f8fafc;
    outline: none;
    transition: all 0.16s ease;
  }
  .pod-search input:focus {
    background: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
  }
  .pod-search button {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    border: none;
    background: transparent;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
  }
  .pod-search button:hover {
    background: #e2e8f0;
    color: #0b2247;
  }

  /* Active Filter Summary Strip */
  .pod-active-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 16px;
    margin-bottom: 20px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    font-size: 13px;
    color: #1e3a8a;
  }
  .pod-active-tags {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .pod-filter-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: #0c4c81;
    color: #ffffff;
    font-size: 12px;
    font-weight: 700;
  }
  .pod-reset-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 7px;
    background: #ffffff;
    border: 1px solid #fca5a5;
    color: #b91c1c;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
  }
  .pod-reset-btn:hover { background: #fef2f2; }

  /* Main 2-Column Layout */
  .pod-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 310px;
    gap: 26px;
    align-items: start;
  }

  /* Episode Feed & Cards */
  .pod-feed {
    display: flex;
    flex-direction: column;
    gap: 18px;
  }
  .pod-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 3px 14px rgba(15, 23, 42, 0.04);
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
  }
  .pod-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(12, 76, 129, 0.1);
    border-color: #93c5fd;
  }
  .pod-card.is-playing {
    border-color: #0c4c81;
    box-shadow: 0 0 0 2px rgba(12, 76, 129, 0.14), 0 12px 28px rgba(12, 76, 129, 0.1);
  }
  .pod-card-top {
    display: grid;
    grid-template-columns: 128px minmax(0, 1fr) 126px;
    gap: 20px;
    align-items: center;
  }

  /* Left Artwork Tile */
  .pod-art {
    width: 128px;
    height: 128px;
    border-radius: 13px;
    overflow: hidden;
    position: relative;
    flex-shrink: 0;
    background: #0f172a;
    box-shadow: 0 6px 16px rgba(15, 23, 42, 0.14);
  }
  .pod-art img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.25s ease;
  }
  .pod-card:hover .pod-art img {
    transform: scale(1.05);
  }
  .pod-art-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: #ffffff;
    position: relative;
  }
  .pod-art-fallback--youtube { background: linear-gradient(135deg, #991b1b 0%, #dc2626 55%, #ef4444 100%); }
  .pod-art-fallback--spotify { background: linear-gradient(135deg, #14532d 0%, #15803d 55%, #16a34a 100%); }
  .pod-art-fallback--video   { background: linear-gradient(135deg, #0c4a6e 0%, #0284c7 55%, #0ea5e9 100%); }
  .pod-art-fallback--audio   { background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #6366f1 100%); }

  .pod-ep-num {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(4px);
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 3px 7px;
    border-radius: 6px;
    text-transform: uppercase;
  }
  .pod-dur {
    position: absolute;
    right: 8px;
    bottom: 8px;
    background: rgba(15, 23, 42, 0.84);
    color: #ffffff;
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 5px;
    font-variant-numeric: tabular-nums;
  }

  /* Center Details */
  .pod-body { min-width: 0; }
  .pod-badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    margin-bottom: 8px;
  }
  .pod-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.3;
  }
  .pod-badge--featured { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
  .pod-badge--topic    { background: #e0f2fe; color: #0369a1; }
  .pod-badge--youtube  { background: #fee2e2; color: #b91c1c; }
  .pod-badge--spotify  { background: #dcfce7; color: #15803d; }
  .pod-badge--video    { background: #e0f2fe; color: #0c4a6e; }
  .pod-badge--audio    { background: #ede9fe; color: #5b21b6; }
  .pod-badge--members  { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
  .pod-badge--free     { background: #ecfdf5; color: #047857; }

  .pod-ep-title {
    margin: 0 0 6px;
    font-size: 18.5px;
    font-weight: 800;
    color: #0b2247;
    line-height: 1.32;
  }
  .pod-ep-desc {
    margin: 0 0 12px;
    font-size: 14px;
    color: #475569;
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .pod-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 14px;
    font-size: 12.5px;
    color: #64748b;
  }
  .pod-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  .pod-meta-item strong {
    color: #1e293b;
    font-weight: 700;
  }

  /* Right Action Column */
  .pod-action {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding-left: 14px;
    border-left: 1px solid #f1f5f9;
    text-align: center;
  }
  .pod-play-btn {
    width: 54px;
    height: 54px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #0c4c81 0%, #0284c7 100%);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(12, 76, 129, 0.28);
    transition: transform 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
  }
  .pod-play-btn:hover {
    transform: scale(1.07);
    box-shadow: 0 8px 22px rgba(12, 76, 129, 0.36);
  }
  .pod-play-btn.playing {
    background: linear-gradient(135deg, #be123c 0%, #e11d48 100%);
    box-shadow: 0 6px 16px rgba(225, 29, 72, 0.3);
  }
  .pod-play-btn--locked {
    background: #f1f5f9;
    color: #64748b;
    border: 1.5px solid #cbd5e1;
    box-shadow: none;
  }
  .pod-play-btn--locked:hover {
    background: #fef3c7;
    color: #92400e;
    border-color: #f59e0b;
    box-shadow: none;
  }
  .pod-action-lbl {
    font-size: 12px;
    font-weight: 700;
    color: #0c4c81;
    cursor: pointer;
    text-decoration: none;
    white-space: nowrap;
  }
  .pod-unlock-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 8px;
    background: #e09f1f;
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.16s;
  }
  .pod-unlock-btn:hover {
    background: #c48712;
    color: #ffffff;
  }

  /* Locked Member Notice Banner (Full Card Width) */
  .pod-lock-strip {
    margin-top: 14px;
    padding: 11px 14px;
    border-radius: 10px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-left: 4px solid #d97706;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 13px;
    color: #92400e;
  }

  /* Full-Width Expandable Inline Media Player Drawer */
  .pod-player-drawer {
    margin-top: 16px;
    padding: 14px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1px solid #cbd5e1;
  }
  .pod-player-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 12.5px;
    font-weight: 700;
    color: #0b2247;
  }
  .pod-player-close {
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #475569;
    font-size: 11.5px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
  }
  .pod-player-close:hover { background: #fee2e2; color: #b91c1c; border-color: #fca5a5; }
  .pod-video-16x9 {
    position: relative;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
    border-radius: 10px;
    background: #000000;
  }
  .pod-video-16x9 iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
  }

  /* Sidebar Cards */
  .pod-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .pod-side-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
  }
  .pod-side-card h4 {
    margin: 0 0 14px;
    font-size: 15.5px;
    font-weight: 800;
    color: #0b2247;
    padding-bottom: 10px;
    border-bottom: 1px solid #eef2f6;
  }
  .pod-topic-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .pod-topic-list a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 11px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 600;
    color: #334155;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .pod-topic-list a:hover {
    background: #f1f5f9;
    color: #0c4c81;
  }
  .pod-topic-list li.active a {
    background: #eff6ff;
    color: #0c4c81;
    font-weight: 700;
  }
  .pod-topic-cnt {
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    background: #e2e8f0;
    color: #475569;
  }
  .pod-topic-list li.active .pod-topic-cnt {
    background: #0c4c81;
    color: #ffffff;
  }

  .pod-tag-cloud {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .pod-tag-pill {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.15s ease;
  }
  .pod-tag-pill:hover, .pod-tag-pill.active {
    background: #0c4c81;
    color: #ffffff;
    border-color: #0c4c81;
  }

  .pod-member-card {
    background: linear-gradient(140deg, #0b2247 0%, #0c4c81 65%, #0284c7 100%);
    color: #ffffff;
    border: none;
  }
  .pod-member-card h4 {
    color: #ffffff;
    border-bottom-color: rgba(255, 255, 255, 0.18);
  }
  .pod-member-card p {
    margin: 0 0 16px;
    font-size: 13.5px;
    line-height: 1.55;
    color: rgba(226, 232, 240, 0.92);
  }
  .pod-member-cta {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    padding: 10px 14px;
    border-radius: 9px;
    background: #e09f1f;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: background 0.16s;
  }
  .pod-member-cta:hover { background: #c48712; color: #ffffff; }
  .pod-member-cta--ghost {
    margin-top: 8px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
  }
  .pod-member-cta--ghost:hover { background: rgba(255, 255, 255, 0.24); }

  /* Empty State */
  .pod-empty {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 48px 24px;
    text-align: center;
  }
  .pod-empty h4 { margin: 12px 0 6px; font-size: 18px; font-weight: 800; color: #0b2247; }
  .pod-empty p { margin: 0 auto 18px; max-width: 440px; font-size: 14px; color: #64748b; }
  .pod-empty a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 9px;
    background: #0c4c81;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
  }

  @media (max-width: 980px) {
    .pod-layout { grid-template-columns: 1fr; }
  }
  @media (max-width: 700px) {
    .pod-card-top {
      grid-template-columns: 1fr;
      gap: 14px;
    }
    .pod-art {
      width: 100%;
      height: 170px;
    }
    .pod-action {
      flex-direction: row;
      justify-content: flex-start;
      padding-left: 0;
      padding-top: 12px;
      border-left: none;
      border-top: 1px solid #f1f5f9;
    }
  }
</style>

@include('partials.hero', [
  'cls' => 'phero--light',
  'img' => 'hero-podcasts.svg',
  'h1' => 'Podcasts',
  'p' => 'Listen to conversations, insights and perspectives from social work educators, researchers, practitioners and leaders around the world.',
  'btns' => [['Latest Episodes', '#episodes'], ['Explore All Podcasts', '#episodes']]
])

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Resources', 'url' => url('/resources')],
        ['label' => 'Podcasts'],
    ],
    'badge' => 'Audio Library',
    'badgeIcon' => '🎙️',
])

<section class="wrap" style="position: relative; z-index: 10;">
  <div class="pstats">
    <div class="pstats__item">
      <svg class="pstats__icon" viewBox="0 0 40 32" width="38" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="20" cy="8" r="4.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M12 26 C12 20.5 15.5 17 20 17 C24.5 17 28 20.5 28 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="9.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M3 26 C3 22.5 5.5 19.5 9 19" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="30.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M31 19 C34.5 19.5 37 22.5 37 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
      </svg>
      <h3 class="pstats__title">{{ $totalEpisodes }}+</h3>
      <p class="pstats__desc">Podcast Episodes<br>Across diverse themes</p>
    </div>

    <div class="pstats__item">
      <svg class="pstats__icon" viewBox="0 0 40 32" width="38" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="20" cy="8" r="4.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M12 26 C12 20.5 15.5 17 20 17 C24.5 17 28 20.5 28 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="9.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M3 26 C3 22.5 5.5 19.5 9 19" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="30.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M31 19 C34.5 19.5 37 22.5 37 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
      </svg>
      <h3 class="pstats__title">Global Voices</h3>
      <p class="pstats__desc">Insights from educators,<br>researchers and leaders worldwide</p>
    </div>

    <div class="pstats__item">
      <svg class="pstats__icon" viewBox="0 0 40 32" width="38" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="20" cy="8" r="4.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M12 26 C12 20.5 15.5 17 20 17 C24.5 17 28 20.5 28 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="9.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M3 26 C3 22.5 5.5 19.5 9 19" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="30.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M31 19 C34.5 19.5 37 22.5 37 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
      </svg>
      <h3 class="pstats__title">Listen Anytime</h3>
      <p class="pstats__desc">Stream on the go and<br>stay informed with IASSW podcast series</p>
    </div>

    <div class="pstats__item">
      <svg class="pstats__icon" viewBox="0 0 40 32" width="38" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="20" cy="8" r="4.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M12 26 C12 20.5 15.5 17 20 17 C24.5 17 28 20.5 28 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="9.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M3 26 C3 22.5 5.5 19.5 9 19" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
        <circle cx="30.5" cy="11.5" r="3.5" stroke="#e59b00" stroke-width="2" fill="none" />
        <path d="M31 19 C34.5 19.5 37 22.5 37 26" stroke="#e59b00" stroke-width="2" stroke-linecap="round" fill="none" />
      </svg>
      <h3 class="pstats__title">Knowledge for Impact</h3>
      <p class="pstats__desc">Strengthening education,<br>research and practice through shared knowledge</p>
    </div>
  </div>
</section>

{{-- =========================================================
     UPGRADED LATEST PODCAST EPISODES SECTION
     ========================================================= --}}
<section class="pod-sec" id="episodes">
  <div class="pod-wrap">

    {{-- Section Title + Segmented Media Filter --}}
    <div class="pod-header">
      <div>
        <div class="pod-kicker">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
          <span>IASSW Audio &amp; Video Series</span>
        </div>
        <div class="pod-title-row">
          <h2 class="pod-heading">Latest Podcast Episodes</h2>
          <span class="pod-count-pill">{{ $episodes->count() }} {{ \Illuminate\Support\Str::plural('Episode', $episodes->count()) }}</span>
        </div>
        <p class="pod-sub">Explore discussions, academic insights, and interviews on global social work education.</p>
      </div>

      <div class="pod-media-tabs" role="tablist" aria-label="Filter by Media Type">
        <a href="{{ url('/podcasts?topic=' . urlencode($selectedTopic) . '&access=' . $selectedAccess) }}#episodes"
           class="pod-tab {{ $selectedMedia === 'all' ? 'active' : '' }}">
          All Media
        </a>
        <a href="{{ url('/podcasts?media=YouTube&topic=' . urlencode($selectedTopic) . '&access=' . $selectedAccess) }}#episodes"
           class="pod-tab {{ strcasecmp($selectedMedia, 'YouTube') === 0 ? 'active' : '' }}">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" style="color:{{ strcasecmp($selectedMedia, 'YouTube') === 0 ? '#fff' : '#dc2626' }};"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
          <span>YouTube</span>
        </a>
        <a href="{{ url('/podcasts?media=Spotify&topic=' . urlencode($selectedTopic) . '&access=' . $selectedAccess) }}#episodes"
           class="pod-tab {{ strcasecmp($selectedMedia, 'Spotify') === 0 ? 'active' : '' }}">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" style="color:{{ strcasecmp($selectedMedia, 'Spotify') === 0 ? '#fff' : '#16a34a' }};"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm4.6 14.4a.75.75 0 0 1-1 .25c-2.8-1.7-6.3-2.1-10.4-1.15a.75.75 0 0 1-.35-1.46c4.5-1.05 8.4-.6 11.5 1.3a.75.75 0 0 1 .25 1.06zm1.2-2.7a.9.9 0 0 1-1.25.3c-3.2-1.95-8.1-2.5-11.9-1.36a.9.9 0 1 1-.52-1.73c4.35-1.3 9.75-.68 13.4 1.56a.9.9 0 0 1 .27 1.23zm.1-2.8C14.1 8.65 7.8 8.45 4.1 9.55a1.1 1.1 0 1 1-.63-2.1c4.25-1.3 11.2-1.05 15.6 1.55a1.1 1.1 0 0 1-1.17 1.9z"/></svg>
          <span>Spotify</span>
        </a>
        <a href="{{ url('/podcasts?media=Audio&topic=' . urlencode($selectedTopic) . '&access=' . $selectedAccess) }}#episodes"
           class="pod-tab {{ strcasecmp($selectedMedia, 'Audio') === 0 ? 'active' : '' }}">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          <span>Audio</span>
        </a>
      </div>
    </div>

    {{-- Toolbar: Access Filter & Search --}}
    <div class="pod-toolbar">
      <div class="pod-access-group">
        <span class="pod-access-label">Access:</span>
        <a href="{{ url('/podcasts?access=all&topic=' . urlencode($selectedTopic) . '&media=' . $selectedMedia) }}#episodes"
           class="pod-chip {{ $selectedAccess === 'all' ? 'active' : '' }}">
          All Episodes
        </a>
        <a href="{{ url('/podcasts?access=free&topic=' . urlencode($selectedTopic) . '&media=' . $selectedMedia) }}#episodes"
           class="pod-chip {{ $selectedAccess === 'free' ? 'active' : '' }}">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>
          <span>Free (Public)</span>
        </a>
        <a href="{{ url('/podcasts?access=members&topic=' . urlencode($selectedTopic) . '&media=' . $selectedMedia) }}#episodes"
           class="pod-chip {{ $selectedAccess === 'members' ? 'active' : '' }}">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span>Members Only</span>
        </a>
      </div>

      <form method="GET" action="{{ url('/podcasts') }}#episodes" class="pod-search">
        @if($selectedTopic !== 'all') <input type="hidden" name="topic" value="{{ $selectedTopic }}"> @endif
        @if($selectedMedia !== 'all') <input type="hidden" name="media" value="{{ $selectedMedia }}"> @endif
        @if($selectedAccess !== 'all') <input type="hidden" name="access" value="{{ $selectedAccess }}"> @endif
        <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Search episodes, hosts, or topics...">
        <button type="submit" aria-label="Search episodes">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
      </form>
    </div>

    {{-- Active Filters Reset Strip --}}
    @if($selectedTopic !== 'all' || $selectedMedia !== 'all' || $selectedAccess !== 'all' || !empty($searchQuery))
      <div class="pod-active-bar">
        <div class="pod-active-tags">
          <strong>Active Filters:</strong>
          @if($selectedTopic !== 'all') <span class="pod-filter-badge">{{ $selectedTopic }}</span> @endif
          @if($selectedMedia !== 'all') <span class="pod-filter-badge">{{ $selectedMedia }}</span> @endif
          @if($selectedAccess !== 'all') <span class="pod-filter-badge">{{ $selectedAccess === 'members' ? 'Members Only' : 'Free (Public)' }}</span> @endif
          @if(!empty($searchQuery)) <span class="pod-filter-badge">"{{ $searchQuery }}"</span> @endif
        </div>
        <a href="{{ url('/podcasts') }}#episodes" class="pod-reset-btn">
          <span>&times;</span> Reset Filters
        </a>
      </div>
    @endif

    {{-- Main 2-Column Content Grid --}}
    <div class="pod-layout">
      {{-- Left: Episode Feed --}}
      <div class="pod-feed">
        @forelse($episodes as $ep)
          @php
            $epData = $ep->data ?? [];
            $epId = $ep->id;
            $title = $epData['title'] ?? 'Untitled Episode';
            $text = $epData['text'] ?? '';
            $host = $epData['host'] ?? '';
            $date = $epData['date'] ?? '';
            $topic = $epData['topic'] ?? 'General';
            $featured = !empty($epData['featured']);
            $mediaType = $epData['media_type'] ?? 'Audio';
            $mediaUrl = $epData['media_url'] ?? '';
            $accessLevel = $epData['access_level'] ?? 'Free (Public)';
            $duration = $epData['duration'] ?? '22:48';
            $image = !empty($epData['image']) ? \App\Models\Content::img($epData['image']) : null;
            $isMembersOnly = str_contains(strtolower($accessLevel), 'member');
            $isLocked = $isMembersOnly && !$isAuthMember;
            $ytId = \App\Models\Content::youtubeId($mediaUrl);
            $spotifyEmbed = \App\Models\Content::spotifyEmbedUrl($mediaUrl);
            $thumbUrl = $image ?: ($ytId ? 'https://i.ytimg.com/vi/' . $ytId . '/hqdefault.jpg' : null);
            $mediaKey = strtolower($mediaType);
            $fallbackCls = match ($mediaKey) {
                'youtube' => 'pod-art-fallback--youtube',
                'spotify' => 'pod-art-fallback--spotify',
                'video'   => 'pod-art-fallback--video',
                default   => 'pod-art-fallback--audio',
            };
          @endphp

          <article class="pod-card" id="ep-{{ $epId }}">
            <div class="pod-card-top">
              {{-- Left: Artwork / Auto-Thumbnail --}}
              <div class="pod-art">
                @if($thumbUrl)
                  <img src="{{ $thumbUrl }}" alt="{{ $title }}" loading="lazy">
                @else
                  <div class="pod-art-fallback {{ $fallbackCls }}">
                    @if($mediaKey === 'youtube')
                      <svg width="38" height="38" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                    @elseif($mediaKey === 'spotify')
                      <svg width="36" height="36" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm4.6 14.4a.75.75 0 0 1-1 .25c-2.8-1.7-6.3-2.1-10.4-1.15a.75.75 0 0 1-.35-1.46c4.5-1.05 8.4-.6 11.5 1.3a.75.75 0 0 1 .25 1.06zm1.2-2.7a.9.9 0 0 1-1.25.3c-3.2-1.95-8.1-2.5-11.9-1.36a.9.9 0 1 1-.52-1.73c4.35-1.3 9.75-.68 13.4 1.56a.9.9 0 0 1 .27 1.23zm.1-2.8C14.1 8.65 7.8 8.45 4.1 9.55a1.1 1.1 0 1 1-.63-2.1c4.25-1.3 11.2-1.05 15.6 1.55a1.1 1.1 0 0 1-1.17 1.9z"/></svg>
                    @elseif($mediaKey === 'video')
                      <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                    @else
                      <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                    @endif
                  </div>
                @endif
                <span class="pod-ep-num">EP {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="pod-dur">{{ $duration }}</span>
              </div>

              {{-- Middle: Badges, Title, Description & Metadata --}}
              <div class="pod-body">
                <div class="pod-badges">
                  @if($featured)
                    <span class="pod-badge pod-badge--featured">&#9733; Featured</span>
                  @endif
                  <span class="pod-badge pod-badge--topic">{{ $topic }}</span>

                  @if($mediaKey === 'youtube')
                    <span class="pod-badge pod-badge--youtube">&#9654; YouTube</span>
                  @elseif($mediaKey === 'spotify')
                    <span class="pod-badge pod-badge--spotify">&#9835; Spotify</span>
                  @elseif($mediaKey === 'video')
                    <span class="pod-badge pod-badge--video">&#9654; Video</span>
                  @else
                    <span class="pod-badge pod-badge--audio">&#127911; Audio</span>
                  @endif

                  @if($isMembersOnly)
                    <span class="pod-badge pod-badge--members">&#128274; Members Only</span>
                  @else
                    <span class="pod-badge pod-badge--free">&#10003; Free Access</span>
                  @endif
                </div>

                <h3 class="pod-ep-title">{{ $title }}</h3>
                @if($text)
                  <p class="pod-ep-desc">{{ $text }}</p>
                @endif

                <div class="pod-meta">
                  @if($host)
                    <span class="pod-meta-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                      <strong>{{ $host }}</strong>
                    </span>
                  @endif
                  @if($date)
                    <span class="pod-meta-item">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                      <span>{{ $date }}</span>
                    </span>
                  @endif
                  <span class="pod-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>{{ $duration }}</span>
                  </span>
                </div>
              </div>

              {{-- Right: Play / Lock Action --}}
              <div class="pod-action">
                @if($isLocked)
                  <button type="button" class="pod-play-btn pod-play-btn--locked" title="Members Only Episode" onclick="window.location.href='{{ route('member.login', ['redirect' => '/podcasts#ep-' . $epId]) }}'">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                  </button>
                  <a href="{{ route('member.login', ['redirect' => '/podcasts#ep-' . $epId]) }}" class="pod-unlock-btn">
                    Login to Play
                  </a>
                @else
                  <button type="button" class="pod-play-btn js-pod-toggle" data-target="player-ep-{{ $epId }}" data-card="ep-{{ $epId }}" aria-label="Play {{ $title }}">
                    <svg class="ico-play" width="22" height="22" viewBox="0 0 24 24" fill="currentColor" style="margin-left:2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                    <svg class="ico-pause pod-hidden" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                  </button>
                  <span class="pod-action-lbl" onclick="document.querySelector('[data-target=\'player-ep-{{ $epId }}\']').click()">
                    @if($mediaKey === 'youtube') Watch Video
                    @elseif($mediaKey === 'spotify') Play Spotify
                    @elseif($mediaKey === 'video') Watch Episode
                    @else Listen Now @endif
                  </span>
                @endif
              </div>
            </div>

            {{-- Locked Notice Strip (Guests viewing Members-Only episode) --}}
            @if($isLocked)
              <div class="pod-lock-strip">
                <div>
                  <strong>Member Exclusive Episode:</strong> Sign in with an active IASSW Member account for 100% full access.
                </div>
                <a href="{{ route('member.login', ['redirect' => '/podcasts#ep-' . $epId]) }}" class="pod-unlock-btn">
                  Member Login &rarr;
                </a>
              </div>
            @endif

            {{-- Full-Width Expandable Inline Player Drawer (Lazy-loads on Play click!) --}}
            @if(!$isLocked)
              <div id="player-ep-{{ $epId }}" class="pod-player-drawer pod-hidden">
                <div class="pod-player-head">
                  <span>Now Playing: {{ $title }}</span>
                  <button type="button" class="pod-player-close" onclick="document.querySelector('[data-target=\'player-ep-{{ $epId }}\']').click()">
                    &times; Close Player
                  </button>
                </div>

                @if($mediaKey === 'youtube' && $ytId)
                  <div class="pod-video-16x9">
                    <iframe data-src="https://www.youtube-nocookie.com/embed/{{ $ytId }}?autoplay=1&rel=0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                  </div>
                @elseif($mediaKey === 'spotify' && $spotifyEmbed)
                  <iframe data-src="{{ $spotifyEmbed }}?utm_source=generator"
                          width="100%" height="152"
                          style="border:0;border-radius:10px;display:block;"
                          allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                          loading="lazy"></iframe>
                @elseif($mediaKey === 'video' && $mediaUrl)
                  <video controls style="width:100%;max-height:420px;border-radius:10px;background:#000;display:block;">
                    <source src="{{ $mediaUrl }}" type="video/mp4">
                    Your browser does not support the video tag.
                  </video>
                @elseif($mediaUrl)
                  <div style="background:#ffffff;padding:12px 14px;border-radius:10px;border:1px solid #e2e8f0;">
                    <audio controls style="width:100%;display:block;">
                      <source src="{{ $mediaUrl }}" type="audio/mpeg">
                      Your browser does not support the audio element.
                    </audio>
                  </div>
                @else
                  <div style="font-size:13.5px;color:#64748b;padding:10px 4px;">
                    Media stream for this episode will be available shortly.
                  </div>
                @endif
              </div>
            @endif
          </article>
        @empty
          <div class="pod-empty">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.6"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            <h4>No Podcast Episodes Found</h4>
            <p>No episodes matched the selected topic, media type, or search query. Clear your filters to browse the full series.</p>
            <a href="{{ url('/podcasts') }}#episodes">View All Episodes</a>
          </div>
        @endforelse
      </div>

      {{-- Right Sidebar --}}
      <aside class="pod-sidebar">
        <div class="pod-side-card">
          <h4>Browse by Topic</h4>
          <ul class="pod-topic-list">
            <li class="{{ $selectedTopic === 'all' ? 'active' : '' }}">
              <a href="{{ url('/podcasts?topic=all&media=' . $selectedMedia . '&access=' . $selectedAccess) }}#episodes">
                <span>All Podcasts</span>
                <span class="pod-topic-cnt">{{ $totalEpisodes }}</span>
              </a>
            </li>
            @foreach($topicCounts as $topName => $cnt)
              <li class="{{ strcasecmp($selectedTopic, $topName) === 0 ? 'active' : '' }}">
                <a href="{{ url('/podcasts?topic=' . urlencode($topName) . '&media=' . $selectedMedia . '&access=' . $selectedAccess) }}#episodes">
                  <span>{{ $topName }}</span>
                  <span class="pod-topic-cnt">{{ $cnt }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>

        @if(!empty($topicCounts))
        <div class="pod-side-card">
          <h4>Popular Topics</h4>
          <div class="pod-tag-cloud">
            @foreach(array_keys($topicCounts) as $t)
              <a href="{{ url('/podcasts?topic=' . urlencode($t) . '&media=' . $selectedMedia . '&access=' . $selectedAccess) }}#episodes"
                 class="pod-tag-pill {{ strcasecmp($selectedTopic, $t) === 0 ? 'active' : '' }}">
                {{ $t }}
              </a>
            @endforeach
          </div>
        </div>
        @endif

        <div class="pod-side-card pod-member-card">
          @if($isAuthMember)
            <h4>Full Member Access Active</h4>
            <p>You have full access to every IASSW podcast episode, recorded global webinar, and multimedia archive.</p>
            <a href="{{ route('members.portal') }}" class="pod-member-cta">Open Member Dashboard &rarr;</a>
            <a href="{{ url('/gallery?type=video') }}" class="pod-member-cta pod-member-cta--ghost">Watch Video Gallery</a>
          @else
            <h4>Unlock All Member Episodes</h4>
            <p>IASSW members enjoy 100% full access to exclusive podcasts, research briefings, and global social work dialogues.</p>
            <a href="{{ route('member.login', ['redirect' => '/podcasts']) }}" class="pod-member-cta">Member Login &rarr;</a>
            <a href="{{ route('members.join') }}" class="pod-member-cta pod-member-cta--ghost">Join IASSW</a>
          @endif
        </div>
      </aside>
    </div>

  </div>
</section>

<!-- Bottom Perspective CTA Banner -->
<section class="podcast-cta-banner">
  <div class="podcast-cta-container">
    <div class="podcast-cta-visual">
      <img src="{{ asset('images/podcast-cta-host.png') }}"
           srcset="{{ asset('images/podcast-cta-host.png') }} 1x, {{ asset('images/podcast-cta-host@2x.png') }} 2x"
           alt="IASSW Podcast Host"
           class="podcast-cta-img"
           loading="lazy">
    </div>
    <div class="podcast-cta-content">
      <h2>Have a perspective to share?</h2>
      <p>We welcome thought leaders, educators and practitioners to contribute to IASSW Podcast Series.</p>
    </div>
    <div class="podcast-cta-action">
      <a href="{{ url('/contact') }}" class="btn-podcast-subscribe">Get in Touch</a>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  function stopDrawer(drawer) {
    drawer.classList.add('pod-hidden');
    drawer.querySelectorAll('audio, video').forEach(m => { try { m.pause(); } catch (e) {} });
    drawer.querySelectorAll('iframe[data-src]').forEach(f => { f.removeAttribute('src'); });
  }

  document.querySelectorAll('.js-pod-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
      const targetId = this.getAttribute('data-target');
      const cardId = this.getAttribute('data-card');
      const drawer = document.getElementById(targetId);
      const card = document.getElementById(cardId);
      if (!drawer) return;

      const opening = drawer.classList.contains('pod-hidden');

      // Close all other open players cleanly
      document.querySelectorAll('.pod-player-drawer').forEach(p => {
        if (p !== drawer) stopDrawer(p);
      });
      document.querySelectorAll('.pod-card.is-playing').forEach(c => {
        if (c !== card) c.classList.remove('is-playing');
      });
      document.querySelectorAll('.js-pod-toggle').forEach(b => {
        if (b !== this) {
          b.classList.remove('playing');
          b.querySelector('.ico-play')?.classList.remove('pod-hidden');
          b.querySelector('.ico-pause')?.classList.add('pod-hidden');
        }
      });

      if (opening) {
        drawer.classList.remove('pod-hidden');
        drawer.querySelectorAll('iframe[data-src]').forEach(f => {
          if (!f.getAttribute('src')) f.setAttribute('src', f.getAttribute('data-src'));
        });
        this.classList.add('playing');
        this.querySelector('.ico-play')?.classList.add('pod-hidden');
        this.querySelector('.ico-pause')?.classList.remove('pod-hidden');
        if (card) card.classList.add('is-playing');
        drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        stopDrawer(drawer);
        this.classList.remove('playing');
        this.querySelector('.ico-play')?.classList.remove('pod-hidden');
        this.querySelector('.ico-pause')?.classList.add('pod-hidden');
        if (card) card.classList.remove('is-playing');
      }
    });
  });

  if (window.location.hash && window.location.hash.startsWith('#ep-')) {
    const targetEp = document.querySelector(window.location.hash);
    if (targetEp) {
      setTimeout(() => {
        targetEp.scrollIntoView({ behavior: 'smooth', block: 'center' });
        targetEp.classList.add('is-playing');
      }, 250);
    }
  }
});
</script>
@endsection
