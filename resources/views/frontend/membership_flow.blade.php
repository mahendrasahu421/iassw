@extends('layouts.master')
@section('title', 'Join or Renew Membership – IASSW AIETS')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  /* =========================================================
     IASSW Join / Renew Membership Flow (Figma-Aligned, Self-Contained)
     ========================================================= */
  :root {
    --mj-navy-950: #06152d;
    --mj-navy-900: #0a2540;
    --mj-blue-800: #0c4c81;
    --mj-blue-600: #0284c7;
    --mj-blue-500: #0ea5e9;
    --mj-sky-50: #f0f9ff;
    --mj-sky-100: #e0f2fe;
    --mj-sky-200: #bae6fd;
    --mj-amber-500: #d97706;
    --mj-amber-400: #f59e0b;
    --mj-amber-600: #b45309;
    --mj-green-600: #16a34a;
    --mj-green-50: #f0fdf4;
    --mj-slate-50: #f8fafc;
    --mj-slate-100: #f1f5f9;
    --mj-slate-200: #e2e8f0;
    --mj-slate-300: #cbd5e1;
    --mj-slate-500: #64748b;
    --mj-slate-600: #475569;
    --mj-slate-700: #334155;
    --mj-slate-900: #0f172a;
    --mj-radius-lg: 16px;
    --mj-radius-md: 12px;
    --mj-radius-sm: 8px;
  }

  .d-none {
    display: none !important;
  }

  /* Hero Section */
  .mj-hero {
    position: relative;
    background-color: var(--mj-navy-950);
    background-image:
      linear-gradient(108deg, rgba(6, 21, 45, 0.94) 0%, rgba(10, 37, 64, 0.88) 55%, rgba(12, 76, 129, 0.78) 100%),
      url('{{ asset("images/membership/bg-hero.jpg") }}');
    background-size: cover;
    background-position: center;
    padding: 72px 0 88px;
    color: #ffffff;
    overflow: hidden;
  }

  .mj-hero::after {
    content: "";
    position: absolute;
    inset: auto 0 0 0;
    height: 4px;
    background: linear-gradient(90deg, var(--mj-blue-600) 0%, var(--mj-amber-400) 50%, var(--mj-blue-600) 100%);
  }

  .mj-hero-inner {
    position: relative;
    z-index: 2;
    max-width: 820px;
  }

  .mj-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #e0f2fe;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 18px;
  }

  .mj-hero-title {
    margin: 0 0 14px;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.02em;
    color: #ffffff;
  }

  .mj-hero-subtitle {
    margin: 0 0 24px;
    font-size: 1.05rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.88);
    max-width: 720px;
  }

  .mj-hero-subtitle a {
    color: #7dd3fc;
    text-decoration: underline;
    font-weight: 600;
  }

  .mj-mode-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
  }

  .mj-mode-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    transition: all 0.2s ease;
  }

  .mj-mode-pill:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
  }

  .mj-mode-pill.active {
    background: var(--mj-amber-500);
    border-color: var(--mj-amber-400);
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(217, 119, 6, 0.35);
  }

  /* Breadcrumb Bar */
  .mj-breadcrumb-bar {
    background: var(--mj-slate-50);
    border-bottom: 1px solid var(--mj-slate-200);
    padding: 14px 0;
  }

  .mj-breadcrumb {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    color: var(--mj-slate-500);
  }

  .mj-breadcrumb a {
    color: var(--mj-slate-600);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
  }

  .mj-breadcrumb a:hover {
    color: var(--mj-blue-600);
  }

  .mj-breadcrumb .sep {
    color: var(--mj-slate-300);
  }

  .mj-breadcrumb .current {
    color: var(--mj-blue-800);
    font-weight: 700;
  }

  /* Main Flow Canvas */
  .mj-main-section {
    background: linear-gradient(180deg, #f1f5f9 0%, #f8fafc 45%, #ffffff 100%);
    padding: 36px 0 72px;
  }

  /* Stepper */
  .mj-stepper-card {
    background: #ffffff;
    border: 1px solid var(--mj-slate-200);
    border-radius: var(--mj-radius-lg);
    padding: 20px 24px;
    margin-bottom: 28px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
  }

  .mj-stepper-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    position: relative;
  }

  .mj-step-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: var(--mj-radius-md);
    background: var(--mj-slate-50);
    border: 1.5px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
    text-align: left;
  }

  .mj-step-item[data-clickable="false"] {
    cursor: default;
  }

  .mj-step-item.active {
    background: var(--mj-sky-50);
    border-color: var(--mj-blue-600);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.12);
  }

  .mj-step-item.completed {
    background: var(--mj-green-50);
    border-color: #bbf7d0;
  }

  .mj-step-num {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 13px;
    background: #ffffff;
    border: 2px solid var(--mj-slate-300);
    color: var(--mj-slate-500);
    transition: all 0.2s ease;
  }

  .mj-step-item.active .mj-step-num {
    background: var(--mj-blue-600);
    border-color: var(--mj-blue-600);
    color: #ffffff;
  }

  .mj-step-item.completed .mj-step-num {
    background: var(--mj-green-600);
    border-color: var(--mj-green-600);
    color: #ffffff;
  }

  .mj-step-meta {
    min-width: 0;
  }

  .mj-step-kicker {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--mj-slate-500);
    line-height: 1.2;
  }

  .mj-step-item.active .mj-step-kicker {
    color: var(--mj-blue-600);
  }

  .mj-step-item.completed .mj-step-kicker {
    color: var(--mj-green-600);
  }

  .mj-step-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--mj-slate-900);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Primary Card Shell (Figma Icon-Box Header Style) */
  .mj-card {
    background: #ffffff;
    border: 1px solid var(--mj-slate-200);
    border-radius: var(--mj-radius-lg);
    padding: 32px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
  }

  .mj-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
    flex-wrap: wrap;
  }

  .mj-card-title-wrap {
    display: flex;
    align-items: flex-start;
    gap: 16px;
  }

  .mj-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--mj-blue-600);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
    box-shadow: 0 6px 14px rgba(2, 132, 199, 0.25);
  }

  .mj-card-heading {
    margin: 0 0 4px;
    font-size: 1.45rem;
    font-weight: 800;
    color: var(--mj-slate-900);
    letter-spacing: -0.015em;
  }

  .mj-card-subheading {
    margin: 0;
    font-size: 0.95rem;
    color: var(--mj-slate-600);
    line-height: 1.5;
  }

  /* Country Search & Selector */
  .mj-country-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.35fr);
    gap: 24px;
    align-items: start;
  }

  .mj-picker-panel {
    background: var(--mj-slate-50);
    border: 1px solid var(--mj-slate-200);
    border-radius: var(--mj-radius-md);
    padding: 18px;
  }

  .mj-field-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--mj-slate-700);
    margin-bottom: 8px;
  }

  .mj-search-box {
    position: relative;
    margin-bottom: 10px;
  }

  .mj-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--mj-slate-500);
    font-size: 14px;
    pointer-events: none;
  }

  .mj-input,
  .mj-select,
  .mj-textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 14px;
    font-size: 14.5px;
    font-family: inherit;
    color: var(--mj-slate-900);
    background: #ffffff;
    border: 1.5px solid var(--mj-slate-300);
    border-radius: 10px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .mj-search-input {
    padding-left: 38px;
  }

  .mj-input:focus,
  .mj-select:focus,
  .mj-textarea:focus {
    outline: none;
    border-color: var(--mj-blue-600);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
  }

  .mj-country-list {
    max-height: 280px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid var(--mj-slate-200);
    border-radius: 10px;
    padding: 6px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .mj-country-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    padding: 9px 12px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: transparent;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    transition: all 0.15s ease;
  }

  .mj-country-option:hover {
    background: var(--mj-sky-50);
  }

  .mj-country-option.selected {
    background: var(--mj-sky-100);
    border-color: var(--mj-blue-500);
  }

  .mj-co-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .mj-co-iso-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 24px;
    padding: 0 6px;
    border-radius: 6px;
    background: var(--mj-slate-100);
    color: var(--mj-slate-700);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.04em;
    flex-shrink: 0;
  }

  .mj-country-option.selected .mj-co-iso-badge {
    background: var(--mj-blue-600);
    color: #ffffff;
  }

  .mj-co-name {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--mj-slate-900);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .mj-co-curr {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--mj-slate-500);
    flex-shrink: 0;
  }

  /* Sky-Blue Economic Tier Summary Panel (Figma Inner Box) */
  .mj-eco-panel {
    background: var(--mj-sky-50);
    border: 1px solid var(--mj-sky-200);
    border-radius: var(--mj-radius-md);
    padding: 24px;
  }

  .mj-eco-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--mj-sky-200);
    margin-bottom: 18px;
  }

  .mj-eco-identity {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .mj-eco-flag-box {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid var(--mj-sky-200);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
  }

  .mj-eco-country-name {
    margin: 0 0 2px;
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--mj-slate-900);
  }

  .mj-eco-country-codes {
    font-size: 12.5px;
    color: var(--mj-slate-600);
    font-weight: 600;
  }

  .mj-tier-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 800;
    background: var(--mj-sky-100);
    color: var(--mj-blue-800);
    border: 1px solid var(--mj-sky-200);
  }

  .mj-metrics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
  }

  .mj-metric-tile {
    background: #ffffff;
    border: 1px solid var(--mj-sky-200);
    border-radius: 10px;
    padding: 12px 14px;
  }

  .mj-metric-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--mj-slate-500);
    margin-bottom: 4px;
  }

  .mj-metric-value {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--mj-slate-900);
  }

  .mj-eco-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    color: var(--mj-slate-600);
    line-height: 1.5;
    margin-bottom: 20px;
  }

  .mj-eco-note i {
    color: var(--mj-blue-600);
    margin-top: 2px;
  }

  /* Buttons */
  .mj-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 10px;
    font-size: 14.5px;
    font-weight: 700;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    border: 1.5px solid transparent;
    transition: all 0.2s ease;
  }

  .mj-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    transform: none !important;
  }

  .mj-btn-primary {
    background: var(--mj-blue-600);
    color: #ffffff;
    box-shadow: 0 6px 16px rgba(2, 132, 199, 0.25);
  }

  .mj-btn-primary:hover:not(:disabled) {
    background: var(--mj-blue-800);
    transform: translateY(-1px);
  }

  .mj-btn-gold {
    background: var(--mj-amber-500);
    color: #ffffff;
    box-shadow: 0 6px 18px rgba(217, 119, 6, 0.28);
  }

  .mj-btn-gold:hover:not(:disabled) {
    background: var(--mj-amber-600);
    transform: translateY(-1px);
  }

  .mj-btn-outline {
    background: #ffffff;
    color: var(--mj-slate-700);
    border-color: var(--mj-slate-300);
  }

  .mj-btn-outline:hover:not(:disabled) {
    background: var(--mj-slate-50);
    border-color: var(--mj-slate-500);
  }

  .mj-actions-between {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-top: 24px;
  }

  /* Step 2: Plans Grid */
  .mj-country-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 999px;
    background: var(--mj-sky-50);
    border: 1px solid var(--mj-sky-200);
    font-size: 13px;
    font-weight: 600;
    color: var(--mj-blue-800);
  }

  .mj-chip-link {
    background: none;
    border: none;
    color: var(--mj-blue-600);
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
    font-size: 12.5px;
    padding: 0 0 0 4px;
  }

  .mj-plans-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    margin-top: 8px;
  }

  .mj-plan-card {
    position: relative;
    background: #ffffff;
    border: 1.5px solid var(--mj-slate-200);
    border-radius: var(--mj-radius-lg);
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
    transition: all 0.22s ease;
    overflow: hidden;
  }

  .mj-plan-card:hover {
    border-color: var(--mj-blue-500);
    box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    transform: translateY(-2px);
  }

  .mj-plan-card.selected {
    border-color: var(--mj-blue-600);
    box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18), 0 12px 26px rgba(2, 132, 199, 0.12);
    background: #fcfdff;
  }

  .mj-plan-accent {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
  }

  .mj-plan-featured-tag {
    position: absolute;
    top: 14px;
    right: 14px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fde68a;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .mj-plan-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    padding-right: 112px;
  }

  .mj-plan-thumb {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: var(--mj-slate-50);
    border: 1px solid var(--mj-slate-200);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
  }

  .mj-plan-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .mj-plan-tag {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--mj-blue-600);
    margin-bottom: 2px;
  }

  .mj-plan-name {
    margin: 0;
    font-size: 1.08rem;
    font-weight: 800;
    color: var(--mj-slate-900);
    line-height: 1.25;
  }

  .mj-plan-desc {
    font-size: 13.5px;
    color: var(--mj-slate-600);
    line-height: 1.5;
    margin: 0 0 16px;
  }

  .mj-price-box {
    background: var(--mj-sky-50);
    border: 1px solid var(--mj-sky-200);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 16px;
  }

  .mj-price-row {
    display: flex;
    align-items: baseline;
    gap: 8px;
    flex-wrap: wrap;
  }

  .mj-price-amount {
    font-size: 1.85rem;
    font-weight: 800;
    color: var(--mj-blue-800);
    letter-spacing: -0.02em;
  }

  .mj-price-freq {
    font-size: 13px;
    font-weight: 600;
    color: var(--mj-slate-600);
  }

  .mj-price-strike {
    font-size: 13px;
    color: var(--mj-slate-500);
    text-decoration: line-through;
    margin-left: 4px;
  }

  .mj-price-save {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 999px;
    background: #dcfce7;
    color: #166534;
    font-size: 11px;
    font-weight: 800;
  }

  .mj-price-source {
    font-size: 12px;
    font-weight: 600;
    color: var(--mj-slate-600);
    margin-top: 4px;
  }

  .mj-reg-fee-note {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--mj-amber-600);
    margin-top: 4px;
  }

  .mj-features-list {
    list-style: none;
    margin: 0 0 18px;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .mj-features-list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 13px;
    color: var(--mj-slate-700);
    line-height: 1.4;
  }

  .mj-features-list li i {
    color: var(--mj-green-600);
    margin-top: 3px;
    font-size: 12px;
    flex-shrink: 0;
  }

  .mj-voting-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--mj-slate-600);
    background: var(--mj-slate-100);
    padding: 5px 10px;
    border-radius: 6px;
    margin-bottom: 14px;
  }

  .mj-select-plan-btn {
    width: 100%;
    padding: 10px 16px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 700;
    font-family: inherit;
    border: 1.5px solid var(--mj-blue-600);
    background: #ffffff;
    color: var(--mj-blue-600);
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .mj-plan-card:hover .mj-select-plan-btn {
    background: var(--mj-sky-50);
  }

  .mj-plan-card.selected .mj-select-plan-btn {
    background: var(--mj-blue-600);
    color: #ffffff;
    border-color: var(--mj-blue-600);
  }

  /* Step 3: Form Builder UI */
  .mj-form-banner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    background: var(--mj-sky-50);
    border: 1px solid var(--mj-sky-200);
    border-radius: var(--mj-radius-md);
    padding: 18px 22px;
    margin-bottom: 24px;
  }

  .mj-plan-pill {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--mj-blue-600);
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 6px;
  }

  .mj-locked-price-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 10px;
    background: #ffffff;
    border: 1.5px solid #86efac;
    color: #166534;
    font-size: 15px;
    font-weight: 800;
  }

  .mj-form-section-box {
    background: var(--mj-slate-50);
    border: 1px solid var(--mj-slate-200);
    border-radius: var(--mj-radius-md);
    padding: 22px;
    margin-bottom: 22px;
  }

  .mj-section-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--mj-slate-200);
    font-size: 1rem;
    font-weight: 800;
    color: var(--mj-slate-900);
  }

  .mj-section-heading i {
    color: var(--mj-blue-600);
  }

  .mj-grid-12 {
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 16px;
  }

  .mj-col-12 { grid-column: span 12; }
  .mj-col-9  { grid-column: span 9; }
  .mj-col-6  { grid-column: span 6; }
  .mj-col-3  { grid-column: span 3; }

  .mj-req {
    color: #dc2626;
    margin-left: 2px;
  }

  .mj-help {
    font-size: 12px;
    color: var(--mj-slate-500);
    margin-top: 5px;
    line-height: 1.4;
  }

  .mj-choice-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    background: #ffffff;
    border: 1px solid var(--mj-slate-200);
    border-radius: 10px;
    padding: 12px 14px;
  }

  .mj-choice-label {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 14px;
    color: var(--mj-slate-800);
    cursor: pointer;
    line-height: 1.45;
  }

  .mj-choice-label input {
    margin-top: 3px;
    accent-color: var(--mj-blue-600);
    width: 16px;
    height: 16px;
    flex-shrink: 0;
  }

  .mj-file-drop {
    background: #ffffff;
    border: 1.5px dashed var(--mj-blue-500);
    border-radius: 10px;
    padding: 14px 16px;
    transition: background 0.2s ease;
  }

  .mj-file-drop:hover {
    background: var(--mj-sky-50);
  }

  .mj-divider-block {
    padding-top: 8px;
    border-bottom: 2px solid var(--mj-sky-200);
    padding-bottom: 6px;
    margin-top: 4px;
  }

  .mj-divider-block h4 {
    margin: 0;
    font-size: 1rem;
    font-weight: 800;
    color: var(--mj-blue-800);
  }

  .mj-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 10px;
    font-size: 13.5px;
    line-height: 1.5;
    margin-bottom: 18px;
  }

  .mj-alert-danger {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
  }

  .mj-alert-info {
    background: var(--mj-sky-50);
    border: 1px solid var(--mj-sky-200);
    color: var(--mj-blue-800);
  }

  .mj-alert-amber {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
  }

  .mj-loader-box {
    text-align: center;
    padding: 40px 20px;
    color: var(--mj-slate-600);
  }

  .mj-spinner {
    display: inline-block;
    width: 34px;
    height: 34px;
    border: 3.5px solid var(--mj-sky-200);
    border-top-color: var(--mj-blue-600);
    border-radius: 50%;
    animation: mjSpin 0.8s linear infinite;
    margin-bottom: 10px;
  }

  @keyframes mjSpin {
    to { transform: rotate(360deg); }
  }

  /* Bottom Secretariat & FAQs (Figma Match) */
  .mj-faq-section {
    background: #ffffff;
    padding: 56px 0 72px;
    border-top: 1px solid var(--mj-slate-200);
  }

  .mj-faq-header {
    text-align: center;
    max-width: 680px;
    margin: 0 auto 32px;
  }

  .mj-faq-header h2 {
    margin: 0 0 8px;
    font-size: 2rem;
    font-weight: 800;
    color: var(--mj-slate-900);
  }

  .mj-faq-header p {
    margin: 0;
    color: var(--mj-slate-500);
    font-size: 0.98rem;
  }

  .mj-faq-stack {
    max-width: 920px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .mj-faq-card {
    background: #eef6fd;
    border: 1px solid var(--mj-sky-200);
    border-radius: 12px;
    padding: 20px 24px;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
  }

  .mj-faq-card h4 {
    margin: 0 0 6px;
    font-size: 0.98rem;
    font-weight: 800;
    color: var(--mj-slate-900);
  }

  .mj-faq-card p {
    margin: 0;
    font-size: 0.92rem;
    color: var(--mj-slate-600);
    line-height: 1.55;
  }

  .mj-faq-card a {
    color: var(--mj-blue-600);
    font-weight: 600;
  }

  .mj-plans-grid > *,
  .mj-grid-12 > *,
  .mj-stepper-grid > *,
  .mj-country-layout > * {
    min-width: 0;
  }

  .mj-subcat-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 22px;
  }

  .mj-subcat-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 14px;
  }

  .mj-subcat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
  }

  .mj-subcat-grid--stacked {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .mj-subcat-card {
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    padding: 15px 18px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.22s ease;
    opacity: 1;
  }

  .mj-subcat-grid--stacked .mj-subcat-card {
    flex-direction: row;
    align-items: center;
    gap: 16px;
  }

  .mj-subcat-card.unmatched {
    opacity: 0.56;
    border-color: #e2e8f0;
    background: #f8fafc;
  }

  .mj-subcat-card.active {
    border: 2px solid #0284c7;
    background: #f0f9ff;
    box-shadow: 0 8px 22px rgba(2, 132, 199, 0.16);
    opacity: 1;
  }

  .mj-subcat-price-wrap {
    text-align: right;
    flex-shrink: 0;
  }

  .mj-subcat-radio {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    background: #ffffff;
    color: #ffffff;
    font-size: 11px;
    flex-shrink: 0;
    transition: all 0.2s ease;
  }

  .mj-subcat-card.active .mj-subcat-radio {
    border-color: #0284c7;
    background: #0284c7;
  }

  @media (max-width: 640px) {
    .mj-subcat-grid--stacked .mj-subcat-card {
      flex-direction: column;
      align-items: flex-start;
    }
    .mj-subcat-price-wrap {
      text-align: left;
    }
  }

  .mj-subcat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 8px;
  }

  .mj-subcat-code {
    background: #0f172a;
    color: #ffffff;
    font-size: 0.74rem;
    font-weight: 800;
    padding: 3px 9px;
    border-radius: 6px;
    letter-spacing: 0.4px;
  }

  .mj-subcat-card.active .mj-subcat-code {
    background: #0284c7;
  }

  .mj-subcat-match {
    font-size: 0.72rem;
    font-weight: 800;
    color: #047857;
    background: #dcfce7;
    padding: 3px 8px;
    border-radius: 999px;
  }

  .mj-subcat-name {
    font-size: 0.92rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 4px;
    line-height: 1.3;
  }

  .mj-subcat-tier {
    font-size: 0.78rem;
    color: #64748b;
    margin-bottom: 10px;
  }

  .mj-subcat-price {
    font-size: 1.25rem;
    font-weight: 800;
    color: #0c4c81;
  }

  @media (max-width: 900px) {
    .mj-subcat-grid {
      grid-template-columns: 1fr;
    }
  }

  /* Responsive Breakpoints */
  @media (max-width: 1100px) {
    .mj-plans-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .mj-country-layout {
      grid-template-columns: minmax(0, 1fr);
    }
    .mj-col-3 {
      grid-column: span 6;
    }
  }

  @media (max-width: 768px) {
    .mj-hero {
      padding: 48px 0 56px;
      overflow-x: clip;
    }
    .mj-main-section {
      overflow-x: clip;
    }
    .mj-card {
      padding: 20px 16px;
      min-width: 0;
    }
    .mj-stepper-card {
      padding: 14px;
    }
    .mj-stepper-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 8px;
    }
    .mj-step-item {
      padding: 8px 10px;
      gap: 8px;
    }
    .mj-plans-grid {
      grid-template-columns: minmax(0, 1fr) !important;
    }
    .mj-metrics-grid {
      grid-template-columns: minmax(0, 1fr);
    }
    .mj-col-9,
    .mj-col-6,
    .mj-col-3 {
      grid-column: span 12;
    }
  }

  @media (max-width: 480px) {
    .mj-stepper-grid {
      grid-template-columns: minmax(0, 1fr);
    }
  }
