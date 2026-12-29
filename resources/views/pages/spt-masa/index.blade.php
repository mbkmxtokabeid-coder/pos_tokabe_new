@extends('layout.template')

@section('head')
<link href="{{ asset('libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    .swal2-popup {
        background: #1B202C !important;
        color: #F1F5F9 !important;
        border: 1px solid #32394A !important;
    }
    .swal2-title { color: #FFFFFF !important; }
    .swal2-html-container { color: #CBD5E1 !important; }
    .swal2-textarea {
        background: #131722 !important;
        color: #F8FAFC !important;
        border: 1px solid #3B4354 !important;
    }
    .metric-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2) !important;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .metric-card:hover {
        transform: translateY(-2px);
        border-color: #383E45 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3) !important;
    }
    .metric-icon-box {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        flex-shrink: 0;
    }
    .table-container-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2) !important;
        overflow: hidden;
    }
    .table-container-card .card-header {
        background-color: #181E26 !important;
        border-bottom: 1px solid #232A35 !important;
        padding: 16px 20px !important;
    }
    .table-custom {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }
    .table-custom thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        border-bottom: 1px solid #282E37 !important;
        border-top: none !important;
        font-weight: 600 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 14px !important;
        white-space: nowrap;
    }
    .table-custom tbody tr {
        border-bottom: 1px solid #21262D !important;
        transition: background-color 150ms ease !important;
    }
    .table-custom tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.02) !important;
    }
    .table-custom tbody td {
        border: none !important;
        border-bottom: 1px solid #21262D !important;
        padding: 12px 14px !important;
        vertical-align: middle !important;
        font-size: 13.5px !important;
        color: #CBD5E1 !important;
    }
    .num-tabular {
        font-variant-numeric: tabular-nums;
        font-feature-settings: "tnum";
    }
    .badge-spt-lunas {
        background-color: rgba(16, 185, 129, 0.12) !important;
        color: #34D399 !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
    }
    .badge-spt-kompensasi {
        background-color: rgba(99, 102, 241, 0.14) !important;
        color: #A5B4FC !important;
        border: 1px solid rgba(99, 102, 241, 0.35) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
    }
    .badge-spt-menunggu {
        background-color: rgba(56, 189, 248, 0.12) !important;
        color: #38BDF8 !important;
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
    }
    .badge-spt-belum {
        background-color: rgba(245, 158, 11, 0.12) !important;
        color: #FCD34D !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
    }
    .badge-spt-terlambat {
        background-color: rgba(239, 68, 68, 0.12) !important;
        color: #F87171 !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
    }
    .btn-primary-brand {
        background-color: var(--brand, #6366F1) !important;
        border: 1px solid transparent !important;
        color: #FFFFFF !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        height: 38px !important;
        padding: 0 18px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35) !important;
        transition: all 120ms ease !important;
    }
    .btn-primary-brand:hover {
        background-color: var(--brand-hover, #4F46E5) !important;
        transform: translateY(-1px);
        color: #FFFFFF !important;
    }
    /* Sticky Aksi Column di Tabel SPT Masa (identik dengan Invoice Keluar) */
    #spt-masa-main-table th:last-child,
    #spt-masa-main-table td:last-child {
        position: sticky !important;
        right: 0 !important;
        z-index: 3 !important;
        box-shadow: -4px 0 12px rgba(0, 0, 0, 0.22);
    }
    #spt-masa-main-table thead th:last-child {
        z-index: 4 !important;
        background-color: #181E26 !important;
    }
    #spt-masa-main-table tbody td:last-child {
        background-color: #161B22 !important;
    }
    #spt-masa-main-table tbody tr:hover td:last-child {
        background-color: #1C232D !important;
    }

    /* SPT Action Kebab (3 Titik Vertikal — identik dengan Invoice Keluar) */
    .btn-spt-action-menu {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid #282E37;
        border-radius: 8px;
        color: #CBD5E1;
        cursor: pointer;
        padding: 0;
        transition: all 140ms ease;
    }
    .btn-spt-action-menu:hover,
    .btn-spt-action-menu.active,
    .btn-spt-action-menu[aria-expanded="true"] {
        background-color: var(--brand, #109950);
        border-color: var(--brand, #109950);
        color: #FFFFFF;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(16, 153, 80, 0.35);
    }
    .spt-action-dropdown {
        position: relative;
        display: inline-block;
    }
    .spt-dropdown-menu {
        display: none;
        position: fixed;
        z-index: 1060;
        min-width: 205px;
        background-color: #161B22;
        border: 1px solid #282E37;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.65), 0 2px 6px rgba(0, 0, 0, 0.4);
        padding: 6px;
        text-align: left;
        backdrop-filter: blur(8px);
    }
    .spt-dropdown-menu.show {
        display: block;
        animation: sptDropdownFadeIn 120ms cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes sptDropdownFadeIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .spt-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 7px 10px;
        font-size: 12.5px;
        font-weight: 500;
        color: #CBD5E1;
        background: transparent;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
        transition: all 120ms ease;
        white-space: nowrap;
    }
    .spt-dropdown-item:hover {
        background-color: #21262D;
        color: #FFFFFF;
    }
    .spt-dropdown-item.text-danger {
        color: #F87171 !important;
    }
    .spt-dropdown-item.text-danger:hover {
        background-color: rgba(239, 68, 68, 0.12) !important;
        color: #FCA5A5 !important;
    }
    .spt-dropdown-divider {
        height: 1px;
        background-color: #232A35;
        margin: 5px 0;
    }
    .spt-item-icon-box {
        width: 26px;
        height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        flex-shrink: 0;
        font-size: 14px;
    }
    /* Induk SPT Detail Input Table (Matching Lihat Detail) */
    .spt-induk-input-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #232A35;
        border-radius: 8px;
        overflow: hidden;
        background-color: #111622;
    }
    .spt-induk-input-table thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        font-size: 10.5px !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 8px 10px !important;
        border-bottom: 1px solid #282E37 !important;
        white-space: nowrap;
    }
    .spt-induk-input-table tbody td {
        padding: 6px 8px !important;
        vertical-align: middle !important;
        font-size: 12px !important;
        color: #CBD5E1 !important;
        border-bottom: 1px solid #1E2532 !important;
    }
    .spt-induk-input-table tbody tr.spt-total-row td {
        background-color: #181E26 !important;
        border-bottom: none !important;
        padding: 8px 10px !important;
    }
    .spt-cell-input {
        background-color: #0B0F19 !important;
        border: 1px solid #293246 !important;
        color: #F8FAFC !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        padding: 5px 8px !important;
        text-align: right;
        font-variant-numeric: tabular-nums;
        width: 100%;
        min-width: 105px;
        transition: border-color 140ms ease, box-shadow 140ms ease;
    }
    .spt-cell-input:focus {
        border-color: #6366F1 !important;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25) !important;
        outline: none !important;
    }
    .modal-dark-custom .modal-dialog-scrollable {
        max-height: calc(100vh - 2rem) !important;
    }
    .modal-dark-custom .modal-content {
        background-color: #0D111D !important;
        border: 1px solid #1E263B !important;
        border-radius: 14px !important;
        color: #F8F9FA !important;
        box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.75) !important;
        max-height: calc(100vh - 2rem) !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .modal-dark-custom .modal-content > form {
        display: flex !important;
        flex-direction: column !important;
        flex: 1 1 auto !important;
        min-height: 0 !important;
        max-height: calc(100vh - 2rem) !important;
        overflow: hidden !important;
        margin: 0 !important;
    }
    .modal-dark-custom .modal-header {
        background-color: #0D111D !important;
        border-bottom: 1px solid #1B2234 !important;
        padding: 16px 26px !important;
        flex-shrink: 0 !important;
    }
    .modal-dark-custom .modal-body {
        background-color: #0D111D !important;
        padding: 20px 26px !important;
        flex: 1 1 auto !important;
        min-height: 0 !important;
        max-height: calc(100vh - 175px) !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }
    .modal-dark-custom .modal-body::-webkit-scrollbar {
        width: 7px;
    }
    .modal-dark-custom .modal-body::-webkit-scrollbar-track {
        background: #0D111D;
    }
    .modal-dark-custom .modal-body::-webkit-scrollbar-thumb {
        background: #28334E;
        border-radius: 999px;
    }
    .modal-dark-custom .modal-body::-webkit-scrollbar-thumb:hover {
        background: #3B4B72;
    }
    .modal-dark-custom .modal-footer {
        background-color: #0D111D !important;
        border-top: 1px solid #1B2234 !important;
        padding: 14px 26px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-shrink: 0 !important;
    }
    .spt-modal-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background-color: #171E33;
        border: 1px solid #263152;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #818CF8;
        font-size: 20px;
        flex-shrink: 0;
    }
    .spt-modal-title {
        font-size: 17px;
        font-weight: 700;
        color: #F8FAFC;
        margin: 0 0 2px 0;
        line-height: 1.25;
    }
    .spt-modal-subtitle {
        font-size: 12.5px;
        color: #64748B;
        margin: 0;
    }
    .spt-btn-close {
        background: transparent;
        border: none;
        color: #94A3B8;
        font-size: 20px;
        line-height: 1;
        padding: 4px;
        border-radius: 6px;
        cursor: pointer;
        transition: color 120ms ease, background-color 120ms ease;
    }
    .spt-btn-close:hover {
        color: #F8FAFC;
        background-color: rgba(255, 255, 255, 0.06);
    }
    .spt-section-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        margin-top: 18px;
    }
    .spt-section-divider:first-child {
        margin-top: 0;
    }
    .spt-section-divider__text {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #818CF8;
        white-space: nowrap;
    }
    .spt-section-divider__line {
        flex: 1;
        height: 1px;
        background-color: #1B2234;
    }
    .spt-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #CBD5E1;
        margin-bottom: 5px;
    }
    .spt-label .req {
        color: #F87171;
        margin-left: 2px;
    }
    .modal-dark-custom .form-control,
    .modal-dark-custom .form-select {
        background-color: #131826 !important;
        border: 1px solid #242D42 !important;
        border-radius: 8px !important;
        color: #F1F5F9 !important;
        font-size: 13px !important;
        min-height: 40px;
        padding: 7px 12px !important;
        transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
    }
    .modal-dark-custom textarea.form-control {
        min-height: 72px;
        padding: 10px 12px !important;
        resize: vertical;
    }
    .modal-dark-custom .form-control::placeholder {
        color: #475569 !important;
    }
    .modal-dark-custom .form-control:focus,
    .modal-dark-custom .form-select:focus {
        border-color: #6366F1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.22) !important;
        background-color: #161C2E !important;
        color: #FFFFFF !important;
    }
    .filter-bar .form-control,
    .filter-bar .form-select {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        border-radius: 8px !important;
        color: #F8F9FA !important;
        font-size: 13.5px !important;
    }
    .spt-input-group {
        display: flex;
        align-items: stretch;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #242D42;
        background-color: #131826;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }
    .spt-input-group:focus-within {
        border-color: #6366F1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.22);
    }
    .spt-input-group .spt-addon {
        background-color: #1A2133;
        color: #94A3B8;
        font-size: 12.5px;
        font-weight: 600;
        padding: 0 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        user-select: none;
    }
    .spt-input-group .form-control {
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background-color: transparent !important;
    }
    .spt-input-group--highlight {
        border-color: #3D487A;
        background-color: #151B2E;
    }
    .spt-input-group--highlight .spt-addon {
        background-color: #242B4D;
        color: #C7D2FE;
    }
    .spt-subcard {
        background-color: #111624;
        border: 1px solid #1E273D;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }
    .spt-subcard__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }
    .spt-subcard__title {
        font-size: 12.5px;
        font-weight: 700;
        color: #E2E8F0;
        margin: 0;
    }
    .spt-subcard__code {
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 5px;
        background-color: rgba(99, 102, 241, 0.14);
        color: #A5B4FC;
        border: 1px solid rgba(99, 102, 241, 0.3);
    }
    .spt-summary-strip {
        background-color: #151C2F;
        border: 1px solid #263252;
        border-radius: 9px;
        padding: 10px 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .spt-iii-box {
        background: linear-gradient(180deg, #131A2E 0%, #0F1525 100%);
        border: 1px solid #293659;
        border-radius: 12px;
        padding: 16px 18px;
    }
    .spt-iii-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 0;
        border-bottom: 1px dashed #1E2942;
        font-size: 13px;
    }
    .spt-iii-row:last-child {
        border-bottom: none;
    }
    .spt-segmented {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4px;
        background-color: #111623;
        border: 1px solid #242D42;
        border-radius: 10px;
        padding: 4px;
        min-height: 44px;
    }
    .spt-segmented__btn {
        background: transparent;
        border: none;
        border-radius: 7px;
        color: #94A3B8;
        font-size: 12.5px;
        font-weight: 500;
        padding: 6px 10px;
        cursor: pointer;
        transition: all 140ms ease;
    }
    .spt-segmented__btn.is-active {
        background-color: #273252;
        color: #FFFFFF;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }
    .spt-dropzone {
        border: 1px dashed #2E3852;
        border-radius: 10px;
        background-color: #111623;
        padding: 10px 16px;
        min-height: 58px;
        display: flex;
        align-items: center;
        gap: 14px;
        cursor: pointer;
        transition: border-color 150ms ease, background-color 150ms ease;
        margin: 0;
    }
    .spt-dropzone:hover,
    .spt-dropzone.is-dragover {
        border-color: #6366F1;
        background-color: rgba(99, 102, 241, 0.06);
    }
    .spt-dropzone__icon {
        font-size: 20px;
        color: #94A3B8;
        flex-shrink: 0;
    }
    .spt-dropzone__title {
        font-size: 13px;
        font-weight: 600;
        color: #E2E8F0;
        line-height: 1.3;
    }
    .spt-dropzone__sub {
        font-size: 11.5px;
        color: #64748B;
        margin-top: 2px;
    }
    .btn-spt-cancel {
        background-color: #131826;
        border: 1px solid #2A334B;
        color: #E2E8F0;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        height: 40px;
        padding: 0 20px;
        transition: all 120ms ease;
    }
    .btn-spt-cancel:hover {
        background-color: #1C2336;
        border-color: #3B4766;
        color: #FFFFFF;
    }
    .btn-spt-submit {
        background-color: #5850EC;
        border: 1px solid transparent;
        color: #FFFFFF;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        height: 40px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(88, 80, 236, 0.35);
        transition: all 120ms ease;
    }
    .btn-spt-submit:hover {
        background-color: #4F46E5;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
    .btn-autofill-spt {
        background-color: rgba(56, 189, 248, 0.12);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #38BDF8;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 120ms ease;
    }
    .btn-autofill-spt:hover {
        background-color: rgba(56, 189, 248, 0.2);
        color: #7DD3FC;
    }
</style>
@endsection

@section('content')
@include('sweetalert::alert')
<div class="page-content">
    <div class="container-fluid">
        {{-- Page Header --}}
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-sm-0 text-white fw-bold">Manajemen SPT Masa (PPN Induk &amp; PPh)</h4>
                <p class="text-muted fs-13 mb-0 mt-1">Kelola pelaporan SPT Masa PPN (Induk Coretax DJP: Penyerahan, Perolehan, Kurang/Lebih Bayar) serta kewajiban PPh bulanan</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-sm-0">
                <button type="button" class="btn btn-outline-light btn-sm px-3" style="height: 38px; border-radius: 8px; border-color: #383E45;" data-bs-toggle="collapse" data-bs-target="#collapseRekapTahunan" aria-expanded="false">
                    <i class="ri-bar-chart-grouped-line me-1"></i>Rekapitulasi {{ $rekapTahun }}
                </button>
                <button type="button" class="btn-primary-brand" data-bs-toggle="modal" data-bs-target="#modalTambahSpt">
                    <i class="ri-add-line fs-16"></i>Input SPT Masa
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #FCA5A5; border-radius: 10px;">
                <strong class="d-flex align-items-center gap-1.5"><i class="ri-error-warning-line fs-18"></i> Terdapat kesalahan input:</strong>
                <ul class="mb-0 mt-1 ps-3 fs-13">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- 4 KPI Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card metric-card mb-0">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1 fw-bold text-white fs-20 num-tabular">Rp {{ number_format($totalKewajibanDicatat, 0, ',', '.') }}</h4>
                                <p class="text-uppercase fw-semibold mb-0 fs-11 text-muted">Total Pajak Kurang Bayar</p>
                                <small class="text-muted fs-11">Kewajiban setor pajak tercatat</small>
                            </div>
                            <div class="metric-icon-box" style="background-color: rgba(245, 158, 11, 0.12); color: #FCD34D; border: 1px solid rgba(245, 158, 11, 0.25);">
                                <i class="ri-file-list-3-line fs-22"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card metric-card mb-0">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1 fw-bold fs-20 num-tabular" style="color: #34D399;">Rp {{ number_format($totalSudahDibayar, 0, ',', '.') }}</h4>
                                <p class="text-uppercase fw-semibold mb-0 fs-11 text-muted">Pajak Sudah Disetor (Lunas)</p>
                                <small class="fs-11" style="color: #34D399;">Tercatat sebagai Beban Kas Keluar</small>
                            </div>
                            <div class="metric-icon-box" style="background-color: rgba(16, 185, 129, 0.12); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.25);">
                                <i class="ri-checkbox-circle-line fs-22"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card metric-card mb-0">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1 fw-bold fs-20 num-tabular" style="color: #818CF8;">Rp {{ number_format($totalLebihBayar ?? 0, 0, ',', '.') }}</h4>
                                <p class="text-uppercase fw-semibold mb-0 fs-11 text-muted">Total PPN Lebih Bayar</p>
                                <small class="fs-11" style="color: #A5B4FC;">Dikompensasikan / Restitusi (III.E)</small>
                            </div>
                            <div class="metric-icon-box" style="background-color: rgba(99, 102, 241, 0.14); color: #818CF8; border: 1px solid rgba(99, 102, 241, 0.3);">
                                <i class="ri-exchange-dollar-line fs-22"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card metric-card mb-0">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-1 fw-bold fs-20 num-tabular" style="color: {{ $totalBelumDibayar > 0 ? '#FB7185' : '#94A3B8' }};">Rp {{ number_format($totalBelumDibayar, 0, ',', '.') }}</h4>
                                <p class="text-uppercase fw-semibold mb-0 fs-11 text-muted">Sisa Belum Disetor</p>
                                <small class="text-muted fs-11">{{ $jumlahTerlambat }} SPT melewati jatuh tempo</small>
                            </div>
                            <div class="metric-icon-box" style="background-color: rgba(244, 63, 94, 0.12); color: #FB7185; border: 1px solid rgba(244, 63, 94, 0.25);">
                                <i class="ri-alarm-warning-line fs-22"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rekapitulasi Bulanan & Tahunan SPT Masa --}}
        <div class="collapse mb-4" id="collapseRekapTahunan">
            <div class="card table-container-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0 fs-15 fw-semibold text-white">Rekapitulasi SPT Masa Tahun {{ $rekapTahun }}</h5>
                        <small class="text-muted fs-12">Ringkasan Kurang Bayar, Sudah Disetor, dan Lebih Bayar (Kompensasi) per bulan</small>
                    </div>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.12); color: #818CF8; border: 1px solid rgba(99, 102, 241, 0.25);">
                        Tahun {{ $rekapTahun }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Masa Pajak</th>
                                    <th class="text-center">Jumlah SPT</th>
                                    <th class="text-end">Kurang Bayar</th>
                                    <th class="text-end">Sudah Disetor (Lunas)</th>
                                    <th class="text-end">Lebih Bayar (Kompensasi)</th>
                                    <th class="text-end">Belum Disetor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sumSptCount = 0;
                                    $sumKewajiban = 0;
                                    $sumLunas = 0;
                                    $sumLebih = 0;
                                    $sumBelum = 0;
                                @endphp
                                @foreach($rekapBulanan as $rk)
                                    @php
                                        $sumSptCount += $rk['total_spt'];
                                        $sumKewajiban += $rk['total_kewajiban'];
                                        $sumLunas += $rk['total_lunas'];
                                        $sumLebih += ($rk['total_lebih_bayar'] ?? 0);
                                        $sumBelum += $rk['total_belum_lunas'];
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold text-white">{{ $rk['nama_bulan'] }} {{ $rekapTahun }}</td>
                                        <td class="text-center">{{ $rk['total_spt'] }}</td>
                                        <td class="text-end num-tabular">Rp {{ number_format($rk['total_kewajiban'], 0, ',', '.') }}</td>
                                        <td class="text-end num-tabular" style="color: #34D399;">Rp {{ number_format($rk['total_lunas'], 0, ',', '.') }}</td>
                                        <td class="text-end num-tabular" style="color: #A5B4FC;">Rp {{ number_format($rk['total_lebih_bayar'] ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-end num-tabular" style="color: {{ $rk['total_belum_lunas'] > 0 ? '#FCD34D' : '#94A3B8' }};">Rp {{ number_format($rk['total_belum_lunas'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background: #181E26;">
                                    <td class="fw-bold text-white">TOTAL TAHUN {{ $rekapTahun }}</td>
                                    <td class="text-center fw-bold text-white">{{ $sumSptCount }}</td>
                                    <td class="text-end fw-bold text-white num-tabular">Rp {{ number_format($sumKewajiban, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold num-tabular" style="color: #34D399;">Rp {{ number_format($sumLunas, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold num-tabular" style="color: #A5B4FC;">Rp {{ number_format($sumLebih, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold num-tabular" style="color: #FCD34D;">Rp {{ number_format($sumBelum, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="card table-container-card mb-4 filter-bar">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('spt-masa.index') }}" class="row g-2 align-items-end">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fs-12 text-muted mb-1">Pencarian</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari No. SPT, Kode Billing, NTPN..." value="{{ $search }}">
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fs-12 text-muted mb-1">Masa Pajak (Bulan)</label>
                        <select name="masa_pajak_bulan" class="form-select form-select-sm">
                            <option value="all" {{ $filterBulan === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach($bulanNames as $mNum => $mName)
                                <option value="{{ $mNum }}" {{ (string)$filterBulan === (string)$mNum ? 'selected' : '' }}>{{ $mName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Tahun Pajak</label>
                        <select name="masa_pajak_tahun" class="form-select form-select-sm">
                            <option value="all" {{ $filterTahun === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                            @foreach($availableYears as $yr)
                                <option value="{{ $yr }}" {{ (string)$filterTahun === (string)$yr ? 'selected' : '' }}>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="jenis_pajak" value="{{ $filterJenis }}">
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Status SPT</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="all" {{ $filterStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="Dikompensasikan" {{ $filterStatus === 'Dikompensasikan' ? 'selected' : '' }}>Dikompensasikan (Lebih Bayar)</option>
                            <option value="Lunas" {{ $filterStatus === 'Lunas' ? 'selected' : '' }}>Lunas (Sudah Disetor)</option>
                            <option value="Belum Dibayar" {{ $filterStatus === 'Belum Dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                            <option value="Nihil" {{ $filterStatus === 'Nihil' ? 'selected' : '' }}>Nihil</option>
                            <option value="Terlambat" {{ $filterStatus === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-12 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm w-100" style="height: 34px; background: #6366F1; border-color: #6366F1;" title="Terapkan Filter">
                            <i class="ri-filter-3-line me-1"></i>Filter
                        </button>
                        <a href="{{ ($filterJenis !== 'all' && $filterJenis !== '') ? route('spt-masa.index', ['jenis_pajak' => $filterJenis]) : route('spt-masa.index') }}" class="btn btn-secondary btn-sm" style="height: 34px;" title="Reset Filter">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        @php
            $roleUserSpt = Auth::user()->role ?? '';
            $isOwnerSpt  = Auth::check() && Auth::user()->isOwner();
            $isAdminSpt  = Auth::check() && Auth::user()->isAdmin();
            $isDevSpt    = Auth::check() && Auth::user()->isDeveloper();
            $pendingSptRequests = $sptList->where('approval', 'Pending');
        @endphp

        @if($isOwnerSpt && $pendingSptRequests->count() > 0)
            <div class="alert d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 py-2.5 px-3" style="background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.35); color: #FCD34D; border-radius: 10px;">
                <div class="d-flex align-items-center gap-2 fs-13">
                    <i class="ri-notification-badge-line fs-18"></i>
                    <span>Terdapat <strong>{{ $pendingSptRequests->count() }} permintaan (Edit/Hapus)</strong> SPT Masa dari tim yang menunggu persetujuan Anda.</span>
                </div>
                <a href="{{ route('spt-masa.approval.page') }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                    <i class="ri-shield-check-line me-1"></i>Tinjau Semua Request
                </a>
            </div>
        @endif

        {{-- Tabel Daftar SPT Masa --}}
        <div class="card table-container-card">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="card-title mb-0 fs-15 fw-semibold text-white">
                        Daftar Pelaporan &amp; Kewajiban {{ ($filterJenis !== 'all' && $filterJenis !== '') ? $filterJenis : 'SPT Masa' }}
                    </h5>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.12); color: #818CF8; border: 1px solid rgba(99, 102, 241, 0.25);">
                        {{ $sptList->count() }} Data
                    </span>
                </div>

                {{-- Bulk Action Bar (muncul saat >= 1 baris dicentang / ceklis semua) --}}
                <div id="sptBulkBar" class="d-none align-items-center flex-wrap gap-2" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.32); border-radius: 9px; padding: 6px 10px;">
                    <span class="fs-12 fw-semibold" style="color: #C7D2FE;">
                        <i class="ri-checkbox-multiple-line me-1"></i><span id="sptSelectedCount">0</span> dipilih
                    </span>
                    <button type="button" id="btnBulkViewSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(14, 165, 233, 0.18); color: #38BDF8; border: 1px solid rgba(14, 165, 233, 0.38); border-radius: 6px;">
                        <i class="ri-eye-line me-1"></i>Lihat
                    </button>
                    @if($isOwnerSpt)
                    <button type="button" id="btnBulkEditSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(245, 158, 11, 0.18); color: #FBBF24; border: 1px solid rgba(245, 158, 11, 0.38); border-radius: 6px;">
                        <i class="ri-edit-line me-1"></i>Edit
                    </button>
                    <button type="button" id="btnBulkDeleteSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(239, 68, 68, 0.18); color: #F87171; border: 1px solid rgba(239, 68, 68, 0.38); border-radius: 6px;">
                        <i class="ri-delete-bin-line me-1"></i>Hapus
                    </button>
                    <button type="button" id="btnBulkUnlockSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(16, 185, 129, 0.18); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.38); border-radius: 6px;">
                        <i class="ri-lock-unlock-line me-1"></i>Buka Akses
                    </button>
                    @endif
                    @if(!$isOwnerSpt || $isDevSpt)
                    <button type="button" id="btnBulkRequestEditSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(16, 185, 129, 0.18); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.38); border-radius: 6px;" title="Kirim permintaan Edit ke Owner via WhatsApp">
                        <i class="ri-whatsapp-line me-1"></i>Request Edit (WA)
                    </button>
                    <button type="button" id="btnBulkRequestHapusSpt" class="btn btn-sm py-1 px-2.5 fs-12 fw-semibold" style="background: rgba(239, 68, 68, 0.18); color: #FCA5A5; border: 1px solid rgba(239, 68, 68, 0.38); border-radius: 6px;" title="Kirim permintaan Hapus beserta alasan ke Owner via WhatsApp">
                        <i class="ri-whatsapp-line me-1"></i>Request Hapus (WA)
                    </button>
                    @endif
                    <button type="button" id="btnBulkClearSpt" class="btn btn-sm py-1 px-2 fs-12" style="background: transparent; color: #94A3B8; border: 1px solid rgba(148, 163, 184, 0.3); border-radius: 6px;" title="Batalkan semua pilihan">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="spt-masa-main-table" class="table table-hover align-middle mb-0 table-custom">
                        <thead>
                            <tr>
                                <th class="text-center text-nowrap" style="width: 42px; white-space: nowrap;">
                                    <input type="checkbox" class="form-check-input" id="sptSelectAll" title="Pilih semua data" style="cursor: pointer;">
                                </th>
                                <th class="text-center text-nowrap" style="width: 50px; white-space: nowrap;">NO.</th>
                                <th class="text-nowrap" style="white-space: nowrap; min-width: 140px;">NO. SPT</th>
                                <th class="text-nowrap" style="white-space: nowrap;">MASA PAJAK</th>
                                <th class="text-nowrap" style="white-space: nowrap;">JENIS &amp; RINGKASAN SPT</th>
                                <th class="text-nowrap" style="white-space: nowrap;">PENYERAHAN (I) &amp; PEROLEHAN (II)</th>
                                <th class="text-end text-nowrap" style="white-space: nowrap;">STATUS KB / (LB) (III.E)</th>
                                <th class="text-center text-nowrap" style="white-space: nowrap;">JATUH TEMPO &amp; TGL LAPOR</th>
                                <th class="text-center text-nowrap" style="white-space: nowrap;">STATUS</th>
                                <th class="text-center text-nowrap" style="width: 110px; white-space: nowrap;">AKSES EDIT</th>
                                @if($isOwnerSpt)
                                    <th class="text-nowrap" style="min-width: 180px; white-space: nowrap;">ALASAN</th>
                                @endif
                                <th class="text-center text-nowrap" style="width: 65px; white-space: nowrap;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sptList as $item)
                                @php
                                    $rincian = $item->rincian_spt ?? [];
                                    $isPpn = in_array($item->jenis_pajak, ['SPT Masa PPN', 'PPN Masa'], true);
                                    $kbLb = $item->status_kb_lb ?: 'Kurang Bayar';
                                    $approvalState = $item->approval ?: 'Lock';
                                    $isUnlocked = $approvalState === 'Unlock';
                                    $isPending  = $approvalState === 'Pending';
                                    $canManage  = $isOwnerSpt || !$isAdminSpt || $isUnlocked;
                                @endphp
                                <tr data-spt-row-id="{{ $item->id }}">
                                    {{-- 0. CHECKBOX MULTI-SELECT --}}
                                    <td class="text-center" style="width: 42px;">
                                        <input type="checkbox"
                                               class="form-check-input spt-row-check"
                                               value="{{ $item->id }}"
                                               data-nomor="{{ $item->nomor_spt }}"
                                               data-masa="{{ $item->masa_pajak_label }} ({{ $item->pembetulan_label }})"
                                               data-bulan="{{ $item->masa_pajak_bulan }}"
                                               data-tahun="{{ $item->masa_pajak_tahun }}"
                                               data-pembetulan="{{ (int) ($item->pembetulan_ke ?? 0) }}"
                                               data-jenis="{{ $item->jenis_pajak }}"
                                               data-dpp="{{ (int) $item->dpp }}"
                                               data-tarif="{{ $item->tarif_persen ?? '' }}"
                                               data-nominal="{{ (int) $item->nominal_pajak }}"
                                               data-lebih="{{ (int) ($item->nominal_lebih_bayar ?? 0) }}"
                                               data-opsi-lb="{{ $item->opsi_lebih_bayar ?? '' }}"
                                               data-kblb="{{ $kbLb }}"
                                               data-billing="{{ $item->nomor_billing ?? '' }}"
                                               data-ntpn="{{ $item->ntpn ?? '' }}"
                                               data-tgl-billing="{{ $item->tgl_billing ? $item->tgl_billing->format('Y-m-d') : '' }}"
                                               data-tgl-tempo-raw="{{ $item->tgl_jatuh_tempo ? $item->tgl_jatuh_tempo->format('Y-m-d') : '' }}"
                                               data-tgl-bayar="{{ $item->tgl_bayar ? $item->tgl_bayar->format('Y-m-d') : '' }}"
                                               data-tgl-lapor-raw="{{ $item->tgl_lapor ? $item->tgl_lapor->format('Y-m-d') : '' }}"
                                               data-keterangan="{{ $item->keterangan ?? '' }}"
                                               data-status="{{ $item->effective_status }}"
                                               data-status-raw="{{ $item->status ?? 'Belum Dibayar' }}"
                                               data-tempo="{{ $item->tgl_jatuh_tempo ? $item->tgl_jatuh_tempo->format('d/m/Y') : '-' }}"
                                               data-lapor="{{ $item->tgl_lapor ? $item->tgl_lapor->format('d/m/Y') : '-' }}"
                                               data-can-manage="{{ $canManage ? '1' : '0' }}"
                                               style="cursor: pointer;">
                                    </td>

                                    {{-- 1. NO. (Row index number only) --}}
                                    <td class="text-center text-muted fs-12 num-tabular text-nowrap" style="width: 50px; white-space: nowrap;">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- 2. NO. SPT (Distinct single-line monospace column) --}}
                                    <td class="text-nowrap" style="white-space: nowrap;">
                                        <span class="font-mono font-monospace fw-semibold text-white fs-12 text-nowrap" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; letter-spacing: 0.3px;">
                                            {{ $item->nomor_spt }}
                                        </span>
                                    </td>

                                    {{-- 3. MASA PAJAK --}}
                                    <td class="text-nowrap" style="white-space: nowrap;">
                                        <span class="fw-semibold text-white d-block">{{ $item->masa_pajak_label }}</span>
                                        <span class="badge mt-1 py-0.5 px-1.5 fs-10" style="background: rgba(148, 163, 184, 0.12); color: #94A3B8; border: 1px solid rgba(148, 163, 184, 0.25);">
                                            {{ $item->pembetulan_label }}
                                        </span>
                                    </td>

                                    {{-- 4. JENIS & RINGKASAN SPT --}}
                                    <td>
                                        @php
                                            $bpuList = $item->buktiPotong ?? collect();
                                            $bpuCount = $bpuList->count();
                                            $isPph21Row = stripos((string) $item->jenis_pajak, '21') !== false;
                                            $isPph23Row = stripos((string) $item->jenis_pajak, '23') !== false || stripos((string) $item->jenis_pajak, 'Unifikasi') !== false;
                                            $showBpuBadge = $isPph23Row || $isPph21Row || $bpuCount > 0;
                                            $bpuPayload = [
                                                'id'            => $item->id,
                                                'nomor_spt'     => $item->nomor_spt,
                                                'masa'          => $item->masa_pajak_label,
                                                'jenis_pajak'   => $item->jenis_pajak,
                                                'nomor_billing' => $item->nomor_billing ?: '-',
                                                'nominal_pajak' => (int) ($item->nominal_pajak ?? 0),
                                                'store_url'     => route('spt-masa.bpu.store', $item->id),
                                                'sync_url'      => route('spt-masa.bpu.sync', $item->id),
                                                'items'         => $bpuList->map(function ($b) {
                                                    return [
                                                        'id'                   => $b->id,
                                                        'nomor_bpu'            => $b->nomor_bpu,
                                                        'nama_lawan_transaksi' => $b->nama_lawan_transaksi ?: '-',
                                                        'dpp'                  => (int) ($b->dpp ?? 0),
                                                        'nominal_pph'          => (int) ($b->nominal_pph ?? 0),
                                                        'original_name'        => $b->original_name ?: basename((string) $b->file_path),
                                                        'dokumen_url'          => route('spt-masa.bpu.dokumen', $b->id),
                                                        'delete_url'           => route('spt-masa.bpu.destroy', $b->id),
                                                    ];
                                                })->values()->all(),
                                            ];
                                        @endphp
                                        <div class="fw-semibold text-white">{{ $item->jenis_pajak }}</div>
                                        @if($item->nomor_billing)
                                            <small class="text-muted fs-11 d-block">Billing: <span class="text-white num-tabular">{{ $item->nomor_billing }}</span></small>
                                        @endif
                                        @if($item->ntpn)
                                            <span class="badge mt-1 py-0.5 px-1.5 fs-10" style="background: rgba(16, 185, 129, 0.12); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.25);">
                                                NTPN: {{ $item->ntpn }}
                                            </span>
                                        @endif
                                        @if($item->keterangan)
                                            <small class="d-block text-muted fs-11 text-truncate" style="max-width: 220px;" title="{{ $item->keterangan }}">
                                                {{ $item->keterangan }}
                                            </small>
                                        @endif
                                    </td>

                                    {{-- 5. PENYERAHAN & PEROLEHAN --}}
                                    <td class="text-nowrap" style="white-space: nowrap;">
                                        @if($isPpn && !empty($rincian))
                                            <div class="fs-12">
                                                <span class="text-muted">I.C Penyerahan:</span>
                                                <span class="text-white fw-semibold num-tabular">Rp {{ number_format($rincian['ic_seluruh_penyerahan'] ?? 0, 0, ',', '.') }}</span>
                                                <small class="text-info ms-1">(PPN: Rp {{ number_format($rincian['ia_jumlah_ppn'] ?? 0, 0, ',', '.') }})</small>
                                            </div>
                                            <div class="fs-12 mt-0.5">
                                                <span class="text-muted">II.J Perolehan:</span>
                                                <span class="text-white fw-semibold num-tabular">Rp {{ number_format($rincian['iij_jumlah_perolehan'] ?? 0, 0, ',', '.') }}</span>
                                                <small style="color: #A5B4FC;" class="ms-1">(PM II.G: Rp {{ number_format($rincian['iig_pajak_masukan'] ?? 0, 0, ',', '.') }})</small>
                                            </div>
                                        @else
                                            @php
                                                $tarifFmt = rtrim(rtrim(number_format($item->tarif_persen, 2, ',', '.'), '0'), ',');
                                                $bpCodeMatch = null;
                                                if (!empty($item->keterangan) && preg_match('/\b((?:BPPU|BPNR|BP21|BPMP|BPA1|BPA2)\s+[A-Z0-9\-\/]{6,30})\b/i', $item->keterangan, $mBp)) {
                                                    $bpCodeMatch = strtoupper(preg_replace('/\s+/', ' ', trim($mBp[1])));
                                                }
                                            @endphp
                                            <div class="fs-12">
                                                <span class="text-muted">DPP Pajak:</span>
                                                <span class="text-white fw-semibold num-tabular">Rp {{ number_format($item->dpp, 0, ',', '.') }}</span>
                                                @if($item->tarif_persen > 0)
                                                    <small class="text-info ms-1">(Tarif: {{ $tarifFmt }}%)</small>
                                                @endif
                                            </div>
                                            <div class="fs-12 mt-0.5">
                                                <span class="text-muted">PPh Dipotong:</span>
                                                <span class="text-white fw-semibold num-tabular">Rp {{ number_format($item->nominal_pajak, 0, ',', '.') }}</span>
                                                @if($bpuCount > 0)
                                                    @php
                                                        $firstBpuNo = optional($bpuList->first())->nomor_bpu;
                                                    @endphp
                                                    <small style="color: #A5B4FC;" class="ms-1">
                                                        ({{ $firstBpuNo }}{{ $bpuCount > 1 ? ' +' . ($bpuCount - 1) . ' lainnya' : '' }})
                                                    </small>
                                                @elseif($bpCodeMatch)
                                                    <small style="color: #A5B4FC;" class="ms-1">({{ $bpCodeMatch }})</small>
                                                @endif
                                                @if($showBpuBadge)
                                                    <button type="button"
                                                        class="badge border-0 ms-1 py-1 px-2 fs-10 fw-semibold d-inline-flex align-items-center gap-1"
                                                        style="cursor: pointer; background: {{ $bpuCount > 0 ? 'rgba(99, 102, 241, 0.2)' : 'rgba(56, 189, 248, 0.14)' }}; color: {{ $bpuCount > 0 ? '#A5B4FC' : '#38BDF8' }}; border: 1px solid {{ $bpuCount > 0 ? 'rgba(99, 102, 241, 0.4)' : 'rgba(56, 189, 248, 0.35)' }} !important;"
                                                        onclick="openModalBpu({{ Js::from($bpuPayload) }})"
                                                        title="{{ $isPph21Row ? 'Upload / lihat Lampiran Daftar Pemotongan (LIST-IA) & Karyawan PPh 21' : 'Upload / lihat daftar Bukti Potong (BPU)' }}">
                                                        <i class="ri-file-copy-2-line"></i>
                                                        @if($isPph21Row)
                                                            {{ $bpuCount > 0 ? ($bpuCount . ' Karyawan') : '+ Upload Lampiran' }}
                                                        @else
                                                            {{ $bpuCount > 0 ? ($bpuCount . ' BPU') : '+ Upload BPU' }}
                                                        @endif
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    {{-- 6. STATUS KB / (LB) --}}
                                    <td class="text-end num-tabular text-nowrap" style="white-space: nowrap;">
                                        @if($kbLb === 'Lebih Bayar')
                                            <div class="fw-bold fs-14" style="color: #A5B4FC;">
                                                (Rp {{ number_format($item->nominal_lebih_bayar, 0, ',', '.') }})
                                            </div>
                                            <small class="fs-11" style="color: #818CF8;">
                                                Lebih Bayar &bull; {{ $item->opsi_lebih_bayar ?: 'Dikompensasikan' }}
                                            </small>
                                        @elseif($kbLb === 'Nihil')
                                            <div class="fw-bold text-muted fs-14">Rp 0</div>
                                            <small class="text-muted fs-11">SPT Nihil</small>
                                        @else
                                            <div class="fw-bold fs-14 {{ $item->effective_status === 'Lunas' ? 'text-success' : 'text-white' }}">
                                                Rp {{ number_format($item->nominal_pajak, 0, ',', '.') }}
                                            </div>
                                            @if(!$isPpn && $item->effective_status === 'Lunas')
                                                <small class="fs-11" style="color: #34D399;">Sudah Disetor &bull; Lunas</small>
                                            @else
                                                <small class="text-warning fs-11">Kurang Bayar</small>
                                            @endif
                                        @endif
                                    </td>

                                    {{-- 7. JATUH TEMPO & TGL LAPOR --}}
                                    <td class="text-center fs-12 text-nowrap" style="white-space: nowrap;">
                                        <div><span class="text-muted">JTO:</span> {{ optional($item->tgl_jatuh_tempo)->translatedFormat('d M Y') ?: '-' }}</div>
                                        @if($item->tgl_lapor)
                                            <div style="color: #38BDF8;"><span class="text-muted">Lapor:</span> {{ $item->tgl_lapor->translatedFormat('d M Y') }}</div>
                                        @elseif($item->tgl_bayar)
                                            <div style="color: #34D399;"><span class="text-muted">Bayar:</span> {{ $item->tgl_bayar->translatedFormat('d M Y') }}</div>
                                        @endif
                                    </td>

                                    {{-- 8. STATUS --}}
                                    <td class="text-center text-nowrap" style="white-space: nowrap;">
                                        @php $st = $item->effective_status; @endphp
                                        @if($st === 'Lunas')
                                            <span class="badge-spt-lunas"><i class="ri-checkbox-circle-line me-1"></i>Lunas</span>
                                        @elseif($st === 'Dikompensasikan')
                                            <span class="badge-spt-kompensasi"><i class="ri-indeterminate-circle-line me-1"></i>Dikompensasikan</span>
                                        @elseif($st === 'Restitusi')
                                            <span class="badge-spt-menunggu"><i class="ri-refund-2-line me-1"></i>Restitusi</span>
                                        @elseif($st === 'Nihil')
                                            <span class="badge-spt-menunggu"><i class="ri-check-line me-1"></i>Nihil</span>
                                        @elseif($st === 'Terlambat')
                                            <span class="badge-spt-terlambat"><i class="ri-error-warning-line me-1"></i>Terlambat</span>
                                        @else
                                            <span class="badge-spt-belum"><i class="ri-bill-line me-1"></i>Belum Dibayar</span>
                                        @endif
                                    </td>

                                    {{-- 9. AKSES EDIT --}}
                                    <td class="text-center text-nowrap" style="white-space: nowrap;">
                                        @php
                                            $sptUnlockUntil = ($isUnlocked && $item->approved_at)
                                                ? \Carbon\Carbon::parse($item->approved_at)->addHours(\App\Http\Controllers\SptMasaController::EDIT_UNLOCK_HOURS)
                                                : null;
                                            $sptRequesterName = optional($item->requester)->nama ?? optional($item->requester)->name ?? null;
                                        @endphp
                                        @if($isUnlocked)
                                            <span class="badge py-1 px-2 fs-11 fw-semibold" style="background: rgba(16, 185, 129, 0.14); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.3);" title="Akses edit/hapus terbuka selama 6 jam">
                                                <i class="ri-lock-unlock-line me-0.5"></i>{{ $sptUnlockUntil ? 's/d ' . $sptUnlockUntil->format('H:i') : 'Terbuka' }}
                                            </span>
                                        @elseif($isPending)
                                            <span class="badge py-1 px-2 fs-11 fw-semibold" style="background: rgba(245, 158, 11, 0.15); color: #FCD34D; border: 1px solid rgba(245, 158, 11, 0.35);" title="Menunggu persetujuan Owner">
                                                <i class="ri-time-line me-0.5"></i>{{ $item->request_type === 'hapus' ? 'Req. Hapus' : ($item->request_type === 'edit' ? 'Req. Edit' : 'Menunggu ACC') }}
                                            </span>
                                        @else
                                            <span class="badge py-1 px-2 fs-11 fw-semibold" style="background: rgba(148, 163, 184, 0.1); color: #94A3B8; border: 1px solid rgba(148, 163, 184, 0.25);" title="Akses edit/hapus terkunci">
                                                <i class="ri-lock-line me-0.5" style="color: #F59E0B;"></i>Terkunci
                                            </span>
                                        @endif
                                    </td>

                                    @if($isOwnerSpt)
                                        <td>
                                            <div style="max-width: 210px; font-size: 12px; line-height: 1.45; white-space: normal;">
                                                @if($isPending && $item->request_type === 'hapus')
                                                    <span class="badge bg-danger-subtle text-danger mb-1">Request Hapus</span>
                                                    <div class="text-white">{{ $item->request_reason ?: '-' }}</div>
                                                    @if($sptRequesterName)
                                                        <small class="text-muted">Oleh: {{ $sptRequesterName }}</small>
                                                    @endif
                                                @elseif($isPending && $item->request_type === 'edit')
                                                    <span class="badge bg-warning-subtle text-warning mb-1">Request Edit</span>
                                                    <div class="text-muted">Permintaan izin edit (tanpa alasan)</div>
                                                    @if($sptRequesterName)
                                                        <small class="text-muted">Oleh: {{ $sptRequesterName }}</small>
                                                    @endif
                                                @elseif(!empty($item->request_reason))
                                                    <div class="text-white">{{ $item->request_reason }}</div>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </td>
                                    @endif

                                    {{-- 10. AKSI (Sticky Kebab 3 Titik — identik dengan Invoice Keluar) --}}
                                    <td class="text-center text-nowrap" style="width: 65px; white-space: nowrap;">
                                        <div class="spt-action-dropdown">
                                            <button type="button" class="btn-spt-action-menu" onclick="toggleSptActionMenu(this, event)" aria-label="Menu Aksi SPT" aria-expanded="false" title="Menu Aksi">
                                                <i class="ri-more-2-fill" style="font-size: 16px;"></i>
                                            </button>
                                            <div class="spt-dropdown-menu">
                                                {{-- 1. LIHAT DETAIL (Emerald Accent) --}}
                                                @if($isPpn && !empty($rincian))
                                                    <button type="button" class="spt-dropdown-item"
                                                            onclick="closeAllSptActionMenus(); openModalDetailIndukSpt({{ json_encode([
                                                                'nomor_spt' => $item->nomor_spt,
                                                                'masa_pajak' => $item->masa_pajak_label,
                                                                'pembetulan' => $item->pembetulan_label,
                                                                'tgl_jatuh_tempo' => optional($item->tgl_jatuh_tempo)->translatedFormat('d F Y'),
                                                                'tgl_lapor' => optional($item->tgl_lapor)->translatedFormat('d F Y'),
                                                                'status_kb_lb' => $item->status_kb_lb,
                                                                'nominal_pajak' => $item->nominal_pajak,
                                                                'nominal_lebih_bayar' => $item->nominal_lebih_bayar,
                                                                'opsi_lebih_bayar' => $item->opsi_lebih_bayar,
                                                                'rincian' => $rincian,
                                                            ]) }})">
                                                        <span class="spt-item-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                                                            <i class="ri-eye-line"></i>
                                                        </span>
                                                        <span>Lihat Detail</span>
                                                    </button>
                                                @else
                                                    <button type="button" class="spt-dropdown-item"
                                                            onclick="closeAllSptActionMenus(); openModalDetailPphSpt({{ json_encode([
                                                                'nomor_spt' => $item->nomor_spt,
                                                                'jenis_pajak' => $item->jenis_pajak,
                                                                'masa_pajak' => $item->masa_pajak_label,
                                                                'pembetulan' => $item->pembetulan_label,
                                                                'dpp' => $item->dpp,
                                                                'tarif_persen' => $item->tarif_persen,
                                                                'nominal_pajak' => $item->nominal_pajak,
                                                                'status' => $item->effective_status,
                                                                'status_kb_lb' => $kbLb,
                                                                'tgl_jatuh_tempo' => optional($item->tgl_jatuh_tempo)->translatedFormat('d F Y'),
                                                                'tgl_lapor' => optional($item->tgl_lapor)->translatedFormat('d F Y'),
                                                                'tgl_bayar' => optional($item->tgl_bayar)->translatedFormat('d F Y'),
                                                                'nomor_billing' => $item->nomor_billing,
                                                                'ntpn' => $item->ntpn,
                                                                'keterangan' => $item->keterangan,
                                                            ]) }})">
                                                        <span class="spt-item-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                                                            <i class="ri-eye-line"></i>
                                                        </span>
                                                        <span>Lihat Detail</span>
                                                    </button>
                                                @endif

                                                {{-- 2. DOKUMEN SPT / BUKTI BAYAR (Sky/Blue Accent) --}}
                                                @if($item->bukti_bayar)
                                                    <a href="{{ route('spt-masa.dokumen', $item->id) }}" target="_blank" class="spt-dropdown-item" onclick="closeAllSptActionMenus();">
                                                        <span class="spt-item-icon-box" style="background: rgba(56, 189, 248, 0.15); color: #38BDF8;">
                                                            <i class="ri-file-pdf-line"></i>
                                                        </span>
                                                        <span>Dokumen SPT</span>
                                                    </a>
                                                @endif

                                                {{-- 2B. BUKTI POTONG UNIFIKASI (MULTI-BPU PER KODE BILLING) --}}
                                                <button type="button" class="spt-dropdown-item w-100 text-start" onclick="closeAllSptActionMenus(); openModalBpu({{ Js::from($bpuPayload) }});">
                                                    <span class="spt-item-icon-box" style="background: rgba(99, 102, 241, 0.16); color: #A5B4FC;">
                                                        <i class="ri-file-copy-2-line"></i>
                                                    </span>
                                                    <span>Bukti Potong / BPU ({{ $bpuCount }})</span>
                                                </button>

                                                {{-- 3. KUNCI / BUKA AKSES / REQUEST WA --}}
                                                @if($isOwnerSpt)
                                                    @if($isPending)
                                                        <a href="{{ route('spt-masa.approval.page', ['ids' => $item->id]) }}" class="spt-dropdown-item" onclick="closeAllSptActionMenus();">
                                                            <span class="spt-item-icon-box" style="background: rgba(245, 158, 11, 0.16); color: #FCD34D;">
                                                                <i class="ri-shield-check-line"></i>
                                                            </span>
                                                            <span>Tinjau Request</span>
                                                        </a>
                                                        <form action="{{ route('spt-masa.unlock', $item->id) }}" method="POST" class="m-0 p-0">
                                                            @csrf
                                                            <button type="submit" class="spt-dropdown-item w-100 text-start" onclick="closeAllSptActionMenus();">
                                                                <span class="spt-item-icon-box" style="background: rgba(168, 85, 247, 0.15); color: #C084FC;">
                                                                    <i class="ri-lock-unlock-line"></i>
                                                                </span>
                                                                <span>Setujui Buka Kunci (ACC)</span>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('spt-masa.lock', $item->id) }}" method="POST" class="m-0 p-0">
                                                            @csrf
                                                            <button type="submit" class="spt-dropdown-item w-100 text-start text-danger" onclick="closeAllSptActionMenus();">
                                                                <span class="spt-item-icon-box" style="background: rgba(239, 68, 68, 0.15); color: #F87171;">
                                                                    <i class="ri-close-line"></i>
                                                                </span>
                                                                <span>Tolak Permintaan</span>
                                                            </button>
                                                        </form>
                                                    @elseif($isUnlocked)
                                                        <form action="{{ route('spt-masa.lock', $item->id) }}" method="POST" class="m-0 p-0">
                                                            @csrf
                                                            <button type="submit" class="spt-dropdown-item w-100 text-start" onclick="closeAllSptActionMenus();">
                                                                <span class="spt-item-icon-box" style="background: rgba(168, 85, 247, 0.15); color: #C084FC;">
                                                                    <i class="ri-lock-line"></i>
                                                                </span>
                                                                <span>Kunci Kembali (Lock)</span>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('spt-masa.unlock', $item->id) }}" method="POST" class="m-0 p-0">
                                                            @csrf
                                                            <button type="submit" class="spt-dropdown-item w-100 text-start" onclick="closeAllSptActionMenus();">
                                                                <span class="spt-item-icon-box" style="background: rgba(168, 85, 247, 0.15); color: #C084FC;">
                                                                    <i class="ri-lock-unlock-line"></i>
                                                                </span>
                                                                <span>Buka Akses Admin (6 Jam)</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                                @if(!$isOwnerSpt || $isDevSpt)
                                                    {{-- ROLE SELAIN PEMILIK / DEVELOPER: REQUEST EDIT (jika terkunci) & REQUEST HAPUS (selalu terpisah) --}}
                                                    @if(!$canManage || $isDevSpt)
                                                        <button type="button" class="spt-dropdown-item w-100 text-start"
                                                                onclick="closeAllSptActionMenus(); requestEditSptWa([{{ $item->id }}], {{ json_encode($item->nomor_spt) }});">
                                                            <span class="spt-item-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #34D399;">
                                                                <i class="ri-whatsapp-line"></i>
                                                            </span>
                                                            <span>Request Edit (WA)</span>
                                                        </button>
                                                    @endif
                                                    <button type="button" class="spt-dropdown-item w-100 text-start text-danger"
                                                            onclick="closeAllSptActionMenus(); requestHapusSptWa([{{ $item->id }}], {{ json_encode($item->nomor_spt) }});">
                                                        <span class="spt-item-icon-box" style="background: rgba(239, 68, 68, 0.15); color: #F87171;">
                                                            <i class="ri-whatsapp-line"></i>
                                                        </span>
                                                        <span>Request Hapus (WA)</span>
                                                    </button>
                                                @endif

                                                {{-- 4. INPUT PEMBAYARAN (Jika Kurang Bayar & Belum Lunas) --}}
                                                @if($kbLb === 'Kurang Bayar' && $item->status !== 'Lunas' && $item->nominal_pajak > 0)
                                                    <button type="button" class="spt-dropdown-item"
                                                            onclick="closeAllSptActionMenus(); openModalBayarSpt({{ json_encode([
                                                                'id' => $item->id,
                                                                'nomor_spt' => $item->nomor_spt,
                                                                'masa_pajak' => $item->masa_pajak_label,
                                                                'jenis_pajak' => $item->jenis_pajak,
                                                                'nominal_pajak' => $item->nominal_pajak,
                                                                'nomor_billing' => $item->nomor_billing,
                                                                'ntpn' => $item->ntpn,
                                                                'keterangan' => $item->keterangan,
                                                            ]) }})">
                                                        <span class="spt-item-icon-box" style="background: rgba(16, 185, 129, 0.15); color: #34D399;">
                                                            <i class="ri-check-double-line"></i>
                                                        </span>
                                                        <span>Input Pembayaran</span>
                                                    </button>
                                                @endif

                                                {{-- 5. EDIT (Jika Can Manage) & HAPUS (Hanya Owner; approval Edit tidak membuka akses Hapus) --}}
                                                @if($canManage || $isOwnerSpt)
                                                    <div class="spt-dropdown-divider"></div>
                                                @endif
                                                @if($canManage)
                                                    <button type="button" class="spt-dropdown-item"
                                                            onclick="closeAllSptActionMenus(); openModalEditSpt({{ json_encode([
                                                                'id' => $item->id,
                                                                'masa_pajak_bulan' => $item->masa_pajak_bulan,
                                                                'masa_pajak_tahun' => $item->masa_pajak_tahun,
                                                                'pembetulan_ke' => $item->pembetulan_ke ?? 0,
                                                                'jenis_pajak' => $item->jenis_pajak,
                                                                'nomor_billing' => $item->nomor_billing,
                                                                'tgl_billing' => optional($item->tgl_billing)->format('Y-m-d'),
                                                                'tgl_jatuh_tempo' => optional($item->tgl_jatuh_tempo)->format('Y-m-d'),
                                                                'tgl_lapor' => optional($item->tgl_lapor)->format('Y-m-d'),
                                                                'dpp' => $item->dpp,
                                                                'tarif_persen' => $item->tarif_persen,
                                                                'nominal_pajak' => $item->nominal_pajak,
                                                                'status_kb_lb' => $item->status_kb_lb,
                                                                'nominal_lebih_bayar' => $item->nominal_lebih_bayar,
                                                                'opsi_lebih_bayar' => $item->opsi_lebih_bayar,
                                                                'tgl_bayar' => optional($item->tgl_bayar)->format('Y-m-d'),
                                                                'ntpn' => $item->ntpn,
                                                                'status' => $item->status,
                                                                'keterangan' => $item->keterangan,
                                                                'rincian' => $rincian,
                                                            ]) }})">
                                                        <span class="spt-item-icon-box" style="background: rgba(148, 163, 184, 0.15); color: #E2E8F0;">
                                                            <i class="ri-edit-line"></i>
                                                        </span>
                                                        <span>Edit SPT</span>
                                                    </button>
                                                @endif
                                                @if($isOwnerSpt)
                                                    <form action="{{ route('spt-masa.destroy', $item->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Yakin ingin menghapus data SPT Masa ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="spt-dropdown-item w-100 text-start text-danger" onclick="closeAllSptActionMenus();">
                                                            <span class="spt-item-icon-box" style="background: rgba(239, 68, 68, 0.15); color: #F87171;">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </span>
                                                            <span>Hapus SPT</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isOwnerSpt ? 12 : 11 }}" class="text-center text-muted py-5">
                                        <i class="ri-inbox-line fs-36 d-block mb-2" style="opacity: 0.5;"></i>
                                        Belum ada data SPT Masa untuk filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- FORM TERSEMBUNYI BULK DELETE & BULK UNLOCK SPT --}}
