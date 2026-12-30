@extends('layout.template')

@section('head')
{{-- <link href="{{asset('libs/jsvectormap/css/jsvectormap.min.css')}}" rel="stylesheet" type="text/css" /> --}}
<style>
/* ==========================================================================
   TOKABE DASHBOARD — DESIGN SYSTEM & TOKENS (DESIGN.md Reference)
   ========================================================================== */

:root {
    /* 1. Surfaces & Backgrounds (Neutral Dark Slate — Menyatu Mulus dengan Sidebar) */
    --bg-app: #0C0F14;
    --bg-surface: #12161D;
    --bg-surface-2: #181D26;
    --bg-hover: rgba(255, 255, 255, 0.04);
    --bg-active: #222936;

    /* 2. Borders (1px Precision, No Glow) */
    --border-subtle: #232A35;
    --border-default: #232A35;
    --border-strong: #2F3744;
    --border-focus: #109950;

    /* 3. Typography Colors */
    --text-primary: #F1F5F9;
    --text-secondary: #9AA4B2;
    --text-tertiary: #6B7686;
    --text-disabled: #4A5361;

    /* 4. Single Accent Color (Hijau TKB #109950 — Matang & Nyaman di Mata) */
    --brand: #109950;
    --brand-hover: #14B25E;
    --brand-pressed: #0C7E41;
    --brand-subtle: rgba(16, 153, 80, 0.14);
    --brand-border: rgba(16, 153, 80, 0.34);

    /* 5. Chart Second Series & Semantic Status (10-14% Alpha Tints) */
    --chart-series-2: #2DD4BF;

    --success: #16A34A;
    --success-subtle: rgba(22, 163, 74, 0.14);
    --success-border: rgba(22, 163, 74, 0.30);
    --success-text: #4ADE80;

    --warning: #E3A33B;
    --warning-subtle: rgba(227, 163, 59, 0.12);
    --warning-border: rgba(227, 163, 59, 0.28);
    --warning-text: #E3A33B;

    --danger: #E5586B;
    --danger-subtle: rgba(229, 88, 107, 0.12);
    --danger-border: rgba(229, 88, 107, 0.28);
    --danger-text: #E5586B;

    --info: #38BDF8;
    --info-subtle: rgba(56, 189, 248, 0.12);
    --info-border: rgba(56, 189, 248, 0.28);
    --info-text: #38BDF8;

    /* 6. Radii & Shadows (Flat, Minimalist) */
    --radius-control: 8px;
    --radius-card: 12px;
    --radius-sm: 6px;
    --radius-full: 9999px;

    --shadow-dropdown: 0 8px 24px rgba(0, 0, 0, 0.45);
    --focus-ring: 0 0 0 2px rgba(16, 153, 80, 0.35);

    /* 7. Motion & Easing Tokens */
    --ease-out-expo: cubic-bezier(0.22, 1, 0.36, 1);
    --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
    --dur-enter: 360ms;
    --dur-fast: 140ms;
}

/* Light Theme Variables Fallback */
[data-theme="light"] {
    --bg-app: #F2F6F3;
    --bg-surface: #FFFFFF;
    --bg-surface-2: #EEF4F0;
    --bg-hover: rgba(0, 0, 0, 0.03);
    --border-subtle: #DCE7E0;
    --border-default: #CBDCD2;
    --border-strong: #9AB5A5;
    --text-primary: #1B2A22;
    --text-secondary: #4B6054;
    --text-tertiary: #6C8276;
    --text-disabled: #9AB5A5;
    --brand: #009944;
    --brand-hover: #007A36;
    --brand-subtle: rgba(0, 153, 68, 0.10);
    --brand-border: rgba(0, 153, 68, 0.26);
}

/* Layout Background & Footer Consistency */
body,
#layout-wrapper,
.main-content,
.page-content {
    background-color: var(--bg-app) !important;
}

.footer {
    background-color: var(--bg-app) !important;
    color: var(--text-tertiary) !important;
    border-top: 1px solid var(--border-subtle) !important;
    box-shadow: none !important;
}

/* Base Dashboard Card */
#card-aktivitas-pembayaran,
#card-grafik-penjualan-item,
#card-grafik-pembelian-invoice,
#card-approval-pending,
#card-aging-cashflow,
#card-ringkasan-pajak,
#card-top-customer-sales-sph {
    background-color: var(--bg-surface) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-card) !important;
    color: var(--text-primary) !important;
    margin-bottom: 24px;
    box-shadow: none !important;
    transition: border-color var(--dur-fast) ease;
}
#card-aktivitas-pembayaran:hover,
#card-grafik-penjualan-item:hover,
#card-grafik-pembelian-invoice:hover,
#card-approval-pending:hover,
#card-aging-cashflow:hover,
#card-ringkasan-pajak:hover,
#card-top-customer-sales-sph:hover {
    border-color: var(--border-strong) !important;
}

#card-aktivitas-pembayaran .card-header,
#card-grafik-penjualan-item .card-header,
#card-grafik-pembelian-invoice .card-header,
#card-approval-pending .card-header,
#card-aging-cashflow .card-header,
#card-ringkasan-pajak .card-header,
#card-top-customer-sales-sph .card-header {
    background: transparent !important;
    padding: 20px 24px 16px 24px !important;
    border-bottom: 1px solid var(--border-subtle) !important;
}

/* HIGH-CONTRAST TYPOGRAPHY OVERRIDES */
#card-aktivitas-pembayaran h4,
#card-aktivitas-pembayaran h5,
#card-grafik-penjualan-item h4,
#card-grafik-penjualan-item h5,
#card-grafik-pembelian-invoice h4,
#card-grafik-pembelian-invoice h5,
#card-approval-pending h4,
#card-approval-pending h5,
#card-aging-cashflow h4,
#card-aging-cashflow h5,
#card-ringkasan-pajak h4,
#card-ringkasan-pajak h5,
#card-top-customer-sales-sph h4,
#card-top-customer-sales-sph h5,
.card-title,
.section-title {
    color: var(--text-primary) !important;
    font-weight: 600 !important;
}

#card-aktivitas-pembayaran .text-light,
#card-grafik-penjualan-item .text-light,
#card-grafik-pembelian-invoice .text-light,
#card-approval-pending .text-light,
#card-aging-cashflow .text-light,
#card-ringkasan-pajak .text-light,
#card-top-customer-sales-sph .text-light,
#modalTaxDetail .text-light,
#modalTaxDetail .text-white {
    color: var(--text-primary) !important;
}

#card-aktivitas-pembayaran .text-muted,
#card-grafik-penjualan-item .text-muted,
#card-grafik-pembelian-invoice .text-muted,
#card-approval-pending .text-muted,
#card-aging-cashflow .text-muted,
#card-ringkasan-pajak .text-muted,
#card-top-customer-sales-sph .text-muted,
#modalTaxDetail .text-muted {
    color: var(--text-secondary) !important;
}

/* Executive Insights Panels (Theme-Aware: Dark & Light Mode) */
.exec-stat-box {
    background: var(--bg-surface-2);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-control);
    padding: 16px;
    height: 100%;
    transition: border-color var(--dur-fast) ease, background-color var(--dur-fast) ease;
}
.exec-stat-box:hover {
    border-color: var(--border-strong);
}
.exec-stat-box.is-clickable {
    cursor: pointer;
}
.exec-stat-box.is-clickable:hover {
    border-color: var(--brand);
    background: var(--bg-active);
}
[data-theme="light"] .exec-stat-box.is-clickable:hover {
    background: #F1F5F9;
}
.exec-card-hint {
    font-size: 11.5px;
    color: var(--brand);
    font-weight: 500;
}
.exec-stat-label {
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: var(--text-secondary);
    font-weight: 600;
}
.exec-stat-value {
    font-size: 20px;
    font-weight: 700;
    color: var(--text-primary);
    line-height: 1.25;
}
.exec-stat-icon {
    width: 34px;
    height: 34px;
    border-radius: var(--radius-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
}
.approval-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border-radius: var(--radius-control);
    background: var(--bg-surface-2);
    border: 1px solid var(--border-subtle);
    color: var(--text-primary) !important;
    text-decoration: none !important;
    font-size: 13px;
    font-weight: 500;
    transition: border-color var(--dur-fast) ease, background var(--dur-fast) ease;
}
.approval-chip:hover {
    border-color: var(--brand);
    background: var(--bg-active);
}
.approval-chip.has-pending {
    background: var(--warning-subtle);
    border-color: var(--warning-border);
}
.approval-chip.has-pending:hover {
    border-color: var(--warning);
}
.approval-chip-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 22px;
    height: 22px;
    padding: 0 6px;
    border-radius: var(--radius-full);
    font-size: 11.5px;
    font-weight: 700;
    background: rgba(128, 128, 128, 0.16);
    color: var(--text-secondary);
}
.approval-chip.has-pending .approval-chip-count {
    background: var(--warning);
    color: #0C0F14;
}
.aging-pill {
    background: var(--bg-surface-2);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-control);
    padding: 12px 14px;
    height: 100%;
}
.aging-pill.is-danger {
    background: var(--danger-subtle);
    border-color: var(--danger-border);
}
.aging-pill.is-warning {
    background: var(--warning-subtle);
    border-color: var(--warning-border);
}
.aging-pill.is-info {
    background: var(--info-subtle);
    border-color: var(--info-border);
}
.aging-pill.is-success {
    background: var(--success-subtle);
    border-color: var(--success-border);
}
.exec-progress-track {
    width: 100%;
    height: 6px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: var(--radius-full);
    overflow: hidden;
}
[data-theme="light"] .exec-progress-track {
    background: rgba(15, 23, 42, 0.10);
}
.exec-progress-bar {
    height: 100%;
    border-radius: var(--radius-full);
    background: var(--brand);
}
[data-theme="light"] #modalTaxDetail .btn-close-white {
    filter: none;
}

/* Section Sub-panels */
.sub-panel {
    background: var(--bg-surface-2) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-card) !important;
}

/* Tabular Numerals (DESIGN.md 5.1 & 23) */
.tabular-nums, .price, .num, td.numeric, th.numeric, .stat-value,
#hero-pendapatan-akumulasi, #terbayar, #belumTerbayar, #batal,
#stat-item-qty, #stat-item-nominal, #stat-item-top, #stat-item-dominant-tax,
#tfoot-total-transaksi, #tfoot-total-qty, #tfoot-total-nominal {
    font-variant-numeric: tabular-nums !important;
    font-feature-settings: "tnum" 1, "cv11" 1 !important;
}

/* ==========================================================================
   SEGMENTED CONTROL (DESIGN.md 9.3 & 16.3)
   ========================================================================== */
.segmented-control {
    display: inline-flex;
    align-items: center;
    background: var(--bg-surface-2);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-control);
    padding: 3px;
    gap: 2px;
}
.segmented-item {
    background: transparent;
    border: none;
    color: var(--text-secondary);
    padding: 5px 12px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
    transition: color var(--dur-fast) ease, background var(--dur-fast) ease, transform 80ms ease;
    cursor: pointer;
    white-space: nowrap;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.segmented-item:hover {
    color: var(--text-primary);
    background: rgba(255, 255, 255, 0.04);
}
.segmented-item:active {
    transform: scale(0.98);
}
.segmented-item.active {
    background: var(--brand);
    color: #FFFFFF;
    font-weight: 600;
    border: 1px solid var(--brand);
}

/* Custom Filter Button (Standalone with Chevron) */
.btn-custom-filter {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--bg-surface-2);
    color: var(--text-secondary);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-control);
    padding: 5px 12px;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.4;
    transition: all var(--dur-fast) ease;
    cursor: pointer;
}
.btn-custom-filter:hover {
    color: var(--text-primary);
    border-color: var(--border-strong);
    background: rgba(255, 255, 255, 0.04);
}
.btn-custom-filter.active,
.btn-custom-filter.open {
    background: var(--brand-subtle);
    border-color: var(--brand-border);
    color: #ffffff;
}
.chevron-rotate {
    transition: transform 200ms var(--ease-out-expo);
}
.btn-custom-filter.open .chevron-rotate {
    transform: rotate(180deg);
}

/* Collapsible Filter Panel */
.custom-filter-panel {
    background: var(--bg-surface-2) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-control) !important;
    animation: filterSlideDown 220ms var(--ease-out-expo);
}
@keyframes filterSlideDown {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Custom Form Controls */
.dash-input, .dash-select {
    background: var(--bg-surface) !important;
    color: var(--text-primary) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-control) !important;
    font-size: 13px !important;
    padding: 5px 10px !important;
    transition: border-color var(--dur-fast) ease, box-shadow var(--dur-fast) ease;
}
.dash-input:focus, .dash-select:focus {
    border-color: var(--brand) !important;
    outline: none !important;
    box-shadow: var(--focus-ring) !important;
}
.dash-select option {
    background: var(--bg-surface-2);
    color: var(--text-primary);
}

/* Single Accent Primary Button */
.btn-dash-primary {
    background: var(--brand) !important;
    color: #ffffff !important;
    border: 1px solid var(--brand-hover) !important;
    border-radius: var(--radius-control) !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    padding: 5px 14px !important;
    transition: background var(--dur-fast) ease, transform 80ms ease !important;
}
.btn-dash-primary:hover {
    background: var(--brand-hover) !important;
}
.btn-dash-primary:active {
    background: var(--brand-pressed) !important;
    transform: scale(0.98);
}

/* ==========================================================================
   CARD 2: REFINED FINANCE KPI STATS (No Repeated Circle Avatars)
   ========================================================================== */
.stat-box {
    background: var(--bg-surface-2) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-card) !important;
    padding: 18px 20px !important;
    transition: border-color var(--dur-fast) ease, transform var(--dur-fast) var(--ease-out-expo);
}
.stat-box:hover {
    border-color: var(--border-strong) !important;
    transform: translateY(-2px);
}
.stat-overline {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--text-tertiary);
    margin-bottom: 6px;
}
.stat-value-big {
    font-size: 26px;
    font-weight: 700;
    line-height: 1.2;
    color: #ffffff;
    margin-bottom: 4px;
}
.stat-caption {
    font-size: 12px;
    color: var(--text-secondary);
}

/* ==========================================================================
   TABLE DESIGN (Sticky, 48px rows, overline header, tabular-nums)
   ========================================================================== */
.dash-table-wrapper {
    background: var(--bg-surface-2);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-card);
    overflow: hidden;
}
.dash-table {
    color: #F1F5F9;
    margin-bottom: 0;
    width: 100%;
}
.dash-table thead th {
    background: #12161D !important;
    color: #CBD5E1 !important;
    border-bottom: 1px solid var(--border-default) !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 0.06em !important;
    text-transform: uppercase !important;
    padding: 12px 14px !important;
}
.dash-table tbody tr {
    height: 48px;
    background: #181D26 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    transition: background-color var(--dur-fast) ease;
}
.dash-table tbody tr:hover {
    background-color: #232A35 !important;
}
.dash-table tbody td,
.dash-table tbody td span,
.vendor-name-text {
    color: #F1F5F9 !important;
    padding: 10px 14px;
    font-size: 13px;
    vertical-align: middle;
}
.dash-table tbody tr:hover td,
.dash-table tbody tr:hover .vendor-name-text {
    color: #FFFFFF !important;
}
.dash-table tfoot td {
    color: #FFFFFF !important;
    background: #12161D !important;
    border-top: 2px solid var(--border-strong) !important;
    padding: 12px 14px;
    font-size: 13px;
    font-weight: 600;
}

/* Mini Bar inside Vendor Tagihan cell */
.vendor-mini-bar-track {
    width: 100%;
    max-width: 64px;
    height: 3px;
    background: rgba(255, 255, 255, 0.06);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 4px;
}
.vendor-mini-bar-fill {
    height: 100%;
    background: var(--brand);
    border-radius: 2px;
    transition: width 300ms var(--ease-out-expo);
}

/* Active Vendor Row in Card 3 */
.active-vendor-row {
    background-color: var(--brand-subtle) !important;
}
.active-vendor-row td:first-child {
    border-left: 3px solid var(--brand) !important;
}

/* Subtle Status Pills & Tax Badges (10-14% Alpha) */
.badge-tint {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    font-size: 11px;
    font-weight: 500;
    border-radius: var(--radius-sm);
    line-height: 1.3;
}
.badge-tint-success {
    background: var(--success-subtle);
    color: var(--success-text);
    border: 1px solid var(--success-border);
}
.badge-tint-warning {
    background: var(--warning-subtle);
    color: var(--warning-text);
    border: 1px solid var(--warning-border);
}
.badge-tint-neutral {
    background: rgba(107, 118, 134, 0.12);
    color: var(--text-secondary);
    border: 1px solid rgba(107, 118, 134, 0.25);
}
.badge-tint-brand {
    background: var(--brand-subtle);
    color: #A5B4FC;
    border: 1px solid var(--brand-border);
}

/* Tax badge styles */
.badge-tax-ppn {
    background: var(--brand-subtle);
    color: #A5B4FC;
    border: 1px solid var(--brand-border);
}
.badge-tax-pph {
    background: var(--warning-subtle);
    color: var(--warning-text);
    border: 1px solid var(--warning-border);
}
.badge-tax-ppn_pph {
    background: rgba(16, 153, 80, 0.14);
    color: #4ADE80;
    border: 1px solid rgba(16, 153, 80, 0.30);
}
.badge-tax-tanpa_pajak {
    background: rgba(107, 118, 134, 0.12);
    color: var(--text-tertiary);
    border: 1px solid rgba(107, 118, 134, 0.25);
}

/* Contribution Progress Bar in Item Table */
.progress-slim {
    height: 4px;
    background: var(--bg-surface);
    border-radius: 2px;
    overflow: hidden;
    width: 50px;
}
.progress-slim .progress-bar {
    background: var(--brand);
    border-radius: 2px;
}

/* ==========================================================================
   APEXCHARTS DARK THEME REFINEMENT
   ========================================================================== */
.apexcharts-legend-text,
.apexcharts-text {
    fill: var(--text-tertiary) !important;
    color: var(--text-tertiary) !important;
    font-family: inherit !important;
}
.apexcharts-tooltip.apexcharts-theme-dark {
    background: var(--bg-surface-2) !important;
    border: 1px solid var(--border-default) !important;
    border-radius: var(--radius-control) !important;
    box-shadow: var(--shadow-dropdown) !important;
    color: var(--text-primary) !important;
    padding: 4px 6px;
}
.apexcharts-tooltip.apexcharts-theme-dark .apexcharts-tooltip-title {
    background: var(--bg-surface) !important;
    border-bottom: 1px solid var(--border-default) !important;
    font-family: inherit !important;
    font-weight: 600 !important;
    color: var(--text-primary) !important;
    font-size: 12px !important;
}
.apexcharts-grid line {
    stroke: var(--border-subtle) !important;
}