</style>
@endpush

@section('content')
@php
    $selCat = $selectedCountry->economicCategory ?? null;
    $gdpPerCap = $selectedEcoRows['gdp_per_capita']->indicator_value ?? ($selectedCountry->latestEconomicData->indicator_value ?? null);
    $pppVal = $selectedEcoRows['ppp']->indicator_value ?? null;
    $ecoYear = $selectedEcoRows['gdp_per_capita']->indicator_year ?? ($selectedCountry->latestEconomicData->indicator_year ?? null);
    $tierMultiplier = $selCat ? (float) $selCat->price_multiplier : 1.0;
    $tierBg = $selCat->badge_bg ?? '#e0f2fe';
    $tierColor = $selCat->badge_color ?? '#0c4c81';
    $activeMode = $actionMode ?? 'join';
@endphp

<!-- =========================================================
     1. HERO HEADER
     ========================================================= -->
<section class="site-hero mj-hero">
  <div class="container site-hero__frame">
    <div class="mj-hero-inner site-hero__copy">
      <div class="mj-hero-badge site-hero__badge">
        <i class="fa-solid fa-earth-americas"></i>
        <span>Global Solidarity &bull; Equitable Pricing</span>
      </div>
      <h1 class="mj-hero-title">Join or Renew Your IASSW Membership</h1>
      <p class="mj-hero-subtitle">
        Connect with over 500 schools of social work, educators, and researchers across 80+ nations. Membership runs on a calendar year (January–December), with fees fairly calibrated to your country’s economic classification. For alternate payment arrangements or group invoices, contact <a href="mailto:secretary25@iassw-aiets.org">secretary25@iassw-aiets.org</a>.
      </p>

      <div class="mj-mode-bar">
        <button type="button" class="mj-mode-pill {{ $activeMode === 'join' ? 'active' : '' }}" data-mode-btn="join" onclick="setMembershipMode('join')">
          <i class="fa-solid fa-user-plus"></i> New Application
        </button>
        <button type="button" class="mj-mode-pill {{ $activeMode === 'renew' ? 'active' : '' }}" data-mode-btn="renew" onclick="setMembershipMode('renew')">
          <i class="fa-solid fa-rotate"></i> Renew Membership
        </button>
        <a href="{{ route('members.portal') }}" class="mj-mode-pill">
          <i class="fa-solid fa-id-card"></i> Member Portal
        </a>
      </div>
    </div>
  </div>
