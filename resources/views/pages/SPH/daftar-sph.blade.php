@extends('layout.template')

@section('head')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<link href="{{ asset('libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

<style>
    /* ==========================================================================
       KPI STATISTIC CARDS (Selaras dengan Halaman SPB)
       ========================================================================== */
    .kpi-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2) !important;
        margin-bottom: 16px;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        border-color: #383E45 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3) !important;
    }
    .kpi-card__body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-height: 125px;
    }
    .kpi-card__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }
    .kpi-card__overline {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #94A3B8;
        line-height: 16px;
        margin: 0;
    }
    .kpi-card__icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background-color: var(--kpi-accent-subtle, rgba(99, 102, 241, 0.12));
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--kpi-accent, #818CF8);
        font-size: 21px;
        border: 1px solid var(--kpi-accent-border, rgba(99, 102, 241, 0.25));
    }
    .kpi-card__value {
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        color: #F8F9FA;
        margin: 0;
        font-variant-numeric: tabular-nums;
    }
    .kpi-card__footer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid #232A35;
    }
    .kpi-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 22px;
        padding: 0 8px;
        font-size: 11.5px;
        font-weight: 600;
        border-radius: 9999px;
        border: 1px solid var(--kpi-accent-border, rgba(99, 102, 241, 0.28));
        background-color: var(--kpi-accent-subtle, rgba(99, 102, 241, 0.12));
        color: var(--kpi-accent-text, #A5B4FC);
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .kpi-card__label {
        font-size: 12.5px;
        font-weight: 400;
        color: #94A3B8;
        margin: 0;
    }
    .kpi-card--brand {
        --kpi-accent: #6366F1;
        --kpi-accent-subtle: rgba(99, 102, 241, 0.12);
        --kpi-accent-border: rgba(99, 102, 241, 0.3);
        --kpi-accent-text: #A5B4FC;
    }
    .kpi-card--success {
        --kpi-accent: #10B981;
        --kpi-accent-subtle: rgba(16, 185, 129, 0.12);
        --kpi-accent-border: rgba(16, 185, 129, 0.3);
        --kpi-accent-text: #6EE7B7;
    }
    .kpi-card--warning {
        --kpi-accent: #F59E0B;
        --kpi-accent-subtle: rgba(245, 158, 11, 0.12);
        --kpi-accent-border: rgba(245, 158, 11, 0.3);
        --kpi-accent-text: #FCD34D;
    }

    /* Primary Button: Tambah SPH (identik dengan Tambah SPB) */
    .btn-create-sph {
        background-color: var(--brand, #6366F1) !important;
        border: 1px solid transparent !important;
        color: #FFFFFF !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        height: 38px !important;
        padding: 0 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.35) !important;
        transition: all 150ms ease !important;
        text-decoration: none !important;
    }
    .btn-create-sph:hover {
        background-color: var(--brand-hover, #4F46E5) !important;
        transform: translateY(-1px);
        color: #FFFFFF !important;
    }

    /* Table Container & Table Styling (identik dengan Halaman SPB) */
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
        width: 100% !important;
    }
    .table-custom thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        border-bottom: 1px solid #282E37 !important;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        font-weight: 600 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 16px !important;
        white-space: nowrap;
    }
    .table-custom tbody tr {
        border-bottom: 1px solid #21262D !important;
        transition: background-color 150ms ease !important;
    }
    .table-custom tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.02) !important;
    }
    .table-custom tbody tr.row-batal td {
        opacity: 0.68;
    }
    .table-custom tbody td {
        border: none !important;
        border-bottom: 1px solid #21262D !important;
        padding: 13px 16px !important;
        vertical-align: middle !important;
        font-size: 13.5px !important;
        color: #CBD5E1 !important;
    }
    .table-custom tbody tr:last-child td {
        border-bottom: none !important;
    }

    /* Badges & Cells (identik dengan Halaman SPB) */
    .badge-nomor-sph {
        display: inline-flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #E2E8F0 !important;
        border: 1px solid #334155 !important;
        font-weight: 500 !important;
        padding: 3px 9px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .badge-sph-aktif {
        display: inline-flex;
        align-items: center;
        background-color: rgba(16, 185, 129, 0.12) !important;
        color: #34D399 !important;
        border: 1px solid rgba(16, 185, 129, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
        white-space: nowrap;
    }
    .badge-sph-batal {
        display: inline-flex;
        align-items: center;
        background-color: rgba(239, 68, 68, 0.12) !important;
        color: #FCA5A5 !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
        white-space: nowrap;
    }
    .badge-sph-pending {
        display: inline-flex;
        align-items: center;
        background-color: rgba(245, 158, 11, 0.12) !important;
        color: #FCD34D !important;
        border: 1px solid rgba(245, 158, 11, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
        white-space: nowrap;
    }
    .badge-sph-unlock {
        display: inline-flex;
        align-items: center;
        background-color: rgba(56, 189, 248, 0.12) !important;
        color: #7DD3FC !important;
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
        white-space: nowrap;
    }
    .badge-sph-rejected {
        display: inline-flex;
        align-items: center;
        background-color: rgba(148, 163, 184, 0.12) !important;
        color: #CBD5E1 !important;
        border: 1px solid rgba(148, 163, 184, 0.3) !important;
        font-weight: 600 !important;
        padding: 4px 10px !important;
        border-radius: 6px !important;
        font-size: 11.5px !important;
        white-space: nowrap;
    }
    .cell-date {
        color: #CBD5E1 !important;
        font-size: 13px;
    }
    .cell-customer {
        color: #FFFFFF !important;
        font-weight: 600 !important;
    }
    .cell-perusahaan {
        color: #F1F5F9 !important;
        font-weight: 500 !important;
    }
    .sph-alasan-box {
        max-width: 230px;
        font-size: 12.5px;
        line-height: 1.45;
        color: #E2E8F0;
        white-space: normal;
    }

    /* Action button (Titik 3) & Dropdown (identik dengan Halaman SPB) */
    .btn-action-more {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #CBD5E1 !important;
        border-radius: 8px !important;
        width: 32px !important;
        height: 32px !important;
        padding: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        transition: all 150ms ease !important;
    }
    .btn-action-more:hover {
        background-color: #2D333B !important;
        border-color: #475569 !important;
        color: #FFFFFF !important;
    }
    .dropdown-menu-custom {
        background-color: #181E26 !important;
        border: 1px solid #383E45 !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5) !important;
        padding: 6px !important;
        min-width: 190px !important;
        z-index: 1080 !important;
    }
    .dropdown-menu-custom .dropdown-item {
        color: #CBD5E1 !important;
        border-radius: 6px !important;
        padding: 8px 12px !important;
        font-size: 13px !important;
        display: flex !important;
        align-items: center !important;
        transition: background-color 120ms ease !important;
        background: transparent;
        border: none;
        width: 100%;
        text-align: left;
    }
    .dropdown-menu-custom .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #FFFFFF !important;
    }
    .dropdown-menu-custom .dropdown-divider {
        border-top: 1px solid #282E37 !important;
        margin: 4px 0 !important;
    }

    /* Owner Pending Banner */
    .owner-pending-banner {
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.35);
        border-radius: 10px;
        padding: 12px 16px;
        color: #FDE68A;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    /* DataTables Dark Mode Customization (identik dengan Halaman SPB) */
    .dataTables_wrapper {
        padding: 14px 18px !important;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info {
        color: #94A3B8 !important;
        font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_length select {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #F8F9FA !important;
        border-radius: 6px !important;
        padding: 4px 10px !important;
        font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_filter input {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #F8F9FA !important;
        border-radius: 6px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        margin-left: 8px !important;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #6366F1 !important;
        outline: none;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25) !important;
    }
    .dataTables_wrapper .pagination .page-item .page-link {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #CBD5E1 !important;
        font-size: 13px !important;
        border-radius: 6px !important;
        margin: 0 2px !important;
    }
    .dataTables_wrapper .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
        background-color: #2D333B !important;
        color: #FFFFFF !important;
        border-color: #475569 !important;
    }
    .dataTables_wrapper .pagination .page-item.active .page-link {
        background-color: #6366F1 !important;
        border-color: #6366F1 !important;
        color: #FFFFFF !important;
    }
    .dataTables_wrapper .pagination .page-item.disabled .page-link {
        opacity: 0.35 !important;
        background-color: transparent !important;
    }

    /* SweetAlert Dark Mode */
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
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        {{-- Header Halaman & Tombol Tambah SPH (selaras dengan SPB) --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="mb-0" style="font-size: 20px; font-weight: 700; color: #F1F5F9; letter-spacing: -0.015em;">Daftar SPH</h4>
                            <span style="display:inline-flex;align-items:center;height:20px;padding:0 8px;font-size:11px;font-weight:600;border-radius:9999px;background:rgba(99,102,241,0.12);color:#A5B4FC;border:1px solid rgba(99,102,241,0.3);">Surat Penawaran Harga</span>
                        </div>
                        <p class="mb-0 mt-1" style="font-size: 13px; color: #94A3B8;">
                            @if($isOwner)
                                Daftar surat penawaran harga, persetujuan edit/pembatalan, dan cetak SPH
                            @else
                                Tambah dan cetak SPH. Untuk mengedit atau membatalkan SPH, ajukan permintaan ke Owner melalui WhatsApp.
                            @endif
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('sph.create') }}" class="btn-create-sph">
                            <i class="ri-add-line fs-18"></i>Tambah SPH
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if($isOwner && ($pendingRequestCount ?? 0) > 0)
            <div class="owner-pending-banner">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-notification-3-line fs-18"></i>
                    <span>Ada <strong>{{ $pendingRequestCount }}</strong> permintaan <strong>Edit / Pembatalan SPH</strong> dari tim yang menunggu persetujuan Owner.</span>
                </div>
                <span class="badge bg-warning text-dark">Menunggu Tinjauan</span>
            </div>
        @endif

        {{-- KPI Statistic Cards (selaras dengan SPB) --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="kpi-card kpi-card--brand">
                    <div class="kpi-card__body">
                        <div class="kpi-card__header">
                            <p class="kpi-card__overline">SPH Dibuat</p>
                            <div class="kpi-card__icon" aria-hidden="true">
                                <i class="ri-file-list-3-line"></i>
                            </div>
                        </div>
                        <p class="kpi-card__value">{{ $totalSph }}</p>
                        <div class="kpi-card__footer">
                            <span class="kpi-badge">{{ $totalSph }} SPH</span>
                            <p class="kpi-card__label">Total SPH Tercatat</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="kpi-card kpi-card--success">
                    <div class="kpi-card__body">
                        <div class="kpi-card__header">
                            <p class="kpi-card__overline">SPH Bulan Ini</p>
                            <div class="kpi-card__icon" aria-hidden="true">
                                <i class="ri-checkbox-circle-line"></i>
                            </div>
                        </div>
                        <p class="kpi-card__value">{{ $sphBulanIni }}</p>
                        <div class="kpi-card__footer">
                            <span class="kpi-badge">{{ $sphBulanIni }} SPH</span>
                            <p class="kpi-card__label">Periode {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM YYYY') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="kpi-card kpi-card--warning">
                    <div class="kpi-card__body">
                        <div class="kpi-card__header">
                            <p class="kpi-card__overline">{{ $isOwner ? 'Permintaan Pending' : 'Total Lampiran / Item' }}</p>
                            <div class="kpi-card__icon" aria-hidden="true">
                                <i class="{{ $isOwner ? 'ri-time-line' : 'ri-file-text-line' }}"></i>
                            </div>
                        </div>
                        <p class="kpi-card__value">{{ $isOwner ? ($pendingRequestCount ?? 0) : $totalSph }}</p>
                        <div class="kpi-card__footer">
                            <span class="kpi-badge">{{ $isOwner ? ($pendingRequestCount ?? 0) . ' Request' : $totalSph . ' Surat' }}</span>
                            <p class="kpi-card__label">{{ $isOwner ? 'Menunggu Persetujuan Owner' : 'Siap Dicetak' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Container Card (identik dengan Halaman SPB) --}}
        <div class="row">
            <div class="col-12">
                <div class="table-container-card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-file-text-line text-primary fs-18"></i>
                            <h5 class="card-title mb-0 fs-15 text-white fw-semibold">Riwayat Surat Penawaran Harga (SPH)</h5>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table id="sphTable" class="table table-custom align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 50px;" class="text-center">No.</th>
                                        <th scope="col">Nomor SPH</th>
                                        <th scope="col">Tanggal Surat</th>
                                        <th scope="col">Kepada Yth. / Instansi</th>
                                        <th scope="col">Perihal</th>
                                        <th scope="col" class="text-center">Rincian</th>
                                        <th scope="col" style="white-space: nowrap;">Status</th>
                                        @if($isOwner)
                                            <th scope="col">Alasan</th>
                                        @endif
                                        <th scope="col" class="text-center" style="width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sphList as $idx => $row)
                                        @php
                                            $isBatal = ($row->status ?? 'Aktif') === 'Batal';
                                            $unlockExpiresAt = ($row->approval === 'Unlock' && !empty($row->approved_at))
                                                ? \Carbon\Carbon::parse($row->approved_at)->addHours(\App\Http\Controllers\SphController::EDIT_UNLOCK_HOURS)
                                                : null;
                                            $isUnlocked = !$isBatal && $unlockExpiresAt && $unlockExpiresAt->gt(now());
                                            $isPending = ($row->request_status ?? null) === 'Pending';
                                            $isRejected = ($row->request_status ?? null) === 'Rejected' && !$isBatal && !$isUnlocked;
                                            $requesterName = optional($row->requester)->nama ?? optional($row->requester)->name ?? null;
                                        @endphp
                                        <tr class="{{ $isBatal ? 'row-batal' : '' }}">
                                            <td class="text-center text-muted fw-semibold">{{ $idx + 1 }}</td>
                                            <td>
                                                <span class="badge-nomor-sph">{{ $row->nomor_sph }}</span>
                                            </td>
                                            <td>
                                                <span class="cell-date">{{ optional($row->tanggal_sph)->locale('id')->isoFormat('DD MMMM YYYY') }}</span>
                                            </td>
                                            <td>
                                                <div class="cell-customer">{{ $row->tujuan_instansi }}</div>
                                                @if(!empty($row->tujuan_nama))
                                                    <div class="text-muted" style="font-size: 12px;">{{ $row->tujuan_nama }}</div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="cell-perusahaan">{{ $row->perihal }}</span>
                                            </td>
                                            <td class="text-center text-nowrap">
                                                @if($row->items_count > 0)
                                                    <span class="badge-nomor-sph">{{ $row->items_count }} Item</span>
                                                @elseif(stripos((string) $row->pembuka, '<table') !== false)
                                                    <span class="badge-nomor-sph">Tabel Rich Text</span>
                                                @else
                                                    <span class="badge-nomor-sph">Narasi Surat</span>
                                                @endif
                                                @if($row->images_count > 0)
                                                    <span class="badge-nomor-sph ms-1">{{ $row->images_count }} Lampiran</span>
                                                @endif
                                            </td>
                                            <td style="white-space: nowrap;">
                                                @if($isBatal)
                                                    <span class="badge-sph-batal">
                                                        <i class="ri-close-circle-line me-1"></i>Batal
                                                    </span>
                                                @elseif($isPending)
                                                    <span class="badge-sph-pending">
                                                        <i class="ri-time-line me-1"></i>{{ $row->request_type === 'batal' ? 'Request Batal' : 'Request Edit' }}
                                                    </span>
                                                @elseif($isUnlocked)
                                                    <span class="badge-sph-unlock" data-unlock-until="{{ $unlockExpiresAt->timestamp * 1000 }}">
                                                        <i class="ri-lock-unlock-line me-1"></i>Edit s/d {{ $unlockExpiresAt->format('H:i') }}
                                                    </span>
                                                @elseif($isRejected)
                                                    <span class="badge-sph-rejected">
                                                        <i class="ri-close-line me-1"></i>Request Ditolak
                                                    </span>
                                                @else
                                                    <span class="badge-sph-aktif">
                                                        <i class="ri-checkbox-circle-line me-1"></i>Aktif
                                                    </span>
                                                @endif
                                            </td>

                                            @if($isOwner)
                                                <td>
                                                    <div class="sph-alasan-box">
                                                        @if($isPending && $row->request_type === 'batal')
                                                            <span class="badge bg-danger-subtle text-danger mb-1">Request Batal</span>
                                                            <div>{{ $row->request_reason ?: '-' }}</div>
                                                            @if($requesterName)
                                                                <small class="text-muted">Oleh: {{ $requesterName }}</small>
                                                            @endif
                                                        @elseif($isPending && $row->request_type === 'edit')
                                                            <span class="badge bg-warning-subtle text-warning mb-1">Request Edit</span>
                                                            <div class="text-muted">Permintaan izin edit (tanpa alasan)</div>
                                                            @if($requesterName)
                                                                <small class="text-muted">Oleh: {{ $requesterName }}</small>
                                                            @endif
                                                        @elseif($isBatal && !empty($row->alasan_batal))
                                                            <span class="badge bg-danger-subtle text-danger mb-1">Dibatalkan</span>
                                                            <div>{{ $row->alasan_batal }}</div>
                                                        @elseif(!empty($row->request_reason))
                                                            <div>{{ $row->request_reason }}</div>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </div>
                                                </td>
                                            @endif

                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-action-more" type="button" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Menu Aksi">
                                                        <i class="ri-more-fill fs-16"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                                        <li>
                                                            <a class="dropdown-item" target="_blank" href="{{ route('sph.cetak', $row->id) }}">
                                                                <i class="ri-printer-line text-info fs-15 me-2"></i>Cetak SPH
                                                            </a>
                                                        </li>

                                                        @php $isDevSph = Auth::check() && Auth::user()->isDeveloper(); @endphp
                                                        @if($isOwner)
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('sph.approval.page', $row->id) }}">
                                                                    <i class="ri-shield-check-line text-primary fs-15 me-2"></i>{{ $isPending ? 'Tinjau Request' : 'Approval & Batal' }}
                                                                </a>
                                                            </li>

                                                            @if(!$isBatal)
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ route('sph.edit', $row->id) }}">
                                                                        <i class="ri-edit-line text-warning fs-15 me-2"></i>Edit SPH
                                                                    </a>
                                                                </li>
                                                            @endif

                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <form action="{{ route('sph.destroy', $row->id) }}" method="POST" class="m-0 form-delete-sph">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button" class="dropdown-item text-danger btn-delete-sph" data-nomor="{{ $row->nomor_sph }}">
                                                                        <i class="ri-delete-bin-line fs-15 me-2 text-danger"></i>Hapus
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endif
                                                        @if(!$isOwner || $isDevSph)
                                                            @if(!$isBatal)
                                                                @if($isDevSph)
                                                                    <li><hr class="dropdown-divider"></li>
                                                                @endif
                                                                @if($isUnlocked && !$isDevSph)
                                                                    <li>
                                                                        <a class="dropdown-item" href="{{ route('sph.edit', $row->id) }}">
                                                                            <i class="ri-edit-line text-warning fs-15 me-2"></i>Edit SPH
                                                                        </a>
                                                                    </li>
                                                                @else
                                                                    <li>
                                                                        <button type="button"
                                                                            class="dropdown-item btn-request-edit-sph"
                                                                            data-id="{{ $row->id }}"
                                                                            data-nomor="{{ $row->nomor_sph }}"
                                                                            data-url="{{ route('sph.request-edit', $row->id) }}">
                                                                            <i class="ri-whatsapp-line text-success fs-15 me-2"></i>Request Edit (WA)
                                                                        </button>
                                                                    </li>
                                                                @endif

                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger btn-request-batal-sph"
                                                                        data-id="{{ $row->id }}"
                                                                        data-nomor="{{ $row->nomor_sph }}"
                                                                        data-url="{{ route('sph.request-batal', $row->id) }}">
                                                                        <i class="ri-whatsapp-line text-danger fs-15 me-2"></i>Request Batal (WA)
                                                                    </button>
                                                                </li>
                                                            @endif
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $isOwner ? 9 : 8 }}" class="text-center py-5 text-muted">
                                                <i class="ri-file-text-line fs-28 d-block mb-2"></i>
                                                Belum ada Surat Penawaran Harga (SPH). Klik <strong>Tambah SPH</strong> untuk membuat surat pertama.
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

    </div>
