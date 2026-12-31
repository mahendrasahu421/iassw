@extends('layouts.master')
@section('title', 'Resource Hub – IASSW AIETS')

@section('content')
@php
    $qVal = request('q', $searchQuery ?? '');
    $catVal = $selectedCategory ?? request('category', 'all');
    $totalAll = $categoryCounts['all'] ?? ($pagedItems ? $pagedItems->total() : 0);
    $hasActiveFilter = !empty($qVal) || ($catVal !== 'all' && $catVal !== '');
@endphp

<style>
    /* ============================================================
       IASSW Resource Hub (/resources/search) — Self-Contained UI
       ============================================================ */
    .rsh-page, .rsh-page * {
        box-sizing: border-box;
    }
    .rsh-page {
        background: #f5f8fc;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #0f172a;
    }
    .rsh-wrap {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* 1. Hero Banner */
    .rsh-hero {
        position: relative;
        background:
            radial-gradient(circle at 85% 20%, rgba(56, 189, 248, 0.22) 0%, transparent 45%),
            radial-gradient(circle at 15% 85%, rgba(229, 155, 18, 0.16) 0%, transparent 42%),
            linear-gradient(135deg, #071936 0%, #0c3a66 55%, #0f5691 100%);
        color: #ffffff;
        padding: 58px 0 96px;
        overflow: hidden;
    }
    .rsh-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        list-style: none !important;
        margin: 0 0 18px 0;
        padding: 0;
        font-size: 13px;
        font-weight: 500;
    }
    .rsh-breadcrumb a {
        color: rgba(255, 255, 255, 0.78);
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .rsh-breadcrumb a:hover {
        color: #ffffff;
    }
    .rsh-breadcrumb .rsh-sep {
        color: rgba(255, 255, 255, 0.42);
    }
    .rsh-breadcrumb .rsh-cur {
        color: #fbbf24;
        font-weight: 600;
    }
    .rsh-hero-inner {
        max-width: 780px;
    }
    .rsh-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(125, 211, 252, 0.35);
        color: #7dd3fc;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }
    .rsh-hero-title {
        margin: 0 0 12px 0;
        font-size: clamp(2rem, 4vw, 2.75rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.025em;
        color: #ffffff;
    }
    .rsh-hero-title span {
        color: #fbbf24;
    }
    .rsh-hero-desc {
        margin: 0 0 24px 0;
        font-size: 16px;
        line-height: 1.65;
        color: rgba(241, 245, 249, 0.88);
        max-width: 660px;
    }
    .rsh-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }
    .rsh-btn-gold {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        background: #e59b12;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(229, 155, 18, 0.28);
        transition: background 0.16s ease, transform 0.16s ease;
    }
    .rsh-btn-gold:hover {
        background: #cf8a0c;
        transform: translateY(-1px);
        color: #ffffff;
    }
    .rsh-btn-glass {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: background 0.16s ease, border-color 0.16s ease;
    }
    .rsh-btn-glass:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.45);
        color: #ffffff;
    }

    /* 2. Floating Search Box */
    .rsh-search-wrap {
        margin-top: 28px;
        position: relative;
        z-index: 5;
        margin-bottom: 34px;
    }
    .rsh-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 22px 18px;
        box-shadow: 0 18px 40px -10px rgba(15, 23, 42, 0.12);
    }
    .rsh-search-row {
        display: flex;
        gap: 12px;
        align-items: stretch;
    }
    .rsh-search-input-box {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 11px;
        padding: 0 14px;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
    }
    .rsh-search-input-box:focus-within {
        background: #ffffff;
        border-color: #0c4c81;
        box-shadow: 0 0 0 3px rgba(12, 76, 129, 0.12);
    }
    .rsh-search-input-box svg {
        color: #64748b;
        flex-shrink: 0;
    }
    .rsh-search-input-box input {
        width: 100%;
        border: none;
        background: transparent;
        outline: none;
        padding: 13px 0;
        font-size: 15px;
        color: #0f172a;
        font-family: inherit;
    }
    .rsh-search-input-box input::placeholder {
        color: #94a3b8;
    }
    .rsh-input-clear {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #e2e8f0;
        color: #475569;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        flex-shrink: 0;
    }
    .rsh-input-clear:hover {
        background: #cbd5e1;
        color: #0f172a;
    }
    .rsh-search-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 26px;
        border: none;
        border-radius: 11px;
        background: linear-gradient(135deg, #0c4c81 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        cursor: pointer;
        white-space: nowrap;
        box-shadow: 0 6px 16px rgba(12, 76, 129, 0.22);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .rsh-search-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(12, 76, 129, 0.3);
    }
    .rsh-popular-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding-top: 13px;
        border-top: 1px solid #f1f5f9;
    }
    .rsh-popular-lbl {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
        margin-right: 2px;
    }
    .rsh-popular-chip {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .rsh-popular-chip:hover {
        background: #e0f2fe;
        border-color: #7dd3fc;
        color: #0369a1;
    }

    /* 3. Results Section Header & Tabs */
    .rsh-main {
        padding: 6px 0 76px;
    }
    .rsh-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 22px;
    }
    .rsh-kicker {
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
    .rsh-heading {
        margin: 0 0 6px 0;
        font-size: clamp(1.45rem, 2.5vw, 1.85rem);
        font-weight: 800;
        color: #0b2247;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .rsh-count-meta {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }
    .rsh-count-meta strong {
        color: #0f172a;
    }

    .rsh-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }
    .rsh-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .rsh-tab:hover {
        border-color: #0c4c81;
        color: #0c4c81;
        background: #f0f9ff;
    }
    .rsh-tab.is-active {
        background: #0c4c81;
        border-color: #0c4c81;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(12, 76, 129, 0.22);
    }
    .rsh-tab-cnt {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
    }
    .rsh-tab.is-active .rsh-tab-cnt {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }

    /* Active Filter Banner */
    .rsh-active-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 22px;
        font-size: 13.5px;
        color: #1e3a8a;
    }
    .rsh-active-bar-left {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .rsh-filter-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        background: #0c4c81;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
    }
    .rsh-reset-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #fca5a5;
        color: #b91c1c;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s ease;
    }
    .rsh-reset-link:hover {
        background: #fef2f2;
    }

    /* 4. Main 2-Column Layout */
    .rsh-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 26px;
        align-items: start;
    }

    /* Resource Result Cards */
    .rsh-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .rsh-card {
        display: grid;
        grid-template-columns: 164px minmax(0, 1fr);
        gap: 20px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }
    .rsh-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 26px rgba(12, 76, 129, 0.09);
        border-color: #93c5fd;
    }
    .rsh-thumb {
        position: relative;
        width: 164px;
        height: 122px;
        border-radius: 11px;
        overflow: hidden;
        background: #0f172a;
        display: block;
        flex-shrink: 0;
        border: 1px solid #e2e8f0;
    }
    .rsh-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.25s ease;
    }
    .rsh-card:hover .rsh-thumb img {
        transform: scale(1.05);
    }
    .rsh-thumb-play {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.28);
    }
    .rsh-thumb-play span {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        background: rgba(12, 76, 129, 0.92);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    .rsh-thumb-type {
        position: absolute;
        top: 8px;
        left: 8px;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        background: rgba(15, 23, 42, 0.78);
        color: #ffffff;
        backdrop-filter: blur(4px);
    }

    .rsh-card-body {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .rsh-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
    }
    .rsh-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
    }
    .rsh-badge--new {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
        letter-spacing: 0.04em;
    }
    .rsh-badge--type {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .rsh-badge--cat {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .rsh-card-title {
        margin: 0 0 7px 0;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.35;
        color: #0b2247;
    }
    .rsh-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .rsh-card-title a:hover {
        color: #0284c7;
    }
    .rsh-card-desc {
        margin: 0 0 14px 0;
        font-size: 13.8px;
        line-height: 1.55;
        color: #475569;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .rsh-card-foot {
        margin-top: auto;
        padding-top: 11px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .rsh-card-meta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: #64748b;
        font-weight: 500;
    }
    .rsh-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #0c4c81;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .rsh-card-cta:hover {
        background: #0c4c81;
        border-color: #0c4c81;
        color: #ffffff;
    }

    /* Empty State */
    .rsh-empty {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 52px 24px;
        text-align: center;
    }
    .rsh-empty-ico {
        width: 58px;
        height: 58px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }
    .rsh-empty h4 {
        margin: 0 0 8px 0;
        font-size: 18px;
        font-weight: 800;
        color: #0b2247;
    }
    .rsh-empty p {
        margin: 0 auto 20px;
        max-width: 420px;
        font-size: 14px;
        color: #64748b;
        line-height: 1.55;
    }
    .rsh-empty a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 9px;
        background: #0c4c81;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
    }

    /* Pagination */
    .rsh-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 28px;
    }
    .rsh-pg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 13px;
        border-radius: 9px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0c4c81;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .rsh-pg:hover {
        background: #eff6ff;
        border-color: #0c4c81;
    }
    .rsh-pg.is-active {
        background: #0c4c81;
        border-color: #0c4c81;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(12, 76, 129, 0.24);
    }
    .rsh-pg.is-disabled {
        opacity: 0.45;
        color: #94a3b8;
        border-color: #e2e8f0;
        pointer-events: none;
    }

    /* 5. Right Sidebar */
    .rsh-sidebar {
        display: flex;
        flex-direction: column;
        gap: 18px;
        position: sticky;
        top: 24px;
    }
    .rsh-side-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }
    .rsh-side-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 15px 0;
        font-size: 15.5px;
        font-weight: 800;
        color: #0b2247;
    }
    .rsh-field {
        margin-bottom: 14px;
    }
    .rsh-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin-bottom: 6px;
    }
    .rsh-select,
    .rsh-input {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
        font-size: 13.5px;
        color: #0f172a;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .rsh-select:focus,
    .rsh-input:focus {
        border-color: #0c4c81;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(12, 76, 129, 0.1);
    }
    .rsh-btn-apply {
        width: 100%;
        padding: 11px 16px;
        border: none;
        border-radius: 9px;
        background: #0c4c81;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .rsh-btn-apply:hover {
        background: #093a63;
    }
    .rsh-btn-clear-side {
        display: block;
        text-align: center;
        margin-top: 10px;
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
    }
    .rsh-btn-clear-side:hover {
        color: #b91c1c;
    }

    /* Quick Hub Links */
    .rsh-hub-list {
        list-style: none !important;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .rsh-hub-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 12px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .rsh-hub-list a:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #0c4c81;
    }

    /* Archival CTA Card */
    .rsh-cta-card {
        background: linear-gradient(135deg, #0b2c54 0%, #0c4c81 55%, #0284c7 100%);
        border-radius: 15px;
        padding: 22px 20px;
        color: #ffffff;
        box-shadow: 0 12px 26px rgba(12, 76, 129, 0.22);
    }
    .rsh-cta-card h4 {
        margin: 0 0 8px 0;
        font-size: 16.5px;
        font-weight: 800;
        color: #ffffff;
    }
    .rsh-cta-card p {
        margin: 0 0 16px 0;
        font-size: 13.5px;
        line-height: 1.55;
        color: rgba(241, 245, 249, 0.9);
    }
    .rsh-cta-card a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        padding: 10px 16px;
        border-radius: 9px;
        background: #ffffff;
        color: #0c4c81;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.15s ease, background 0.15s ease;
    }
    .rsh-cta-card a:hover {
        background: #f8fafc;
        transform: translateY(-1px);
    }

    /* Responsive Breakpoints */
    @media (max-width: 992px) {
        .rsh-grid {
            grid-template-columns: 1fr;
        }
        .rsh-sidebar {
            position: static;
        }
    }
    @media (max-width: 680px) {
        .rsh-hero {
            padding: 42px 0 84px;
        }
        .rsh-search-row {
            flex-direction: column;
        }
        .rsh-search-submit {
            padding: 13px 20px;
        }
        .rsh-card {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .rsh-thumb {
            width: 100%;
            height: 175px;
        }
    }
</style>

<div class="rsh-page">
    <!-- ================= 1. HERO BANNER ================= -->
    <section class="site-hero phero rsh-hero" style="--img:url('{{ asset('images/iassw-resources/resources-search.svg') }}'); background: var(--img) center / cover no-repeat, #0c4c81;">
        <div class="rsh-wrap site-hero__frame">
            <div class="rsh-hero-inner site-hero__copy">
                <span class="rsh-eyebrow site-hero__badge">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    Digital Scholarly Catalogue
                </span>
                <h1 class="rsh-hero-title">Resource <span>Hub</span></h1>
                <p class="rsh-hero-desc">
                    Explore our international catalogue of {{ $totalAll }}+ peer-reviewed reports, joint webinar series, curriculum benchmarks, and global social work ethics frameworks.
                </p>
                <div class="rsh-hero-actions site-hero__actions">
                    <a href="#search-engine" class="rsh-btn-gold">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Start Searching
                    </a>
                    <a href="{{ url('/resources/browse') }}" class="rsh-btn-glass">
                        View Curated Collections &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Resources', 'url' => url('/resources')],
            ['label' => 'Resource Hub'],
        ],
        'badge' => 'Digital Scholarly Catalogue',
        'badgeIcon' => '🔎',
    ])

    <!-- ================= 2. FLOATING SEARCH ENGINE ================= -->
    <div class="rsh-search-wrap" id="search-engine">
        <div class="rsh-wrap">
            <div class="rsh-search-card">
                <form action="{{ url('/resources/search') }}#results" method="GET">
                    <div class="rsh-search-row">
                        <div class="rsh-search-input-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input type="text"
                                   name="q"
                                   value="{{ $qVal }}"
                                   placeholder="Search by keywords, topic, author, or document title..."
                                   autocomplete="off">
                            @if(!empty($qVal))
                                <a href="{{ url('/resources/search' . ($catVal !== 'all' ? '?category=' . urlencode($catVal) : '')) }}#results" class="rsh-input-clear" title="Clear keyword">&times;</a>
                            @endif
                            @if($catVal && $catVal !== 'all')
                                <input type="hidden" name="category" value="{{ $catVal }}">
                            @endif
                        </div>
                        <button type="submit" class="rsh-search-submit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            Search Library
                        </button>
                    </div>

                    <div class="rsh-popular-row">
                        <span class="rsh-popular-lbl">Popular Searches:</span>
                        <a href="{{ url('/resources/search?q=Global+Standards') }}#results" class="rsh-popular-chip">Global Standards</a>
                        <a href="{{ url('/resources/search?q=Social+Work+Research') }}#results" class="rsh-popular-chip">Social Work Research</a>
                        <a href="{{ url('/resources/search?q=Ethics') }}#results" class="rsh-popular-chip">Ethics</a>
                        <a href="{{ url('/resources/search?q=Power+Us') }}#results" class="rsh-popular-chip">Power Us Webinars</a>
                        <a href="{{ url('/resources/search?q=Refugee') }}#results" class="rsh-popular-chip">Refugees</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= 3. RESULTS & FILTERS ================= -->
    <section class="rsh-main" id="results">
        <div class="rsh-wrap">
            <div class="rsh-head">
                <div>
                    <div class="rsh-kicker">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                        Catalogue Results
                    </div>
                    <h2 class="rsh-heading">
                        @if(!empty($qVal))
                            Search Results for &ldquo;{{ $qVal }}&rdquo;
                        @elseif($catVal !== 'all')
                            {{ ucwords(str_replace('-', ' ', $catVal)) }}
                        @else
                            All Catalogued Publications &amp; Media
                        @endif
                    </h2>
                    <p class="rsh-count-meta">
                        Showing <strong>{{ $pagedItems->firstItem() ?? 0 }}&ndash;{{ $pagedItems->lastItem() ?? 0 }}</strong> of <strong>{{ $pagedItems->total() }}</strong> catalogued records
                    </p>
                </div>

                <!-- Category Filter Pills -->
                <div class="rsh-tabs">
                    <a href="{{ url('/resources/search' . (!empty($qVal) ? '?q=' . urlencode($qVal) : '')) }}#results"
                       class="rsh-tab {{ $catVal === 'all' ? 'is-active' : '' }}">
                        <span>All</span>
                        <span class="rsh-tab-cnt">{{ $categoryCounts['all'] ?? 0 }}</span>
                    </a>
                    <a href="{{ url('/resources/search?category=global-documents' . (!empty($qVal) ? '&q=' . urlencode($qVal) : '')) }}#results"
                       class="rsh-tab {{ $catVal === 'global-documents' ? 'is-active' : '' }}">
                        <span>Global Docs</span>
                        <span class="rsh-tab-cnt">{{ $categoryCounts['global-documents'] ?? 0 }}</span>
                    </a>
                    <a href="{{ url('/resources/search?category=joint-webinars' . (!empty($qVal) ? '&q=' . urlencode($qVal) : '')) }}#results"
                       class="rsh-tab {{ $catVal === 'joint-webinars' ? 'is-active' : '' }}">
                        <span>Joint Webinars</span>
                        <span class="rsh-tab-cnt">{{ $categoryCounts['joint-webinars'] ?? 0 }}</span>
                    </a>
                    <a href="{{ url('/resources/search?category=un-days' . (!empty($qVal) ? '&q=' . urlencode($qVal) : '')) }}#results"
                       class="rsh-tab {{ $catVal === 'un-days' ? 'is-active' : '' }}">
                        <span>UN Days</span>
                        <span class="rsh-tab-cnt">{{ $categoryCounts['un-days'] ?? 0 }}</span>
                    </a>
                    <a href="{{ url('/resources/search?category=other-resources' . (!empty($qVal) ? '&q=' . urlencode($qVal) : '')) }}#results"
                       class="rsh-tab {{ $catVal === 'other-resources' ? 'is-active' : '' }}">
                        <span>Other</span>
                        <span class="rsh-tab-cnt">{{ $categoryCounts['other-resources'] ?? 0 }}</span>
                    </a>
                </div>
            </div>

            @if($hasActiveFilter)
                <div class="rsh-active-bar">
                    <div class="rsh-active-bar-left">
                        <strong>Active Filters:</strong>
                        @if(!empty($qVal))
                            <span class="rsh-filter-pill">Keyword: {{ $qVal }}</span>
                        @endif
                        @if($catVal !== 'all')
                            <span class="rsh-filter-pill">Category: {{ ucwords(str_replace('-', ' ', $catVal)) }}</span>
                        @endif
                        <span>({{ $pagedItems->total() }} {{ $pagedItems->total() === 1 ? 'result' : 'results' }})</span>
                    </div>
                    <a href="{{ url('/resources/search') }}#results" class="rsh-reset-link">
                        &times; Reset All Filters
                    </a>
                </div>
            @endif

            <div class="rsh-grid">
                <!-- Left Column: Results List -->
                <div>
                    <div class="rsh-list">
                        @forelse($pagedItems as $item)
                            <article class="rsh-card">
                                <a href="{{ $item['url'] }}" class="rsh-thumb">
                                    <img src="{{ $item['thumbnail'] ?? asset('images/resource-curated-1.png') }}"
                                         alt="{{ $item['title'] }}"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='{{ asset('images/resource-curated-1.png') }}';">
                                    <span class="rsh-thumb-type">
                                        @if(!empty($item['has_video']))
                                            Video
                                        @elseif(!empty($item['has_pdf']))
                                            PDF
                                        @else
                                            Resource
                                        @endif
                                    </span>
                                    @if(!empty($item['has_video']))
                                        <span class="rsh-thumb-play">
                                            <span>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-left:2px;"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                                            </span>
                                        </span>
                                    @endif
                                </a>

                                <div class="rsh-card-body">
                                    <div class="rsh-badges">
                                        @if(!empty($item['is_new']))
                                            <span class="rsh-badge rsh-badge--new">NEW</span>
                                        @endif
                                        <span class="rsh-badge rsh-badge--type">{{ $item['badge'] }}</span>
                                        <span class="rsh-badge rsh-badge--cat">{{ $item['category'] }}</span>
                                    </div>

                                    <h3 class="rsh-card-title">
                                        <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                                    </h3>

                                    <p class="rsh-card-desc">{{ $item['desc'] }}</p>

                                    <div class="rsh-card-foot">
                                        <span class="rsh-card-meta">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            {{ $item['meta'] }}
                                        </span>
                                        <a href="{{ $item['url'] }}" class="rsh-card-cta">
                                            <span>{{ $item['action_label'] }}</span>
                                            <span>&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="rsh-empty">
                                <div class="rsh-empty-ico">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                </div>
                                <h4>No Matching Records Found</h4>
                                <p>No library resources matched your search or category filter. Try different keywords or reset your filters to browse the full catalogue.</p>
                                <a href="{{ url('/resources/search') }}#results">Reset Search &amp; View All</a>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if(isset($pagedItems) && $pagedItems->hasPages())
                        <nav class="rsh-pagination" aria-label="Pagination">
                            @if ($pagedItems->onFirstPage())
                                <span class="rsh-pg is-disabled">&lsaquo; Previous</span>
                            @else
                                <a href="{{ $pagedItems->previousPageUrl() }}#results" class="rsh-pg">&lsaquo; Previous</a>
                            @endif

                            @foreach ($pagedItems->getUrlRange(1, $pagedItems->lastPage()) as $page => $url)
                                @if ($page == $pagedItems->currentPage())
                                    <span class="rsh-pg is-active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}#results" class="rsh-pg">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($pagedItems->hasMorePages())
                                <a href="{{ $pagedItems->nextPageUrl() }}#results" class="rsh-pg">Next &rsaquo;</a>
                            @else
                                <span class="rsh-pg is-disabled">Next &rsaquo;</span>
                            @endif
                        </nav>
                    @endif
                </div>

                <!-- Right Column: Sticky Sidebar -->
                <aside class="rsh-sidebar">
                    <div class="rsh-side-card">
                        <h4 class="rsh-side-title">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#0c4c81" stroke-width="2.2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                            Refine Your Query
                        </h4>
                        <form action="{{ url('/resources/search') }}#results" method="GET">
                            <div class="rsh-field">
                                <label class="rsh-label" for="rsh-cat-select">Category / Topic</label>
                                <select id="rsh-cat-select" name="category" class="rsh-select">
                                    <option value="all" {{ $catVal === 'all' ? 'selected' : '' }}>All Categories ({{ $categoryCounts['all'] ?? 0 }})</option>
                                    <option value="global-documents" {{ $catVal === 'global-documents' ? 'selected' : '' }}>Global Documents ({{ $categoryCounts['global-documents'] ?? 0 }})</option>
                                    <option value="joint-webinars" {{ $catVal === 'joint-webinars' ? 'selected' : '' }}>Joint Webinars 2023 ({{ $categoryCounts['joint-webinars'] ?? 0 }})</option>
                                    <option value="un-days" {{ $catVal === 'un-days' ? 'selected' : '' }}>Webinars on UN Days ({{ $categoryCounts['un-days'] ?? 0 }})</option>
                                    <option value="other-resources" {{ $catVal === 'other-resources' ? 'selected' : '' }}>Other Resources ({{ $categoryCounts['other-resources'] ?? 0 }})</option>
                                </select>
                            </div>
                            <div class="rsh-field">
                                <label class="rsh-label" for="rsh-kw-input">Keyword</label>
                                <input id="rsh-kw-input" type="text" name="q" value="{{ $qVal }}" class="rsh-input" placeholder="e.g. Ethics, Global Standards">
                            </div>
                            <button type="submit" class="rsh-btn-apply">Apply Filters</button>
                            @if($hasActiveFilter)
                                <a href="{{ url('/resources/search') }}#results" class="rsh-btn-clear-side">Clear all filters</a>
                            @endif
                        </form>
                    </div>

                    <div class="rsh-side-card">
                        <h4 class="rsh-side-title">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#0c4c81" stroke-width="2.2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                            Thematic Hubs
                        </h4>
                        <ul class="rsh-hub-list">
                            <li><a href="{{ route('resources.category', 'global-documents') }}"><span>Global Documents</span><span>&rarr;</span></a></li>
                            <li><a href="{{ route('resources.category', 'education') }}"><span>Education &amp; Training</span><span>&rarr;</span></a></li>
                            <li><a href="{{ route('resources.category', 'research') }}"><span>Research &amp; Scholarship</span><span>&rarr;</span></a></li>
                            <li><a href="{{ route('resources.category', 'publications') }}"><span>Publications</span><span>&rarr;</span></a></li>
                            <li><a href="{{ route('resources.category', 'webinars-multimedia') }}"><span>Webinars &amp; Multimedia</span><span>&rarr;</span></a></li>
                        </ul>
                    </div>

                    <div class="rsh-cta-card">
                        <h4>Need Direct Archival Access?</h4>
                        <p>
                            Looking for specific conference proceedings, historical statements, or unlisted documents? Reach out to the IASSW Secretariat.
                        </p>
                        <a href="{{ url('/contact') }}">
                            Contact Secretariat &rarr;
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>
@endsection