/* ==========================================================================
   MOTION ORCHESTRATION & ACCESSIBILITY
   ========================================================================== */
@keyframes motionEnter {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.motion-card-1 {
    animation: motionEnter var(--dur-enter) var(--ease-out-expo) 0ms both;
}
.motion-card-2 {
    animation: motionEnter var(--dur-enter) var(--ease-out-expo) 70ms both;
}
.motion-card-3 {
    animation: motionEnter var(--dur-enter) var(--ease-out-expo) 140ms both;
}

@media (prefers-reduced-motion: reduce) {
    *, ::before, ::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}

/* ==========================================================================
   DASHBOARD RESPONSIVE POLISH (Mobile & Tablet <= 991px)
   ========================================================================== */
.apex-charts {
    max-width: 100% !important;
    overflow: hidden;
}

.chart-panel-stage {
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-height: 260px;
}

@media (min-width: 992px) {
    .border-end-lg {
        border-right: 1px solid var(--border-subtle) !important;
        padding-right: 1.5rem !important;
    }
    .donut-col-divider {
        padding-left: 1.5rem !important;
    }
}
@media (max-width: 991.98px) {
    .donut-col-divider {
        border-top: 1px solid var(--border-subtle) !important;
        padding-top: 1.25rem !important;
        margin-top: 0.25rem !important;
    }
}

#table-rincian-item th.text-end,
#table-rincian-item td.text-end,
#table-tagihan-vendor th.text-end,
#table-tagihan-vendor td.text-end {
    white-space: nowrap;
}

#card-grafik-pembelian-invoice .pembelian-filter-row .dash-select {
    min-width: 155px;
}

@media (max-width: 991.98px) {
    #card-aktivitas-pembayaran .card-header,
    #card-grafik-penjualan-item .card-header,
    #card-grafik-pembelian-invoice .card-header {
        padding: 16px 16px 12px 16px !important;
    }
    #card-aktivitas-pembayaran .card-body,
    #card-grafik-penjualan-item .card-body,
    #card-grafik-pembelian-invoice .card-body {
        padding: 14px 16px !important;
    }
    #hero-pendapatan-akumulasi {
        font-size: clamp(22px, 5.5vw, 30px) !important;
        word-break: break-word;
    }
    .stat-value-big {
        font-size: clamp(19px, 4.8vw, 26px) !important;
        word-break: break-word;
    }
    #table-rincian-item {
        min-width: 660px;
    }
    .vendor-table-scroll {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
    }
}

@media (max-width: 767.98px) {
    #card-aktivitas-pembayaran .card-header,
    #card-grafik-penjualan-item .card-header,
    #card-grafik-pembelian-invoice .card-header {
        padding: 14px 12px 10px 12px !important;
    }
    #card-aktivitas-pembayaran .card-body,
    #card-grafik-penjualan-item .card-body,
    #card-grafik-pembelian-invoice .card-body {
        padding: 12px !important;
    }
    #card-aktivitas-pembayaran .card-title,
    #card-grafik-penjualan-item .card-title,
    #card-grafik-pembelian-invoice .card-title {
        font-size: 15px !important;
        line-height: 1.35;
    }
    #card-aktivitas-pembayaran .card-header > .d-flex > div,
    #card-grafik-penjualan-item .card-header > .d-flex > div,
    #card-grafik-pembelian-invoice .card-header > .d-flex > div {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }
    /* Filter dropdowns in Card 2 & Card 3 take full width cleanly on phones */
    #card-grafik-penjualan-item .dash-select,
    #card-grafik-pembelian-invoice .dash-select {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
    }
    #card-grafik-penjualan-item .pajak-filter-wrap {
        width: 100%;
    }
    #card-grafik-penjualan-item .pajak-filter-wrap .dash-select {
        flex: 1 1 auto;
    }
    /* Custom filter apply button full width on phone */
    #btn-apply-payment-custom-filter,
    #btn-apply-item-filter {
        width: 100%;
    }
    .stat-box {
        padding: 14px !important;
    }
    #harga {
        padding: 12px !important;
    }
    #harga .d-flex.justify-content-between {
        flex-wrap: wrap;
        gap: 4px 10px !important;
    }
    .payment-status-row {
        flex-wrap: wrap;
        gap: 4px 8px;
    }
    #btn-semua-vendor {
        width: auto !important;
    }
    #table-tagihan-vendor th,
    #table-tagihan-vendor td {
        padding: 9px 10px !important;
        font-size: 12px !important;
    }
    #table-tagihan-vendor .vendor-name-text {
        font-size: 12px !important;
    }
}
</style>
@endsection