</div>
@endsection

@section('plugins')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
$(document).ready(function () {
    const CSRF_TOKEN = @json(csrf_token());
    const OWNER_WA_DISPLAY = @json(\App\Http\Controllers\SphController::OWNER_WA_NUMBER);

    @if($sphList->count() > 0)
    $('#sphTable').DataTable({
        pageLength: 25,
        order: [],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ SPH',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data SPH tidak ditemukan',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
    @endif

    // Hapus permanen (Hanya Owner)
    $(document).on('click', '.btn-delete-sph', function () {
        const form = $(this).closest('form');
        const nomor = $(this).data('nomor') || 'SPH ini';
        Swal.fire({
            icon: 'warning',
            title: 'Hapus Surat SPH?',
            text: 'Surat ' + nomor + ' beserta rincian & lampirannya akan dihapus permanen.',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#383E45',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    // Request Edit ke Owner via WA (tanpa perlu alasan)
    $(document).on('click', '.btn-request-edit-sph', async function () {
        const btn = $(this);
        const url = btn.data('url');
        const nomor = btn.data('nomor') || 'SPH ini';

        const confirmRes = await Swal.fire({
            icon: 'question',
            title: 'Kirim Request Edit ke Owner?',
            html: 'Permintaan izin edit untuk <strong>' + $('<div>').text(nomor).html() + '</strong> akan dicatat dan langsung membuka WhatsApp Owner (<strong>+' + OWNER_WA_DISPLAY + '</strong>) beserta link persetujuan.',
            showCancelButton: true,
            confirmButtonColor: '#10B981',
            cancelButtonColor: '#383E45',
            confirmButtonText: 'Kirim ke WhatsApp Owner',
            cancelButtonText: 'Batal'
        });

        if (!confirmRes.isConfirmed) return;

        const waWin = window.open('about:blank', '_blank');
        btn.prop('disabled', true);

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({})
            });
            const data = await res.json();

            if (res.ok && data.status === 'already_unlocked' && data.edit_url) {
                if (waWin) waWin.close();
                window.location.href = data.edit_url;
                return;
            }

            if (res.ok && data.status === 'success' && data.wa_url) {
                if (waWin) {
                    waWin.location.href = data.wa_url;
                } else {
                    window.open(data.wa_url, '_blank');
                }
                await Swal.fire({
                    icon: 'success',
                    title: 'Request Edit Terkirim',
                    html: 'Permintaan edit telah dicatat. Jika WhatsApp tidak terbuka otomatis, klik tombol di bawah.<br><a href="' + data.wa_url + '" target="_blank" class="btn btn-success btn-sm mt-3"><i class="ri-whatsapp-line me-1"></i>Buka WhatsApp Owner</a>',
                    confirmButtonColor: '#6366F1',
                    confirmButtonText: 'OK'
                });
                window.location.reload();
            } else {
                if (waWin) waWin.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (data && data.message) ? data.message : 'Gagal mengirim permintaan edit.'
                });
            }
        } catch (err) {
            if (waWin) waWin.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan koneksi saat mengirim request.'
            });
        } finally {
            btn.prop('disabled', false);
        }
    });

    // Request Batal ke Owner via WA (wajib menyertakan alasan)
    $(document).on('click', '.btn-request-batal-sph', async function () {
        const btn = $(this);
        const url = btn.data('url');
        const nomor = btn.data('nomor') || 'SPH ini';

        const modalRes = await Swal.fire({
            icon: 'warning',
            title: 'Request Pembatalan SPH',
            html: 'Masukkan alasan mengapa surat <strong>' + $('<div>').text(nomor).html() + '</strong> ingin dibatalkan. Permintaan akan dikirim ke WhatsApp Owner (<strong>+' + OWNER_WA_DISPLAY + '</strong>) beserta link persetujuan.',
            input: 'textarea',
            inputLabel: 'Alasan Pembatalan (Wajib diisi)',
            inputPlaceholder: 'Contoh: Klien membatalkan pesanan / Revisi total penawaran...',
            inputAttributes: {
                'aria-label': 'Alasan Pembatalan',
                rows: 3
            },
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#383E45',
            confirmButtonText: 'Kirim Request Batal ke WA',
            cancelButtonText: 'Batal',
            preConfirm: (val) => {
                const trimmed = (val || '').trim();
                if (trimmed.length < 3) {
                    Swal.showValidationMessage('Alasan pembatalan wajib diisi (minimal 3 karakter).');
                    return false;
                }
                return trimmed;
            }
        });

        if (!modalRes.isConfirmed || !modalRes.value) return;

        const waWin = window.open('about:blank', '_blank');
        btn.prop('disabled', true);

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({ alasan: modalRes.value })
            });
            const data = await res.json();

            if (res.ok && data.status === 'success' && data.wa_url) {
                if (waWin) {
                    waWin.location.href = data.wa_url;
                } else {
                    window.open(data.wa_url, '_blank');
                }
                await Swal.fire({
                    icon: 'success',
                    title: 'Request Pembatalan Terkirim',
                    html: 'Alasan pembatalan telah dicatat untuk Owner. Jika WhatsApp tidak terbuka otomatis, klik tombol di bawah.<br><a href="' + data.wa_url + '" target="_blank" class="btn btn-success btn-sm mt-3"><i class="ri-whatsapp-line me-1"></i>Buka WhatsApp Owner</a>',
                    confirmButtonColor: '#6366F1',
                    confirmButtonText: 'OK'
                });
                window.location.reload();
            } else {
                if (waWin) waWin.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: (data && data.message) ? data.message : 'Gagal mengirim permintaan pembatalan.'
                });
            }
        } catch (err) {
            if (waWin) waWin.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan koneksi saat mengirim request.'
            });
        } finally {
            btn.prop('disabled', false);
        }
    });
});
</script>
@endsection