<form id="formBulkDeleteSpt" action="{{ route('spt-masa.bulk-delete') }}" method="POST" class="d-none">
    @csrf
    <div id="bulkDeleteIdsContainer"></div>
</form>
@if(Auth::check() && Auth::user()->isOwner())
<form id="formBulkUnlockSpt" action="{{ route('spt-masa.bulk-unlock') }}" method="POST" class="d-none">
    @csrf
    <div id="bulkUnlockIdsContainer"></div>
</form>
@endif

{{-- MODAL LIHAT MULTI SPT --}}
<div class="modal fade modal-dark-custom" id="modalBulkViewSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-eye-line text-info fs-20"></i>
                    <div>
                        <h5 class="modal-title mb-0 text-white fw-semibold">Ringkasan Data SPT Masa Terpilih</h5>
                        <small class="text-muted" id="bulkViewSubtitle">0 data dipilih</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. SPT</th>
                                <th>Masa Pajak</th>
                                <th>Jenis Pajak</th>
                                <th class="text-end">DPP</th>
                                <th class="text-end">Nominal Pajak</th>
                                <th>KB / LB</th>
                                <th>Jatuh Tempo / Lapor</th>
                                <th>Status</th>
                                <th class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody id="bulkViewTableBody"></tbody>
                        <tfoot id="bulkViewTableFoot" style="background: #181E26; border-top: 1px solid #282E37;"></tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DAFTAR EDIT MULTI SPT (DENGAN DROPDOWN EDIT PER BARIS) --}}
