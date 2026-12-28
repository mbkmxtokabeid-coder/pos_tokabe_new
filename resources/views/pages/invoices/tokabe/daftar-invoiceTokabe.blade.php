@extends('layout.template')

@section('head')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />

<!--datatable responsive css-->

  {{-- <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" /> --}}


  <style>

    /* KPI Card Container */
    .kpi-card {
        background: #111827;
        border: 1px solid #1E293B;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
        margin-bottom: 0 !important;
        height: 100%;
        transition:
            box-shadow 200ms cubic-bezier(.2,0,0,1),
            transform 200ms cubic-bezier(.2,0,0,1),
            border-color 200ms cubic-bezier(.2,0,0,1);
    }
    .kpi-card:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
        transform: translateY(-2px);
        border-color: #334155;
    }
    .kpi-card:active {
        transform: scale(0.99);
    }

    /* Card body — spacious and clean */
    .kpi-card__body {
        padding: 20px 24px !important;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 146px !important;
    }

    .kpi-card__overline {
        font-size: 11.5px !important;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94A3B8;
        line-height: 16px;
        margin: 0 0 10px 0;
    }

    .kpi-card__value {
        font-size: clamp(20px, 5.5vw, 26px) !important;
        font-weight: 700;
        line-height: 1.25;
        color: #F8FAFC;
        margin: 0 0 14px 0;
        font-variant-numeric: tabular-nums;
        letter-spacing: -0.01em;
        word-break: break-word;
    }

    /* Semantic text color for values according to screenshot */
    .kpi-card__value--success {
        color: #34D399 !important; /* Emerald green */
    }
    .kpi-card__value--warning {
        color: #FBBF24 !important; /* Amber yellow */
    }
    .kpi-card__value--danger {
        color: #F87171 !important; /* Coral red */
    }

    .kpi-card__footer {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: auto;
    }

    .kpi-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 22px;
        padding: 0 9px;
        font-size: 11.5px;
        font-weight: 700;
        border-radius: 9999px;
        background-color: #1E293B;
        color: #E2E8F0;
        border: 1px solid rgba(148, 163, 184, 0.15);
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
    }

    .kpi-card__label {
        font-size: 12.5px !important;
        font-weight: 400;
        color: #94A3B8;
        margin: 0;
        line-height: 16px;
    }

    /* Section header */
    .kpi-section-header {
        margin-top: 24px;
        margin-bottom: 14px;
    }
    .kpi-section-header:first-of-type {
        margin-top: 10px;
    }
    .kpi-section-title {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #CBD5E1;
        margin: 0 0 3px 0;
    }
    .kpi-section-subtitle {
        font-size: 12.5px;
        color: #64748B;
        margin: 0;
        font-weight: 400;
    }

    /* Pajak: Rincian Kode PPN */
    .kpi-ppn-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-top: 4px;
    }
    .kpi-ppn-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 4px 10px;
        font-size: 13px;
        line-height: 18px;
    }
    .kpi-ppn-label {
        color: #CBD5E1;
        font-weight: 500;
    }
    .kpi-ppn-val {
        color: #F8FAFC;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

        /* Atur SweetAlert modal menjadi muncul di tengah (tidak menimpa toast) */
    body:not(.swal2-toast-shown) .swal2-container:not(.swal2-top-end):not(.swal2-top-right):not(:has(.swal2-toast)) {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        z-index: 100000 !important;
    }

    body:not(.swal2-toast-shown) .swal2-popup:not(.swal2-toast) {
        margin: auto !important;
        max-width: 500px;
    }

    

    /* ==========================================================================
       DATATABLES & TABLE MODEL — STYLING & SMOOTH HOVER ANIMATION
       Mengikuti DESIGN.md §13 (Tabel & Data), §18 (Motion & Animasi)
       ========================================================================== */

    /* Quick Filter Tab Pill */
    .filter-tab-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-secondary, #94A3B8);
        background: transparent;
        border: 1px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        transition: all 150ms ease;
    }
    .filter-tab-pill:hover {
        color: #F1F5F9;
        background: rgba(255, 255, 255, 0.05);
    }
    .filter-tab-pill.active {
        color: #F1F5F9;
        background: rgba(99, 102, 241, 0.2);
        border-color: rgba(99, 102, 241, 0.45);
        font-weight: 600;
    }

    #scroll-horizontal_wrapper,
    #scroll-horizontal_wrapper .table-responsive {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    /* DataTables Controls: Show Entries (kiri) & Search Bar (kanan) sejajar sempurna */
    .dataTables_controls_top {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 16px !important;
        padding: 14px 20px !important;
        margin-bottom: 0 !important;
        background: var(--bg-surface, #0F172A) !important;
        border-bottom: 1px solid var(--border-subtle, #1E293B) !important;
        width: 100% !important;
    }

    #scroll-horizontal_wrapper .dataTables_length {
        float: none !important;
        margin-bottom: 0 !important;
        color: var(--text-secondary, #CBD5E1);
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
    }

    #scroll-horizontal_wrapper .dataTables_filter {
        float: none !important;
        margin-bottom: 0 !important;
        margin-left: auto !important;
        text-align: right !important;
        color: var(--text-secondary, #CBD5E1);
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
    }

    #scroll-horizontal_wrapper .dataTables_length label,
    #scroll-horizontal_wrapper .dataTables_filter label {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin-bottom: 0 !important;
        height: 36px !important;
    }

    #scroll-horizontal_wrapper .dataTables_length select {
        height: 36px !important;
        background-color: var(--bg-surface-2, #1E293B) !important;
        border: 1px solid var(--border-default, #334155) !important;
        color: var(--text-primary, #F1F5F9) !important;
        border-radius: var(--radius-md, 8px) !important;
        padding: 4px 28px 4px 10px !important;
        font-size: 13px !important;
        outline: none;
        cursor: pointer;
        transition: border-color var(--dur-fast, 120ms) ease, box-shadow var(--dur-fast, 120ms) ease;
    }

    #scroll-horizontal_wrapper .dataTables_length select:focus {
        border-color: var(--brand, #6366F1) !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
    }

    #scroll-horizontal_wrapper .dataTables_filter input {
        height: 36px !important;
        background-color: var(--bg-surface, #0F172A) !important;
        border: 1px solid var(--border-default, #334155) !important;
        color: var(--text-primary, #F1F5F9) !important;
        border-radius: var(--radius-md, 8px) !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        outline: none;
        margin-left: 0 !important;
        width: 220px;
        transition: border-color var(--dur-fast, 120ms) ease, box-shadow var(--dur-fast, 120ms) ease, width 200ms ease;
    }

    #scroll-horizontal_wrapper .dataTables_filter input:focus {
        border-color: var(--brand, #6366F1) !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
        width: 260px;
    }

    #scroll-horizontal {
        width: 100% !important;
        min-width: 2135px !important;
        table-layout: fixed !important;
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    /* Header Styling */
    #scroll-horizontal thead th {
        box-sizing: border-box !important;
        height: 44px !important;
        background: #172033 !important;
        color: var(--text-tertiary, #94A3B8) !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        letter-spacing: 0.07em !important;
        text-transform: uppercase !important;
        white-space: nowrap !important;
        border-bottom: 2px solid var(--border-default, #334155) !important;
        border-top: none !important;
        padding: 11px 14px !important;
        vertical-align: middle !important;
        position: relative !important;
        user-select: none !important;
        transition: background .15s ease, color .15s ease;
    }

    /* Sortable Header Columns */
    #scroll-horizontal thead th.sorting,
    #scroll-horizontal thead th.sorting_asc,
    #scroll-horizontal thead th.sorting_desc {
        cursor: pointer !important;
        padding-right: 28px !important;
    }

    #scroll-horizontal thead th.sorting:hover,
    #scroll-horizontal thead th.sorting_asc:hover,
    #scroll-horizontal thead th.sorting_desc:hover {
        background: #1E293B !important;
        color: var(--text-primary, #F1F5F9) !important;
    }

    #scroll-horizontal thead th.sorting_disabled {
        cursor: default !important;
        padding-right: 14px !important;
    }

    /* Custom Sort Indicators */
    #scroll-horizontal thead th.sorting::after {
        content: "\f124" !important;
        font-family: 'remixicon' !important;
        position: absolute !important;
        right: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 13px !important;
        color: var(--text-tertiary, #64748B) !important;
        opacity: 0.4 !important;
        transition: opacity .15s ease, color .15s ease;
    }
    #scroll-horizontal thead th.sorting:hover::after {
        opacity: 1 !important;
        color: var(--brand, #818CF8) !important;
    }

    #scroll-horizontal thead th.sorting_asc {
        color: var(--brand, #818CF8) !important;
        background: #17243B !important;
    }
    #scroll-horizontal thead th.sorting_asc::after {
        content: "\ea78" !important;
        font-family: 'remixicon' !important;
        position: absolute !important;
        right: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 14px !important;
        color: var(--brand, #818CF8) !important;
        opacity: 1 !important;
    }

    #scroll-horizontal thead th.sorting_desc {
        color: var(--brand, #818CF8) !important;
        background: #17243B !important;
    }
    #scroll-horizontal thead th.sorting_desc::after {
        content: "\ea4c" !important;
        font-family: 'remixicon' !important;
        position: absolute !important;
        right: 8px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 14px !important;
        color: var(--brand, #818CF8) !important;
        opacity: 1 !important;
    }

    #scroll-horizontal thead th::before {
        display: none !important;
        content: "" !important;
    }

    #scroll-horizontal thead th.sorting_disabled::after {
        display: none !important;
        content: "" !important;
    }

    /* Body Cell Dimensions & Padding */
    #scroll-horizontal tbody td {
        box-sizing: border-box;
        padding: 12px 14px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
        font-size: 13px !important;
        background-color: transparent;
        line-height: 1.45;
    }

    /* Column Widths & Alignments (17 Kolom: Checkbox + No + ... + Approval + Faktur Pajak + ... + Aksi) */
    #scroll-horizontal th:nth-child(1), #scroll-horizontal td:nth-child(1) { width: 42px; min-width: 42px; text-align: center !important; }
    #scroll-horizontal th:nth-child(2), #scroll-horizontal td:nth-child(2) { width: 45px; text-align: center !important; }
    #scroll-horizontal th:nth-child(3), #scroll-horizontal td:nth-child(3) { width: 175px; text-align: left !important; }
    #scroll-horizontal th:nth-child(4), #scroll-horizontal td:nth-child(4) { width: 220px; text-align: left !important; }
    #scroll-horizontal th:nth-child(5), #scroll-horizontal td:nth-child(5) { width: 140px; text-align: left !important; }
    #scroll-horizontal th:nth-child(6), #scroll-horizontal td:nth-child(6) { width: 205px !important; min-width: 205px !important; text-align: left !important; }
    #scroll-horizontal th:nth-child(7), #scroll-horizontal td:nth-child(7) { width: 140px; min-width: 135px; text-align: center !important; }
    #scroll-horizontal th:nth-child(8), #scroll-horizontal td:nth-child(8) { width: 195px !important; min-width: 195px !important; max-width: 195px !important; overflow: hidden !important; text-align: left !important; }
    #scroll-horizontal th:nth-child(9), #scroll-horizontal td:nth-child(9) { width: 120px !important; min-width: 115px !important; text-align: center !important; }
    #scroll-horizontal th:nth-child(10), #scroll-horizontal td:nth-child(10) { width: 210px !important; min-width: 200px !important; text-align: center !important; }
    #scroll-horizontal th:nth-child(11), #scroll-horizontal td:nth-child(11) { width: 320px; min-width: 280px; max-width: 450px; text-align: left !important; box-sizing: border-box !important; }
    #scroll-horizontal th:nth-child(12), #scroll-horizontal td:nth-child(12) { width: 130px; text-align: right !important; font-variant-numeric: tabular-nums; }
    #scroll-horizontal th:nth-child(13), #scroll-horizontal td:nth-child(13) { width: 155px; text-align: right !important; font-variant-numeric: tabular-nums; font-weight: 600; }
    #scroll-horizontal th:nth-child(14), #scroll-horizontal td:nth-child(14) { width: 150px; min-width: 140px; text-align: center !important; }
    #scroll-horizontal th:nth-child(15), #scroll-horizontal td:nth-child(15) { width: 175px; min-width: 165px; text-align: center !important; }
    #scroll-horizontal th:nth-child(16), #scroll-horizontal td:nth-child(16) { width: 140px; text-align: left !important; }

    /* Kolom Aksi Sticky di Kanan (Kolom Terakhir / Kolom 16) — Akses Cepat Tanpa Perlu Scroll Horizontal */
    #scroll-horizontal th:last-child,
    #scroll-horizontal td:last-child {
        width: 80px !important;
        min-width: 80px !important;
        max-width: 80px !important;
        text-align: center !important;
        position: sticky !important;
        right: 0 !important;
        background: #121722 !important;
        box-shadow: -4px 0 10px rgba(0, 0, 0, 0.45) !important;
        z-index: 10 !important;
    }
    #scroll-horizontal thead th:last-child {
        z-index: 25 !important;
        background: var(--bg-surface-2, #1E293B) !important;
    }
    #scroll-horizontal tbody tr:hover td:last-child {
        background: #1b2332 !important;
    }
    #scroll-horizontal tbody tr.is-expanded td:last-child {
        background: #161c28 !important;
    }

    /* Stacking Context Dropdown agar Selalu di Atas Sticky Baris Lainnya */
    #scroll-horizontal tbody td:last-child:has(.show),
    #scroll-horizontal tbody td:last-child:focus-within {
        z-index: 1050 !important;
    }

    /* Header padding for centered sortable columns */
    #scroll-horizontal thead th:nth-child(7),
    #scroll-horizontal thead th:nth-child(9),
    #scroll-horizontal thead th:nth-child(10),
    #scroll-horizontal thead th:nth-child(14),
    #scroll-horizontal thead th:nth-child(15) {
        text-align: center !important;
        padding-left: 20px !important;
        padding-right: 28px !important;
    }

    #scroll-horizontal tbody td:nth-child(3),
    #scroll-horizontal tbody td:nth-child(4),
    #scroll-horizontal tbody td:nth-child(5),
    #scroll-horizontal tbody td:nth-child(16) {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #scroll-horizontal tbody td:nth-child(3) .d-flex {
        min-width: 0;
    }

    #scroll-horizontal tbody td:nth-child(3) p {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: color 240ms cubic-bezier(0.2, 0, 0, 1);
    }

    #scroll-horizontal tbody td:nth-child(7),
    #scroll-horizontal tbody td:nth-child(8),
    #scroll-horizontal tbody td:nth-child(9),
    #scroll-horizontal tbody td:nth-child(12),
    #scroll-horizontal tbody td:nth-child(13),
    #scroll-horizontal tbody td:nth-child(14),
    #scroll-horizontal tbody td:nth-child(15) {
        white-space: nowrap !important;
    }

    /* ==========================================================================
       DESIGN SYSTEM BADGES — Sesuai DESIGN.md §14.1 (Badge, Tag & Status)
       Bentuk pill, tinggi 22–24, padding-x 8, font 12/500, titik/ikon + teks
       ========================================================================== */
    .badge {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        height: 24px !important;
        padding: 0 var(--space-2, 8px) !important;
        font-family: var(--font-sans, "Inter", system-ui, -apple-system, sans-serif) !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        border-radius: var(--radius-full, 9999px) !important;
        border: 1px solid transparent !important;
        white-space: nowrap !important;
        user-select: none !important;
        box-sizing: border-box !important;
        vertical-align: middle !important;
    }

    .badge::before {
        content: "" !important;
        width: 6px !important;
        height: 6px !important;
        border-radius: 50% !important;
        background: currentColor !important;
        flex-shrink: 0 !important;
        display: inline-block !important;
    }

    /* Khusus badge dengan ikon (misal approval lock/unlock): sembunyikan dot ::before */
    .badge.badge--icon::before {
        display: none !important;
    }
    .badge.badge--icon i {
        font-size: 13px !important;
        line-height: 1 !important;
    }

    /* Varian Semantik — DESIGN.md §14.1 & §4 Mode Gelap */
    /* Berhasil: success — Lunas, Selesai, Aktif */
    .badge--success {
        color: var(--success-text, #6EE7B7) !important;
        background-color: var(--success-subtle, rgb(16 185 129 / 0.15)) !important;
        border-color: var(--success-border, rgb(16 185 129 / 0.35)) !important;
    }

    /* Menunggu: warning — Belum Lunas, Menunggu, Ditahan */
    .badge--warning {
        color: var(--warning-text, #FCD34D) !important;
        background-color: var(--warning-subtle, rgb(245 158 11 / 0.15)) !important;
        border-color: var(--warning-border, rgb(245 158 11 / 0.35)) !important;
    }

    /* Gagal: danger — Batal, Hapus, Dibatalkan, Habis */
    .badge--danger {
        color: var(--danger-text, #FCA5A5) !important;
        background-color: var(--danger-subtle, rgb(239 68 68 / 0.15)) !important;
        border-color: var(--danger-border, rgb(239 68 68 / 0.35)) !important;
    }

    /* Info: info — Informasi, Tipe Pembayaran Cash/Transfer Lunas */
    .badge--info {
        color: var(--info-text, #93C5FD) !important;
        background-color: var(--info-subtle, rgb(59 130 246 / 0.15)) !important;
        border-color: var(--info-border, rgb(59 130 246 / 0.35)) !important;
    }

    /* Brand / Primer */
    .badge--brand {
        color: #A5B4FC !important;
        background-color: var(--brand-subtle, rgb(99 102 241 / 0.15)) !important;
        border-color: rgb(99 102 241 / 0.35) !important;
    }

    /* Netral: gray — Draf, Default */

/* Badge Jenis Pembayaran — Warna Khusus Masing-Masing Jenis (DESIGN.md §14.1) */
.badge-payment--cash-lunas {
  color: #34D399 !important;
  background-color: rgba(16, 185, 129, 0.15) !important;
  border: 1px solid rgba(16, 185, 129, 0.35) !important;
}
.badge-payment--transfer-lunas {
  color: #22D3EE !important;
  background-color: rgba(6, 182, 212, 0.15) !important;
  border: 1px solid rgba(6, 182, 212, 0.35) !important;
}
.badge-payment--cash-belum-lunas {
  color: #FB923C !important;
  background-color: rgba(249, 115, 22, 0.15) !important;
  border: 1px solid rgba(249, 115, 22, 0.35) !important;
}
.badge-payment--transfer-dp {
  color: #C084FC !important;
  background-color: rgba(168, 85, 247, 0.15) !important;
  border: 1px solid rgba(168, 85, 247, 0.35) !important;
}
.badge-payment--po {
  color: #818CF8 !important;
  background-color: rgba(99, 102, 241, 0.15) !important;
  border: 1px solid rgba(99, 102, 241, 0.35) !important;
}

    .badge--neutral {
        color: var(--text-secondary, #CBD5E1) !important;
        background-color: var(--bg-surface-2, #1E293B) !important;
        border-color: var(--border-subtle, #334155) !important;
    }

    /* Backward compatibility fallback */
    .badge-status-tkb { display: inline-flex !important; }
    .badge-status-tkb--lunas { color: var(--success-text, #6EE7B7) !important; background-color: var(--success-subtle, rgb(16 185 129 / 0.15)) !important; border-color: var(--success-border, rgb(16 185 129 / 0.35)) !important; }
    .badge-status-tkb--belum-lunas { color: var(--warning-text, #FCD34D) !important; background-color: var(--warning-subtle, rgb(245 158 11 / 0.15)) !important; border-color: var(--warning-border, rgb(245 158 11 / 0.35)) !important; }
    .badge-status-tkb--batal, .badge-status-tkb--hapus { color: var(--danger-text, #FCA5A5) !important; background-color: var(--danger-subtle, rgb(239 68 68 / 0.15)) !important; border-color: var(--danger-border, rgb(239 68 68 / 0.35)) !important; }

    /* ------------------------------------------------------------------ */
    /* Baris Tabel: Animasi Masuk & Keluar Hover yang Sangat Smooth      */
    /* Warna serasi dengan tema dark mode (--bg-hover: #1E293B)          */
    /* ------------------------------------------------------------------ */
    #scroll-horizontal tbody tr {
        cursor: pointer;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    #scroll-horizontal tbody tr td {
        background-color: transparent;
        /* Transisi dua arah (hover masuk dan hover keluar yang halus) */
        transition:
            background-color 220ms cubic-bezier(0.2, 0, 0, 1),
            color 220ms cubic-bezier(0.2, 0, 0, 1),
            border-color 220ms cubic-bezier(0.2, 0, 0, 1);
    }

    /* State Hover: Warna Slate-800 (#1E293B) natural, serasi tanpa garis ungu aneh */
    #scroll-horizontal tbody tr:hover td {
        background-color: #1E293B !important;
    }

    #scroll-horizontal tbody tr:hover td:nth-child(3) p {
        color: #ffffff !important;
    }

    /* State Expanded: Baris sedang terbuka */
    #scroll-horizontal tbody tr.is-expanded td {
        background-color: #172336 !important;
    }

    #scroll-horizontal tbody tr.is-expanded td:nth-child(3) p {
        color: #ffffff !important;
    }

    /* Collapsible items di deskripsi dengan animasi expand/collapse yang halus */
    .table-cell-collapsible {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        overflow: hidden;
    }

    .table-cell-collapsible ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .table-cell-collapsible li {
        overflow: hidden;
        color: var(--text-secondary, #CBD5E1);
        line-height: 20px;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: color 200ms ease;
    }

    #scroll-horizontal tbody tr:hover .table-cell-collapsible li {
        color: #F1F5F9;
    }

    /* Container animasi untuk item rincian tambahan (> 2 item) */
    .description-extra-container {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transform: translateY(-4px);
        transition:
            max-height 320ms cubic-bezier(0.2, 0, 0, 1),
            opacity 240ms cubic-bezier(0.2, 0, 0, 1),
            transform 320ms cubic-bezier(0.2, 0, 0, 1);
    }

    #scroll-horizontal tbody tr.is-expanded .table-cell-collapsible {
        overflow: visible !important;
    }

    #scroll-horizontal tbody tr.is-expanded .description-extra-container {
        max-height: 3000px;
        opacity: 1;
        transform: translateY(0);
        overflow: visible;
        display: block !important;
    }

    /* Saat baris terbuka, tampilkan teks secara penuh ke bawah tanpa terpotong */
    #scroll-horizontal tbody tr.is-expanded .table-cell-collapsible li {
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: break-word !important;
        text-overflow: clip !important;
    }

    /* Fallback jika ada list item langsung */
    .table-cell-collapsible .description-item--extra {
        display: none;
    }

    #scroll-horizontal tbody tr.is-expanded .table-cell-collapsible .description-item--extra {
        display: list-item;
    }

    .badge-more-items {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--info-text, #93C5FD);
        font-size: 11px;
        line-height: 18px;
        cursor: pointer;
        transition:
            opacity 200ms ease,
            max-height 200ms ease,
            margin 200ms ease,
            color 150ms ease;
    }

    .badge-more-items:hover {
        color: #BFDBFE;
        text-decoration: underline;
    }

    .badge-more-items:focus-visible {
        outline: 2px solid var(--info-text, #93C5FD);
        outline-offset: 2px;
    }

    #scroll-horizontal tbody tr.is-expanded .badge-more-items {
        opacity: 0;
        max-height: 0;
        margin-top: 0;
        margin-bottom: 0;
        overflow: hidden;
        pointer-events: none;
    }

    /* Indikator Expand Chevron dengan transisi halus dan warna tonal elegan */
    .row-expand-indicator,
    button.row-expand-indicator {
        appearance: none;
        -webkit-appearance: none;
        outline: none !important;
        box-shadow: none !important;
        display: inline-flex;
        width: 26px;
        height: 26px;
        flex: 0 0 26px;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.05) !important;
        color: var(--text-secondary, #CBD5E1) !important;
        font-size: 15px;
        cursor: pointer;
        transition:
            transform 280ms cubic-bezier(0.2, 0, 0, 1),
            background-color 200ms ease,
            border-color 200ms ease,
            color 200ms ease;
    }

    #scroll-horizontal tbody tr:hover .row-expand-indicator,
    #scroll-horizontal tbody tr:hover button.row-expand-indicator {
        background: rgba(255, 255, 255, 0.12) !important;
        border-color: rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }

    .row-expand-indicator:focus-visible,
    button.row-expand-indicator:focus-visible {
        outline: 2px solid var(--info-text, #93C5FD) !important;
        outline-offset: 2px;
    }

    #scroll-horizontal tbody tr.is-expanded .row-expand-indicator,
    #scroll-horizontal tbody tr.is-expanded button.row-expand-indicator,
    .row-expand-indicator.expanded,
    button.row-expand-indicator.expanded {
        transform: rotate(90deg) !important;
        background: rgba(99, 102, 241, 0.25) !important;
        border-color: rgba(99, 102, 241, 0.5) !important;
        color: #A5B4FC !important;
    }

    /* Tombol toggle semua baris di header kartu */
    #btn-toggle-all-rows {
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            color 180ms ease,
            transform 120ms ease;
    }

    #btn-toggle-all-rows:hover {
        background: rgba(99, 102, 241, 0.22) !important;
        border-color: rgba(99, 102, 241, 0.5) !important;
        color: #A5B4FC !important;
        transform: translateY(-1px);
    }

    #btn-toggle-all-rows:active {
        transform: scale(0.98);
    }

    /* Dropdown action button di dalam baris */
    #scroll-horizontal tbody tr .dropdown button {
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            color 180ms ease,
            transform 150ms ease;
    }

    #scroll-horizontal tbody tr .dropdown button:hover {
        background: rgba(255, 255, 255, 0.08) !important;
        border-color: rgba(255, 255, 255, 0.25) !important;
        color: #ffffff !important;
        transform: scale(1.05);
    }

    #scroll-horizontal tbody tr .dropdown button:active {
        transform: scale(0.95);
    }

    /* Custom Modern Dark Scrollbar */
    #scroll-horizontal_wrapper .dataTables_scrollBody::-webkit-scrollbar {
        height: 7px;
    }

    #scroll-horizontal_wrapper .dataTables_scrollBody::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.6);
        border-radius: 4px;
    }

    #scroll-horizontal_wrapper .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: var(--border-default, #334155);
        border-radius: 4px;
        transition: background 150ms ease;
    }

    #scroll-horizontal_wrapper .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
        background: #475569;
    }

    /* Bottom Controls: Info (kiri) & Pagination (kanan) sejajar sempurna */
    .dataTables_controls_bottom {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: wrap !important;
        gap: 16px !important;
        padding: 14px 20px !important;
        margin-top: 0 !important;
        background: var(--bg-surface, #0F172A) !important;
        border-top: 1px solid var(--border-subtle, #1E293B) !important;
        width: 100% !important;
    }

    /* Pagination & Info */
    #scroll-horizontal_wrapper .dataTables_info {
        float: none !important;
        color: var(--text-tertiary, #94A3B8) !important;
        font-size: 13px !important;
        padding-top: 0 !important;
        margin-bottom: 0 !important;
    }

    #scroll-horizontal_wrapper .dataTables_paginate {
        float: none !important;
        padding-top: 0 !important;
        margin-bottom: 0 !important;
        margin-left: auto !important;
    }

    #scroll-horizontal_wrapper .pagination .page-item .page-link {
        background: var(--bg-surface-2, #1E293B);
        border: 1px solid var(--border-subtle, #1E293B);
        color: var(--text-secondary, #CBD5E1);
        font-size: 13px;
        padding: 5px 12px;
        border-radius: 6px;
        margin: 0 2px;
        transition: all 180ms cubic-bezier(0.2, 0, 0, 1);
    }

    #scroll-horizontal_wrapper .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
        background: var(--bg-hover, #334155);
        color: var(--text-primary, #F1F5F9);
        border-color: var(--border-default, #334155);
        transform: translateY(-1px);
    }

    #scroll-horizontal_wrapper .pagination .page-item.active .page-link {
        background: var(--brand, #6366F1) !important;
        border-color: var(--brand, #6366F1) !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.35);
    }

    #scroll-horizontal_wrapper .pagination .page-item.disabled .page-link {
        opacity: 0.4;
        background: transparent;
        border-color: transparent;
    }

    @media (max-width: 767.98px) {
        #scroll-horizontal_wrapper .dataTables_scroll {
            min-height: 0;
        }
        .kpi-card__body {
            padding: 16px !important;
            min-height: auto !important;
        }
        #filter-rekening-tujuan {
            min-width: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        #btn-toggle-all-rows {
            width: 100%;
            justify-content: center;
        }
        #card-custom-filter-box .btn-dash-primary {
            width: 100%;
        }
        #bulk-action-type {
            min-width: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        #bulk-invoice-bar > div {
            width: 100%;
        }
        /* Kompakkan tabel & kolom Aksi sticky agar tidak menutupi isi tabel di HP */
        #scroll-horizontal {
            min-width: 1760px !important;
        }
        #scroll-horizontal thead th {
            padding: 9px 8px !important;
            font-size: 10px !important;
        }
        #scroll-horizontal tbody td {
            padding: 10px 8px !important;
            font-size: 12.5px !important;
        }
        #scroll-horizontal th:nth-child(1),
        #scroll-horizontal td:nth-child(1) {
            width: 36px !important;
            min-width: 36px !important;
            max-width: 36px !important;
            padding: 8px 4px !important;
        }
        #scroll-horizontal th:nth-child(2),
        #scroll-horizontal td:nth-child(2) {
            width: 36px !important;
            min-width: 36px !important;
            max-width: 36px !important;
            padding: 8px 4px !important;
        }
        #scroll-horizontal th:last-child,
        #scroll-horizontal td:last-child {
            width: 52px !important;
            min-width: 52px !important;
            max-width: 52px !important;
            padding: 8px 4px !important;
            box-shadow: -3px 0 8px rgba(0, 0, 0, 0.35) !important;
        }
        #scroll-horizontal td:last-child .btn,
        #scroll-horizontal td:last-child button {
            width: 30px !important;
            height: 30px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
    }

    /* Memastikan dropdown z-index berada paling atas */
    .dropdown-menu {
        z-index: 1050 !important;
    }

    /* ==========================================================================
       FILTER BAR — SEGMENTED CONTROL
       Mengikuti DESIGN.md: token Slate, radius-md (8px), dur-fast (120ms),
       ease-standard, focus-ring, brand primary-600 (#4F46E5).
       ========================================================================== */

    /* Container segmented — bg surface-2 (Slate-800 dark), border default (Slate-700 dark) */
    .segmented-control {
        display: inline-flex;
        align-items: center;
        background: var(--bg-surface-2, #1E293B);
        border: 1px solid var(--border-default, #334155);
        border-radius: var(--radius-md, 8px);
        padding: 3px;
        gap: 2px;
    }

    /* Tiap item: transparan → aktif mengikuti brand-subtle + border brand */
    .segmented-item,
    button.segmented-item {
        appearance: none;
        -webkit-appearance: none;
        outline: none !important;
        box-shadow: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: transparent;
        border: 1px solid transparent !important;
        color: var(--text-secondary, #CBD5E1);
        padding: 5px 12px;
        border-radius: var(--radius-sm, 6px);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
        /* DESIGN.md §18: hanya animasikan transform & opacity — tambah bg/color yang ringan */
        transition:
            color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            background-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            border-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            transform var(--dur-instant, 80ms) var(--ease-standard, cubic-bezier(.2,0,0,1));
    }
    .segmented-item:hover:not(.active),
    button.segmented-item:hover:not(.active) {
        color: var(--text-primary, #F1F5F9);
        background-color: var(--bg-hover, #1E293B);
    }
    /* press state — DESIGN.md §9.4 Active/Pressed: scale 0.98, 80ms */
    .segmented-item:active,
    button.segmented-item:active {
        transform: scale(0.98);
    }
    /* focus-visible — DESIGN.md §9.4: pakai --focus-ring */
    .segmented-item:focus-visible,
    button.segmented-item:focus-visible {
        outline: none;
        box-shadow: var(--focus-ring, 0 0 0 3px rgb(129 140 248 / 0.45));
    }
    /* State aktif: bg brand-subtle (dark mode = rgb transparan), border brand, teks putih */
    .segmented-item.active,
    button.segmented-item.active {
        background: var(--brand, #6366F1) !important;
        border-color: var(--brand, #6366F1) !important;
        color: #ffffff !important;
        font-weight: 600;
        box-shadow: 0 1px 4px rgba(99, 102, 241, 0.45) !important;
    }

    /* ------------------------------------------------------------------ */
    /* Tombol "Filter Khusus" — standalone di sebelah kanan segmented group */
    /* Mengikuti pola .btn--secondary dari DESIGN.md §9.5 */
    /* ------------------------------------------------------------------ */
    .btn-custom-filter,
    button.btn-custom-filter {
        appearance: none;
        -webkit-appearance: none;
        outline: none !important;
        box-shadow: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: var(--control-sm, 32px);
        padding: 0 12px;
        background: var(--bg-surface-2, #1E293B) !important;
        color: var(--text-secondary, #CBD5E1) !important;
        border: 1px solid var(--border-default, #334155) !important;
        border-radius: var(--radius-md, 8px);
        font-size: 13px;
        font-weight: 500;
        line-height: 1;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
        transition:
            color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            background-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            border-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            transform var(--dur-instant, 80ms) var(--ease-standard, cubic-bezier(.2,0,0,1));
    }
    .btn-custom-filter:hover,
    button.btn-custom-filter:hover {
        color: var(--text-primary, #F1F5F9) !important;
        border-color: var(--border-strong, #475569) !important;
        background-color: var(--bg-hover, #1E293B) !important;
    }
    /* press */
    .btn-custom-filter:active,
    button.btn-custom-filter:active {
        transform: scale(0.98);
        background-color: var(--bg-active, #334155) !important;
    }
    /* focus-visible */
    .btn-custom-filter:focus-visible,
    button.btn-custom-filter:focus-visible {
        outline: none;
        box-shadow: var(--focus-ring, 0 0 0 3px rgb(129 140 248 / 0.45)) !important;
    }
    /* State aktif (filter sedang berlaku) dan open (panel terbuka) */
    .btn-custom-filter.active,
    button.btn-custom-filter.active,
    .btn-custom-filter.open,
    button.btn-custom-filter.open {
        background-color: var(--brand, #6366F1) !important;
        border-color: var(--brand, #6366F1) !important;
        color: #ffffff !important;
        box-shadow: 0 1px 4px rgba(99, 102, 241, 0.45) !important;
    }

    /* Chevron berputar — DESIGN.md §18.3 "chevron-rotate": 180° 150ms */
    .chevron-rotate {
        transition: transform 150ms var(--ease-standard, cubic-bezier(.2,0,0,1));
    }
    .btn-custom-filter.open .chevron-rotate {
        transform: rotate(180deg);
    }

    /* ------------------------------------------------------------------ */
    /* Panel Filter Kustom (collapsible) — DESIGN.md §15.4 drawer/popover  */
    /* Elevasi: bg surface-2, border default, shadow-sm, radius-lg (12px)  */
    /* ------------------------------------------------------------------ */
    .custom-filter-panel {
        background: var(--bg-surface-2, #1E293B) !important;
        border: 1px solid var(--border-default, #334155) !important;
        border-radius: var(--radius-lg, 12px) !important;
        box-shadow: var(--shadow-sm, 0 1px 3px rgb(0 0 0 / 0.5)) !important;
        /* slide-down — DESIGN.md §18.4 */
        animation: filter-panel-slide-down var(--dur-base, 200ms) var(--ease-standard, cubic-bezier(.2,0,0,1));
    }
    @keyframes filter-panel-slide-down {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ------------------------------------------------------------------ */
    /* Form controls di dalam panel — DESIGN.md §10.1 Text Input           */
    /* Tinggi 32 (sm), bg surface, border default, radius-md, focus-ring   */
    /* ------------------------------------------------------------------ */
    .dash-input,
    .dash-select {
        height: var(--control-sm, 32px);
        padding: 0 var(--space-3, 12px) !important;
        background: var(--bg-surface, #0F172A) !important;
        color: var(--text-primary, #F1F5F9) !important;
        border: 1px solid var(--border-default, #334155) !important;
        border-radius: var(--radius-md, 8px) !important;
        font-size: 13px !important;
        font-family: var(--font-sans, "Inter", system-ui, sans-serif);
        transition:
            border-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            box-shadow var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1));
    }
    .dash-input::placeholder {
        color: var(--text-tertiary, #94A3B8);
    }
    .dash-input:hover:not(:disabled),
    .dash-select:hover:not(:disabled) {
        border-color: var(--border-strong, #475569) !important;
    }
    .dash-input:focus,
    .dash-select:focus {
        outline: none !important;
        border-color: var(--border-focus, #6366F1) !important;
        box-shadow: var(--focus-ring, 0 0 0 3px rgb(129 140 248 / 0.45)) !important;
    }
    .dash-select option {
        background: var(--bg-surface-2, #1E293B);
        color: var(--text-primary, #F1F5F9);
    }

    /* ------------------------------------------------------------------ */
    /* Tombol "Tampilkan" — DESIGN.md §9.5 .btn--primary ukuran sm         */
    /* bg brand (#4F46E5 light / #6366F1 dark), teks putih, radius-md      */
    /* ------------------------------------------------------------------ */
    .btn-dash-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-2, 8px);
        height: var(--control-sm, 32px);
        padding: 0 var(--space-3, 12px);
        background: var(--brand, #4F46E5) !important;
        color: var(--text-on-primary, #ffffff) !important;
        border: 1px solid transparent !important;
        border-radius: var(--radius-md, 8px) !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        font-family: var(--font-sans, "Inter", system-ui, sans-serif);
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        -webkit-tap-highlight-color: transparent;
        transition:
            background-color var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            transform var(--dur-instant, 80ms) var(--ease-standard, cubic-bezier(.2,0,0,1)),
            box-shadow var(--dur-fast, 120ms) var(--ease-standard, cubic-bezier(.2,0,0,1)) !important;
    }
    .btn-dash-primary:hover {
        background: var(--brand-hover, #4338CA) !important;
    }
    /* press — DESIGN.md §9.4 */
    .btn-dash-primary:active {
        background: var(--brand-active, #3730A3) !important;
        transform: scale(0.98);
    }
    /* focus-visible */
    .btn-dash-primary:focus-visible {
        outline: none !important;
        box-shadow: var(--focus-ring, 0 0 0 3px rgb(129 140 248 / 0.45)) !important;
    }

    /* ==========================================================================
       TOMBOL AKSI UTAMA "TAMBAH INVOICE" — DESIGN.md §9 (.btn--primary)
       Warna: Brand Indigo (#6366F1), Radius 8px, Shadow & Hover halus
       ========================================================================== */
    .btn-create-invoice {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 38px;
        padding: 0 16px;
        background: var(--brand, #6366F1) !important;
        color: var(--text-on-primary, #ffffff) !important;
        border: 1px solid transparent;
        border-radius: var(--radius-md, 8px);
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
        transition:
            background-color var(--dur-fast, 120ms) ease,
            transform var(--dur-instant, 80ms) ease,
            box-shadow var(--dur-fast, 120ms) ease;
    }
    .btn-create-invoice:hover {
        background: var(--brand-hover, #4F46E5) !important;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(99, 102, 241, 0.45);
    }
    .btn-create-invoice:active {
        background: var(--brand-active, #4338CA) !important;
        transform: scale(0.98);
        box-shadow: 0 1px 3px rgba(99, 102, 241, 0.3);
    }
    .btn-create-invoice:focus-visible {
        outline: none;
        box-shadow: var(--focus-ring, 0 0 0 3px rgb(129 140 248 / 0.45));
    }

    /* ==========================================================================
       BUTTON ACCESSIBILITY & VISIBILITY (antislop-ui & ui-ux-pro-max)
       ========================================================================== */
    .btn-table-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--bg-surface-2, #1E293B);
        border: 1px solid var(--border-default, #334155);
        border-radius: var(--radius-md, 8px);
        color: var(--text-secondary, #CBD5E1);
        cursor: pointer;
        transition: all var(--dur-fast, 120ms) var(--ease-standard);
    }
    .btn-table-action:hover,
    .btn-table-action[aria-expanded="true"] {
        background: var(--brand, #6366F1);
        border-color: var(--brand, #6366F1);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
    }
    .btn-table-action:active {
        transform: scale(0.96);
    }
    .btn-table-action:focus-visible {
        outline: none;
        box-shadow: var(--focus-ring, 0 0 0 3px rgba(129, 140, 248, 0.45));
    }

    /* Dropdown menu styling for high-contrast visibility */
    .dropdown-menu {
        background: var(--bg-surface-2, #1E293B) !important;
        border: 1px solid var(--border-default, #334155) !important;
        border-radius: var(--radius-lg, 12px) !important;
        box-shadow: var(--shadow-lg, 0 10px 25px -5px rgba(0, 0, 0, 0.5)) !important;
        padding: 6px !important;
        min-width: 235px !important;
        z-index: 1060 !important;
    }
    .dropdown-item {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        min-height: 36px !important;
        padding: 8px 12px !important;
        border-radius: var(--radius-sm, 6px) !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        white-space: nowrap !important;
        color: var(--text-primary, #F1F5F9) !important;
        background: transparent !important;
        transition: background-color var(--dur-fast, 120ms) var(--ease-standard), color var(--dur-fast, 120ms) var(--ease-standard), transform var(--dur-instant, 80ms) var(--ease-standard) !important;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
        background-color: var(--bg-hover, rgba(255, 255, 255, 0.08)) !important;
        color: #ffffff !important;
        transform: translateX(2px);
    }
    .dropdown-item:active {
        transform: scale(0.98);
    }
    .dropdown-item.text-danger:hover,
    .dropdown-item--danger:hover {
        background-color: var(--danger-subtle, rgba(239, 68, 68, 0.15)) !important;
        color: var(--danger, #EF4444) !important;
    }

    #btn-toggle-all-rows {
        transition: all var(--dur-fast, 120ms) var(--ease-standard) !important;
    }
    #btn-toggle-all-rows:hover {
        background: var(--brand, #6366F1) !important;
        color: #ffffff !important;
        border-color: var(--brand, #6366F1) !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
    }
    #btn-toggle-all-rows:active {
        transform: scale(0.98);
    }
    #btn-toggle-all-rows:focus-visible {
        outline: none;
        box-shadow: var(--focus-ring, 0 0 0 3px rgba(129, 140, 248, 0.45));
    }

    /* Keep request differences visible even when the compiled stylesheet is cached. */
    .dropdown-menu a.invoice-request {
        border-inline-start: 4px solid transparent !important;
        padding-inline-start: 8px !important;
        font-weight: 700 !important;
    }
    .dropdown-menu a.invoice-request::after {
        content: "";
        width: 8px;
        height: 8px;
        margin-inline-start: auto;
        border-radius: 50%;
        background: currentColor;
    }
    .dropdown-menu a.invoice-request--unlock { color: #facc15 !important; border-inline-start-color: #facc15 !important; }
    .dropdown-menu a.invoice-request--settlement { color: #38bdf8 !important; border-inline-start-color: #38bdf8 !important; }
    .dropdown-menu a.invoice-request--cancel { color: #fb923c !important; border-inline-start-color: #fb923c !important; }
.dropdown-menu a.invoice-request--delete { color: #f87171 !important; border-inline-start-color: #f87171 !important; }
    .dropdown-menu a.invoice-request--owner-2::after { opacity: .35; }
    .dropdown-menu a.invoice-request--owner-1::after { opacity: 1; }

    /* Multiple checklist invoice: lebih besar & seluruh sel bisa diklik */
    #scroll-horizontal th.bulk-check-cell,
    #scroll-horizontal td.bulk-check-cell {
        width: 52px !important;
        min-width: 52px !important;
        padding: 10px 12px !important;
        text-align: center !important;
        vertical-align: middle !important;
        cursor: pointer;
        user-select: none;
    }
    #check-all-invoices,
    #scroll-horizontal .invoice-bulk-checkbox {
        width: 20px;
        height: 20px;
        margin: 0 auto;
        cursor: pointer;
        border-width: 1.5px;
        border-color: rgba(148, 163, 184, 0.65);
        border-radius: 5px;
        vertical-align: middle;
        transition: transform 0.12s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    #check-all-invoices:hover,
    #scroll-horizontal .invoice-bulk-checkbox:hover {
        border-color: #818cf8;
        transform: scale(1.06);
    }
    #check-all-invoices:checked,
    #scroll-horizontal .invoice-bulk-checkbox:checked {
        background-color: #6366f1;
        border-color: #6366f1;
    }

</style>

@endsection

@section('content')

@if (session()->has('batal'))

        <script>

             Swal.fire({

            icon: 'success',

            title: 'Invoice Dibatalkan',

            text: '{{ session('batal') }}',

            confirmButtonText: 'OK'

        });

        </script>

    @elseif(session()->has('error'))

        <script>

            Swal.fire({

            icon: 'error',

            title: 'Gagal!',

            text: '{{ session('error') }}',

            confirmButtonText: 'OK'

        });

        </script>

    @elseif(session()->has('lunas'))

        <script>

            Swal.fire({

            icon: 'success',

            title: 'Invoice Lunas',

            text: '{{ session('lunas') }}',

            confirmButtonText: 'OK'

        });

        </script>

    @endif

<div class="page-content">

  <div class="container-fluid">



      <!-- Header Halaman & Aksi Tambah Invoice — Mengikuti DESIGN.md §5 & §9 -->
      <div class="row mb-3">
          <div class="col-12">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-2">
                  <div>
                      <div class="d-flex align-items-center gap-2">
                          <h4 class="mb-0" style="font-size: 20px; font-weight: 700; color: var(--text-primary, #F1F5F9); letter-spacing: -0.015em;">Invoice Tokabe</h4>
                          <span style="display:inline-flex;align-items:center;height:20px;padding:0 8px;font-size:11px;font-weight:600;border-radius:9999px;background:var(--brand-subtle,rgba(99,102,241,0.12));color:#A5B4FC;border:1px solid rgba(99,102,241,0.3);">Tokabe POS</span>
                      </div>
                      <p class="mb-0 mt-1" style="font-size: 13px; color: var(--text-tertiary, #94A3B8);">Daftar data transaksi dan status pembayaran invoice Tokabe</p>
                  </div>
                  <div class="dropdown">
                      <button type="button" class="btn-create-invoice dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="border:none;">
                          <i class="ri-add-line fs-18"></i>Tambah Invoice
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end" style="background:#161B22;border:1px solid #282E37;border-radius:10px;padding:6px;min-width:240px;box-shadow:0 10px 28px rgba(0,0,0,0.45);">
                          <li>
                              <a class="dropdown-item d-flex align-items-start gap-2 rounded-2 py-2 px-3" href="{{ route('add.inv.tkb') }}" style="color:#F1F5F9;">
                                  <i class="ri-file-text-line fs-18 text-primary mt-1"></i>
                                  <div>
                                      <div class="fw-semibold" style="font-size:13.5px;">Invoice Umum</div>
                                      <div style="font-size:11.5px;color:#94A3B8;">Format invoice standar Tokabe</div>
                                  </div>
                              </a>
                          </li>
                          <li style="height:1px;background:#282E37;margin:4px 0;"></li>
                          <li>
                              <a class="dropdown-item d-flex align-items-start gap-2 rounded-2 py-2 px-3" href="{{ route('add.inv.telkomsel') }}" style="color:#F1F5F9;">
                                  <i class="las la-broadcast-tower fs-18 text-danger mt-1"></i>
                                  <div>
                                      <div class="fw-semibold" style="font-size:13.5px;">Invoice Telkomsel</div>
                                      <div style="font-size:11.5px;color:#94A3B8;">Dilengkapi NO PO, NO BAST &amp; NPWP</div>
                                  </div>
                              </a>
                          </li>
                      </ul>
                  </div>
              </div>
          </div>
      </div>

      @if (Auth::user()->role === 'Pemilik' || Auth::user()->role === 'Admin' || Auth::user()->role === 'Developer')
       <!-- Filter Bar Terhubung untuk Semua Card — Mengikuti DESIGN.md §12.1 Card Surface & §14 Badge -->
       <div class="row mb-4">
           <div class="col-12">
               <div class="card" style="background: var(--bg-surface, #0F172A); border: 1px solid var(--border-subtle, #1E293B); border-radius: var(--radius-lg, 12px); box-shadow: var(--shadow-xs, 0 1px 2px rgb(0 0 0 / 0.5));">
                   <div class="card-body p-3">
                       <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                           <div class="d-flex align-items-center gap-2">
                               <span style="font-size: 13px; font-weight: 500; color: var(--text-secondary, #CBD5E1); display: inline-flex; align-items: center; gap: 6px;">
                                   <i class="ri-calendar-line" style="color: var(--brand, #6366F1); font-size: 16px;"></i>Filter Periode Card:
                               </span>
                               <span class="kpi-badge" id="badge-active-period">
                                   Tahun {{ date('Y') }}
                               </span>
                           </div>
                           
                           <!-- Button Timeframes -->
                           <div class="d-flex flex-wrap align-items-center gap-2">
                               <div class="segmented-control" role="group">
                                   <button type="button" class="segmented-item btn-filter-card-time" id="btn-card-today" onclick="switchTokabeCardTimeframe('today')" title="Filter Hari Ini">Hari Ini</button>
                                   <button type="button" class="segmented-item btn-filter-card-time" id="btn-card-week" onclick="switchTokabeCardTimeframe('week')" title="Filter Minggu Ini">Minggu Ini</button>
                                   <button type="button" class="segmented-item btn-filter-card-time" id="btn-card-month" onclick="switchTokabeCardTimeframe('month')" title="Filter Bulan Ini">Bulan Ini</button>
                                   <button type="button" class="segmented-item btn-filter-card-time active" id="btn-card-year" onclick="switchTokabeCardTimeframe('year')" title="Filter Tahun Ini">Tahun Ini</button>
                                   <button type="button" class="segmented-item btn-filter-card-time" id="btn-card-last_year" onclick="switchTokabeCardTimeframe('last_year')" title="Filter Tahun Lalu">Tahun Lalu</button>
                               </div>
                               <button type="button" class="btn-custom-filter" id="btn-card-custom-toggle" onclick="toggleCustomFilterCard()" title="Filter Khusus Tanggal, Bulan, atau Tahun">
                                   <i class="ri-filter-3-line"></i> Filter Khusus <i class="ri-arrow-down-s-line chevron-rotate" id="icon-toggle-card-custom"></i>
                               </button>
                           </div>
                       </div>

                       <!-- Custom Filter Panel (Toggleable) -->
                       <div id="card-custom-filter-box" class="custom-filter-panel mt-3 p-3" style="display: none;">
                           <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                               <div class="d-flex flex-wrap align-items-center gap-2">
                                   <span class="fs-12 fw-semibold text-muted text-uppercase" style="letter-spacing: 0.06em;">
                                       <i class="ri-filter-line me-1" style="color: var(--brand, #4F46E5);"></i>Pilih Spesifik:
                                   </span>
                                   
                                   <!-- Mode selector segmented -->
                                   <div class="segmented-control" role="group">
                                       <button type="button" class="segmented-item active" id="btn-card-mode-date" onclick="setCardCustomFilterMode('date')">
                                           <i class="ri-calendar-event-line"></i>Tanggal
                                       </button>
                                       <button type="button" class="segmented-item" id="btn-card-mode-month" onclick="setCardCustomFilterMode('month')">
                                           <i class="ri-calendar-2-line"></i>Bulan
                                       </button>
                                       <button type="button" class="segmented-item" id="btn-card-mode-year" onclick="setCardCustomFilterMode('year')">
                                           <i class="ri-calendar-check-line"></i>Tahun
                                       </button>
                                   </div>

                                   <!-- Form Control: Tanggal -->
                                   <div id="wrapper-card-filter-date" class="d-inline-flex align-items-center">
                                       <input type="date" class="form-control form-control-sm dash-input" id="input-card-filter-date" value="{{ date('Y-m-d') }}">
                                   </div>

                                   <!-- Form Control: Bulan -->
                                   <div id="wrapper-card-filter-month" class="d-none align-items-center gap-1">
                                       <select class="form-select form-select-sm dash-select" id="select-card-filter-month" style="min-width: 125px;">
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
                                       <select class="form-select form-select-sm dash-select" id="select-card-filter-month-year" style="min-width: 95px;">
                                           @foreach($availableYears ?? [date('Y'), date('Y') - 1] as $yr)
                                               <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                           @endforeach
                                       </select>
                                   </div>

                                   <!-- Form Control: Tahun -->
                                   <div id="wrapper-card-filter-year" class="d-none align-items-center">
                                       <select class="form-select form-select-sm dash-select" id="select-card-filter-year" style="min-width: 105px;">
                                           @foreach($availableYears ?? [date('Y'), date('Y') - 1] as $yr)
                                               <option value="{{ $yr }}" {{ $yr == $curYear ? 'selected' : '' }}>{{ $yr }}</option>
                                           @endforeach
                                       </select>
                                   </div>

                                   <!-- Tampilkan button -->
                                   <button type="button" class="btn-dash-primary btn" id="btn-apply-card-custom-filter" onclick="applyCustomFilterCard()">
                                       <i class="ri-search-line me-1"></i>Tampilkan
                                   </button>
                               </div>
                               <!-- Close button -->
                               <div>
                                   <button type="button" class="btn btn-ghost-secondary btn-sm" onclick="toggleCustomFilterCard()" title="Tutup Filter Khusus">
                                       <i class="ri-close-line fs-16 align-middle"></i>
                                   </button>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>

      <!-- SECTION 1: RINGKASAN TRANSAKSI (3 cards per row x 2 rows) -->
      <div class="kpi-section-header">
          <div class="kpi-section-title">RINGKASAN TRANSAKSI</div>
          <div class="kpi-section-subtitle">Statistik nilai invoice tahunan, bulanan, dan pembatalan</div>
      </div>
      <div class="row g-3 mb-3">
          {{-- Card 1: Total Pendapatan Bersih Tahun Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-1">TOTAL PENDAPATAN BERSIH TAHUN INI</p>
                          <p class="kpi-card__value" id="tokabe-card-val-1">Rp {{ number_format($jumlahPerTahun, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-1">{{ $jlhInvoice }}</span>
                          <p class="kpi-card__label" id="tokabe-card-desc-1">Invoice Aktif {{ date('Y') }} (Sebelum PPN)</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 2: Invoice Lunas Tahun Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-2">INVOICE LUNAS TAHUN INI</p>
                          <p class="kpi-card__value kpi-card__value--success" id="tokabe-card-val-2">Rp {{ number_format($totalLunasThn, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-2">{{ $lunas }}</span>
                          <p class="kpi-card__label" id="tokabe-card-desc-2">Lunas {{ date('Y') }} (Sebelum PPN)</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 3: Belum Lunas Tahun Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-3">BELUM LUNAS TAHUN INI</p>
                          <p class="kpi-card__value kpi-card__value--warning" id="tokabe-card-val-3">Rp {{ number_format($jumlahBBPerTahun, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-3">{{ $belumLunas }}</span>
                          <p class="kpi-card__label" id="tokabe-card-desc-3">Sisa Tagihan {{ date('Y') }}</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 4: Terbayar Bulan Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-4">TERBAYAR BULAN INI</p>
                          <p class="kpi-card__value" id="tokabe-card-val-4">Rp {{ number_format($totalTerbayarBulan ?? 0, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-4">{{ $terbayarBulanCount ?? $countTerbayarBulan ?? 0 }}</span>
                          <p class="kpi-card__label" id="tokabe-card-desc-4">Bulan {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM') }}</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 5: Belum Lunas Bulan Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-bulan-belum">BELUM LUNAS BULAN INI</p>
                          <p class="kpi-card__value" id="tokabe-card-val-bulan-belum">Rp {{ number_format($jumlahBBPerBulan, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-bulan-belum">{{ $belumLunasMonth }}</span>
                          <p class="kpi-card__label" id="tokabe-card-desc-bulan-belum">Sisa Bulan Ini</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 6: Invoice Dibatalkan --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-5">INVOICE DIBATALKAN</p>
                          <p class="kpi-card__value kpi-card__value--danger" id="tokabe-card-val-5">Rp {{ number_format($jumlahBatal, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-5">{{ $batal }}</span>
                          <p class="kpi-card__label">Total Dibatalkan</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <!-- SECTION 2: PAJAK (PPN & PPH) (3 cards) -->
      <div class="kpi-section-header">
          <div class="kpi-section-title">PAJAK (PPN &amp; PPH)</div>
          <div class="kpi-section-subtitle">Total PPN &amp; PPh serta rincian kode PPN 01 — 04</div>
      </div>
      <div class="row g-3 mb-3">
          {{-- Card 7: Total PPN Tahun Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-6">TOTAL PPN {{ date('Y') }}</p>
                          <p class="kpi-card__value" id="tokabe-card-val-6">Rp {{ number_format($ppnTotal, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-6">{{ $ppnTotalCount }}</span>
                          <p class="kpi-card__label">Invoice dengan PPN</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 8: Total PPh Tahun Ini --}}
          <div class="col-lg-4 col-md-6 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline" id="tokabe-card-title-7">TOTAL PPH {{ date('Y') }}</p>
                          <p class="kpi-card__value" id="tokabe-card-val-7">Rp {{ number_format($pphTotal, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge" id="tokabe-card-count-7">{{ $pphTotalCount }}</span>
                          <p class="kpi-card__label">Invoice dengan PPh</p>
                      </div>
                  </div>
              </div>
          </div>

          {{-- Card 9: Rincian Kode PPN --}}
          <div class="col-lg-4 col-md-12 col-12">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <p class="kpi-card__overline">RINCIAN KODE PPN</p>
                      <div class="kpi-ppn-list">
                          <div class="kpi-ppn-item">
                              <span class="kpi-ppn-label">01 — Non-Pemungut</span>
                              <span class="kpi-ppn-val" id="tokabe-card-val-8">Rp {{ number_format($ppn01, 0, ',', '.') }}</span>
                              <span id="tokabe-card-count-8" class="d-none">{{ $ppn01Count }}</span>
                          </div>
                          <div class="kpi-ppn-item">
                              <span class="kpi-ppn-label">02 — Pemerintah</span>
                              <span class="kpi-ppn-val" id="tokabe-card-val-9">Rp {{ number_format($ppn02, 0, ',', '.') }}</span>
                              <span id="tokabe-card-count-9" class="d-none">{{ $ppn02Count }}</span>
                          </div>
                          <div class="kpi-ppn-item">
                              <span class="kpi-ppn-label">03 — BUMN</span>
                              <span class="kpi-ppn-val" id="tokabe-card-val-10">Rp {{ number_format($ppn03, 0, ',', '.') }}</span>
                              <span id="tokabe-card-count-10" class="d-none">{{ $ppn03Count }}</span>
                          </div>
                          <div class="kpi-ppn-item">
                              <span class="kpi-ppn-label">04 — Nilai Lain</span>
                              <span class="kpi-ppn-val" id="tokabe-card-val-11">Rp {{ number_format($ppn04, 0, ',', '.') }}</span>
                              <span id="tokabe-card-count-11" class="d-none">{{ $ppn04Count }}</span>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      @else
      <!-- Non-Pemilik: Belum Lunas Saja -->
      <div class="row g-3 mb-3">
          <div class="col-xl-6 col-md-6">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline">BELUM TERBAYAR TAHUN {{ date('Y') }}</p>
                          <p class="kpi-card__value kpi-card__value--warning">Rp {{ number_format($jumlahBBPerTahun, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge">{{ $belumLunas }}</span>
                          <p class="kpi-card__label">Invoice Tokabe Belum Lunas</p>
                      </div>
                  </div>
              </div>
          </div>
          <div class="col-xl-6 col-md-6">
              <div class="kpi-card">
                  <div class="kpi-card__body">
                      <div>
                          <p class="kpi-card__overline">BELUM TERBAYAR BULAN {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM') }}</p>
                          <p class="kpi-card__value kpi-card__value--danger">Rp {{ number_format($jumlahBBPerBulan, 0, ',', '.') }}</p>
                      </div>
                      <div class="kpi-card__footer">
                          <span class="kpi-badge">{{ $belumLunasMonth }}</span>
                          <p class="kpi-card__label">Invoice Tokabe Belum Lunas</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      @endif



      <div class="row">

          <div class="col-12">

              <div class="card" style="background:var(--bg-surface,#0F172A);border:1px solid var(--border-subtle,#1E293B);border-radius:var(--radius-lg,12px);box-shadow:var(--shadow-xs,0 1px 2px rgb(0 0 0/0.5));">

                  <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3 p-3" style="background: transparent; border-bottom: 1px solid var(--border-subtle, #1E293B);">
                      <!-- Quick Status Filters -->
                      <div class="d-flex flex-wrap align-items-center gap-2">
                          <button type="button" class="filter-tab-pill active" onclick="filterTableStatus(this, '')">
                              <i class="ri-apps-line"></i> Semua ({{ $statusTabCounts['all'] ?? 0 }})
                          </button>
                          <button type="button" class="filter-tab-pill" onclick="filterTableStatus(this, 'Lunas')">
                              <i class="ri-checkbox-circle-fill text-success"></i> Lunas ({{ $statusTabCounts['lunas'] ?? 0 }})
                          </button>
                          <button type="button" class="filter-tab-pill" onclick="filterTableStatus(this, 'Belum Lunas')">
                              <i class="ri-time-fill text-warning"></i> Belum Lunas ({{ $statusTabCounts['belum_lunas'] ?? 0 }})
                          </button>
                          <button type="button" class="filter-tab-pill" onclick="filterTableStatus(this, 'Batal')">
                              <i class="ri-close-circle-fill text-danger"></i> Batal ({{ $statusTabCounts['batal'] ?? 0 }})
                          </button>
                      </div>

                      <div class="d-flex flex-wrap align-items-center gap-2">
                          <div class="d-inline-flex align-items-center gap-2">
                              <label for="filter-rekening-tujuan" class="mb-0 text-muted" style="font-size: 12px; font-weight: 600;">Rekening Tujuan:</label>
                              <select id="filter-rekening-tujuan" class="form-select form-select-sm dash-select" style="min-width: 195px; height: 32px; font-size: 12.5px;" onchange="filterTableRekeningTujuan(this.value)">
                                  <option value="">Semua Rekening</option>
                                  @foreach ($rekeningFilterOptions ?? [] as $rekOpt)
                                      <option value="{{ $rekOpt['label'] }}">{{ $rekOpt['label'] }} ({{ $rekOpt['count'] }})</option>
                                  @endforeach
                              </select>
                          </div>
                          <button type="button" id="btn-toggle-all-rows" class="btn btn-sm" style="background: rgba(99, 102, 241, 0.15); color: #C7D2FE; border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 8px;">
                              <i class="ri-expand-diagonal-line me-1"></i><span id="text-toggle-all-rows">Buka Semua Rincian</span>
                          </button>
                      </div>
                  </div>

                  @php
                      $isOwnerBulk = Auth::check() && Auth::user()->isOwner();
                      $isAdminBulk = Auth::check() && Auth::user()->isAdmin();
                      $invoiceBulkMeta = [];
                      foreach ($penjualan as $invMeta) {
                          $isTelkMeta = !empty($invMeta->is_telkomsel);
                          $invoiceBulkMeta[(string) $invMeta->id] = [
                              'nomor' => $invMeta->nomor_invoice,
                              'cetak_asli' => $isTelkMeta
                                  ? route('cetak.inv.telkomsel', ['id' => $invMeta->id, 'type' => 'asli'])
                                  : route('cetak.inv.tkb', ['id' => $invMeta->id, 'type' => 'asli']),
                              'cetak_copy' => $isTelkMeta
                                  ? route('cetak.inv.telkomsel', ['id' => $invMeta->id, 'type' => 'copy'])
                                  : route('cetak.inv.tkb', ['id' => $invMeta->id, 'type' => 'copy']),
                              'pdf_asli' => $isTelkMeta
                                  ? route('download.inv.telkomsel.pdf', ['id' => $invMeta->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'asli'])
                                  : route('download.inv.tkb.pdf', ['id' => $invMeta->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'asli']),
                              'pdf_copy' => $isTelkMeta
                                  ? route('download.inv.telkomsel.pdf', ['id' => $invMeta->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'copy'])
                                  : route('download.inv.tkb.pdf', ['id' => $invMeta->id, 'paper' => 'a4', 'orientation' => 'portrait', 'type' => 'copy']),
                              'approval' => route('tokabe.approval.page', $invMeta->id),
                          ];
                      }
                  @endphp

                  {{-- BULK ACTION BAR (MENYATU DENGAN FILTER BAR TABEL) --}}
                  <div id="bulk-invoice-bar" class="d-none align-items-center justify-content-between flex-wrap gap-2 px-3 py-2" style="background: #111827; border-bottom: 1px solid var(--border-subtle, #1E293B);">
                      <div class="d-flex align-items-center gap-3">
                          <span id="bulk-selected-count" class="fw-semibold" style="font-size: 12.5px; color: #F1F5F9; font-variant-numeric: tabular-nums;">0 dipilih</span>
                          <button type="button" id="btn-clear-bulk-select" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 12px; color: #94A3B8;" onclick="clearBulkInvoiceSelection()">
                              Batal pilih
                          </button>
                      </div>
                      <div class="d-flex align-items-center gap-2 flex-wrap">
                          <select id="bulk-action-type" class="form-select form-select-sm dash-select" style="min-width: 220px; height: 32px; font-size: 12.5px;" onchange="updateBulkActionButtonLabel()">
                              <option value="">Pilih aksi massal...</option>
                              <optgroup label="Cetak &amp; Download">
                                  <option value="cetak_asli">Cetak Invoice (Asli)</option>
                                  <option value="cetak_copy">Cetak Invoice (Copy)</option>
                                  <option value="download_asli">Download PDF (Asli)</option>
                                  <option value="download_copy">Download PDF (Copy)</option>
                              </optgroup>
                              @if($isOwnerBulk)
                              <optgroup label="Aksi Pemilik">
                                  <option value="approval_page">Halaman Approval</option>
                                  <option value="owner_unlock">Unlock Invoice</option>
                                  <option value="owner_lock">Lock Invoice</option>
                                  <option value="owner_pelunasan">Pelunasan</option>
                                  <option value="owner_batal">Batalkan Invoice</option>
                                  <option value="owner_hapus">Hapus Invoice</option>
                              </optgroup>
                              @endif
                              @if($isAdminBulk)
                              <optgroup label="Request ke WA Owner">
                                  <option value="edit">Request Edit / Unlock</option>
                                  <option value="pelunasan">Request Pelunasan</option>
                                  <option value="batal">Request Batal</option>
                                  <option value="hapus">Request Hapus</option>
                              </optgroup>
                              @endif
                          </select>
                          <button type="button" id="btn-send-bulk-wa" class="btn btn-sm fw-medium d-inline-flex align-items-center gap-1" style="height: 32px; padding: 0 12px; font-size: 12.5px; white-space: nowrap; border-radius: 6px; background: #1E293B; color: #F1F5F9; border: 1px solid #334155;" onclick="handleBulkInvoiceRequest()">
                              <i class="ri-arrow-right-line fs-14"></i> <span>Terapkan</span>
                          </button>
                          <button type="button" id="btn-cancel-bulk-download" class="btn btn-sm d-none align-items-center gap-1" style="height: 32px; padding: 0 12px; font-size: 12.5px; white-space: nowrap; border-radius: 6px; background: rgba(239, 68, 68, 0.14); color: #FCA5A5; border: 1px solid rgba(239, 68, 68, 0.35);" onclick="cancelBulkDownload()">
                              <i class="ri-stop-circle-line fs-14"></i> <span>Batal Download</span>
                          </button>
                      </div>
                  </div>

                  <div class="card-body p-0" style="overflow-x: auto; width: 100%; max-width: 100%;">
                          <table id="scroll-horizontal" class="table align-middle table-hover mb-0" aria-label="Daftar invoice Tokabe">

                              <thead>

                                  <tr style="background:var(--bg-surface-2,#1E293B);">

                                      <th scope="col" class="text-center bulk-check-cell" style="width: 52px;">
                                          <input type="checkbox" class="form-check-input" id="check-all-invoices" title="Pilih semua pada halaman ini" aria-label="Pilih semua invoice">
                                      </th>

                                      <th scope="col">No</th>

                                      <th scope="col">Invoice ID</th>

                                      <th scope="col">Nama Pelanggan</th>

                                      <th scope="col">No. Telepon</th>

                                      <th scope="col">Tanggal Penjualan</th>

                                      <th scope="col">Status</th>

                                      <th scope="col">Alasan Batal</th>

                                      <th scope="col">Approval</th>

                                      <th scope="col">Faktur Pajak</th>

                                       <th scope="col">Deskripsi</th>



                                      <th scope="col">Panjar</th>

                                      <th scope="col">Total</th>

                                      <th scope="col">Tipe Pembayaran</th>

                                      <th scope="col">Rekening Tujuan</th>

                                      <th scope="col">Admin</th>

                                      <th scope="col">Aksi</th>

                                  </tr>

                              </thead>



                              <tbody>

                                @foreach ($penjualan as $inv)



                                  <tr style="border-bottom:1px solid var(--border-subtle,#1E293B);">

                                    <td class="text-center bulk-check-cell">
                                        <input type="checkbox" class="form-check-input invoice-bulk-checkbox" value="{{ $inv->id }}" data-nomor="{{ $inv->nomor_invoice }}" data-customer="{{ $inv->customer }}" aria-label="Pilih invoice {{ $inv->nomor_invoice }}">
                                    </td>

                                    <td class="text-center text-muted fw-semibold">{{$loop->iteration}}</td>

                                      <td>
                                          <div class="d-flex align-items-center">
                                              <button type="button" class="row-expand-indicator" aria-label="Tampilkan rincian invoice" aria-expanded="false">
                                                  <i class="ri-arrow-right-s-line"></i>
                                              </button>
                                              <p class="fw-medium mb-0 ms-1">{{$inv->nomor_invoice}}</p>
                                          </div>
                                      </td>

                                      <td><span class="text-white fw-medium">{{$inv->customer}}</span></td>

                                      <td><span style="font-family: monospace; font-size: 13px; color: #CBD5E1;">{{$inv->no_telepon ?: "-"}}</span></td>

                                      <td data-order="{{ $inv->tgl_penjualan }}"><span class="text-white">{{$inv->formatted_tgl_penjualan}}</span>

                                        @if ($inv->updated_at != $inv->created_at)

                                            <br><span style="font-size:11px;color:var(--text-tertiary,#94A3B8);">Diperbarui: {{ $inv->formatted_tgl_update }}</span>

                                        @endif</td>                                      {{-- Badge Status (DESIGN.md §14.1) --}}
                                      <td data-order="{{ $inv->status }}" data-search="{{ $inv->status }}" class="text-center">
                                          @if ($inv->status == 'Lunas')
                                              <span class="badge badge--success badge-status--lunas">Lunas</span>
                                          @elseif($inv->status == 'Belum Lunas')
                                              <span class="badge badge--warning badge-status--belum-lunas">Belum Lunas</span>
                                          @elseif($inv->status == 'Batal')
                                              <span class="badge badge--danger badge-status--batal">Batal</span>
                                          @elseif($inv->status == 'Hapus')
                                              <span class="badge badge--neutral badge-status--hapus">Hapus</span>
                                          @else
                                              <span class="badge badge--neutral">{{$inv->status}}</span>
                                          @endif
                                      </td>

                                      {{-- Kolom Alasan Batal --}}
                                      <td>
                                          @if ($inv->status == 'Batal' && !empty($inv->alasan_batal))
                                              <span class="badge badge--subtle text-danger" title="{{ $inv->alasan_batal }}" style="max-width: 100%; box-sizing: border-box; display: inline-flex; align-items: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; font-weight: 500; font-size: 12px; background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 6px; padding: 4px 8px;">
                                                  <i class="ri-error-warning-line me-1 flex-shrink-0" style="font-size: 13px;"></i>
                                                  <span style="min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $inv->alasan_batal }}</span>
                                              </span>
                                          @else
                                              <span class="text-muted">-</span>
                                          @endif
                                      </td>

                                      {{-- Kolom Approval (Murni Status Unlock / Lock) --}}
                                      <td data-order="{{ $inv->approval == 'Unlock' ? 'Unlock' : 'Lock' }}" data-search="{{ $inv->approval == 'Unlock' ? 'Unlock Terbuka' : 'Lock Terkunci' }}" class="text-center">
                                          @if($inv->approval == 'Unlock')
                                              <span class="badge badge--icon" style="background: rgba(16, 185, 129, 0.14); color: #6EE7B7; border: 1px solid rgba(16, 185, 129, 0.3);">
                                                  <i class="ri-lock-unlock-line"></i> Unlock
                                              </span>
                                          @else
                                              <span class="badge badge--icon" style="background: rgba(148, 163, 184, 0.12); color: #CBD5E1; border: 1px solid rgba(148, 163, 184, 0.25);">
                                                  <i class="ri-lock-line"></i> Lock
                                              </span>
                                          @endif
                                      </td>

                                      {{-- Kolom Faktur Pajak (Terpisah dari Approval) --}}
                                      <td data-order="{{ !empty($inv->no_faktur_pajak) ? 'Lengkap' : 'Belum Diisi' }}" data-search="{{ !empty($inv->no_faktur_pajak) ? 'Faktur Pajak Lengkap ' . $inv->no_faktur_pajak : 'Faktur Pajak Belum Diisi' }}" class="text-center">
                                          @if(!empty($inv->no_faktur_pajak))
                                              <span class="badge badge--success badge--icon" title="Nomor Faktur: {{ $inv->no_faktur_pajak }}">
                                                  <i class="ri-checkbox-circle-fill"></i> Lengkap
                                              </span>
                                              <small class="d-block text-muted mt-1" style="font-size: 11px; font-family: monospace;">{{ $inv->no_faktur_pajak }}</small>
                                          @else
                                              <span class="badge badge--warning badge--icon">
                                                  <i class="ri-alert-line"></i> Belum Diisi
                                              </span>
                                          @endif
                                      </td>

                                       <td>

                                          @php
                                              $invoiceItems = $inv->penjualanBarang ?? collect();
                                              $deskripsiCount = $invoiceItems->count();
                                          @endphp

                                          <div class="table-cell-collapsible">

                                              <ul class="list-unstyled mb-0">

                                                  @foreach($invoiceItems->take(2) as $pb)

                                                      <li title="{{ $pb->deskripsi_item }}">- {{ $pb->deskripsi_item }}</li>

                                                  @endforeach

                                              </ul>

                                              @if($deskripsiCount > 2)

                                                  <div class="description-extra-container">

                                                      <ul class="list-unstyled mb-0">

                                                          @foreach($invoiceItems->slice(2) as $pb)

                                                              <li title="{{ $pb->deskripsi_item }}">- {{ $pb->deskripsi_item }}</li>

                                                          @endforeach

                                                      </ul>

                                                  </div>

                                              @endif
                                          </div>

                                          @if($deskripsiCount > 2)
                                              <button type="button" class="badge-more-items" aria-label="Tampilkan {{ $deskripsiCount - 2 }} item deskripsi lainnya">
                                                  <i class="ri-add-line" aria-hidden="true"></i>{{ $deskripsiCount - 2 }} item lagi
                                              </button>
                                          @endif

                                      </td>


                                      {{-- Panjar & Total: tabular-nums, rata kanan --}}
                                      <td data-order="{{ (float)($inv->dp ?? 0) }}" style="text-align:right; font-variant-numeric:tabular-nums; color:#CBD5E1;">Rp {{$inv->formatted_dp}}</td>

                                      <td data-order="{{ (float)($inv->total_pembayaran ?? 0) }}" style="text-align:right; font-weight:600; font-variant-numeric:tabular-nums; color:#FFFFFF;">Rp {{$inv->formatted_total_pembayaran}}</td>                                      {{-- Badge Tipe Pembayaran (DESIGN.md §14.1) --}}
                                      <td class="text-center">
                                          @if ($inv->jenis_pembayaran == 'Cash Lunas' || $inv->jenis_pembayaran == 'Cash')
                                              <span class="badge badge-payment--cash-lunas">{{ $inv->jenis_pembayaran }}</span>
                                          @elseif ($inv->jenis_pembayaran == 'Transfer Lunas')
                                              <span class="badge badge-payment--transfer-lunas">{{ $inv->jenis_pembayaran }}</span>
                                          @elseif ($inv->jenis_pembayaran == 'Cash Belum Lunas')
                                              <span class="badge badge-payment--cash-belum-lunas">{{ $inv->jenis_pembayaran }}</span>
                                          @elseif ($inv->jenis_pembayaran == 'Transfer DP')
                                              <span class="badge badge-payment--transfer-dp">{{ $inv->jenis_pembayaran }}</span>
                                          @elseif ($inv->jenis_pembayaran == 'PO')
                                              <span class="badge badge-payment--po">{{ $inv->jenis_pembayaran }}</span>
                                          @else
                                              <span class="badge badge--neutral">{{ $inv->jenis_pembayaran }}</span>
                                          @endif
                                      </td>

                                      <td class="text-center" data-order="{{ $inv->rekening_label }}" data-search="{{ $inv->rekening_label }}" title="{{ $inv->rekening_formatted }}">
                                          <div class="d-inline-flex flex-column align-items-center" style="line-height: 1.25;">
                                              <span class="badge" style="background: rgba(59, 130, 246, 0.14); color: #60A5FA; border: 1px solid rgba(59, 130, 246, 0.35); padding: 3px 10px; border-radius: 6px; font-weight: 600;">
                                                  <i class="ri-bank-line"></i> {{ $inv->rekening_bank }}
                                              </span>
                                              <small style="color: #94A3B8; font-size: 11px; margin-top: 3px; font-variant-numeric: tabular-nums;">{{ $inv->rekening_nomor }}</small>
                                          </div>
                                      </td>

                                      <td><span style="color:#CBD5E1;">{{ $inv->user ? $inv->user->nama : "-" }}</span></td>

                                      <td class="text-center">

                                          

                                          @php

                                              $roleTkb    = Auth::user()->role;

                                              $isOwnerTkb = Auth::user()->isOwner();

                                              $isAdminTkb = Auth::user()->isAdmin();



                                              // Nomor WA Tujuan Terpusat (+62 811-6029-999)
                                              $waTargetTkb = '628116029999';

                                              // Pesan Request Edit
                                              $msgEditTkb = urlencode("Halo, saya ingin mengajukan permintaan perubahan data (Edit) untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));

                                              // Pesan Request Unlock
                                              $msgUnlockTkb = urlencode("Halo, saya ingin meminta approval untuk membuka akses invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}* guna pengisian Nomor Faktur Pajak. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));

                                              // Pesan Request Pelunasan
                                              $msgLunasTkb = urlencode("Halo, saya ingin Request perubahan status pelunasan untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman ubah status pelunasan:\n" . url("/tokabe-pelunasan/{$inv->id}"));

                                              // Pesan Request Batal
                                              $msgBatalTkb = urlencode("Halo, saya ingin Request pembatalan untuk invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman pembatalan invoice:\n" . url("/tokabe-batal/{$inv->id}"));

                                              // Pesan Request Hapus
                                              $msgHapusTkb = urlencode("Halo, saya ingin meminta persetujuan untuk MENGHAPUS invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}*. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman konfirmasi hapus invoice:\n" . url("/tokabe-delete/{$inv->id}"));

                                              // Format Nomor HP Customer

                                              $no_hp_cust = $inv->no_telepon ?? '';

                                              $no_hp_cust = preg_replace('/[^0-9]/', '', $no_hp_cust);

                                              if(substr($no_hp_cust, 0, 1) == '0'){

                                                  $no_hp_cust = '62' . substr($no_hp_cust, 1);

                                              }



                                              // Pesan WA Customer

                                              $link_khusus_customer = url('/view/download/invoiceTKB/' . $inv->id);

                                              $pesan_cust = "Invoice : " . $inv->nomor_invoice . "\n";

                                              $pesan_cust .= "Link Download Invoice:\n";

                                              $pesan_cust .= $link_khusus_customer . "\n\n";

                                              $pesan_cust .= "Total Rp " . number_format($inv->total_harga, 0, ',', '.') . "\n";

                                              if($inv->ppn > 0) {

                                                  $nominal_ppn = $inv->total_harga * $inv->ppn / 100;

                                                  $pesan_cust .= "PPN (" . $inv->ppn . "%) Rp " . number_format($nominal_ppn, 0, ',', '.') . "\n";

                                                  $pesan_cust .= "-------------------------------------------\n";

                                                  $pesan_cust .= "*Total Pembayaran Rp " . number_format($inv->total_pembayaran, 0, ',', '.') . "*\n\n";

                                              } else {

                                                  $pesan_cust .= "\n";

                                              }

                                              if($inv->status !== 'Lunas' && $inv->sisa_pembayaran > 0) {

                                                   $pesan_cust .= "Mohon transfer ke:\n";

                                                   $rekDetail = null;
                                                   if (is_numeric($inv->no_rek)) {
                                                       $rekDetail = isset($rekenings) ? ($rekenings[$inv->no_rek] ?? null) : \App\Models\Rekening::find($inv->no_rek);
                                                   }

                                                   if ($rekDetail) {
                                                       $pesan_cust .= $rekDetail->formatted . "\n";
                                                   } elseif($inv->no_rek == "BNI") {
                                                       $pesan_cust .= "BNI | A/N : Yusni Kurniasih | No. Rek : 8331119999\n";
                                                   } elseif($inv->no_rek == "TKBBNI") {
                                                       $pesan_cust .= "BNI | A/N : PT. Total Karya Berkah | No. Rek : 3528289999\n";
                                                   } else {
                                                       $pesan_cust .= "BSI | A/N : PT. Total Karya Berkah | No. Rek : 3557999999\n";
                                                   }

                                                   $pesan_cust .= "**\n\nApabila sudah melakukan transaksi pembayaran mohon dikirim bukti transfernya";

                                               } else {

                                                   $pesan_cust .= "Status : Lunas\n**\n\nTerima kasih,\ntokabe.id";

                                               }



                                              $canManageTkb = $isOwnerTkb || !$isAdminTkb || $inv->approval === 'Unlock';

                                          @endphp



                                          <div class="dropdown d-inline-block">

                                              <button type="button" class="btn-table-action" aria-label="Aksi invoice" data-bs-toggle="dropdown" aria-expanded="false" data-bs-boundary="window" data-bs-popper-config='{"strategy":"fixed"}'>
                                                  <i class="ri-more-2-fill" style="font-size:16px;"></i>

                                              </button>

                                              <ul class="dropdown-menu dropdown-menu-end" style="background:var(--bg-surface,#0F172A);border:1px solid var(--border-subtle,#1E293B);border-radius:12px;box-shadow:var(--shadow-md,0 4px 12px rgb(0 0 0/0.5));padding:4px;min-width:210px;">

                                                  {{-- CETAK --}}

                                                  <li>

                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ !empty($inv->is_telkomsel) ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'asli']) : route('cetak.inv.tkb',['id' => $inv->id, 'type' => 'asli']) }}" target="_blank">

                                                          <i class="ri-printer-line" style="font-size:16px;color:var(--brand,#6366F1);flex-shrink:0;"></i>Cetak Invoice (Asli)

                                                      </a>

                                                  </li>

                                                  <li>

                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ !empty($inv->is_telkomsel) ? route('cetak.inv.telkomsel', ['id' => $inv->id, 'type' => 'copy']) : route('cetak.inv.tkb',['id' => $inv->id, 'type' => 'copy']) }}" target="_blank">

                                                          <i class="ri-printer-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Cetak Invoice (Copy)

                                                      </a>

                                                  </li>



                                                  {{-- DOWNLOAD --}}

                                                  <li>

                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ !empty($inv->is_telkomsel) ? route('cetak.inv.telkomsel', ['id' => $inv->id]) : route('download.inv.tkb',['id' => $inv->id]) }}" target="_blank">

                                                          <i class="ri-download-line" style="font-size:16px;color:var(--text-tertiary,#94A3B8);flex-shrink:0;"></i>Download

                                                      </a>

                                                  </li>



                                                  {{-- KIRIM WA CUSTOMER --}}

                                                  <li>

                                                     
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="https://web.whatsapp.com/send?phone={{ $no_hp_cust }}&text={{ urlencode($pesan_cust) }}" target="_blank">

                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Kirim Invoice (WA)

                                                      </a>

                                                  </li>

                                                  <li style="height:1px;margin:4px 0;background:var(--border-subtle,#1E293B);"></li>



                                                  {{-- === EDIT: Pemilik langsung, atau Admin jika status sudah Unlock === --}}
                                                  @if($canManageTkb)
                                                  <li>
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ !empty($inv->is_telkomsel) ? route('edit.inv.telkomsel', $inv->id) : route('edit.inv.tkb', $inv->id) }}">
                                                          <i class="ri-pencil-line" style="font-size:16px;color:var(--text-tertiary,#94A3B8);flex-shrink:0;"></i>Edit
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === OWNER: Lock langsung jika sudah Unlock === --}}
                                                  @if($isOwnerTkb && $inv->approval === 'Unlock')
                                                  <li>
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.lock', $inv->id) }}">
                                                          <i class="ri-lock-line" style="font-size:16px;color:var(--warning,#F59E0B);flex-shrink:0;"></i>Lock Invoice
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === OWNER: Unlock Invoice & Halaman Approval jika Lock === --}}
                                                  @if($isOwnerTkb && $inv->approval !== 'Unlock')
                                                  <li>
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--success-text,#86EFAC);" href="{{ route('tokabe.unlock', $inv->id) }}">
                                                          <i class="ri-lock-unlock-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Unlock Invoice
                                                      </a>
                                                  </li>
                                                  <li>
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.approval.page', $inv->id) }}">
                                                          <i class="ri-shield-check-line" style="font-size:16px;color:var(--info,#06B6D4);flex-shrink:0;"></i>Halaman Approval
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === ADMIN: Pengajuan Edit & Unlock via WA (+62 811-6029-999) jika status Terkunci === --}}
                                                  @if($isAdminTkb && $inv->approval !== 'Unlock')
                                                  <li>
                                                      <a class="dropdown-item invoice-request invoice-request--edit" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgEditTkb }}" target="_blank" rel="noopener noreferrer">
                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Edit (WA)
                                                      </a>
                                                  </li>
                                                  <li>
                                                      <a class="dropdown-item invoice-request invoice-request--unlock" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgUnlockTkb }}" target="_blank" rel="noopener noreferrer">
                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Unlock (WA)
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === ADMIN: Request Pelunasan via WA (+62 811-6029-999) === --}}
                                                  @if($isAdminTkb && $inv->status !== 'Lunas' && $inv->status !== 'Batal')
                                                  <li>
                                                      <a class="dropdown-item invoice-request invoice-request--settlement" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgLunasTkb }}" target="_blank" rel="noopener noreferrer">
                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Pelunasan (WA)
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === ADMIN: Request Batal via WA (+62 811-6029-999) === --}}
                                                  @if($isAdminTkb && $inv->status !== 'Batal')
                                                  <li>
                                                      <a class="dropdown-item invoice-request invoice-request--cancel" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--warning-text,#FCD34D);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgBatalTkb }}" target="_blank" rel="noopener noreferrer">
                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Batal (WA)
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === ADMIN: Request Hapus via WA (+62 811-6029-999) === --}}
                                                  @if($isAdminTkb)
                                                  <li>
                                                      <a class="dropdown-item invoice-request invoice-request--delete" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--danger,#EF4444);font-weight:500;" href="https://web.whatsapp.com/send?phone={{ $waTargetTkb }}&text={{ $msgHapusTkb }}" target="_blank" rel="noopener noreferrer">
                                                          <i class="ri-whatsapp-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Request Hapus (WA)
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === OWNER: Pelunasan langsung === --}}
                                                  @if($isOwnerTkb && $inv->status == 'Belum Lunas')
                                                  <li>
                                                      <a class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" href="{{ route('tokabe.pelunasan.page', $inv->id) }}">
                                                          <i class="ri-money-dollar-circle-line" style="font-size:16px;color:var(--success,#10B981);flex-shrink:0;"></i>Pelunasan
                                                      </a>
                                                  </li>
                                                  @endif

                                                  {{-- === OWNER: Pembatalan langsung === --}}
                                                  @if($isOwnerTkb && $inv->status !== 'Batal')
                                                  <li>
                                                      <button type="button" class="dropdown-item" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--text-primary,#F1F5F9);" onclick="confirmBatalTkb('{{ $inv->id }}', '{{ $inv->nomor_invoice }}')">
                                                          <i class="ri-folder-reduce-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Invoice Batal
                                                      </button>
                                                      <form id="form-batal-tkb-{{ $inv->id }}" action="{{ route('tokabe.status.batal', $inv->id) }}" method="POST" style="display:none;">
                                                          @csrf
                                                          <input type="hidden" name="alasan_batal" id="input-alasan-tkb-{{ $inv->id }}">
                                                      </form>
                                                  </li>
                                                  @endif

                                                  {{-- === OWNER: Hapus Invoice langsung === --}}
                                                  @if($isOwnerTkb)
                                                  <li>
                                                      <a class="dropdown-item text-danger" style="display:flex;align-items:center;gap:8px;min-height:36px;padding:8px 10px;border-radius:6px;font-size:14px;color:var(--danger,#EF4444);" href="{{ route('tokabe.delete.page', $inv->id) }}">
                                                          <i class="ri-delete-bin-line" style="font-size:16px;color:var(--danger,#EF4444);flex-shrink:0;"></i>Hapus Invoice
                                                      </a>
                                                  </li>
                                                  @endif



                                              </ul>

                                          </div>

                                      </td>

                                  </tr>

                                  @endforeach



                              </tbody><!-- end tbody -->

                          </table><!-- end table -->
                      </div><!-- end card-body -->
                  </div><!-- end card -->
              </div><!-- end col-12 -->
          </div><!-- end row -->
      </div><!-- end container-fluid -->
  </div><!-- end page-content -->

@endsection



@section('plugins')

{{-- Datatable --}}



<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

{{-- <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script> --}}





<script src="{{asset('libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>

<script src="{{asset('js/halaman/daftar-invoice.js')}}"></script>



<script>

    let invoiceTable = null;
    let activeStatusFilter = '';
    let activeRekeningFilter = '';
    const hasBulkCheckboxCol = true;
    const colOffset = 1;
    const invoiceBulkMetaMap = @json($invoiceBulkMeta ?? []);

    // Quick Status Filter Tabs (Server-Side)
    function filterTableStatus(btnOrStatus, maybeStatus) {
        let btn, status;
        if (typeof btnOrStatus === 'string') {
            status = btnOrStatus;
            btn = (typeof event !== 'undefined' && event && event.currentTarget) ? event.currentTarget : null;
        } else {
            btn = btnOrStatus;
            status = maybeStatus;
        }
        $('.filter-tab-pill').removeClass('active');
        if (btn) $(btn).addClass('active');

        activeStatusFilter = status || '';
        if (invoiceTable) {
            invoiceTable.ajax.reload();
        }
    }

    function filterTableRekeningTujuan(rekening) {
        activeRekeningFilter = rekening || '';
        if (invoiceTable) {
            invoiceTable.ajax.reload();
        }
    }

    const selectedInvoiceIds = new Set();

    function syncBulkInvoiceBar() {
        const count = selectedInvoiceIds.size;
        const bar = document.getElementById('bulk-invoice-bar');
        const badge = document.getElementById('bulk-selected-count');
        if (!bar || !badge) return;
        if (count > 0) {
            bar.classList.remove('d-none');
            bar.classList.add('d-flex');
            badge.textContent = count + ' invoice dipilih';
        } else {
            bar.classList.add('d-none');
            bar.classList.remove('d-flex');
            const sel = document.getElementById('bulk-action-type');
            if (sel) sel.value = '';
        }

        const visibleBoxes = document.querySelectorAll('#scroll-horizontal tbody .invoice-bulk-checkbox');
        const checkAll = document.getElementById('check-all-invoices');
        if (checkAll && visibleBoxes.length > 0) {
            let checkedCount = 0;
            visibleBoxes.forEach((cb) => {
                cb.checked = selectedInvoiceIds.has(String(cb.value));
                if (cb.checked) checkedCount++;
            });
            checkAll.checked = checkedCount === visibleBoxes.length;
            checkAll.indeterminate = checkedCount > 0 && checkedCount < visibleBoxes.length;
        } else if (checkAll) {
            checkAll.checked = false;
            checkAll.indeterminate = false;
        }
    }

    function clearBulkInvoiceSelection() {
        selectedInvoiceIds.clear();
        syncBulkInvoiceBar();
        updateBulkActionButtonLabel();
    }

    function updateBulkActionButtonLabel() {
        const sel = document.getElementById('bulk-action-type');
        const btn = document.getElementById('btn-send-bulk-wa');
        if (!sel || !btn) return;
        const val = sel.value;

        btn.style.background = '#1E293B';
        btn.style.color = '#F1F5F9';
        btn.style.borderColor = '#334155';

        if (val === 'cetak_asli' || val === 'cetak_copy') {
            btn.style.background = '#4F46E5';
            btn.style.borderColor = '#6366F1';
            btn.innerHTML = '<i class="ri-printer-line fs-14"></i> <span>Cetak</span>';
        } else if (val === 'download_asli' || val === 'download_copy') {
            btn.style.background = '#0284C7';
            btn.style.borderColor = '#0EA5E9';
            btn.innerHTML = '<i class="ri-download-2-line fs-14"></i> <span>Download PDF</span>';
        } else if (val === 'approval_page') {
            btn.style.background = '#0F766E';
            btn.style.borderColor = '#14B8A6';
            btn.innerHTML = '<i class="ri-shield-check-line fs-14"></i> <span>Buka Approval</span>';
        } else if (val.startsWith('owner_')) {
            if (val === 'owner_batal' || val === 'owner_hapus') {
                btn.style.background = '#DC2626';
                btn.style.borderColor = '#EF4444';
            } else {
                btn.style.background = '#4F46E5';
                btn.style.borderColor = '#6366F1';
            }
            btn.innerHTML = '<i class="ri-check-line fs-14"></i> <span>Terapkan</span>';
        } else if (val === 'edit' || val === 'pelunasan' || val === 'batal' || val === 'hapus') {
            btn.style.background = '#059669';
            btn.style.borderColor = '#10B981';
            btn.innerHTML = '<i class="ri-whatsapp-line fs-14"></i> <span>Kirim WA</span>';
        } else {
            btn.innerHTML = '<i class="ri-arrow-right-line fs-14"></i> <span>Terapkan</span>';
        }
    }

    let bulkDownloadAbortController = null;
    let isBulkDownloadCancelled = false;

    function cancelBulkDownload() {
        isBulkDownloadCancelled = true;
        if (bulkDownloadAbortController) {
            try { bulkDownloadAbortController.abort(); } catch (e) {}
        }
    }

    async function downloadMultipleInvoicesPdf(ids, mode) {
        const btn = document.getElementById('btn-send-bulk-wa');
        const btnCancel = document.getElementById('btn-cancel-bulk-download');
        const selAction = document.getElementById('bulk-action-type');

        isBulkDownloadCancelled = false;
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border" style="width:14px;height:14px;border-width:2px;"></span><span>Mengunduh 0/' + ids.length + '...</span>';
        }
        if (btnCancel) {
            btnCancel.classList.remove('d-none');
            btnCancel.classList.add('d-inline-flex');
        }
        if (selAction) selAction.disabled = true;

        let downloaded = 0;
        try {
            for (let i = 0; i < ids.length; i++) {
                if (isBulkDownloadCancelled) break;

                const meta = invoiceBulkMetaMap[String(ids[i])];
                if (!meta) continue;
                const url = mode === 'copy' ? meta.pdf_copy : meta.pdf_asli;
                if (!url) continue;

                if (btn) {
                    btn.innerHTML = '<span class="spinner-border" style="width:14px;height:14px;border-width:2px;"></span><span>Mengunduh ' + (i + 1) + '/' + ids.length + '...</span>';
                }

                bulkDownloadAbortController = new AbortController();
                const res = await fetch(url, {
                    credentials: 'same-origin',
                    signal: bulkDownloadAbortController.signal
                });
                if (!res.ok) continue;
                const blob = await res.blob();
                if (isBulkDownloadCancelled) break;

                const cd = res.headers.get('Content-Disposition') || '';
                const match = cd.match(/filename="?([^";]+)"?/i);
                const safeNo = String(meta.nomor || ('Invoice_' + ids[i])).replace(/[^A-Za-z0-9\-_]/g, '_');
                const filename = match ? match[1] : (`Invoice_${safeNo}${mode === 'copy' ? '_COPY' : ''}.pdf`);

                const a = document.createElement('a');
                const objUrl = URL.createObjectURL(blob);
                a.href = objUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                setTimeout(() => URL.revokeObjectURL(objUrl), 5000);
                downloaded++;

                if (i < ids.length - 1 && !isBulkDownloadCancelled) {
                    await new Promise((r) => setTimeout(r, 350));
                }
            }

            if (isBulkDownloadCancelled) {
                Swal.fire({
                    icon: 'info',
                    title: 'Download Dibatalkan',
                    text: 'Proses download dihentikan (' + downloaded + ' dari ' + ids.length + ' PDF sudah terunduh). Anda dapat langsung menjalankan perintah lain.',
                    timer: 2200,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Download Selesai',
                    text: downloaded + ' file PDF invoice berhasil diunduh.',
                    timer: 2000,
                    showConfirmButton: false
                });
                clearBulkInvoiceSelection();
            }
        } catch (err) {
            if (err && err.name === 'AbortError') {
                Swal.fire({
                    icon: 'info',
                    title: 'Download Dibatalkan',
                    text: 'Proses download dihentikan (' + downloaded + ' dari ' + ids.length + ' PDF sudah terunduh). Anda dapat langsung menjalankan perintah lain.',
                    timer: 2200,
                    showConfirmButton: false
                });
            } else {
                Swal.fire('Gagal', 'Terjadi kesalahan saat mengunduh beberapa PDF.', 'error');
            }
        } finally {
            bulkDownloadAbortController = null;
            isBulkDownloadCancelled = false;
            if (btnCancel) {
                btnCancel.classList.add('d-none');
                btnCancel.classList.remove('d-inline-flex');
            }
            if (selAction) selAction.disabled = false;
            if (btn) {
                btn.disabled = false;
                updateBulkActionButtonLabel();
            }
        }
    }

    function sendOwnerBulkAction(ownerAction, ids, reason) {
        const btn = document.getElementById('btn-send-bulk-wa');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border" style="width:14px;height:14px;border-width:2px;"></span><span>Memproses...</span>';
        }

        fetch("{{ route('tokabe.bulk.owner.action') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                action_type: ownerAction,
                invoice_ids: ids,
                reason: reason || ''
            })
        })
        .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
        .then(({ ok, body }) => {
            if (!ok || body.status !== 'success') {
                throw new Error(body.message || 'Gagal menjalankan aksi massal.');
            }
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: body.message,
                timer: 1800,
                showConfirmButton: false
            }).then(() => window.location.reload());
        })
        .catch((err) => {
            Swal.fire('Gagal', err.message || 'Terjadi kesalahan.', 'error');
        })
        .finally(() => {
            if (btn) {
                btn.disabled = false;
                updateBulkActionButtonLabel();
            }
        });
    }

    function sendBulkRequestPayload(actionType, ids, reason) {
        const btn = document.getElementById('btn-send-bulk-wa');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border" style="width:14px;height:14px;border-width:2px;"></span><span>Memproses...</span>';
        }

        fetch("{{ route('tokabe.bulk.request') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                action_type: actionType,
                invoice_ids: ids,
                reason: reason || ''
            })
        })
        .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
        .then(({ ok, body }) => {
            if (!ok || body.status !== 'success' || !body.wa_url) {
                throw new Error(body.message || 'Gagal membuat link request massal.');
            }
            window.open(body.wa_url, '_blank', 'noopener,noreferrer');
            clearBulkInvoiceSelection();
            Swal.fire({
                icon: 'success',
                title: 'Request Terkirim',
                text: '1 link persetujuan untuk ' + body.count + ' invoice berhasil dibuat dan dibuka di WhatsApp Owner.',
                timer: 2200,
                showConfirmButton: false
            });
        })
        .catch((err) => {
            Swal.fire('Gagal', err.message || 'Terjadi kesalahan saat mengirim request.', 'error');
        })
        .finally(() => {
            if (btn) {
                btn.disabled = false;
                updateBulkActionButtonLabel();
            }
        });
    }

    function handleBulkInvoiceRequest() {
        const ids = Array.from(selectedInvoiceIds).map((v) => parseInt(v, 10)).filter((v) => !isNaN(v));
        if (ids.length === 0) {
            Swal.fire('Belum Ada Pilihan', 'Centang minimal 1 invoice terlebih dahulu.', 'warning');
            return;
        }

        const actionType = document.getElementById('bulk-action-type').value;
        if (!actionType) {
            Swal.fire('Pilih 1 Perintah', 'Pilih 1 jenis perintah terlebih dahulu.', 'warning');
            return;
        }

        // 1. CETAK LANGSUNG (ASLI / COPY) — BUKA 1 TAB GABUNGAN AGAR TIDAK DIBLOKIR POP-UP BLOCKER BROWSER
        if (actionType === 'cetak_asli' || actionType === 'cetak_copy') {
            const printType = actionType === 'cetak_copy' ? 'copy' : 'asli';
            if (ids.length === 1) {
                const key = printType === 'copy' ? 'cetak_copy' : 'cetak_asli';
                const meta = invoiceBulkMetaMap[String(ids[0])];
                if (meta && meta[key]) {
                    window.open(meta[key], '_blank', 'noopener,noreferrer');
                    return;
                }
            }
            const bulkUrl = "{{ route('cetak.inv.tkb.bulk') }}" + '?type=' + encodeURIComponent(printType) + '&ids=' + encodeURIComponent(ids.join(','));
            window.open(bulkUrl, '_blank', 'noopener,noreferrer');
            return;
        }

        // 2. DOWNLOAD SEMUA PDF TERPILIH (ASLI / COPY) — LANGSUNG DOWNLOAD TANPA REQUEST OWNER
        if (actionType === 'download_asli' || actionType === 'download_copy') {
            downloadMultipleInvoicesPdf(ids, actionType === 'download_copy' ? 'copy' : 'asli');
            return;
        }

        // 3. HALAMAN APPROVAL (KHUSUS OWNER) — LANGSUNG BUKA TAB PER INVOICE
        if (actionType === 'approval_page') {
            ids.forEach((id) => {
                const meta = invoiceBulkMetaMap[String(id)];
                if (meta && meta.approval) {
                    window.open(meta.approval, '_blank', 'noopener,noreferrer');
                }
            });
            return;
        }

        // 4. AKSI LANGSUNG OWNER (UNLOCK / LOCK / PELUNASAN / BATAL / HAPUS)
        if (actionType.startsWith('owner_')) {
            const ownerAction = actionType.replace('owner_', '');
            const ownerLabels = {
                unlock: 'Unlock / Buka Akses Edit',
                lock: 'Lock / Kunci Invoice',
                pelunasan: 'Pelunasan Invoice',
                batal: 'Batalkan Invoice',
                hapus: 'Hapus Invoice'
            };
            const lbl = ownerLabels[ownerAction] || ownerAction;

            if (ownerAction === 'batal') {
                Swal.fire({
                    title: lbl + ' (' + ids.length + ' Invoice)',
                    input: 'textarea',
                    inputLabel: 'Alasan Pembatalan (Wajib)',
                    inputPlaceholder: 'Tuliskan alasan pembatalan...',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    cancelButtonColor: '#212529',
                    confirmButtonText: 'Ya, Batalkan Semua',
                    cancelButtonText: 'Batal',
                    inputValidator: (val) => {
                        if (!val || val.trim().length < 3) {
                            return 'Alasan pembatalan wajib diisi (minimal 3 karakter).';
                        }
                    }
                }).then((res) => {
                    if (res.isConfirmed) {
                        sendOwnerBulkAction(ownerAction, ids, res.value.trim());
                    }
                });
            } else {
                Swal.fire({
                    title: lbl + ' (' + ids.length + ' Invoice)?',
                    text: 'Perintah ini akan langsung diterapkan pada ' + ids.length + ' invoice yang dipilih.',
                    icon: ownerAction === 'hapus' ? 'warning' : 'question',
                    showCancelButton: true,
                    confirmButtonColor: ownerAction === 'hapus' ? '#EF4444' : '#4F46E5',
                    cancelButtonColor: '#212529',
                    confirmButtonText: 'Ya, Jalankan',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        sendOwnerBulkAction(ownerAction, ids, '');
                    }
                });
            }
            return;
        }

        // 5. REQUEST KE WA OWNER (KHUSUS ROLE SELAIN PEMILIK — 1 PERINTAH, 1 LINK)
        const labelMap = {
            edit: 'Request Edit / Unlock',
            pelunasan: 'Request Pelunasan',
            batal: 'Request Batal',
            hapus: 'Request Hapus'
        };
        const label = labelMap[actionType] || actionType;

        if (actionType === 'batal') {
            Swal.fire({
                title: label + ' (' + ids.length + ' Invoice)',
                text: 'Masukkan alasan pembatalan yang akan dikirim ke Owner dalam 1 link WhatsApp:',
                input: 'textarea',
                inputPlaceholder: 'Tuliskan alasan pembatalan...',
                showCancelButton: true,
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#212529',
                confirmButtonText: 'Kirim ke WA Owner',
                cancelButtonText: 'Batal',
                inputValidator: (val) => {
                    if (!val || val.trim().length < 3) {
                        return 'Alasan pembatalan wajib diisi (minimal 3 karakter).';
                    }
                }
            }).then((res) => {
                if (res.isConfirmed) {
                    sendBulkRequestPayload(actionType, ids, res.value.trim());
                }
            });
        } else {
            Swal.fire({
                title: label + ' (' + ids.length + ' Invoice)?',
                text: 'Semua ' + ids.length + ' invoice terpilih akan digabung dalam 1 link persetujuan dan dikirim ke WhatsApp Owner.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#212529',
                confirmButtonText: 'Ya, Kirim ke WA Owner',
                cancelButtonText: 'Batal'
            }).then((res) => {
                if (res.isConfirmed) {
                    sendBulkRequestPayload(actionType, ids, '');
                }
            });
        }
    }

    $(document).ready(function() {

        const baseColumnDefs = [
            { orderable: false, targets: hasBulkCheckboxCol ? [0, 1, 4, 7, 10, 16] : [0, 3, 6, 9, 15] },
            { width: '120px', targets: 7 + colOffset, className: 'text-center' },
            { width: '210px', targets: 8 + colOffset, className: 'text-center' },
            { width: '270px', targets: 9 + colOffset },
            { width: '80px', targets: 15 + colOffset, className: 'text-center' }
        ];
        if (hasBulkCheckboxCol) {
            baseColumnDefs.unshift({ width: '38px', targets: 0, className: 'text-center' });
        }

        const LIST_STATE_KEY = 'tkb_invoice_list_state';
        const urlParams = new URLSearchParams(window.location.search);
        const queryListPage = parseInt(urlParams.get('list_page') || '', 10);
        let savedListState = {};
        try {
            savedListState = JSON.parse(sessionStorage.getItem(LIST_STATE_KEY) || '{}') || {};
        } catch (e) {
            savedListState = {};
        }

        const allowedLengths = [10, 25, 50, 100, -1];
        const initialPageLength = allowedLengths.includes(Number(savedListState.length))
            ? Number(savedListState.length)
            : 25;

        const initialTargetPage = (!Number.isNaN(queryListPage) && queryListPage >= 1)
            ? queryListPage - 1
            : (Number.isInteger(savedListState.page) && savedListState.page >= 0 ? savedListState.page : 0);
        const initialDisplayStart = (initialPageLength > 0 && initialTargetPage > 0)
            ? initialTargetPage * initialPageLength
            : 0;

        invoiceTable = $('#scroll-horizontal').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            searchDelay: 350,
            ajax: {
                url: "{{ route('invoice.tokabe.datatable') }}",
                type: 'GET',
                data: function (d) {
                    d.status_filter = activeStatusFilter;
                    d.rekening_filter = activeRekeningFilter;
                }
            },
            displayStart: initialDisplayStart,
            autoWidth: false,
            scrollX: false,
            ordering: true,
            bSort: true,
            order: [[4 + colOffset, 'desc']],
            columnDefs: [
                ...baseColumnDefs,
                { className: 'text-center', targets: [1, 6, 8, 9, 13, 14] },
                { className: 'text-end', targets: [11, 12] }
            ],
            dom: "<'dataTables_controls_top'lf><'table-responsive mb-0't><'dataTables_controls_bottom'ip>",
            pageLength: initialPageLength,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, "Semua (Maks 500)"]
            ],
            language: {
                processing: "Memuat data invoice...",
                lengthMenu: "Tampilkan _MENU_ data",
                search: "Cari:",
                searchPlaceholder: "Nomor invoice, pelanggan...",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ invoice",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 invoice",
                infoFiltered: "(disaring dari _MAX_ total invoice)",
                zeroRecords: "Tidak ada invoice yang sesuai dengan pencarian",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            createdRow: function (row) {
                $(row).css('border-bottom', '1px solid var(--border-subtle,#1E293B)');
                $('td:eq(0)', row).addClass('text-center bulk-check-cell');
            }
        });

        invoiceTable.on('xhr.dt', function (e, settings, json) {
            if (json && json.bulkMeta) {
                Object.assign(invoiceBulkMetaMap, json.bulkMeta);
            }
        });

        function saveInvoiceListState() {
            if (!invoiceTable) return;
            const info = invoiceTable.page.info();
            if (!info) return;
            try {
                sessionStorage.setItem(LIST_STATE_KEY, JSON.stringify({
                    page: info.page,
                    length: info.length
                }));
            } catch (e) {}
        }

        invoiceTable.on('page.dt length.dt draw.dt', function() {
            saveInvoiceListState();
            // Pulihkan status centang checkbox bulk pada halaman aktif
            $('#scroll-horizontal tbody .invoice-bulk-checkbox').each(function () {
                this.checked = selectedInvoiceIds.has(String(this.value));
            });
            const allVisible = $('#scroll-horizontal tbody .invoice-bulk-checkbox');
            const allChecked = allVisible.length > 0 && allVisible.filter(':checked').length === allVisible.length;
            $('#check-all-invoices').prop('checked', allChecked);
        });

        // Bawa nomor halaman aktif saat membuka halaman Edit / Tambah Invoice
        $(document).on('click', 'a[href*="editInvoiceTokabe"], a[href*="editInvoiceTelkomsel"], a[href*="addInvoiceTokabe"], a[href*="addInvoiceTelkomsel"]', function() {
            saveInvoiceListState();
            const info = invoiceTable ? invoiceTable.page.info() : null;
            if (!info) return;
            const currentPageNum = info.page + 1;
            const rawHref = this.getAttribute('href');
            if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:')) return;
            try {
                const targetUrl = new URL(this.href, window.location.origin);
                if (currentPageNum > 1) {
                    targetUrl.searchParams.set('list_page', String(currentPageNum));
                } else {
                    targetUrl.searchParams.delete('list_page');
                }
                this.href = targetUrl.toString();
            } catch (e) {}
        });

        invoiceTable.on('draw', function() {
            if (allExpanded) {
                $('#scroll-horizontal tbody tr').addClass('is-expanded');
                $('#scroll-horizontal .row-expand-indicator').attr('aria-expanded', 'true');
            }
            syncBulkInvoiceBar();
            adjustInvoiceTable();
        });

        // Pertahankan nomor urut 1, 2, 3... tetap rapi berurutan saat tabel disortir dan dipaginasi
        invoiceTable.on('order.dt search.dt draw.dt', function () {
            const pageInfo = invoiceTable.page.info();
            const start = pageInfo ? pageInfo.start : 0;
            invoiceTable.column(colOffset, {search:'applied', order:'applied'}).nodes().each(function (cell, i) {
                cell.innerHTML = start + i + 1;
            });
        });

        // Klik di mana saja pada sel checkbox ikut mencentang/batal centang
        $(document).on('click', '#scroll-horizontal td.bulk-check-cell, #scroll-horizontal th.bulk-check-cell', function (e) {
            if ($(e.target).is('input[type="checkbox"]')) return;
            const cb = $(this).find('input[type="checkbox"]')[0];
            if (cb && !cb.disabled) {
                cb.checked = !cb.checked;
                $(cb).trigger('change');
            }
        });

        // Event multiple checklist invoice
        $(document).on('change', '#scroll-horizontal tbody .invoice-bulk-checkbox', function () {
            const val = String(this.value);
            if (this.checked) {
                selectedInvoiceIds.add(val);
            } else {
                selectedInvoiceIds.delete(val);
            }
            syncBulkInvoiceBar();
        });

        $(document).on('change', '#check-all-invoices', function () {
            const checked = this.checked;
            $('#scroll-horizontal tbody .invoice-bulk-checkbox').each(function () {
                const val = String(this.value);
                this.checked = checked;
                if (checked) {
                    selectedInvoiceIds.add(val);
                } else {
                    selectedInvoiceIds.delete(val);
                }
            });
            syncBulkInvoiceBar();
        });

        function adjustInvoiceTable() {
            window.requestAnimationFrame(function() {
                invoiceTable.columns.adjust();
            });
        }

        function setInvoiceRowExpanded(row, expanded) {
            const $row = $(row);
            $row.toggleClass('is-expanded', expanded);
            $row.find('.row-expand-indicator').toggleClass('expanded', expanded).attr('aria-expanded', expanded ? 'true' : 'false');
        }

        invoiceTable.columns.adjust();

        // Klik baris tabel untuk expand / collapse rincian

        $(document).on('click.invoiceRows', '#scroll-horizontal tbody tr', function(e) {

            // Abaikan jika yang diklik adalah tombol, dropdown, link, input, atau aksi

            if ($(e.target).closest('a, button, input, select, textarea, .dropdown, .dropdown-menu, .btn').length) {

                return;

            }

            setInvoiceRowExpanded(this, !$(this).hasClass('is-expanded'));

        });

        $(document).on('click.invoiceRows', '#scroll-horizontal .row-expand-indicator', function(e) {
            e.stopPropagation();
            const row = $(this).closest('tr');
            setInvoiceRowExpanded(row, !row.hasClass('is-expanded'));
        });

        $(document).on('click.invoiceRows', '#scroll-horizontal .badge-more-items', function(e) {
            e.stopPropagation();
            setInvoiceRowExpanded($(this).closest('tr'), true);
        });



        // Tombol buka / tutup semua rincian

        let allExpanded = false;

        $('#btn-toggle-all-rows').on('click', function() {
            allExpanded = !allExpanded;
            if (allExpanded) {
                $('#scroll-horizontal tbody tr').addClass('is-expanded');
                $('#scroll-horizontal .row-expand-indicator').addClass('expanded').attr('aria-expanded', 'true');
                $('#text-toggle-all-rows').text('Tutup Semua Rincian');
                $(this).find('i').removeClass('ri-expand-diagonal-line').addClass('ri-collapse-diagonal-line');
            } else {
                $('#scroll-horizontal tbody tr').removeClass('is-expanded');
                $('#scroll-horizontal .row-expand-indicator').removeClass('expanded').attr('aria-expanded', 'false');
                $('#text-toggle-all-rows').text('Buka Semua Rincian');
                $(this).find('i').removeClass('ri-collapse-diagonal-line').addClass('ri-expand-diagonal-line');
            }
            adjustInvoiceTable();
        });

        $(window).off('resize.invoiceRows').on('resize.invoiceRows', adjustInvoiceTable);

    });







    function confirmBatalTkb(id, nomorInvoice) {

        Swal.fire({

            title: 'Pembatalan Invoice',

            text: "Masukkan alasan pembatalan untuk invoice " + nomorInvoice,

            input: 'textarea',

            inputPlaceholder: 'Tulis alasan batal di sini...',

            position: 'center',

            target: 'body',

            showCancelButton: true,

            confirmButtonText: 'Proses Batal',

            cancelButtonText: 'Kembali',

            confirmButtonColor: '#d33',

            inputValidator: (value) => {

                if (!value) return 'Alasan batal harus diisi!';

            },

            customClass: { popup: 'swal2-popup' }

        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById('input-alasan-tkb-' + id).value = result.value;

                document.getElementById('form-batal-tkb-' + id).submit();

            }

        });

    }


    // =========================================================================
    // FILTER TERHUBUNG UNTUK 11 CARD TOKABE
    // =========================================================================
    let currentCardCustomMode = 'date';
    let isCardLoading = false;

    function toggleCustomFilterCard() {
        const filterBox = document.getElementById('card-custom-filter-box');
        const toggleBtn = document.getElementById('btn-card-custom-toggle');
        if (!filterBox) return;

        const isOpen = filterBox.style.display !== 'none' && filterBox.style.display !== '';
        if (isOpen) {
            $(filterBox).slideUp(200, function() {
                filterBox.style.display = 'none';
            });
            if (toggleBtn) toggleBtn.classList.remove('open');
        } else {
            filterBox.style.display = 'block';
            $(filterBox).hide().slideDown(200);
            if (toggleBtn) toggleBtn.classList.add('open');
        }
    }

    function setCardCustomFilterMode(mode) {
        currentCardCustomMode = mode;

        // Update segmented-item active state pada mode selector
        ['date', 'month', 'year'].forEach(function(m) {
            const btn = document.getElementById('btn-card-mode-' + m);
            const wrapper = document.getElementById('wrapper-card-filter-' + m);
            if (btn) {
                if (m === mode) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            }
            if (wrapper) {
                if (m === mode) {
                    wrapper.classList.remove('d-none');
                    wrapper.classList.add('d-inline-flex');
                } else {
                    wrapper.classList.remove('d-inline-flex', 'd-flex');
                    wrapper.classList.add('d-none');
                }
            }
        });
    }

    function switchTokabeCardTimeframe(timeframe) {
        if (isCardLoading) return;

        // Reset semua segmented-item ke state tidak aktif
        document.querySelectorAll('.btn-filter-card-time').forEach(function(btn) {
            btn.classList.remove('active');
        });
        // Aktifkan yang dipilih
        const activeBtn = document.getElementById('btn-card-' + timeframe);
        if (activeBtn) activeBtn.classList.add('active');

        // Tutup panel custom filter dan reset state tombol toggle
        const filterBox = document.getElementById('card-custom-filter-box');
        const toggleBtn = document.getElementById('btn-card-custom-toggle');
        if (filterBox && (filterBox.style.display !== 'none' && filterBox.style.display !== '')) {
            $(filterBox).slideUp(200, function() { filterBox.style.display = 'none'; });
        }
        if (toggleBtn) toggleBtn.classList.remove('open');

        fetchTokabeCardsData({ timeframe: timeframe });
    }

    function applyCustomFilterCard() {
        if (isCardLoading) return;

        let params = {
            timeframe: 'custom',
            mode: currentCardCustomMode
        };

        if (currentCardCustomMode === 'date') {
            params.date = $('#input-card-filter-date').val();
            if (!params.date) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih tanggal terlebih dahulu' });
                } else {
                    alert('Pilih tanggal terlebih dahulu');
                }
                return;
            }
        } else if (currentCardCustomMode === 'month') {
            params.month = $('#select-card-filter-month').val();
            params.year = $('#select-card-filter-month-year').val();
        } else if (currentCardCustomMode === 'year') {
            params.year = $('#select-card-filter-year').val();
        }

        // Reset semua segmented-item, lalu aktifkan tombol custom toggle
        document.querySelectorAll('.btn-filter-card-time').forEach(function(btn) {
            btn.classList.remove('active');
        });
        const toggleBtn = document.getElementById('btn-card-custom-toggle');
        if (toggleBtn) {
            toggleBtn.classList.add('active');
            // Jangan tambah open saat apply - panel tetap terbuka sampai user menutupnya
        }

        fetchTokabeCardsData(params);
    }

    function fetchTokabeCardsData(params) {
        isCardLoading = true;
        $('.kpi-card, .tokabe-card').css({ opacity: '0.45', transition: 'opacity 0.2s ease' });

        $.ajax({
            url: "{{ route('invoice.tokabe.cards_data') }}",
            type: 'GET',
            data: params,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    let label = res.periodLabel;
                    $('#badge-active-period').text(label);

                    // 5 Transaction Cards Statistik Invoice
                    $('#tokabe-card-val-1').text('Rp ' + res.card1.nominal);
                    $('#tokabe-card-title-1').text('TOTAL PENDAPATAN BERSIH ' + label);
                    $('#tokabe-card-count-1').text(res.card1.count);
                    $('#tokabe-card-desc-1').text('Invoice Aktif ' + label + ' (Sebelum PPN)');

                    $('#tokabe-card-val-2').text('Rp ' + res.card2.nominal);
                    $('#tokabe-card-title-2').text('INVOICE LUNAS ' + label);
                    $('#tokabe-card-count-2').text(res.card2.count);
                    $('#tokabe-card-desc-2').text('Lunas ' + label + ' (Sebelum PPN)');

                    $('#tokabe-card-val-3').text('Rp ' + res.card3.nominal);
                    $('#tokabe-card-title-3').text('BELUM LUNAS ' + label);
                    $('#tokabe-card-count-3').text(res.card3.count);
                    $('#tokabe-card-desc-3').text('Sisa Tagihan ' + label);

                    $('#tokabe-card-val-4').text('Rp ' + res.card4.nominal);
                    $('#tokabe-card-title-4').text('TERBAYAR BULAN ' + res.card4MonthName);
                    $('#tokabe-card-count-4').text(res.card4.count);
                    $('#tokabe-card-desc-4').text('Pembayaran Diterima Bulan ' + res.card4MonthName);

                    if (res.cardBulanBelum) {
                        $('#tokabe-card-val-bulan-belum').text('Rp ' + res.cardBulanBelum.nominal);
                        $('#tokabe-card-title-bulan-belum').text('BELUM LUNAS BULAN ' + res.card4MonthName);
                        $('#tokabe-card-count-bulan-belum').text(res.cardBulanBelum.count);
                        $('#tokabe-card-desc-bulan-belum').text('Sisa Tagihan Bulan ' + res.card4MonthName);
                    }

                    // Card 5: Dibatalkan
                    $('#tokabe-card-val-5').text('Rp ' + res.card5.nominal);
                    $('#tokabe-card-title-5').text('INVOICE DIBATALKAN ' + label);
                    $('#tokabe-card-count-5').text(res.card5.count);



                    // Card 6: PPN Total
                    $('#tokabe-card-val-6').text('Rp ' + res.card6.nominal);
                    $('#tokabe-card-title-6').text('JUMLAH TOTAL PPN ' + label);
                    $('#tokabe-card-count-6').text(res.card6.count);

                    // Card 7: PPh Total
                    $('#tokabe-card-val-7').text('Rp ' + res.card7.nominal);
                    $('#tokabe-card-title-7').text('JUMLAH TOTAL PPH ' + label);
                    $('#tokabe-card-count-7').text(res.card7.count);

                    // Cards 8 - 11: Kode PPN
                    $('#tokabe-card-val-8').text('Rp ' + res.card8.nominal);
                    $('#tokabe-card-count-8').text(res.card8.count);

                    $('#tokabe-card-val-9').text('Rp ' + res.card9.nominal);
                    $('#tokabe-card-count-9').text(res.card9.count);

                    $('#tokabe-card-val-10').text('Rp ' + res.card10.nominal);
                    $('#tokabe-card-count-10').text(res.card10.count);

                    $('#tokabe-card-val-11').text('Rp ' + res.card11.nominal);
                    $('#tokabe-card-count-11').text(res.card11.count);
                }
            },
            error: function(xhr) {
                console.error('Error fetching Tokabe cards data:', xhr);
            },
            complete: function() {
                isCardLoading = false;
                $('.kpi-card, .tokabe-card').css({ opacity: '1' });
            }
        });
    }

</script>

@endsection