</section>

@include('partials.breadcrumb', [
    'items' => [
        ['label' => 'Members', 'url' => route('members')],
        ['label' => 'Join or Renew Membership'],
    ],
    'badge' => 'Membership Enrolment',
    'badgeIcon' => '📝',
])

<!-- =========================================================
     3. DYNAMIC MEMBERSHIP WIZARD
     ========================================================= -->
<section class="mj-main-section" id="membershipFlowApp">
  <div class="container">

    @if(in_array($activeMode, ['bulk', 'multiyear', 'renew'], true))
      <div class="mj-alert mj-alert-amber" id="modeNoticeBanner">
        <i class="fa-solid fa-circle-info" style="margin-top:3px;"></i>
        <div>
          @if($activeMode === 'renew')
            <strong>Renewal Mode:</strong> Complete your country & plan selection below using your registered member email address so our system links the renewal directly to your existing IASSW profile, or sign in via the <a href="{{ route('members.portal') }}" style="color:#92400e;font-weight:700;">Member Portal</a>.
          @elseif($activeMode === 'bulk')
            <strong>Institutional &amp; Bulk Enrolment:</strong> Select your country and School/Affiliate plan below to submit an institutional application, or email your member roster to <a href="mailto:secretariat@iassw-aiets.org" style="color:#92400e;font-weight:700;">secretariat@iassw-aiets.org</a> for consolidated institutional invoicing.
          @elseif($activeMode === 'multiyear')
            <strong>Multi-Year Renewal Enquiry:</strong> Select your membership category and complete the application below; for 2–20 year multi-year billing or permanent membership, select <strong>Individual Life Membership</strong> or contact the Secretariat for custom multi-year invoices.
          @endif
        </div>
      </div>
    @else
      <div class="mj-alert mj-alert-amber d-none" id="modeNoticeBanner">
        <i class="fa-solid fa-rotate" style="margin-top:3px;"></i>
        <div>
          <strong>Renewal Mode:</strong> Use your existing member email address on Step 3 so your renewal connects seamlessly to your profile, or visit the <a href="{{ route('members.portal') }}" style="color:#92400e;font-weight:700;">Member Portal</a>.
        </div>
      </div>
    @endif

    @php
      $activeStep = (int) ($pageStep ?? 1);
      $activePlanSlug = $selectedPlan->slug ?? ($preselectedPlan->slug ?? '');
    @endphp

    <!-- =====================================================
         STEP 1: CHOOSE MEMBERSHIP PLAN FIRST (DEDICATED PAGE)
         ===================================================== -->
    <div id="stepPane1" class="step-pane {{ $activeStep !== 1 ? 'd-none' : '' }}">
      <div class="mj-card">
        <div class="mj-card-header">
          <div class="mj-card-title-wrap">
            <div class="mj-icon-box"><i class="fa-solid fa-award"></i></div>
            <div>
              <h2 class="mj-card-heading">Step 1: Choose Your Membership Plan</h2>
              <p class="mj-card-subheading">
                Select a membership plan below to open its details, view GDP-tiered categories &amp; prices, and choose your country.
              </p>
            </div>
          </div>
        </div>

        <div class="mj-plans-grid" id="plansContainer">
          @foreach($plansWithPricing as $plan)
            @php
              $planUrl = route('members.join.plan', array_filter([
                'planSlug' => $plan->slug,
                'action' => $activeMode !== 'join' ? $activeMode : null,
                'country' => !empty($memberPrefill['country_iso2']) && $activeMode === 'renew' ? $memberPrefill['country_iso2'] : null,
              ]));
            @endphp
            <div
              class="mj-plan-card plan-card-choice {{ ($preselectedPlanId ?? null) == $plan->id ? 'selected' : '' }}"
              data-plan-id="{{ $plan->id }}"
              data-plan-slug="{{ $plan->slug }}"
              data-plan-name="{{ $plan->name }}"
              data-plan-url="{{ $planUrl }}"
              onclick="window.location.href='{{ $planUrl }}'"
            >
              <div class="mj-plan-accent" style="background: {{ $plan->color ?? '#0284c7' }};"></div>

              @if($plan->is_featured)
                <span class="mj-plan-featured-tag">Recommended</span>
              @endif

              <div>
                <div class="mj-plan-head">
                  <div class="mj-plan-thumb">
                    @if(!empty($plan->image) && file_exists(public_path('images/membership/' . $plan->image)))
                      <img src="{{ asset('images/membership/' . $plan->image) }}" alt="{{ $plan->name }}">
                    @else
                      <i class="{{ $plan->icon ?: 'fa-solid fa-id-badge' }}" style="color:{{ $plan->color ?? '#0284c7' }};font-size:20px;"></i>
                    @endif
                  </div>
                  <div>
                    @if(!empty($plan->tag))
                      <div class="mj-plan-tag">{{ $plan->tag }}</div>
                    @endif
                    <h3 class="mj-plan-name">{{ $plan->name }}</h3>
                  </div>
                </div>

                <p class="mj-plan-desc">{{ $plan->description }}</p>

                <div style="display:inline-flex;align-items:center;gap:6px;background:#f0f9ff;color:#0369a1;border:1px solid #bae6fd;border-radius:8px;padding:6px 11px;font-size:0.78rem;font-weight:700;margin-bottom:12px;">
                  <i class="fa-solid fa-clock"></i>
                  <span>{{ $plan->billing_frequency === 'lifetime' ? 'Lifetime Membership' : ucfirst($plan->billing_frequency) . ' Plan' }} &bull; GDP-Tiered Categories</span>
                </div>

                @if(!empty($plan->voting_rights))
                  <div class="mj-voting-pill">
                    <i class="fa-solid fa-scale-balanced"></i>
                    <span>{{ $plan->voting_rights }}</span>
                  </div>
                @endif

                <ul class="mj-features-list">
                  @foreach($plan->features as $feat)
                    <li>
                      <i class="fa-solid fa-circle-check"></i>
                      <span>{{ $feat->feature_text }}</span>
                    </li>
                  @endforeach
                </ul>
              </div>

              <a
                href="{{ $planUrl }}"
                class="mj-select-plan-btn select-plan-btn"
                style="text-decoration:none;text-align:center;"
                onclick="event.stopPropagation();"
              >
                View Categories &amp; Select →
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- =====================================================
         STEP 2: PLAN CATEGORIES & PRICING + COUNTRY DROPDOWN (DEDICATED PAGE)
         ===================================================== -->
    <div id="stepPane2" class="step-pane {{ $activeStep !== 2 ? 'd-none' : '' }}">
      <div class="mj-card">
        <div class="mj-card-header">
          <div class="mj-card-title-wrap">
            <div class="mj-icon-box"><i class="fa-solid fa-tags"></i></div>
            <div>
              <h2 class="mj-card-heading">Step 2: Plan Categories, Pricing &amp; Country</h2>
              <p class="mj-card-subheading" id="step2PlanDesc">
                Review the categories and prices under this plan, then select your country from the dropdown below.
              </p>
            </div>
          </div>
          <div class="mj-country-chip">
            <i class="fa-solid fa-award"></i>
            <span>Plan: <strong id="step2SelectedPlanName">{{ $selectedPlan->name ?? 'Select a Plan' }}</strong></span>
            <a href="{{ route('members.join') }}" class="mj-chip-link" style="text-decoration:none;">Change Plan</a>
          </div>
        </div>

      
        <div class="mj-country-layout">
          <!-- Left: Country Dropdown Selector -->
          <div class="mj-picker-panel">
            <label for="countrySelect" class="mj-field-label">Select Your Country <span class="mj-req">*</span></label>
            <select id="countrySelect" class="mj-select" style="margin-bottom: 14px; font-weight: 600;">
              <option value="" {{ empty($hasExplicitCountry) ? 'selected' : '' }}>-- Select Your Country --</option>
              @foreach($countries as $c)
                <option value="{{ $c->id }}" data-iso="{{ $c->iso2 }}" {{ !empty($hasExplicitCountry) && $selectedCountry && $c->id == $selectedCountry->id ? 'selected' : '' }}>
                  {{ $c->name }} ({{ $c->iso2 }} • {{ $c->currency_code }})
                </option>
              @endforeach
            </select>

            <label for="countrySearchInput" class="mj-field-label" style="margin-top:6px;">Or Quick Search Country</label>
            <div class="mj-search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input
                type="text"
                id="countrySearchInput"
                class="mj-input mj-search-input"
                placeholder="Type e.g. India, United States, Kenya..."
                autocomplete="off"
              >
            </div>

            <div class="mj-country-list" id="countryDropdownList" role="listbox" aria-label="Countries" style="max-height: 245px;">
              @foreach($countries as $c)
                <button
                  type="button"
                  class="mj-country-option {{ !empty($hasExplicitCountry) && $selectedCountry && $c->id == $selectedCountry->id ? 'selected' : '' }}"
                  data-country-id="{{ $c->id }}"
                  data-iso="{{ $c->iso2 }}"
                  data-search="{{ strtolower($c->name . ' ' . $c->iso2 . ' ' . $c->iso3 . ' ' . $c->currency_code) }}"
                  onclick="selectCountryOption({{ $c->id }})"
                >
                  <span class="mj-co-left">
                    <span class="mj-co-iso-badge">{{ $c->iso2 }}</span>
                    <span class="mj-co-name">{{ $c->name }}</span>
                  </span>
                  <span class="mj-co-curr">{{ $c->currency_code }}</span>
                </button>
              @endforeach
            </div>
            <div id="countryNoMatch" class="mj-help d-none" style="padding:10px;text-align:center;">
              No matching countries found. Try another spelling or ISO code.
            </div>
          </div>

          <!-- Right: Categories & Prices inside the selected Plan + Actions -->
          <div>
            <div id="step2SubcatBox" class="mj-subcat-box" style="margin-bottom: 18px;">
              <div class="mj-subcat-head">
                <div>
                  <h3 class="mj-section-heading" style="margin-bottom:2px;">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Available Categories &amp; Prices in This Plan</span>
                  </h3>
                  <p class="mj-help" style="margin:0;" id="step2SubcatNote">
                    Select your country on the left to automatically select your eligible plan category &amp; fee.
                  </p>
                </div>
                <span class="mj-plan-pill" id="step2MatchedSubcatBadge" style="margin:0;">Select Country First</span>
              </div>
              <div id="step2SubcatGrid" class="mj-subcat-grid mj-subcat-grid--stacked"></div>
            </div>

            <div id="step2CountryHint" class="mj-help {{ !empty($hasExplicitCountry) ? 'd-none' : '' }}" style="margin-bottom: 10px; color: #b45309; font-weight: 600;">
              <i class="fa-solid fa-circle-info"></i> Please select your country to unlock your matching plan and continue.
            </div>

            <div class="mj-actions-between" style="margin-top: 8px; padding-top: 16px; border-top: 1px solid var(--mj-slate-200);">
              <a href="{{ route('members.join') }}" class="mj-btn mj-btn-outline" style="text-decoration:none;">
                <i class="fa-solid fa-arrow-left"></i> Back to Plans
              </a>
              <button type="button" id="btnStep2Continue" class="mj-btn mj-btn-primary" onclick="goToApplyPage()" {{ empty($hasExplicitCountry) ? 'disabled' : '' }}>
                <span>Continue to Application Form</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- =====================================================
         STEP 3: DYNAMIC APPLICATION FORM (DEDICATED PAGE)
         ===================================================== -->
    <div id="stepPane3" class="step-pane {{ $activeStep !== 3 ? 'd-none' : '' }}">
      <div class="mj-card">
        <div class="mj-form-banner">
          <div>
            <span class="mj-plan-pill" id="activeFormPlanBadge">Selected Membership</span>
            <h2 class="mj-card-heading" id="activeFormTitle" style="margin-bottom:2px;">Membership Application Form</h2>
            <p class="mj-card-subheading" id="activeFormCountryNote">
              Country rate locked for {{ $selectedCountry->name ?? 'United States' }}
            </p>
          </div>
          <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <span class="mj-locked-price-badge" id="formPriceBadge">
              <i class="fa-solid fa-lock"></i>
              <span id="formPriceText">Loading fee...</span>
            </span>
            <a href="{{ $activePlanSlug ? route('members.join.plan', array_filter(['planSlug' => $activePlanSlug, 'country' => $selectedCountry->iso2 ?? null, 'action' => $activeMode !== 'join' ? $activeMode : null])) : route('members.join') }}" class="mj-btn mj-btn-outline" style="padding:9px 14px;font-size:13px;text-decoration:none;">
              Change Country
            </a>
          </div>
        </div>

        @if(!empty($memberPrefill['has_prefill']))
          <div style="display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-radius:10px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:13.5px;margin-bottom:18px;line-height:1.45;">
            <i class="fa-solid fa-circle-check" style="margin-top:3px;color:#059669;"></i>
            <div>
              <strong>Saved Member Details Pre-Filled:</strong> Your profile and previous application details have been loaded below. Please review, update any changes if needed, and proceed to checkout.
            </div>
          </div>
        @endif

        <!-- Selected Subcategory Summary -->
        <div id="subcategoryShowcaseBox" class="mj-subcat-box">
          <div class="mj-subcat-head">
            <div>
              <h3 class="mj-section-heading" style="margin-bottom:2px;">
                <i class="fa-solid fa-tags"></i>
                <span>Selected Membership Category</span>
              </h3>
              <p class="mj-help" style="margin:0;" id="subcatSummaryNote">
                Based on your selected country, your applicable membership category is locked below.
              </p>
            </div>
            <span class="mj-plan-pill" id="matchedSubcatBadge" style="margin:0;">Selected Category</span>
          </div>
          <div id="subcatGridContainer" class="mj-subcat-grid mj-subcat-grid--stacked"></div>
        </div>

        <div id="formLoader" class="mj-loader-box d-none">
          <div class="mj-spinner"></div>
          <div style="font-weight:700;">Loading tailored application form schema...</div>
          <div class="mj-help">Fetching required plan fields and conditional sections.</div>
        </div>

        <div id="formErrorAlert" class="mj-alert mj-alert-danger d-none">
          <i class="fa-solid fa-triangle-exclamation" style="margin-top:3px;"></i>
          <div id="formErrorText"></div>
        </div>

        <form id="membershipAppForm" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="plan_id" id="formPlanId" value="{{ $preselectedPlanId ?? '' }}">
          <input type="hidden" name="country_id" id="formCountryId" value="{{ $selectedCountry->id ?? '' }}">
          <input type="hidden" name="form_version_id" id="formVersionId" value="">

          <!-- Primary Applicant Fallback Details (Hidden automatically when Form Builder fields exist) -->
          <div id="primaryApplicantFallbackSection" class="mj-form-section-box d-none">
            <h3 class="mj-section-heading">
              <i class="fa-solid fa-user-check"></i>
              <span>Primary Applicant &amp; Portal Account</span>
            </h3>

            <div class="mj-grid-12">
              <div class="mj-col-6">
                <label class="mj-field-label" for="appFirstName">First Name <span class="mj-req">*</span></label>
                <input type="text" id="appFirstName" name="first_name" class="mj-input" required placeholder="e.g. Elena" value="{{ old('first_name', $memberPrefill['first_name'] ?? auth()->user()->name ?? '') }}">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appLastName">Last Name <span class="mj-req">*</span></label>
                <input type="text" id="appLastName" name="last_name" class="mj-input" required placeholder="e.g. Rostova" value="{{ old('last_name', $memberPrefill['last_name'] ?? '') }}">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appEmail">Primary Email Address <span class="mj-req">*</span></label>
                <input type="email" id="appEmail" name="email" class="mj-input" required placeholder="official@university.edu" value="{{ old('email', $memberPrefill['email'] ?? auth()->user()->email ?? '') }}">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appPhone">Phone / WhatsApp Number</label>
                <input type="text" id="appPhone" name="phone" class="mj-input" placeholder="+1 555 019 2834" value="{{ old('phone', $memberPrefill['phone'] ?? '') }}">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appOrgName">University / Institution / Organisation (Optional)</label>
                <input type="text" id="appOrgName" name="organization_name" class="mj-input" placeholder="e.g. School of Social Work, State University" value="{{ old('organization_name', $memberPrefill['organization_name'] ?? '') }}">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appPassword">Member Portal Password (Optional)</label>
                <input type="password" id="appPassword" name="password" class="mj-input" placeholder="Leave blank if renewing or creating later">
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appStateSelect">State / Province</label>
                <select id="appStateSelect" name="state_id" class="mj-select">
                  <option value="">-- Select State / Province --</option>
                </select>
              </div>
              <div class="mj-col-6">
                <label class="mj-field-label" for="appCitySelect">City</label>
                <select id="appCitySelect" name="city_id" class="mj-select">
                  <option value="">-- Select City --</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Dynamic Form Builder Fields Container -->
          <div id="dynamicFieldsSection" class="mj-form-section-box">
            <h3 class="mj-section-heading">
              <i class="fa-solid fa-list-check"></i>
              <span id="dynamicSectionLabel">Membership Specific Questionnaire</span>
            </h3>
            <div id="dynamicFieldsContainer" class="mj-grid-12"></div>
          </div>

          <div class="mj-actions-between">
            <a href="{{ $activePlanSlug ? route('members.join.plan', array_filter(['planSlug' => $activePlanSlug, 'country' => $selectedCountry->iso2 ?? null, 'action' => $activeMode !== 'join' ? $activeMode : null])) : route('members.join') }}" class="mj-btn mj-btn-outline" style="text-decoration:none;">
              <i class="fa-solid fa-arrow-left"></i> Back to Country
            </a>
            <button type="submit" id="btnSubmitApp" class="mj-btn mj-btn-gold">
              <span>Proceed to Review &amp; Checkout</span>
              <i class="fa-solid fa-lock"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</section>