@section('content')
        {{-- @extends('layout.pagetitle') --}}

        <div class="page-content">
         <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ asset('images/LogoTKB.png') }}" alt="Logo TKB" style="width: 30px; height: 30px; border-radius: 50%; border: 1.5px solid rgba(16, 153, 80, 0.5);">
                            <div>
                                <h4 class="mb-0" style="color: #F8FAFC;">Dashboard Tokabe</h4>
                                <span class="fs-11" style="color: #9AA4B2;">PT. Total Karya Berkah</span>
                            </div>
                        </div>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div>

                    </div>
                </div>
              </div>
                    <!-- end row -->

                    @if(!empty($pendingApprovals['is_owner']))
                    <!-- BLOK A: ANTRIAN APPROVAL PENDING (KHUSUS PEMILIK / DEVELOPER) -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card" id="card-approval-pending">
                                <div class="card-body py-3 px-4">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="exec-stat-icon" style="background: {{ $pendingApprovals['total'] > 0 ? 'var(--warning-subtle)' : 'var(--success-subtle)' }}; color: {{ $pendingApprovals['total'] > 0 ? 'var(--warning)' : 'var(--success)' }};">
                                                <i class="{{ $pendingApprovals['total'] > 0 ? 'ri-notification-badge-line' : 'ri-checkbox-circle-line' }}"></i>
                                            </div>
                                            <div>
                                                <h5 class="fs-14 mb-0 fw-semibold">
                                                    Antrian Approval Pending
                                                    @if($pendingApprovals['total'] > 0)
                                                        <span class="badge-tint ms-1" style="background: var(--warning-subtle); color: var(--warning); border: 1px solid var(--warning-border); padding: 2px 8px; border-radius: 999px; font-size: 11px;">
                                                            {{ $pendingApprovals['total'] }} Menunggu
                                                        </span>
                                                    @endif
                                                </h5>
                                                <p class="text-muted mb-0 fs-12">
                                                    @if($pendingApprovals['total'] > 0)
                                                        Ada {{ $pendingApprovals['total'] }} permintaan persetujuan yang memerlukan tindakan Anda.
                                                    @else
                                                        <span style="color: var(--success);">Semua permintaan approval sudah diproses.</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            @foreach($pendingApprovals['items'] as $apItem)
                                                <a href="{{ $apItem['url'] }}" class="approval-chip {{ $apItem['count'] > 0 ? 'has-pending' : '' }}">
                                                    <i class="{{ $apItem['icon'] }} fs-15" style="color: {{ $apItem['count'] > 0 ? 'var(--warning)' : 'var(--text-secondary)' }};"></i>
                                                    <span>{{ $apItem['label'] }}</span>
                                                    <span class="approval-chip-count tabular-nums">{{ $apItem['count'] }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- KARTU GABUNGAN: AKTIVITAS PEMBAYARAN & STRUKTUR STATUS PEMBAYARAN -->
                    <div class="row motion-card-1">
                        <div class="col-12">
                            <div class="card" id="card-aktivitas-pembayaran">
                                <div class="card-header border-0 pb-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-line-chart-line me-2 fs-20" style="color: var(--brand);"></i>
                                                Aktivitas Pembayaran & Struktur Status
                                            </h4>
                                            <p class="text-muted mb-0 fs-13">
                                                Visualisasi arus penerimaan kas masuk serta perbandingan status pelunasan invoice
                                            </p>
                                        </div>

                                        <!-- Filter Toolbar with Segmented Control & Custom Filter -->
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <div class="segmented-control" role="group">
                                                <button type="button" class="segmented-item tombol" onclick="timeFrame('day')" id="btn-day" title="Filter Hari Ini">
                                                    Hari Ini
                                                </button>
                                                <button type="button" class="segmented-item tombol" onclick="timeFrame('week')" id="btn-week" title="Filter Minggu Ini">
                                                    Minggu Ini
                                                </button>
                                                <button type="button" class="segmented-item tombol" onclick="timeFrame('month')" id="btn-month" title="Filter Bulan Ini">
                                                    Bulan Ini
                                                </button>
                                                <button type="button" class="segmented-item tombol" onclick="timeFrame('year')" id="btn-year" title="Filter Tahun Ini">
                                                    Tahun Ini
                                                </button>
                                                <button type="button" class="segmented-item tombol active" onclick="timeFrame('lastYear')" id="btn-lastYear" title="Filter Tahun Lalu">
                                                    Tahun Lalu
                                                </button>
                                            </div>

                                            <button type="button" class="btn-custom-filter" onclick="togglePaymentCustomFilter()" id="btn-payment-custom-toggle" title="Filter Khusus Tanggal, Bulan, atau Rentang">
                                                <i class="ri-filter-3-line"></i> Filter Kustom <i class="ri-arrow-down-s-line chevron-rotate" id="icon-toggle-payment-custom"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Custom Filter Panel for Payment Activity (Collapsible) -->
                                    <div id="payment-custom-filter-box" class="custom-filter-panel mt-3 p-3" style="display: none;">
                                        <div class="d-flex align-items-start justify-content-between gap-2">
                                            <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                                                <span class="fs-12 fw-semibold text-muted text-uppercase" style="letter-spacing: 0.06em;">
                                                    <i class="ri-filter-line me-1" style="color: var(--brand);"></i>Pilih Spesifik:
                                                </span>
                                                
                                                <!-- Mode selector segmented -->
                                                <div class="segmented-control" role="group">
                                                    <button type="button" class="segmented-item active" id="btn-payment-mode-date" onclick="setPaymentCustomFilterMode('date')">
                                                        <i class="ri-calendar-event-line"></i>Tanggal
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-payment-mode-month" onclick="setPaymentCustomFilterMode('month')">
                                                        <i class="ri-calendar-2-line"></i>Bulan
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-payment-mode-year" onclick="setPaymentCustomFilterMode('year')">
                                                        <i class="ri-calendar-check-line"></i>Tahun
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-payment-mode-range" onclick="setPaymentCustomFilterMode('range')">
                                                        <i class="ri-calendar-schedule-line"></i>Rentang
                                                    </button>
                                                </div>

                                                <!-- Form Control: Tanggal -->
                                                <div id="wrapper-payment-filter-date" class="d-inline-flex align-items-center">
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-payment-filter-date" value="{{ date('Y-m-d') }}">
                                                </div>

                                                <!-- Form Control: Bulan -->
                                                <div id="wrapper-payment-filter-month" class="d-none align-items-center gap-1">
                                                    <select class="form-select form-select-sm dash-select" id="select-payment-filter-month" style="min-width: 125px;">
                                                        @php
                                                            $bulanIndo = [
                                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                                            ];
                                                            $curMonth = (int)date('n');
                                                            $curYear = (int)date('Y');
                                                        @endphp
                                                        @foreach($bulanIndo as $num => $nama)
                                                            <option value="{{ $num }}" {{ $num == $curMonth ? 'selected' : '' }}>{{ $nama }}</option>
                                                        @endforeach
                                                    </select>
                                                    <select class="form-select form-select-sm dash-select" id="select-payment-filter-month-year" style="min-width: 95px;">
                                                        @foreach($availableYears as $yr)
                                                            <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Form Control: Tahun -->
                                                <div id="wrapper-payment-filter-year" class="d-none align-items-center">
                                                    <select class="form-select form-select-sm dash-select" id="select-payment-filter-year" style="min-width: 105px;">
                                                        @foreach($availableYears as $yr)
                                                            <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div id="wrapper-payment-filter-range" class="d-none align-items-center gap-1">
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-payment-filter-start">
                                                    <span class="text-muted fs-12">s/d</span>
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-payment-filter-end">
                                                </div>

                                                <!-- Tampilkan button -->
                                                <button type="button" class="btn btn-dash-primary" id="btn-apply-payment-custom-filter" onclick="applyPaymentCustomFilter()">
                                                    <i class="ri-search-line me-1"></i>Tampilkan
                                                </button>
                                            </div>

                                            <!-- Close button -->
                                            <div class="flex-shrink-0 ms-auto">
                                                <button type="button" class="btn btn-ghost-secondary btn-sm" onclick="togglePaymentCustomFilter()" title="Tutup Filter Khusus">
                                                    <i class="ri-close-line fs-16 align-middle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body pt-3 pb-3">
                                    <div class="row g-4 align-items-stretch">
                                        <!-- Kolom Kiri: Hero & Bar Chart Tren Pendapatan (8 Kolom) -->
                                        <div class="col-xl-8 col-lg-7 border-end-lg d-flex flex-column">
                                            <div class="row gy-3 align-items-center mb-3">
                                                <div class="col-md-5">
                                                    <p class="stat-overline mb-1">
                                                        PENDAPATAN AKUMULASI (S/D {{ strtoupper(\Carbon\Carbon::now()->locale('id')->isoFormat('DD MMM YYYY')) }})
                                                    </p>
                                                    <h3 class="fw-bold mb-0 tabular-nums text-white" style="font-size: 30px;" id="hero-pendapatan-akumulasi">Rp {{$jumlahPerTahun}}</h3>
                                                </div>
                                                <div class="col-md-7">
                                                    <div class="p-3 rounded-3 border tabular-nums sub-panel" id="harga">
                                                        Memuat rincian transaksi...
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-2 d-flex align-items-center justify-content-between gap-2">
                                                <div class="d-flex align-items-center">
                                                    <i class="ri-bar-chart-2-line me-1 fs-16" style="color: var(--chart-series-2);"></i>
                                                    <span class="fw-semibold text-light fs-13">Tren Arus Penerimaan Kas</span>
                                                </div>
                                                <span class="badge-tint badge-tint-neutral text-nowrap" id="badge-payment-period-text">Tahun Lalu</span>
                                            </div>

                                            <!-- Loading State -->
                                            <div id="payment-chart-loading" class="text-center py-5 d-none">
                                                <div class="spinner-border" style="color: var(--brand); width: 2.2rem; height: 2.2rem;" role="status">
                                                    <span class="visually-hidden">Memuat...</span>
                                                </div>
                                                <p class="text-muted mt-2 mb-0 fs-13">Mengambil data grafik...</p>
                                            </div>

                                            <div class="chart-panel-stage">
                                                <div id="stacked_column_chart" class="apex-charts" data-colors='["--in-primary", "--in-light"]' dir="ltr"></div>
                                            </div>
                                        </div>

                                        <!-- Kolom Kanan: Donut Chart Struktur Status Pembayaran (4 Kolom) -->
                                        <div class="col-xl-4 col-lg-5 donut-col-divider d-flex flex-column justify-content-between">
                                            <div class="d-flex flex-column flex-grow-1">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-15 mb-0 fw-semibold" style="color: var(--text-primary);">
                                                        <i class="ri-pie-chart-line me-1" style="color: var(--brand);"></i> Struktur Status Pembayaran
                                                    </h5>
                                                    <span class="badge-tint badge-tint-neutral text-nowrap" id="periode" style="white-space: nowrap;">
                                                        Tahun Lalu
                                                    </span>
                                                </div>

                                                <div class="chart-panel-stage align-items-center py-2">
                                                    <div id="structure_widget" data-colors='["--in-primary", "--in-primary-rgb, 0.7", "--in-light"]' class="apex-charts w-100" dir="ltr"></div>
                                                </div>
                                            </div>

                                            <div class="px-1 pt-2 mt-auto">
                                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom payment-status-row" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background: var(--success);"></span>
                                                        <span class="fs-13 fw-medium" style="color: var(--text-secondary);">Terbayar</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 ms-auto">
                                                        <span class="fw-bold fs-13 tabular-nums" style="color: var(--text-primary);" id="terbayar">Rp 0</span>
                                                        <span class="badge-tint badge-tint-success" id="persenTerbayar">0.00%</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom payment-status-row" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background: var(--warning);"></span>
                                                        <span class="fs-13 fw-medium" style="color: var(--text-secondary);">Belum Bayar</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 ms-auto">
                                                        <span class="fw-bold fs-13 tabular-nums" style="color: var(--text-primary);" id="belumTerbayar">Rp 0</span>
                                                        <span class="badge-tint badge-tint-warning" id="persenBlmTerbayar">0.00%</span>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center py-2 payment-status-row">
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background: #6B7686;"></span>
                                                        <span class="fs-13 fw-medium" style="color: var(--text-secondary);">Batal</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 ms-auto">
                                                        <span class="fw-bold fs-13 tabular-nums" style="color: var(--text-primary);" id="batal">Rp 0</span>
                                                        <span class="badge-tint badge-tint-neutral" id="persenBatal">0.00%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end row -->
                    <!-- end row -->
                    <!-- end row -->

                                        



                    <!-- ============================================================== -->
                    <!-- BLOK C: AGING PIUTANG CUSTOMER & JATUH TEMPO TAGIHAN VENDOR    -->
                    <!-- ============================================================== -->
                    @php
                        $ac = $agingCashflow ?? [];
                        $buckets = $ac['aging_buckets'] ?? [];
                        $bucketStyleMap = [
                            'b0_30' => ['cls' => 'is-success', 'color' => 'var(--success)'],
                            'b31_60' => ['cls' => 'is-info', 'color' => 'var(--info)'],
                            'b61_90' => ['cls' => 'is-warning', 'color' => 'var(--warning)'],
                            'b90_plus' => ['cls' => 'is-danger', 'color' => 'var(--danger)'],
                        ];
                        $topCustList = $ac['top_customers'] ?? [];
                        $upcomingVendors = $ac['vendor_upcoming'] ?? [];
                    @endphp
                    <div class="row">
                        <div class="col-12">
                            <div class="card" id="card-aging-cashflow">
                                <div class="card-header border-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-timer-line me-2 fs-20" style="color: var(--brand);"></i>
                                                Aging Piutang Customer &amp; Jatuh Tempo Vendor
                                            </h4>
                                            <p class="text-muted mb-0 fs-13">
                                                Pemantauan umur piutang belum lunas serta tagihan vendor jatuh tempo dibanding sisa anggaran aktif
                                            </p>
                                        </div>
                                        <span class="badge-tint badge-tint-neutral text-nowrap tabular-nums">
                                            Total Piutang: Rp {{ number_format($ac['aging_total_nominal'] ?? 0, 0, ',', '.') }} ({{ $ac['aging_total_count'] ?? 0 }} inv)
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row g-4">
                                        <!-- Kolom Kiri: Aging Piutang Customer -->
                                        <div class="col-xl-7">
                                            <div class="sub-panel p-3 h-100 d-flex flex-column">
                                                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-hourglass-line me-2" style="color: var(--brand);"></i>
                                                        Umur Piutang Customer (Invoice Belum Lunas)
                                                    </h5>
                                                    <a href="{{ route('list_invoice_tokabe') }}" class="fs-12 text-decoration-none" style="color: var(--brand);">Lihat Semua</a>
                                                </div>

                                                <div class="row g-2 mb-3">
                                                    @foreach(['b0_30', 'b31_60', 'b61_90', 'b90_plus'] as $bKey)
                                                        @php
                                                            $bData = $buckets[$bKey] ?? ['label' => $bKey, 'count' => 0, 'nominal' => 0];
                                                            $bStyle = $bucketStyleMap[$bKey];
                                                        @endphp
                                                        <div class="col-sm-3 col-6">
                                                            <div class="aging-pill {{ $bStyle['cls'] }}">
                                                                <div class="fs-11 fw-semibold mb-1" style="color: {{ $bStyle['color'] }};">{{ $bData['label'] }}</div>
                                                                <div class="fs-14 fw-bold text-light tabular-nums">Rp {{ number_format($bData['nominal'], 0, ',', '.') }}</div>
                                                                <div class="fs-11 text-muted mt-0.5 tabular-nums">{{ $bData['count'] }} invoice</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="fs-12 fw-semibold text-light mb-2">Semua Customer Piutang Belum Lunas ({{ count($topCustList) }} Customer)</div>
                                                <div class="dash-table-wrapper flex-grow-1 overflow-auto" style="max-height: 360px;">
                                                    <table class="dash-table align-middle mb-0">
                                                        <thead style="position: sticky; top: 0; z-index: 5;">
                                                            <tr>
                                                                <th class="ps-3 py-2 text-start">CUSTOMER</th>
                                                                <th class="py-2 text-center">JML INV</th>
                                                                <th class="py-2 text-center">UMUR MAKS</th>
                                                                <th class="pe-3 py-2 text-end">SISA PIUTANG</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($topCustList as $cust)
                                                                @php
                                                                    $ageColor = $cust['max_days'] > 90 ? 'var(--danger)' : ($cust['max_days'] > 60 ? 'var(--warning)' : ($cust['max_days'] > 30 ? 'var(--info)' : 'var(--success)'));
                                                                @endphp
                                                                <tr>
                                                                    <td class="ps-3 py-2 text-light text-truncate" style="max-width: 220px;" title="{{ $cust['customer'] }}">{{ $cust['customer'] }}</td>
                                                                    <td class="py-2 text-center text-muted tabular-nums">{{ $cust['invoice_count'] }}</td>
                                                                    <td class="py-2 text-center tabular-nums">
                                                                        <span style="color: {{ $ageColor }}; font-weight: 600;">{{ $cust['max_days'] }} hr</span>
                                                                    </td>
                                                                    <td class="pe-3 py-2 text-end fw-semibold text-light tabular-nums">Rp {{ number_format($cust['total_sisa'], 0, ',', '.') }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted py-4 fs-12">Tidak ada piutang belum lunas.</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kolom Kanan: Jatuh Tempo Vendor & Sisa Anggaran -->
                                        <div class="col-xl-5">
                                            <div class="sub-panel p-3 h-100 d-flex flex-column">
                                                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-calendar-todo-line me-2" style="color: var(--warning);"></i>
                                                        Jatuh Tempo Vendor &amp; Anggaran
                                                    </h5>
                                                    <a href="{{ route('pembelian.index') }}" class="fs-12 text-decoration-none" style="color: var(--brand);">Kelola</a>
                                                </div>

                                                <div class="row g-2 mb-3">
                                                    <div class="col-4">
                                                        <div class="aging-pill is-danger p-2">
                                                            <div class="fs-11 fw-semibold" style="color: var(--danger);">Overdue</div>
                                                            <div class="fs-13 fw-bold text-light tabular-nums">Rp {{ number_format($ac['vendor_overdue_nominal'] ?? 0, 0, ',', '.') }}</div>
                                                            <div class="fs-11 text-muted tabular-nums">{{ $ac['vendor_overdue_count'] ?? 0 }} inv</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="aging-pill is-warning p-2">
                                                            <div class="fs-11 fw-semibold" style="color: var(--warning);">≤ 14 Hari</div>
                                                            <div class="fs-13 fw-bold text-light tabular-nums">Rp {{ number_format($ac['vendor_due14_nominal'] ?? 0, 0, ',', '.') }}</div>
                                                            <div class="fs-11 text-muted tabular-nums">{{ $ac['vendor_due14_count'] ?? 0 }} inv</div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="aging-pill is-info p-2">
                                                            <div class="fs-11 fw-semibold" style="color: var(--info);">Sisa Budget</div>
                                                            <div class="fs-13 fw-bold text-light tabular-nums">Rp {{ number_format($ac['total_sisa_anggaran'] ?? 0, 0, ',', '.') }}</div>
                                                            <div class="fs-11 text-muted">Aktif</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="fs-12 fw-semibold text-light mb-2">Semua Tagihan Vendor Belum Lunas ({{ count($upcomingVendors) }} Tagihan)</div>
                                                <div class="dash-table-wrapper flex-grow-1 overflow-auto" style="max-height: 360px;">
                                                    <table class="dash-table align-middle mb-0">
                                                        <thead style="position: sticky; top: 0; z-index: 5;">
                                                            <tr>
                                                                <th class="ps-3 py-2 text-start">VENDOR / INV</th>
                                                                <th class="py-2 text-center">JTO</th>
                                                                <th class="pe-3 py-2 text-end">SISA</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($upcomingVendors as $uv)
                                                                @php
                                                                    $jtoColor = $uv['days_diff'] < 0 ? 'var(--danger)' : ($uv['days_diff'] <= 14 ? 'var(--warning)' : 'var(--text-secondary)');
                                                                    $jtoBadge = $uv['days_diff'] < 0 ? ('Lewat ' . abs($uv['days_diff']) . ' hr') : ($uv['days_diff'] === 0 ? 'Hari ini' : ('H-' . $uv['days_diff']));
                                                                @endphp
                                                                <tr>
                                                                    <td class="ps-3 py-2">
                                                                        <div class="text-light fs-12 fw-medium text-truncate" style="max-width: 170px;" title="{{ $uv['vendor'] }}">{{ $uv['vendor'] }}</div>
                                                                        <div class="text-muted fs-11">{{ $uv['nomor_inv'] }}</div>
                                                                    </td>
                                                                    <td class="py-2 text-center text-nowrap">
                                                                        <div class="fs-11 text-light">{{ $uv['jto'] }}</div>
                                                                        <div class="fs-11 fw-semibold tabular-nums" style="color: {{ $jtoColor }};">{{ $jtoBadge }}</div>
                                                                    </td>
                                                                    <td class="pe-3 py-2 text-end fw-semibold text-light tabular-nums text-nowrap">Rp {{ number_format($uv['sisa'], 0, ',', '.') }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="3" class="text-center text-muted py-4 fs-12">Tidak ada tagihan vendor yang belum lunas.</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- BLOK B: RINGKASAN & KEPATUHAN PERPAJAKAN + MARGIN BULAN INI    -->
                    <!-- ============================================================== -->
                    @php
                        $tc = $taxCompliance ?? [];
                        $estPpn = (float) ($tc['estimasi_ppn_selisih'] ?? 0);
                        $estPpnStatus = $tc['estimasi_ppn_status'] ?? 'Nihil';
                        $estPpnColor = $estPpnStatus === 'Kurang Bayar' ? 'var(--danger)' : ($estPpnStatus === 'Lebih Bayar' ? 'var(--info)' : 'var(--success)');
                        $estPpnBg = $estPpnStatus === 'Kurang Bayar' ? 'var(--danger-subtle)' : ($estPpnStatus === 'Lebih Bayar' ? 'var(--info-subtle)' : 'var(--success-subtle)');
                        $totalDokMissing = (int) ($tc['inv_belum_faktur_pajak'] ?? 0) + (int) ($tc['inv_belum_bupot_pph'] ?? 0);
                        $sptUnpaidCount = (int) ($tc['spt_belum_bayar_count'] ?? 0);
                        $sptLateCount = (int) ($tc['spt_terlambat_count'] ?? 0);
                        $estLaba = (float) ($tc['estimasi_laba_bulan'] ?? 0);
                        $marginPct = (float) ($tc['margin_persen'] ?? 0);
                        $topBebanList = $tc['top_beban_kategori'] ?? [];
                        $maxBebanVal = collect($topBebanList)->max('total_nominal') ?: 1;
                    @endphp
                    <div class="row">
                        <div class="col-12">
                            <div class="card" id="card-ringkasan-pajak">
                                <div class="card-header border-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-scales-3-line me-2 fs-20" style="color: var(--brand);"></i>
                                                Ringkasan &amp; Kepatuhan Perpajakan
                                            </h4>
                                            <p class="text-muted mb-0 fs-13">
                                                Estimasi posisi pajak, kelengkapan dokumen, serta estimasi margin operasional — periode {{ $tc['periode_label'] ?? date('F Y') }}
                                            </p>
                                        </div>
                                        <form method="GET" action="{{ route('dashboard.tkb') }}#card-ringkasan-pajak" class="d-flex flex-wrap align-items-center gap-2 mb-0">
                                            <input type="hidden" name="perf_bulan" value="{{ $perfBulanRaw ?? 'all' }}">
                                            <input type="hidden" name="perf_tahun" value="{{ $perfTahun ?? date('Y') }}">
                                            <select name="tax_bulan" class="dash-select" style="min-width: 145px;" onchange="this.form.submit()" aria-label="Pilih Bulan Pajak">
                                                <option value="all" {{ ($taxBulanRaw ?? '') === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                                                @foreach(($bulanList ?? []) as $mNum => $mLabel)
                                                    <option value="{{ $mNum }}" {{ (string)($taxBulanRaw ?? '') === (string)$mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                                                @endforeach
                                            </select>
                                            <select name="tax_tahun" class="dash-select" style="min-width: 100px;" onchange="this.form.submit()" aria-label="Pilih Tahun Pajak">
                                                @foreach(($availableYears ?? [date('Y')]) as $yr)
                                                    <option value="{{ $yr }}" {{ (int)($taxTahun ?? date('Y')) === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <!-- Baris 1: 4 Kartu KPI Pajak -->
                                    <div class="row g-3 mb-3">
                                        <!-- 1. Estimasi PPN Bulan Ini -->
                                        <div class="col-xl-3 col-md-6">
                                            <div class="exec-stat-box is-clickable d-flex flex-column justify-content-between" role="button" tabindex="0" onclick="openTaxDetailModal('ppn')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openTaxDetailModal('ppn');}">
                                                <div>
                                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                                        <span class="exec-stat-label">Estimasi PPN ({{ $tc['periode_label'] ?? date('F Y') }})</span>
                                                        <span class="exec-stat-icon" style="background: {{ $estPpnBg }}; color: {{ $estPpnColor }};">
                                                            <i class="ri-percent-line"></i>
                                                        </span>
                                                    </div>
                                                    <div class="exec-stat-value tabular-nums mb-1" style="color: {{ $estPpnColor }};">
                                                        Rp {{ number_format(abs($estPpn), 0, ',', '.') }}
                                                    </div>
                                                    <span class="badge fs-11 fw-semibold" style="background: {{ $estPpnBg }}; color: {{ $estPpnColor }};">
                                                        {{ $estPpnStatus }}
                                                    </span>
                                                </div>
                                                <div class="mt-3 pt-2 border-top fs-12" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted">Keluaran (01/04)</span>
                                                        <span class="text-light tabular-nums">Rp {{ number_format($tc['ppn_keluaran_sendiri'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted">Masukan (Kredit)</span>
                                                        <span class="text-light tabular-nums">Rp {{ number_format($tc['ppn_masukan_kredit'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">WAPU (02/03)</span>
                                                        <span style="color: var(--info);" class="tabular-nums">Rp {{ number_format($tc['ppn_keluaran_wapu'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <span class="exec-card-hint">
                                                        Lihat Rincian ({{ count($tc['ppn_keluaran_list'] ?? []) + count($tc['ppn_masukan_list'] ?? []) }}) <i class="ri-arrow-right-s-line align-middle"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 2. Posisi PPh 23 Bulan Ini -->
                                        <div class="col-xl-3 col-md-6">
                                            <div class="exec-stat-box is-clickable d-flex flex-column justify-content-between" role="button" tabindex="0" onclick="openTaxDetailModal('pph23')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openTaxDetailModal('pph23');}">
                                                <div>
                                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                                        <span class="exec-stat-label">Posisi PPh 23 ({{ $tc['periode_label'] ?? date('F Y') }})</span>
                                                        <span class="exec-stat-icon" style="background: var(--info-subtle); color: var(--info);">
                                                            <i class="ri-exchange-funds-line"></i>
                                                        </span>
                                                    </div>
                                                    <div class="fs-12 text-muted mb-1">Dipotong Customer (Kredit)</div>
                                                    <div class="exec-stat-value tabular-nums mb-2" style="color: var(--success);">
                                                        Rp {{ number_format($tc['pph23_customer'] ?? 0, 0, ',', '.') }}
                                                    </div>
                                                </div>
                                                <div class="mt-2 pt-2 border-top fs-12" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="text-muted">Dipotong ke Vendor (Setor)</span>
                                                        <span class="fw-semibold tabular-nums" style="color: var(--warning);">Rp {{ number_format($tc['pph23_vendor'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="text-muted fs-11 mt-1 mb-2">
                                                        Jatuh tempo setor PPh: tgl 15 bulan berikutnya
                                                    </div>
                                                    <span class="exec-card-hint">
                                                        Lihat Rincian ({{ count($tc['pph23_customer_list'] ?? []) + count($tc['pph23_vendor_list'] ?? []) }}) <i class="ri-arrow-right-s-line align-middle"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 3. Kepatuhan Dokumen Pajak -->
                                        <div class="col-xl-3 col-md-6">
                                            <div class="exec-stat-box is-clickable d-flex flex-column justify-content-between" role="button" tabindex="0" onclick="openTaxDetailModal('dokumen')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openTaxDetailModal('dokumen');}">
                                                <div>
                                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                                        <span class="exec-stat-label">Dokumen Pajak ({{ $tc['periode_label'] ?? date('Y') }})</span>
                                                        <span class="exec-stat-icon" style="background: {{ $totalDokMissing > 0 ? 'var(--warning-subtle)' : 'var(--success-subtle)' }}; color: {{ $totalDokMissing > 0 ? 'var(--warning)' : 'var(--success)' }};">
                                                            <i class="ri-file-warning-line"></i>
                                                        </span>
                                                    </div>
                                                    <div class="exec-stat-value tabular-nums mb-1" style="color: {{ $totalDokMissing > 0 ? 'var(--warning)' : 'var(--success)' }};">
                                                        {{ $totalDokMissing }} <span class="fs-13 fw-normal text-muted">belum lengkap</span>
                                                    </div>
                                                </div>
                                                <div class="mt-2 pt-2 border-top fs-12" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted">Inv. PPN belum Faktur</span>
                                                        <span class="fw-semibold tabular-nums" style="color: {{ ($tc['inv_belum_faktur_pajak'] ?? 0) > 0 ? 'var(--warning)' : 'var(--success)' }};">{{ $tc['inv_belum_faktur_pajak'] ?? 0 }} inv</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">Inv. PPh belum Bupot</span>
                                                        <span class="fw-semibold tabular-nums" style="color: {{ ($tc['inv_belum_bupot_pph'] ?? 0) > 0 ? 'var(--warning)' : 'var(--success)' }};">{{ $tc['inv_belum_bupot_pph'] ?? 0 }} inv</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="exec-card-hint">
                                                            Lihat Rincian ({{ $totalDokMissing }}) <i class="ri-arrow-right-s-line align-middle"></i>
                                                        </span>
                                                        <a href="{{ route('list_invoice_tokabe') }}" onclick="event.stopPropagation();" class="fs-11 text-muted text-decoration-none">Invoice ›</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- 4. SPT Masa Belum Disetor / Terlambat -->
                                        <div class="col-xl-3 col-md-6">
                                            <div class="exec-stat-box is-clickable d-flex flex-column justify-content-between" role="button" tabindex="0" onclick="openTaxDetailModal('spt')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openTaxDetailModal('spt');}">
                                                <div>
                                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                                        <span class="exec-stat-label">SPT Masa Belum Disetor</span>
                                                        <span class="exec-stat-icon" style="background: {{ $sptLateCount > 0 ? 'var(--danger-subtle)' : ($sptUnpaidCount > 0 ? 'var(--warning-subtle)' : 'var(--success-subtle)') }}; color: {{ $sptLateCount > 0 ? 'var(--danger)' : ($sptUnpaidCount > 0 ? 'var(--warning)' : 'var(--success)') }};">
                                                            <i class="ri-alarm-warning-line"></i>
                                                        </span>
                                                    </div>
                                                    <div class="exec-stat-value tabular-nums mb-1" style="color: {{ $sptLateCount > 0 ? 'var(--danger)' : ($sptUnpaidCount > 0 ? 'var(--warning)' : 'var(--success)') }};">
                                                        Rp {{ number_format($tc['spt_belum_bayar_nominal'] ?? 0, 0, ',', '.') }}
                                                    </div>
                                                </div>
                                                <div class="mt-2 pt-2 border-top fs-12" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="text-muted">Belum Dibayar</span>
                                                        <span class="text-light fw-semibold tabular-nums">{{ $sptUnpaidCount }} SPT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="text-muted">Terlambat (Overdue)</span>
                                                        <span class="fw-semibold tabular-nums" style="color: {{ $sptLateCount > 0 ? 'var(--danger)' : 'var(--success)' }};">{{ $sptLateCount }} SPT</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="exec-card-hint">
                                                            Lihat Rincian ({{ $sptUnpaidCount }}) <i class="ri-arrow-right-s-line align-middle"></i>
                                                        </span>
                                                        <a href="{{ route('spt-masa.index') }}" onclick="event.stopPropagation();" class="fs-11 text-muted text-decoration-none">SPT Masa ›</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Baris 2: Estimasi Laba Rugi & Top 3 Kategori Beban -->
                                    <div class="row g-3">
                                        <div class="col-xl-7">
                                            <div class="sub-panel p-3 h-100">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-funds-line me-2" style="color: var(--chart-series-2);"></i>
                                                        Estimasi Laba Rugi ({{ $tc['periode_label'] ?? date('F Y') }})
                                                    </h5>
                                                    <span class="badge fs-11 fw-semibold tabular-nums" style="background: {{ $estLaba >= 0 ? 'var(--success-subtle)' : 'var(--danger-subtle)' }}; color: {{ $estLaba >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                                        Margin {{ number_format($marginPct, 1, ',', '.') }}%
                                                    </span>
                                                </div>
                                                <div class="row g-2 text-start">
                                                    <div class="col-sm-3 col-6">
                                                        <div class="fs-11 text-muted mb-1">Omzet DPP (Non-PPN)</div>
                                                        <div class="fs-14 fw-semibold text-light tabular-nums">Rp {{ number_format($tc['omzet_dpp_bulan'] ?? 0, 0, ',', '.') }}</div>
                                                    </div>
                                                    <div class="col-sm-3 col-6">
                                                        <div class="fs-11 text-muted mb-1">− Pembelian Vendor</div>
                                                        <div class="fs-14 fw-semibold tabular-nums" style="color: var(--warning);">Rp {{ number_format($tc['hpp_pembelian_bulan'] ?? 0, 0, ',', '.') }}</div>
                                                    </div>
                                                    <div class="col-sm-3 col-6">
                                                        <div class="fs-11 text-muted mb-1">− Beban Operasional</div>
                                                        <div class="fs-14 fw-semibold tabular-nums" style="color: var(--danger);">Rp {{ number_format($tc['beban_ops_bulan'] ?? 0, 0, ',', '.') }}</div>
                                                    </div>
                                                    <div class="col-sm-3 col-6">
                                                        <div class="fs-11 text-muted mb-1">= Estimasi Laba</div>
                                                        <div class="fs-14 fw-bold tabular-nums" style="color: {{ $estLaba >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                                                            {{ $estLaba < 0 ? '−' : '' }}Rp {{ number_format(abs($estLaba), 0, ',', '.') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-5">
                                            <div class="sub-panel p-3 h-100">
                                                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-bar-chart-horizontal-line me-2" style="color: var(--brand);"></i>
                                                        Top 3 Kategori Beban ({{ $tc['periode_label'] ?? date('F Y') }})
                                                    </h5>
                                                </div>
                                                @forelse($topBebanList as $tb)
                                                    @php $pctBar = min(100, round(($tb['total_nominal'] / $maxBebanVal) * 100)); @endphp
                                                    <div class="{{ !$loop->last ? 'mb-2' : '' }}">
                                                        <div class="d-flex justify-content-between fs-12 mb-1">
                                                            <span class="text-light text-truncate pe-2">{{ $tb['nama_kategori'] }}</span>
                                                            <span class="text-muted tabular-nums text-nowrap">Rp {{ number_format($tb['total_nominal'], 0, ',', '.') }}</span>
                                                        </div>
                                                        <div class="exec-progress-track">
                                                            <div class="exec-progress-bar" style="width: {{ $pctBar }}%;"></div>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="text-muted fs-12 py-2">Belum ada transaksi beban operasional bulan ini.</div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- BLOK D: TOP CUSTOMER, PERFORMA SALES & STATISTIK SPH           -->
                    <!-- ============================================================== -->
                    @php
                        $csp = $customerSalesSph ?? [];
                        $topCustOmzet = $csp['top_customers'] ?? [];
                        $orderByList = $csp['order_by_breakdown'] ?? [];
                        $salesByName = $csp['sales_by_name'] ?? [];
                        $adminPerf = $csp['admin_performance'] ?? [];
                        $recentSuratList = $csp['recent_surat'] ?? [];
                    @endphp
                    <div class="row">
                        <div class="col-12">
                            <div class="card" id="card-top-customer-sales-sph">
                                <div class="card-header border-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-trophy-line me-2 fs-20" style="color: var(--brand);"></i>
                                                Top Customer, Sumber Order &amp; Ringkasan Surat
                                            </h4>
                                            <p class="text-muted mb-0 fs-13">
                                                Kontribusi omzet DPP per customer, sumber order (WhatsApp, Procurement, Sales), PIC Admin &amp; ringkasan surat (SPH, SPB, SPJ, SPL) — periode {{ $csp['periode_label'] ?? date('Y') }}
                                            </p>
                                        </div>
                                        <form method="GET" action="{{ route('dashboard.tkb') }}#card-top-customer-sales-sph" class="d-flex flex-wrap align-items-center gap-2 mb-0">
                                            <input type="hidden" name="tax_bulan" value="{{ $taxBulanRaw ?? date('n') }}">
                                            <input type="hidden" name="tax_tahun" value="{{ $taxTahun ?? date('Y') }}">
                                            <select name="perf_bulan" class="dash-select" style="min-width: 145px;" onchange="this.form.submit()" aria-label="Pilih Bulan Performa">
                                                <option value="all" {{ ($perfBulanRaw ?? 'all') === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                                                @foreach(($bulanList ?? []) as $mNum => $mLabel)
                                                    <option value="{{ $mNum }}" {{ (string)($perfBulanRaw ?? 'all') === (string)$mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                                                @endforeach
                                            </select>
                                            <select name="perf_tahun" class="dash-select" style="min-width: 100px;" onchange="this.form.submit()" aria-label="Pilih Tahun Performa">
                                                @foreach(($availableYears ?? [date('Y')]) as $yr)
                                                    <option value="{{ $yr }}" {{ (int)($perfTahun ?? date('Y')) === (int)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div class="row g-4">
                                        <!-- Kolom 1: Top 10 Customer -->
                                        <div class="col-xl-5">
                                            <div class="sub-panel p-3 h-100 d-flex flex-column">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-user-star-line me-2" style="color: var(--brand);"></i>
                                                        Top 10 Customer (Omzet DPP)
                                                    </h5>
                                                    <span class="badge-tint badge-tint-neutral fs-11 tabular-nums">
                                                        Total: Rp {{ number_format($csp['total_omzet'] ?? 0, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                                <div class="dash-table-wrapper flex-grow-1 overflow-auto" style="max-height: 360px;">
                                                    <table class="dash-table align-middle mb-0">
                                                        <thead style="position: sticky; top: 0; z-index: 5;">
                                                            <tr>
                                                                <th class="ps-3 py-2 text-start">CUSTOMER</th>
                                                                <th class="py-2 text-center">INV</th>
                                                                <th class="py-2 text-start" style="min-width: 90px;">PORSI</th>
                                                                <th class="pe-3 py-2 text-end">OMZET DPP</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($topCustOmzet as $cust)
                                                                <tr>
                                                                    <td class="ps-3 py-2 text-light text-truncate" style="max-width: 175px;" title="{{ $cust['customer'] }}">{{ $cust['customer'] }}</td>
                                                                    <td class="py-2 text-center text-muted tabular-nums">{{ $cust['invoice_count'] }}</td>
                                                                    <td class="py-2">
                                                                        <div class="d-flex align-items-center gap-2">
                                                                            <div class="exec-progress-track flex-grow-1" style="min-width: 44px;">
                                                                                <div class="exec-progress-bar" style="width: {{ min(100, $cust['share_persen']) }}%;"></div>
                                                                            </div>
                                                                            <span class="fs-11 text-muted tabular-nums text-nowrap">{{ number_format($cust['share_persen'], 1, ',', '.') }}%</span>
                                                                        </div>
                                                                    </td>
                                                                    <td class="pe-3 py-2 text-end fw-semibold text-light tabular-nums text-nowrap">Rp {{ number_format($cust['total_omzet'], 0, ',', '.') }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted py-4 fs-12">Belum ada transaksi invoice pada periode ini.</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kolom 2: Sumber Order (Order By) & PIC Admin -->
                                        <div class="col-xl-4">
                                            <div class="sub-panel p-3 h-100 d-flex flex-column">
                                                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-route-line me-2" style="color: var(--chart-series-2);"></i>
                                                        Sumber Order (Order By)
                                                    </h5>
                                                    <span class="badge-tint badge-tint-success fs-11 tabular-nums">{{ count($orderByList) }} Channel</span>
                                                </div>

                                                <div class="mb-3">
                                                    @forelse($orderByList as $ob)
                                                        @php
                                                            $chLower = strtolower($ob['channel']);
                                                            $chIcon = str_contains($chLower, 'whatsapp')
                                                                ? 'ri-whatsapp-line'
                                                                : (str_contains($chLower, 'procurement')
                                                                    ? 'ri-building-4-line'
                                                                    : (str_contains($chLower, 'sales') ? 'ri-user-voice-line' : 'ri-compass-3-line'));
                                                            $chColor = str_contains($chLower, 'whatsapp')
                                                                ? 'var(--success)'
                                                                : (str_contains($chLower, 'procurement')
                                                                    ? 'var(--info)'
                                                                    : (str_contains($chLower, 'sales') ? 'var(--warning)' : 'var(--brand)'));
                                                        @endphp
                                                        <div class="p-2.5 mb-2 rounded" style="background: var(--bg-surface); border: 1px solid var(--border-subtle);">
                                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                                                <div class="text-light fs-13 fw-medium d-flex align-items-center gap-2 text-truncate">
                                                                    <i class="{{ $chIcon }}" style="color: {{ $chColor }};"></i>
                                                                    <span>{{ $ob['channel'] }}</span>
                                                                </div>
                                                                <div class="text-light fs-13 fw-semibold tabular-nums text-nowrap">Rp {{ number_format($ob['total_omzet'], 0, ',', '.') }}</div>
                                                            </div>
                                                            <div class="d-flex justify-content-between fs-11 text-muted mb-1">
                                                                <span>{{ $ob['invoice_count'] }} inv &bull; {{ $ob['lunas_count'] }} Lunas</span>
                                                                <span class="tabular-nums">{{ number_format($ob['share_persen'], 1, ',', '.') }}%</span>
                                                            </div>
                                                            <div class="exec-progress-track">
                                                                <div class="exec-progress-bar" style="width: {{ min(100, $ob['share_persen']) }}%; background: {{ $chColor }};"></div>
                                                            </div>

                                                            @if(str_contains($chLower, 'sales') && !empty($salesByName))
                                                                <div class="mt-2 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                                                                    <div class="fs-10 text-uppercase text-muted mb-1">Rincian Nama Sales</div>
                                                                    @foreach($salesByName as $sb)
                                                                        <div class="d-flex justify-content-between fs-11 mb-0.5">
                                                                            <span class="text-light text-truncate pe-2">{{ $sb['sales'] }} ({{ $sb['invoice_count'] }} inv)</span>
                                                                            <span class="text-muted tabular-nums text-nowrap">Rp {{ number_format($sb['total_omzet'], 0, ',', '.') }}</span>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @empty
                                                        <div class="text-center text-muted py-3 fs-12">Belum ada data sumber order pada periode ini.</div>
                                                    @endforelse
                                                </div>

                                                <div class="pt-2 border-top mt-auto" style="border-color: var(--border-subtle) !important;">
                                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                                        <span class="fs-12 fw-semibold text-light d-flex align-items-center gap-1">
                                                            <i class="ri-user-settings-line" style="color: var(--brand);"></i>
                                                            PIC / Admin Penanggung Jawab
                                                        </span>
                                                        <span class="fs-11 text-muted">{{ count($adminPerf) }} Admin</span>
                                                    </div>
                                                    <div class="overflow-auto pe-1" style="max-height: 150px;">
                                                        @forelse($adminPerf as $ap)
                                                            <div class="mb-2">
                                                                <div class="d-flex justify-content-between fs-12 mb-0.5">
                                                                    <span class="text-light text-truncate pe-2">{{ $ap['admin'] }} <small class="text-muted">({{ $ap['invoice_count'] }} inv)</small></span>
                                                                    <span class="text-light tabular-nums text-nowrap">Rp {{ number_format($ap['total_omzet'], 0, ',', '.') }} <small class="text-muted">({{ number_format($ap['share_persen'], 1, ',', '.') }}%)</small></span>
                                                                </div>
                                                                <div class="exec-progress-track">
                                                                    <div class="exec-progress-bar" style="width: {{ min(100, $ap['share_persen']) }}%; background: var(--brand);"></div>
                                                                </div>
                                                            </div>
                                                        @empty
                                                            <div class="text-muted fs-11">Belum ada data admin pada periode ini.</div>
                                                        @endforelse
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kolom 3: Statistik Surat (SPH, SPB, SPJ, SPL) -->
                                        <div class="col-xl-3">
                                            <div class="sub-panel p-3 h-100 d-flex flex-column">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold d-flex align-items-center">
                                                        <i class="ri-mail-send-line me-2" style="color: var(--info);"></i>
                                                        Statistik Surat
                                                    </h5>
                                                    <span class="badge-tint badge-tint-neutral fs-11 tabular-nums">{{ $csp['surat_total_periode'] ?? 0 }} Surat</span>
                                                </div>

                                                <div class="row g-2 mb-2">
                                                    <div class="col-6">
                                                        <a href="{{ route('sph.index') }}" class="text-decoration-none d-block">
                                                            <div class="aging-pill is-info p-2 text-center">
                                                                <div class="fs-11 fw-semibold" style="color: var(--info);">SPH</div>
                                                                <div class="fs-16 fw-bold text-light tabular-nums">{{ $csp['sph_total'] ?? 0 }}</div>
                                                                <div class="fs-10 text-muted">{{ $csp['sph_aktif'] ?? 0 }} Aktif &bull; {{ $csp['sph_batal'] ?? 0 }} Batal</div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a href="{{ route('daftar-spb') }}" class="text-decoration-none d-block">
                                                            <div class="aging-pill is-success p-2 text-center">
                                                                <div class="fs-11 fw-semibold" style="color: var(--success);">SPB</div>
                                                                <div class="fs-16 fw-bold text-light tabular-nums">{{ $csp['spb_total'] ?? 0 }}</div>
                                                                <div class="fs-10 text-muted">Pengiriman</div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a href="{{ route('spj.index') }}" class="text-decoration-none d-block">
                                                            <div class="aging-pill is-warning p-2 text-center">
                                                                <div class="fs-11 fw-semibold" style="color: var(--warning);">SPJ</div>
                                                                <div class="fs-16 fw-bold text-light tabular-nums">{{ $csp['spj_total'] ?? 0 }}</div>
                                                                <div class="fs-10 text-muted">Perintah Jalan</div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-6">
                                                        <a href="{{ route('spl.index') }}" class="text-decoration-none d-block">
                                                            <div class="aging-pill p-2 text-center">
                                                                <div class="fs-11 fw-semibold" style="color: var(--brand);">SPL</div>
                                                                <div class="fs-16 fw-bold text-light tabular-nums">{{ $csp['spl_total'] ?? 0 }}</div>
                                                                <div class="fs-10 text-muted">Lainnya</div>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="fs-11 text-muted mb-3">
                                                    Periode {{ $csp['periode_label'] ?? date('Y') }}:
                                                    <strong class="text-light tabular-nums">{{ $csp['surat_total_periode'] ?? 0 }} Surat</strong> &bull;
                                                    <strong class="text-light tabular-nums">{{ $csp['total_invoice_periode'] ?? 0 }} Invoice</strong>
                                                </div>

                                                <div class="fs-12 fw-semibold text-light mb-2">5 Surat Terbaru</div>
                                                <div class="flex-grow-1 overflow-auto" style="max-height: 245px;">
                                                    @forelse($recentSuratList as $sr)
                                                        @php
                                                            $tipeBg = match ($sr['tipe'] ?? '') {
                                                                'SPH' => 'var(--info-subtle)',
                                                                'SPB' => 'var(--success-subtle)',
                                                                'SPJ' => 'var(--warning-subtle)',
                                                                default => 'var(--brand-subtle)',
                                                            };
                                                            $tipeColor = match ($sr['tipe'] ?? '') {
                                                                'SPH' => 'var(--info)',
                                                                'SPB' => 'var(--success)',
                                                                'SPJ' => 'var(--warning)',
                                                                default => 'var(--brand)',
                                                            };
                                                        @endphp
                                                        <a href="{{ $sr['url'] }}" class="text-decoration-none d-block p-2 mb-2 rounded" style="background: var(--bg-surface); border: 1px solid var(--border-subtle);">
                                                            <div class="d-flex justify-content-between align-items-center gap-1 mb-0.5">
                                                                <span class="badge fs-10 fw-semibold" style="background: {{ $tipeBg }}; color: {{ $tipeColor }};">{{ $sr['tipe'] }}</span>
                                                                <span class="text-muted fs-10">{{ $sr['tanggal'] }}</span>
                                                            </div>
                                                            <div class="text-light fs-12 fw-medium text-truncate" title="{{ $sr['nomor'] }}">{{ $sr['nomor'] }}</div>
                                                            <div class="text-muted fs-11 text-truncate" title="{{ $sr['tujuan'] }}">{{ $sr['tujuan'] }}</div>
                                                        </a>
                                                    @empty
                                                        <div class="text-center text-muted py-3 fs-12">Belum ada surat pada periode ini.</div>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- GRAFIK PENJUALAN ITEM & PILIHAN PAJAK DARI ITEM                -->
                    <!-- POSISI: TEPAT DI BAWAH GRAFIK AKTIVITAS PEMBAYARAN             -->
                    <!-- ============================================================== -->
                    <div class="row motion-card-2">
                        <div class="col-12">
                            <div class="card" id="card-grafik-penjualan-item">
                                <div class="card-header border-0 pb-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-pie-chart-2-fill me-2 fs-20" style="color: var(--brand);"></i>
                                                Grafik Penjualan Item & Pilihan Pajak
                                            </h4>
                                            <p class="text-muted mb-0 fs-13">
                                                Visualisasi penjualan per item produk beserta parameter pilihan pajak (PPN, PPh, PPN & PPh, Tanpa Pajak)
                                            </p>
                                        </div>

                                        <!-- Filter Toolbar -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 w-100 mt-2">
                                            <!-- Timeframe Segmented Control -->
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <div class="segmented-control" role="group">
                                                    <button type="button" class="segmented-item" onclick="switchItemTimeframe('today')" id="btn-item-today" title="Filter Hari Ini">
                                                        Hari Ini
                                                    </button>
                                                    <button type="button" class="segmented-item" onclick="switchItemTimeframe('week')" id="btn-item-week" title="Filter Minggu Ini">
                                                        Minggu Ini
                                                    </button>
                                                    <button type="button" class="segmented-item" onclick="switchItemTimeframe('month')" id="btn-item-month" title="Filter Bulan Ini">
                                                        Bulan Ini
                                                    </button>
                                                    <button type="button" class="segmented-item active" onclick="switchItemTimeframe('year')" id="btn-item-year" title="Filter Tahun Ini">
                                                        Tahun Ini
                                                    </button>
                                                    <button type="button" class="segmented-item" onclick="switchItemTimeframe('last_year')" id="btn-item-last_year" title="Filter Tahun Lalu">
                                                        Tahun Lalu
                                                    </button>
                                                </div>

                                                <button type="button" class="btn-custom-filter" onclick="toggleCustomFilterItem()" id="btn-item-custom-toggle" title="Filter Khusus Tanggal, Bulan, atau Rentang">
                                                    <i class="ri-filter-3-line"></i> Filter Kustom <i class="ri-arrow-down-s-line chevron-rotate" id="icon-toggle-item-custom"></i>
                                                </button>
                                            </div>

                                            <!-- Filter Pilihan Pajak & Metrik Penjualan -->
                                            <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                                                <!-- Dropdown Filter Pilihan Pajak -->
                                                <div class="d-flex align-items-center gap-2 pajak-filter-wrap">
                                                    <span class="fs-12 text-muted fw-medium text-nowrap"><i class="ri-shield-check-line me-1" style="color: var(--brand);"></i>Pajak:</span>
                                                    <select id="select-filter-item-pajak" class="dash-select" style="min-width: 175px;" onchange="onTaxFilterChanged(this.value)">
                                                        <option value="all">Semua Pilihan Pajak</option>
                                                        <option value="ppn">PPN</option>
                                                        <option value="pph">PPh</option>
                                                        <option value="ppn_pph">PPN & PPh</option>
                                                        <option value="tanpa_pajak">Tanpa Pajak</option>
                                                    </select>
                                                </div>

                                                <!-- Toggle Metrik Nilai vs Unit (Segmented) -->
                                                <div class="segmented-control" role="group">
                                                    <button type="button" class="segmented-item active btn-item-metric" id="btn-item-metric-nominal" onclick="switchItemMetric('nominal')">
                                                        <i class="ri-money-dollar-circle-line me-1"></i>Nilai (Rp)
                                                    </button>
                                                    <button type="button" class="segmented-item btn-item-metric" id="btn-item-metric-qty" onclick="switchItemMetric('qty')">
                                                        <i class="ri-shopping-cart-2-line me-1"></i>Jumlah Unit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Custom Filter Panel (Expands when Filter Custom is clicked) -->
                                    <div id="item-custom-filter-box" class="custom-filter-panel mt-3 p-3" style="display: none;">
                                        <div class="d-flex align-items-start justify-content-between gap-2">
                                            <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" style="min-width: 0;">
                                                <span class="fs-12 fw-semibold text-muted text-uppercase" style="letter-spacing: 0.06em;">
                                                    <i class="ri-filter-line me-1" style="color: var(--brand);"></i>Pilih Spesifik:
                                                </span>
                                                
                                                <!-- Mode selector segmented -->
                                                <div class="segmented-control" role="group">
                                                    <button type="button" class="segmented-item active" id="btn-item-mode-date" onclick="setItemCustomMode('date')">
                                                        <i class="ri-calendar-event-line"></i>Tanggal
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-item-mode-month" onclick="setItemCustomMode('month')">
                                                        <i class="ri-calendar-2-line"></i>Bulan
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-item-mode-year" onclick="setItemCustomMode('year')">
                                                        <i class="ri-calendar-check-line"></i>Tahun
                                                    </button>
                                                    <button type="button" class="segmented-item" id="btn-item-mode-range" onclick="setItemCustomMode('range')">
                                                        <i class="ri-calendar-schedule-line"></i>Rentang
                                                    </button>
                                                </div>

                                                <!-- Form Control: Tanggal -->
                                                <div id="wrapper-item-filter-date" class="d-inline-flex align-items-center">
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-item-filter-date" value="{{ date('Y-m-d') }}">
                                                </div>

                                                <!-- Form Control: Bulan -->
                                                <div id="wrapper-item-filter-month" class="d-none align-items-center gap-1">
                                                    <select class="form-select form-select-sm dash-select" id="select-item-filter-month" style="min-width: 125px;">
                                                        @php
                                                            $bulanIndo = [
                                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                                            ];
                                                            $curMonth = (int)date('n');
                                                            $curYear = (int)date('Y');
                                                        @endphp
                                                        @foreach($bulanIndo as $num => $nama)
                                                            <option value="{{ $num }}" {{ $num == $curMonth ? 'selected' : '' }}>{{ $nama }}</option>
                                                        @endforeach
                                                    </select>
                                                    <select class="form-select form-select-sm dash-select" id="select-item-filter-month-year" style="min-width: 95px;">
                                                        @foreach($availableYears as $yr)
                                                            <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Form Control: Tahun -->
                                                <div id="wrapper-item-filter-year" class="d-none align-items-center">
                                                    <select class="form-select form-select-sm dash-select" id="select-item-filter-year" style="min-width: 105px;">
                                                        @foreach($availableYears as $yr)
                                                            <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div id="wrapper-item-filter-range" class="d-none align-items-center gap-1">
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-item-filter-start">
                                                    <span class="text-muted fs-12">s/d</span>
                                                    <input type="date" class="form-control form-control-sm dash-input" id="input-item-filter-end">
                                                </div>

                                                <!-- Tampilkan button -->
                                                <button type="button" class="btn btn-dash-primary" id="btn-apply-item-filter" onclick="applyCustomFilterItem()">
                                                    <i class="ri-search-line me-1"></i>Tampilkan
                                                </button>
                                            </div>

                                            <!-- Close button -->
                                            <div class="flex-shrink-0 ms-auto">
                                                <button type="button" class="btn btn-ghost-secondary btn-sm" onclick="toggleCustomFilterItem()" title="Tutup Filter Khusus">
                                                    <i class="ri-close-line fs-16 align-middle"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body pt-3 pb-3">
                                    <!-- Periode Aktif Banner -->
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="text-muted fs-13">Periode Aktif:</span>
                                            <span class="badge-tint badge-tint-brand" id="badge-item-period-text">
                                                <i class="ri-calendar-line"></i> Tahun Ini ({{ date('Y') }})
                                            </span>
                                            <span class="badge-tint badge-tint-success" id="badge-item-tax-text">
                                                <i class="ri-shield-check-line"></i> Semua Pilihan Pajak
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-muted fs-12" id="badge-item-count-text">Memuat item...</span>
                                        </div>
                                    </div>

                                    <!-- 4 Clean Finance KPI Cards (No Repeated Circle Avatars) -->
                                    <div class="row g-3 mb-4">
                                        <!-- Stat 1: Total Unit Terjual -->
                                        <div class="col-xl-3 col-sm-6">
                                            <div class="stat-box d-flex flex-column justify-content-between h-100">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="stat-overline">TOTAL UNIT TERJUAL</span>
                                                    <span class="badge-tint badge-tint-neutral"><i class="ri-shopping-cart-2-line me-1"></i>Volume</span>
                                                </div>
                                                <div>
                                                    <div class="stat-value-big tabular-nums" id="stat-item-qty">0 Unit</div>
                                                    <div class="stat-caption">Kuantitas produk keluar</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Stat 2: Nilai Penjualan -->
                                        <div class="col-xl-3 col-sm-6">
                                            <div class="stat-box d-flex flex-column justify-content-between h-100">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="stat-overline">TOTAL NILAI PENJUALAN</span>
                                                    <span class="badge-tint badge-tint-success"><i class="ri-money-dollar-circle-line me-1"></i>Omzet</span>
                                                </div>
                                                <div>
                                                    <div class="stat-value-big tabular-nums" id="stat-item-nominal">Rp 0</div>
                                                    <div class="stat-caption">Akumulasi penjualan item</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Stat 3: Item Terlaris -->
                                        <div class="col-xl-3 col-sm-6">
                                            <div class="stat-box d-flex flex-column justify-content-between h-100">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="stat-overline">ITEM TERLARIS</span>
                                                    <span class="badge-tint badge-tint-brand"><i class="ri-medal-line me-1"></i>Top Item</span>
                                                </div>
                                                <div>
                                                    <div class="fs-18 fw-bold text-white text-truncate mb-1" id="stat-item-top" title="-">-</div>
                                                    <div class="stat-caption">Kontribusi penjualan tertinggi</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Stat 4: Pajak Dominan -->
                                        <div class="col-xl-3 col-sm-6">
                                            <div class="stat-box d-flex flex-column justify-content-between h-100">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="stat-overline">PILIHAN PAJAK DOMINAN</span>
                                                    <span class="badge-tint badge-tint-warning"><i class="ri-percent-line me-1"></i>Pajak</span>
                                                </div>
                                                <div>
                                                    <div class="fs-18 fw-bold text-white text-truncate mb-1" id="stat-item-dominant-tax" title="-">-</div>
                                                    <div class="stat-caption">Skema perpajakan dominan</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Main Content: Dua Kolom (Left: Grafik Penjualan Item, Right: Donut Pilihan Pajak) -->
                                    <div class="row g-3">
                                        <!-- Left Column: Grafik Penjualan per Item (Top Items) -->
                                        <div class="col-xl-8">
                                            <div class="p-3 h-100 d-flex flex-column sub-panel">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-15 mb-0 fw-semibold text-light d-flex align-items-center">
                                                        <i class="ri-bar-chart-fill me-2" style="color: var(--brand);"></i>
                                                        Grafik Penjualan per Item
                                                    </h5>
                                                    <span class="badge-tint badge-tint-brand" id="badge-total-item-shown">
                                                        Top Item
                                                    </span>
                                                </div>

                                                <!-- Loading Indicator -->
                                                <div id="item-chart-loading" class="text-center py-5 d-none">
                                                    <div class="spinner-border" style="color: var(--brand); width: 2.2rem; height: 2.2rem;" role="status">
                                                        <span class="visually-hidden">Memuat data...</span>
                                                    </div>
                                                    <p class="text-muted mt-2 mb-0 fs-13">Memperbarui grafik item...</p>
                                                </div>

                                                <!-- ApexCharts Container -->
                                                <div class="chart-panel-stage">
                                                    <div id="chart_penjualan_item" class="apex-charts" dir="ltr"></div>
                                                </div>

                                                <!-- Empty State -->
                                                <div id="item-chart-empty" class="text-center py-5 d-none">
                                                    <i class="ri-inbox-line fs-36 text-muted"></i>
                                                    <p class="text-muted mt-2 mb-0 fs-13">Tidak ada data transaksi penjualan item pada periode dan filter pajak ini.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column: Grafik Donut Pilihan Pajak Item -->
                                        <div class="col-xl-4">
                                            <div class="p-3 h-100 d-flex flex-column justify-content-between sub-panel">
                                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-15 mb-0 fw-semibold text-light d-flex align-items-center">
                                                        <i class="ri-donut-chart-fill me-2" style="color: var(--chart-series-2);"></i>
                                                        Distribusi Pilihan Pajak
                                                    </h5>
                                                    <span class="badge-tint badge-tint-success" id="badge-total-pajak-count">
                                                        Pilihan Pajak
                                                    </span>
                                                </div>

                                                <!-- Donut Chart Container -->
                                                <div class="d-flex align-items-center justify-content-center flex-grow-1 py-3">
                                                    <div id="chart_pilihan_pajak_donut" class="apex-charts w-100" dir="ltr"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Bottom: Rincian Lengkap Item Penjualan (Tabel Presisi & Rapi) -->
                                    <div class="mt-4">
                                        <div class="dash-table-wrapper">
                                            <div class="py-3 px-3 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom" style="border-color: var(--border-subtle) !important; background: var(--bg-surface);">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="d-flex align-items-center justify-content-center rounded" style="background: var(--brand-subtle); color: var(--brand); width: 32px; height: 32px; border-radius: var(--radius-sm) !important;">
                                                        <i class="ri-file-list-3-line fs-16"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-14 mb-0 fw-semibold text-light">Tabel Rincian Penjualan per Item</h6>
                                                        <p class="text-muted fs-12 mb-0">Rincian performa item dari Manajemen Item beserta pilihan pajak dan kontribusinya</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge-tint badge-tint-brand" id="badge-table-total-item">
                                                        0 Item
                                                    </span>
                                                    <span class="badge-tint badge-tint-success tabular-nums" id="badge-table-grand-total">
                                                        Rp 0
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="table-responsive" id="table-rincian-item-wrapper" style="max-height: 380px; overflow-y: auto;">
                                                <table class="dash-table align-middle" id="table-rincian-item">
                                                    <thead style="position: sticky; top: 0; z-index: 2;">
                                                        <tr>
                                                            <th scope="col" style="width: 50px;" class="text-center">#</th>
                                                            <th scope="col">Nama Item (Manajemen Item)</th>
                                                            <th scope="col" class="text-center" style="width: 150px;">Pilihan Pajak</th>
                                                            <th scope="col" class="text-end pe-3" style="width: 140px;">Total Transaksi</th>
                                                            <th scope="col" class="text-end pe-3" style="width: 140px;">Jumlah Terjual</th>
                                                            <th scope="col" class="text-end pe-3" style="width: 190px;">Total Penjualan</th>
                                                            <th scope="col" class="text-end pe-3" style="width: 140px;">Kontribusi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tbody-item-detail-list">
                                                        <!-- Dynamic rows inserted by JS -->
                                                    </tbody>
                                                    <tfoot id="tfoot-item-detail" style="position: sticky; bottom: 0; z-index: 2;">
                                                        <tr class="fw-bold text-light fs-13">
                                                            <td colspan="3" class="text-uppercase text-muted fs-11" style="letter-spacing: 0.06em;">Total Keseluruhan</td>
                                                            <td class="text-end pe-3 tabular-nums" id="tfoot-total-transaksi" style="color: var(--text-tertiary);">0 Transaksi</td>
                                                            <td class="text-end pe-3 tabular-nums" id="tfoot-total-qty" style="color: var(--success-text);">0 Unit</td>
                                                            <td class="text-end pe-3 tabular-nums text-white" id="tfoot-total-nominal">Rp 0</td>
                                                            <td class="text-end pe-3 tabular-nums" style="color: var(--success-text);">100%</td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row mb-4 motion-card-3">
                        <div class="col-12">
                            <div class="card" id="card-grafik-pembelian-invoice">
                                <div class="card-header border-0 pb-0">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <div>
                                            <h4 class="card-title mb-1 d-flex align-items-center">
                                                <i class="ri-shopping-bag-3-line me-2 fs-20" style="color: var(--brand);"></i>
                                                <span id="pembelian-chart-title">Grafik Pembelian belum Dibayar per Vendor</span>
                                            </h4>
                                            <p class="text-muted mb-0 fs-13" id="pembelian-chart-subtitle">Ringkasan sisa tagihan pembelian belum dibayar per nama vendor dan pengenaan pajak.</p>
                                        </div>

                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 w-100 mt-2 pembelian-filter-row">
                                            <!-- Toggle Sumbu: Nama Vendor vs Jenis Invoice (Segmented Control) -->
                                            <div class="segmented-control" role="group" aria-label="Tampilan Sumbu">
                                                <button type="button" class="segmented-item active" id="btn-pembelian-group-vendor" onclick="setPembelianGroupBy('vendor')" title="Tampilkan per Nama Vendor">
                                                    <i class="ri-store-2-line me-1"></i>Nama Vendor
                                                </button>
                                                <button type="button" class="segmented-item" id="btn-pembelian-group-jenis" onclick="setPembelianGroupBy('jenis')" title="Tampilkan per Jenis Invoice">
                                                    <i class="ri-file-list-3-line me-1"></i>Jenis Invoice
                                                </button>
                                            </div>

                                            <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
                                                <select id="filter-jenis-invoice-pembelian" class="dash-select" onchange="onPembelianFilterChanged()">
                                                    <option value="all">Semua Jenis Invoice</option>
                                                    <option value="Barang">Barang</option>
                                                    <option value="Jasa">Jasa</option>
                                                    <option value="Barang dan Jasa">Barang dan Jasa</option>
                                                    <option value="Jasa Iklan">Jasa Iklan</option>
                                                    <option value="Tanpa Pajak">Tanpa Pajak</option>
                                                </select>
                                                <select id="filter-pajak-pembelian" class="dash-select" onchange="onPembelianFilterChanged()">
                                                    <option value="all">Semua Pilihan Pajak</option>
                                                    <option value="ppn">Menggunakan PPN</option>
                                                    <option value="pph">Menggunakan PPh</option>
                                                    <option value="ppn_pph">PPN dan PPh</option>
                                                    <option value="tanpa_pajak">Tanpa Pajak</option>
                                                </select>
                                                <select id="filter-status-pembelian" class="dash-select" onchange="onPembelianFilterChanged()" aria-label="Filter status pembayaran">
                                                    <option value="belum_lunas">Belum Lunas</option>
                                                    <option value="all">Semua Status</option>
                                                    <option value="lunas">Lunas</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3 align-items-stretch">
                                        <!-- Kolom Kiri: Grafik Pembelian (Vertical Column Bar Chart) -->
                                        <div class="col-xl-7 col-lg-7">
                                            <div class="p-3 h-100 d-flex flex-column sub-panel">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                    <h5 class="fs-14 mb-0 fw-semibold text-light d-flex align-items-center">
                                                        <i class="ri-bar-chart-grouped-line me-2" style="color: var(--brand);"></i>
                                                        <span id="pembelian-panel-label">Sisa Tagihan per Vendor</span>
                                                    </h5>
                                                    <span class="badge-tint badge-tint-warning" id="badge-pembelian-chart-mode">Belum Dibayar</span>
                                                </div>

                                                <div id="vendor-single-detail-header" class="mb-2 d-none"></div>
                                                <!-- Grafik Utama (Semua Vendor atau Global Jenis Invoice) -->
                                                <div class="chart-panel-stage">
                                                    <div id="chart-pembelian-invoice" class="apex-charts" dir="ltr"></div>
                                                </div>

                                                <!-- Wadah Dua Grafik Ketika Single Vendor Dipilih -->
                                                <div id="vendor-single-charts-container" class="d-none">
                                                    <div class="row g-2">
                                                        <!-- Grafik 1: Status Pembayaran (3 Batang) -->
                                                        <div class="col-md-6 col-12">
                                                            <div class="p-3 rounded-3 h-100" style="background: var(--bg-surface); border: 1px solid var(--border-subtle);">
                                                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <i class="ri-bar-chart-2-line fs-14" style="color: var(--brand);"></i>
                                                                        <span class="fs-12 fw-semibold text-light">Status Pembayaran</span>
                                                                    </div>
                                                                    <span class="badge-tint badge-tint-brand">Ringkasan</span>
                                                                </div>
                                                                <div id="chart-pembelian-single-status" class="apex-charts" dir="ltr"></div>
                                                            </div>
                                                        </div>

                                                        <!-- Grafik 2: Berdasarkan Jenis Invoice Vendor -->
                                                        <div class="col-md-6 col-12">
                                                            <div class="p-3 rounded-3 h-100" style="background: var(--bg-surface); border: 1px solid var(--border-subtle);">
                                                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <i class="ri-file-list-3-line fs-14" style="color: var(--chart-series-2);"></i>
                                                                        <span class="fs-12 fw-semibold text-light">Jenis Invoice Digunakan</span>
                                                                    </div>
                                                                    <span class="badge-tint badge-tint-brand" id="badge-vendor-jenis-count">0 Jenis</span>
                                                                </div>
                                                                <div id="chart-pembelian-single-jenis" class="apex-charts" dir="ltr"></div>
                                                                <div id="chart-pembelian-single-jenis-empty" class="text-center text-muted py-5 fs-12 d-none">
                                                                    Belum ada data jenis invoice untuk vendor ini.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="chart-pembelian-invoice-empty" class="text-center text-muted py-5 d-none">
                                                    <i class="ri-inbox-line fs-32 text-muted"></i>
                                                    <p class="mt-2 mb-0 fs-13">Belum ada data pembelian yang belum dibayar untuk filter ini.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Kolom Kanan: Tabel Daftar Tagihan Vendor -->
                                        <div class="col-xl-5 col-lg-5">
                                            <div class="dash-table-wrapper d-flex flex-column h-100">
                                                <!-- Header Tabel -->
                                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2 border-bottom" style="border-color: var(--border-subtle) !important; background: var(--bg-surface);">
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <div class="d-flex align-items-center justify-content-center rounded" style="background: var(--brand-subtle); color: var(--brand); width: 28px; height: 28px; border-radius: var(--radius-sm) !important;">
                                                             <i class="ri-file-list-3-line fs-15"></i>
                                                        </div>
                                                        <span class="fw-semibold text-light fs-13">Daftar Tagihan Vendor</span>
                                                        <span class="badge-tint badge-tint-brand fs-11" id="badge-vendor-table-count">12 Vendor</span>
                                                    </div>
                                                    <button type="button" class="btn-custom-filter py-1 px-2 fs-12" id="btn-semua-vendor" onclick="resetToAllVendors()" title="Tampilkan grafik semua vendor yang belum terbayar">
                                                        <i class="ri-store-2-line fs-12"></i>Semua Vendor
                                                    </button>
                                                </div>

                                                <!-- Wrapper Tabel Scrollable -->
                                                <div class="vendor-table-scroll flex-grow-1 overflow-auto" style="max-height: 410px;">
                                                    <table class="dash-table align-middle mb-0" id="table-tagihan-vendor">
                                                        <thead style="position: sticky; top: 0; z-index: 5;">
                                                            <tr>
                                                                <th class="ps-3 py-2 text-start">NAMA VENDOR</th>
                                                                <th class="py-2 text-end">TOTAL PEMBELIAN</th>
                                                                <th class="pe-3 py-2 text-end">SISA TAGIHAN</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="vendor-tagihan-tbody">
                                                            <!-- Injected by renderVendorTable() -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL DRILL-DOWN RINCIAN PAJAK, DOKUMEN & SPT MASA --}}
                    <div class="modal fade" id="modalTaxDetail" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content" style="background: var(--bg-surface); border: 1px solid var(--border-default); color: var(--text-primary);">
                                <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="exec-stat-icon" id="taxModalIcon" style="background: var(--brand-subtle); color: var(--brand);">
                                            <i class="ri-scales-3-line"></i>
                                        </span>
                                        <div>
                                            <h5 class="modal-title mb-0 text-white fw-semibold" id="taxModalTitle">Rincian Perpajakan</h5>
                                            <small class="text-muted" id="taxModalSubtitle">{{ $tc['periode_label'] ?? date('F Y') }}</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    {{-- SECTION 1: DOKUMEN PAJAK BELUM LENGKAP --}}
                                    <div id="taxPane_dokumen" class="d-none">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h6 class="text-white fw-semibold mb-0">
                                                <i class="ri-file-warning-line text-warning me-1"></i>
                                                Invoice PPN Belum Faktur Pajak ({{ count($tc['inv_belum_faktur_list'] ?? []) }} Invoice)
                                            </h6>
                                            <a href="{{ route('list_invoice_tokabe') }}" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-11">Buka Semua Invoice</a>
                                        </div>
                                        <div class="dash-table-wrapper overflow-auto mb-4" style="max-height: 280px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">CUSTOMER</th>
                                                        <th class="py-2 text-center">KODE</th>
                                                        <th class="py-2 text-end">DPP</th>
                                                        <th class="py-2 text-end">PPN</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['inv_belum_faktur_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_invoice'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['customer'] }}</td>
                                                            <td class="py-2 text-center"><span class="badge-tint badge-tint-neutral">{{ $row['kode_ppn'] }}</span></td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['dpp'], 0, ',', '.') }}</td>
                                                            <td class="py-2 text-end tabular-nums text-nowrap" style="color: var(--warning);">Rp {{ number_format($row['ppn_nominal'], 0, ',', '.') }} ({{ $row['ppn_pct'] }}%)</td>
                                                            <td class="pe-3 py-2 text-center text-nowrap">
                                                                <a href="{{ $row['edit_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand); border: 1px solid var(--brand-border);">
                                                                    <i class="ri-edit-line me-1"></i>Isi Faktur
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="7" class="text-center text-muted py-3 fs-12">Semua invoice PPN sudah memiliki Nomor Faktur Pajak.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h6 class="text-white fw-semibold mb-0">
                                                <i class="ri-file-paper-2-line text-warning me-1"></i>
                                                Invoice PPh Belum Bukti Potong / Bupot ({{ count($tc['inv_belum_bupot_list'] ?? []) }} Invoice)
                                            </h6>
                                        </div>
                                        <div class="dash-table-wrapper overflow-auto" style="max-height: 300px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">CUSTOMER</th>
                                                        <th class="py-2 text-end">DPP</th>
                                                        <th class="py-2 text-end">PPh DIPOTONG</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['inv_belum_bupot_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_invoice'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['customer'] }}</td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['dpp'], 0, ',', '.') }}</td>
                                                            <td class="py-2 text-end tabular-nums text-nowrap" style="color: var(--warning);">Rp {{ number_format($row['pph_nominal'], 0, ',', '.') }} ({{ $row['pph_pct'] }}%)</td>
                                                            <td class="pe-3 py-2 text-center text-nowrap">
                                                                <a href="{{ $row['edit_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand); border: 1px solid var(--brand-border);">
                                                                    <i class="ri-edit-line me-1"></i>Isi Bupot
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="6" class="text-center text-muted py-3 fs-12">Semua invoice PPh sudah memiliki Nomor Bukti Potong.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- SECTION 2: SPT MASA BELUM DISETOR / TERLAMBAT --}}
                                    <div id="taxPane_spt" class="d-none">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h6 class="text-white fw-semibold mb-0">
                                                <i class="ri-alarm-warning-line text-warning me-1"></i>
                                                Daftar SPT Masa Belum Dibayar / Terlambat ({{ count($tc['spt_belum_bayar_list'] ?? []) }} SPT)
                                            </h6>
                                            <a href="{{ route('spt-masa.index') }}" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-11">Buka Manajemen SPT</a>
                                        </div>
                                        <div class="dash-table-wrapper overflow-auto" style="max-height: 420px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. SPT</th>
                                                        <th class="py-2 text-start">JENIS PAJAK</th>
                                                        <th class="py-2 text-start">MASA PAJAK</th>
                                                        <th class="py-2 text-start">KODE BILLING</th>
                                                        <th class="py-2 text-center">JATUH TEMPO</th>
                                                        <th class="py-2 text-center">STATUS</th>
                                                        <th class="py-2 text-end">NOMINAL</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['spt_belum_bayar_list'] ?? []) as $s)
                                                        @php
                                                            $sDays = $s['days_diff'];
                                                            $sJtoColor = ($sDays !== null && $sDays < 0) ? 'var(--danger)' : (($sDays !== null && $sDays <= 7) ? 'var(--warning)' : 'var(--text-secondary)');
                                                            $sJtoHint = $sDays === null ? '-' : ($sDays < 0 ? ('Lewat ' . abs($sDays) . ' hr') : ($sDays === 0 ? 'Hari ini' : ('H-' . $sDays)));
                                                            $sBadgeBg = $s['status'] === 'Terlambat' ? 'var(--danger-subtle)' : 'var(--warning-subtle)';
                                                            $sBadgeColor = $s['status'] === 'Terlambat' ? 'var(--danger)' : 'var(--warning)';
                                                        @endphp
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $s['nomor_spt'] }}</td>
                                                            <td class="py-2 text-light text-nowrap">{{ $s['jenis_pajak'] }}</td>
                                                            <td class="py-2 text-light text-nowrap">{{ $s['masa_label'] }}</td>
                                                            <td class="py-2 text-muted font-monospace text-nowrap">{{ $s['nomor_billing'] }}</td>
                                                            <td class="py-2 text-center text-nowrap">
                                                                <div class="fs-12 text-light">{{ $s['jto_label'] }}</div>
                                                                <div class="fs-11 fw-semibold tabular-nums" style="color: {{ $sJtoColor }};">{{ $sJtoHint }}</div>
                                                            </td>
                                                            <td class="py-2 text-center text-nowrap">
                                                                <span class="badge fs-11" style="background: {{ $sBadgeBg }}; color: {{ $sBadgeColor }};">{{ $s['status'] }}</span>
                                                            </td>
                                                            <td class="py-2 text-end fw-semibold text-light tabular-nums text-nowrap">Rp {{ number_format($s['nominal_pajak'], 0, ',', '.') }}</td>
                                                            <td class="pe-3 py-2 text-center text-nowrap">
                                                                <a href="{{ $s['url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand); border: 1px solid var(--brand-border);">
                                                                    <i class="ri-external-link-line me-1"></i>Buka SPT
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="8" class="text-center text-muted py-4 fs-12">Tidak ada SPT Masa yang belum dibayar atau terlambat.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- SECTION 3: PPN BULAN BERJALAN --}}
                                    <div id="taxPane_ppn" class="d-none">
                                        <h6 class="text-white fw-semibold mb-2">
                                            <i class="ri-arrow-right-up-line text-success me-1"></i>
                                            PPN Keluaran — {{ $tc['periode_label'] ?? date('F Y') }} ({{ count($tc['ppn_keluaran_list'] ?? []) }} Invoice)
                                        </h6>
                                        <div class="dash-table-wrapper overflow-auto mb-4" style="max-height: 260px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">CUSTOMER</th>
                                                        <th class="py-2 text-center">KODE</th>
                                                        <th class="py-2 text-end">DPP</th>
                                                        <th class="py-2 text-end">PPN</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['ppn_keluaran_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_invoice'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['customer'] }}</td>
                                                            <td class="py-2 text-center text-nowrap">
                                                                <span class="badge fs-11" style="background: {{ $row['is_wapu'] ? 'var(--info-subtle)' : 'rgba(255,255,255,0.08)' }}; color: {{ $row['is_wapu'] ? 'var(--info)' : '#E2E8F0' }};">
                                                                    {{ $row['kode_ppn'] }}{{ $row['is_wapu'] ? ' WAPU' : '' }}
                                                                </span>
                                                            </td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['dpp'], 0, ',', '.') }}</td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['ppn_nominal'], 0, ',', '.') }}</td>
                                                            <td class="pe-3 py-2 text-center"><a href="{{ $row['edit_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand);">Detail</a></td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="7" class="text-center text-muted py-3 fs-12">Belum ada invoice ber-PPN bulan ini.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <h6 class="text-white fw-semibold mb-2">
                                            <i class="ri-arrow-left-down-line text-info me-1"></i>
                                            PPN Masukan (Pembelian Vendor) — {{ $tc['periode_label'] ?? date('F Y') }} ({{ count($tc['ppn_masukan_list'] ?? []) }} Transaksi)
                                        </h6>
                                        <div class="dash-table-wrapper overflow-auto" style="max-height: 260px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE VENDOR</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">VENDOR</th>
                                                        <th class="py-2 text-center">STATUS PM</th>
                                                        <th class="py-2 text-end">PPN MASUKAN</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['ppn_masukan_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_inv'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['vendor'] }}</td>
                                                            <td class="py-2 text-center text-nowrap">
                                                                <span class="badge fs-11" style="background: {{ $row['is_kredit'] ? 'var(--success-subtle)' : 'var(--warning-subtle)' }}; color: {{ $row['is_kredit'] ? 'var(--success)' : 'var(--warning)' }};">
                                                                    {{ $row['is_kredit'] ? 'Dapat Dikreditkan' : 'Non-Kredit' }}
                                                                </span>
                                                            </td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['ppn_nominal'], 0, ',', '.') }}</td>
                                                            <td class="pe-3 py-2 text-center"><a href="{{ $row['vendor_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand);">Vendor</a></td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="6" class="text-center text-muted py-3 fs-12">Belum ada pembelian ber-PPN bulan ini.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- SECTION 4: PPh 23 BULAN BERJALAN --}}
                                    <div id="taxPane_pph23" class="d-none">
                                        <h6 class="text-white fw-semibold mb-2">
                                            <i class="ri-shield-check-line text-success me-1"></i>
                                            PPh 23 Dipotong Customer (Kredit Pajak) — {{ count($tc['pph23_customer_list'] ?? []) }} Invoice
                                        </h6>
                                        <div class="dash-table-wrapper overflow-auto mb-4" style="max-height: 260px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">CUSTOMER</th>
                                                        <th class="py-2 text-end">DPP</th>
                                                        <th class="py-2 text-end">PPh 23</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['pph23_customer_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_invoice'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['customer'] }}</td>
                                                            <td class="py-2 text-end tabular-nums text-light text-nowrap">Rp {{ number_format($row['dpp'], 0, ',', '.') }}</td>
                                                            <td class="py-2 text-end tabular-nums text-nowrap" style="color: var(--success);">Rp {{ number_format($row['pph_nominal'], 0, ',', '.') }} ({{ $row['pph_pct'] }}%)</td>
                                                            <td class="pe-3 py-2 text-center"><a href="{{ $row['edit_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand);">Detail</a></td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="6" class="text-center text-muted py-3 fs-12">Belum ada invoice ber-PPh bulan ini.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <h6 class="text-white fw-semibold mb-2">
                                            <i class="ri-upload-2-line text-warning me-1"></i>
                                            PPh 23 Dipotong ke Vendor (Kewajiban Setor tgl 15) — {{ count($tc['pph23_vendor_list'] ?? []) }} Transaksi
                                        </h6>
                                        <div class="dash-table-wrapper overflow-auto" style="max-height: 260px;">
                                            <table class="dash-table align-middle mb-0">
                                                <thead style="position: sticky; top: 0; z-index: 5;">
                                                    <tr>
                                                        <th class="ps-3 py-2 text-start">NO. INVOICE VENDOR</th>
                                                        <th class="py-2 text-start">TANGGAL</th>
                                                        <th class="py-2 text-start">VENDOR</th>
                                                        <th class="py-2 text-end">PPh 23</th>
                                                        <th class="pe-3 py-2 text-center">AKSI</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse(($tc['pph23_vendor_list'] ?? []) as $row)
                                                        <tr>
                                                            <td class="ps-3 py-2 text-light fw-medium text-nowrap">{{ $row['nomor_inv'] }}</td>
                                                            <td class="py-2 text-muted text-nowrap">{{ $row['tanggal'] }}</td>
                                                            <td class="py-2 text-light">{{ $row['vendor'] }}</td>
                                                            <td class="py-2 text-end tabular-nums text-nowrap" style="color: var(--warning);">Rp {{ number_format($row['pph_nominal'], 0, ',', '.') }}</td>
                                                            <td class="pe-3 py-2 text-center"><a href="{{ $row['vendor_url'] }}" class="btn btn-sm py-1 px-2 fs-11" style="background: var(--brand-subtle); color: var(--brand);">Vendor</a></td>
                                                        </tr>
                                                    @empty
                                                        <tr><td colspan="5" class="text-center text-muted py-3 fs-12">Belum ada potongan PPh 23 ke vendor bulan ini.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer py-2 px-4" style="border-top: 1px solid var(--border-subtle);">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
        @endsection


@section('plugins')
    <!-- apexcharts -->
    <script src="{{asset('libs/apexcharts/apexcharts.min.js')}}"></script>


    <!-- Vector map-->
    <script src="{{asset('libs/jsvectormap/js/jsvectormap.min.js')}}"></script>
    <script src="{{asset('libs/jsvectormap/maps/world-merc.js')}}"></script>

    <!-- Dashboard init -->
    <script>
        // ==========================================================================
        // GLOBAL INDONESIAN NUMBER & CURRENCY FORMATTERS (Intl.NumberFormat id-ID)
        // ==========================================================================
        window.idNumberFormatter = window.idNumberFormatter || new Intl.NumberFormat('id-ID');
        var idNumberFormatter = window.idNumberFormatter;

        function formatRupiah(val) {
            if (val === null || val === undefined || isNaN(val)) return 'Rp 0';
            const num = Number(val);
            const abs = Math.abs(num);
            const formatted = idNumberFormatter.format(abs);
            return num < 0 ? `\u2212Rp ${formatted}` : `Rp ${formatted}`;
        }

        function formatRupiahCompact(val) {
            if (val === null || val === undefined || isNaN(val)) return 'Rp 0';
            const num = Number(val);
            const abs = Math.abs(num);
            const prefix = num < 0 ? '\u2212Rp ' : 'Rp ';
            if (abs >= 1000000000) {
                const v = (abs / 1000000000).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
                return `${prefix}${v} M`;
            }
            if (abs >= 1000000) {
                const v = (abs / 1000000).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
                return `${prefix}${v} jt`;
            }
            if (abs >= 1000) {
                const v = (abs / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 });
                return `${prefix}${v} rb`;
            }
            return `${prefix}${idNumberFormatter.format(abs)}`;
        }

        function animateCountUp(element, endVal, duration = 650, isCurrency = true) {
            if (!element) return;
            const prefersReducedMotion = (typeof window !== 'undefined' && typeof window.matchMedia === 'function')
                ? window.matchMedia('(prefers-reduced-motion: reduce)').matches
                : false;
            if (prefersReducedMotion) {
                element.textContent = isCurrency ? formatRupiah(endVal) : idNumberFormatter.format(endVal);
                return;
            }
            const currentText = element.textContent || '0';
            const startVal = parseFloat(currentText.replace(/[^0-9.-]/g, '')) || 0;
            const startTime = performance.now();
            function frame(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
                const current = Math.round(startVal + (endVal - startVal) * ease);
                element.textContent = isCurrency ? formatRupiah(current) : idNumberFormatter.format(current);
                if (progress < 1) {
                    if (typeof requestAnimationFrame === 'function') {
                        requestAnimationFrame(frame);
                    } else {
                        setTimeout(frame, 16);
                    }
                } else {
                    element.textContent = isCurrency ? formatRupiah(endVal) : idNumberFormatter.format(endVal);
                }
            }
            if (typeof requestAnimationFrame === 'function') {
                requestAnimationFrame(frame);
            } else {
                setTimeout(frame, 16);
            }
        }

        window.formatRupiah = formatRupiah;
        window.formatRupiahCompact = formatRupiahCompact;
        window.animateCountUp = animateCountUp;

        window.hourArrayJS = {!! json_encode($hourArray) !!};
        window.dateArrayJS = {!! json_encode($dateArray) !!};
        window.dateArrayLastYearJS = {!! json_encode($dateArrayLastYear) !!};
        window.weekArrayJS = {!! json_encode($weekArray) !!};
        window.monthArrayJS = {!! json_encode($monthArray) !!};
        window.monthArrayLastYearJS = {!! json_encode($monthArrayLastYear) !!};

        window.totalJamArrayJS = {!! json_encode($totalJamArray) !!};
        window.totalHarianArrayJS = {!! json_encode($totalHarianArray) !!};
        window.totalHarianLastYearArrayJS = {!! json_encode($totalHarianArrayLastYear) !!};

        window.totalMingguanArrayJS = {!! json_encode($totalMingguanArray) !!};
        window.totalBulananArrayJS = {!! json_encode($totalBulananArray) !!};
        window.totalBulananArrayLastYearJS = {!! json_encode($totalBulananArrayLastYear) !!};

        window.totalPerHari = {!! json_encode($jumlahPerHari) !!};
        window.totalPerMinggu = {!! json_encode($jumlahPerMinggu) !!};
        window.totalPerBulan = {!! json_encode($jumlahPerBulan) !!};
        window.totalPerTahun = {!! json_encode($jumlahPerTahun) !!};

        // Week
        window.datasWeekJS = {!! json_encode($datasInWeek) !!};
        window.percentInWeekJS = {!! json_encode($percentageInWeek) !!};
        window.percentNotPaidWeekJS = {!! json_encode($percentageNotPaidWeek) !!};
        window.percentCanceledWeekJS = {!! json_encode($percentageCanceledWeek) !!};

        // Month
        window.datasMonthJS = {!! json_encode($datasInMonth) !!};
        window.percentInMonthJS = {!! json_encode($percentageInMonth) !!};
        window.percentNotPaidMonthJS = {!! json_encode($percentageNotPaidMonth) !!};
        window.percentCanceledMonthJS = {!! json_encode($percentageCanceledMonth) !!};

        // Year
        window.datasYearJS = {!! json_encode($datasInYear) !!};
        window.percentInYearJS = {!! json_encode($percentageInYear) !!};
        window.percentNotPaidYearJS = {!! json_encode($percentageNotPaidYear) !!};
        window.percentCanceledYearJS = {!! json_encode($percentageCanceledYear) !!};

        // Last Year (Tahun Lalu)
        window.datasLastYearJS = {!! json_encode($datasInLastYear) !!};
        window.percentInLastYearJS = {!! json_encode($percentageInLastYear) !!};
        window.percentNotPaidLastYearJS = {!! json_encode($percentageNotPaidLastYear) !!};
        window.percentCanceledLastYearJS = {!! json_encode($percentageCanceledLastYear) !!};

        window.dataPembelianBarangJS = {!! json_encode($dataPembelianBarang) !!};
        window.dataPembelianInvoiceJS = {!! json_encode($dataPembelianInvoice) !!};
        window.daftarTagihanVendorJS = {!! json_encode($daftarTagihanVendor ?? []) !!};
        window.vendorPembelianOptionsJS = [...new Set(window.daftarTagihanVendorJS.map(row => row.nama_vendor).filter(Boolean))].sort();
        window.netIncomeDataJS = {!! json_encode($netIncomeData ?? []) !!};

        // Local aliases for backwards compatibility in this script block
        var hourArrayJS = window.hourArrayJS;
        var dateArrayJS = window.dateArrayJS;
        var dateArrayLastYearJS = window.dateArrayLastYearJS;
        var weekArrayJS = window.weekArrayJS;
        var monthArrayJS = window.monthArrayJS;
        var monthArrayLastYearJS = window.monthArrayLastYearJS;
        var totalJamArrayJS = window.totalJamArrayJS;
        var totalHarianArrayJS = window.totalHarianArrayJS;
        var totalHarianLastYearArrayJS = window.totalHarianLastYearArrayJS;
        var totalMingguanArrayJS = window.totalMingguanArrayJS;
        var totalBulananArrayJS = window.totalBulananArrayJS;
        var totalBulananArrayLastYearJS = window.totalBulananArrayLastYearJS;
        var totalPerHari = window.totalPerHari;
        var totalPerMinggu = window.totalPerMinggu;
        var totalPerBulan = window.totalPerBulan;
        var totalPerTahun = window.totalPerTahun;
        var datasWeekJS = window.datasWeekJS;
        var percentInWeekJS = window.percentInWeekJS;
        var percentNotPaidWeekJS = window.percentNotPaidWeekJS;
        var percentCanceledWeekJS = window.percentCanceledWeekJS;
        var datasMonthJS = window.datasMonthJS;
        var percentInMonthJS = window.percentInMonthJS;
        var percentNotPaidMonthJS = window.percentNotPaidMonthJS;
        var percentCanceledMonthJS = window.percentCanceledMonthJS;
        var datasYearJS = window.datasYearJS;
        var percentInYearJS = window.percentInYearJS;
        var percentNotPaidYearJS = window.percentNotPaidYearJS;
        var percentCanceledYearJS = window.percentCanceledYearJS;
        var datasLastYearJS = window.datasLastYearJS;
        var percentInLastYearJS = window.percentInLastYearJS;
        var percentNotPaidLastYearJS = window.percentNotPaidLastYearJS;
        var percentCanceledLastYearJS = window.percentCanceledLastYearJS;
        var dataPembelianBarangJS = window.dataPembelianBarangJS;
        var dataPembelianInvoiceJS = window.dataPembelianInvoiceJS;
        var daftarTagihanVendorJS = window.daftarTagihanVendorJS;
        var vendorPembelianOptionsJS = window.vendorPembelianOptionsJS;

        let pembelianInvoiceChart = null;
        let singleStatusChart = null;
        let singleJenisChart = null;
        let pembelianGroupBy = 'vendor';
        let selectedVendorFilter = 'all';

        function destroyAllPembelianCharts() {
            if (pembelianInvoiceChart) {
                pembelianInvoiceChart.destroy();
                pembelianInvoiceChart = null;
            }
            if (singleStatusChart) {
                singleStatusChart.destroy();
                singleStatusChart = null;
            }
            if (singleJenisChart) {
                singleJenisChart.destroy();
                singleJenisChart = null;
            }
        }

        function setPembelianGroupBy(mode) {
            pembelianGroupBy = mode;
            const btnVendor = document.getElementById('btn-pembelian-group-vendor');
            const btnJenis = document.getElementById('btn-pembelian-group-jenis');
            const panelLabel = document.getElementById('pembelian-panel-label');
            if (btnVendor && btnJenis) {
                if (mode === 'vendor') {
                    btnVendor.classList.add('active');
                    btnJenis.classList.remove('active');
                } else {
                    btnVendor.classList.remove('active');
                    btnJenis.classList.add('active');
                }
            }
            if (panelLabel) {
                panelLabel.textContent = mode === 'vendor'
                    ? 'Sisa Tagihan per Vendor'
                    : 'Sisa Tagihan per Jenis Invoice';
            }
            const titleEl = document.getElementById('pembelian-chart-title');
            const subEl = document.getElementById('pembelian-chart-subtitle');
            if (titleEl) {
                titleEl.textContent = mode === 'vendor' 
                    ? 'Grafik Pembelian belum Dibayar per Vendor'
                    : 'Grafik Pembelian berdasarkan Jenis Invoice';
            }
            if (subEl) {
                subEl.textContent = mode === 'vendor'
                    ? 'Ringkasan sisa tagihan pembelian belum dibayar per nama vendor dan pengenaan pajak.'
                    : 'Ringkasan transaksi pembelian belum dibayar ke vendor berdasarkan kategori invoice dan pengenaan pajak.';
            }
            renderPembelianInvoiceChart();
        }

        function onPembelianFilterChanged() {
            if (selectedVendorFilter !== 'all') {
                const currentVendors = getFilteredVendorSummary().map(v => v.nama_vendor);
                if (!currentVendors.includes(selectedVendorFilter)) {
                    selectedVendorFilter = 'all';
                }
            }
            renderPembelianInvoiceChart();
        }

        function getFilteredPembelianRows(forceUnpaid = false) {
            const filterEl = document.getElementById('filter-pajak-pembelian');
            const jenisFilterEl = document.getElementById('filter-jenis-invoice-pembelian');
            const filter = filterEl ? filterEl.value : 'all';
            const jenisFilter = jenisFilterEl ? jenisFilterEl.value : 'all';
            const statusFilterEl = document.getElementById('filter-status-pembelian');
            const statusFilter = forceUnpaid ? 'belum_lunas' : (statusFilterEl ? statusFilterEl.value : 'belum_lunas');

            return (dataPembelianInvoiceJS || []).filter(row => {
                if (jenisFilter !== 'all' && row.label !== jenisFilter) return false;
                const sisaTagihan = Number(row.total_nominal) || 0;
                if (statusFilter === 'belum_lunas' && sisaTagihan <= 0) return false;
                if (statusFilter === 'lunas' && sisaTagihan > 0) return false;
                if (filter === 'tanpa_pajak') return row.total_ppn === 0 && row.total_pph === 0;
                if (filter === 'ppn_pph') return row.total_ppn > 0 && row.total_pph > 0;
                if (filter === 'ppn') return row.total_ppn > 0 && row.total_pph === 0;
                if (filter === 'pph') return row.total_pph > 0 && row.total_ppn === 0;
                return true;
            });
        }

        function getFilteredVendorSummary() {
            const rows = getFilteredPembelianRows();
            const vendorMap = {};

            rows.forEach(item => {
                const v = item.vendor || 'Tanpa Vendor';
                if (!vendorMap[v]) {
                    vendorMap[v] = {
                        nama_vendor: v,
                        total_pembelian: 0,
                        terbayar: 0,
                        sisa_tagihan: 0,
                        total_transaksi: 0,
                        jenis_breakdown: {}
                    };
                }
                vendorMap[v].total_pembelian += (Number(item.total_pembelian) || 0);
                vendorMap[v].terbayar += (Number(item.terbayar) || 0);
                vendorMap[v].sisa_tagihan += (Number(item.total_nominal) || 0);
                vendorMap[v].total_transaksi += (Number(item.total_transaksi) || 0);

                const lbl = item.label || 'Tanpa Jenis';
                if (!vendorMap[v].jenis_breakdown[lbl]) {
                    vendorMap[v].jenis_breakdown[lbl] = {
                        label: lbl,
                        total_nominal: 0,
                        total_pembelian: 0,
                        terbayar: 0,
                        total_transaksi: 0
                    };
                }
                vendorMap[v].jenis_breakdown[lbl].total_nominal += (Number(item.total_nominal) || 0);
                vendorMap[v].jenis_breakdown[lbl].total_pembelian += (Number(item.total_pembelian) || 0);
                vendorMap[v].jenis_breakdown[lbl].terbayar += (Number(item.terbayar) || 0);
                vendorMap[v].jenis_breakdown[lbl].total_transaksi += (Number(item.total_transaksi) || 0);
            });

            const statusFilterEl = document.getElementById('filter-status-pembelian');
            const statusFilter = statusFilterEl ? statusFilterEl.value : 'belum_lunas';
            return Object.values(vendorMap)
                // Keep paid vendors visible when the table is filtered to paid/all.
                .filter(v => statusFilter !== 'belum_lunas' || v.sisa_tagihan > 0)
                .sort((a, b) => {
                    const amountA = statusFilter === 'lunas' ? a.terbayar : a.sisa_tagihan;
                    const amountB = statusFilter === 'lunas' ? b.terbayar : b.sisa_tagihan;
                    return amountB - amountA || b.total_pembelian - a.total_pembelian;
                });
        }

        function resetToAllVendors() {
            if (pembelianGroupBy !== 'vendor') {
                setPembelianGroupBy('vendor');
            }
            selectedVendorFilter = 'all';
            const titleEl = document.getElementById('pembelian-chart-title');
            const subEl = document.getElementById('pembelian-chart-subtitle');
            if (titleEl) {
                titleEl.textContent = 'Grafik Pembelian belum Dibayar per Vendor';
            }
            if (subEl) {
                subEl.textContent = 'Ringkasan sisa tagihan pembelian belum dibayar per nama vendor dan pengenaan pajak.';
            }
            renderPembelianInvoiceChart();
        }

        function renderPembelianInvoiceChart() {
            renderVendorTable();
            const filter = document.getElementById('filter-pajak-pembelian') ? document.getElementById('filter-pajak-pembelian').value : 'all';
            const jenisFilter = document.getElementById('filter-jenis-invoice-pembelian') ? document.getElementById('filter-jenis-invoice-pembelian').value : 'all';
            const vendorFilter = selectedVendorFilter;

            const singleContainer = document.getElementById('vendor-single-charts-container');
            const mainChartEl = document.getElementById('chart-pembelian-invoice');
            const emptyEl = document.getElementById('chart-pembelian-invoice-empty');
            const headerEl = document.getElementById('vendor-single-detail-header');

            // MODE 1: Single Vendor (Ketika vendor tertentu dipilih / diklik di tabel)
            if (pembelianGroupBy === 'vendor' && vendorFilter !== 'all') {
                const vendorList = getFilteredVendorSummary();
                const selectedVendor = vendorList.find(r => r.nama_vendor === vendorFilter) || (daftarTagihanVendorJS || []).find(r => r.nama_vendor === vendorFilter);
                const totalPembelian = selectedVendor ? Number(selectedVendor.total_pembelian) || 0 : 0;
                const terbayar = selectedVendor ? Number(selectedVendor.terbayar) || 0 : 0;
                const sisa = selectedVendor ? Number(selectedVendor.sisa_tagihan) || 0 : 0;

                const terbayarPct = totalPembelian > 0 ? ((terbayar / totalPembelian) * 100).toFixed(1) : '0.0';
                const sisaPct = totalPembelian > 0 ? ((sisa / totalPembelian) * 100).toFixed(1) : '0.0';

                if (headerEl) {
                    headerEl.classList.remove('d-none');
                    headerEl.innerHTML = `
                        <div class="d-flex flex-wrap align-items-center gap-2 fs-13 py-2 px-3 rounded mb-2 sub-panel">
                            <span class="fw-bold text-white fs-13">${vendorFilter}</span>
                            <span class="text-muted">Total Pembelian: <span class="fw-semibold text-white tabular-nums">${formatRupiah(totalPembelian)}</span></span>
                            <span class="badge-tint badge-tint-success"><i class="ri-check-line me-1"></i>Terbayar: ${formatRupiah(terbayar)} (${terbayarPct}%)</span>
                            <span class="badge-tint badge-tint-warning"><i class="ri-time-line me-1"></i>Sisa Tagihan: ${formatRupiah(sisa)} (${sisaPct}%)</span>
                        </div>
                    `;
                }

                const singleValues = [totalPembelian, terbayar, sisa];
                const hasData = singleValues.some(v => v > 0);

                destroyAllPembelianCharts();

                if (emptyEl) emptyEl.classList.toggle('d-none', hasData);
                if (mainChartEl) mainChartEl.classList.add('d-none');

                if (!hasData) {
                    if (singleContainer) singleContainer.classList.add('d-none');
                    return;
                }

                if (singleContainer) singleContainer.classList.remove('d-none');

                // 1. Render Grafik 3 Batang: Status Pembayaran
                const isLightChart = (document.documentElement.getAttribute('data-theme') === 'light');
                const chartDataLabelColor = isLightChart ? '#1B2A22' : '#E8EBF0';
                const chartAxisColor = isLightChart ? '#4B6054' : '#9AA4B2';
                const chartAxisMuted = isLightChart ? '#6C8276' : '#6B7686';
                const chartGridColor = isLightChart ? '#DCE7E0' : 'rgba(255, 255, 255, 0.05)';
                const chartTooltipTheme = isLightChart ? 'light' : 'dark';

                singleStatusChart = new ApexCharts(document.querySelector('#chart-pembelian-single-status'), {
                    chart: {
                        type: 'bar',
                        height: 290,
                        toolbar: { show: false },
                        animations: { enabled: true, speed: 300 }
                    },
                    plotOptions: {
                        bar: {
                            distributed: true,
                            borderRadius: 4,
                            borderRadiusApplication: 'end',
                            columnWidth: '46%',
                            dataLabels: { position: 'top' }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        offsetY: -20,
                        formatter: function (val) {
                            return formatRupiahCompact(val);
                        },
                        style: {
                            fontSize: '11px',
                            fontWeight: '600',
                            colors: [chartDataLabelColor]
                        }
                    },
                    series: [{
                        name: 'Nominal',
                        data: singleValues
                    }],
                    xaxis: {
                        categories: ['Total Pembelian', 'Sudah Dibayar', 'Sisa Tagihan'],
                        labels: {
                            style: { colors: chartAxisColor, fontSize: '11px', fontWeight: 500 }
                        },
                        axisBorder: { show: false },
                        axisTicks: { show: false }
                    },
                    yaxis: {
                        labels: {
                            formatter: function (value) {
                                return formatRupiahCompact(value);
                            },
                            style: { colors: chartAxisMuted, fontSize: '10px' }
                        }
                    },
                    grid: {
                        borderColor: chartGridColor,
                        strokeDashArray: 3,
                        padding: { top: 26, right: 10, bottom: 4, left: 6 }
                    },
                    tooltip: {
                        theme: chartTooltipTheme,
                        y: {
                            formatter: function (value) {
                                return formatRupiah(value);
                            }
                        }
                    },
                    colors: ['#109950', '#2DD4BF', '#E3A33B'],
                    legend: { show: false }
                });
                singleStatusChart.render();

                // 2. Render Grafik Berdasarkan Jenis Invoice Vendor yang Dipilih
                const vendorRows = getFilteredPembelianRows().filter(row => row.vendor === vendorFilter);

                const jenisMap = {};
                vendorRows.forEach(row => {
                    const lbl = row.label || 'Tanpa Jenis';
                    if (!jenisMap[lbl]) {
                        jenisMap[lbl] = {
                            label: lbl,
                            total_nominal: 0,
                            total_pembelian: 0,
                            terbayar: 0,
                            total_transaksi: 0
                        };
                    }
                    jenisMap[lbl].total_nominal += (Number(row.total_nominal) || 0);
                    jenisMap[lbl].total_pembelian += (Number(row.total_pembelian) || 0);
                    jenisMap[lbl].terbayar += (Number(row.terbayar) || 0);
                    jenisMap[lbl].total_transaksi += (Number(row.total_transaksi) || 0);
                });

                const sortedJenis = Object.values(jenisMap)
                    .filter(j => j.total_nominal > 0 || j.total_pembelian > 0)
                    .sort((a, b) => b.total_nominal - a.total_nominal);

                const badgeJenisCount = document.getElementById('badge-vendor-jenis-count');
                if (badgeJenisCount) {
                    badgeJenisCount.textContent = `${sortedJenis.length} Jenis`;
                }

                const singleJenisEl = document.getElementById('chart-pembelian-single-jenis');
                const singleJenisEmptyEl = document.getElementById('chart-pembelian-single-jenis-empty');

                if (sortedJenis.length === 0) {
                    if (singleJenisEl) singleJenisEl.classList.add('d-none');
                    if (singleJenisEmptyEl) singleJenisEmptyEl.classList.remove('d-none');
                } else {
                    if (singleJenisEl) singleJenisEl.classList.remove('d-none');
                    if (singleJenisEmptyEl) singleJenisEmptyEl.classList.add('d-none');

                    const jenisLabels = sortedJenis.map(j => j.label);
                    const jenisValues = sortedJenis.map(j => j.total_nominal);
                    const jenisColors = ['#109950', '#2DD4BF', '#E3A33B', '#38BDF8', '#9AA4B2', '#4ADE80'];

                    singleJenisChart = new ApexCharts(document.querySelector('#chart-pembelian-single-jenis'), {
                        chart: {
                            type: 'bar',
                            height: 290,
                            toolbar: { show: false },
                            animations: { enabled: true, speed: 300 }
                        },
                        plotOptions: {
                            bar: {
                                distributed: true,
                                borderRadius: 4,
                                borderRadiusApplication: 'end',
                                columnWidth: jenisLabels.length === 1 ? '35%' : (jenisLabels.length === 2 ? '44%' : '52%'),
                                dataLabels: { position: 'top' }
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            offsetY: -20,
                            formatter: function (val) {
                                return formatRupiahCompact(val);
                            },
                            style: {
                                fontSize: '11px',
                                fontWeight: '600',
                                colors: [chartDataLabelColor]
                            }
                        },
                        series: [{
                            name: 'Sisa Tagihan',
                            data: jenisValues
                        }],
                        xaxis: {
                            categories: jenisLabels,
                            labels: {
                                rotate: jenisLabels.length > 2 ? -20 : 0,
                                rotateAlways: false,
                                trim: true,
                                style: { colors: chartAxisColor, fontSize: '11px', fontWeight: 500 }
                            },
                            axisBorder: { show: false },
                            axisTicks: { show: false }
                        },
                        yaxis: {
                            labels: {
                                formatter: function (value) {
                                    return formatRupiahCompact(value);
                                },
                                style: { colors: chartAxisMuted, fontSize: '10px' }
                            }
                        },
                        grid: {
                            borderColor: chartGridColor,
                            strokeDashArray: 3,
                            padding: { top: 26, right: 10, bottom: 4, left: 6 }
                        },
                        tooltip: {
                            theme: chartTooltipTheme,
                            custom: function({ series, seriesIndex, dataPointIndex, w }) {
                                const item = sortedJenis[dataPointIndex];
                                if (!item) return '';
                                const sisaFmt = formatRupiah(item.total_nominal);
                                const totalFmt = formatRupiah(item.total_pembelian);
                                const terbayarFmt = formatRupiah(item.terbayar);
                                const pct = sisa > 0 ? ((item.total_nominal / sisa) * 100).toFixed(1) : '0';
                                return `
                                    <div class="p-2" style="background: var(--bg-surface-2); border: 1px solid var(--border-default); color: var(--text-primary); font-size: 11px; border-radius: 8px;">
                                        <div class="fw-semibold mb-1" style="color: var(--brand); font-size: 12px;">${item.label}</div>
                                        <div><span class="text-muted">Sisa Tagihan:</span> <span class="fw-semibold">${sisaFmt}</span> <span class="badge-tint badge-tint-warning ms-1">${pct}%</span></div>
                                        <div><span class="text-muted">Total Pembelian:</span> <span>${totalFmt}</span></div>
                                        <div><span class="text-muted">Sudah Terbayar:</span> <span style="color: var(--success);">${terbayarFmt}</span></div>
                                        <div><span class="text-muted">Jumlah Transaksi:</span> <span>${item.total_transaksi} Transaksi</span></div>
                                    </div>
                                `;
                            }
                        },
                        colors: jenisColors.slice(0, Math.max(jenisLabels.length, 1)),
                        legend: { show: false }
                    });
                    singleJenisChart.render();
                }

                return;
            }

            // MODE 2: Normal (Semua Vendor atau Berdasarkan Jenis Invoice Global - Vertical Column Bar Chart)
            if (headerEl) {
                headerEl.classList.add('d-none');
                headerEl.innerHTML = '';
            }
            if (singleContainer) {
                singleContainer.classList.add('d-none');
            }

            destroyAllPembelianCharts();

            // The chart always highlights outstanding invoices; the table follows the status filter.
            const rows = getFilteredPembelianRows(true);
            let visibleLabels = [];
            let values = [];

            if (pembelianGroupBy === 'vendor') {
                const vendorList = getFilteredVendorSummary();
                visibleLabels = vendorList.map(v => v.nama_vendor);
                values = vendorList.map(v => v.sisa_tagihan);
            } else {
                const labels = ['Barang', 'Jasa', 'Barang dan Jasa', 'Jasa Iklan', 'Tanpa Pajak'];
                visibleLabels = jenisFilter === 'all' ? labels : [jenisFilter];
                values = visibleLabels.map(label => {
                    return rows.filter(item => item.label === label).reduce((total, item) => total + item.total_nominal, 0);
                });
            }

            const hasData = rows.length > 0 && values.some(v => v > 0);
            if (emptyEl) emptyEl.classList.toggle('d-none', hasData);
            if (mainChartEl) mainChartEl.classList.toggle('d-none', !hasData);

            if (!hasData) return;

            // Height optimal untuk vertical column chart sejajar dengan tinggi tabel kanan
            const calculatedHeight = 355;
            const isLightMain = (document.documentElement.getAttribute('data-theme') === 'light');
            const mainDataLabelClr = isLightMain ? '#1B2A22' : '#E2E8F0';
            const mainXLabelClr = isLightMain ? '#4B6054' : '#CBD5E1';
            const mainYLabelClr = isLightMain ? '#52665B' : '#94A3B8';
            const mainGridClr = isLightMain ? '#DCE7E0' : 'rgba(255, 255, 255, 0.05)';

            pembelianInvoiceChart = new ApexCharts(document.querySelector('#chart-pembelian-invoice'), {
                chart: {
                    type: 'bar',
                    height: calculatedHeight,
                    toolbar: { show: false },
                    animations: { enabled: true, speed: 350 }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        borderRadius: 4,
                        borderRadiusApplication: 'end',
                        columnWidth: visibleLabels.length <= 3 ? '28%' : (visibleLabels.length <= 6 ? '40%' : (visibleLabels.length <= 10 ? '52%' : '62%')),
                        dataLabels: { position: 'top' }
                    }
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -18,
                    formatter: function (val) {
                        return formatRupiahCompact(val);
                    },
                    style: {
                        fontSize: visibleLabels.length > 8 ? '9px' : '10px',
                        fontWeight: '600',
                        colors: [mainDataLabelClr]
                    }
                },
                series: [{ name: 'Sisa Belum Dibayar', data: values }],
                xaxis: {
                    categories: visibleLabels,
                    labels: {
                        rotate: visibleLabels.length > 3 ? -35 : 0,
                        rotateAlways: visibleLabels.length > 4,
                        hideOverlappingLabels: false,
                        trim: true,
                        maxHeight: 92,
                        style: { colors: mainXLabelClr, fontSize: '10.5px', fontWeight: 500 }
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        formatter: function (value) {
                            return formatRupiahCompact(value);
                        },
                        style: { colors: mainYLabelClr, fontSize: '11px' }
                    }
                },
                grid: {
                    borderColor: mainGridClr,
                    strokeDashArray: 3,
                    padding: { top: 28, bottom: 8, left: 12, right: 16 },
                    xaxis: { lines: { show: false } },
                    yaxis: { lines: { show: true } }
                },
                tooltip: {
                    theme: isLightMain ? 'light' : 'dark',
                    y: {
                        formatter: function (value) {
                            return formatRupiah(value);
                        }
                    }
                },
                colors: ['#109950'],
                responsive: [
                    {
                        breakpoint: 576,
                        options: {
                            chart: { height: 290 },
                            dataLabels: {
                                offsetY: -14,
                                style: { fontSize: '8.5px', colors: [mainDataLabelClr] }
                            },
                            xaxis: {
                                labels: {
                                    rotate: -45,
                                    trim: true,
                                    maxHeight: 75,
                                    style: { colors: mainXLabelClr, fontSize: '9px' }
                                }
                            },
                            yaxis: {
                                labels: {
                                    style: { colors: mainYLabelClr, fontSize: '9.5px' }
                                }
                            }
                        }
                    }
                ]
            });
            pembelianInvoiceChart.render();
        }

        function renderVendorTable() {
            const tbody = document.getElementById('vendor-tagihan-tbody');
            if (!tbody) return;

            const statusFilterEl = document.getElementById('filter-status-pembelian');
            const statusFilter = statusFilterEl ? statusFilterEl.value : 'belum_lunas';
            const vendorList = getFilteredVendorSummary();
            const badgeCount = document.getElementById('badge-vendor-table-count');
            if (badgeCount) {
                badgeCount.textContent = `${vendorList.length} Vendor`;
            }

            const currentSelected = selectedVendorFilter;

            const btnSemua = document.getElementById('btn-semua-vendor');
            if (btnSemua) {
                if (currentSelected === 'all') {
                    btnSemua.classList.add('active');
                    btnSemua.innerHTML = '<i class="ri-check-line fs-12"></i>Semua Vendor';
                } else {
                    btnSemua.classList.remove('active');
                    btnSemua.innerHTML = '<i class="ri-store-2-line fs-12"></i>Semua Vendor';
                }
            }

            if (!vendorList || vendorList.length === 0) {
                tbody.innerHTML = `<tr><td colspan="3" class="text-center py-4" style="color: #94A3B8;">Tidak ada data vendor yang sesuai dengan filter.</td></tr>`;
                return;
            }

            // Hitung sisa tagihan tertinggi untuk proporsi mini-bar
            const maxSisa = Math.max(...vendorList.map(r => Number(r.sisa_tagihan) || 0), 1);

            let html = '';
            vendorList.forEach((row) => {
                const isSelected = (currentSelected === row.nama_vendor);
                const sisa = Number(row.sisa_tagihan) || 0;
                const total = Number(row.total_pembelian) || 0;
                const pctMax = Math.min(100, Math.round((sisa / maxSisa) * 100));
                const escapedVendor = row.nama_vendor.replace(/\\/g, '\\\\').replace(/'/g, "\\'");

                html += `
                    <tr class="${isSelected ? 'active-vendor-row' : ''}" onclick="toggleVendorFilter('${escapedVendor}')" title="Klik untuk fokus ke vendor ${row.nama_vendor}">
                        <td class="ps-3 text-start text-truncate" style="max-width: 170px;">
                            <span class="fw-medium vendor-name-text" style="color: var(--text-primary); font-size: 13px;">${row.nama_vendor}</span>
                        </td>
                        <td class="text-end tabular-nums fs-13" style="color: var(--text-secondary);">${formatRupiah(total)}</td>
                        <td class="pe-3 text-end tabular-nums fs-13">
                            <span class="fw-semibold" style="color: var(--text-primary);">${formatRupiah(sisa)}</span>
                            <div class="vendor-mini-bar-track ms-auto mt-1">
                                <div class="vendor-mini-bar-fill" style="width: ${pctMax}%"></div>
                            </div>
                        </td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
        }

        function toggleVendorFilter(vendorName) {
            if (pembelianGroupBy !== 'vendor') {
                setPembelianGroupBy('vendor');
            }
            if (selectedVendorFilter === vendorName) {
                selectedVendorFilter = 'all';
            } else {
                selectedVendorFilter = vendorName;
            }

            renderPembelianInvoiceChart();
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderPembelianInvoiceChart();
            renderVendorTable();
        });

        // Sinkronkan warna ApexCharts saat user mengganti Light / Dark Mode
        window.addEventListener('tokabe-theme-changed', function (e) {
            const isLight = (e.detail && e.detail.theme === 'light');
            const labelColor = isLight ? '#52665B' : '#9AA4B2';
            const valueColor = isLight ? '#1B2A22' : '#E8EBF0';
            const gridColor = isLight ? '#DCE7E0' : 'rgba(255, 255, 255, 0.05)';
            const strokeBg = isLight ? '#FFFFFF' : '#12161D';
            const tooltipTheme = isLight ? 'light' : 'dark';

            if (typeof ApexCharts !== 'undefined' && typeof ApexCharts.exec === 'function') {
                try {
                    ApexCharts.exec('stacked_column_chart', 'updateOptions', {
                        tooltip: { theme: tooltipTheme },
                        grid: { borderColor: gridColor },
                        xaxis: { labels: { style: { colors: labelColor } } },
                        yaxis: { labels: { style: { colors: labelColor } } },
                        legend: { labels: { colors: labelColor } }
                    }, false, false);
                } catch (err) {}
                try {
                    ApexCharts.exec('structure_widget', 'updateOptions', {
                        tooltip: { theme: tooltipTheme },
                        stroke: { colors: [strokeBg] },
                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        name: { color: labelColor },
                                        value: { color: valueColor },
                                        total: { color: labelColor }
                                    }
                                }
                            }
                        }
                    }, false, false);
                } catch (err) {}
            }
            if (typeof renderItemSalesSection === 'function') {
                renderItemSalesSection();
            }
            if (typeof renderPembelianInvoiceChart === 'function') {
                renderPembelianInvoiceChart();
            }
        });

        window.openTaxDetailModal = function (tabKey) {
            const modalEl = document.getElementById('modalTaxDetail');
            if (!modalEl) return;

            const meta = {
                ppn: {
                    title: 'Rincian PPN ({{ $tc['periode_label'] ?? date('F Y') }})',
                    subtitle: 'Perbandingan PPN Keluaran (01/04 & WAPU 02/03) dan PPN Masukan Pembelian — {{ $tc['periode_label'] ?? date('F Y') }}',
                    icon: 'ri-percent-line',
                    color: 'var(--info)',
                    bg: 'var(--info-subtle)'
                },
                pph23: {
                    title: 'Rincian PPh 23 ({{ $tc['periode_label'] ?? date('F Y') }})',
                    subtitle: 'PPh 23 dipotong customer (kredit pajak) vs dipotong ke vendor (setor tgl 15) — {{ $tc['periode_label'] ?? date('F Y') }}',
                    icon: 'ri-exchange-funds-line',
                    color: 'var(--success)',
                    bg: 'var(--success-subtle)'
                },
                dokumen: {
                    title: 'Daftar Dokumen Pajak Belum Lengkap ({{ $tc['periode_label'] ?? date('Y') }})',
                    subtitle: 'Invoice yang belum diisi Nomor Faktur Pajak atau Nomor Bukti Potong (Bupot) PPh dari customer',
                    icon: 'ri-file-warning-line',
                    color: 'var(--warning)',
                    bg: 'var(--warning-subtle)'
                },
                spt: {
                    title: 'Daftar SPT Masa Belum Disetor / Terlambat',
                    subtitle: 'Rincian nomor SPT, jenis pajak, masa pajak, kode billing, dan jatuh tempo',
                    icon: 'ri-alarm-warning-line',
                    color: 'var(--danger)',
                    bg: 'var(--danger-subtle)'
                }
            };

            const cfg = meta[tabKey] || meta.dokumen;
            const titleEl = document.getElementById('taxModalTitle');
            const subEl = document.getElementById('taxModalSubtitle');
            const iconBox = document.getElementById('taxModalIcon');
            if (titleEl) titleEl.textContent = cfg.title;
            if (subEl) subEl.textContent = cfg.subtitle;
            if (iconBox) {
                iconBox.style.background = cfg.bg;
                iconBox.style.color = cfg.color;
                iconBox.innerHTML = `<i class="${cfg.icon}"></i>`;
            }

            ['ppn', 'pph23', 'dokumen', 'spt'].forEach(function (k) {
                const pane = document.getElementById('taxPane_' + k);
                if (pane) pane.classList.toggle('d-none', k !== tabKey);
            });

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        };
    </script>
    <!-- html2canvas & Exporter -->
    <script src="{{asset('libs/html2canvas/html2canvas.min.js')}}"></script>
    <script src="{{asset('js/halaman/dashboardtokabe.js')}}?v={{ file_exists(public_path('js/halaman/dashboardtokabe.js')) ? filemtime(public_path('js/halaman/dashboardtokabe.js')) : time() }}"></script>
@endsection


{{-- </body> --}}

{{-- </html> --}}
