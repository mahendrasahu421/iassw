@extends('layouts.master')
@section('title', 'Member Dashboard – IASSW AIETS')

@section('content')
@php
    $allInvoices = $applications->pluck('invoices')->flatten();
    $userInitials = collect(explode(' ', trim($user->name ?? 'M')))
        ->filter()
        ->take(2)
        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
        ->implode('') ?: 'M';
@endphp

<style>
  .mp-portal, .mp-portal * {
    box-sizing: border-box;
  }
  .mp-portal {
    background: #f4f7fb;
    color: #0f172a;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    padding-bottom: 64px;
  }

  /* ===== 1. CLEAN TOP HEADER BAR (No noisy collage) ===== */
  .mp-top {
    background: linear-gradient(120deg, #0b2247 0%, #12386b 60%, #0c4c81 100%);
    color: #ffffff;
    padding: 20px 24px 36px;
  }
  .mp-wrap {
    max-width: 1240px;
    margin: 0 auto;
  }
  .mp-top-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    margin-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    font-size: 13px;
    color: rgba(226, 232, 240, 0.9);
  }
  .mp-clock {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 5px 14px;
    border-radius: 999px;
    font-weight: 600;
    color: #e0f2fe;
  }
  .mp-id-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #cbd5e1;
  }
  .mp-id-pill strong {
    color: #ffffff;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    letter-spacing: 0.03em;
  }
  .mp-top-main {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
  }
  .mp-user-block {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
  }
  .mp-avatar {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.16);
    border: 1.5px solid rgba(255, 255, 255, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
    color: #ffffff;
    flex-shrink: 0;
  }
  .mp-user-name {
    margin: 0 0 4px;
    font-size: clamp(20px, 2.4vw, 26px);
    font-weight: 700;
    line-height: 1.2;
    color: #ffffff;
  }
  .mp-user-sub {
    margin: 0;
    font-size: 13.5px;
    color: rgba(226, 232, 240, 0.85);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .mp-status-dot {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(34, 197, 94, 0.18);
    border: 1px solid rgba(74, 222, 128, 0.45);
    color: #bbf7d0;
    font-size: 11.5px;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 999px;
  }
  .mp-status-dot--inactive {
    background: rgba(245, 158, 11, 0.2);
    border-color: rgba(251, 191, 36, 0.5);
    color: #fde68a;
  }
  .mp-top-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
  }

  /* Unified Buttons */
  .mp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.16s ease;
    font-family: inherit;
    line-height: 1.25;
    white-space: nowrap;
  }
  .mp-btn-glass {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    color: #ffffff;
  }
  .mp-btn-glass:hover { background: rgba(255, 255, 255, 0.22); color: #ffffff; }
  .mp-btn-gold {
    background: #e09f1f;
    color: #ffffff;
  }
  .mp-btn-gold:hover { background: #c98c14; color: #ffffff; }
  .mp-btn-primary {
    background: #0c4c81;
    color: #ffffff;
  }
  .mp-btn-primary:hover { background: #093b66; color: #ffffff; }
  .mp-btn-outline {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #1e293b;
  }
  .mp-btn-outline:hover { border-color: #0c4c81; color: #0c4c81; background: #f8fafc; }

  /* ===== MAIN BODY CONTAINER ===== */
  .mp-body {
    max-width: 1240px;
    margin: 0 auto;
    padding: 28px 24px 0;
  }

  /* Flash Alerts */
  .mp-alert {
    padding: 13px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 22px;
  }
  .mp-alert--ok { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
  .mp-alert--err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

  /* ===== 2. TOP 4 SUMMARY CARDS (Modern Rounded Cards with Pastel Icon Badges) ===== */
  .mp-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 28px;
  }
  .mp-kpi {
    background: #ffffff;
    border: 1px solid #e5ebf3;
    border-radius: 20px;
    padding: 22px 20px 20px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.045);
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
  }
  .mp-kpi:hover {
    border-color: #93c5fd;
    box-shadow: 0 10px 28px rgba(12, 76, 129, 0.09);
    transform: translateY(-2px);
  }
  .mp-kpi-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
  }
  .mp-kpi-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    line-height: 1.3;
  }
  .mp-kpi-ico {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .mp-kpi-ico--blue   { background: #eff6ff; color: #0284c7; }
  .mp-kpi-ico--amber  { background: #fef9e7; color: #d97706; }
  .mp-kpi-ico--indigo { background: #eef2ff; color: #4f46e5; }
  .mp-kpi-ico--green  { background: #ecfdf5; color: #16a34a; }

  .mp-kpi-title {
    margin: 0 0 5px;
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    letter-spacing: -0.015em;
  }
  .mp-kpi-price {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 6px;
  }
  .mp-kpi-price-num {
    font-size: 29px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    letter-spacing: -0.02em;
    font-variant-numeric: tabular-nums;
  }
  .mp-kpi-price-unit {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
  }
  .mp-kpi-sub {
    margin: 0;
    font-size: 13px;
    color: #64748b;
    line-height: 1.45;
  }
  .mp-kpi-pills {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    margin-top: 12px;
  }
  .mp-pill-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
  }
  .mp-pill-status--active {
    background: #ecfdf5;
    color: #15803d;
    border: 1px solid #bbf7d0;
  }
  .mp-pill-status--inactive {
    background: #fef3c7;
    color: #b45309;
    border: 1px solid #fde68a;
  }
  .mp-pill-status--expired {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
  }
  .mp-pill-access {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: #eff6ff;
    color: #0369a1;
    border: 1px solid #bae6fd;
    line-height: 1.2;
    white-space: nowrap;
  }
  .mp-pill-access--muted {
    background: #f1f5f9;
    color: #475569;
    border-color: #cbd5e1;
  }

  /* Card 3 inner date box & progress bar */
  .mp-date-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 11px 14px;
    margin-top: 2px;
  }
  .mp-date-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12.5px;
  }
  .mp-date-row span {
    color: #64748b;
    font-weight: 500;
  }
  .mp-date-row strong {
    color: #0f172a;
    font-weight: 700;
    white-space: nowrap;
  }
  .mp-date-sep {
    height: 1px;
    background: #e2e8f0;
    margin: 9px 0;
  }
  .mp-term-bar {
    height: 7px;
    width: 100%;
    border-radius: 999px;
    background: #e2e8f0;
    overflow: hidden;
    margin-top: 14px;
  }
  .mp-term-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #0c639c 0%, #2d8f8b 55%, #d97706 100%);
    transition: width 0.3s ease;
  }
  .mp-term-bar-fill--green {
    background: linear-gradient(90deg, #059669 0%, #16a34a 100%);
  }
  .mp-term-bar-fill--red {
    background: #dc2626;
  }

  /* Card footers & bottom action rows */
  .mp-kpi-divider {
    border-top: 1px solid #f1f5f9;
    margin-top: auto;
    padding-top: 14px;
  }
  .mp-kpi-foot-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12.5px;
    padding-top: 2px;
  }
  .mp-kpi-foot-row span {
    color: #64748b;
    font-weight: 500;
  }
  .mp-kpi-foot-row strong {
    color: #0f172a;
    font-weight: 700;
    text-align: right;
  }
  .mp-kpi-btn-pair {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 2px;
  }
  .mp-kpi-chip-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 10px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    font-family: inherit;
    transition: all 0.16s ease;
    white-space: nowrap;
  }
  .mp-kpi-chip-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0c4c81;
  }
  .mp-kpi-cta-stack {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: auto;
    padding-top: 14px;
  }
  .mp-kpi-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    background: #0369a1;
    border: 1px solid #0369a1;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
    transition: background 0.16s ease, box-shadow 0.16s ease;
  }
  .mp-kpi-btn-primary:hover {
    background: #075985;
    border-color: #075985;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.25);
  }
  .mp-kpi-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    padding: 9px 14px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.16s ease;
  }
  .mp-kpi-btn-secondary:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0c4c81;
  }

  /* ===== 3. FULL ACCESS BENEFITS (Right After Top 4 Boxes) ===== */
  .mp-section-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 28px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
  }
  .mp-sec-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 18px;
  }
  .mp-sec-title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    color: #0f172a;
  }
  .mp-sec-sub {
    margin: 3px 0 0;
    font-size: 13px;
    color: #64748b;
  }
  .mp-pill-green {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 999px;
    background: #dcfce7;
    color: #166534;
    font-size: 12px;
    font-weight: 700;
  }
  .mp-benefits-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
  }
  .mp-benefit {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px 16px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.16s ease;
  }
  .mp-benefit:hover {
    background: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 6px 18px rgba(2, 132, 199, 0.09);
    transform: translateY(-1px);
  }
  .mp-benefit-ico {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #e0f2fe;
    color: #0284c7;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .mp-benefit-title {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
  }
  .mp-benefit-desc {
    display: block;
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.35;
  }

  /* ===== 4. THIRD SECTION: 2-COLUMN WORKSPACE (Next Year Invoice + Profile/Password Left | Updates Board Right) ===== */
  .mp-two-col {
    display: grid;
    grid-template-columns: minmax(0, 1.32fr) minmax(0, 1fr);
    gap: 22px;
    align-items: start;
  }
  .mp-left-stack {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .mp-card-v3 {
    background: #ffffff;
    border: 1px solid #e5ebf3;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.045);
  }

  /* Next Year Invoice Card */
  .mp-inv-badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
  }
  .mp-inv-pill-amber {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: #fef9e7;
    color: #b45309;
    border: 1px solid #fde68a;
  }
  .mp-inv-pill-green {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    background: #ecfdf5;
    color: #15803d;
    border: 1px solid #bbf7d0;
  }
  .mp-inv-pill-id {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
  }
  .mp-inv-title {
    margin: 0 0 6px;
    font-size: 21px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.015em;
    line-height: 1.25;
  }
  .mp-inv-sub {
    margin: 0 0 18px;
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.5;
  }
  .mp-inv-sub strong { color: #334155; }
  .mp-amount-box {
    display: inline-flex;
    flex-direction: column;
    align-items: flex-end;
    min-width: 195px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 20px;
    margin-bottom: 20px;
  }
  .mp-amount-lbl {
    font-size: 11.5px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 4px;
  }
  .mp-amount-val {
    display: flex;
    align-items: baseline;
    gap: 5px;
    margin-bottom: 4px;
  }
  .mp-amount-val strong {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
  }
  .mp-amount-val span {
    font-size: 12.5px;
    font-weight: 700;
    color: #64748b;
  }
  .mp-amount-due {
    font-size: 11.5px;
    font-weight: 600;
    color: #b45309;
  }
  .mp-inv-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
  }
  .mp-inv-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.16s ease;
    line-height: 1.25;
    border: 1px solid transparent;
    white-space: nowrap;
  }
  .mp-inv-btn--outline {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #0f172a;
  }
  .mp-inv-btn--outline:hover {
    border-color: #0369a1;
    color: #0369a1;
    background: #f8fafc;
  }
  .mp-inv-btn--blue {
    background: #0369a1;
    border-color: #0369a1;
    color: #ffffff;
  }
  .mp-inv-btn--blue:hover {
    background: #075985;
    border-color: #075985;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(3, 105, 161, 0.25);
  }
  .mp-inv-btn--soft {
    background: #eef2f6;
    border-color: #e2e8f0;
    color: #1e293b;
  }
  .mp-inv-btn--soft:hover {
    background: #e2e8f0;
    color: #0f172a;
  }

  /* Bottom 2-Column Account Cards (View Profile + Change Password) */
  .mp-acct-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
  }
  .mp-acct-card {
    background: #ffffff;
    border: 1px solid #e5ebf3;
    border-radius: 20px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.045);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .mp-acct-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
  }
  .mp-acct-ico {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
  }
  .mp-acct-ico--blue  { background: #eff6ff; color: #0284c7; }
  .mp-acct-ico--amber { background: #fef9e7; color: #d97706; }
  .mp-acct-title {
    margin: 0 0 8px;
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.3;
  }
  .mp-acct-desc {
    margin: 0 0 18px;
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    flex: 1;
  }
  .mp-acct-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 700;
    border: none;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.16s ease;
  }
  .mp-acct-btn--navy {
    background: #0b1b36;
    color: #ffffff;
  }
  .mp-acct-btn--navy:hover {
    background: #162d54;
  }
  .mp-acct-btn--gold {
    background: #f59e0b;
    color: #0f172a;
  }
  .mp-acct-btn--gold:hover {
    background: #d97706;
    color: #ffffff;
  }

  /* Compact Quick Tools Strip (Wire Proof, Applications, Certificate, Secretariat) */
  .mp-quick-strip {
    background: #ffffff;
    border: 1px solid #e5ebf3;
    border-radius: 16px;
    padding: 14px 18px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
  }
  .mp-quick-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 9px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #1e293b;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.15s ease;
  }
  .mp-quick-link:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: #0369a1;
  }
  .mp-quick-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 999px;
    background: #e2e8f0;
    color: #334155;
  }

  /* Right Column: Live Website Feed — Updates Board */
  .mp-feed-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
  }
  .mp-feed-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #0284c7;
    margin-bottom: 4px;
  }
  .mp-feed-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #0284c7;
    display: inline-block;
  }
  .mp-feed-title {
    margin: 0 0 3px;
    font-size: 20px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
  }
  .mp-feed-sub {
    margin: 0;
    font-size: 12.5px;
    color: #64748b;
  }
  .mp-feed-count {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border-radius: 999px;
    background: #eff6ff;
    color: #0369a1;
    border: 1px solid #bae6fd;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .mp-feed-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 575px;
    overflow-y: auto;
    padding-right: 4px;
  }
  .mp-feed-list::-webkit-scrollbar { width: 5px; }
  .mp-feed-list::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 999px; }
  .mp-feed-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
  .mp-feed-card {
    display: block;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 15px 17px;
    text-decoration: none;
    transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
  }
  .mp-feed-card:hover {
    background: #ffffff;
    border-color: #93c5fd;
    box-shadow: 0 4px 14px rgba(12, 76, 129, 0.08);
  }
  .mp-feed-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
  }
  .mp-feed-tag {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.2;
  }
  .mp-feed-tag--blue   { background: #e0f2fe; color: #0369a1; }
  .mp-feed-tag--amber  { background: #fef3c7; color: #b45309; }
  .mp-feed-tag--purple { background: #f3e8ff; color: #7e22ce; }
  .mp-feed-date {
    font-size: 12px;
    color: #64748b;
    font-weight: 500;
    white-space: nowrap;
  }
  .mp-feed-card-title {
    margin: 0 0 6px;
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.38;
  }
  .mp-feed-card-excerpt {
    margin: 0 0 10px;
    font-size: 12.5px;
    color: #64748b;
    line-height: 1.5;
  }
  .mp-feed-read {
    display: flex;
    justify-content: flex-end;
    font-size: 12.5px;
    font-weight: 700;
    color: #0369a1;
  }
  .mp-feed-card:hover .mp-feed-read {
    text-decoration: underline;
  }

  /* ===== MODALS (Invoice History, Payment History, Wire Proof, Profile, Password) ===== */
  .mp-modal-bg {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(2px);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .mp-modal-bg.open { display: flex; }
  .mp-modal {
    width: 100%;
    max-width: 560px;
    background: #ffffff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.3);
  }
  .mp-modal--wide { max-width: 820px; }
  .mp-modal-hdr {
    background: #0c4c81;
    color: #ffffff;
    padding: 16px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .mp-modal-hdr h4 { margin: 0; font-size: 16px; font-weight: 700; color: #ffffff; }
  .mp-modal-x {
    background: rgba(255, 255, 255, 0.16);
    border: none;
    color: #ffffff;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    line-height: 1;
  }
  .mp-modal-bdy {
    padding: 22px;
    max-height: 76vh;
    overflow-y: auto;
  }
  .mp-lbl { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 5px; }
  .mp-inp {
    width: 100%;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13.5px;
    font-family: inherit;
    color: #0f172a;
    background: #ffffff;
  }
  .mp-inp:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14); }
  .mp-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 13px; }
  .mp-kv-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px;
    margin-bottom: 16px;
  }
  .mp-kv-grid span { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; }
  .mp-kv-grid strong { font-size: 13.5px; color: #0f172a; }

  /* Clean Modal Tables */
  .mp-tbl-wrap { width: 100%; overflow-x: auto; }
  .mp-tbl { width: 100%; border-collapse: collapse; font-size: 13.5px; }
  .mp-tbl th {
    text-align: left;
    padding: 10px 14px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
  }
  .mp-tbl td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; color: #1e293b; vertical-align: middle; }
  .mp-tbl tr:last-child td { border-bottom: none; }
  .mp-mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; color: #0c4c81; font-size: 12.5px; }
  .mp-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap; text-decoration: none; }
  .mp-badge--green { background: #dcfce7; color: #166534; }
  .mp-badge--amber { background: #fef3c7; color: #92400e; }
  .mp-badge--blue  { background: #dbeafe; color: #1d4ed8; }
  .mp-badge--red   { background: #fee2e2; color: #991b1b; }
  .mp-empty { text-align: center; padding: 32px 16px; color: #64748b; font-size: 13.5px; }

  @media (max-width: 1120px) {
    .mp-kpi-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .mp-benefits-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .mp-two-col { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .mp-kpi-row, .mp-benefits-grid, .mp-acct-grid, .mp-form-grid, .mp-kv-grid { grid-template-columns: 1fr; }
    .mp-top { padding: 18px 16px 28px; }
    .mp-body { padding: 20px 16px 0; }
  }
</style>

<div class="mp-portal">
  {{-- ===== 1. CLEAN TOP HEADER BAR (Live Date/Time + Profile / Password / Renew) ===== --}}
  <header class="mp-top">
    <div class="mp-wrap">
      <div class="mp-top-meta">
        <div class="mp-clock">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span id="mpLiveClock">{{ now()->format('d/m/y • h:i A') }}</span>
        </div>
        <div class="mp-id-pill">
          @if($memberSummary['membership_number'])
            <span>Membership ID: <strong>{{ $memberSummary['membership_number'] }}</strong></span>
          @else
            <span>IASSW Member Dashboard</span>
          @endif
        </div>
      </div>

      <div class="mp-top-main">
        <div class="mp-user-block">
          <div class="mp-avatar">{{ $userInitials }}</div>
          <div>
            <h1 class="mp-user-name">Welcome, {{ $user->name }}</h1>
            <p class="mp-user-sub">
              <span>{{ $user->email }}</span>
              <span class="mp-status-dot {{ $memberSummary['is_active'] ? '' : 'mp-status-dot--inactive' }}">
                {{ $memberSummary['is_active'] ? '● Active Member' : '● Renewal Needed' }}
              </span>
            </p>
          </div>
        </div>

        <div class="mp-top-actions">
          <button type="button" class="mp-btn mp-btn-glass" onclick="openMpModal('profileModal')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>View Profile</span>
          </button>
          <button type="button" class="mp-btn mp-btn-glass" onclick="openMpModal('passwordModal')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <span>Change Password</span>
          </button>
          @if(!$memberSummary['is_lifetime'])
            <a href="{{ route('members.join', array_filter(['action' => 'renew', 'plan' => $memberSummary['renew_plan_id']])) }}" class="mp-btn mp-btn-gold">
              <span>{{ $memberSummary['has_membership'] ? 'Renew Membership' : 'Apply for Membership' }} &rarr;</span>
            </a>
          @endif
        </div>
      </div>
    </div>
  </header>

  @include('partials.breadcrumb', [
      'items' => [
          ['label' => 'Members', 'url' => url('/members')],
          ['label' => 'Member Dashboard'],
      ],
      'badge' => 'Member Portal',
      'badgeIcon' => '👤',
  ])

  <div class="mp-body">
    @if(session('success'))
      <div class="mp-alert mp-alert--ok">&#10003; {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="mp-alert mp-alert--err">{{ session('error') }}</div>
    @endif
    @if($errors->any())
      <div class="mp-alert mp-alert--err">
        <strong>Please fix the following:</strong>
        <ul style="margin:6px 0 0 18px;padding:0;font-weight:500;">
          @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
        </ul>
      </div>
    @endif

    {{-- ===== 2. FIRST SECTION: 4 MEMBERSHIP SUMMARY CARDS (100% English) ===== --}}
    <section class="mp-kpi-row" aria-label="Membership Summary">
      {{-- Card 1: Active Membership Plan --}}
      <div class="mp-kpi">
        <div class="mp-kpi-head">
          <span class="mp-kpi-label">1. Active Membership Plan</span>
          <span class="mp-kpi-ico mp-kpi-ico--blue" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="8" r="6"/>
              <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
          </span>
        </div>

        <h2 class="mp-kpi-title">{{ $memberSummary['plan_name'] ?? 'No Active Plan' }}</h2>
        <p class="mp-kpi-sub">{{ $memberSummary['account_type'] ?? 'IASSW Member Account' }}</p>

        <div class="mp-kpi-pills">
          @if($memberSummary['is_active'])
            <span class="mp-pill-status mp-pill-status--active">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm-1.2 14.2L6.6 12l1.4-1.4 2.8 2.8 5.2-5.2L17.4 9.6Z"/></svg>
              Active
            </span>
            <span class="mp-pill-access">100% Universal Full Access</span>
          @elseif($memberSummary['has_membership'])
            <span class="mp-pill-status mp-pill-status--expired">Expired</span>
            <span class="mp-pill-access mp-pill-access--muted">Renewal Required</span>
          @else
            <span class="mp-pill-status mp-pill-status--inactive">Inactive</span>
            <span class="mp-pill-access mp-pill-access--muted">Preview Access Only</span>
          @endif
        </div>

        <div class="mp-kpi-divider">
          <div class="mp-kpi-btn-pair">
            <button type="button" class="mp-kpi-chip-btn" onclick="openMpModal('profileModal')">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <span>View Profile</span>
            </button>
            <button type="button" class="mp-kpi-chip-btn" onclick="openMpModal('passwordModal')">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <span>Password</span>
            </button>
          </div>
        </div>
      </div>

      {{-- Card 2: Membership Fee --}}
      <div class="mp-kpi">
        <div class="mp-kpi-head">
          <span class="mp-kpi-label">2. Membership Fee</span>
          <span class="mp-kpi-ico mp-kpi-ico--amber" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="2" x2="12" y2="22"/>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
          </span>
        </div>

        @if($memberSummary['has_membership'])
          <div class="mp-kpi-price">
            <span class="mp-kpi-price-num">${{ number_format((float) $memberSummary['fee'], 2) }}</span>
            <span class="mp-kpi-price-unit">{{ strtoupper($memberSummary['currency'] ?? 'USD') }} / {{ $memberSummary['is_lifetime'] ? 'LIFETIME' : 'YEAR' }}</span>
          </div>
        @else
          <div class="mp-kpi-price">
            <span class="mp-kpi-price-num">&mdash;</span>
          </div>
        @endif

        <p class="mp-kpi-sub">{{ $memberSummary['tier_label'] ?? 'Standard Annual Membership Tier' }}</p>

        <div class="mp-kpi-divider">
          <div class="mp-kpi-foot-row">
            <span>Billing Cycle:</span>
            <strong>{{ $memberSummary['billing_cycle_label'] ?? 'Calendar Year (Jan–Dec)' }}</strong>
          </div>
        </div>
      </div>

      {{-- Card 3: Start & Expiry Date --}}
      @php
        $daysRem = $memberSummary['days_remaining'] ?? null;
        $termPct = (int) ($memberSummary['term_progress'] ?? 0);
        $barClass = $memberSummary['is_lifetime']
            ? 'mp-term-bar-fill--green'
            : (($daysRem !== null && $daysRem < 0) ? 'mp-term-bar-fill--red' : '');
      @endphp
      <div class="mp-kpi">
        <div class="mp-kpi-head">
          <span class="mp-kpi-label">3. Start &amp; Expiry Date</span>
          <span class="mp-kpi-ico mp-kpi-ico--indigo" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
              <path d="m9 16 2 2 4-4"/>
            </svg>
          </span>
        </div>

        <div class="mp-date-card">
          <div class="mp-date-row">
            <span>Start Date:</span>
            <strong>{{ $memberSummary['start_date'] ? $memberSummary['start_date']->format('d/m/y') : '—' }}</strong>
          </div>
          <div class="mp-date-sep"></div>
          <div class="mp-date-row">
            <span>Expiry Date:</span>
            <strong>
              @if(!$memberSummary['has_membership'])
                &mdash;
              @elseif($memberSummary['is_lifetime'])
                Lifetime
              @elseif($memberSummary['expiry_date'])
                {{ $memberSummary['expiry_date']->format('d/m/y') }}
              @else
                &mdash;
              @endif
            </strong>
          </div>
        </div>

        <div class="mp-term-bar" role="progressbar" aria-valuenow="{{ $termPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Membership term progress">
          <div class="mp-term-bar-fill {{ $barClass }}" style="width: {{ $termPct }}%;"></div>
        </div>

        <div class="mp-kpi-divider">
          <div class="mp-kpi-foot-row">
            <span>Term Status:</span>
            @if($memberSummary['is_lifetime'])
              <span class="mp-pill-status mp-pill-status--active">Lifetime Active</span>
            @elseif($daysRem !== null && $daysRem > 0)
              <span class="mp-pill-status {{ $daysRem <= 60 ? 'mp-pill-status--inactive' : 'mp-pill-status--active' }}">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/>
                </svg>
                {{ $daysRem }} {{ $daysRem === 1 ? 'day' : 'days' }} remaining
              </span>
            @elseif($daysRem === 0)
              <span class="mp-pill-status mp-pill-status--inactive">Expires today</span>
            @elseif($daysRem !== null && $daysRem < 0)
              <span class="mp-pill-status mp-pill-status--expired">Expired</span>
            @else
              <span class="mp-pill-status mp-pill-status--inactive">Not Activated</span>
            @endif
          </div>
        </div>
      </div>

      {{-- Card 4: Renewal Option --}}
      <div class="mp-kpi">
        <div class="mp-kpi-head">
          <span class="mp-kpi-label">4. Renewal Option</span>
          <span class="mp-kpi-ico mp-kpi-ico--green" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
              <path d="M3 3v5h5"/>
              <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
              <path d="M16 16h5v5"/>
            </svg>
          </span>
        </div>

        @if($memberSummary['is_lifetime'])
          <h2 class="mp-kpi-title">Lifetime Active</h2>
          <p class="mp-kpi-sub">Permanent full member access with no annual renewal required.</p>
        @elseif($memberSummary['has_membership'])
          <h2 class="mp-kpi-title">{{ $memberSummary['renewal_year'] ?? (now()->year + 1) }} Renewal Ready</h2>
          <p class="mp-kpi-sub">Renew 1&ndash;20 years at once with coupon support.</p>
        @else
          <h2 class="mp-kpi-title">Activate Membership</h2>
          <p class="mp-kpi-sub">Choose an annual or multi-year plan with coupon support.</p>
        @endif

        <div class="mp-kpi-cta-stack">
          @if($memberSummary['is_lifetime'])
            <a href="{{ route('members.portal.certificate') }}" target="_blank" class="mp-kpi-btn-primary">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
              </svg>
              <span>Download Certificate</span>
            </a>
          @else
            <a href="{{ route('members.join', array_filter(['action' => 'renew', 'plan' => $memberSummary['renew_plan_id']])) }}" class="mp-kpi-btn-primary">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>
              </svg>
              <span>{{ $memberSummary['has_membership'] ? 'Renew Membership' : 'Apply for Membership' }}</span>
            </a>
          @endif

          <button type="button" class="mp-kpi-btn-secondary" onclick="openMpModal('paymentHistoryModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/>
              <path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/>
            </svg>
            <span>Payment &amp; Renewal History</span>
          </button>
        </div>
      </div>
    </section>

    {{-- ===== 3. FULL ACCESS BENEFITS (Immediately After Top 4 Boxes) ===== --}}
    <section class="mp-section-card" aria-label="Full Access Benefits">
      <div class="mp-sec-head">
        <div>
          <h2 class="mp-sec-title">Full Access Member Benefits</h2>
          <p class="mp-sec-sub">Direct access to all IASSW member resources, credentials, grants, webinars, and media archives.</p>
        </div>
        <span class="mp-pill-green">&#10003; Full Member Access</span>
      </div>

      <div class="mp-benefits-grid">
        <a href="{{ url('/resources/search') }}" class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">Resource Hub &amp; Journals</span>
            <span class="mp-benefit-desc">Global standards, ethics &amp; PDFs</span>
          </div>
        </a>

        <a href="{{ $memberSummary['has_membership'] ? route('members.portal.certificate') : route('members.join') }}" @if($memberSummary['has_membership']) target="_blank" @endif class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">Joining Letter &amp; Certificate</span>
            <span class="mp-benefit-desc">Download official IASSW credentials</span>
          </div>
        </a>

        <a href="{{ url('/awards') }}" class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">Awards &amp; Recognition</span>
            <span class="mp-benefit-desc">Katherine Kendall Award &amp; honours</span>
          </div>
        </a>

        <a href="{{ url('/research-projects/funded-projects') }}" class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">IASSW Grants &amp; Projects</span>
            <span class="mp-benefit-desc">Seed funding &amp; collaborations</span>
          </div>
        </a>

        <a href="{{ url('/podcasts') }}" class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">Webinars &amp; Podcasts</span>
            <span class="mp-benefit-desc">Global social work dialogues</span>
          </div>
        </a>

        <a href="{{ url('/gallery') }}" class="mp-benefit">
          <span class="mp-benefit-ico">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          </span>
          <div>
            <span class="mp-benefit-title">Media Gallery &amp; Videos</span>
            <span class="mp-benefit-desc">SWESD photos, videos &amp; YouTube</span>
          </div>
        </a>
      </div>
    </section>

    {{-- ===== 4. THIRD SECTION: NEXT YEAR INVOICE + PROFILE/PASSWORD (LEFT) | UPDATES BOARD (RIGHT) ===== --}}
    @php
      $renYr = (int) ($memberSummary['renewal_year'] ?? (now()->year + 1));
      $dueDateStr = $memberSummary['expiry_date']
          ? $memberSummary['expiry_date']->format('d/m/y')
          : 'Dec 31, ' . ($renYr - 1);
      $proformaNum = $memberSummary['proforma_number'] ?? ('IASSWS-' . $renYr . '-' . ($armMember?->arm_member_id ?: $user->id));
    @endphp
    <div class="mp-two-col">
      {{-- LEFT COLUMN: Next Year Invoice Card + View Profile & Change Password Cards --}}
      <div class="mp-left-stack">
        {{-- Card A: Next Year Invoice (Pro-Forma) --}}
        <section class="mp-card-v3" aria-label="Next Year Invoice">
          <div class="mp-inv-badges">
            @if($memberSummary['is_lifetime'])
              <span class="mp-inv-pill-green">Lifetime Standing</span>
            @elseif($memberSummary['has_membership'])
              <span class="mp-inv-pill-amber">Pro-Forma Ready</span>
            @else
              <span class="mp-inv-pill-amber">Application Ready</span>
            @endif
            <span class="mp-inv-pill-id">#{{ $proformaNum }}</span>
          </div>

          @if($memberSummary['is_lifetime'])
            <h2 class="mp-inv-title">Lifetime Membership Standing</h2>
            <p class="mp-inv-sub">
              <strong>Permanent Full Access</strong> &bull; {{ $memberSummary['plan_name'] }} ({{ $memberSummary['tier_label'] }})
            </p>
          @elseif($memberSummary['has_membership'])
            <h2 class="mp-inv-title">Next Year Invoice ({{ $renYr }})</h2>
            <p class="mp-inv-sub">
              Renewal Period: <strong>Jan 1, {{ $renYr }} &ndash; Dec 31, {{ $renYr }}</strong> &bull; {{ $memberSummary['plan_name'] }} ({{ $memberSummary['tier_label'] }})
            </p>
          @else
            <h2 class="mp-inv-title">Membership Renewal &amp; Billing</h2>
            <p class="mp-inv-sub">
              Activate your IASSW membership to unlock annual calendar-year invoicing and pro-forma receipts.
            </p>
          @endif

          @if($memberSummary['has_membership'] && !$memberSummary['is_lifetime'])
            <div class="mp-amount-box">
              <span class="mp-amount-lbl">Amount Due</span>
              <div class="mp-amount-val">
                <strong>${{ number_format((float) $memberSummary['fee'], 2) }}</strong>
                <span>{{ strtoupper($memberSummary['currency'] ?? 'USD') }}</span>
              </div>
              <span class="mp-amount-due">Due by {{ $dueDateStr }}</span>
            </div>
          @elseif($memberSummary['is_lifetime'])
            <div class="mp-amount-box">
              <span class="mp-amount-lbl">Renewal Balance</span>
              <div class="mp-amount-val">
                <strong>$0.00</strong>
                <span>USD</span>
              </div>
              <span class="mp-amount-due" style="color:#15803d;">Paid in Full (Lifetime)</span>
            </div>
          @endif

          <div class="mp-inv-actions">
            @if($memberSummary['has_membership'] && !$memberSummary['is_lifetime'])
              <a href="{{ route('members.portal.next-year-invoice') }}" target="_blank" class="mp-inv-btn mp-inv-btn--outline">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
                </svg>
                <span>View / Download {{ $renYr }} Invoice PDF</span>
              </a>
              <a href="{{ route('members.join', array_filter(['action' => 'renew', 'plan' => $memberSummary['renew_plan_id']])) }}" class="mp-inv-btn mp-inv-btn--blue">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
                <span>Pay Invoice Now</span>
              </a>
            @elseif($memberSummary['is_lifetime'])
              <a href="{{ route('members.portal.certificate') }}" target="_blank" class="mp-inv-btn mp-inv-btn--blue">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
                <span>Download Certificate</span>
              </a>
            @else
              <a href="{{ route('members.join') }}" class="mp-inv-btn mp-inv-btn--blue">
                <span>Apply for Membership</span>
              </a>
            @endif

            <button type="button" class="mp-inv-btn mp-inv-btn--soft" onclick="openMpModal('invoiceHistoryModal')">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>
              </svg>
              <span>View Invoice &amp; Payment History</span>
            </button>
          </div>
        </section>

        {{-- Card B & C: View Profile & Change Password Side-by-Side --}}
        <div class="mp-acct-grid">
          <section class="mp-acct-card" aria-label="View Profile">
            <span class="mp-acct-ico mp-acct-ico--blue" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M15 8h2"/><path d="M15 12h2"/><path d="M7 16h10"/>
              </svg>
            </span>
            <h3 class="mp-acct-title">View Profile</h3>
            <p class="mp-acct-desc">
              Review or update your contact details, primary representative, institution, country, and billing address.
            </p>
            <button type="button" class="mp-acct-btn mp-acct-btn--navy" onclick="openMpModal('profileModal')">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/>
              </svg>
              <span>View / Edit Profile</span>
            </button>
          </section>

          <section class="mp-acct-card" aria-label="Change Password">
            <span class="mp-acct-ico mp-acct-ico--amber" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
            </span>
            <h3 class="mp-acct-title">Change Password</h3>
            <p class="mp-acct-desc">
              Keep your IASSW member account secure with a strong password and quick account verification.
            </p>
            <button type="button" class="mp-acct-btn mp-acct-btn--gold" onclick="openMpModal('passwordModal')">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>
              </svg>
              <span>Change Password</span>
            </button>
          </section>
        </div>

        {{-- Compact Quick Tools Strip for Wire Proof, Applications, Certificate & Secretariat --}}
        <div class="mp-quick-strip" aria-label="Additional Member Tools">
          <button type="button" class="mp-quick-link" onclick="openMpModal('wireUploadModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.1" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <span>Upload Wire Proof</span>
          </button>
          <button type="button" class="mp-quick-link" onclick="openMpModal('applicationsModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.1" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <span>Applications &amp; Status</span>
            <span class="mp-quick-pill">{{ $applications->count() + $wireProofs->count() }}</span>
          </button>
          @if($memberSummary['has_membership'])
            <a href="{{ route('members.portal.certificate') }}" target="_blank" class="mp-quick-link">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.1" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
              <span>Joining Certificate</span>
            </a>
          @endif
          <a href="mailto:hello@iassw-aiets.org" class="mp-quick-link">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.1" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <span>Secretariat Support</span>
          </a>
        </div>
      </div>

      {{-- RIGHT COLUMN: Live Website Feed — Updates Board --}}
      <section class="mp-card-v3" aria-label="Updates Board">
        <div class="mp-feed-head">
          <div>
            <div class="mp-feed-kicker">
              <span class="mp-feed-dot" aria-hidden="true"></span>
              <span>Live Website Feed</span>
            </div>
            <h2 class="mp-feed-title">Updates Board</h2>
            <p class="mp-feed-sub">7 most recent publications &amp; announcements on IASSW-AIETS</p>
          </div>
          <span class="mp-feed-count">{{ $latestUpdates->count() }} Latest</span>
        </div>

        <div class="mp-feed-list">
          @forelse($latestUpdates as $upd)
            @php
              $toneClass = match($upd['tone'] ?? 'blue') {
                  'amber' => 'mp-feed-tag--amber',
                  'purple' => 'mp-feed-tag--purple',
                  default => 'mp-feed-tag--blue',
              };
            @endphp
            <a href="{{ $upd['url'] }}" class="mp-feed-card">
              <div class="mp-feed-card-top">
                <span class="mp-feed-tag {{ $toneClass }}">{{ $upd['badge'] }}</span>
                <span class="mp-feed-date">{{ $upd['date'] }}</span>
              </div>
              <h3 class="mp-feed-card-title">{{ \Illuminate\Support\Str::limit($upd['title'], 95) }}</h3>
              @if(!empty($upd['excerpt']))
                <p class="mp-feed-card-excerpt">{{ $upd['excerpt'] }}</p>
              @endif
              <span class="mp-feed-read">Read Update &rarr;</span>
            </a>
          @empty
            <div class="mp-empty">No recent website updates published yet.</div>
          @endforelse
        </div>
      </section>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 1: INVOICE HISTORY (Opens ONLY on click!)
     ============================================================ --}}
<div class="mp-modal-bg" id="invoiceHistoryModal" onclick="closeMpModal('invoiceHistoryModal', event)">
  <div class="mp-modal mp-modal--wide" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Invoice History &amp; Receipts</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('invoiceHistoryModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      @if($memberSummary['has_membership'] && !$memberSummary['is_lifetime'])
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px 16px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;margin-bottom:16px;">
          <div style="font-size:13px;color:#0c4a6e;">
            <strong>Next-Year Proforma Invoice:</strong> Ready for institutional processing &amp; renewal.
          </div>
          <a href="{{ route('members.portal.next-year-invoice') }}" target="_blank" class="mp-btn mp-btn-primary" style="padding:7px 13px;font-size:12.5px;">
            Download Next-Year Invoice &rarr;
          </a>
        </div>
      @endif

      <div class="mp-tbl-wrap">
        <table class="mp-tbl">
          <thead>
            <tr>
              <th>Invoice #</th>
              <th>Issue Date</th>
              <th>Amount</th>
              <th>Status</th>
              <th style="text-align:right;">Receipt</th>
            </tr>
          </thead>
          <tbody>
            @forelse($allInvoices as $inv)
              <tr>
                <td class="mp-mono">{{ $inv->invoice_number }}</td>
                <td style="white-space:nowrap;">{{ $inv->invoice_date ? date('d/m/y', strtotime($inv->invoice_date)) : ($inv->issue_date ? date('d/m/y', strtotime($inv->issue_date)) : '—') }}</td>
                <td style="font-weight:700;color:#166534;white-space:nowrap;">${{ number_format((float) ($inv->total ?? $inv->total_amount ?? 0), 2) }} {{ $inv->currency ?? 'USD' }}</td>
                <td><span class="mp-badge mp-badge--green">PAID</span></td>
                <td style="text-align:right;">
                  <a href="{{ route('members.portal.invoice-pdf', $inv->id) }}" target="_blank" class="mp-btn mp-btn-outline" style="padding:5px 11px;font-size:12px;text-decoration:none;display:inline-block;">View PDF</a>
                </td>
              </tr>
            @empty
              <tr><td colspan="5"><div class="mp-empty">No electronic invoices recorded yet. Invoices appear automatically once a payment is completed.</div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 2: PAYMENT & RENEWAL HISTORY (Opens on click)
     ============================================================ --}}
<div class="mp-modal-bg" id="paymentHistoryModal" onclick="closeMpModal('paymentHistoryModal', event)">
  <div class="mp-modal mp-modal--wide" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Payment &amp; Renewal History</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('paymentHistoryModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      <div class="mp-tbl-wrap">
        <table class="mp-tbl">
          <thead>
            <tr>
              <th>Date</th>
              <th>Membership Plan</th>
              <th>Method &amp; Reference</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($paymentHistory as $ph)
              <tr>
                <td style="white-space:nowrap;">{{ $ph['date'] }}</td>
                <td style="font-weight:600;">{{ $ph['plan'] }}</td>
                <td>
                  <div>{{ $ph['method'] }}</div>
                  <div class="mp-mono">{{ $ph['ref'] }}</div>
                </td>
                <td style="font-weight:700;color:{{ $ph['is_paid'] ? '#166534' : '#0f172a' }};white-space:nowrap;">
                  ${{ number_format($ph['amount'], 2) }} {{ $ph['currency'] }}
                </td>
                <td>
                  <span class="mp-badge {{ $ph['is_paid'] ? 'mp-badge--green' : 'mp-badge--amber' }}">{{ $ph['status'] }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="5"><div class="mp-empty">No payment or renewal history recorded yet.</div></td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 3: UPLOAD BANK / WIRE TRANSFER PROOF
     ============================================================ --}}
<div class="mp-modal-bg" id="wireUploadModal" onclick="closeMpModal('wireUploadModal', event)">
  <div class="mp-modal" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Upload Bank / Wire Transfer Proof</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('wireUploadModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      <p style="margin:0 0 14px;font-size:13px;color:#475569;line-height:1.5;">
        Submit your wire transfer details and slip below. Once verified by the Secretariat, your membership will renew automatically.
      </p>
      <form method="POST" action="{{ route('members.portal.wire-proof') }}" enctype="multipart/form-data" class="mp-form-grid">
        @csrf
        <div style="grid-column:1 / -1;">
          <label class="mp-lbl">Membership Plan</label>
          <select name="membership_plan_id" class="mp-inp">
            @foreach($availablePlans as $ap)
              <option value="{{ $ap->id }}" @selected($memberSummary['renew_plan_id'] == $ap->id)>
                {{ $ap->name }} (Base ${{ number_format($ap->base_price, 0) }})
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="mp-lbl">Amount Paid (USD) *</label>
          <input type="number" step="0.01" min="1" name="amount" value="{{ old('amount', $memberSummary['fee'] ?: '') }}" required class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">Transfer Date *</label>
          <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" required class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">Bank Name *</label>
          <input type="text" name="bank_name" value="{{ old('bank_name') }}" placeholder="e.g. Amalgamated Bank / Chase Bank" required class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">Wire Reference / Txn ID *</label>
          <input type="text" name="transaction_reference" value="{{ old('transaction_reference') }}" placeholder="e.g. SWIFT-2026-9843" required class="mp-inp">
        </div>
        <div style="grid-column:1 / -1;">
          <label class="mp-lbl">Transfer Proof (PDF / JPG / PNG, max 5MB) *</label>
          <input type="file" name="proof_file" accept=".pdf,.jpg,.jpeg,.png,.webp" required class="mp-inp" style="padding:7px;background:#f8fafc;">
        </div>
        <div style="grid-column:1 / -1;">
          <label class="mp-lbl">Notes (Optional)</label>
          <textarea name="notes" rows="2" placeholder="Invoice reference or school name..." class="mp-inp">{{ old('notes') }}</textarea>
        </div>
        <div style="grid-column:1 / -1;display:flex;justify-content:flex-end;gap:8px;margin-top:4px;">
          <button type="button" class="mp-btn mp-btn-outline" onclick="closeMpModal('wireUploadModal')">Cancel</button>
          <button type="submit" class="mp-btn mp-btn-primary">Submit Wire Proof</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 4: APPLICATIONS & WIRE PROOF STATUS
     ============================================================ --}}
<div class="mp-modal-bg" id="applicationsModal" onclick="closeMpModal('applicationsModal', event)">
  <div class="mp-modal mp-modal--wide" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Applications &amp; Wire Proof Status</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('applicationsModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      <div class="mp-tbl-wrap">
        <table class="mp-tbl">
          <thead>
            <tr>
              <th>Reference</th>
              <th>Details</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($applications as $app)
              <tr>
                <td class="mp-mono">{{ $app->application_number }}</td>
                <td>
                  <div style="font-weight:600;">{{ $app->membershipPlan->name ?? 'Membership' }}</div>
                  <div style="font-size:12px;color:#64748b;">{{ $app->country->flag_emoji ?? '' }} {{ $app->country->name ?? 'International' }}</div>
                </td>
                <td style="white-space:nowrap;">{{ $app->created_at ? $app->created_at->format('d/m/y') : '—' }}</td>
                <td style="font-weight:700;white-space:nowrap;">${{ number_format((float) $app->applied_total_amount, 2) }}</td>
                <td>
                  @if($app->status === 'approved')
                    <span class="mp-badge mp-badge--green">Approved</span>
                  @elseif($app->status === 'under_review')
                    <span class="mp-badge mp-badge--blue">Under Review</span>
                  @elseif($app->status === 'pending_payment')
                    <a href="{{ route('membership.checkout.review', $app->application_number) }}" class="mp-badge mp-badge--amber">Pay Now &rarr;</a>
                  @else
                    <span class="mp-badge mp-badge--amber">{{ ucfirst(str_replace('_', ' ', (string) $app->status)) }}</span>
                  @endif
                </td>
              </tr>
            @endforeach
            @foreach($wireProofs as $wp)
              <tr>
                <td class="mp-mono">{{ $wp->transaction_reference }}</td>
                <td>
                  <div style="font-weight:600;">Wire: {{ $wp->bank_name }}</div>
                  <a href="{{ $wp->proof_url }}" target="_blank" style="font-size:12px;color:#0284c7;font-weight:600;text-decoration:none;">View Uploaded Slip &rarr;</a>
                </td>
                <td style="white-space:nowrap;">{{ $wp->transfer_date ? $wp->transfer_date->format('d/m/y') : '—' }}</td>
                <td style="font-weight:700;white-space:nowrap;">${{ number_format((float) $wp->amount, 2) }} {{ $wp->currency }}</td>
                <td>
                  @if($wp->status === 'approved')
                    <span class="mp-badge mp-badge--green">Approved</span>
                  @elseif($wp->status === 'rejected')
                    <span class="mp-badge mp-badge--red">Rejected</span>
                  @else
                    <span class="mp-badge mp-badge--amber">Pending</span>
                  @endif
                </td>
              </tr>
            @endforeach
            @if($applications->isEmpty() && $wireProofs->isEmpty())
              <tr><td colspan="5"><div class="mp-empty">No applications or wire transfer proofs submitted yet.</div></td></tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 5: VIEW / UPDATE PROFILE
     ============================================================ --}}
<div class="mp-modal-bg" id="profileModal" onclick="closeMpModal('profileModal', event)">
  <div class="mp-modal" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Member Profile</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('profileModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      <div class="mp-kv-grid">
        <div><span>Email</span><strong>{{ $profileInfo['email'] }}</strong></div>
        <div><span>Membership ID</span><strong>{{ $memberSummary['membership_number'] ?: 'Pending' }}</strong></div>
        <div><span>Active Plan</span><strong>{{ $memberSummary['plan_name'] ?: 'Not Active' }}</strong></div>
        <div><span>Country</span><strong>{{ $memberSummary['country_flag'] }} {{ $profileInfo['country'] }}</strong></div>
        <div><span>Member Since</span><strong>{{ $profileInfo['member_since'] }}</strong></div>
        <div><span>Role</span><strong>{{ ucfirst($user->role ?? 'Member') }}</strong></div>
      </div>

      <form method="POST" action="{{ route('members.portal.profile') }}" style="display:flex;flex-direction:column;gap:12px;">
        @csrf
        <div>
          <label class="mp-lbl">Full Name *</label>
          <input type="text" name="name" value="{{ old('name', $profileInfo['name']) }}" required class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">School / Institution / Organisation</label>
          <input type="text" name="organization" value="{{ old('organization', $profileInfo['organization']) }}" placeholder="University or Organisation Name" class="mp-inp">
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
          <button type="button" class="mp-btn mp-btn-outline" onclick="closeMpModal('profileModal')">Close</button>
          <button type="submit" class="mp-btn mp-btn-primary">Save Profile</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- ============================================================
     MODAL 6: CHANGE PASSWORD
     ============================================================ --}}
<div class="mp-modal-bg" id="passwordModal" onclick="closeMpModal('passwordModal', event)">
  <div class="mp-modal" onclick="event.stopPropagation()">
    <div class="mp-modal-hdr">
      <h4>Change Password</h4>
      <button type="button" class="mp-modal-x" onclick="closeMpModal('passwordModal')">&times;</button>
    </div>
    <div class="mp-modal-bdy">
      <form method="POST" action="{{ route('members.portal.password') }}" style="display:flex;flex-direction:column;gap:13px;">
        @csrf
        <div>
          <label class="mp-lbl">Current Password *</label>
          <input type="password" name="current_password" required autocomplete="current-password" class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">New Password (min 8 characters) *</label>
          <input type="password" name="new_password" required minlength="8" autocomplete="new-password" class="mp-inp">
        </div>
        <div>
          <label class="mp-lbl">Confirm New Password *</label>
          <input type="password" name="new_password_confirmation" required minlength="8" autocomplete="new-password" class="mp-inp">
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px;">
          <button type="button" class="mp-btn mp-btn-outline" onclick="closeMpModal('passwordModal')">Cancel</button>
          <button type="submit" class="mp-btn mp-btn-primary">Update Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function initLiveClock() {
  const el = document.getElementById('mpLiveClock');
  if (!el) return;
  function tick() {
    const now = new Date();
    const d = now.toLocaleDateString(undefined, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    const t = now.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit' });
    el.textContent = d + ' • ' + t;
  }
  tick();
  setInterval(tick, 15000);
})();

function openMpModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add('open');
}
function closeMpModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.remove('open');
}
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.mp-modal-bg.open').forEach(m => m.classList.remove('open'));
  }
});
@if(session('open_modal'))
  document.addEventListener('DOMContentLoaded', function () {
    openMpModal(@json(session('open_modal')));
  });
@endif
</script>
@endsection