<!-- =========================================================
     4. MEMBERSHIP FAQs (Figma Match)
     ========================================================= -->
<section class="mj-faq-section">
  <div class="container">
    <div class="mj-faq-header">
      <h2>Membership FAQs</h2>
      <p>Common questions regarding GDP-based pricing tiers, invoicing, payments, and renewals.</p>
    </div>

    <div class="mj-faq-stack">
      <div class="mj-faq-card">
        <h4>How does IASSW GDP-based pricing work?</h4>
        <p>
          Membership dues are automatically calibrated into economic categories based on country GDP per capita data so institutions and educators across low- and middle-income countries enjoy substantial fee reductions while retaining identical membership rights.
        </p>
      </div>
      <div class="mj-faq-card">
        <h4>How can I pay for my IASSW membership or request an institutional invoice?</h4>
        <p>
          After submitting your application above, our checkout supports Stripe (cards), Razorpay, and offline bank wire transfer instructions. An itemized invoice is automatically generated upon submission. For custom institutional billing, email <a href="mailto:secretary25@iassw-aiets.org">secretary25@iassw-aiets.org</a>.
        </p>
      </div>
      <div class="mj-faq-card">
        <h4>What should I do if I am renewing an existing membership or enrolling multiple staff?</h4>
        <p>
          Select <strong>Renew Membership</strong> above and apply using your primary registered email, or sign in directly to your <a href="{{ route('members.portal') }}">Member Portal</a> to review your active status and receipts. For multi-member institutional bulk spreadsheets, contact <a href="mailto:secretariat@iassw-aiets.org">secretariat@iassw-aiets.org</a>.
        </p>
      </div>
    </div>
  </div>
</section>

<script>
const PRE_SELECTED_PLAN_ID = @json($preselectedPlanId ?? null);
const CURRENT_PAGE_STEP = {{ (int) ($pageStep ?? 1) }};
const ACTIVE_PLAN_SLUG = @json($selectedPlan->slug ?? ($preselectedPlan->slug ?? ''));
const ACTION_MODE = @json($activeMode ?? 'join');
const MEMBER_PREFILL = @json($memberPrefill ?? ['has_prefill' => false]);
const PLAN_SUBCATEGORIES = @json($planSubcategoriesMap ?? []);
let currentStep = CURRENT_PAGE_STEP;
let countrySelectedByUser = @json(((int) ($pageStep ?? 1)) === 3 || !empty($hasExplicitCountry));
let selectedCountryId = countrySelectedByUser ? {{ $selectedCountry->id ?? 'null' }} : null;
let selectedCountryIso = countrySelectedByUser ? @json($selectedCountry->iso2 ?? 'US') : '';
let selectedCountryName = countrySelectedByUser ? @json($selectedCountry->name ?? 'United States') : '';
let selectedTierCode = @json($initialTierCode ?? 'GT10K');
let selectedPlanId = PRE_SELECTED_PLAN_ID ? Number(PRE_SELECTED_PLAN_ID) : null;
let loadedFormSchema = null;
let latestPricingMap = {};