<div class="modal fade modal-dark-custom" id="modalBulkEditSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-edit-box-line text-warning fs-20"></i>
                    <div>
                        <h5 class="modal-title mb-0 text-white fw-semibold">Edit Data SPT Masa Terpilih</h5>
                        <small class="text-muted" id="bulkEditSubtitle">Klik tombol Edit pada baris yang ingin diubah untuk membuka panel dropdown edit.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. SPT</th>
                                <th>Masa Pajak</th>
                                <th>Jenis Pajak</th>
                                <th class="text-end">DPP</th>
                                <th class="text-end">Nominal Pajak</th>
                                <th>Status</th>
                                <th class="text-center" style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bulkEditListBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ======================================================================= --}}
{{-- MODAL TAMBAH SPT MASA (VERSI RINGKAS & MUDAH)                           --}}
{{-- ======================================================================= --}}
<div class="modal fade modal-dark-custom" id="modalTambahSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 860px;">
        <div class="modal-content">
            <form action="{{ route('spt-masa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="spt-modal-icon-box">
                            <i class="ri-file-list-3-line"></i>
                        </div>
                        <div>
                            <h5 class="spt-modal-title">Input SPT Masa</h5>
                            <p class="spt-modal-subtitle">Catat pelaporan SPT Masa PPN atau PPh bulanan dengan cepat dan praktis.</p>
                        </div>
                    </div>
                    <button type="button" class="spt-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- KOTAK AUTO-FILL DARI FILE PDF CORETAX --}}
                    <div class="spt-pdf-upload-card mb-3" id="dropzone_spt_pdf_add" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(56, 189, 248, 0.08) 100%); border: 1.5px dashed rgba(99, 102, 241, 0.45); border-radius: 10px; padding: 12px 14px; transition: all 0.2s ease;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: rgba(99, 102, 241, 0.2); color: #A5B4FC; font-size: 20px;">
                                    <i class="ri-file-pdf-2-line"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-white fs-13 d-flex align-items-center gap-1.5">
                                        <span>Import Otomatis dari PDF CoreTax DJP</span>
                                        <span class="badge" style="background: #10B981; color: #FFFFFF; font-size: 10px; font-weight: 600; padding: 2px 6px;">AUTO-DETECT</span>
                                    </div>
                                    <div class="text-muted fs-11 mt-0.5" id="add_pdf_autofill_status">
                                        Upload file PDF CoreTax DJP (SPT Masa PPN, Bukti Potong/BPPU PPh 23/21/4(2), SPT PPh, atau Billing/BPN) — kolom form akan terisi otomatis.
                                    </div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <label for="add_spt_pdf_autofill_input" class="btn btn-sm px-3 py-1.5 fs-12 fw-semibold mb-0" style="background: #6366F1; color: #FFFFFF; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 6px rgba(99, 102, 241, 0.4);">
                                    <i class="ri-upload-cloud-line fs-14"></i> <span>Pilih File PDF</span>
                                </label>
                                <input type="file" id="add_spt_pdf_autofill_input" accept=".pdf,application/pdf" class="d-none" onchange="handleCoreTaxPdfUpload(this, 'add')">
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 1: PERIODE & JENIS PAJAK --}}
                    <div class="spt-section-divider">
                        <span class="spt-section-divider__text">1. PERIODE &amp; JENIS SPT MASA</span>
                        <span class="spt-section-divider__line"></span>
                        <button type="button" class="btn-autofill-spt" id="btn_autofill_add" onclick="tarikDataTransaksi('add')">
                            <i class="ri-magic-line"></i> Isi Otomatis dari Invoice &amp; Pembelian
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="spt-label">Jenis SPT Masa <span class="req">*</span></label>
                            <select name="jenis_pajak" id="add_jenis_pajak" class="form-select" required onchange="handleJenisPajakMode('add')">
                                @foreach($jenisPajakList as $jp)
                                    <option value="{{ $jp }}" {{ ($filterJenis !== 'all' && $filterJenis === $jp) ? 'selected' : '' }}>{{ $jp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="spt-label">Bulan Pajak <span class="req">*</span></label>
                            <select name="masa_pajak_bulan" id="add_masa_pajak_bulan" class="form-select" required onchange="updateDefaultJatuhTempoPpn('add')">
                                @foreach($bulanNames as $mNum => $mName)
                                    <option value="{{ $mNum }}" {{ $mNum == 1 ? 'selected' : '' }}>{{ $mName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="spt-label">Tahun <span class="req">*</span></label>
                            <input type="number" name="masa_pajak_tahun" id="add_masa_pajak_tahun" class="form-control" value="{{ $currentYear }}" min="2020" max="2099" required onchange="updateDefaultJatuhTempoPpn('add')">
                        </div>
                        <div class="col-md-3">
                            <label class="spt-label">Status SPT</label>
                            <select name="pembetulan_ke" id="add_pembetulan_ke" class="form-select">
                                <option value="0">NORMAL</option>
                                <option value="1">Pembetulan Ke-1</option>
                                <option value="2">Pembetulan Ke-2</option>
                                <option value="3">Pembetulan Ke-3</option>
                            </select>
                        </div>
                    </div>

                    {{-- ================================================================= --}}
                    {{-- BLOK SPT MASA PPN (SESUAI LIHAT DETAIL + OPSIONAL RINGKAS)        --}}
                    {{-- ================================================================= --}}
                    <div id="add_ppn_induk_container">
                        <input type="hidden" name="ppn_input_mode" id="add_ppn_input_mode" value="detail">

                        <div class="spt-section-divider">
                            <span class="spt-section-divider__text">2. RINCIAN INDUK SPT MASA PPN</span>
                            <span class="spt-section-divider__line"></span>
                        </div>

                        {{-- MODE DETAIL INDUK (100% SESUAI MODAL LIHAT DETAIL) --}}
                        <div id="add_ppn_detail_wrap">
                            {{-- BAGIAN I: PENYERAHAN --}}
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fs-11 fw-bold text-uppercase" style="color: #818CF8; letter-spacing: 0.5px;">I. PENYERAHAN BARANG DAN JASA (PAJAK KELUARAN)</span>
                            </div>
                            <div class="table-responsive mb-3">
                                <table class="spt-induk-input-table">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 240px;">Uraian Penyerahan</th>
                                            <th class="text-end" style="width: 145px;">Harga Jual / DPP (Rp)</th>
                                            <th class="text-end" style="width: 145px;">DPP Nilai Lain (Rp)</th>
                                            <th class="text-end" style="width: 145px;">PPN (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>I.A.2 Dipungut Sendiri DPP Nilai Lain (Kode 04 &amp; 05)</td>
                                            <td><input type="text" name="ia2_harga_jual" id="add_ia2_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia2_dpp" id="add_ia2_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia2_ppn" id="add_ia2_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.A.4 Dipungut Sendiri Lainnya (Kode 01, 09 &amp; 10)</td>
                                            <td><input type="text" name="ia4_harga_jual" id="add_ia4_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia4_dpp" id="add_ia4_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia4_ppn" id="add_ia4_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.A.6 Dipungut oleh Pemungut PPN (Kode 02 &amp; 03)</td>
                                            <td><input type="text" name="ia6_harga_jual" id="add_ia6_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia6_dpp" id="add_ia6_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="ia6_ppn" id="add_ia6_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.B Penyerahan Tidak Terutang PPN</td>
                                            <td><input type="text" name="ib_tidak_terutang" id="add_ib_tidak_terutang" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                        </tr>
                                        <tr class="spt-total-row">
                                            <td class="fw-bold text-white">I.C Jumlah Seluruh Penyerahan (I.A + I.B)</td>
                                            <td class="text-end fw-bold text-white num-tabular" id="add_sum_ic_total">0</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end fw-bold text-info num-tabular" id="add_sum_ia_ppn">0</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- BAGIAN II: PEROLEHAN --}}
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fs-11 fw-bold text-uppercase" style="color: #818CF8; letter-spacing: 0.5px;">II. PEROLEHAN BARANG DAN JASA (PAJAK MASUKAN)</span>
                            </div>
                            <div class="table-responsive mb-3">
                                <table class="spt-induk-input-table">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 240px;">Uraian Perolehan</th>
                                            <th class="text-end" style="width: 145px;">Harga Perolehan (Rp)</th>
                                            <th class="text-end" style="width: 145px;">DPP Nilai Lain (Rp)</th>
                                            <th class="text-end" style="width: 145px;">PPN Masukan (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>II.B Perolehan Dalam Negeri DPP Nilai Lain Dapat Dikreditkan (Kode 04 &amp; 05)</td>
                                            <td><input type="text" name="iib_harga" id="add_iib_harga" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="iib_dpp" id="add_iib_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="iib_ppn" id="add_iib_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.C Perolehan Dalam Negeri Selain DPP Nilai Lain (Kode 01, 09 &amp; 10)</td>
                                            <td><input type="text" name="iic_harga" id="add_iic_harga" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="iic_dpp" id="add_iic_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td><input type="text" name="iic_ppn" id="add_iic_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.E Kompensasi Kelebihan Pajak Masukan Masa Sebelumnya</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                            <td><input type="text" name="iie_kompensasi" id="add_iie_kompensasi" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.H / II.I Perolehan Tidak Dikreditkan / Tidak Terutang PPN</td>
                                            <td><input type="text" name="iih_non_kredit" id="add_iih_non_kredit" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')"></td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                        </tr>
                                        <tr class="spt-total-row">
                                            <td class="fw-bold text-white">II.G / II.J Jumlah Perolehan &amp; Pajak Masukan Dapat Diperhitungkan</td>
                                            <td class="text-end fw-bold text-white num-tabular" id="add_sum_iij_total">0</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end fw-bold num-tabular" style="color: #A5B4FC;" id="add_sum_iig_ppn">0</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- BAGIAN III.B INPUT PPN DISETOR DIMUKA --}}
                            <div class="row g-2 align-items-center mb-3 px-2 py-2 rounded" style="background: #111622; border: 1px solid #232A35;">
                                <div class="col-md-8">
                                    <span class="fs-12 text-muted">III.B. PPN disetor dimuka dalam Masa Pajak yang sama <span class="opacity-75">(jika ada)</span></span>
                                </div>
                                <div class="col-md-4">
                                    <div class="spt-input-group">
                                        <span class="spt-addon" style="padding: 4px 8px; font-size: 11px;">Rp</span>
                                        <input type="text" name="iiib_disetor_dimuka" id="add_iiib_disetor_dimuka" class="form-control num-tabular text-end py-1 fs-12" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('add')">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOTAK HASIL OTOMATIS (BAGIAN III) --}}
                        <div class="spt-iii-box">
                            <div class="spt-iii-row mb-1">
                                <span class="text-muted fs-12">III.A. Pajak Keluaran yang harus dipungut sendiri (I.A.2 + I.A.4)</span>
                                <span class="fw-semibold text-white num-tabular fs-13" id="add_sum_iiia">Rp 0</span>
                            </div>
                            <div class="spt-iii-row mb-2">
                                <span class="text-muted fs-12">III.C. Pajak Masukan yang dapat diperhitungkan (II.G)</span>
                                <span class="fw-semibold num-tabular fs-13" style="color: #A5B4FC;" id="add_sum_iiic">Rp 0</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2" style="border-top: 1px solid #232A35;">
                                <div>
                                    <span class="fw-bold text-white d-block fs-13">III.E. Hasil Perhitungan SPT PPN (III.A &minus; III.B &minus; III.C)</span>
                                    <small id="add_label_status_kblb" class="fw-semibold" style="color: #94A3B8;">SPT NIHIL (Tidak ada pajak kurang/lebih bayar)</small>
                                </div>
                                <span class="fw-bold fs-20 num-tabular" id="add_label_iiie" style="color: #F8FAFC;">Rp 0</span>
                            </div>

                            {{-- Muncul otomatis jika Lebih Bayar --}}
                            <div id="add_iiih_box" class="mt-3 pt-2" style="border-top: 1px dashed #293659; display: none;">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-5">
                                        <span class="fs-12 fw-semibold text-white">Kelebihan PPN diminta untuk:</span>
                                    </div>
                                    <div class="col-md-7">
                                        <select name="opsi_lebih_bayar" id="add_opsi_lebih_bayar" class="form-select">
                                            <option value="Dikompensasikan" selected>Dikompensasikan ke Masa Pajak berikutnya</option>
                                            <option value="Restitusi Pemeriksaan">Restitusi (Pengembalian Pajak)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ================================================================= --}}
                    {{-- BLOK KHUSUS PPh MASA (DPP x TARIF SEDERHANA)                      --}}
                    {{-- ================================================================= --}}
                    <div id="add_pph_simple_container" style="display: none;">
                        <div class="spt-section-divider">
                            <span class="spt-section-divider__text">2. PERHITUNGAN PAJAK (PPh)</span>
                            <span class="spt-section-divider__line"></span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4" id="add_dpp_group">
                                <label class="spt-label">Dasar Pengenaan Pajak (DPP)</label>
                                <div class="spt-input-group">
                                    <span class="spt-addon">Rp</span>
                                    <input type="text" name="dpp" id="add_dpp" class="form-control" placeholder="0" oninput="formatRibuanInput(this); hitungNominalPajakSimple('add')">
                                </div>
                            </div>
                            <div class="col-md-4" id="add_tarif_group">
                                <label class="spt-label">Tarif Pajak</label>
                                <div class="spt-input-group">
                                    <input type="number" name="tarif_persen" id="add_tarif" class="form-control" step="0.01" min="0" max="100" placeholder="0" oninput="hitungNominalPajakSimple('add')">
                                    <span class="spt-addon">%</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="spt-label">Nominal Pajak Harus Dibayar <span class="req">*</span></label>
                                <div class="spt-input-group spt-input-group--highlight">
                                    <span class="spt-addon">Rp</span>
                                    <input type="text" name="nominal_pajak" id="add_nominal_pajak" class="form-control fw-bold text-white" value="0" oninput="formatRibuanInput(this)">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 3: DOKUMEN & STATUS --}}
                    <div class="spt-section-divider">
                        <span class="spt-section-divider__text">3. DOKUMEN SPT &amp; KETERANGAN</span>
                        <span class="spt-section-divider__line"></span>
                    </div>
                    <div class="row g-3 align-items-start">
                        <div class="col-md-4">
                            <label class="spt-label">Batas Jatuh Tempo <span class="req">*</span></label>
                            <input type="date" name="tgl_jatuh_tempo" id="add_tgl_jatuh_tempo" class="form-control" value="{{ date('Y-02-28') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="spt-label">Tanggal Lapor SPT</label>
                            <input type="date" name="tgl_lapor" id="add_tgl_lapor" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4 add-kurang-bayar-field">
                            <label class="spt-label">Kode Billing (Opsional)</label>
                            <input type="text" name="nomor_billing" id="add_nomor_billing" class="form-control" placeholder="012345678901234">
                        </div>

                        <div class="col-md-6 add-kurang-bayar-field">
                            <label class="spt-label">Status Pembayaran Pajak</label>
                            <input type="hidden" name="status" id="add_status" value="Belum Dibayar">
                            <div class="spt-segmented" role="group">
                                <button type="button" class="spt-segmented__btn is-active" data-status-btn="Belum Dibayar" onclick="setAddPaymentStatus('Belum Dibayar')">
                                    Belum Dibayar
                                </button>
                                <button type="button" class="spt-segmented__btn" data-status-btn="Lunas" onclick="setAddPaymentStatus('Lunas')">
                                    Sudah Dibayar
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="spt-label">Upload File PDF SPT Masa / Bukti Lapor</label>
                            <label class="spt-dropzone" id="add_dropzone" for="add_bukti_bayar">
                                <i class="ri-upload-2-line spt-dropzone__icon"></i>
                                <div class="overflow-hidden">
                                    <div class="spt-dropzone__title text-truncate" id="add_bukti_title">Pilih file PDF SPT atau seret ke sini</div>
                                    <div class="spt-dropzone__sub" id="add_bukti_sub">PDF, JPG, atau PNG (Maks. 10 MB)</div>
                                </div>
                                <input type="file" name="bukti_bayar" id="add_bukti_bayar" class="d-none" accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="handleSptFileSelect(this, 'add_bukti_title', 'add_bukti_sub')">
                            </label>
                        </div>

                        <div class="col-md-6 add-payment-field" style="display: none;">
                            <label class="spt-label">Tanggal Bayar</label>
                            <input type="date" name="tgl_bayar" id="add_tgl_bayar" class="form-control">
                        </div>
                        <div class="col-md-6 add-payment-field" style="display: none;">
                            <label class="spt-label">NTPN (Opsional)</label>
                            <input type="text" name="ntpn" id="add_ntpn" class="form-control" placeholder="Nomor Transaksi Penerimaan Negara">
                        </div>

                        <div class="col-12">
                            <label class="spt-label">Catatan (Opsional)</label>
                            <input type="text" name="keterangan" id="add_keterangan" class="form-control" placeholder="Catatan masa pajak atau keterangan tambahan...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="spt-required-note"><span class="text-danger">*</span> Wajib diisi</div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-spt-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-spt-submit"><i class="ri-save-3-line fs-16"></i>Simpan SPT Masa</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ======================================================================= --}}
{{-- MODAL DETAIL RINGKASAN INDUK SPT MASA PPN (SEPERTI CETAKAN PDF DJP)     --}}
{{-- ======================================================================= --}}
<div class="modal fade modal-dark-custom" id="modalDetailIndukSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 820px;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="spt-modal-icon-box">
                        <i class="ri-file-search-line"></i>
                    </div>
                    <div>
                        <h5 class="spt-modal-title" id="detail_spt_title">SURAT PEMBERITAHUAN MASA PPN (INDUK)</h5>
                        <p class="spt-modal-subtitle" id="detail_spt_subtitle">PT TOTAL KARYA BERKAH &bull; NPWP: 0407052034124000</p>
                    </div>
                </div>
                <button type="button" class="spt-btn-close" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="spt-section-divider">
                    <span class="spt-section-divider__text">I. PENYERAHAN BARANG DAN JASA (PAJAK KELUARAN)</span>
                    <span class="spt-section-divider__line"></span>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-custom">
                        <thead>
                            <tr>
                                <th>Uraian Penyerahan</th>
                                <th class="text-end">Harga Jual / DPP (Rp)</th>
                                <th class="text-end">DPP Nilai Lain (Rp)</th>
                                <th class="text-end">PPN (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>I.A.2 Dipungut Sendiri DPP Nilai Lain (Kode 04 &amp; 05)</td>
                                <td class="text-end num-tabular" id="det_ia2_harga">0</td>
                                <td class="text-end num-tabular" id="det_ia2_dpp">0</td>
                                <td class="text-end num-tabular" id="det_ia2_ppn">0</td>
                            </tr>
                            <tr>
                                <td>I.A.4 Dipungut Sendiri Lainnya (Kode 01, 09 &amp; 10)</td>
                                <td class="text-end num-tabular" id="det_ia4_harga">0</td>
                                <td class="text-end num-tabular" id="det_ia4_dpp">0</td>
                                <td class="text-end num-tabular" id="det_ia4_ppn">0</td>
                            </tr>
                            <tr>
                                <td>I.A.6 Dipungut oleh Pemungut PPN (Kode 02 &amp; 03)</td>
                                <td class="text-end num-tabular" id="det_ia6_harga">0</td>
                                <td class="text-end num-tabular" id="det_ia6_dpp">0</td>
                                <td class="text-end num-tabular" id="det_ia6_ppn">0</td>
                            </tr>
                            <tr>
                                <td>I.B Penyerahan Tidak Terutang PPN</td>
                                <td class="text-end num-tabular" id="det_ib_harga">0</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                            </tr>
                            <tr style="background: #181E26;">
                                <td class="fw-bold text-white">I.C Jumlah Seluruh Penyerahan (I.A + I.B)</td>
                                <td class="text-end fw-bold text-white num-tabular" id="det_ic_total">0</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end fw-bold text-info num-tabular" id="det_ia_ppn_total">0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="spt-section-divider">
                    <span class="spt-section-divider__text">II. PEROLEHAN BARANG DAN JASA (PAJAK MASUKAN)</span>
                    <span class="spt-section-divider__line"></span>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-custom">
                        <thead>
                            <tr>
                                <th>Uraian Perolehan</th>
                                <th class="text-end">Harga Perolehan (Rp)</th>
                                <th class="text-end">DPP Nilai Lain (Rp)</th>
                                <th class="text-end">PPN Masukan (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>II.B Perolehan Dalam Negeri DPP Nilai Lain Dapat Dikreditkan (Kode 04 &amp; 05)</td>
                                <td class="text-end num-tabular" id="det_iib_harga">0</td>
                                <td class="text-end num-tabular" id="det_iib_dpp">0</td>
                                <td class="text-end num-tabular" id="det_iib_ppn">0</td>
                            </tr>
                            <tr>
                                <td>II.C Perolehan Dalam Negeri Selain DPP Nilai Lain (Kode 01, 09 &amp; 10)</td>
                                <td class="text-end num-tabular" id="det_iic_harga">0</td>
                                <td class="text-end num-tabular" id="det_iic_dpp">0</td>
                                <td class="text-end num-tabular" id="det_iic_ppn">0</td>
                            </tr>
                            <tr>
                                <td>II.E Kompensasi Kelebihan Pajak Masukan Masa Sebelumnya</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end num-tabular" id="det_iie_ppn">0</td>
                            </tr>
                            <tr>
                                <td>II.H / II.I Perolehan Tidak Dikreditkan / Tidak Terutang PPN</td>
                                <td class="text-end num-tabular" id="det_iih_harga">0</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                            </tr>
                            <tr style="background: #181E26;">
                                <td class="fw-bold text-white">II.G / II.J Jumlah Perolehan &amp; Pajak Masukan Dapat Diperhitungkan</td>
                                <td class="text-end fw-bold text-white num-tabular" id="det_iij_total">0</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end fw-bold num-tabular" style="color: #A5B4FC;" id="det_iig_ppn_total">0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="spt-section-divider">
                    <span class="spt-section-divider__text">III. PENGHITUNGAN PPN KURANG BAYAR / LEBIH BAYAR</span>
                    <span class="spt-section-divider__line"></span>
                </div>
                <div class="spt-iii-box">
                    <div class="spt-iii-row">
                        <span class="text-muted">III.A. Pajak Keluaran yang harus dipungut sendiri (I.A.2 + I.A.4)</span>
                        <span class="fw-bold text-white num-tabular" id="det_iiia">Rp 0</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">III.B. PPN disetor dimuka dalam Masa Pajak yang sama</span>
                        <span class="fw-bold text-white num-tabular" id="det_iiib">Rp 0</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">III.C. Pajak Masukan yang dapat diperhitungkan (II.G)</span>
                        <span class="fw-bold num-tabular" style="color: #A5B4FC;" id="det_iiic">Rp 0</span>
                    </div>
                    <div class="spt-iii-row pt-2 mt-1" style="border-top: 1px solid #2D3B5E;">
                        <span class="fw-bold text-white" id="det_iiie_label">III.E. PPN Kurang atau (Lebih) Bayar</span>
                        <span class="fw-bold fs-16 num-tabular" id="det_iiie_val">Rp 0</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn-spt-cancel" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ======================================================================= --}}
{{-- MODAL DETAIL RINGKASAN SPT MASA PPh / BUKTI POTONG (SERAGAM DENGAN PPN) --}}
{{-- ======================================================================= --}}
<div class="modal fade modal-dark-custom" id="modalDetailPphSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 720px;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="spt-modal-icon-box">
                        <i class="ri-file-search-line"></i>
                    </div>
                    <div>
                        <h5 class="spt-modal-title" id="det_pph_title">DETAIL SPT MASA PPh</h5>
                        <p class="spt-modal-subtitle" id="det_pph_subtitle">-</p>
                    </div>
                </div>
                <button type="button" class="spt-btn-close" data-bs-dismiss="modal">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="spt-section-divider">
                    <span class="spt-section-divider__text">I. RINCIAN PERHITUNGAN PPh</span>
                    <span class="spt-section-divider__line"></span>
                </div>
                <div class="spt-iii-box mb-3">
                    <div class="spt-iii-row">
                        <span class="text-muted">Jenis Pajak</span>
                        <span class="fw-bold text-white" id="det_pph_jenis">-</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Dasar Pengenaan Pajak (DPP)</span>
                        <span class="fw-bold text-white num-tabular" id="det_pph_dpp">Rp 0</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Tarif Pajak</span>
                        <span class="fw-bold text-info num-tabular" id="det_pph_tarif">0%</span>
                    </div>
                    <div class="spt-iii-row pt-2 mt-1" style="border-top: 1px solid #2D3B5E;">
                        <span class="fw-bold text-white" id="det_pph_status_lbl">Nominal PPh Dipotong / Terutang</span>
                        <span class="fw-bold fs-16 num-tabular" style="color: #A5B4FC;" id="det_pph_nominal">Rp 0</span>
                    </div>
                </div>

                <div class="spt-section-divider">
                    <span class="spt-section-divider__text">II. INFORMASI PELAPORAN &amp; DOKUMEN</span>
                    <span class="spt-section-divider__line"></span>
                </div>
                <div class="spt-iii-box">
                    <div class="spt-iii-row">
                        <span class="text-muted">Status</span>
                        <span class="fw-bold text-white" id="det_pph_status">-</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Tanggal Jatuh Tempo</span>
                        <span class="text-white" id="det_pph_jto">-</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Tanggal Lapor</span>
                        <span style="color: #38BDF8;" id="det_pph_lapor">-</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Tanggal Bayar / Setor</span>
                        <span style="color: #34D399;" id="det_pph_bayar">-</span>
                    </div>
                    <div class="spt-iii-row">
                        <span class="text-muted">Kode Billing / NTPN</span>
                        <span class="text-white num-tabular" id="det_pph_billing">-</span>
                    </div>
                    <div class="spt-iii-row pt-2 mt-1" style="border-top: 1px solid #2D3B5E;">
                        <span class="text-muted">Catatan / Rincian BPPU</span>
                        <span class="text-white text-end" style="max-width: 65%;" id="det_pph_ket">-</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn-spt-cancel" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PELUNASAN / BAYAR SPT MASA --}}
<div class="modal fade modal-dark-custom" id="modalBayarSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formBayarSpt" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-white fw-semibold"><i class="ri-checkbox-circle-line me-1 text-success"></i>Konfirmasi Pembayaran SPT Masa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 mb-3 rounded" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25);">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted fs-12">Nomor SPT / Masa:</span>
                            <span class="text-white fw-semibold fs-13" id="bayar_info_masa">-</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted fs-12">Jenis Pajak:</span>
                            <span class="text-white fw-semibold fs-13" id="bayar_info_jenis">-</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fs-12">Nominal Dibayarkan:</span>
                            <span class="fw-bold fs-15" style="color: #34D399;" id="bayar_info_nominal">Rp 0</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fs-13 text-white">Tanggal Pembayaran <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_bayar" id="bayar_tgl_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 text-white">Nomor / Kode Billing</label>
                        <input type="text" name="nomor_billing" id="bayar_nomor_billing" class="form-control" placeholder="Kode Billing">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 text-white">NTPN (Nomor Transaksi Penerimaan Negara)</label>
                        <input type="text" name="ntpn" id="bayar_ntpn" class="form-control" placeholder="Contoh: 1A2B3C4D5E6F7G8H">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fs-13 text-white">Unggah Bukti Pembayaran (BPN / Bukti Setor)</label>
                        <input type="file" name="bukti_bayar" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp">
                        <small class="text-muted fs-11">Format PDF, JPG, PNG maks. 10 MB</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fs-13 text-white">Catatan Pembayaran</label>
                        <input type="text" name="keterangan" id="bayar_keterangan" class="form-control" placeholder="Keterangan pelunasan...">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-semibold"><i class="ri-check-double-line me-1"></i>Simpan &amp; Tandai Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ======================================================================= --}}
{{-- MODAL EDIT SPT MASA (VERSI RINGKAS & MUDAH)                             --}}
{{-- ======================================================================= --}}
<div class="modal fade modal-dark-custom" id="modalEditSpt" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width: 860px;">
        <div class="modal-content">
            <form id="formEditSpt" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="spt-modal-icon-box">
                            <i class="ri-edit-line"></i>
                        </div>
                        <div>
                            <h5 class="spt-modal-title">Edit Data SPT Masa</h5>
                            <p class="spt-modal-subtitle">Perbarui rincian SPT Masa PPN atau PPh bulanan.</p>
                        </div>
                    </div>
                    <button type="button" class="spt-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ri-close-line"></i>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- KOTAK AUTO-FILL DARI FILE PDF CORETAX --}}
                    <div class="spt-pdf-upload-card mb-3" id="dropzone_spt_pdf_edit" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(56, 189, 248, 0.08) 100%); border: 1.5px dashed rgba(99, 102, 241, 0.45); border-radius: 10px; padding: 12px 14px; transition: all 0.2s ease;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: rgba(99, 102, 241, 0.2); color: #A5B4FC; font-size: 20px;">
                                    <i class="ri-file-pdf-2-line"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-white fs-13 d-flex align-items-center gap-1.5">
                                        <span>Update Otomatis dari PDF CoreTax DJP</span>
                                        <span class="badge" style="background: #10B981; color: #FFFFFF; font-size: 10px; font-weight: 600; padding: 2px 6px;">AUTO-DETECT</span>
                                    </div>
                                    <div class="text-muted fs-11 mt-0.5" id="edit_pdf_autofill_status">
                                        Upload file PDF CoreTax DJP (SPT Masa PPN, Bukti Potong/BPPU PPh 23/21/4(2), SPT PPh, atau Billing/BPN) untuk memperbarui isian otomatis.
                                    </div>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <label for="edit_spt_pdf_autofill_input" class="btn btn-sm px-3 py-1.5 fs-12 fw-semibold mb-0" style="background: #6366F1; color: #FFFFFF; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 6px rgba(99, 102, 241, 0.4);">
                                    <i class="ri-upload-cloud-line fs-14"></i> <span>Pilih File PDF</span>
                                </label>
                                <input type="file" id="edit_spt_pdf_autofill_input" accept=".pdf,application/pdf" class="d-none" onchange="handleCoreTaxPdfUpload(this, 'edit')">
                            </div>
                        </div>
                    </div>

                    <div class="spt-section-divider">
                        <span class="spt-section-divider__text">1. PERIODE &amp; JENIS SPT MASA</span>
                        <span class="spt-section-divider__line"></span>
                        <button type="button" class="btn-autofill-spt" id="btn_autofill_edit" onclick="tarikDataTransaksi('edit')">
                            <i class="ri-magic-line"></i> Isi Otomatis dari Invoice &amp; Pembelian
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="spt-label">Jenis SPT Masa <span class="req">*</span></label>
                            <select name="jenis_pajak" id="edit_jenis_pajak" class="form-select" required onchange="handleJenisPajakMode('edit')">
                                @foreach($jenisPajakList as $jp)
                                    <option value="{{ $jp }}">{{ $jp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="spt-label">Bulan Pajak <span class="req">*</span></label>
                            <select name="masa_pajak_bulan" id="edit_masa_pajak_bulan" class="form-select" required>
                                @foreach($bulanNames as $mNum => $mName)
                                    <option value="{{ $mNum }}">{{ $mName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="spt-label">Tahun <span class="req">*</span></label>
                            <input type="number" name="masa_pajak_tahun" id="edit_masa_pajak_tahun" class="form-control" min="2020" max="2099" required>
                        </div>
                        <div class="col-md-3">
                            <label class="spt-label">Status SPT</label>
                            <select name="pembetulan_ke" id="edit_pembetulan_ke" class="form-select">
                                <option value="0">NORMAL</option>
                                <option value="1">Pembetulan Ke-1</option>
                                <option value="2">Pembetulan Ke-2</option>
                                <option value="3">Pembetulan Ke-3</option>
                            </select>
                        </div>
                    </div>

                    {{-- BLOK SPT MASA PPN EDIT (SESUAI LIHAT DETAIL) --}}
                    <div id="edit_ppn_induk_container">
                        <input type="hidden" name="ppn_input_mode" id="edit_ppn_input_mode" value="detail">

                        <div class="spt-section-divider">
                            <span class="spt-section-divider__text">2. RINCIAN INDUK SPT MASA PPN</span>
                            <span class="spt-section-divider__line"></span>
                        </div>

                        {{-- MODE DETAIL INDUK (100% SESUAI MODAL LIHAT DETAIL) --}}
                        <div id="edit_ppn_detail_wrap">
                            {{-- BAGIAN I: PENYERAHAN --}}
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fs-11 fw-bold text-uppercase" style="color: #818CF8; letter-spacing: 0.5px;">I. PENYERAHAN BARANG DAN JASA (PAJAK KELUARAN)</span>
                            </div>
                            <div class="table-responsive mb-3">
                                <table class="spt-induk-input-table">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 240px;">Uraian Penyerahan</th>
                                            <th class="text-end" style="width: 145px;">Harga Jual / DPP (Rp)</th>
                                            <th class="text-end" style="width: 145px;">DPP Nilai Lain (Rp)</th>
                                            <th class="text-end" style="width: 145px;">PPN (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>I.A.2 Dipungut Sendiri DPP Nilai Lain (Kode 04 &amp; 05)</td>
                                            <td><input type="text" name="ia2_harga_jual" id="edit_ia2_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia2_dpp" id="edit_ia2_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia2_ppn" id="edit_ia2_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.A.4 Dipungut Sendiri Lainnya (Kode 01, 09 &amp; 10)</td>
                                            <td><input type="text" name="ia4_harga_jual" id="edit_ia4_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia4_dpp" id="edit_ia4_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia4_ppn" id="edit_ia4_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.A.6 Dipungut oleh Pemungut PPN (Kode 02 &amp; 03)</td>
                                            <td><input type="text" name="ia6_harga_jual" id="edit_ia6_harga_jual" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia6_dpp" id="edit_ia6_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="ia6_ppn" id="edit_ia6_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>I.B Penyerahan Tidak Terutang PPN</td>
                                            <td><input type="text" name="ib_tidak_terutang" id="edit_ib_tidak_terutang" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                        </tr>
                                        <tr class="spt-total-row">
                                            <td class="fw-bold text-white">I.C Jumlah Seluruh Penyerahan (I.A + I.B)</td>
                                            <td class="text-end fw-bold text-white num-tabular" id="edit_sum_ic_total">0</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end fw-bold text-info num-tabular" id="edit_sum_ia_ppn">0</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- BAGIAN II: PEROLEHAN --}}
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="fs-11 fw-bold text-uppercase" style="color: #818CF8; letter-spacing: 0.5px;">II. PEROLEHAN BARANG DAN JASA (PAJAK MASUKAN)</span>
                            </div>
                            <div class="table-responsive mb-3">
                                <table class="spt-induk-input-table">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 240px;">Uraian Perolehan</th>
                                            <th class="text-end" style="width: 145px;">Harga Perolehan (Rp)</th>
                                            <th class="text-end" style="width: 145px;">DPP Nilai Lain (Rp)</th>
                                            <th class="text-end" style="width: 145px;">PPN Masukan (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>II.B Perolehan Dalam Negeri DPP Nilai Lain Dapat Dikreditkan (Kode 04 &amp; 05)</td>
                                            <td><input type="text" name="iib_harga" id="edit_iib_harga" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="iib_dpp" id="edit_iib_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="iib_ppn" id="edit_iib_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.C Perolehan Dalam Negeri Selain DPP Nilai Lain (Kode 01, 09 &amp; 10)</td>
                                            <td><input type="text" name="iic_harga" id="edit_iic_harga" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="iic_dpp" id="edit_iic_dpp" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td><input type="text" name="iic_ppn" id="edit_iic_ppn" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.E Kompensasi Kelebihan Pajak Masukan Masa Sebelumnya</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                            <td><input type="text" name="iie_kompensasi" id="edit_iie_kompensasi" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                        </tr>
                                        <tr>
                                            <td>II.H / II.I Perolehan Tidak Dikreditkan / Tidak Terutang PPN</td>
                                            <td><input type="text" name="iih_non_kredit" id="edit_iih_non_kredit" class="spt-cell-input" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')"></td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end text-muted">-</td>
                                        </tr>
                                        <tr class="spt-total-row">
                                            <td class="fw-bold text-white">II.G / II.J Jumlah Perolehan &amp; Pajak Masukan Dapat Diperhitungkan</td>
                                            <td class="text-end fw-bold text-white num-tabular" id="edit_sum_iij_total">0</td>
                                            <td class="text-end text-muted">-</td>
                                            <td class="text-end fw-bold num-tabular" style="color: #A5B4FC;" id="edit_sum_iig_ppn">0</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- BAGIAN III.B INPUT PPN DISETOR DIMUKA --}}
                            <div class="row g-2 align-items-center mb-3 px-2 py-2 rounded" style="background: #111622; border: 1px solid #232A35;">
                                <div class="col-md-8">
                                    <span class="fs-12 text-muted">III.B. PPN disetor dimuka dalam Masa Pajak yang sama <span class="opacity-75">(jika ada)</span></span>
                                </div>
                                <div class="col-md-4">
                                    <div class="spt-input-group">
                                        <span class="spt-addon" style="padding: 4px 8px; font-size: 11px;">Rp</span>
                                        <input type="text" name="iiib_disetor_dimuka" id="edit_iiib_disetor_dimuka" class="form-control num-tabular text-end py-1 fs-12" placeholder="0" oninput="formatRibuanInput(this); hitungIndukPpn('edit')">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="spt-iii-box">
                            <div class="spt-iii-row mb-1">
                                <span class="text-muted fs-12">III.A. Pajak Keluaran yang harus dipungut sendiri (I.A.2 + I.A.4)</span>
                                <span class="fw-semibold text-white num-tabular fs-13" id="edit_sum_iiia">Rp 0</span>
                            </div>
                            <div class="spt-iii-row mb-2">
                                <span class="text-muted fs-12">III.C. Pajak Masukan yang dapat diperhitungkan (II.G)</span>
                                <span class="fw-semibold num-tabular fs-13" style="color: #A5B4FC;" id="edit_sum_iiic">Rp 0</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2" style="border-top: 1px solid #232A35;">
                                <div>
                                    <span class="fw-bold text-white d-block fs-13">III.E. Hasil Perhitungan SPT PPN (III.A &minus; III.B &minus; III.C)</span>
                                    <small id="edit_label_status_kblb" class="fw-semibold" style="color: #94A3B8;">SPT NIHIL</small>
                                </div>
                                <span class="fw-bold fs-20 num-tabular" id="edit_label_iiie" style="color: #F8FAFC;">Rp 0</span>
                            </div>

                            <div id="edit_iiih_box" class="mt-3 pt-2" style="border-top: 1px dashed #293659; display: none;">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-5">
                                        <span class="fs-12 fw-semibold text-white">Kelebihan PPN diminta untuk:</span>
                                    </div>
                                    <div class="col-md-7">
                                        <select name="opsi_lebih_bayar" id="edit_opsi_lebih_bayar" class="form-select">
                                            <option value="Dikompensasikan">Dikompensasikan ke Masa Pajak berikutnya</option>
                                            <option value="Restitusi Pemeriksaan">Restitusi (Pengembalian Pajak)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BLOK PPh SIMPLE EDIT --}}
                    <div id="edit_pph_simple_container" style="display: none;">
                        <div class="spt-section-divider">
                            <span class="spt-section-divider__text">2. PERHITUNGAN PAJAK (PPh)</span>
                            <span class="spt-section-divider__line"></span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="spt-label">Dasar Pengenaan Pajak (DPP)</label>
                                <div class="spt-input-group">
                                    <span class="spt-addon">Rp</span>
                                    <input type="text" name="dpp" id="edit_dpp" class="form-control" placeholder="0" oninput="formatRibuanInput(this); hitungNominalPajakSimple('edit')">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="spt-label">Tarif Pajak</label>
                                <div class="spt-input-group">
                                    <input type="number" name="tarif_persen" id="edit_tarif" class="form-control" step="0.01" min="0" max="100" placeholder="0" oninput="hitungNominalPajakSimple('edit')">
                                    <span class="spt-addon">%</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="spt-label">Nominal Pajak Harus Dibayar <span class="req">*</span></label>
                                <div class="spt-input-group spt-input-group--highlight">
                                    <span class="spt-addon">Rp</span>
                                    <input type="text" name="nominal_pajak" id="edit_nominal_pajak" class="form-control fw-bold text-white" placeholder="0" oninput="formatRibuanInput(this)">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="spt-section-divider">
                        <span class="spt-section-divider__text">3. DOKUMEN SPT &amp; KETERANGAN</span>
                        <span class="spt-section-divider__line"></span>
                    </div>
                    <div class="row g-3 align-items-start">
                        <div class="col-md-4">
                            <label class="spt-label">Batas Jatuh Tempo <span class="req">*</span></label>
                            <input type="date" name="tgl_jatuh_tempo" id="edit_tgl_jatuh_tempo" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="spt-label">Tanggal Lapor SPT</label>
                            <input type="date" name="tgl_lapor" id="edit_tgl_lapor" class="form-control">
                        </div>
                        <div class="col-md-4 edit-kurang-bayar-field">
                            <label class="spt-label">Kode Billing (Opsional)</label>
                            <input type="text" name="nomor_billing" id="edit_nomor_billing" class="form-control" placeholder="012345678901234">
                        </div>
                        <div class="col-md-6 edit-kurang-bayar-field">
                            <label class="spt-label">Status Pembayaran</label>
                            <select name="status" id="edit_status" class="form-select">
                                <option value="Belum Dibayar">Belum Dibayar</option>
                                <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                                <option value="Lunas">Sudah Dibayar (Lunas)</option>
                                <option value="Terlambat">Terlambat</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="spt-label">Ganti File PDF SPT / Bukti Lapor</label>
                            <label class="spt-dropzone" id="edit_dropzone" for="edit_bukti_bayar">
                                <i class="ri-upload-2-line spt-dropzone__icon"></i>
                                <div class="overflow-hidden">
                                    <div class="spt-dropzone__title text-truncate" id="edit_bukti_title">Pilih file atau seret ke sini</div>
                                    <div class="spt-dropzone__sub" id="edit_bukti_sub">PDF, JPG, atau PNG (Maks. 10 MB)</div>
                                </div>
                                <input type="file" name="bukti_bayar" id="edit_bukti_bayar" class="d-none" accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="handleSptFileSelect(this, 'edit_bukti_title', 'edit_bukti_sub')">
                            </label>
                        </div>
                        <div class="col-md-6 edit-kurang-bayar-field">
                            <label class="spt-label">Tanggal Bayar</label>
                            <input type="date" name="tgl_bayar" id="edit_tgl_bayar" class="form-control">
                        </div>
                        <div class="col-md-6 edit-kurang-bayar-field">
                            <label class="spt-label">NTPN (Opsional)</label>
                            <input type="text" name="ntpn" id="edit_ntpn" class="form-control" placeholder="Nomor Transaksi Penerimaan Negara">
                        </div>
                        <div class="col-12">
                            <label class="spt-label">Catatan (Opsional)</label>
                            <input type="text" name="keterangan" id="edit_keterangan" class="form-control" placeholder="Catatan masa pajak atau keterangan tambahan...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="spt-required-note"><span class="text-danger">*</span> Wajib diisi</div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-spt-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-spt-submit"><i class="ri-save-3-line fs-16"></i>Perbarui Data</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KELOLA MULTI-BUKTI POTONG UNIFIKASI (BPU) PER KODE BILLING --}}
