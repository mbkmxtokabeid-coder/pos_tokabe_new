@extends('layout.template')

@section('head')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<style>
    .kpi-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2) !important;
        margin-bottom: 16px;
    }
    .kpi-card__body {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .kpi-card__overline {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #94A3B8;
        margin: 0 0 6px;
    }
    .kpi-card__value {
        font-size: 26px;
        font-weight: 700;
        color: #F8F9FA;
        margin: 0;
        font-variant-numeric: tabular-nums;
    }
    .kpi-card__icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        background: rgba(99, 102, 241, 0.14);
        color: #818CF8;
        border: 1px solid rgba(99, 102, 241, 0.28);
    }
    .btn-create-spl {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 38px;
        padding: 0 18px;
        background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
        color: #FFFFFF !important;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.35);
    }
    .btn-create-spl:hover {
        filter: brightness(1.08);
        color: #FFFFFF !important;
    }
    .table-container-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        overflow: hidden;
    }
    .table-container-card .card-header {
        background: #161B22 !important;
        border-bottom: 1px solid #282E37 !important;
        padding: 16px 20px !important;
    }
    .spl-table {
        width: 100% !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        margin: 0 !important;
    }
    .spl-table thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        padding: 12px 14px !important;
        border-bottom: 1px solid #282E37 !important;
        border-top: none !important;
    }
    .spl-table tbody td {
        background-color: #161B22 !important;
        color: #E2E8F0 !important;
        font-size: 13.5px !important;
        padding: 13px 14px !important;
        border-bottom: 1px solid #21262D !important;
        vertical-align: middle !important;
    }
    .spl-table tbody tr:hover td {
        background-color: rgba(255, 255, 255, 0.025) !important;
    }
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
        padding: 4px 28px 4px 10px !important;
        min-width: 68px !important;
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
    .dataTables_wrapper .pagination .page-item .page-link {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #CBD5E1 !important;
        font-size: 13px !important;
        border-radius: 6px !important;
        margin: 0 2px !important;
    }
    .dataTables_wrapper .pagination .page-item.active .page-link {
        background-color: #6366F1 !important;
        border-color: #6366F1 !important;
        color: #FFFFFF !important;
    }
    .reason-box {
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.25);
        border-radius: 8px;
        padding: 7px 10px;
        font-size: 12px;
        line-height: 1.45;
    }
    .reason-box.is-approved {
        background: rgba(16, 185, 129, 0.08);
        border-color: rgba(16, 185, 129, 0.28);
    }
    .reason-box.is-rejected {
        background: rgba(239, 68, 68, 0.08);
        border-color: rgba(239, 68, 68, 0.28);
    }
    .btn-spl-edit {
        background: rgba(99, 102, 241, 0.14) !important;
        color: #A5B4FC !important;
        border: 1px solid rgba(99, 102, 241, 0.35) !important;
        border-radius: 6px !important;
        transition: all 0.15s ease;
    }
    .btn-spl-edit:hover {
        background: #6366F1 !important;
        color: #FFFFFF !important;
        border-color: #6366F1 !important;
    }
    .btn-spl-edit-approved {
        background: #4F46E5 !important;
        color: #FFFFFF !important;
        border: 1px solid #6366F1 !important;
        border-radius: 6px !important;
    }
    .btn-spl-edit-approved:hover {
        background: #4338CA !important;
        color: #FFFFFF !important;
    }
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
        min-width: 175px !important;
        z-index: 1050 !important;
    }
    .dropdown-menu-custom .dropdown-item {
        color: #CBD5E1 !important;
        border-radius: 6px !important;
        padding: 8px 12px !important;
        font-size: 13px !important;
        display: flex !important;
        align-items: center !important;
        transition: background-color 120ms ease !important;
    }
    .dropdown-menu-custom .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.06) !important;
        color: #FFFFFF !important;
    }
    .dropdown-menu-custom .dropdown-divider {
        border-top: 1px solid #282E37 !important;
        margin: 4px 0 !important;
    }
    #btnSubmitCancelReq {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 18px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        white-space: nowrap !important;
        font-size: 13.5px !important;
        line-height: 1 !important;
        box-sizing: border-box !important;
    }
    .swal2-popup .swal2-input-label {
        color: #E2E8F0 !important;
    }
    .swal2-popup .swal2-textarea {
        background-color: #212529 !important;
        color: #F8FAFC !important;
        border: 1px solid #475569 !important;
    }
    .swal2-popup .swal2-textarea::placeholder {
        color: #94A3B8 !important;
    }
    #modalRequestCancelSpl .form-control,
    #modalRequestCancelSpl textarea {
        background-color: #212529 !important;
        border: 1px solid #475569 !important;
        color: #F8FAFC !important;
    }
    #modalRequestCancelSpl textarea::placeholder {
        color: #94A3B8 !important;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="mb-0" style="font-size: 20px; font-weight: 700; color: #F1F5F9;">Daftar SPL</h4>
                            <span style="display:inline-flex;align-items:center;height:20px;padding:0 8px;font-size:11px;font-weight:600;border-radius:9999px;background:rgba(99,102,241,0.12);color:#A5B4FC;border:1px solid rgba(99,102,241,0.3);">Surat Penawaran Lokasi</span>
                        </div>
                        <p class="mb-0 mt-1" style="font-size: 13px; color: #94A3B8;">
                            @if($isOwner)
                                Kelola, tinjau request edit/batal, dan cetak Surat Penawaran Lokasi
                            @else
                                Tambah dan cetak SPL. Untuk edit atau batal, ajukan request persetujuan ke Owner via WhatsApp.
                            @endif
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('spl.create') }}" class="btn-create-spl">
                            <i class="ri-add-line fs-18"></i> Tambah SPL
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="{{ $isOwner ? 'col-md-4' : 'col-md-6' }}">
                <div class="kpi-card">
                    <div class="kpi-card__body">
                        <div>
                            <p class="kpi-card__overline">Total Dokumen SPL</p>
                            <p class="kpi-card__value">{{ $totalSpl }}</p>
                        </div>
                        <div class="kpi-card__icon">
                            <i class="ri-map-pin-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="{{ $isOwner ? 'col-md-4' : 'col-md-6' }}">
                <div class="kpi-card">
                    <div class="kpi-card__body">
                        <div>
                            <p class="kpi-card__overline">SPL Bulan Ini</p>
                            <p class="kpi-card__value">{{ $splBulanIni }}</p>
                        </div>
                        <div class="kpi-card__icon" style="background: rgba(16, 185, 129, 0.14); color: #34D399; border-color: rgba(16, 185, 129, 0.28);">
                            <i class="ri-calendar-check-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            @if($isOwner)
            <div class="col-md-4">
                <div class="kpi-card">
                    <div class="kpi-card__body">
                        <div>
                            <p class="kpi-card__overline">Request Menunggu Persetujuan</p>
                            <p class="kpi-card__value">{{ $pendingRequestsCount }}</p>
                        </div>
                        <div class="kpi-card__icon" style="background: rgba(245, 158, 11, 0.14); color: #FBBF24; border-color: rgba(245, 158, 11, 0.28);">
                            <i class="ri-shield-user-line"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="table-container-card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="mb-0 text-white fw-semibold" style="font-size: 15px;">
                    <i class="ri-file-list-3-line me-1 text-primary"></i> Riwayat Surat Penawaran Lokasi (SPL)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="splTable" class="table spl-table align-middle">
                        <thead>
                            <tr>
                                <th style="width: 45px;" class="text-center">No</th>
                                <th>Nomor SPL</th>
                                <th>Tanggal</th>
                                <th>Hal</th>
                                <th>Kepada Yth.</th>
                                <th>Status</th>
                                @if($isOwner)
                                    <th style="min-width: 220px;">Alasan Batal</th>
                                @else
                                    <th style="width: 145px;" class="text-center">Status Akses</th>
                                @endif
                                <th style="width: 90px;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($splList as $idx => $item)
                                @php
                                    $isBatal = ($item->status ?? 'Aktif') === 'Batal';
                                    $isUnlockedEdit = ($item->approval === 'Unlock' && $item->request_status === 'approved' && $item->request_type === 'edit');
                                    $isUnlockedCancel = ($item->approval === 'Unlock' && $item->request_status === 'approved' && $item->request_type === 'cancel');
                                    $isPending = ($item->request_status === 'pending');
                                    $isRejected = ($item->request_status === 'rejected');
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td class="fw-semibold text-white">
                                        {{ $item->nomor_spl }}
                                        @if($item->nama_penandatangan)
                                            <small class="text-muted d-block fw-normal">TTD: {{ $item->nama_penandatangan }}</small>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('DD MMM YYYY') }}</td>
                                    <td>{{ $item->hal }}</td>
                                    <td style="max-width: 210px;">
                                        <div class="text-truncate" title="{{ $item->kepada_yth }}">
                                            {{ \Illuminate\Support\Str::limit(str_replace(["\r\n", "\n"], ' — ', $item->kepada_yth), 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($isBatal)
                                            <span class="badge bg-danger">Batal</span>
                                        @else
                                            <span class="badge bg-success">Aktif</span>
                                        @endif
                                    </td>

                                    @if($isOwner)
                                        <td>
                                            @if($isBatal && !empty($item->request_reason))
                                                <div style="color: #F8FAFC !important; font-size: 13px; line-height: 1.45; font-weight: 500;">
                                                    {{ $item->request_reason }}
                                                </div>
                                            @else
                                                <span style="color: #94A3B8;">-</span>
                                            @endif
                                        </td>
                                    @else
                                        <td class="text-center">
                                            @if($isBatal)
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @elseif($isUnlockedEdit)
                                                <span class="badge bg-success"><i class="ri-lock-unlock-line me-1"></i>Edit Disetujui</span>
                                            @elseif($isUnlockedCancel)
                                                <span class="badge bg-danger"><i class="ri-lock-unlock-line me-1"></i>Batal Disetujui</span>
                                            @elseif($isPending)
                                                <span class="badge bg-warning text-dark"><i class="ri-time-line me-1"></i>Menunggu Owner</span>
                                            @elseif($isRejected)
                                                <span class="badge bg-secondary"><i class="ri-close-circle-line me-1"></i>Ditolak</span>
                                            @else
                                                <span class="badge bg-dark border border-secondary text-muted"><i class="ri-lock-line me-1"></i>Terkunci</span>
                                            @endif
                                        </td>
                                    @endif

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-action-more" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Aksi">
                                                <i class="ri-more-fill fs-16"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                                <li>
                                                    <a class="dropdown-item" target="_blank" href="{{ route('spl.cetak', $item->id) }}">
                                                        <i class="ri-printer-line text-primary fs-15 me-2"></i>Cetak SPL
                                                    </a>
                                                </li>

                                                @if(!$isBatal)
                                                    @php $isDevSpl = Auth::check() && Auth::user()->isDeveloper(); @endphp
                                                    @if($isOwner)
                                                        <li>
                                                            <a class="dropdown-item" href="{{ route('spl.edit', $item->id) }}">
                                                                <i class="ri-edit-line text-info fs-15 me-2"></i>Edit SPL
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <form id="cancelSpl{{ $item->id }}" action="{{ route('spl.cancel', $item->id) }}" method="POST" class="m-0">
                                                                @csrf
                                                                <input type="hidden" name="alasan_batal" id="alasanBatalInput{{ $item->id }}" value="">
                                                                <button class="dropdown-item text-danger" type="button" onclick="confirmOwnerCancelSpl('{{ e($item->nomor_spl) }}', {{ $item->id }})">
                                                                    <i class="ri-close-circle-line text-danger fs-15 me-2"></i>Batal SPL
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if(!$isOwner || $isDevSpl)
                                                        @if($isDevSpl)
                                                            <li><hr class="dropdown-divider"></li>
                                                        @endif
                                                        @if($isUnlockedEdit && !$isDevSpl)
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('spl.edit', $item->id) }}">
                                                                    <i class="ri-edit-line text-success fs-15 me-2"></i>Edit SPL
                                                                </a>
                                                            </li>
                                                        @else
                                                            <li>
                                                                <button class="dropdown-item" type="button" onclick="submitEditRequestDirect({{ $item->id }}, '{{ e($item->nomor_spl) }}')">
                                                                    <i class="ri-lock-2-line text-info fs-15 me-2"></i>Request Edit (WA)
                                                                </button>
                                                            </li>
                                                        @endif
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <button class="dropdown-item text-danger" type="button" onclick="openCancelRequestModal({{ $item->id }}, '{{ e($item->nomor_spl) }}')">
                                                                <i class="ri-close-circle-line text-danger fs-15 me-2"></i>Request Batal (WA)
                                                            </button>
                                                        </li>
                                                    @endif
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL REQUEST BATAL KE OWNER VIA WHATSAPP (WAJIB ALASAN) --}}
@if(!$isOwner || (Auth::check() && Auth::user()->isDeveloper()))
<div class="modal fade" id="modalRequestCancelSpl" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #161B22; border: 1px solid #30363D; color: #F1F5F9;">
            <div class="modal-header" style="border-bottom: 1px solid #282E37;">
                <h5 class="modal-title fw-bold text-white">
                    <i class="ri-whatsapp-line text-success me-1"></i> Request Pembatalan SPL
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formRequestCancelSpl">
                @csrf
                <input type="hidden" id="req_spl_id" value="">
                <div class="modal-body">
                    <div class="mb-3 p-2 rounded" style="background: #1F242D; border: 1px solid #2D333B;">
                        <small class="text-muted d-block">Nomor SPL</small>
                        <strong id="req_spl_nomor" class="text-white">-</strong>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold" style="color: #F8FAFC !important;">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="req_reason" name="request_reason" rows="4"
                            placeholder="Tuliskan alasan mengapa SPL ini perlu dibatalkan..."
                            style="background:#212529 !important; border-color:#475569 !important; color:#F8FAFC !important;" required></textarea>
                        <small class="d-block mt-1" style="color: #CBD5E1 !important;">Alasan ini akan tampil di kolom Alasan Batal Owner setelah disetujui dan dikirim otomatis beserta link persetujuan ke WhatsApp Owner.</small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #282E37;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" id="btnSubmitCancelReq" class="btn btn-danger fw-semibold">
                        <i class="ri-whatsapp-line me-1"></i> Kirim Request Batal &amp; Buka WA
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('plugins')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#splTable').DataTable({
            order: [],
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data SPL tidak ditemukan",
                paginate: { next: "Berikutnya", previous: "Sebelumnya" }
            }
        });
    });

    function confirmOwnerCancelSpl(noSpl, id) {
        Swal.fire({
            title: 'Batalkan SPL ' + noSpl + '?',
            input: 'textarea',
            inputLabel: 'Alasan Pembatalan (Wajib)',
            inputPlaceholder: 'Tuliskan alasan mengapa SPL ini dibatalkan...',
            inputAttributes: { 'aria-label': 'Alasan Pembatalan' },
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#212529',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Batalkan SPL',
            inputValidator: (value) => {
                if (!value || value.trim().length < 3) {
                    return 'Alasan pembatalan wajib diisi (minimal 3 karakter)!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('alasanBatalInput' + id).value = result.value.trim();
                document.getElementById('cancelSpl' + id).submit();
            }
        });
    }

    function confirmCancelSpl(noSpl, id) {
        Swal.fire({
            title: 'Batalkan SPL?',
            text: 'Apakah Anda yakin ingin membatalkan SPL ' + noSpl + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#212529',
            cancelButtonText: 'Tidak',
            confirmButtonText: 'Ya, Batalkan'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancelSpl' + id).submit();
            }
        });
    }

    @if(!$isOwner || (Auth::check() && Auth::user()->isDeveloper()))
    let cancelModalInstance = null;

    function sendSplRequest(splId, reqType, reason) {
        return fetch(`{{ url('/spl-request') }}/${splId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                request_type: reqType,
                request_reason: reason || ''
            })
        }).then((res) => res.json());
    }

    // Request EDIT langsung tanpa alasan
    function submitEditRequestDirect(splId, nomorSpl) {
        Swal.fire({
            title: 'Request Edit ke Owner?',
            text: 'Permintaan buka akses Edit untuk SPL ' + nomorSpl + ' akan langsung dikirim ke WhatsApp Owner.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10B981',
            cancelButtonColor: '#212529',
            cancelButtonText: 'Batal',
            confirmButtonText: 'Ya, Kirim ke WA Owner'
        }).then((result) => {
            if (!result.isConfirmed) return;

            sendSplRequest(splId, 'edit', '')
                .then((data) => {
                    if (data.status === 'success' && data.wa_url) {
                        window.open(data.wa_url, '_blank', 'noopener,noreferrer');
                        Swal.fire({
                            icon: 'success',
                            title: 'Request Edit Terkirim',
                            text: 'WhatsApp Owner telah dibuka. Menunggu persetujuan Owner.',
                            timer: 1800,
                            showConfirmButton: false
                        }).then(() => window.location.reload());
                    } else {
                        throw new Error(data.message || 'Gagal mengirim request.');
                    }
                })
                .catch((err) => {
                    Swal.fire('Gagal', err.message || 'Terjadi kesalahan saat mengirim request.', 'error');
                });
        });
    }

    // Request BATAL wajib isi alasan
    function openCancelRequestModal(splId, nomorSpl) {
        document.getElementById('req_spl_id').value = splId;
        document.getElementById('req_spl_nomor').textContent = nomorSpl;
        document.getElementById('req_reason').value = '';

        const modalEl = document.getElementById('modalRequestCancelSpl');
        cancelModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        cancelModalInstance.show();
    }

    document.getElementById('formRequestCancelSpl').addEventListener('submit', function (e) {
        e.preventDefault();
        const splId = document.getElementById('req_spl_id').value;
        const reason = document.getElementById('req_reason').value.trim();

        if (reason.length < 3) {
            Swal.fire('Alasan Wajib Diisi', 'Mohon isi alasan pembatalan minimal 3 karakter.', 'warning');
            return;
        }

        const btn = document.getElementById('btnSubmitCancelReq');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border" style="width:14px;height:14px;border-width:2px;"></span><span>Mengirim...</span>';

        sendSplRequest(splId, 'cancel', reason)
            .then((data) => {
                if (data.status === 'success' && data.wa_url) {
                    if (cancelModalInstance) cancelModalInstance.hide();
                    window.open(data.wa_url, '_blank', 'noopener,noreferrer');
                    Swal.fire({
                        icon: 'success',
                        title: 'Request Batal Terkirim',
                        text: 'Alasan telah dicatat dan WhatsApp Owner dibuka.',
                        timer: 1800,
                        showConfirmButton: false
                    }).then(() => window.location.reload());
                } else {
                    throw new Error(data.message || 'Gagal mengirim request.');
                }
            })
            .catch((err) => {
                Swal.fire('Gagal', err.message || 'Terjadi kesalahan saat mengirim request.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="ri-whatsapp-line me-1"></i> Kirim Request Batal &amp; Buka WA';
            });
    });
    @endif
</script>
@endsection