function setElText(id, text) {
  const el = document.getElementById(id);
  if (el) el.textContent = text;
}

function goToApplyPage() {
  if (!ACTIVE_PLAN_SLUG) {
    window.location.href = "{{ route('members.join') }}";
    return;
  }
  if (!countrySelectedByUser || !selectedCountryId) {
    const hint = document.getElementById('step2CountryHint');
    if (hint) hint.classList.remove('d-none');
    const sel = document.getElementById('countrySelect');
    if (sel) sel.focus();
    return;
  }
  const url = new URL("{{ url('/members/join') }}/" + encodeURIComponent(ACTIVE_PLAN_SLUG) + "/apply", window.location.origin);
  if (selectedCountryIso) {
    url.searchParams.set('country', selectedCountryIso);
  }
  if (ACTION_MODE && ACTION_MODE !== 'join') {
    url.searchParams.set('action', ACTION_MODE);
  }
  window.location.href = url.toString();
}

// Build initial pricing lookup from server render
@foreach($plansWithPricing as $p)
latestPricingMap[{{ $p->id }}] = {
  plan_id: {{ $p->id }},
  name: @json($p->name),
  base_price: {{ (float) $p->base_price }},
  price: {{ (float) $p->resolved_price }},
  registration_fee: {{ (float) $p->resolved_reg_fee }},
  total: {{ (float) $p->resolved_total }},
  currency: @json($p->resolved_currency),
  source_label: @json($p->resolved_source_label)
};
@endforeach

function setMembershipMode(mode) {
  document.querySelectorAll('[data-mode-btn]').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.modeBtn === mode);
  });
  const banner = document.getElementById('modeNoticeBanner');
  if (banner) {
    banner.classList.toggle('d-none', mode !== 'renew');
  }
}

// Live Country Search Filter
document.getElementById('countrySearchInput').addEventListener('input', function () {
  const q = this.value.trim().toLowerCase();
  const items = document.querySelectorAll('.mj-country-option');
  let visibleCount = 0;
  items.forEach(item => {
    const hay = item.dataset.search || '';
    const match = q === '' || hay.includes(q);
    item.classList.toggle('d-none', !match);
    if (match) visibleCount++;
  });
  document.getElementById('countryNoMatch').classList.toggle('d-none', visibleCount > 0);
});

function selectCountryOption(countryId) {
  if (!countryId) {
    countrySelectedByUser = false;
    selectedCountryId = null;
    selectedCountryIso = '';
    selectedCountryName = '';
    const formCountryEl = document.getElementById('formCountryId');
    if (formCountryEl) formCountryEl.value = '';
    document.querySelectorAll('.mj-country-option').forEach(btn => btn.classList.remove('selected'));
    const btnCont = document.getElementById('btnStep2Continue');
    if (btnCont) btnCont.disabled = true;
    const hint = document.getElementById('step2CountryHint');
    if (hint) hint.classList.remove('d-none');
    if (selectedPlanId) renderPlanSubcategories(selectedPlanId);
    return;
  }

  selectedCountryId = Number(countryId);
  const formCountryEl = document.getElementById('formCountryId');
  if (formCountryEl) formCountryEl.value = selectedCountryId;

  const sel = document.getElementById('countrySelect');
  if (sel) sel.value = String(selectedCountryId);

  document.querySelectorAll('.mj-country-option').forEach(btn => {
    const active = Number(btn.dataset.countryId) === selectedCountryId;
    btn.classList.toggle('selected', active);
  });

  setElText('step2MatchedSubcatBadge', 'Checking eligible plan...');
  fetchCountryEconomicData(selectedCountryId);
}

// Keep select dropdown change listener in sync
document.getElementById('countrySelect').addEventListener('change', function () {
  selectCountryOption(this.value || null);
});

function fetchCountryEconomicData(countryId) {
  fetch("{{ route('api.membership.country-data') }}", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': "{{ csrf_token() }}",
      'Accept': 'application/json'
    },
    body: JSON.stringify({ country_id: countryId })
  })
  .then(res => res.json())
  .then(data => {
    if (!data.success) return;
    const c = data.country;
    const cat = c.economic_category || {};

    setElText('ecoFlag', c.iso2 || 'GL');
    setElText('ecoCountryName', c.name);
    setElText('ecoIso', c.iso2);
    setElText('ecoCurrencyInline', `${c.currency_code || 'USD'} (${c.currency_symbol || '$'})`);
    setElText('ecoLocalCurrency', `${c.currency_code || 'USD'} (${c.currency_symbol || '$'})`);

    const badge = document.getElementById('ecoCategoryBadge');
    if (badge) {
      badge.classList.add('d-none');
    }

    setElText('ecoGdp', c.gdp_per_capita !== null && c.gdp_per_capita !== undefined
      ? `$${Math.round(Number(c.gdp_per_capita)).toLocaleString()} USD${c.data_year ? ' (' + c.data_year + ')' : ''}`
      : 'GDP Tier Verified');

    setElText('ecoPpp', c.ppp !== null && c.ppp !== undefined
      ? `$${Math.round(Number(c.ppp)).toLocaleString()} Int$`
      : 'Standard Parity Index');

    setElText('ecoMultiplier', `${Number(cat.multiplier ?? 1).toFixed(2)}x`);
    setElText('ecoCountryInline', c.name);

    countrySelectedByUser = true;
    selectedCountryName = c.name;
    selectedCountryIso = c.iso2 || 'US';
    selectedTierCode = c.gdp_tier_code || 'GT10K';

    setElText('activeFormCountryNote', `Country rate applied for ${c.name}`);

    const btnCont = document.getElementById('btnStep2Continue');
    if (btnCont) btnCont.disabled = false;
    const hint = document.getElementById('step2CountryHint');
    if (hint) hint.classList.add('d-none');

    if (data.pricing) {
      latestPricingMap = data.pricing;
      updatePlansPricing(data.pricing);
    }

    if (selectedPlanId) {
      updateFormPriceSummary(selectedPlanId);
      renderPlanSubcategories(selectedPlanId);
    }
  })
  .catch(err => console.error('Country GDP fetch error:', err));
}

function updatePlansPricing(pricingMap) {
  Object.keys(pricingMap).forEach(planId => {
    const p = pricingMap[planId];
    const priceEl = document.querySelector(`.plan-price-display[data-plan-id="${planId}"]`);
    const tierEl = document.querySelector(`.plan-tier-note[data-plan-id="${planId}"]`);
    const strikeEl = document.querySelector(`.plan-strike-display[data-plan-id="${planId}"]`);
    const saveEl = document.querySelector(`.plan-save-display[data-plan-id="${planId}"]`);
    const regEl = document.querySelector(`.plan-regfee-note[data-plan-id="${planId}"]`);

    if (priceEl) {
      const val = Number(p.price);
      priceEl.textContent = val <= 0
        ? 'Free'
        : `$${val % 1 === 0 ? val.toFixed(0) : val.toFixed(2)}`;
    }
    if (tierEl) tierEl.textContent = p.source_label;

    const discounted = Number(p.base_price) > 0 && Number(p.price) < Number(p.base_price);
    const savePct = discounted ? Math.round((1 - (Number(p.price) / Number(p.base_price))) * 100) : 0;

    if (strikeEl) {
      strikeEl.textContent = `$${Number(p.base_price).toFixed(0)}`;
      strikeEl.classList.toggle('d-none', !discounted);
    }
    if (saveEl) {
      saveEl.textContent = `Save ${savePct}%`;
      saveEl.classList.toggle('d-none', savePct <= 0);
    }
    if (regEl) {
      if (Number(p.registration_fee) > 0) {
        regEl.textContent = `+ $${Number(p.registration_fee).toFixed(2)} registration fee`;
        regEl.classList.remove('d-none');
      } else {
        regEl.classList.add('d-none');
      }
    }
  });
}

function updateFormPriceSummary(planId) {
  const p = latestPricingMap[planId];
  if (!p) return;
  document.getElementById('activeFormPlanBadge').textContent = p.name;
  const total = Number(p.total ?? p.price ?? 0);
  document.getElementById('formPriceText').textContent = total <= 0
    ? 'Free Membership'
    : `$${total.toFixed(2)} ${p.currency || 'USD'} (${p.source_label || 'Verified Rate'})`;
}

function renderSubcategoryGridInto(planId, boxId, gridId, badgeId, noteId, onlySelected = false) {
  const box = document.getElementById(boxId);
  const grid = document.getElementById(gridId);
  const badge = document.getElementById(badgeId);
  const note = document.getElementById(noteId);
  if (!box || !grid) return;

  const subs = PLAN_SUBCATEGORIES[String(planId)] || PLAN_SUBCATEGORIES[planId] || [];
  if (!subs.length) {
    box.classList.add('d-none');
    return;
  }
  box.classList.remove('d-none');
  grid.innerHTML = '';

  const showSelection = (boxId !== 'step2SubcatBox') || countrySelectedByUser;
  const matchedSub = showSelection
    ? (subs.find(s => s.tier_code === selectedTierCode) || subs.find(s => s.tier_code === 'FLAT') || subs[0])
    : null;

  if (badge) {
    if (matchedSub) {
      badge.textContent = `✓ Selected: ${matchedSub.code} • $${Number(matchedSub.amount).toFixed(2)} USD`;
    } else {
      badge.textContent = 'Select Country First';
    }
  }
  if (note) {
    if (matchedSub) {
      note.innerHTML = `For <strong>${escapeHtml(selectedCountryName)}</strong> (${escapeHtml(selectedTierCode)}), your selected plan is <strong>${escapeHtml(matchedSub.name)}</strong>.`;
    } else {
      note.innerHTML = 'Select your country on the left to automatically highlight &amp; select your eligible plan category and fee.';
    }
  }

  const itemsToRender = (onlySelected && matchedSub) ? [matchedSub] : subs;

  itemsToRender.forEach(s => {
    const isMatch = Boolean(matchedSub && s.id === matchedSub.id);
    const isUnmatched = Boolean(matchedSub && s.id !== matchedSub.id);
    const card = document.createElement('div');
    card.className = `mj-subcat-card ${isMatch ? 'active' : (isUnmatched ? 'unmatched' : '')}`;
    card.dataset.subcatCode = s.code;
    card.dataset.selected = isMatch ? 'true' : 'false';
    card.innerHTML = `
      <div style="display:flex;align-items:flex-start;gap:12px;flex:1;min-width:0;">
        <span class="mj-subcat-radio" aria-hidden="true">${isMatch ? '<i class="fa-solid fa-check"></i>' : ''}</span>
        <div style="flex:1;min-width:0;">
          <div class="mj-subcat-top">
            <span class="mj-subcat-code">${escapeHtml(s.code)}</span>
            ${isMatch ? `<span class="mj-subcat-match">✓ Selected for ${escapeHtml(selectedCountryName)}</span>` : ''}
          </div>
          <div class="mj-subcat-name">${escapeHtml(s.name)}</div>
          <div class="mj-subcat-tier" style="margin-bottom:0;">${escapeHtml(s.tier_label)}</div>
        </div>
      </div>
      <div class="mj-subcat-price-wrap">
        <div class="mj-subcat-price">$${Number(s.amount).toFixed(2)} <span style="font-size:0.78rem;font-weight:600;color:#64748b;">USD</span></div>
      </div>
    `;
    grid.appendChild(card);
  });
}