<div class="modal fade modal-spt-custom" id="modalKelolaBpu" tabindex="-1" aria-labelledby="modalKelolaBpuLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content" style="background-color: #161B22; border: 1px solid #282E37; border-radius: 14px; color: #F1F5F9;">
            <div class="modal-header py-3 px-4" style="background-color: #181E26; border-bottom: 1px solid #232A35;">
                <div class="d-flex align-items-center gap-2.5">
                    <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="background: rgba(99, 102, 241, 0.16); color: #A5B4FC; width: 38px; height: 38px; border: 1px solid rgba(99, 102, 241, 0.3);">
                        <i class="ri-file-copy-2-line fs-18"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fs-16 fw-semibold text-white mb-0" id="modalKelolaBpuLabel">
                            Bukti Potong Unifikasi (BPU)
                        </h5>
                        <small class="text-muted fs-12" id="bpu_modal_subtitle">1 Kode Billing dapat memiliki banyak Bukti Potong</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                {{-- Info Ringkas Kode Billing --}}
                <div class="row g-2 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 rounded" style="background: #12161D; border: 1px solid #282E37;">
                            <div class="fs-11 text-muted text-uppercase fw-semibold">Jenis & Masa</div>
                            <div class="fs-13 fw-bold text-white" id="bpu_info_jenis">-</div>
                            <div class="fs-11 text-muted" id="bpu_info_masa">-</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 rounded" style="background: #12161D; border: 1px solid #282E37;">
                            <div class="fs-11 text-muted text-uppercase fw-semibold">Kode Billing</div>
                            <div class="fs-13 fw-bold text-info font-monospace" id="bpu_info_billing">-</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 rounded" style="background: #12161D; border: 1px solid #282E37;">
                            <div class="fs-11 text-muted text-uppercase fw-semibold">Nominal Kode Billing</div>
                            <div class="fs-13 fw-bold text-white" id="bpu_info_nominal">Rp 0</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2.5 rounded" style="background: #12161D; border: 1px solid #282E37;">
                            <div class="fs-11 text-muted text-uppercase fw-semibold">Total BPU Tersimpan</div>
                            <div class="fs-13 fw-bold text-success" id="bpu_info_count">0 BPU</div>
                        </div>
                    </div>
                </div>

                {{-- Form Upload Multi-BPU --}}
                <form id="formUploadBpu" method="POST" enctype="multipart/form-data" class="mb-4 p-3 rounded" style="background: #12161D; border: 1px solid #282E37;">
                    @csrf
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div>
                            <h6 class="text-white fw-semibold fs-13 mb-0"><i class="ri-upload-cloud-2-line text-primary me-1"></i>Tambah / Upload Bukti Potong atau Lampiran Coretax (PDF)</h6>
                            <small class="text-muted fs-11">Mendukung <strong>banyak PDF BPU</strong> (PPh 23) maupun <strong>1 PDF Export Lampiran LIST-IA</strong> Coretax (PPh 21, otomatis baca semua baris karyawan).</small>
                        </div>
                        <label for="bpu_files_input" class="btn btn-sm btn-primary fw-semibold mb-0" style="cursor: pointer;">
                            <i class="ri-folder-open-line me-1"></i>Pilih File BPU (Bisa Banyak)
                        </label>
                        <input type="file" id="bpu_files_input" name="files[]" class="d-none" multiple accept=".pdf,.jpg,.jpeg,.png,.webp" onchange="previewSelectedBpuFiles(this)">
                    </div>

                    <div id="bpu_upload_preview_wrap" class="d-none mt-3">
                        <div id="bpu_parse_status" class="fs-12 text-info mb-2 d-none">
                            <i class="ri-loader-4-line me-1"></i>Membaca isi PDF BPPU secara otomatis (Nomor BPU, Lawan Transaksi, DPP, Nominal PPh)...
                        </div>
                        <div class="table-responsive rounded border" style="border-color: #282E37 !important;">
                            <table class="table table-sm align-middle mb-0" style="color: #CBD5E1; font-size: 12.5px;">
                                <thead style="background: #181E26; font-size: 11px; text-transform: uppercase;">
                                    <tr>
                                        <th style="width: 34px;" class="text-center">#</th>
                                        <th style="width: 145px;">Nomor BPU <span class="text-danger">*</span></th>
                                        <th style="width: 210px;">Lawan Transaksi</th>
                                        <th style="width: 135px;">DPP (Rp)</th>
                                        <th style="width: 130px;">Nominal PPh (Rp)</th>
                                        <th>No. Dokumen / File</th>
                                    </tr>
                                </thead>
                                <tbody id="bpu_upload_preview_body"></tbody>
                                <tfoot style="background: #181E26; border-top: 1px solid #282E37;">
                                    <tr>
                                        <td colspan="3" class="fw-semibold text-white text-end">Total Terbaca dari File:</td>
                                        <td class="fw-bold text-white font-monospace text-end" id="bpu_preview_total_dpp">Rp 0</td>
                                        <td class="fw-bold text-info font-monospace text-end" id="bpu_preview_total_pph">Rp 0</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" name="sync_total_to_spt" id="bpu_sync_total" value="1" checked>
                                <label class="form-check-label fs-12 text-muted" for="bpu_sync_total">
                                    Otomatis perbarui <strong>Total DPP &amp; Nominal PPh</strong> pada baris Kode Billing ini sesuai jumlah seluruh BPU
                                </label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">
                                <i class="ri-save-3-line me-1"></i>Simpan Semua BPU
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Tabel Daftar BPU Tersimpan --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <h6 class="text-white fw-semibold fs-13 mb-0"><i class="ri-list-check-2 text-info me-1"></i>Daftar Bukti Potong (BPU) Tersimpan</h6>
                    <div class="d-flex align-items-center gap-2">
                        <small class="text-muted fs-11" id="bpu_sum_compare"></small>
                        <form id="formSyncBpuTotal" method="POST" class="d-none m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-info py-1 px-2 fs-11 fw-semibold" title="Perbarui DPP Pajak & PPh Dipotong di baris SPT sesuai total semua BPU">
                                <i class="ri-refresh-line me-1"></i>Sinkronkan Total ke Baris SPT
                            </button>
                        </form>
                    </div>
                </div>
                <div class="table-responsive rounded border" style="border-color: #282E37 !important;">
                    <table class="table table-hover align-middle mb-0" style="color: #CBD5E1; font-size: 13px;">
                        <thead style="background: #181E26; font-size: 11px; text-transform: uppercase;">
                            <tr>
                                <th class="text-center" style="width: 45px;">No</th>
                                <th>Nomor Bukti Potong</th>
                                <th>Nama / Lawan Transaksi</th>
                                <th class="text-end">DPP / Bruto</th>
                                <th class="text-end">Nominal PPh</th>
                                <th>Nama File</th>
                                <th class="text-center" style="width: 165px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bpu_saved_tbody">
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada Bukti Potong / Lampiran yang diunggah.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2 px-4" style="background-color: #181E26; border-top: 1px solid #232A35;">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script src="{{ asset('libs/pdfjs/pdf.min.js') }}"></script>
<script>
    const LOCAL_PDFJS_URL = "{{ asset('libs/pdfjs/pdf.min.js') }}";
    const LOCAL_PDFJS_WORKER_URL = "{{ asset('libs/pdfjs/pdf.worker.min.js') }}";
    const CDN_PDFJS_URL = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js";
    const CDN_PDFJS_WORKER_URL = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

    function toProtocolSafeUrl(url) {
        if (!url) return url;
        if (typeof window !== 'undefined' && window.location && window.location.protocol === 'https:' && /^http:\/\//i.test(url)) {
            return url.replace(/^http:\/\//i, 'https://');
        }
        return url;
    }

    if (window.pdfjsLib) {
        pdfjsLib.GlobalWorkerOptions.workerSrc = toProtocolSafeUrl(LOCAL_PDFJS_WORKER_URL);
    }

    let pdfJsFallbackPromise = null;
    function ensurePdfJsLoaded() {
        if (window.pdfjsLib) {
            if (!window.pdfjsLib.GlobalWorkerOptions.workerSrc) {
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = toProtocolSafeUrl(LOCAL_PDFJS_WORKER_URL);
            }
            return Promise.resolve(window.pdfjsLib);
        }
        if (pdfJsFallbackPromise) return pdfJsFallbackPromise;

        pdfJsFallbackPromise = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = CDN_PDFJS_URL;
            script.async = true;
            script.onload = () => {
                if (window.pdfjsLib) {
                    window.pdfjsLib.GlobalWorkerOptions.workerSrc = CDN_PDFJS_WORKER_URL;
                    resolve(window.pdfjsLib);
                } else {
                    reject(new Error('Library PDF.js gagal diinisialisasi.'));
                }
            };
            script.onerror = () => reject(new Error('Gagal memuat library PDF.js lokal maupun CDN.'));
            document.head.appendChild(script);
        });
        return pdfJsFallbackPromise;
    }

    const BULAN_INDONESIA_MAP = {
        'januari': 1, 'februari': 2, 'maret': 3, 'april': 4, 'mei': 5, 'juni': 6,
        'juli': 7, 'agustus': 8, 'september': 9, 'oktober': 10, 'november': 11, 'desember': 12,
        'jan': 1, 'feb': 2, 'mar': 3, 'apr': 4, 'may': 5, 'jun': 6, 'jul': 7, 'aug': 8, 'agu': 8, 'sep': 9, 'okt': 10, 'oct': 10, 'nov': 11, 'des': 12, 'dec': 12
    };

    const BULAN_NAMA_BY_NUM = {
        1: 'Januari', 2: 'Februari', 3: 'Maret', 4: 'April', 5: 'Mei', 6: 'Juni',
        7: 'Juli', 8: 'Agustus', 9: 'September', 10: 'Oktober', 11: 'November', 12: 'Desember'
    };

    function parseIndonesianDateToYmd(str) {
        if (!str) return '';
        const trimmed = str.trim();
        // Format: DD Bulan YYYY (mis. 31 Juli 2026)
        const match = trimmed.match(/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/);
        if (match) {
            const d = String(match[1]).padStart(2, '0');
            const mStr = match[2].toLowerCase();
            const m = BULAN_INDONESIA_MAP[mStr];
            if (m) {
                return `${match[3]}-${String(m).padStart(2, '0')}-${d}`;
            }
        }
        // Format: DD-MM-YYYY atau DD/MM/YYYY
        const dmy = trimmed.match(/(\d{1,2})[-\/](\d{1,2})[-\/](20\d{2})/);
        if (dmy) {
            const d = String(dmy[1]).padStart(2, '0');
            const m = String(dmy[2]).padStart(2, '0');
            return `${dmy[3]}-${m}-${d}`;
        }
        // Format: YYYY-MM-DD
        const ymd = trimmed.match(/(20\d{2})[-\/](\d{1,2})[-\/](\d{1,2})/);
        if (ymd) {
            return `${ymd[1]}-${String(ymd[2]).padStart(2, '0')}-${String(ymd[3]).padStart(2, '0')}`;
        }
        return '';
    }

    function parseIdCurrencyInt(str, allowNegative = false) {
        if (str === null || str === undefined) return 0;
        let s = String(str).trim();
        if (!s) return 0;
        const isNeg = allowNegative && /^-/.test(s);
        // Hilangkan desimal ",00" di akhir (format rupiah Indonesia)
        s = s.replace(/,\d{2}$/, '');
        const digits = s.replace(/[^0-9]/g, '');
        if (!digits) return 0;
        const val = parseInt(digits, 10) || 0;
        return isNeg ? -val : val;
    }

    function parseIdFloat(str) {
        if (str === null || str === undefined) return null;
        const cleaned = String(str).trim().replace('%', '').replace(',', '.').replace(/[^0-9.]/g, '');
        if (!cleaned) return null;
        const num = parseFloat(cleaned);
        return Number.isFinite(num) ? num : null;
    }

    async function parseCoreTaxSptPdf(file) {
        const lib = await ensurePdfJsLoaded();
        const arrayBuffer = await file.arrayBuffer();
        const typedArray = new Uint8Array(arrayBuffer);

        let pdfDoc;
        try {
            pdfDoc = await lib.getDocument({ data: typedArray.slice() }).promise;
        } catch (workerErr) {
            console.warn('PDF.js worker lokal gagal, mencoba fallback tanpa worker:', workerErr);
            pdfDoc = await lib.getDocument({ data: typedArray.slice(), disableWorker: true }).promise;
        }

        let allLines = [];
        for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
            const page = await pdfDoc.getPage(pageNum);
            const textContent = await page.getTextContent();
            const lines = textContent.items.map(item => (item.str || '').trim()).filter(Boolean);
            allLines = allLines.concat(lines);
        }
        const fullText = allLines.join('\n');

        // 0. Deteksi tipe dokumen & jenis pajak dari isi teks PDF
        const isPpnDocument = /SPT\s+MASA\s+PPN|PAJAK\s+PERTAMBAHAN\s+NILAI|Pajak\s+Keluaran\s+yang\s+harus\s+dipungut|Pajak\s+Masukan\s+yang\s+dapat\s+diperhitungkan|NAMA\s+PKP/i.test(fullText);
        const isBppuOrEbupot = /BUKTI\s+PEMOTONGAN|\bBPPU\b|\bBPNR\b|\bBP21\b|\bBPMP\b|\bBPA[12]\b|KODE\s+OBJEK\s+PAJAK/i.test(fullText);
        const isBillingOrBpn = /KODE\s+BILLING|ID\s+BILLING|BUKTI\s+PENERIMAAN\s+NEGARA|\bNTPN\b/i.test(fullText);

        let detectedJenis = null;
        const jenisPphLine = fullText.match(/Jenis\s+PPh\s*:\s*([^\n\r]+)/i);
        if (jenisPphLine) {
            const jp = jenisPphLine[1];
            if (/23\b/i.test(jp)) detectedJenis = 'PPh Pasal 23';
            else if (/22\b/i.test(jp)) detectedJenis = 'PPh Pasal 22';
            else if (/21\b/i.test(jp)) detectedJenis = 'PPh Pasal 21';
            else if (/4\s*ayat\s*\(?2\)?|final/i.test(jp)) detectedJenis = 'PPh Pasal 4 Ayat (2) / Final';
            else if (/25\b/i.test(jp)) detectedJenis = 'PPh Pasal 25';
            else detectedJenis = 'Pajak Lainnya';
        } else if (isPpnDocument) {
            detectedJenis = 'SPT Masa PPN';
        } else if (/\b411124\b/.test(fullText)) {
            detectedJenis = 'PPh Pasal 23';
        } else if (/\b411122\b/.test(fullText)) {
            detectedJenis = 'PPh Pasal 22';
        } else if (/\b411121\b/.test(fullText)) {
            detectedJenis = 'PPh Pasal 21';
        } else if (/\b411128\b/.test(fullText)) {
            detectedJenis = /\b(420|423)\b/.test(fullText) ? 'PPh Final UMKM (0,5%)' : 'PPh Pasal 4 Ayat (2) / Final';
        } else if (/\b411125\b/.test(fullText)) {
            detectedJenis = 'PPh Pasal 25';
        } else if (/\b411211\b/.test(fullText)) {
            detectedJenis = 'SPT Masa PPN';
        } else if (/PPh\s+Final\s+UMKM|0[,\.]5\s*%|PP\s*(?:Nomor\s*)?(?:55|23)/i.test(fullText)) {
            detectedJenis = 'PPh Final UMKM (0,5%)';
        } else if (/PPh\s+(?:Pasal\s+)?23|\bPasal\s+23\b|\b24-\d{3}-\d{2}\b/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 23';
        } else if (/PPh\s+(?:Pasal\s+)?22|\bPasal\s+22\b|\b22-\d{3}-\d{2}\b/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 22';
        } else if (/PPh\s+(?:Pasal\s+)?21|\bPasal\s+21\b|\bBP21\b|\bBPMP\b|\bBPA[12]\b|\b21-\d{3}-\d{2}\b/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 21';
        } else if (/Pasal\s+4\s+Ayat\s*\(?2\)?|PPh\s+Final|\b28-\d{3}-\d{2}\b/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 4 Ayat (2) / Final';
        } else if (/PPh\s+(?:Pasal\s+)?25|\bPasal\s+25\b/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 25';
        } else if (/SPT\s+MASA\s+PPh\s+UNIFIKASI/i.test(fullText)) {
            detectedJenis = 'PPh Pasal 23';
        }

        // 1. Masa Pajak (Bulan & Tahun) — dukung format "MM-YYYY" (BPPU), "MM-MM-YYYY" (Billing), dan "Bulan YYYY" (Induk SPT)
        let bulan = null;
        let tahun = null;
        let bulanNama = '';

        const masaTextMatch = fullText.match(/Masa\s+Pajak[\s\S]{0,160}?(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(20\d{2})/i);
        const masaNumMatch  = fullText.match(/Masa\s+Pajak[\s\S]{0,160}?\b(0?[1-9]|1[0-2])[-\/](20\d{2})\b/i);
        const masaRangeMatch = fullText.match(/Masa\s+Pajak[\s\S]{0,120}?\b(0?[1-9]|1[0-2])-(?:0?[1-9]|1[0-2])-(20\d{2})\b/i);

        if (masaRangeMatch) {
            bulan = parseInt(masaRangeMatch[1], 10);
            tahun = parseInt(masaRangeMatch[2], 10);
            bulanNama = BULAN_NAMA_BY_NUM[bulan] || '';
        } else if (masaNumMatch) {
            bulan = parseInt(masaNumMatch[1], 10);
            tahun = parseInt(masaNumMatch[2], 10);
            bulanNama = BULAN_NAMA_BY_NUM[bulan] || '';
        } else if (masaTextMatch) {
            bulanNama = masaTextMatch[1];
            bulan = BULAN_INDONESIA_MAP[bulanNama.toLowerCase()] || null;
            tahun = parseInt(masaTextMatch[2], 10);
            if (bulan) bulanNama = BULAN_NAMA_BY_NUM[bulan] || bulanNama;
        }

        // 2. Status Pembetulan (NORMAL vs PEMBETULAN)
        let pembetulanKe = null;
        const namaPkpIdx = allLines.findIndex(l => /NAMA\s+PKP/i.test(l));
        const statusToken = namaPkpIdx > 0 ? allLines[namaPkpIdx - 1] : '';
        if (/PEMBETULAN/i.test(statusToken) || /Pembetulan\s+ke-?\s*\d+/i.test(fullText) || /\nPEMBETULAN\b/i.test(fullText)) {
            const pNumMatch = fullText.match(/Pembetulan\s+ke-?\s*(\d+)/i);
            pembetulanKe = pNumMatch ? (parseInt(pNumMatch[1], 10) || 1) : 1;
        } else if (/NORMAL/i.test(statusToken) || /\nNORMAL\b/i.test(fullText) || isPpnDocument) {
            pembetulanKe = 0;
        }

        // 3. Ekstraksi Khusus PPh (BPPU / BP21 / e-Bupot / SPT Masa PPh / Billing)
        let pphDpp = 0;
        let pphTarif = null;
        let pphNominal = 0;
        let objekPajak = '';
        let namaPemotong = '';
        let nomorBuktiPotong = '';

        // 3a. Nomor Bukti Potong (biasanya 1 baris sebelum MM-YYYY pada header BPPU)
        if (isBppuOrEbupot) {
            const mmYyyyIdx = allLines.findIndex(l => /^(0?[1-9]|1[0-2])-(20\d{2})$/.test(l));
            if (mmYyyyIdx > 0 && /^[A-Z0-9\-\/]{6,30}$/i.test(allLines[mmYyyyIdx - 1])) {
                nomorBuktiPotong = allLines[mmYyyyIdx - 1];
            }
        }

        // 3b-pre. Cek apakah ini file Export PDF Lampiran LIST-IA Coretax (multi-halaman tabel horizontal, mis. data.pdf PPh 21)
        const listIaRows = await parseCoretaxListIaPdf(pdfDoc);
        if (listIaRows.length > 0) {
            const firstRow = listIaRows[0];
            if (!detectedJenis && /21\b/.test(firstRow.jenis_pajak_raw || firstRow.kode_objek || '')) {
                detectedJenis = 'PPh Pasal 21';
            }
            if (!bulan && firstRow.bulanNama) {
                bulan = BULAN_INDONESIA_MAP[firstRow.bulanNama.toLowerCase()] || null;
                bulanNama = bulan ? (BULAN_NAMA_BY_NUM[bulan] || firstRow.bulanNama) : firstRow.bulanNama;
            }
            if (!tahun && firstRow.tahun) {
                tahun = firstRow.tahun;
            }
            if (pembetulanKe === null) pembetulanKe = 0;
            pphDpp = listIaRows.reduce((acc, r) => acc + (Number(r.dpp) || 0), 0);
            pphNominal = listIaRows.reduce((acc, r) => acc + (Number(r.nominal_pph) || 0), 0);
            pphTarif = pphDpp > 0 ? Math.round(((pphNominal * 100) / pphDpp) * 100) / 100 : 0;
            const namaList = listIaRows.map(r => r.nama_lawan).filter(Boolean).slice(0, 5);
            objekPajak = `Lampiran LIST-IA (${listIaRows.length} Karyawan: ${namaList.join(', ')}${listIaRows.length > 5 ? ', ...' : ''})`;
        }

        // 3b. Tabel Kode Objek Pajak CoreTax (mis. 24-104-54 atau 22-101-02 -> Uraian multi-baris -> DPP -> Tarif -> PPh)
        const isCurrencyToken = (t) => /^(\d{1,3}(?:\.\d{3})+(?:,\d{1,2})?|\d+(?:,\d{1,2})?)$/.test(String(t || '').trim());
        const isTarifToken = (t) => {
            const s = String(t || '').trim().replace('%', '');
            if (!/^\d{1,3}(?:[.,]\d{1,2})?$/.test(s)) return false;
            const n = parseIdFloat(s);
            return n !== null && n >= 0 && n <= 100;
        };

        const kodeObjIndices = [];
        allLines.forEach((line, idx) => {
            if (/^\d{2}-\d{3}-\d{2}$/.test(line)) {
                kodeObjIndices.push(idx);
            }
        });
        if (kodeObjIndices.length > 0) {
            const objekList = [];
            for (const startIdx of kodeObjIndices) {
                let cursor = startIdx + 1;
                let tripleIdx = -1;
                const maxScan = Math.min(allLines.length - 2, startIdx + 30);
                while (cursor < maxScan) {
                    const tok = allLines[cursor];
                    if (/^B\.8\b|^Dokumen\s+Dasar/i.test(tok)) {
                        break;
                    }
                    if (isCurrencyToken(allLines[cursor]) && isTarifToken(allLines[cursor + 1]) && isCurrencyToken(allLines[cursor + 2])) {
                        tripleIdx = cursor;
                        break;
                    }
                    cursor++;
                }

                if (tripleIdx !== -1) {
                    const descParts = allLines.slice(startIdx + 1, tripleIdx);
                    if (descParts.length > 0) {
                        objekList.push(descParts.join(' '));
                    }
                    const rowDpp = parseIdCurrencyInt(allLines[tripleIdx]);
                    const rowTarif = parseIdFloat(allLines[tripleIdx + 1]);
                    const rowPph = parseIdCurrencyInt(allLines[tripleIdx + 2]);
                    if (rowDpp > 0 || rowPph > 0) {
                        pphDpp += rowDpp;
                        pphNominal += rowPph;
                        if (pphTarif === null && rowTarif !== null && rowTarif <= 100) {
                            pphTarif = rowTarif;
                        }
                    }
                }
            }
            if (objekList.length > 0) {
                objekPajak = objekList.join(', ');
            }
        }

        // 3c. Fallback pola SPT Masa PPh Unifikasi / PPh 21 / Billing jika tabel kode objek tidak ada
        if (pphDpp === 0) {
            const dppM = fullText.match(/(?:Jumlah\s+)?(?:Dasar\s+Pengenaan\s+Pajak|Penghasilan\s+Bruto|Jumlah\s+DPP)\s*(?:\(Rp\))?\s*:?\s*\n?(?:Rp\.?\s*)?([0-9][0-9\.,]*)/i);
            if (dppM) pphDpp = parseIdCurrencyInt(dppM[1]);
        }
        if (pphNominal === 0) {
            const pphM = fullText.match(/(?:PPh\s+(?:yang\s+)?kurang\s*(?:atau\s*\(lebih\)\s*)?(?:bayar|disetor)|Jumlah\s+PPh\s+(?:yang\s+)?(?:dipotong|dipungut|terutang|harus\s+disetor|disetor)|Jumlah\s+Setor(?:an)?|Jumlah\s+Pembayaran|Total\s+Pajak\s+Penghasilan)\s*(?:\(Rp\))?\s*:?\s*\n?(?:Rp\.?\s*)?([0-9][0-9\.,\-]*)/i);
            if (pphM) pphNominal = Math.abs(parseIdCurrencyInt(pphM[1], true));
        }
        if (pphTarif === null) {
            const tarifM = fullText.match(/Tarif\s*(?:\(%\))?\s*:?\s*\n?([0-9]+(?:[,\.][0-9]+)?)\s*%/i);
            if (tarifM) {
                const parsedT = parseIdFloat(tarifM[1]);
                if (parsedT !== null && parsedT <= 100) pphTarif = parsedT;
            } else if (pphDpp > 0 && pphNominal > 0) {
                const calcT = (pphNominal * 100) / pphDpp;
                if (calcT > 0 && calcT <= 100) pphTarif = Math.round(calcT * 100) / 100;
            }
        }

        // 3d. Nama Pemotong (BPPU C.3)
        const pemotongIdx = allLines.findIndex(l => /NAMA\s+PEMOTONG/i.test(l));
        if (pemotongIdx !== -1) {
            for (let i = pemotongIdx + 1; i < Math.min(pemotongIdx + 6, allLines.length); i++) {
                const candidate = allLines[i];
                if (candidate === ':' || /^PPh$/i.test(candidate) || /^DAN\/ATAU/i.test(candidate)) continue;
                if (/^C\.\d/i.test(candidate)) break;
                namaPemotong = candidate;
                break;
            }
        }

        // 3e. Kode Billing, NTPN, & Tanggal Bayar (jika PDF Billing / BPN)
        let nomorBilling = '';
        const billMatch = fullText.match(/(?:Kode|ID)\s+Billing\s*:?\s*\n?\s*(\d{15})\b/i);
        if (billMatch) nomorBilling = billMatch[1];

        let ntpn = '';
        const ntpnMatch = fullText.match(/\bNTPN\s*:?\s*\n?\s*([A-Z0-9]{16})\b/i);
        if (ntpnMatch) ntpn = ntpnMatch[1];

        let tglBayar = '';
        const bayarMatch = fullText.match(/Tanggal\s+(?:Bayar|Pembayaran|Setor|Transaksi|Buku)\s*:?\s*\n?\s*(\d{1,2}[\s\-\/][A-Za-z0-9]+[\s\-\/]20\d{2})/i);
        if (bayarMatch) tglBayar = parseIndonesianDateToYmd(bayarMatch[1]);

        // 4. Pajak Masukan (II.G / III.C) — khusus SPT Masa PPN
        let pajakMasukan = 0;
        const pmMatch = fullText.match(/Pajak\s+Masukan\s+yang\s+dapat\s+diperhitungkan\s*\(II\.G\)\s*\n?([0-9\.\-]+)/i);
        if (pmMatch) {
            pajakMasukan = Math.abs(parseInt(pmMatch[1].replace(/[^0-9\-]/g, ''), 10) || 0);
        }

        // 5. Pajak Keluaran Dipungut Sendiri (III.A)
        let pajakKeluaran = 0;
        const pkMatch = fullText.match(/Pajak\s+Keluaran\s+yang\s+harus\s+dipungut\s+sendiri[^\n]*\n?([0-9\.\-]+)/i);
        if (pkMatch) {
            pajakKeluaran = Math.abs(parseInt(pkMatch[1].replace(/[^0-9\-]/g, ''), 10) || 0);
        }

        // 6. PPN Dipungut Pemungut (I.A.6)
        let ppnPemungut = 0;
        const pemungutMatch = fullText.match(/dipungut\s+oleh\s+Pemungut\s+PPN[\s\S]*?(\d[\d\.]*)\s*\n(\d[\d\.]*)\s*\n(\d[\d\.]*)/i);
        if (pemungutMatch) {
            ppnPemungut = Math.abs(parseInt(pemungutMatch[3].replace(/[^0-9\-]/g, ''), 10) || 0);
        }

        // 7. Total Omzet (I.C)
        let totalOmzet = 0;
        const omzetMatch = fullText.match(/Jumlah\s+seluruh\s+penyerahan\s+barang\s+dan\s+jasa\s*\(I\.A\s*\+\s*I\.B\)\s*\n?([0-9\.\-]+)/i);
        if (omzetMatch) {
            totalOmzet = Math.abs(parseInt(omzetMatch[1].replace(/[^0-9\-]/g, ''), 10) || 0);
        }

        // 8. Selisih Kurang/Lebih Bayar (III.E)
        let selisihPpn = 0;
        const kblbMatch = fullText.match(/PPN\s+kurang\s+atau\s+\(lebih\)\s+bayar\s*\(III\.A\s*-\s*III\.B\s*-\s*III\.C\s*-\s*III\.D\)\s*\n?([0-9\.\-]+)/i);
        if (kblbMatch) {
            selisihPpn = parseInt(kblbMatch[1].replace(/[^0-9\-]/g, ''), 10) || 0;
        }

        // 9. Tanggal Jatuh Tempo Penyampaian
        let tglJatuhTempo = '';
        const jtMatch = fullText.match(/Jatuh\s+tempo\s+(?:penyampaian|pembayaran)\s*:\s*([^\n\r]+)/i);
        if (jtMatch) {
            tglJatuhTempo = parseIndonesianDateToYmd(jtMatch[1]);
        }

        // 10. Tanggal Lapor / TTD (BPPU C.4, KOTA ..., Tanggal Lapor, atau fallback Tanggal)
        let tglLapor = '';
        const c4TglMatch = fullText.match(/C\.4[\s\S]{0,40}?TANGGAL\s*\n?:?\s*\n?(\d{1,2}\s+[A-Za-z]+\s+20\d{2}|\d{1,2}[-\/]\d{1,2}[-\/]20\d{2})/i);
        const ttdMatch = fullText.match(/KOTA\s+[^,]+,\s*(\d{1,2}\s+[A-Za-z]+\s+20\d{2})/i);
        const laporMatch = fullText.match(/Tanggal\s+(?:Lapor|Penyampaian|SPT)\s*:?\s*\n?(\d{1,2}[\s\-\/][A-Za-z0-9]+[\s\-\/]20\d{2})/i);
        const genericTglMatch = fullText.match(/Tanggal\s*:\s*(\d{1,2}\s+[A-Za-z]+\s+20\d{2})/i);
        if (c4TglMatch) tglLapor = parseIndonesianDateToYmd(c4TglMatch[1]);
        else if (ttdMatch) tglLapor = parseIndonesianDateToYmd(ttdMatch[1]);
        else if (laporMatch) tglLapor = parseIndonesianDateToYmd(laporMatch[1]);
        else if (genericTglMatch) tglLapor = parseIndonesianDateToYmd(genericTglMatch[1]);

        // 11. Nomor SPT / Dokumen
        let nomorSpt = nomorBuktiPotong || '';
        if (!nomorSpt) {
            const dnMatch = (file.name || '').match(/(DN\w+)/i) || fullText.match(/(DN\d{10,}\w*)/i);
            if (dnMatch) nomorSpt = dnMatch[1];
        }

        // 12. Ringkasan Keterangan Otomatis untuk Bukti Potong / Billing
        let autoKeterangan = '';
        if (isBppuOrEbupot) {
            const parts = [];
            if (nomorBuktiPotong) parts.push(`BPPU ${nomorBuktiPotong}`);
            if (objekPajak) parts.push(objekPajak);
            if (namaPemotong) parts.push(`Pemotong: ${namaPemotong}`);
            autoKeterangan = parts.join(' • ');
        } else if (isBillingOrBpn && nomorBilling) {
            autoKeterangan = `Billing ${nomorBilling}` + (ntpn ? ` • NTPN ${ntpn}` : '');
        }

        // 13. Rincian Detail Induk SPT (Bagian I, II, III)
        const parseNum = (s) => Math.abs(parseInt((s || '0').replace(/[^0-9\-]/g, ''), 10) || 0);
        const ia2M  = fullText.match(/04 dan 05\)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)/i);
        const ia4M  = fullText.match(/Kode 01, 09 dan 10\)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)/i);
        const ia6M  = fullText.match(/Kode 02 dan 03\)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)/i);
        const ibM   = fullText.match(/Penyerahan barang\/jasa yang tidak terutang PPN\s*\n([0-9\.\-]+)/i);
        const iibM  = fullText.match(/Perolehan BKP\/JKP dari dalam negeri dengan DPP Nilai Lain[\s\S]*?04 dan 05\)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)/i);
        const iicM  = fullText.match(/Kode 01, 09, dan 10\)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)\s*\n([0-9\.\-]+)/i);
        const iieM  = fullText.match(/Kompensasi kelebihan Pajak Masukan\s*\n([0-9\.\-]+)/i);
        const iihM  = fullText.match(/Pajak Masukannya tidak dikreditkan[\s\S]*?mendapat fasilitas\s*\n([0-9\.\-]+)/i);
        const iiibM = fullText.match(/PPN disetor dimuka dalam Masa Pajak yang sama\s*\n([0-9\.\-]+)/i);

        return {
            isPpnDocument,
            isBppuOrEbupot,
            isBillingOrBpn,
            detectedJenis,
            bulan,
            bulanNama,
            tahun,
            pembetulanKe,
            pphDpp,
            pphTarif,
            pphNominal,
            objekPajak,
            namaPemotong,
            nomorBuktiPotong,
            nomorBilling,
            ntpn,
            tglBayar,
            autoKeterangan,
            pajakKeluaran,
            pajakMasukan,
            ppnPemungut,
            totalOmzet,
            selisihPpn,
            tglJatuhTempo,
            tglLapor,
            nomorSpt,
            ia2_harga_jual: ia2M ? parseNum(ia2M[1]) : 0,
            ia2_dpp: ia2M ? parseNum(ia2M[2]) : 0,
            ia2_ppn: ia2M ? parseNum(ia2M[3]) : 0,
            ia4_harga_jual: ia4M ? parseNum(ia4M[1]) : 0,
            ia4_dpp: ia4M ? parseNum(ia4M[2]) : 0,
            ia4_ppn: ia4M ? parseNum(ia4M[3]) : 0,
            ia6_harga_jual: ia6M ? parseNum(ia6M[1]) : 0,
            ia6_dpp: ia6M ? parseNum(ia6M[2]) : 0,
            ia6_ppn: ia6M ? parseNum(ia6M[3]) : 0,
            ib_tidak_terutang: ibM ? parseNum(ibM[1]) : 0,
            iib_harga: iibM ? parseNum(iibM[1]) : 0,
            iib_dpp: iibM ? parseNum(iibM[2]) : 0,
            iib_ppn: iibM ? parseNum(iibM[3]) : 0,
            iic_harga: iicM ? parseNum(iicM[1]) : 0,
            iic_dpp: iicM ? parseNum(iicM[2]) : 0,
            iic_ppn: iicM ? parseNum(iicM[3]) : 0,
            iie_kompensasi: iieM ? parseNum(iieM[1]) : 0,
            iih_non_kredit: iihM ? parseNum(iihM[1]) : 0,
            iiib_disetor_dimuka: iiibM ? parseNum(iiibM[1]) : 0
        };
    }

    async function handleCoreTaxPdfFile(file, prefix, syncToBukti = true) {
        if (!file || !file.name.toLowerCase().endsWith('.pdf')) {
            return;
        }

        const statusEl = document.getElementById(`${prefix}_pdf_autofill_status`);
        const elJenis = document.getElementById(`${prefix}_jenis_pajak`);
        const currentJenis = elJenis ? elJenis.value : 'SPT Masa PPN';

        // Sinkronkan file PDF ke input bukti_bayar terlebih dahulu agar selalu ikut tersimpan
        if (syncToBukti) {
            const buktiInput = document.getElementById(`${prefix}_bukti_bayar`);
            if (buktiInput) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    buktiInput.files = dt.files;
                    handleSptFileSelect(buktiInput, `${prefix}_bukti_title`, `${prefix}_bukti_sub`);
                } catch (e) {
                    console.warn('DataTransfer sync error:', e);
                }
            }
        }

        if (statusEl) {
            statusEl.innerHTML = `<span style="color: #FCD34D;"><i class="ri-loader-4-line ri-spin me-1"></i> Sedang membaca dan mendeteksi isi file PDF CoreTax...</span>`;
        }

        try {
            const data = await parseCoreTaxSptPdf(file);

            // Tentukan jenis pajak target:
            // - Jika isi PDF terdeteksi jelas (PPN Induk / PPh 23 / PPh 21 / PPh 4(2) / PPh 25 / UMKM), gunakan hasil deteksi.
            // - Jika PDF tidak terdeteksi (mis. hasil scan gambar), pertahankan pilihan user saat ini (jangan membal).
            let targetJenis = currentJenis;
            if (data.isPpnDocument) {
                targetJenis = 'SPT Masa PPN';
            } else if (data.detectedJenis) {
                targetJenis = data.detectedJenis;
            }

            const targetIsPpn = (targetJenis === 'SPT Masa PPN' || targetJenis === 'PPN Masa');

            if (elJenis && elJenis.value !== targetJenis) {
                elJenis.value = targetJenis;
            }
            handleJenisPajakMode(prefix, true);

            // 1. Masa Pajak (Bulan & Tahun)
            const elBulan = document.getElementById(`${prefix}_masa_pajak_bulan`);
            if (elBulan && data.bulan) elBulan.value = data.bulan;

            const elTahun = document.getElementById(`${prefix}_masa_pajak_tahun`);
            if (elTahun && data.tahun) elTahun.value = data.tahun;

            // 2. Status Pembetulan
            const elPembetulan = document.getElementById(`${prefix}_pembetulan_ke`);
            if (elPembetulan && data.pembetulanKe !== null) elPembetulan.value = data.pembetulanKe;

            // 3. Jatuh Tempo & Tanggal Lapor
            const elJt = document.getElementById(`${prefix}_tgl_jatuh_tempo`);
            if (elJt && data.tglJatuhTempo) {
                elJt.value = data.tglJatuhTempo;
            } else if (data.bulan || data.tahun || elJenis) {
                updateDefaultJatuhTempoPpn(prefix);
            }

            const elLapor = document.getElementById(`${prefix}_tgl_lapor`);
            if (elLapor && data.tglLapor) elLapor.value = data.tglLapor;

            // 4. Kode Billing, NTPN, Tanggal Bayar, dan Catatan (berlaku untuk PPN maupun PPh)
            const elBilling = document.getElementById(`${prefix}_nomor_billing`);
            if (elBilling && data.nomorBilling) elBilling.value = data.nomorBilling;

            const elNtpn = document.getElementById(`${prefix}_ntpn`);
            if (elNtpn && data.ntpn) elNtpn.value = data.ntpn;

            const elTglBayar = document.getElementById(`${prefix}_tgl_bayar`);
            if (elTglBayar && data.tglBayar) elTglBayar.value = data.tglBayar;

            // Jangan ubah status menjadi Lunas secara otomatis saat upload BPU/BPPU — biarkan admin yang menentukan status pembayaran
            if (data.ntpn && !data.isBppuOrEbupot) {
                if (elTglBayar && !elTglBayar.value && data.tglBayar) {
                    elTglBayar.value = data.tglBayar;
                }
            } else if (data.isBppuOrEbupot) {
                if (elTglBayar) elTglBayar.value = '';
            }

            const elKet = document.getElementById(`${prefix}_keterangan`);
            if (elKet && data.autoKeterangan) {
                elKet.value = data.autoKeterangan;
            }

            const pembetulanLabel = (data.pembetulanKe || 0) > 0 ? `Pembetulan Ke-${data.pembetulanKe}` : 'NORMAL';
            const masaLabel = (data.bulanNama && data.tahun) ? `${data.bulanNama} ${data.tahun}` : '';

            // 5A. MODE SPT MASA PPN INDUK
            if (targetIsPpn && data.isPpnDocument) {
                setFormattedVal(`${prefix}_ia2_harga_jual`, data.ia2_harga_jual || 0);
                setFormattedVal(`${prefix}_ia2_dpp`, data.ia2_dpp || 0);
                setFormattedVal(`${prefix}_ia2_ppn`, data.ia2_ppn || 0);
                setFormattedVal(`${prefix}_ia4_harga_jual`, data.ia4_harga_jual || 0);
                setFormattedVal(`${prefix}_ia4_dpp`, data.ia4_dpp || 0);
                setFormattedVal(`${prefix}_ia4_ppn`, data.ia4_ppn || 0);
                setFormattedVal(`${prefix}_ia6_harga_jual`, data.ia6_harga_jual || 0);
                setFormattedVal(`${prefix}_ia6_dpp`, data.ia6_dpp || 0);
                setFormattedVal(`${prefix}_ia6_ppn`, data.ia6_ppn || 0);
                setFormattedVal(`${prefix}_ib_tidak_terutang`, data.ib_tidak_terutang || 0);

                setFormattedVal(`${prefix}_iib_harga`, data.iib_harga || 0);
                setFormattedVal(`${prefix}_iib_dpp`, data.iib_dpp || 0);
                setFormattedVal(`${prefix}_iib_ppn`, data.iib_ppn || 0);
                setFormattedVal(`${prefix}_iic_harga`, data.iic_harga || 0);
                setFormattedVal(`${prefix}_iic_dpp`, data.iic_dpp || 0);
                setFormattedVal(`${prefix}_iic_ppn`, data.iic_ppn || 0);
                setFormattedVal(`${prefix}_iie_kompensasi`, data.iie_kompensasi || 0);
                setFormattedVal(`${prefix}_iih_non_kredit`, data.iih_non_kredit || 0);
                setFormattedVal(`${prefix}_iiib_disetor_dimuka`, data.iiib_disetor_dimuka || 0);

                hitungIndukPpn(prefix);

                const statusLabel = data.selisihPpn < 0
                    ? `Lebih Bayar Rp ${Math.abs(data.selisihPpn).toLocaleString('id-ID')} (Kompensasi)`
                    : (data.selisihPpn > 0 ? `Kurang Bayar Rp ${data.selisihPpn.toLocaleString('id-ID')}` : 'Nihil');

                if (statusEl) {
                    statusEl.innerHTML = `<span style="color: #34D399; font-weight: 600;"><i class="ri-checkbox-circle-fill me-1"></i> Berhasil! <b>SPT Masa PPN</b> ${masaLabel ? `Masa <b>${masaLabel}</b> ` : ''}(${pembetulanLabel}) — ${statusLabel}. File PDF siap disimpan.</span>`;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: `PDF SPT Masa PPN Berhasil Dibaca!`,
                        text: `${masaLabel ? `Masa ${masaLabel} ` : ''}(${pembetulanLabel}) • ${statusLabel}`,
                        showConfirmButton: false,
                        timer: 4500,
                        timerProgressBar: true,
                        background: '#0D111D',
                        color: '#F8F9FA'
                    });
                }
                return;
            }

            // 5B. MODE PPh (BPPU / BP21 / e-Bupot / SPT PPh / Billing PPh)
            if (!targetIsPpn) {
                const elDpp = document.getElementById(`${prefix}_dpp`);
                const elTarif = document.getElementById(`${prefix}_tarif`);
                const elNominal = document.getElementById(`${prefix}_nominal_pajak`);

                if (elDpp) {
                    elDpp.value = data.pphDpp > 0 ? data.pphDpp.toLocaleString('id-ID') : '0';
                }
                if (elTarif) {
                    if (data.pphTarif !== null) {
                        elTarif.value = String(data.pphTarif);
                    } else if (targetJenis === 'PPh Pasal 23') {
                        elTarif.value = '2';
                    } else if (targetJenis === 'PPh Pasal 22' || targetJenis === 'PPh Final UMKM (0,5%)') {
                        elTarif.value = '0.5';
                    } else if (targetJenis === 'PPh Pasal 4 Ayat (2) / Final') {
                        elTarif.value = '10';
                    } else {
                        elTarif.value = '0';
                    }
                }
                if (elNominal) {
                    if (data.pphNominal > 0) {
                        elNominal.value = data.pphNominal.toLocaleString('id-ID');
                    } else if (data.pphDpp > 0) {
                        hitungNominalPajakSimple(prefix);
                    } else {
                        elNominal.value = '0';
                    }
                }

                const extractedAnyPph = data.pphDpp > 0 || data.pphNominal > 0 || data.bulan !== null || data.nomorBilling !== '';
                const ringkasanParts = [];
                if (masaLabel) ringkasanParts.push(`Masa ${masaLabel}`);
                if (data.pphDpp > 0) ringkasanParts.push(`DPP Rp ${data.pphDpp.toLocaleString('id-ID')}`);
                if (data.pphTarif !== null) ringkasanParts.push(`Tarif ${data.pphTarif}%`);
                if (data.pphNominal > 0) ringkasanParts.push(`PPh Rp ${data.pphNominal.toLocaleString('id-ID')}`);
                if (data.nomorBilling) ringkasanParts.push(`Billing ${data.nomorBilling}`);
                const ringkasanText = ringkasanParts.join(' • ');

                if (statusEl) {
                    if (extractedAnyPph) {
                        statusEl.innerHTML = `<span style="color: #34D399; font-weight: 600;"><i class="ri-checkbox-circle-fill me-1"></i> Berhasil! <b>${targetJenis}</b>${ringkasanText ? ` — ${ringkasanText}` : ''}. File PDF siap disimpan.</span>`;
                    } else {
                        statusEl.innerHTML = `<span style="color: #38BDF8; font-weight: 600;"><i class="ri-information-line me-1"></i> File PDF dilampirkan untuk <b>${targetJenis}</b> (PDF berupa gambar/scan). Silakan lengkapi DPP &amp; Nominal Pajak secara manual.</span>`;
                    }
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: extractedAnyPph ? 'success' : 'info',
                        title: extractedAnyPph ? `PDF ${targetJenis} Berhasil Dibaca!` : `PDF Dilampirkan (${targetJenis})`,
                        text: ringkasanText || 'File siap disimpan. Lengkapi DPP & Nominal Pajak jika diperlukan.',
                        showConfirmButton: false,
                        timer: 4500,
                        timerProgressBar: true,
                        background: '#0D111D',
                        color: '#F8F9FA'
                    });
                }
                return;
            }

            // 5C. Fallback: PDF tidak dikenali strukturnya saat mode PPN (mis. PDF scan)
            if (statusEl) {
                statusEl.innerHTML = `<span style="color: #38BDF8; font-weight: 600;"><i class="ri-information-line me-1"></i> File PDF dilampirkan untuk <b>${targetJenis}</b>. Teks otomatis tidak terdeteksi — silakan lengkapi nominal secara manual.</span>`;
            }
        } catch (error) {
            console.error('Error saat membaca PDF CoreTax:', error);
            if (statusEl) {
                statusEl.innerHTML = `<span style="color: #FCD34D;"><i class="ri-information-line me-1"></i> File PDF tetap dilampirkan, namun isi PDF tidak dapat dibaca otomatis (${error.message}). Silakan isi kolom secara manual.</span>`;
            }
        }
    }

    function handleCoreTaxPdfUpload(input, prefix) {
        if (input.files && input.files.length > 0) {
            const selectedFile = input.files[0];
            handleCoreTaxPdfFile(selectedFile, prefix, true);
            // Reset input agar memilih file yang sama kembali tetap memicu onchange
            input.value = '';
        }
    }

    function formatRibuanInput(input) {
        let raw = (input.value || '').toString().replace(/\D/g, '');
        if (!raw) {
            input.value = '';
            return 0;
        }
        let num = parseInt(raw, 10);
        input.value = num.toLocaleString('id-ID');
        return num;
    }

    function parseRibuanVal(val) {
        if (!val) return 0;
        return parseInt(val.toString().replace(/\D/g, ''), 10) || 0;
    }

    function setFormattedVal(id, num) {
        const el = document.getElementById(id);
        if (!el) return;
        const n = Math.round(Number(num) || 0);
        el.value = n > 0 ? n.toLocaleString('id-ID') : '0';
    }

    /**
     * Hitung otomatis selisih PPN berdasarkan Detail Induk SPT
     */
    function hitungIndukPpn(prefix) {
        const val = (id) => parseRibuanVal(document.getElementById(`${prefix}_${id}`)?.value);

        const ia2Hj = val('ia2_harga_jual'), ia2Ppn = val('ia2_ppn');
        const ia4Hj = val('ia4_harga_jual'), ia4Ppn = val('ia4_ppn');
        const ia6Hj = val('ia6_harga_jual'), ia6Ppn = val('ia6_ppn');
        const ib    = val('ib_tidak_terutang');

        const iibH  = val('iib_harga'), iibPpn = val('iib_ppn');
        const iicH  = val('iic_harga'), iicPpn = val('iic_ppn');
        const iie   = val('iie_kompensasi');
        const iih   = val('iih_non_kredit');
        const iiib  = val('iiib_disetor_dimuka');

        const icTotal     = ia2Hj + ia4Hj + ia6Hj + ib;
        const iaPpnTotal  = ia2Ppn + ia4Ppn + ia6Ppn;
        const iijTotal    = iibH + iicH + iih;
        const iigPpnTotal = iibPpn + iicPpn + iie;

        const iiia = ia2Ppn + ia4Ppn;
        const iiic = iigPpnTotal;
        const iiieSelisih = iiia - iiib - iiic;

        const setText = (id, text) => {
            const el = document.getElementById(`${prefix}_${id}`);
            if (el) el.textContent = text;
        };

        setText('sum_ic_total', icTotal.toLocaleString('id-ID'));
        setText('sum_ia_ppn', iaPpnTotal.toLocaleString('id-ID'));
        setText('sum_iij_total', iijTotal.toLocaleString('id-ID'));
        setText('sum_iig_ppn', iigPpnTotal.toLocaleString('id-ID'));
        setText('sum_iiia', 'Rp ' + iiia.toLocaleString('id-ID'));
        setText('sum_iiic', 'Rp ' + iiic.toLocaleString('id-ID'));

        const labelIiie = document.getElementById(`${prefix}_label_iiie`);
        const labelKbLb = document.getElementById(`${prefix}_label_status_kblb`);
        const boxIiih   = document.getElementById(`${prefix}_iiih_box`);
        const kbFields  = document.querySelectorAll(`.${prefix}-kurang-bayar-field`);

        if (iiieSelisih < 0) {
            const lb = Math.abs(iiieSelisih);
            if (labelIiie) {
                labelIiie.textContent = '-Rp ' + lb.toLocaleString('id-ID');
                labelIiie.style.color = '#A5B4FC';
            }
            if (labelKbLb) {
                labelKbLb.textContent = 'LEBIH BAYAR (Rp ' + lb.toLocaleString('id-ID') + ') — Tidak ada tagihan kurang bayar';
                labelKbLb.style.color = '#818CF8';
            }
            if (boxIiih) boxIiih.style.display = 'block';
            kbFields.forEach(el => el.style.display = 'none');
        } else if (iiieSelisih > 0) {
            if (labelIiie) {
                labelIiie.textContent = 'Rp ' + iiieSelisih.toLocaleString('id-ID');
                labelIiie.style.color = '#FCD34D';
            }
            if (labelKbLb) {
                labelKbLb.textContent = 'KURANG BAYAR — Wajib disetor menggunakan Kode Billing';
                labelKbLb.style.color = '#FCD34D';
            }
            if (boxIiih) boxIiih.style.display = 'none';
            kbFields.forEach(el => el.style.display = 'block');
        } else {
            if (labelIiie) {
                labelIiie.textContent = 'Rp 0';
                labelIiie.style.color = '#94A3B8';
            }
            if (labelKbLb) {
                labelKbLb.textContent = 'SPT NIHIL (Tidak ada pajak kurang/lebih bayar)';
                labelKbLb.style.color = '#94A3B8';
            }
            if (boxIiih) boxIiih.style.display = 'none';
            kbFields.forEach(el => el.style.display = 'none');
        }
    }

    function hitungNominalPajakSimple(prefix) {
        const dppEl = document.getElementById(prefix + '_dpp');
        const tarifEl = document.getElementById(prefix + '_tarif');
        const nominalEl = document.getElementById(prefix + '_nominal_pajak');
        if (!dppEl || !tarifEl || !nominalEl) return;

        const dpp = parseRibuanVal(dppEl.value);
        const tarif = parseFloat(tarifEl.value) || 0;

        if (dpp > 0 && tarif > 0) {
            const hasil = Math.round(dpp * tarif / 100);
            nominalEl.value = hasil.toLocaleString('id-ID');
        }
    }

    function updateDefaultJatuhTempoPpn(prefix) {
        const jenis = document.getElementById(`${prefix}_jenis_pajak`)?.value;
        const bulan = parseInt(document.getElementById(`${prefix}_masa_pajak_bulan`)?.value || '1', 10);
        const tahun = parseInt(document.getElementById(`${prefix}_masa_pajak_tahun`)?.value || '{{ $currentYear }}', 10);
        const jtoEl = document.getElementById(`${prefix}_tgl_jatuh_tempo`);
        if (!jtoEl) return;

        if (jenis === 'SPT Masa PPN' || jenis === 'PPN Masa') {
            let nextMonth = bulan + 1;
            let nextYear = tahun;
            if (nextMonth > 12) {
                nextMonth = 1;
                nextYear += 1;
            }
            const lastDay = new Date(nextYear, nextMonth, 0).getDate();
            jtoEl.value = `${nextYear}-${String(nextMonth).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
        } else {
            let nextMonth = bulan + 1;
            let nextYear = tahun;
            if (nextMonth > 12) {
                nextMonth = 1;
                nextYear += 1;
            }
            jtoEl.value = `${nextYear}-${String(nextMonth).padStart(2, '0')}-15`;
        }
    }

    function handleJenisPajakMode(prefix, preserveExisting = false) {
        const jenis = document.getElementById(`${prefix}_jenis_pajak`)?.value;
        const ppnContainer = document.getElementById(`${prefix}_ppn_induk_container`);
        const pphContainer = document.getElementById(`${prefix}_pph_simple_container`);
        const autofillBtn  = document.getElementById(`btn_autofill_${prefix}`);
        const kbFields     = document.querySelectorAll(`.${prefix}-kurang-bayar-field`);

        const isPpn = (jenis === 'SPT Masa PPN' || jenis === 'PPN Masa');

        if (ppnContainer) ppnContainer.style.display = isPpn ? 'block' : 'none';
        if (pphContainer) pphContainer.style.display = isPpn ? 'none' : 'block';
        if (autofillBtn) autofillBtn.style.display = isPpn ? 'inline-flex' : 'none';

        if (isPpn) {
            hitungIndukPpn(prefix);
        } else {
            kbFields.forEach(el => el.style.display = 'block');
            const tarifEl = document.getElementById(`${prefix}_tarif`);
            if (tarifEl && !preserveExisting) {
                if (jenis === 'PPh Pasal 23') tarifEl.value = '2';
                else if (jenis === 'PPh Pasal 22' || jenis === 'PPh Final UMKM (0,5%)') tarifEl.value = '0.5';
                else if (jenis === 'PPh Pasal 4 Ayat (2) / Final') tarifEl.value = '10';
                else if (jenis === 'PPh Pasal 25') tarifEl.value = '0';
                else tarifEl.value = '';
                hitungNominalPajakSimple(prefix);
            }
        }

        if (prefix === 'add' && !preserveExisting) {
            updateDefaultJatuhTempoPpn('add');
        }
    }

    function tarikDataTransaksi(prefix) {
        const bulan = document.getElementById(`${prefix}_masa_pajak_bulan`)?.value;
        const tahun = document.getElementById(`${prefix}_masa_pajak_tahun`)?.value;
        const btn = document.getElementById(`btn_autofill_${prefix}`);
        if (!bulan || !tahun) return;

        const origHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="ri-loader-4-line"></i> Mengisi otomatis...';
        }

        fetch(`{{ route('spt-masa.tarik-data') }}?bulan=${bulan}&tahun=${tahun}`)
            .then(res => res.json())
            .then(res => {
                if (res.success && res.data) {
                    const jenisVal = document.getElementById(`${prefix}_jenis_pajak`)?.value || '';

                    // Jika sedang mode PPh Pasal 23, isi otomatis dari potongan PPh 23 Pembelian Vendor bulan tsb
                    if (/23\b/.test(jenisVal) && res.pph23_vendor) {
                        const p23 = res.pph23_vendor;
                        setFormattedVal(`${prefix}_dpp`, Number(p23.dpp) || 0);
                        const tarifEl = document.getElementById(`${prefix}_tarif_persen`);
                        if (tarifEl) tarifEl.value = p23.tarif ?? 2;
                        setFormattedVal(`${prefix}_nominal_pajak`, Number(p23.nominal_pph) || 0);
                        if (res.jatuh_tempo_pph) {
                            const jtoEl = document.getElementById(`${prefix}_tgl_jatuh_tempo`);
                            if (jtoEl) jtoEl.value = res.jatuh_tempo_pph;
                        }
                        const ketEl = document.getElementById(`${prefix}_keterangan`);
                        if (ketEl && p23.keterangan) ketEl.value = p23.keterangan;
                        return;
                    }

                    const d = res.data;

                    // Populate detailed Induk fields
                    setFormattedVal(`${prefix}_ia2_harga_jual`, Number(d.ia2_harga_jual) || 0);
                    setFormattedVal(`${prefix}_ia2_dpp`, Number(d.ia2_dpp) || 0);
                    setFormattedVal(`${prefix}_ia2_ppn`, Number(d.ia2_ppn) || 0);
                    setFormattedVal(`${prefix}_ia4_harga_jual`, Number(d.ia4_harga_jual) || 0);
                    setFormattedVal(`${prefix}_ia4_dpp`, Number(d.ia4_dpp) || 0);
                    setFormattedVal(`${prefix}_ia4_ppn`, Number(d.ia4_ppn) || 0);
                    setFormattedVal(`${prefix}_ia6_harga_jual`, Number(d.ia6_harga_jual) || 0);
                    setFormattedVal(`${prefix}_ia6_dpp`, Number(d.ia6_dpp) || 0);
                    setFormattedVal(`${prefix}_ia6_ppn`, Number(d.ia6_ppn) || 0);
                    setFormattedVal(`${prefix}_ib_tidak_terutang`, Number(d.ib_tidak_terutang) || 0);

                    setFormattedVal(`${prefix}_iib_harga`, Number(d.iib_harga) || 0);
                    setFormattedVal(`${prefix}_iib_dpp`, Number(d.iib_dpp) || 0);
                    setFormattedVal(`${prefix}_iib_ppn`, Number(d.iib_ppn) || 0);
                    setFormattedVal(`${prefix}_iic_harga`, Number(d.iic_harga) || 0);
                    setFormattedVal(`${prefix}_iic_dpp`, Number(d.iic_dpp) || 0);
                    setFormattedVal(`${prefix}_iic_ppn`, Number(d.iic_ppn) || 0);
                    setFormattedVal(`${prefix}_iie_kompensasi`, Number(d.iie_kompensasi) || 0);
                    setFormattedVal(`${prefix}_iih_non_kredit`, Number(d.iih_non_kredit) || 0);
                    setFormattedVal(`${prefix}_iiib_disetor_dimuka`, Number(d.iiib_disetor_dimuka) || 0);

                    if (res.jatuh_tempo_ppn) {
                        const jtoEl = document.getElementById(`${prefix}_tgl_jatuh_tempo`);
                        if (jtoEl) jtoEl.value = res.jatuh_tempo_ppn;
                    }

                    hitungIndukPpn(prefix);
                }
            })
            .catch(() => {})
            .finally(() => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            });
    }

    function setAddPaymentStatus(statusVal) {
        const statusInput = document.getElementById('add_status');
        if (statusInput) {
            statusInput.value = statusVal;
        }
        document.querySelectorAll('[data-status-btn]').forEach(function(btn) {
            if (btn.getAttribute('data-status-btn') === statusVal) {
                btn.classList.add('is-active');
            } else {
                btn.classList.remove('is-active');
            }
        });
        const fields = document.querySelectorAll('.add-payment-field');
        const tglBayar = document.getElementById('add_tgl_bayar');
        fields.forEach(function(el) {
            el.style.display = (statusVal === 'Lunas') ? 'block' : 'none';
        });
        if (statusVal === 'Lunas' && tglBayar && !tglBayar.value) {
            tglBayar.value = '{{ date("Y-m-d") }}';
        } else if (statusVal !== 'Lunas' && tglBayar) {
            tglBayar.value = '';
        }
    }

    function handleSptFileSelect(input, titleId, subId) {
        const titleEl = document.getElementById(titleId);
        const subEl = document.getElementById(subId);
        if (!titleEl) return;
        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            titleEl.textContent = file.name;
            titleEl.style.color = '#34D399';
            if (subEl) {
                const kb = (file.size / 1024).toFixed(1);
                subEl.textContent = kb + ' KB — File siap disimpan (klik untuk mengganti)';
            }
        } else {
            titleEl.textContent = 'Pilih file PDF SPT atau seret ke sini';
            titleEl.style.color = '#E2E8F0';
            if (subEl) {
                subEl.textContent = 'PDF, JPG, atau PNG (Maks. 10 MB)';
            }
        }
    }

    function openModalDetailIndukSpt(data) {
        const r = data.rincian || {};
        const fmt = (v) => Number(v || 0).toLocaleString('id-ID');

        document.getElementById('detail_spt_title').textContent = `INDUK SPT MASA PPN — ${data.masa_pajak} (${data.pembetulan})`;
        document.getElementById('detail_spt_subtitle').textContent = `No. SPT: ${data.nomor_spt || '-'} • Jatuh Tempo: ${data.tgl_jatuh_tempo || '-'} • Tgl Lapor: ${data.tgl_lapor || '-'}`;

        document.getElementById('det_ia2_harga').textContent = fmt(r.ia2_harga_jual);
        document.getElementById('det_ia2_dpp').textContent   = fmt(r.ia2_dpp);
        document.getElementById('det_ia2_ppn').textContent   = fmt(r.ia2_ppn);

        document.getElementById('det_ia4_harga').textContent = fmt(r.ia4_harga_jual);
        document.getElementById('det_ia4_dpp').textContent   = fmt(r.ia4_dpp);
        document.getElementById('det_ia4_ppn').textContent   = fmt(r.ia4_ppn);

        document.getElementById('det_ia6_harga').textContent = fmt(r.ia6_harga_jual);
        document.getElementById('det_ia6_dpp').textContent   = fmt(r.ia6_dpp);
        document.getElementById('det_ia6_ppn').textContent   = fmt(r.ia6_ppn);

        document.getElementById('det_ib_harga').textContent     = fmt(r.ib_tidak_terutang);
        document.getElementById('det_ic_total').textContent     = fmt(r.ic_seluruh_penyerahan);
        document.getElementById('det_ia_ppn_total').textContent = fmt(r.ia_jumlah_ppn);

        document.getElementById('det_iib_harga').textContent    = fmt(r.iib_harga);
        document.getElementById('det_iib_dpp').textContent      = fmt(r.iib_dpp);
        document.getElementById('det_iib_ppn').textContent      = fmt(r.iib_ppn);

        document.getElementById('det_iic_harga').textContent    = fmt(r.iic_harga);
        document.getElementById('det_iic_dpp').textContent      = fmt(r.iic_dpp);
        document.getElementById('det_iic_ppn').textContent      = fmt(r.iic_ppn);

        document.getElementById('det_iie_ppn').textContent      = fmt(r.iie_kompensasi);
        document.getElementById('det_iih_harga').textContent    = fmt(r.iih_non_kredit);
        document.getElementById('det_iij_total').textContent    = fmt(r.iij_jumlah_perolehan);
        document.getElementById('det_iig_ppn_total').textContent= fmt(r.iig_pajak_masukan);

        document.getElementById('det_iiia').textContent = 'Rp ' + fmt(r.iiia_ppn_dipungut_sendiri);
        document.getElementById('det_iiib').textContent = 'Rp ' + fmt(r.iiib_disetor_dimuka);
        document.getElementById('det_iiic').textContent = 'Rp ' + fmt(r.iiic_pajak_masukan);

        const iiieValEl = document.getElementById('det_iiie_val');
        const iiieLblEl = document.getElementById('det_iiie_label');
        const selisih = Number(r.iiie_selisih || 0);
        if (selisih < 0) {
            iiieValEl.textContent = '-Rp ' + fmt(Math.abs(selisih));
            iiieValEl.style.color = '#A5B4FC';
            iiieLblEl.textContent = `III.E. PPN Lebih Bayar — Diminta untuk: ${data.opsi_lebih_bayar || 'Dikompensasikan'}`;
        } else if (selisih > 0) {
            iiieValEl.textContent = 'Rp ' + fmt(selisih);
            iiieValEl.style.color = '#FCD34D';
            iiieLblEl.textContent = 'III.E. PPN Kurang Bayar';
        } else {
            iiieValEl.textContent = 'Rp 0';
            iiieValEl.style.color = '#94A3B8';
            iiieLblEl.textContent = 'III.E. PPN Nihil';
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailIndukSpt'));
        modal.show();
    }

    function openModalDetailPphSpt(data) {
        const fmt = (v) => Number(v || 0).toLocaleString('id-ID');
        document.getElementById('det_pph_title').textContent = `${(data.jenis_pajak || 'SPT MASA PPh').toUpperCase()} — ${data.masa_pajak} (${data.pembetulan})`;
        document.getElementById('det_pph_subtitle').textContent = `No. SPT: ${data.nomor_spt || '-'} • Jatuh Tempo: ${data.tgl_jatuh_tempo || '-'} • Tgl Lapor: ${data.tgl_lapor || '-'}`;

        document.getElementById('det_pph_jenis').textContent = data.jenis_pajak || '-';
        document.getElementById('det_pph_dpp').textContent = 'Rp ' + fmt(data.dpp);
        const tarifStr = Number(data.tarif_persen || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 });
        document.getElementById('det_pph_tarif').textContent = tarifStr + '%';
        document.getElementById('det_pph_nominal').textContent = 'Rp ' + fmt(data.nominal_pajak);

        document.getElementById('det_pph_status').textContent = data.status || '-';
        document.getElementById('det_pph_jto').textContent = data.tgl_jatuh_tempo || '-';
        document.getElementById('det_pph_lapor').textContent = data.tgl_lapor || '-';
        document.getElementById('det_pph_bayar').textContent = data.tgl_bayar || '-';

        const billingParts = [];
        if (data.nomor_billing) billingParts.push('Billing: ' + data.nomor_billing);
        if (data.ntpn) billingParts.push('NTPN: ' + data.ntpn);
        document.getElementById('det_pph_billing').textContent = billingParts.length ? billingParts.join(' • ') : '-';
        document.getElementById('det_pph_ket').textContent = data.keterangan || '-';

        const modal = new bootstrap.Modal(document.getElementById('modalDetailPphSpt'));
        modal.show();
    }

    function openModalBayarSpt(data) {
        const form = document.getElementById('formBayarSpt');
        form.action = '{{ url("/spt-masa") }}/' + data.id + '/bayar';
        document.getElementById('bayar_info_masa').textContent = (data.nomor_spt || '-') + ' (' + data.masa_pajak + ')';
        document.getElementById('bayar_info_jenis').textContent = data.jenis_pajak;
        document.getElementById('bayar_info_nominal').textContent = 'Rp ' + Number(data.nominal_pajak || 0).toLocaleString('id-ID');
        document.getElementById('bayar_nomor_billing').value = data.nomor_billing || '';
        document.getElementById('bayar_ntpn').value = data.ntpn || '';
        document.getElementById('bayar_keterangan').value = data.keterangan || '';
        const modal = new bootstrap.Modal(document.getElementById('modalBayarSpt'));
        modal.show();
    }

    function openModalEditSpt(data) {
        const form = document.getElementById('formEditSpt');
        form.action = '{{ url("/spt-masa") }}/' + data.id;

        const jenisVal = (data.jenis_pajak === 'PPN Masa') ? 'SPT Masa PPN' : data.jenis_pajak;
        document.getElementById('edit_jenis_pajak').value = jenisVal;
        document.getElementById('edit_masa_pajak_bulan').value = data.masa_pajak_bulan;
        document.getElementById('edit_masa_pajak_tahun').value = data.masa_pajak_tahun;
        document.getElementById('edit_pembetulan_ke').value = data.pembetulan_ke || 0;
        document.getElementById('edit_tgl_lapor').value = data.tgl_lapor || '';
        document.getElementById('edit_nomor_billing').value = data.nomor_billing || '';
        document.getElementById('edit_tgl_jatuh_tempo').value = data.tgl_jatuh_tempo || '';
        document.getElementById('edit_dpp').value = data.dpp ? Number(data.dpp).toLocaleString('id-ID') : '';
        document.getElementById('edit_tarif').value = data.tarif_persen || 0;
        document.getElementById('edit_nominal_pajak').value = Number(data.nominal_pajak || 0).toLocaleString('id-ID');
        document.getElementById('edit_status').value = ['Belum Dibayar', 'Menunggu Pembayaran', 'Lunas', 'Terlambat'].includes(data.status) ? data.status : 'Belum Dibayar';
        document.getElementById('edit_tgl_bayar').value = data.tgl_bayar || '';
        document.getElementById('edit_ntpn').value = data.ntpn || '';
        document.getElementById('edit_keterangan').value = data.keterangan || '';
        if (data.opsi_lebih_bayar) {
            document.getElementById('edit_opsi_lebih_bayar').value = data.opsi_lebih_bayar;
        }

        const r = data.rincian || {};
        setFormattedVal('edit_ia2_harga_jual', Number(r.ia2_harga_jual || 0));
        setFormattedVal('edit_ia2_dpp', Number(r.ia2_dpp || 0));
        setFormattedVal('edit_ia2_ppn', Number(r.ia2_ppn || 0));
        setFormattedVal('edit_ia4_harga_jual', Number(r.ia4_harga_jual || 0));
        setFormattedVal('edit_ia4_dpp', Number(r.ia4_dpp || 0));
        setFormattedVal('edit_ia4_ppn', Number(r.ia4_ppn || 0));
        setFormattedVal('edit_ia6_harga_jual', Number(r.ia6_harga_jual || 0));
        setFormattedVal('edit_ia6_dpp', Number(r.ia6_dpp || 0));
        setFormattedVal('edit_ia6_ppn', Number(r.ia6_ppn || 0));
        setFormattedVal('edit_ib_tidak_terutang', Number(r.ib_tidak_terutang || 0));

        setFormattedVal('edit_iib_harga', Number(r.iib_harga || 0));
        setFormattedVal('edit_iib_dpp', Number(r.iib_dpp || 0));
        setFormattedVal('edit_iib_ppn', Number(r.iib_ppn || 0));
        setFormattedVal('edit_iic_harga', Number(r.iic_harga || 0));
        setFormattedVal('edit_iic_dpp', Number(r.iic_dpp || 0));
        setFormattedVal('edit_iic_ppn', Number(r.iic_ppn || 0));
        setFormattedVal('edit_iie_kompensasi', Number(r.iie_kompensasi || 0));
        setFormattedVal('edit_iih_non_kredit', Number(r.iih_non_kredit || 0));
        setFormattedVal('edit_iiib_disetor_dimuka', Number(r.iiib_disetor_dimuka || 0));

        handleJenisPajakMode('edit', true);

        const modal = new bootstrap.Modal(document.getElementById('modalEditSpt'));
        modal.show();
    }

    // =========================================================================
    // SPT TABLE ACTION HAMBURGER DROPDOWN CONTROLLER (PORTAL TO BODY — ANTI CLIPPING)
    // =========================================================================
    let activeSptPortalMenu = null;
    let activeSptPortalParent = null;

    window.toggleSptActionMenu = function(btn, event) {
        if (event) {
            event.stopPropagation();
            event.preventDefault();
        }
        const container = btn.closest('.spt-action-dropdown');
        if (!container) return;

        // Jika menu sedang terbuka di portal untuk tombol ini, tutup saja
        const isAlreadyOpen = btn.classList.contains('active') && activeSptPortalParent === container;

        // Close any currently open menus
        closeAllSptActionMenus();

        const menu = container.querySelector('.spt-dropdown-menu');
        if (!menu) return;

        if (!isAlreadyOpen) {
            // Pindahkan sementara ke document.body agar tidak terpotong overflow/transform tabel
            activeSptPortalMenu = menu;
            activeSptPortalParent = container;
            document.body.appendChild(menu);

            menu.classList.add('show');
            btn.classList.add('active');
            btn.setAttribute('aria-expanded', 'true');

            const rect = btn.getBoundingClientRect();
            menu.style.position = 'fixed';
            menu.style.right = Math.max(10, window.innerWidth - rect.right) + 'px';
            menu.style.left = 'auto';
            menu.style.zIndex = '99999';

            const menuHeight = menu.offsetHeight || 220;
            const spaceBelow = window.innerHeight - rect.bottom;

            if (spaceBelow < menuHeight && rect.top > menuHeight) {
                menu.style.top = Math.max(10, rect.top - menuHeight - 4) + 'px';
                menu.style.bottom = 'auto';
            } else {
                menu.style.top = (rect.bottom + 4) + 'px';
                menu.style.bottom = 'auto';
            }
        }
    };

    window.closeAllSptActionMenus = function() {
        if (activeSptPortalMenu && activeSptPortalParent) {
            activeSptPortalParent.appendChild(activeSptPortalMenu);
            activeSptPortalMenu = null;
            activeSptPortalParent = null;
        }
        document.querySelectorAll('.spt-dropdown-menu.show').forEach(function(m) {
            m.classList.remove('show');
            m.style.position = '';
            m.style.top = '';
            m.style.bottom = '';
            m.style.right = '';
            m.style.left = '';
            m.style.zIndex = '';
        });
        document.querySelectorAll('.btn-spt-action-menu.active').forEach(function(b) {
            b.classList.remove('active');
            b.setAttribute('aria-expanded', 'false');
        });
    };

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.spt-action-dropdown') && !e.target.closest('.spt-dropdown-menu')) {
            closeAllSptActionMenus();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAllSptActionMenus();
        }
    });

    window.addEventListener('scroll', function(e) {
        // Jangan tutup jika scroll berasal dari dalam menu dropdown sendiri
        if (e.target && e.target.closest && e.target.closest('.spt-dropdown-menu')) return;
        closeAllSptActionMenus();
    }, true);
    window.addEventListener('resize', closeAllSptActionMenus);

    document.addEventListener('DOMContentLoaded', function() {
        handleJenisPajakMode('add');

        // Drag & Drop untuk Bukti Bayar Dropzones
        document.querySelectorAll('.spt-dropzone').forEach(function(zone) {
            const fileInput = zone.querySelector('input[type="file"]');
            if (!fileInput) return;

            ['dragenter', 'dragover'].forEach(function(evtName) {
                zone.addEventListener(evtName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.classList.add('is-dragover');
                });
            });

            ['dragleave', 'drop'].forEach(function(evtName) {
                zone.addEventListener(evtName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    zone.classList.remove('is-dragover');
                });
            });

            zone.addEventListener('drop', function(e) {
                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    fileInput.files = e.dataTransfer.files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            });
        });

        // Drag & Drop untuk Card CoreTax PDF Auto-Fill
        document.querySelectorAll('.spt-pdf-upload-card').forEach(function(card) {
            const isAdd = card.id && card.id.indexOf('add') !== -1;
            const prefix = isAdd ? 'add' : 'edit';
            const fileInput = document.getElementById(`${prefix}_spt_pdf_autofill_input`);

            ['dragenter', 'dragover'].forEach(function(evtName) {
                card.addEventListener(evtName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    card.style.borderColor = '#10B981';
                    card.style.background = 'rgba(16, 185, 129, 0.12)';
                });
            });

            ['dragleave', 'drop'].forEach(function(evtName) {
                card.addEventListener(evtName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    card.style.borderColor = 'rgba(99, 102, 241, 0.45)';
                    card.style.background = 'linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(56, 189, 248, 0.08) 100%)';
                });
            });

            card.addEventListener('drop', function(e) {
                if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    const file = e.dataTransfer.files[0];
                    if (fileInput) {
                        fileInput.files = e.dataTransfer.files;
                    }
                    if (typeof handleCoreTaxPdfFile === 'function') {
                        handleCoreTaxPdfFile(file, prefix, true);
                    }
                }
            });
        });

        // Auto-open Modal Input SPT Masa saat diklik dari Reminder Banner / Notifikasi
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('open_modal') === '1') {
            const paramBulan = urlParams.get('bulan');
            const paramTahun = urlParams.get('tahun');
            const elAddBulan = document.getElementById('add_masa_pajak_bulan');
            const elAddTahun = document.getElementById('add_masa_pajak_tahun');
            const elAddJenis = document.getElementById('add_jenis_pajak');

            if (elAddJenis) elAddJenis.value = 'SPT Masa PPN';
            if (elAddBulan && paramBulan) elAddBulan.value = paramBulan;
            if (elAddTahun && paramTahun) elAddTahun.value = paramTahun;

            if (typeof handleJenisPajakMode === 'function') {
                handleJenisPajakMode('add');
            }
            if (typeof updateDefaultJatuhTempoPpn === 'function') {
                updateDefaultJatuhTempoPpn('add');
            }

            const modalAddEl = document.getElementById('modalTambahSpt');
            if (modalAddEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalAddEl).show();
            }
        }

        // =====================================================================
        // MULTIPLE CHECKLIST & BULK ACTIONS (LIHAT, EDIT, HAPUS) SPT MASA
        // =====================================================================
        const selectAllCb = document.getElementById('sptSelectAll');
        const bulkBar = document.getElementById('sptBulkBar');
        const selectedCountEl = document.getElementById('sptSelectedCount');
        const btnBulkView = document.getElementById('btnBulkViewSpt');
        const btnBulkEdit = document.getElementById('btnBulkEditSpt');
        const btnBulkDelete = document.getElementById('btnBulkDeleteSpt');
        const btnBulkUnlock = document.getElementById('btnBulkUnlockSpt');
        const btnBulkReqEdit = document.getElementById('btnBulkRequestEditSpt');
        const btnBulkReqHapus = document.getElementById('btnBulkRequestHapusSpt');
        const btnBulkClear = document.getElementById('btnBulkClearSpt');
        const sptIsOwnerUser = @json($isOwnerSpt);

        function getCheckedBoxes() {
            return Array.from(document.querySelectorAll('.spt-row-check:checked'));
        }

        function formatRpBulk(num) {
            return 'Rp ' + Math.round(Number(num) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function syncBulkBar() {
            const allBoxes = Array.from(document.querySelectorAll('.spt-row-check'));
            const checked = getCheckedBoxes();
            if (selectedCountEl) selectedCountEl.textContent = checked.length;

            if (bulkBar) {
                if (checked.length > 0) {
                    bulkBar.classList.remove('d-none');
                    bulkBar.classList.add('d-flex');
                } else {
                    bulkBar.classList.add('d-none');
                    bulkBar.classList.remove('d-flex');
                }
            }

            if (selectAllCb && allBoxes.length > 0) {
                selectAllCb.checked = checked.length === allBoxes.length;
                selectAllCb.indeterminate = checked.length > 0 && checked.length < allBoxes.length;
            }
        }

        if (selectAllCb) {
            selectAllCb.addEventListener('change', function () {
                document.querySelectorAll('.spt-row-check').forEach((cb) => {
                    cb.checked = selectAllCb.checked;
                });
                syncBulkBar();
            });
        }

        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('spt-row-check')) {
                syncBulkBar();
            }
        });

        if (btnBulkClear) {
            btnBulkClear.addEventListener('click', function () {
                document.querySelectorAll('.spt-row-check').forEach((cb) => { cb.checked = false; });
                if (selectAllCb) { selectAllCb.checked = false; selectAllCb.indeterminate = false; }
                syncBulkBar();
            });
        }

        // BULK LIHAT
        if (btnBulkView) {
            btnBulkView.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;

                // Jika 1 data dipilih, langsung buka Modal Detail SPT bawaan
                if (checked.length === 1) {
                    const row = checked[0].closest('tr');
                    const detailBtn = row ? row.querySelector('button[onclick*="openModalDetailIndukSpt"]') : null;
                    if (detailBtn) { detailBtn.click(); return; }
                }

                const tbody = document.getElementById('bulkViewTableBody');
                const tfoot = document.getElementById('bulkViewTableFoot');
                const sub = document.getElementById('bulkViewSubtitle');
                if (sub) sub.textContent = `${checked.length} data SPT Masa dipilih`;

                let sumDpp = 0, sumNom = 0;
                tbody.innerHTML = '';
                checked.forEach((cb) => {
                    const dpp = Number(cb.dataset.dpp || 0);
                    const nom = Number(cb.dataset.nominal || 0);
                    sumDpp += dpp;
                    sumNom += nom;
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="font-monospace fw-semibold text-white">${cb.dataset.nomor || '-'}</td>
                        <td>${cb.dataset.masa || '-'}</td>
                        <td class="fw-semibold text-white">${cb.dataset.jenis || '-'}</td>
                        <td class="text-end">${formatRpBulk(dpp)}</td>
                        <td class="text-end fw-semibold text-white">${formatRpBulk(nom)}</td>
                        <td>${cb.dataset.kblb || '-'}</td>
                        <td><small>JT: ${cb.dataset.tempo || '-'}<br>Lapor: ${cb.dataset.lapor || '-'}</small></td>
                        <td><span class="badge bg-secondary">${cb.dataset.status || '-'}</span></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 fs-11 btn-open-single-detail" data-id="${cb.value}">Detail</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });

                tfoot.innerHTML = `
                    <tr>
                        <th colspan="3" class="text-end text-white">TOTAL (${checked.length} SPT)</th>
                        <th class="text-end text-info">${formatRpBulk(sumDpp)}</th>
                        <th class="text-end text-warning">${formatRpBulk(sumNom)}</th>
                        <th colspan="4"></th>
                    </tr>
                `;

                const modalEl = document.getElementById('modalBulkViewSpt');
                const modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
                modalObj.show();

                tbody.querySelectorAll('.btn-open-single-detail').forEach((b) => {
                    b.addEventListener('click', () => {
                        modalObj.hide();
                        const targetRow = document.querySelector(`tr[data-spt-row-id="${b.dataset.id}"]`);
                        const dBtn = targetRow ? targetRow.querySelector('button[onclick*="openModalDetailIndukSpt"]') : null;
                        if (dBtn) setTimeout(() => dBtn.click(), 220);
                    });
                });
            });
        }

        // BULK EDIT (TAMPILKAN DAFTAR SPT TERPILIH + DROPDOWN FORM EDIT PER BARIS)
        const sptBulkUpdateUrl = @json(route('spt-masa.bulk-update'));
        const sptCsrfToken = @json(csrf_token());
        const sptJenisOptions = @json($jenisPajakList);
        const sptBulanOptions = @json($bulanNames);

        function escHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
        }

        if (btnBulkEdit) {
            btnBulkEdit.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;

                // Jika hanya 1 data dipilih, langsung buka Modal Edit SPT bawaan
                if (checked.length === 1) {
                    if (checked[0].dataset.canManage !== '1') {
                        alert('Data SPT ini masih terkunci. Silakan minta persetujuan Owner (Request Unlock) terlebih dahulu.');
                        return;
                    }
                    const row = checked[0].closest('tr');
                    const editBtn = row ? row.querySelector('button[onclick*="openModalEditSpt"]') : null;
                    if (editBtn) { editBtn.click(); return; }
                }

                const tbody = document.getElementById('bulkEditListBody');
                const sub = document.getElementById('bulkEditSubtitle');
                if (sub) sub.textContent = `${checked.length} data SPT Masa dipilih — klik tombol Edit pada baris untuk membuka panel edit dropdown.`;

                tbody.innerHTML = '';
                checked.forEach((cb) => {
                    const id = cb.value;
                    const canManage = cb.dataset.canManage === '1';

                    const summaryTr = document.createElement('tr');
                    summaryTr.innerHTML = `
                        <td class="font-monospace fw-semibold text-white">${escHtml(cb.dataset.nomor || '-')}</td>
                        <td>${escHtml(cb.dataset.masa || '-')}</td>
                        <td class="fw-semibold text-white">${escHtml(cb.dataset.jenis || '-')}</td>
                        <td class="text-end">${formatRpBulk(cb.dataset.dpp)}</td>
                        <td class="text-end fw-semibold text-white">${formatRpBulk(cb.dataset.nominal)}</td>
                        <td><span class="badge bg-secondary">${escHtml(cb.dataset.status || '-')}</span></td>
                        <td class="text-center">
                            ${canManage ? `
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold py-0 px-2 fs-11 btn-toggle-inline-edit" data-target="inline-edit-row-${id}">
                                        <i class="ri-arrow-down-s-line"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-info py-0 px-2 fs-11 btn-open-full-edit" data-id="${id}" title="Buka Form Edit Penuh">
                                        Penuh
                                    </button>
                                </div>
                            ` : `<span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Terkunci</span>`}
                        </td>
                    `;
                    tbody.appendChild(summaryTr);

                    if (canManage) {
                        const jenisOptsHtml = sptJenisOptions.map((jp) =>
                            `<option value="${escHtml(jp)}" ${cb.dataset.jenis === jp ? 'selected' : ''}>${escHtml(jp)}</option>`
                        ).join('');
                        const bulanOptsHtml = Object.entries(sptBulanOptions).map(([num, nm]) =>
                            `<option value="${num}" ${String(cb.dataset.bulan) === String(num) ? 'selected' : ''}>${escHtml(nm)}</option>`
                        ).join('');
                        const statuses = ['Belum Dibayar','Menunggu Pembayaran','Lunas','Nihil','Dikompensasikan','Restitusi','Terlambat'];
                        const statusOptsHtml = statuses.map((st) =>
                            `<option value="${st}" ${cb.dataset.statusRaw === st ? 'selected' : ''}>${st}</option>`
                        ).join('');

                        const drawerTr = document.createElement('tr');
                        drawerTr.id = `inline-edit-row-${id}`;
                        drawerTr.className = 'd-none spt-inline-edit-drawer';
                        drawerTr.innerHTML = `
                            <td colspan="7" style="background: #11161D; padding: 16px 20px !important; border-left: 3px solid #F59E0B;">
                                <form action="${sptBulkUpdateUrl}" method="POST">
                                    <input type="hidden" name="_token" value="${sptCsrfToken}">
                                    <input type="hidden" name="ids[]" value="${id}">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="fs-12 fw-bold text-warning">
                                            <i class="ri-edit-line me-1"></i>Edit Cepat: ${escHtml(cb.dataset.nomor)}
                                        </span>
                                        <button type="button" class="btn btn-sm btn-link text-muted p-0 fs-12 btn-close-inline-edit" data-target="inline-edit-row-${id}">Tutup</button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="spt-label">Jenis Pajak</label>
                                            <select name="jenis_pajak" class="form-select form-select-sm">${jenisOptsHtml}</select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Bulan</label>
                                            <select name="masa_pajak_bulan" class="form-select form-select-sm">${bulanOptsHtml}</select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Tahun</label>
                                            <input type="number" name="masa_pajak_tahun" class="form-control form-control-sm" value="${escHtml(cb.dataset.tahun)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Pembetulan</label>
                                            <input type="number" name="pembetulan_ke" class="form-control form-control-sm" min="0" value="${escHtml(cb.dataset.pembetulan)}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="spt-label">Status</label>
                                            <select name="status" class="form-select form-select-sm">${statusOptsHtml}</select>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="spt-label">DPP (Rp)</label>
                                            <input type="text" name="dpp" class="form-control form-control-sm" value="${escHtml(cb.dataset.dpp)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Tarif (%)</label>
                                            <input type="number" step="0.01" name="tarif_persen" class="form-control form-control-sm" value="${escHtml(cb.dataset.tarif)}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="spt-label">Nominal Pajak (Rp)</label>
                                            <input type="text" name="nominal_pajak" class="form-control form-control-sm" value="${escHtml(cb.dataset.nominal)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">KB / LB</label>
                                            <select name="status_kb_lb" class="form-select form-select-sm">
                                                <option value="Kurang Bayar" ${cb.dataset.kblb === 'Kurang Bayar' ? 'selected' : ''}>Kurang Bayar</option>
                                                <option value="Lebih Bayar" ${cb.dataset.kblb === 'Lebih Bayar' ? 'selected' : ''}>Lebih Bayar</option>
                                                <option value="Nihil" ${cb.dataset.kblb === 'Nihil' ? 'selected' : ''}>Nihil</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Lebih Bayar (Rp)</label>
                                            <input type="text" name="nominal_lebih_bayar" class="form-control form-control-sm" value="${escHtml(cb.dataset.lebih)}">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="spt-label">No. Billing</label>
                                            <input type="text" name="nomor_billing" class="form-control form-control-sm" value="${escHtml(cb.dataset.billing)}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="spt-label">NTPN</label>
                                            <input type="text" name="ntpn" class="form-control form-control-sm" value="${escHtml(cb.dataset.ntpn)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Tgl Jatuh Tempo</label>
                                            <input type="date" name="tgl_jatuh_tempo" class="form-control form-control-sm" value="${escHtml(cb.dataset.tglTempoRaw)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Tgl Bayar</label>
                                            <input type="date" name="tgl_bayar" class="form-control form-control-sm" value="${escHtml(cb.dataset.tglBayar)}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="spt-label">Tgl Lapor</label>
                                            <input type="date" name="tgl_lapor" class="form-control form-control-sm" value="${escHtml(cb.dataset.tglLaporRaw)}">
                                        </div>

                                        <div class="col-md-9">
                                            <label class="spt-label">Keterangan</label>
                                            <input type="text" name="keterangan" class="form-control form-control-sm" value="${escHtml(cb.dataset.keterangan)}">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold w-100">
                                                <i class="ri-save-3-line me-1"></i> Simpan Baris Ini
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        `;
                        tbody.appendChild(drawerTr);
                    }
                });

                const modalEl = document.getElementById('modalBulkEditSpt');
                const modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
                modalObj.show();

                tbody.querySelectorAll('.btn-toggle-inline-edit').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = document.getElementById(btn.dataset.target);
                        if (!target) return;
                        const willOpen = target.classList.contains('d-none');
                        tbody.querySelectorAll('.spt-inline-edit-drawer').forEach((d) => d.classList.add('d-none'));
                        if (willOpen) target.classList.remove('d-none');
                    });
                });

                tbody.querySelectorAll('.btn-close-inline-edit').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = document.getElementById(btn.dataset.target);
                        if (target) target.classList.add('d-none');
                    });
                });

                tbody.querySelectorAll('.btn-open-full-edit').forEach((b) => {
                    b.addEventListener('click', () => {
                        modalObj.hide();
                        const targetRow = document.querySelector(`tr[data-spt-row-id="${b.dataset.id}"]`);
                        const eBtn = targetRow ? targetRow.querySelector('button[onclick*="openModalEditSpt"]') : null;
                        if (eBtn) setTimeout(() => eBtn.click(), 220);
                    });
                });
            });
        }

        // BULK HAPUS
        if (btnBulkDelete) {
            btnBulkDelete.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;

                const manageable = checked.filter((cb) => cb.dataset.canManage === '1');
                if (manageable.length === 0) {
                    alert('Seluruh data SPT yang dipilih masih terkunci. Silakan minta persetujuan Owner terlebih dahulu.');
                    return;
                }

                const msg = `Yakin ingin menghapus ${manageable.length} data SPT Masa yang dipilih?`;
                if (!confirm(msg)) return;

                const container = document.getElementById('bulkDeleteIdsContainer');
                container.innerHTML = '';
                manageable.forEach((cb) => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'ids[]';
                    inp.value = cb.value;
                    container.appendChild(inp);
                });
                document.getElementById('formBulkDeleteSpt').submit();
            });
        }

        // BULK BUKA AKSES (KHUSUS PEMILIK)
        if (btnBulkUnlock) {
            btnBulkUnlock.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;

                if (!confirm(`Buka akses edit/hapus (Unlock 6 jam) untuk ${checked.length} data SPT Masa terpilih?`)) return;

                const container = document.getElementById('bulkUnlockIdsContainer');
                container.innerHTML = '';
                checked.forEach((cb) => {
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = 'ids[]';
                    inp.value = cb.value;
                    container.appendChild(inp);
                });
                document.getElementById('formBulkUnlockSpt').submit();
            });
        }

        // BULK REQUEST EDIT & REQUEST HAPUS KE OWNER VIA WHATSAPP (SAAT CEKLIS / CEKLIS SEMUA)
        if (btnBulkReqEdit) {
            btnBulkReqEdit.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;
                const locked = checked.filter((cb) => cb.dataset.canManage !== '1');
                const target = locked.length > 0 ? locked : checked;
                const ids = target.map((cb) => Number(cb.value));
                const label = target.length === 1
                    ? (target[0].dataset.nomor || '1 data SPT')
                    : `${target.length} data SPT Masa terpilih`;
                window.requestEditSptWa(ids, label);
            });
        }

        if (btnBulkReqHapus) {
            btnBulkReqHapus.addEventListener('click', function () {
                const checked = getCheckedBoxes();
                if (checked.length === 0) return;
                const locked = checked.filter((cb) => cb.dataset.canManage !== '1');
                const target = locked.length > 0 ? locked : checked;
                const ids = target.map((cb) => Number(cb.value));
                const label = target.length === 1
                    ? (target[0].dataset.nomor || '1 data SPT')
                    : `${target.length} data SPT Masa terpilih`;
                window.requestHapusSptWa(ids, label);
            });
        }
    });

    // =========================================================================
    // REQUEST EDIT & REQUEST HAPUS SPT MASA KE OWNER VIA WHATSAPP (SINGLE & BULK)
    // =========================================================================
    const SPT_REQ_EDIT_URL = @json(route('spt-masa.request-edit-wa'));
    const SPT_REQ_HAPUS_URL = @json(route('spt-masa.request-hapus-wa'));
    const SPT_CSRF_TOKEN = @json(csrf_token());
    const SPT_OWNER_WA_DISPLAY = @json(\App\Http\Controllers\SptMasaController::OWNER_WA_NUMBER);

    function escapeSptWaHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, (m) => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    window.requestEditSptWa = async function (ids, label) {
        if (!Array.isArray(ids) || ids.length === 0) return;

        let confirmed = false;
        if (typeof Swal !== 'undefined') {
            const res = await Swal.fire({
                icon: 'question',
                title: 'Kirim Request Edit ke Owner?',
                html: 'Permintaan izin edit untuk <strong>' + escapeSptWaHtml(label) + '</strong> akan dicatat dan langsung membuka WhatsApp Owner (<strong>+' + SPT_OWNER_WA_DISPLAY + '</strong>) beserta link persetujuan.',
                showCancelButton: true,
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#383E45',
                confirmButtonText: 'Kirim ke WhatsApp Owner',
                cancelButtonText: 'Batal'
            });
            confirmed = !!res.isConfirmed;
        } else {
            confirmed = confirm('Kirim Request Edit untuk ' + label + ' ke WhatsApp Owner (+' + SPT_OWNER_WA_DISPLAY + ')?');
        }
        if (!confirmed) return;

        const waWin = window.open('about:blank', '_blank');
        try {
            const resp = await fetch(SPT_REQ_EDIT_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': SPT_CSRF_TOKEN
                },
                body: JSON.stringify({ ids: ids })
            });
            const data = await resp.json();

            if (resp.ok && data.status === 'already_unlocked') {
                if (waWin) waWin.close();
                if (typeof Swal !== 'undefined') {
                    await Swal.fire({ icon: 'info', title: 'Sudah Terbuka', text: data.message });
                } else {
                    alert(data.message);
                }
                window.location.reload();
                return;
            }

            if (resp.ok && data.status === 'success' && data.wa_url) {
                if (waWin) waWin.location.href = data.wa_url;
                else window.open(data.wa_url, '_blank');

                if (typeof Swal !== 'undefined') {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Request Edit Terkirim',
                        html: 'Permintaan edit telah dicatat. Jika WhatsApp tidak terbuka otomatis, klik tombol di bawah.<br><a href="' + data.wa_url + '" target="_blank" class="btn btn-success btn-sm mt-3"><i class="ri-whatsapp-line me-1"></i>Buka WhatsApp Owner</a>',
                        confirmButtonColor: '#6366F1',
                        confirmButtonText: 'OK'
                    });
                }
                window.location.reload();
            } else {
                if (waWin) waWin.close();
                const errMsg = (data && data.message) ? data.message : 'Gagal mengirim permintaan edit.';
                if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Gagal', text: errMsg });
                else alert(errMsg);
            }
        } catch (err) {
            if (waWin) waWin.close();
            if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan koneksi saat mengirim request.' });
            else alert('Terjadi kesalahan koneksi saat mengirim request.');
        }
    };

    window.requestHapusSptWa = async function (ids, label) {
        if (!Array.isArray(ids) || ids.length === 0) return;

        let alasan = '';
        if (typeof Swal !== 'undefined') {
            const modalRes = await Swal.fire({
                icon: 'warning',
                title: 'Request Penghapusan SPT Masa',
                html: 'Masukkan alasan mengapa <strong>' + escapeSptWaHtml(label) + '</strong> ingin dihapus. Permintaan akan dikirim ke WhatsApp Owner (<strong>+' + SPT_OWNER_WA_DISPLAY + '</strong>) beserta link persetujuan.',
                input: 'textarea',
                inputLabel: 'Alasan Penghapusan (Wajib diisi)',
                inputPlaceholder: 'Contoh: Data duplikat / Salah input periode masa pajak...',
                inputAttributes: { 'aria-label': 'Alasan Penghapusan', rows: 3 },
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#383E45',
                confirmButtonText: 'Kirim Request Hapus ke WA',
                cancelButtonText: 'Batal',
                preConfirm: (val) => {
                    const t = (val || '').trim();
                    if (t.length < 3) {
                        Swal.showValidationMessage('Alasan penghapusan wajib diisi (minimal 3 karakter).');
                        return false;
                    }
                    return t;
                }
            });
            if (!modalRes.isConfirmed || !modalRes.value) return;
            alasan = modalRes.value;
        } else {
            const inputVal = prompt('Masukkan alasan penghapusan untuk ' + label + ' (wajib diisi):');
            if (!inputVal || inputVal.trim().length < 3) return;
            alasan = inputVal.trim();
        }

        const waWin = window.open('about:blank', '_blank');
        try {
            const resp = await fetch(SPT_REQ_HAPUS_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': SPT_CSRF_TOKEN
                },
                body: JSON.stringify({ ids: ids, alasan: alasan })
            });
            const data = await resp.json();

            if (resp.ok && data.status === 'success' && data.wa_url) {
                if (waWin) waWin.location.href = data.wa_url;
                else window.open(data.wa_url, '_blank');

                if (typeof Swal !== 'undefined') {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Request Hapus Terkirim',
                        html: 'Alasan penghapusan telah dicatat untuk Owner. Jika WhatsApp tidak terbuka otomatis, klik tombol di bawah.<br><a href="' + data.wa_url + '" target="_blank" class="btn btn-success btn-sm mt-3"><i class="ri-whatsapp-line me-1"></i>Buka WhatsApp Owner</a>',
                        confirmButtonColor: '#6366F1',
                        confirmButtonText: 'OK'
                    });
                }
                window.location.reload();
            } else {
                if (waWin) waWin.close();
                const errMsg = (data && data.message) ? data.message : 'Gagal mengirim permintaan penghapusan.';
                if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Gagal', text: errMsg });
                else alert(errMsg);
            }
        } catch (err) {
            if (waWin) waWin.close();
            if (typeof Swal !== 'undefined') Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan koneksi saat mengirim request.' });
            else alert('Terjadi kesalahan koneksi saat mengirim request.');
        }
    };

    function extractNomorBpuFromFilename(filename) {
        const base = String(filename || '').replace(/\.[^/.]+$/, '').trim();
        const mBpu = base.match(/(?:^|[_\-\s])BPU[_\-\s]+([A-Za-z0-9\-]{4,})$/i);
        if (mBpu) return mBpu[1].toUpperCase();
        const mLast = base.match(/_([A-Za-z0-9]{6,20})$/);
        if (mLast) return mLast[1].toUpperCase();
        return base.replace(/[^A-Za-z0-9\-_]/g, '').slice(0, 100).toUpperCase();
    }

    function escapeBpuHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function extractPdfVisualLines(page) {
        const tc = await page.getTextContent();
        const buckets = new Map();
        (tc.items || []).forEach(function (it) {
            const str = String(it.str || '').trim();
            if (!str) return;
            const tr = it.transform || [1, 0, 0, 1, 0, 0];
            const yKey = Math.round(tr[5] / 3) * 3;
            if (!buckets.has(yKey)) buckets.set(yKey, []);
            buckets.get(yKey).push({ x: tr[4], str: str });
        });
        return Array.from(buckets.entries())
            .sort((a, b) => b[0] - a[0])
            .map(([, cols]) => cols.sort((a, b) => a.x - b.x).map(c => c.str).join(' ').replace(/\s+/g, ' ').trim())
            .filter(Boolean);
    }

    async function parseCoretaxListIaPdf(pdf) {
        const part1Rows = [];
        const part2Rows = [];
        const numPages = pdf.numPages || 0;

        for (let p = 1; p <= numPages; p++) {
            const page = await pdf.getPage(p);
            const lines = await extractPdfVisualLines(page);
            const joined = lines.join(' ');

            const isPart1 = /Nomor\s+Pemotongan/i.test(joined) && /Kode\s+Objek\s+Pajak/i.test(joined);
            const isPart2 = /Nomor\s+Identitas\s+WP/i.test(joined) && /Dasar\s+Pengenaan\s+Pajak/i.test(joined);

            if (isPart1) {
                lines.forEach(function (line) {
                    const m = line.match(/^(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)\s+(20\d{2})\s+([A-Z0-9]{6,20})\s+(Normal|Pembetulan[^\s]*)\s+(\d{15,24})\s+(.+?)\s+(\d{2}-\d{3}-\d{2})$/i);
                    if (m) {
                        part1Rows.push({
                            bulanNama: m[1],
                            tahun: parseInt(m[2], 10) || null,
                            nomor_bpu: m[3].toUpperCase(),
                            status: m[4],
                            nitku: m[5],
                            jenis_pajak_raw: m[6].trim(),
                            kode_objek: m[7].trim()
                        });
                    }
                });
            } else if (isPart2) {
                lines.forEach(function (line) {
                    const m = line.match(/^(\d{15,16})\s+(.+?)\s+(\d{1,3}(?:\.\d{3})*)\s+(\d{1,3}(?:\.\d{3})*)\s+(.+?)\s+(true|false)$/i);
                    if (m) {
                        part2Rows.push({
                            npwp_lawan: m[1].trim(),
                            nama_lawan: m[2].trim(),
                            dpp: parseInt(m[3].replace(/\./g, ''), 10) || 0,
                            nominal_pph: parseInt(m[4].replace(/\./g, ''), 10) || 0,
                            fasilitas: m[5].trim(),
                            dilaporkan: m[6].toLowerCase() === 'true'
                        });
                    }
                });
            }
        }

        const totalRows = Math.max(part1Rows.length, part2Rows.length);
        if (totalRows === 0) return [];

        const merged = [];
        for (let i = 0; i < totalRows; i++) {
            const p1 = part1Rows[i] || {};
            const p2 = part2Rows[i] || {};
            merged.push({
                nomor_bpu: p1.nomor_bpu || ('BP21-' + (i + 1)),
                nama_lawan: p2.nama_lawan || '',
                npwp_lawan: p2.npwp_lawan || '',
                dpp: p2.dpp || 0,
                nominal_pph: p2.nominal_pph || 0,
                no_dokumen: [p1.kode_objek, p1.jenis_pajak_raw, p2.fasilitas].filter(Boolean).join(' • '),
                bulanNama: p1.bulanNama || '',
                tahun: p1.tahun || null,
                jenis_pajak_raw: p1.jenis_pajak_raw || '',
                kode_objek: p1.kode_objek || '',
                is_list_ia: true
            });
        }
        return merged;
    }

    async function parseCoretaxBpuPdfRows(file) {
        const fallbackRow = {
            nomor_bpu: extractNomorBpuFromFilename(file.name),
            nama_lawan: '',
            npwp_lawan: '',
            dpp: 0,
            nominal_pph: 0,
            no_dokumen: ''
        };

        if (!/\.pdf$/i.test(file.name)) return [fallbackRow];

        try {
            const pdfjs = await ensurePdfJsLoaded();
            const buf = await file.arrayBuffer();
            const pdf = await pdfjs.getDocument({ data: buf }).promise;

            // 1. Cek apakah file ini adalah PDF Export Lampiran LIST-IA Coretax (1 PDF berisi banyak baris karyawan)
            const listIaRows = await parseCoretaxListIaPdf(pdf);
            if (listIaRows.length > 0) {
                return listIaRows;
            }

            // 2. Jika bukan LIST-IA, parse sebagai 1 file PDF Bukti Potong (BPPU / BPMP) satuan
            let fullText = '';
            const maxPages = Math.min(pdf.numPages || 1, 2);
            for (let p = 1; p <= maxPages; p++) {
                const page = await pdf.getPage(p);
                const tc = await page.getTextContent();
                fullText += tc.items.map(it => it.str || '').join(' ') + '\n';
            }

            const norm = fullText.replace(/\s+/g, ' ').trim();

            const mNomor = norm.match(/\b([A-Z0-9]{8,14})\s+\d{2}-\d{4}\s+(?:TIDAK\s+FINAL|FINAL)/i);
            if (mNomor) fallbackRow.nomor_bpu = mNomor[1].toUpperCase();

            const mNpwp = norm.match(/A\.1\s+NPWP\s*\/\s*NIK\s*:\s*([0-9.\-]+)/i);
            if (mNpwp) fallbackRow.npwp_lawan = mNpwp[1].trim();

            const mNama = norm.match(/A\.2\s+NAMA\s*:\s*(.+?)\s+A\.3\s+NOMOR/i);
            if (mNama) fallbackRow.nama_lawan = mNama[1].trim();

            const mTax = norm.match(/\b\d{2}-\d{3}-\d{2}\b[\s\S]*?(\d{1,3}(?:\.\d{3})+)\s+(\d+(?:[.,]\d+)?)\s+(\d{1,3}(?:\.\d{3})+)/);
            if (mTax) {
                fallbackRow.dpp = parseInt(mTax[1].replace(/\./g, ''), 10) || 0;
                fallbackRow.nominal_pph = parseInt(mTax[3].replace(/\./g, ''), 10) || 0;
            }

            const mDok = norm.match(/B\.9\s+Nomor\s+Dokumen\s*:\s*([^\s]+(?:\s+[^\s]+){0,3}?)(?:\s+B\.10|\s+Untuk\s+Instansi)/i);
            if (mDok) fallbackRow.no_dokumen = mDok[1].trim();
        } catch (err) {
            // Fallback ke ekstrak nama file jika PDF tidak terbaca
        }

        return [fallbackRow];
    }

    function recalcBpuPreviewTotals() {
        let sumDpp = 0;
        let sumPph = 0;
        document.querySelectorAll('#bpu_upload_preview_body input[name^="dpp["]').forEach(function (el) {
            sumDpp += parseInt((el.value || '').replace(/[^0-9]/g, ''), 10) || 0;
        });
        document.querySelectorAll('#bpu_upload_preview_body input[name^="nominal_pph["]').forEach(function (el) {
            sumPph += parseInt((el.value || '').replace(/[^0-9]/g, ''), 10) || 0;
        });
        const elDpp = document.getElementById('bpu_preview_total_dpp');
        const elPph = document.getElementById('bpu_preview_total_pph');
        if (elDpp) elDpp.textContent = 'Rp ' + sumDpp.toLocaleString('id-ID');
        if (elPph) elPph.textContent = 'Rp ' + sumPph.toLocaleString('id-ID');
    }

    window.previewSelectedBpuFiles = async function (input) {
        const wrap = document.getElementById('bpu_upload_preview_wrap');
        const tbody = document.getElementById('bpu_upload_preview_body');
        const statusEl = document.getElementById('bpu_parse_status');
        if (!wrap || !tbody) return;

        const files = Array.from(input.files || []);
        if (files.length === 0) {
            wrap.classList.add('d-none');
            tbody.innerHTML = '';
            return;
        }

        wrap.classList.remove('d-none');
        if (statusEl) statusEl.classList.remove('d-none');

        const parsedPerFile = await Promise.all(files.map(f => parseCoretaxBpuPdfRows(f)));

        if (statusEl) statusEl.classList.add('d-none');

        const expandedRows = [];
        files.forEach(function (file, fileIdx) {
            const rows = parsedPerFile[fileIdx] || [];
            rows.forEach(function (parsed) {
                expandedRows.push({ file, fileIdx, parsed });
            });
        });

        tbody.innerHTML = expandedRows.map(function (entry, idx) {
            const parsed = entry.parsed || {};
            const dppFmt = parsed.dpp > 0 ? parsed.dpp.toLocaleString('id-ID') : '0';
            const pphFmt = parsed.nominal_pph > 0 ? parsed.nominal_pph.toLocaleString('id-ID') : '0';
            return `
                <tr>
                    <td class="text-center text-muted">${idx + 1}</td>
                    <td>
                        <input type="text" name="nomor_bpu[${idx}]" class="form-control form-control-sm font-monospace fw-bold text-info"
                               value="${escapeBpuHtml(parsed.nomor_bpu || '')}" required placeholder="Nomor Bukti Potong">
                        <input type="hidden" name="npwp_lawan[${idx}]" value="${escapeBpuHtml(parsed.npwp_lawan || '')}">
                        <input type="hidden" name="file_index[${idx}]" value="${entry.fileIdx}">
                    </td>
                    <td>
                        <input type="text" name="nama_lawan_transaksi[${idx}]" class="form-control form-control-sm"
                               value="${escapeBpuHtml(parsed.nama_lawan || '')}" placeholder="Nama karyawan / vendor">
                        ${parsed.npwp_lawan ? `<div class="fs-10 text-muted font-monospace mt-0.5">${escapeBpuHtml(parsed.npwp_lawan)}</div>` : ''}
                    </td>
                    <td>
                        <input type="text" name="dpp[${idx}]" class="form-control form-control-sm text-end font-monospace"
                               value="${escapeBpuHtml(dppFmt)}" placeholder="0" oninput="recalcBpuPreviewTotals()">
                    </td>
                    <td>
                        <input type="text" name="nominal_pph[${idx}]" class="form-control form-control-sm text-end font-monospace text-info fw-semibold"
                               value="${escapeBpuHtml(pphFmt)}" placeholder="0" oninput="recalcBpuPreviewTotals()">
                    </td>
                    <td>
                        <input type="text" name="keterangan[${idx}]" class="form-control form-control-sm mb-1"
                               value="${escapeBpuHtml(parsed.no_dokumen || '')}" placeholder="Kode objek / catatan">
                        <div class="fs-11 text-muted text-truncate" style="max-width: 220px;" title="${escapeBpuHtml(entry.file.name)}">
                            <i class="ri-file-pdf-line text-danger me-1"></i>${escapeBpuHtml(entry.file.name)}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        recalcBpuPreviewTotals();
    };

    window.openModalBpu = function (payload) {
        if (!payload) return;
        const form = document.getElementById('formUploadBpu');
        if (form) form.action = payload.store_url;

        const fileInput = document.getElementById('bpu_files_input');
        if (fileInput) fileInput.value = '';
        const previewWrap = document.getElementById('bpu_upload_preview_wrap');
        if (previewWrap) previewWrap.classList.add('d-none');
        const previewBody = document.getElementById('bpu_upload_preview_body');
        if (previewBody) previewBody.innerHTML = '';

        document.getElementById('bpu_info_jenis').textContent = payload.jenis_pajak || '-';
        document.getElementById('bpu_info_masa').textContent = (payload.masa || '-') + ' • ' + (payload.nomor_spt || '');
        document.getElementById('bpu_info_billing').textContent = payload.nomor_billing || '-';
        document.getElementById('bpu_info_nominal').textContent = 'Rp ' + Number(payload.nominal_pajak || 0).toLocaleString('id-ID');

        const items = Array.isArray(payload.items) ? payload.items : [];
        const isPph21Modal = /21\b/.test(String(payload.jenis_pajak || ''));
        document.getElementById('bpu_info_count').textContent = items.length + (isPph21Modal ? ' Karyawan' : ' BPU');

        const totalPphBpu = items.reduce((acc, it) => acc + Number(it.nominal_pph || 0), 0);
        const totalDppBpu = items.reduce((acc, it) => acc + Number(it.dpp || 0), 0);
        const compareEl = document.getElementById('bpu_sum_compare');
        if (compareEl) {
            compareEl.textContent = (totalDppBpu > 0 || totalPphBpu > 0)
                ? ('Total: DPP Rp ' + totalDppBpu.toLocaleString('id-ID') + ' • PPh Rp ' + totalPphBpu.toLocaleString('id-ID'))
                : '';
        }
        const syncForm = document.getElementById('formSyncBpuTotal');
        if (syncForm) {
            syncForm.action = payload.sync_url || '#';
            syncForm.classList.toggle('d-none', !(items.length > 0 && (totalPphBpu > 0 || totalDppBpu > 0)));
        }

        const tbody = document.getElementById('bpu_saved_tbody');
        if (tbody) {
            if (items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada Bukti Potong / Lampiran yang diunggah untuk SPT ini.</td></tr>';
            } else {
                tbody.innerHTML = items.map(function (it, idx) {
                    const dppText = Number(it.dpp || 0) > 0 ? ('Rp ' + Number(it.dpp).toLocaleString('id-ID')) : 'Rp 0';
                    const pphText = 'Rp ' + Number(it.nominal_pph || 0).toLocaleString('id-ID');
                    return `
                        <tr>
                            <td class="text-center text-muted">${idx + 1}</td>
                            <td><span class="badge font-monospace fs-12 px-2 py-1" style="background: rgba(99,102,241,0.16); color: #A5B4FC; border: 1px solid rgba(99,102,241,0.35);">${escapeBpuHtml(it.nomor_bpu)}</span></td>
                            <td>${escapeBpuHtml(it.nama_lawan_transaksi || '-')}</td>
                            <td class="text-end font-monospace text-white">${dppText}</td>
                            <td class="text-end font-monospace text-info">${pphText}</td>
                            <td class="fs-12 text-muted text-truncate" style="max-width: 220px;" title="${escapeBpuHtml(it.original_name)}">${escapeBpuHtml(it.original_name)}</td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="${it.dokumen_url}" target="_blank" class="btn btn-sm btn-outline-info py-1 px-2 fs-11">
                                        <i class="ri-file-pdf-line me-1"></i>Lihat PDF
                                    </a>
                                    ${@json(Auth::check() && Auth::user()->isOwner()) ? `
                                    <form method="POST" action="${it.delete_url}" class="d-inline" onsubmit="return confirm('Hapus Bukti Potong ${escapeBpuHtml(it.nomor_bpu)}?')">
                                        <input type="hidden" name="_token" value="${SPT_CSRF_TOKEN}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 fs-11" title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }
        }

        const modalEl = document.getElementById('modalKelolaBpu');
        if (modalEl) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    };
</script>
<script src="{{ asset('libs/sweetalert2/sweetalert2.min.js') }}"></script>
@endsection
