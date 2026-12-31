<style>
    .rprof-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px 30px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        display: flex;
        flex-direction: column;
        gap: 20px;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .rprof-card:hover {
        border-color: #bae6fd;
        box-shadow: 0 16px 38px rgba(12, 76, 129, 0.10);
    }
    .rprof-card--compact {
        padding: 22px 24px;
        gap: 16px;
    }
    .rprof-top {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(260px, 0.95fr);
        gap: 24px;
        align-items: center;
    }
    .rprof-brand {
        display: flex;
        align-items: center;
        gap: 18px;
        min-width: 0;
    }
    .rprof-logo-box {
        width: 112px;
        height: 88px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        flex-shrink: 0;
    }
    .rprof-logo-box img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }
    .rprof-headings {
        min-width: 0;
    }
    .rprof-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }
    .rprof-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .rprof-pill--primary {
        background: #0c4c81;
        color: #ffffff;
    }
    .rprof-pill--soft {
        background: #e0f2fe;
        color: #0369a1;
    }
    .rprof-title {
        margin: 0 0 4px;
        font-size: 1.42rem;
        font-weight: 800;
        color: #0e2240;
        line-height: 1.24;
    }
    .rprof-subtitle {
        font-size: 0.94rem;
        font-weight: 600;
        color: #0284c7;
        line-height: 1.38;
    }
    .rprof-president {
        display: flex;
        align-items: center;
        gap: 14px;
        background: linear-gradient(135deg, #f0f7ff 0%, #e6f2fc 100%);
        border: 1px solid #cce3f6;
        border-radius: 12px;
        padding: 14px 16px;
        min-width: 0;
    }
    .rprof-pres-photo {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        object-fit: cover;
        object-position: center top;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 12px rgba(12, 76, 129, 0.14);
        flex-shrink: 0;
        background: #ffffff;
    }
    .rprof-pres-placeholder {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        background: #0c4c81;
        color: #ffffff;
        font-size: 1.5rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .rprof-pres-info {
        min-width: 0;
    }
    .rprof-pres-role {
        display: block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #0369a1;
        margin-bottom: 3px;
    }
    .rprof-pres-name {
        font-size: 0.98rem;
        font-weight: 800;
        color: #0e2240;
        line-height: 1.28;
        margin-bottom: 3px;
    }
    .rprof-pres-affil {
        font-size: 0.82rem;
        line-height: 1.4;
        color: #475569;
    }
    .rprof-body {
        border-top: 1px solid #eef2f6;
        padding-top: 16px;
    }
    .rprof-text {
        margin: 0;
        font-size: 0.95rem;
        line-height: 1.72;
        color: #334155;
    }
    .rprof-pres-bio {
        margin: 12px 0 0;
        font-size: 0.89rem;
        line-height: 1.62;
        color: #475569;
        padding-left: 12px;
        border-left: 3px solid #e09f1f;
    }
    .rprof-es {
        border: 1px solid #dbeafe;
        background: #f8fbff;
        border-radius: 10px;
        overflow: hidden;
    }
    .rprof-es summary {
        cursor: pointer;
        padding: 11px 16px;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0c4c81;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .rprof-es summary::after {
        content: '+';
        font-size: 1.1rem;
        font-weight: 700;
    }
    .rprof-es[open] summary::after {
        content: '−';
    }
    .rprof-es-body {
        padding: 0 16px 14px;
        font-size: 0.9rem;
        line-height: 1.65;
        color: #334155;
    }
    .rprof-es-sub {
        font-weight: 700;
        color: #0284c7;
        margin-bottom: 6px;
    }
    .rprof-es-pres {
        margin: 8px 0 0;
        font-size: 0.86rem;
        color: #0e2240;
    }
    .rprof-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        border-top: 1px solid #eef2f6;
        padding-top: 16px;
    }
    .rprof-meta-note {
        font-size: 0.82rem;
        color: #64748b;
        font-style: italic;
    }
    .rprof-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-left: auto;
    }
    .rprof-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 0.86rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.16s ease;
        white-space: nowrap;
    }
    .rprof-btn--primary {
        background: #0c4c81;
        color: #ffffff;
        border: 1px solid #0c4c81;
    }
    .rprof-btn--primary:hover {
        background: #093b66;
        color: #ffffff;
        transform: translateY(-1px);
    }
    .rprof-btn--outline {
        background: #ffffff;
        color: #0c4c81;
        border: 1px solid #cbd5e1;
    }
    .rprof-btn--outline:hover {
        background: #f0f7ff;
        border-color: #0c4c81;
        color: #0c4c81;
    }
    .rprof-no-web {
        font-size: 0.82rem;
        color: #64748b;
        background: #f1f5f9;
        padding: 7px 12px;
        border-radius: 8px;
    }

    /* Interactive quick-jump tabs on /regions */
    .rprof-tabs {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
        margin-bottom: 28px;
    }
    .rprof-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0e2240;
        font-size: 0.88rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .rprof-tab-btn:hover {
        border-color: #0c4c81;
        color: #0c4c81;
    }
    .rprof-tab-btn.is-active {
        background: #0c4c81;
        border-color: #0c4c81;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(12, 76, 129, 0.22);
    }
    .rprof-stack {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    @media (max-width: 900px) {
        .rprof-top {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }
    @media (max-width: 580px) {
        .rprof-card {
            padding: 20px 16px;
        }
        .rprof-brand {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        .rprof-logo-box {
            width: 96px;
            height: 74px;
        }
        .rprof-actions {
            width: 100%;
            margin-left: 0;
        }
        .rprof-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>