function renderPlanSubcategories(planId) {
  renderSubcategoryGridInto(planId, 'step2SubcatBox', 'step2SubcatGrid', 'step2MatchedSubcatBadge', 'step2SubcatNote', false);
  renderSubcategoryGridInto(planId, 'subcategoryShowcaseBox', 'subcatGridContainer', 'matchedSubcatBadge', 'subcatSummaryNote', true);
}

function selectPlanCard(planId, autoAdvance = false) {
  selectedPlanId = Number(planId);
  document.getElementById('formPlanId').value = selectedPlanId;

  let selectedName = '';
  document.querySelectorAll('.plan-card-choice').forEach(card => {
    const isSel = Number(card.dataset.planId) === selectedPlanId;
    card.classList.toggle('selected', isSel);
    if (isSel) selectedName = card.dataset.planName || '';
    const btn = card.querySelector('.select-plan-btn');
    if (btn) {
      const def = btn.dataset.defaultLabel || `Select ${card.dataset.planName} →`;
      btn.textContent = isSel ? `✓ Selected — ${card.dataset.planName}` : def;
    }
  });

  const step2PlanEl = document.getElementById('step2SelectedPlanName');
  if (step2PlanEl && selectedName) {
    step2PlanEl.textContent = selectedName;
  }

  updateFormPriceSummary(selectedPlanId);
  renderPlanSubcategories(selectedPlanId);
  const contBtn = document.getElementById('btnContinueToCountry');
  if (contBtn) contBtn.disabled = false;

  if (autoAdvance) {
    jumpToStep(2);
  }
}

function jumpToStep(step) {
  if ((step === 2 || step === 3) && !selectedPlanId) {
    IasswDialogs.notify('Please select a membership plan first.', 'warning');
    return;
  }
  if (step === 3 && !selectedCountryId) {
    IasswDialogs.notify('Please select your country before continuing.', 'warning');
    return;
  }
  if (step === 4) return;

  currentStep = step;
  document.querySelectorAll('.step-pane').forEach(p => p.classList.add('d-none'));
  const targetPane = document.getElementById(`stepPane${step}`);
  if (targetPane) targetPane.classList.remove('d-none');

  [1, 2, 3, 4].forEach(idx => {
    const node = document.getElementById(`stepNode${idx}`);
    const circle = document.getElementById(`stepCircle${idx}`);
    node.classList.remove('active', 'completed');
    if (idx < step) {
      node.classList.add('completed');
      circle.innerHTML = '<i class="fa-solid fa-check"></i>';
    } else if (idx === step) {
      node.classList.add('active');
      circle.textContent = String(idx);
    } else {
      circle.textContent = String(idx);
    }
  });

  if (step === 2 && selectedPlanId) {
    renderPlanSubcategories(selectedPlanId);
  }
  if (step === 3) {
    renderPlanSubcategories(selectedPlanId);
    loadDynamicPlanForm(selectedPlanId);
  }

  document.getElementById('membershipFlowApp').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function loadDynamicPlanForm(planId) {
  const loader = document.getElementById('formLoader');
  const formEl = document.getElementById('membershipAppForm');
  const container = document.getElementById('dynamicFieldsContainer');
  const errAlert = document.getElementById('formErrorAlert');

  errAlert.classList.add('d-none');
  loader.classList.remove('d-none');
  formEl.classList.add('d-none');
  container.innerHTML = '';

  updateFormPriceSummary(planId);

  fetch(`/api/membership/plan-form/${planId}?country_id=${selectedCountryId}`, {
    headers: { 'Accept': 'application/json' }
  })
  .then(res => res.json())
  .then(data => {
    loader.classList.add('d-none');
    const fallbackSec = document.getElementById('primaryApplicantFallbackSection');
    const toggleFallback = (showFallback) => {
      if (!fallbackSec) return;
      fallbackSec.classList.toggle('d-none', !showFallback);
      fallbackSec.querySelectorAll('input, select, textarea').forEach(el => {
        el.disabled = !showFallback;
      });
    };

    if (!data.success) {
      errAlert.classList.remove('d-none');
      document.getElementById('formErrorText').textContent = data.error || 'Could not load dynamic application form.';
      toggleFallback(true);
      formEl.classList.remove('d-none');
      document.getElementById('dynamicFieldsSection').classList.add('d-none');
      return;
    }

    const form = data.form;
    document.getElementById('activeFormTitle').textContent = form.name;
    document.getElementById('dynamicSectionLabel').textContent = `${form.name} (v${form.version_number})`;
    document.getElementById('formVersionId').value = form.version_id;

    loadedFormSchema = form.schema || [];
    const hasDynamic = loadedFormSchema.length > 0;
    document.getElementById('dynamicFieldsSection').classList.toggle('d-none', !hasDynamic);
    toggleFallback(!hasDynamic);

    renderDynamicFormFields(loadedFormSchema, container);
    formEl.classList.remove('d-none');
    evaluateAllConditionals();
  })
  .catch(err => {
    loader.classList.add('d-none');
    errAlert.classList.remove('d-none');
    document.getElementById('formErrorText').textContent = 'Network error loading application form: ' + err.message;
  });
}

function widthClassForField(width) {
  if (width === '75%') return 'mj-col-9';
  if (width === '50%') return 'mj-col-6';
  if (width === '25%') return 'mj-col-3';
  return 'mj-col-12';
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function normalizeFieldLabel(str) {
  return String(str || '').toLowerCase().replace(/\s+/g, ' ').trim();
}

function resolvePrefillValue(field) {
  const fallbackDef = field.default_value ?? '';
  if (!MEMBER_PREFILL || !MEMBER_PREFILL.has_prefill) return fallbackDef;

  const key = String(field.field_key || '');
  const keyLower = key.toLowerCase();
  const labelNorm = normalizeFieldLabel(field.label);
  const type = String(field.field_type || '').toLowerCase();

  // Never prefill passwords
  if (type === 'password' || keyLower.includes('password') || labelNorm.includes('password')) {
    return '';
  }

  // 1. Exact submission key match
  const subVals = MEMBER_PREFILL.submission_values || {};
  if (Object.prototype.hasOwnProperty.call(subVals, key) && subVals[key] !== null && subVals[key] !== '') {
    return subVals[key];
  }

  // 2. Normalized submission label match
  const subLabels = MEMBER_PREFILL.submission_labels || {};
  if (labelNorm && Object.prototype.hasOwnProperty.call(subLabels, labelNorm) && subLabels[labelNorm] !== null && subLabels[labelNorm] !== '') {
    return subLabels[labelNorm];
  }

  // 3. Semantic profile fallback
  if (type === 'email' || keyLower.includes('email') || labelNorm.includes('email')) {
    return MEMBER_PREFILL.email || fallbackDef;
  }
  if (keyLower.includes('first_name') || labelNorm.includes('first name')) {
    return MEMBER_PREFILL.first_name || fallbackDef;
  }
  if (keyLower.includes('last_name') || labelNorm.includes('last name') || labelNorm.includes('surname')) {
    return MEMBER_PREFILL.last_name || fallbackDef;
  }
  if (keyLower.includes('user_name') || keyLower.includes('username') || labelNorm.includes('user name') || labelNorm.includes('username')) {
    return MEMBER_PREFILL.username || fallbackDef;
  }
  if (keyLower.includes('display_name') || labelNorm.includes('display name')) {
    return MEMBER_PREFILL.display_name || MEMBER_PREFILL.full_name || fallbackDef;
  }
  if (keyLower.includes('full_name') || keyLower === 'rep_name' || labelNorm.includes('full name') || labelNorm.includes('representative')) {
    return MEMBER_PREFILL.full_name || fallbackDef;
  }
  if (type === 'phone' || keyLower.includes('phone') || keyLower.includes('mobile') || labelNorm.includes('phone') || labelNorm.includes('telephone') || labelNorm.includes('mobile') || labelNorm.includes('whatsapp')) {
    return MEMBER_PREFILL.phone || fallbackDef;
  }
  if (keyLower.includes('org_name') || keyLower.includes('account_name') || keyLower.includes('institution') || keyLower.includes('school') || keyLower.includes('employer') || labelNorm.includes('school name') || labelNorm.includes('account name') || labelNorm.includes('institution') || labelNorm.includes('university')) {
    return MEMBER_PREFILL.organization_name || fallbackDef;
  }
  if (keyLower.includes('address') || keyLower.includes('adress') || keyLower.includes('mailing') || keyLower.includes('maliing') || labelNorm.includes('address') || labelNorm.includes('mailing')) {
    return MEMBER_PREFILL.address || fallbackDef;
  }
  if (keyLower.includes('postal') || keyLower.includes('zip') || labelNorm.includes('postal') || labelNorm.includes('zip')) {
    return MEMBER_PREFILL.postal_code || fallbackDef;
  }
  if (type === 'country' || keyLower === 'country' || labelNorm.includes('country')) {
    return MEMBER_PREFILL.country_name || fallbackDef;
  }
  if (type === 'state' || keyLower === 'state' || labelNorm.includes('state') || labelNorm.includes('province')) {
    return MEMBER_PREFILL.state_name || fallbackDef;
  }
  if (type === 'city' || keyLower === 'city' || keyLower === 'org_city' || labelNorm === 'city' || labelNorm.includes('city / state')) {
    return MEMBER_PREFILL.city_name || fallbackDef;
  }

  return fallbackDef;
}

function resolveExistingFile(field) {
  if (!MEMBER_PREFILL || !MEMBER_PREFILL.has_prefill) return null;
  const key = String(field.field_key || '');
  const labelNorm = normalizeFieldLabel(field.label);
  const byKey = MEMBER_PREFILL.existing_files || {};
  if (byKey[key]) return byKey[key];
  const byLabel = MEMBER_PREFILL.existing_files_by_label || {};
  if (labelNorm && byLabel[labelNorm]) return byLabel[labelNorm];
  return null;
}

function normalizeMultiValues(rawVal) {
  if (Array.isArray(rawVal)) return rawVal.map(v => String(v).trim().toLowerCase());
  if (typeof rawVal === 'string' && rawVal.trim() !== '') {
    try {
      const parsed = JSON.parse(rawVal);
      if (Array.isArray(parsed)) return parsed.map(v => String(v).trim().toLowerCase());
    } catch (e) {}
    return rawVal.split(',').map(v => v.trim().toLowerCase()).filter(Boolean);
  }
  return [];
}

function renderDynamicFormFields(fields, container) {
  const isSignedIn = Boolean(MEMBER_PREFILL && MEMBER_PREFILL.is_logged_in);

  fields.forEach(field => {
    const colClass = widthClassForField(field.field_width);
    const wrap = document.createElement('div');
    wrap.className = `${colClass} dyn-field-wrapper ${field.css_class || ''}`;
    wrap.dataset.fieldKey = field.field_key;
    wrap.dataset.rules = field.conditional_rules ? JSON.stringify(field.conditional_rules) : '';

    const type = field.field_type;
    const key = field.field_key;
    const label = escapeHtml(field.label);
    const isPasswordOnSignedIn = (type === 'password' && isSignedIn);
    const existingFile = ['file_upload', 'multi_file', 'image_upload'].includes(type) ? resolveExistingFile(field) : null;
    const effectiveRequired = Boolean(field.is_required) && !isPasswordOnSignedIn && !existingFile;
    const reqMark = effectiveRequired ? '<span class="mj-req">*</span>' : '';
    const reqAttr = effectiveRequired ? 'required' : '';
    const ph = escapeHtml(isPasswordOnSignedIn ? 'Leave blank to keep your current password' : (field.placeholder || ''));

    const rawPrefill = resolvePrefillValue(field);
    const scalarPrefill = Array.isArray(rawPrefill) ? rawPrefill.join(', ') : String(rawPrefill ?? '');
    const defVal = escapeHtml(scalarPrefill);
    const multiVals = normalizeMultiValues(rawPrefill);

    if (type === 'section_divider') {
      wrap.className = 'mj-col-12 dyn-field-wrapper';
      wrap.innerHTML = `<div class="mj-divider-block"><h4>${label}</h4></div>`;
    } else if (type === 'heading') {
      wrap.className = 'mj-col-12 dyn-field-wrapper';
      wrap.innerHTML = `<h4 style="margin:6px 0 0;font-weight:800;color:#0f172a;">${label}</h4>`;
    } else if (type === 'paragraph') {
      wrap.className = 'mj-col-12 dyn-field-wrapper';
      wrap.innerHTML = `<p style="margin:0;color:#475569;font-size:13.5px;line-height:1.5;">${label}</p>`;
    } else if (type === 'hidden') {
      wrap.className = 'd-none';
      wrap.innerHTML = `<input type="hidden" name="form_data[${key}]" value="${defVal}">`;
    } else {
      let inputHtml = `<label class="mj-field-label" for="fld_${key}">${label} ${reqMark}</label>`;

      if (['text', 'email', 'number', 'phone', 'url', 'password', 'date', 'time', 'datetime'].includes(type)) {
        const htmlType = type === 'phone' ? 'tel' : (type === 'datetime' ? 'datetime-local' : type);
        inputHtml += `<input type="${htmlType}" id="fld_${key}" name="form_data[${key}]" class="mj-input dyn-input" data-key="${key}" placeholder="${ph}" value="${type === 'password' ? '' : defVal}" ${reqAttr}>`;
        if (isPasswordOnSignedIn) {
          inputHtml += `<div class="mj-help" style="color:#0369a1;">You are already signed in &mdash; leave blank to keep your existing password.</div>`;
        }
      } else if (type === 'textarea') {
        inputHtml += `<textarea id="fld_${key}" name="form_data[${key}]" class="mj-textarea dyn-input" data-key="${key}" rows="3" placeholder="${ph}" ${reqAttr}>${defVal}</textarea>`;
      } else if (type === 'country') {
        inputHtml += `<select id="fld_${key}" name="form_data[${key}]" class="mj-select dyn-input dyn-country-select" data-key="${key}" data-prefill="${defVal}" ${reqAttr}>
          <option value="">-- Select Country --</option>
        </select>`;
      } else if (type === 'state') {
        inputHtml += `<select id="fld_${key}" name="form_data[${key}]" class="mj-select dyn-input dyn-state-select" data-key="${key}" data-prefill="${defVal}" ${reqAttr}>
          <option value="">-- Select State / Province --</option>
        </select>`;
      } else if (type === 'city') {
        inputHtml += `<select id="fld_${key}" name="form_data[${key}]" class="mj-select dyn-input dyn-city-select" data-key="${key}" data-prefill="${defVal}" ${reqAttr}>
          <option value="">-- Select City --</option>
        </select>`;
      } else if (type === 'select') {
        const matchLower = scalarPrefill.trim().toLowerCase();
        inputHtml += `<select id="fld_${key}" name="form_data[${key}]" class="mj-select dyn-input" data-key="${key}" ${reqAttr}>
          <option value="">-- Select Option --</option>`;
        (field.options || []).forEach(opt => {
          const rawOptVal = String(opt.value || opt.label || '');
          const rawOptLbl = String(opt.label || opt.value || '');
          const isSelected = matchLower !== ''
            ? (rawOptVal.trim().toLowerCase() === matchLower || rawOptLbl.trim().toLowerCase() === matchLower)
            : Boolean(opt.is_default);
          inputHtml += `<option value="${escapeHtml(rawOptVal)}" ${isSelected ? 'selected' : ''}>${escapeHtml(rawOptLbl)}</option>`;
        });
        inputHtml += `</select>`;
      } else if (type === 'multi_select') {
        inputHtml += `<select id="fld_${key}" name="form_data[${key}][]" class="mj-select dyn-input" data-key="${key}" multiple size="4" ${reqAttr}>`;
        (field.options || []).forEach(opt => {
          const ov = String(opt.value || '').trim().toLowerCase();
          const ol = String(opt.label || '').trim().toLowerCase();
          const isSelected = multiVals.length ? (multiVals.includes(ov) || multiVals.includes(ol)) : Boolean(opt.is_default);
          inputHtml += `<option value="${escapeHtml(opt.value)}" ${isSelected ? 'selected' : ''}>${escapeHtml(opt.label)}</option>`;
        });
        inputHtml += `</select>`;
      } else if (type === 'radio') {
        const matchLower = scalarPrefill.trim().toLowerCase();
        inputHtml += `<div class="mj-choice-group">`;
        (field.options || []).forEach((opt, idx) => {
          const ov = String(opt.value || '').trim().toLowerCase();
          const ol = String(opt.label || '').trim().toLowerCase();
          const isChecked = matchLower !== '' ? (ov === matchLower || ol === matchLower) : Boolean(opt.is_default);
          inputHtml += `
            <label class="mj-choice-label" for="opt_${key}_${idx}">
              <input class="dyn-input" data-key="${key}" type="radio" name="form_data[${key}]" id="opt_${key}_${idx}" value="${escapeHtml(opt.value)}" ${idx === 0 && effectiveRequired ? 'required' : ''} ${isChecked ? 'checked' : ''}>
              <span>${escapeHtml(opt.label)}</span>
            </label>`;
        });
        inputHtml += `</div>`;
      } else if (type === 'checkboxes') {
        inputHtml += `<div class="mj-choice-group">`;
        (field.options || []).forEach((opt, idx) => {
          const ov = String(opt.value || '').trim().toLowerCase();
          const ol = String(opt.label || '').trim().toLowerCase();
          const isChecked = multiVals.length ? (multiVals.includes(ov) || multiVals.includes(ol)) : Boolean(opt.is_default);
          inputHtml += `
            <label class="mj-choice-label" for="chk_${key}_${idx}">
              <input class="dyn-input" data-key="${key}" type="checkbox" name="form_data[${key}][]" id="chk_${key}_${idx}" value="${escapeHtml(opt.value)}" ${isChecked ? 'checked' : ''}>
              <span>${escapeHtml(opt.label)}</span>
            </label>`;
        });
        inputHtml += `</div>`;
      } else if (type === 'yes_no') {
        const ynLower = scalarPrefill.trim().toLowerCase();
        const isChecked = ['yes', '1', 'true', 'on'].includes(ynLower);
        inputHtml += `
          <div class="mj-choice-group">
            <label class="mj-choice-label">
              <input type="checkbox" id="yn_${key}" class="dyn-input" data-key="${key}" name="form_data[${key}]" value="Yes" ${isChecked ? 'checked' : ''}>
              <span>Yes / Confirmed</span>
            </label>
          </div>`;
      } else if (type === 'range') {
        const rMin = field.min_value ?? 0;
        const rMax = field.max_value ?? 100;
        const rInit = scalarPrefill !== '' ? scalarPrefill : (field.default_value ?? rMin);
        inputHtml += `
          <div style="display:flex;align-items:center;gap:12px;">
            <input type="range" id="fld_${key}" name="form_data[${key}]" class="dyn-input" data-key="${key}" min="${rMin}" max="${rMax}" value="${escapeHtml(rInit)}" style="flex:1;accent-color:#0284c7;" oninput="document.getElementById('range_val_${key}').textContent = this.value">
            <span id="range_val_${key}" style="min-width:36px;text-align:center;font-weight:800;color:#0284c7;background:#f0f9ff;padding:4px 8px;border-radius:6px;">${escapeHtml(rInit)}</span>
          </div>`;
      } else if (['file_upload', 'multi_file', 'image_upload'].includes(type)) {
        const mult = type === 'multi_file' ? 'multiple' : '';
        const fName = type === 'multi_file' ? `form_files[${key}][]` : `form_files[${key}]`;
        const accept = type === 'image_upload' ? 'accept="image/*"' : '';
        let existingHtml = '';
        if (existingFile) {
          existingHtml = `
            <input type="hidden" name="existing_form_files[${key}]" value="${escapeHtml(existingFile.path)}">
            <div style="margin-bottom:8px;padding:7px 10px;border-radius:8px;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;font-size:12.5px;display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
              <span><i class="fa-solid fa-circle-check" style="color:#059669;margin-right:4px;"></i>Previously uploaded: <strong>${escapeHtml(existingFile.name)}</strong></span>
              <a href="${escapeHtml(existingFile.url)}" target="_blank" style="color:#047857;font-weight:700;text-decoration:underline;">View File</a>
            </div>`;
        }
        inputHtml += `
          <div class="mj-file-drop">
            ${existingHtml}
            <input type="file" id="fld_${key}" name="${fName}" class="dyn-input" data-key="${key}" ${mult} ${accept} ${reqAttr}>
            ${existingFile ? '<div class="mj-help" style="margin-top:4px;">Leave empty to keep your existing document on file, or upload a new file to replace it.</div>' : ''}
          </div>`;
      } else {
        inputHtml += `<input type="text" id="fld_${key}" name="form_data[${key}]" class="mj-input dyn-input" data-key="${key}" placeholder="${ph}" value="${defVal}" ${reqAttr}>`;
      }

      if (field.help_text) {
        inputHtml += `<div class="mj-help">${escapeHtml(field.help_text)}</div>`;
      }
      wrap.innerHTML = inputHtml;
    }

    container.appendChild(wrap);
  });

  document.querySelectorAll('.dyn-input').forEach(el => {
    el.addEventListener('change', evaluateAllConditionals);
    el.addEventListener('input', evaluateAllConditionals);
  });

  hydrateDynamicLocationFields();
}

let cachedMasterCountries = null;
function fetchMasterCountries() {
  if (cachedMasterCountries) return Promise.resolve(cachedMasterCountries);
  return fetch("{{ route('api.locations.countries') }}")
    .then(r => r.json())
    .then(d => {
      cachedMasterCountries = d.countries || [];
      return cachedMasterCountries;
    })
    .catch(() => []);
}

function loadStatesIntoSelect(selectEl, countryId, useNameValue = false) {
  if (!selectEl) return Promise.resolve();
  selectEl.innerHTML = '<option value="">Loading states...</option>';
  if (!countryId) {
    selectEl.innerHTML = '<option value="">-- Select State / Province --</option>';
    return Promise.resolve();
  }
  return fetch(`{{ route('api.locations.states') }}?country_id=${encodeURIComponent(countryId)}`)
    .then(r => r.json())
    .then(d => {
      selectEl.innerHTML = '<option value="">-- Select State / Province --</option>';
      (d.states || []).forEach(st => {
        const opt = document.createElement('option');
        opt.value = useNameValue ? st.name : st.id;
        opt.dataset.stateId = st.id;
        opt.textContent = st.name + (st.state_code ? ` (${st.state_code})` : '');
        selectEl.appendChild(opt);
      });
    })
    .catch(() => {
      selectEl.innerHTML = '<option value="">-- Select State / Province --</option>';
    });
}

function loadCitiesIntoSelect(selectEl, stateId, useNameValue = false) {
  if (!selectEl) return Promise.resolve();
  selectEl.innerHTML = '<option value="">Loading cities...</option>';
  if (!stateId) {
    selectEl.innerHTML = '<option value="">-- Select City --</option>';
    return Promise.resolve();
  }
  return fetch(`{{ route('api.locations.cities') }}?state_id=${encodeURIComponent(stateId)}`)
    .then(r => r.json())
    .then(d => {
      selectEl.innerHTML = '<option value="">-- Select City --</option>';
      (d.cities || []).forEach(ct => {
        const opt = document.createElement('option');
        opt.value = useNameValue ? ct.name : ct.id;
        opt.dataset.cityId = ct.id;
        opt.textContent = ct.name;
        selectEl.appendChild(opt);
      });
    })
    .catch(() => {
      selectEl.innerHTML = '<option value="">-- Select City --</option>';
    });
}

function selectOptionByValueOrLabel(selectEl, targetVal, targetId = null) {
  if (!selectEl) return null;
  const norm = String(targetVal || '').trim().toLowerCase();
  const idStr = targetId !== null && targetId !== undefined && targetId !== '' ? String(targetId) : '';
  for (let i = 0; i < selectEl.options.length; i++) {
    const opt = selectEl.options[i];
    if (idStr && (String(opt.value) === idStr || String(opt.dataset.stateId || '') === idStr || String(opt.dataset.cityId || '') === idStr || String(opt.dataset.countryId || '') === idStr)) {
      selectEl.selectedIndex = i;
      return opt;
    }
    if (norm && (String(opt.value).trim().toLowerCase() === norm || String(opt.textContent).trim().toLowerCase() === norm || String(opt.textContent).trim().toLowerCase().startsWith(norm + ' ('))) {
      selectEl.selectedIndex = i;
      return opt;
    }
  }
  return null;
}

function hydrateDynamicLocationFields() {
  const dynCountries = document.querySelectorAll('.dyn-country-select');
  const dynStates = document.querySelectorAll('.dyn-state-select');
  const dynCities = document.querySelectorAll('.dyn-city-select');
  if (!dynCountries.length && !dynStates.length && !dynCities.length) return;

  const savedStateName = (MEMBER_PREFILL && MEMBER_PREFILL.state_name) ? MEMBER_PREFILL.state_name : '';
  const savedStateId = (MEMBER_PREFILL && MEMBER_PREFILL.state_id) ? MEMBER_PREFILL.state_id : '';
  const savedCityName = (MEMBER_PREFILL && MEMBER_PREFILL.city_name) ? MEMBER_PREFILL.city_name : '';
  const savedCityId = (MEMBER_PREFILL && MEMBER_PREFILL.city_id) ? MEMBER_PREFILL.city_id : '';

  fetchMasterCountries().then(countries => {
    dynCountries.forEach(sel => {
      sel.innerHTML = '<option value="">-- Select Country --</option>';
      countries.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.name;
        opt.dataset.countryId = c.id;
        opt.textContent = `${c.name} (${c.iso2})`;
        if (selectedCountryId && Number(c.id) === Number(selectedCountryId)) {
          opt.selected = true;
        }
        sel.appendChild(opt);
      });

      if (!sel.value && sel.dataset.prefill) {
        selectOptionByValueOrLabel(sel, sel.dataset.prefill);
      }

      sel.addEventListener('change', function () {
        const chosenOpt = this.options[this.selectedIndex];
        const cid = chosenOpt ? chosenOpt.dataset.countryId : '';
        dynStates.forEach(stSel => loadStatesIntoSelect(stSel, cid, true));
        dynCities.forEach(ctSel => { ctSel.innerHTML = '<option value="">-- Select City --</option>'; });
      });
    });

    if (selectedCountryId && dynStates.length) {
      dynStates.forEach(stSel => {
        loadStatesIntoSelect(stSel, selectedCountryId, true).then(() => {
          const targetSt = stSel.dataset.prefill || savedStateName;
          const matchedOpt = selectOptionByValueOrLabel(stSel, targetSt, savedStateId);
          if (matchedOpt && matchedOpt.dataset.stateId && dynCities.length) {
            dynCities.forEach(ctSel => {
              loadCitiesIntoSelect(ctSel, matchedOpt.dataset.stateId, true).then(() => {
                selectOptionByValueOrLabel(ctSel, ctSel.dataset.prefill || savedCityName, savedCityId);
              });
            });
          }
        });
      });
    }

    dynStates.forEach(stSel => {
      stSel.addEventListener('change', function () {
        const chosenOpt = this.options[this.selectedIndex];
        const sid = chosenOpt ? chosenOpt.dataset.stateId : '';
        dynCities.forEach(ctSel => loadCitiesIntoSelect(ctSel, sid, true));
      });
    });
  });
}

function initApplicantLocationDropdowns() {
  const stSel = document.getElementById('appStateSelect');
  const ctSel = document.getElementById('appCitySelect');
  if (!stSel || !ctSel) return;

  const savedStateId = (MEMBER_PREFILL && MEMBER_PREFILL.state_id) ? MEMBER_PREFILL.state_id : '';
  const savedStateName = (MEMBER_PREFILL && MEMBER_PREFILL.state_name) ? MEMBER_PREFILL.state_name : '';
  const savedCityId = (MEMBER_PREFILL && MEMBER_PREFILL.city_id) ? MEMBER_PREFILL.city_id : '';
  const savedCityName = (MEMBER_PREFILL && MEMBER_PREFILL.city_name) ? MEMBER_PREFILL.city_name : '';

  if (selectedCountryId) {
    loadStatesIntoSelect(stSel, selectedCountryId, false).then(() => {
      const matched = selectOptionByValueOrLabel(stSel, savedStateName, savedStateId);
      if (matched && stSel.value) {
        loadCitiesIntoSelect(ctSel, stSel.value, false).then(() => {
          selectOptionByValueOrLabel(ctSel, savedCityName, savedCityId);
        });
      }
    });
  }
  stSel.addEventListener('change', function () {
    loadCitiesIntoSelect(ctSel, this.value, false);
  });
}

function getDynamicFieldValue(key) {
  const inputs = document.querySelectorAll(`.dyn-input[data-key="${key}"]`);
  if (!inputs.length) return '';
  const first = inputs[0];
  if (first.type === 'radio') {
    const checked = document.querySelector(`.dyn-input[data-key="${key}"]:checked`);
    return checked ? checked.value : '';
  }
  if (first.type === 'checkbox') {
    const vals = [];
    document.querySelectorAll(`.dyn-input[data-key="${key}"]:checked`).forEach(c => vals.push(c.value));
    return vals.join(',');
  }
  return first.value;
}

function evaluateAllConditionals() {
  document.querySelectorAll('.dyn-field-wrapper').forEach(wrap => {
    const rulesRaw = wrap.dataset.rules;
    if (!rulesRaw) return;
    try {
      const rulesObj = JSON.parse(rulesRaw);
      const conditions = rulesObj.conditions || [];
      if (!conditions.length) return;

      const logicOp = rulesObj.logic || 'AND';
      const results = conditions.map(cond => {
        const val = getDynamicFieldValue(cond.field_key).toLowerCase();
        const target = String(cond.value || '').toLowerCase();
        if (cond.operator === 'equals') return val === target;
        if (cond.operator === 'not_equals') return val !== target;
        if (cond.operator === 'contains') return val.includes(target);
        return true;
      });

      const show = logicOp === 'OR' ? results.some(Boolean) : results.every(Boolean);
      wrap.classList.toggle('d-none', !show);

      wrap.querySelectorAll('.dyn-input').forEach(inp => {
        if (!show) {
          if (inp.hasAttribute('required')) {
            inp.dataset.wasReq = '1';
            inp.removeAttribute('required');
          }
        } else if (inp.dataset.wasReq === '1') {
          inp.setAttribute('required', 'required');
        }
      });
    } catch (e) {}
  });
}

document.getElementById('membershipAppForm').addEventListener('submit', function (e) {
  e.preventDefault();
  const submitBtn = document.getElementById('btnSubmitApp');
  if (submitBtn.disabled || submitBtn.type === 'button') return;
  const errAlert = document.getElementById('formErrorAlert');
  const origHtml = submitBtn.innerHTML;

  errAlert.classList.add('d-none');
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving &amp; Locking Pricing...';

  // Open during the submit gesture. Browsers that block popups use same-tab checkout.
  let payWin = null;
  try {
    if ('BroadcastChannel' in window) {
      payWin = window.open('about:blank', '_blank', 'popup,width=1040,height=820,scrollbars=yes,resizable=yes');
    }
    if (payWin) {
      payWin.opener = null;
      payWin.document.title = 'Preparing checkout';
      payWin.document.body.textContent = 'Preparing secure checkout...';
    }
  } catch {
    payWin?.close();
    payWin = null;
  }
  const fd = new FormData(this);

  fetch("{{ route('membership.apply.submit') }}", {
    method: 'POST',
    headers: { 'Accept': 'application/json' },
    body: fd
  })
  .then(res => res.json())
  .then(data => {
    if (data.success && data.redirect_url) {
      if (!payWin || payWin.closed) {
        window.location.assign(data.redirect_url);
        return;
      }

      const applicationNumber = data.application_number;
      const channelName = 'iassw.checkout.' + applicationNumber;
      let channel;
      try {
        payWin.sessionStorage.setItem('iassw.checkoutPopup', applicationNumber);
        channel = new BroadcastChannel(channelName);
      } catch {
        payWin.close();
        window.location.assign(data.redirect_url);
        return;
      }
      channel.onmessage = ({ data: message }) => {
        if (message !== 'finished') return;
        channel.postMessage('close');
        channel.close();
        if (!payWin.closed) payWin.close();
        window.location.replace(data.success_url);
      };

      payWin.location.replace(data.redirect_url);
      submitBtn.type = 'button';
      submitBtn.disabled = false;
      submitBtn.textContent = 'Return to checkout';
      submitBtn.onclick = () => {
        if (!payWin.closed) {
          payWin.focus();
        } else {
          channel.close();
          window.location.assign(data.redirect_url);
        }
      };
      return;
    }

    if (payWin && !payWin.closed) payWin.close();
    let msg = data.error || data.message || 'Validation failed. Please review your entries.';
    if (data.errors && typeof data.errors === 'object') {
      const flat = Object.values(data.errors).flat();
      if (flat.length) msg = flat.join(' ');
    }
    errAlert.classList.remove('d-none');
    document.getElementById('formErrorText').textContent = msg;
    errAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    submitBtn.disabled = false;
    submitBtn.innerHTML = origHtml;
  })
  .catch(err => {
    if (payWin && !payWin.closed) payWin.close();
    errAlert.classList.remove('d-none');
    document.getElementById('formErrorText').textContent = 'Network submission error: ' + err.message;
    submitBtn.disabled = false;
    submitBtn.innerHTML = origHtml;
  });
});

document.addEventListener('DOMContentLoaded', function () {
  if (CURRENT_PAGE_STEP === 2 && selectedPlanId) {
    renderPlanSubcategories(selectedPlanId);
    updateFormPriceSummary(selectedPlanId);
  } else if (CURRENT_PAGE_STEP === 3 && selectedPlanId) {
    renderPlanSubcategories(selectedPlanId);
    loadDynamicPlanForm(selectedPlanId);
    initApplicantLocationDropdowns();
  }
});
</script>
@endsection
