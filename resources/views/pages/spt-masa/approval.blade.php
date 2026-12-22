@extends('layout.template')

@section('head')
<style>
    .approval-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 14px !important;
        overflow: hidden;
    }
    .approval-section-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #94A3B8;
        margin-bottom: 12px;
    }
    .request-highlight-box {
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 20px;
    }
    .request-highlight-box.is-pending {
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.4);
    }
    .request-highlight-box.is-hapus {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.4);
    }
    .request-highlight-box.is-neutral {
        background: rgba(148, 163, 184, 0.08);
        border: 1px solid #2B3340;
    }
    .alasan-card {
        background: #11151E;
        border: 1px solid #2F3847;
        border-radius: 9px;
        padding: 12px 14px;
        color: #F8FAFC;
        font-size: 13.5px;
        line-height: 1.55;
        white-space: pre-line;
    }
    .spt-approval-table th {
        background: #1B212C !important;
        color: #94A3B8 !important;
        font-size: 11px;
        text-transform: uppercase;
        border-color: #282E37 !important;
        white-space: nowrap;
        padding: 11px 12px !important;
    }
    .spt-approval-table td {
        color: #E2E8F0 !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        font-size: 13px;
        vertical-align: middle;
        padding: 11px 12px !important;
    }
    .spt-approval-table tbody tr.is-decided td {
        opacity: 0.65;
    }
    .approval-selection-bar {
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.3);
        border-radius: 10px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 14px;
    }
</style>
@endsection

@section('content')
@php
    $totalItems = $sptItems->count();
    $pendingItems = $sptItems->filter(fn ($row) => $row->approval === 'Pending' || $row->request_status === 'Pending');
    $firstItem = $pendingItems->first() ?: $sptItems->first();
    $hasHapusRequest = $sptItems->contains(fn ($row) => $row->request_type === 'hapus' && $row->request_status === 'Pending');
    $hasEditRequest = $sptItems->contains(fn ($row) => $row->request_type === 'edit' && $row->request_status === 'Pending');
    $hasAnyPending = $pendingItems->count() > 0;
    $requesterName = $firstItem ? (optional($firstItem->requester)->nama ?? optional($firstItem->requester)->name ?? '-') : '-';
    $requesterRole = $firstItem ? (optional($firstItem->requester)->role ?? '') : '';
    $reasons = $sptItems->pluck('request_reason')->filter(fn ($v) => trim((string) $v) !== '')->unique()->values();
    $boxClass = $hasHapusRequest ? 'is-hapus' : ($hasAnyPending ? 'is-pending' : 'is-neutral');
    $batchIdsParam = !empty($ids) ? implode(',', $ids) : '';
@endphp

<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="mb-0 text-white fw-bold">Approval Permintaan SPT Masa (Owner)</h4>
                        <p class="text-muted mb-0 mt-1 fs-13">Centang data mana saja yang ingin disetujui atau ditolak, atau putuskan langsung per baris</p>
                    </div>
                    <a href="{{ route('spt-masa.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar SPT Masa
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-12">
                <div class="card approval-card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #1B212C; border-bottom: 1px solid #282E37; padding: 16px 22px;">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 text-white fw-bold">
                                {{ $totalItems }} Data SPT Masa {{ $totalItems > 1 ? '(Pilih Data yang Disetujui / Ditolak)' : '' }}
                            </h5>
                            @if($hasHapusRequest)
                                <span class="badge bg-danger">REQUEST HAPUS</span>
                            @elseif($hasEditRequest)
                                <span class="badge bg-warning text-dark">REQUEST EDIT</span>
                            @elseif($hasAnyPending)
                                <span class="badge bg-warning text-dark">MENUNGGU ACC</span>
                            @endif
                        </div>
                        @if($firstItem && $firstItem->requested_at)
                            <span class="text-muted fs-12">Diajukan: {{ $firstItem->requested_at->format('d/m/Y H:i') }}</span>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        @if($totalItems === 0)
                            <div class="text-center py-5 text-muted">
                                <i class="ri-checkbox-circle-line fs-36 text-success d-block mb-2"></i>
                                <p class="mb-2 text-white fw-semibold">Tidak ada permintaan SPT Masa yang menunggu persetujuan.</p>
                                <p class="fs-13 mb-3">Data mungkin sudah disetujui, dihapus, atau ditolak sebelumnya.</p>
                                <a href="{{ route('spt-masa.index') }}" class="btn btn-primary btn-sm">Kembali ke SPT Masa</a>
                            </div>
                        @else
                            {{-- DETAIL PERMINTAAN & KOLOM ALASAN --}}
                            <div class="request-highlight-box {{ $boxClass }}">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="text-muted fs-11 text-uppercase mb-1">Pemohon</div>
                                        <div class="text-white fw-semibold">
                                            {{ $requesterName }}
                                            @if($requesterRole)
                                                <span class="badge bg-secondary ms-1">{{ $requesterRole }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted fs-11 text-uppercase mb-1">Jenis Permintaan</div>
                                        <div class="text-white fw-semibold">
                                            @if($hasHapusRequest && $hasEditRequest)
                                                Edit &amp; Penghapusan SPT Masa
                                            @elseif($hasHapusRequest)
                                                Penghapusan SPT Masa
                                            @elseif($hasEditRequest)
                                                Akses Edit SPT Masa (6 Jam)
                                            @else
                                                Peninjauan Akses SPT Masa
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted fs-11 text-uppercase mb-1">Status Daftar</div>
                                        <div class="text-white fw-semibold">
                                            {{ $pendingItems->count() }} menunggu keputusan / {{ $totalItems }} total
                                        </div>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="text-muted fs-11 text-uppercase fw-bold mb-1">Alasan</div>
                                        <div class="alasan-card">
                                            @if($reasons->count() > 0)
                                                {{ $reasons->implode("\n") }}
                                            @elseif($hasEditRequest)
                                                <span class="text-muted fst-italic">Permintaan izin edit SPT Masa (tidak memerlukan alasan khusus).</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- BAR PILIHAN & INFO SELEKSI --}}
                            <div class="approval-selection-bar">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <i class="ri-checkbox-multiple-line text-primary fs-18"></i>
                                    <span class="text-white fs-13">
                                        <strong id="approvalSelectedCount">{{ $pendingItems->count() > 0 ? $pendingItems->count() : $totalItems }}</strong> dari <strong>{{ $totalItems }}</strong> file dipilih untuk diproses
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" id="btnApprovalSelectAll" class="btn btn-sm btn-outline-light fs-12 py-1 px-2">
                                        Pilih Semua
                                    </button>
                                    <button type="button" id="btnApprovalClearAll" class="btn btn-sm btn-outline-secondary fs-12 py-1 px-2">
                                        Kosongkan Pilihan
                                    </button>
                                </div>
                            </div>

                            {{-- TABEL DATA SPT MASA DENGAN CEKLIS & AKSI PER BARIS --}}
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered spt-approval-table mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 42px;">
                                                <input type="checkbox" class="form-check-input" id="approvalCheckAll" style="cursor: pointer;" title="Pilih semua">
                                            </th>
                                            <th class="text-center" style="width: 42px;">#</th>
                                            <th>No. SPT</th>
                                            <th>Masa Pajak</th>
                                            <th>Jenis Pajak</th>
                                            <th class="text-end">Nominal Pajak</th>
                                            <th class="text-center">Permintaan</th>
                                            <th>Alasan</th>
                                            <th class="text-center">Status Akses</th>
                                            <th class="text-center" style="width: 170px;">Aksi Per File</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sptItems as $idx => $spt)
                                            @php
                                                $rowIsPending = $spt->approval === 'Pending' || $spt->request_status === 'Pending';
                                                $rowIsUnlocked = $spt->approval === 'Unlock';
                                                $rowIsRejected = $spt->request_status === 'Rejected' && !$rowIsPending && !$rowIsUnlocked;
                                                $defaultChecked = $hasAnyPending ? $rowIsPending : true;
                                            @endphp
                                            <tr class="{{ !$rowIsPending && $hasAnyPending ? 'is-decided' : '' }}">
                                                <td class="text-center">
                                                    <input type="checkbox"
                                                           class="form-check-input approval-row-check"
                                                           value="{{ $spt->id }}"
                                                           data-req-type="{{ $spt->request_type ?: 'edit' }}"
                                                           {{ $defaultChecked ? 'checked' : '' }}
                                                           style="cursor: pointer;">
                                                </td>
                                                <td class="text-center text-muted">{{ $idx + 1 }}</td>
                                                <td class="font-monospace fw-semibold text-white text-nowrap">
                                                    {{ $spt->nomor_spt }}
                                                    @if($spt->bukti_bayar)
                                                        <a href="{{ route('spt-masa.dokumen', $spt->id) }}" target="_blank" class="d-block fs-11 text-info text-decoration-underline mt-0.5">
                                                            <i class="ri-file-pdf-line"></i> Lihat PDF
                                                        </a>
                                                    @endif
                                                </td>
                                                <td class="text-nowrap">
                                                    {{ $spt->masa_pajak_label }}
                                                    <div class="text-muted fs-11">{{ $spt->pembetulan_label }}</div>
                                                </td>
                                                <td class="fw-semibold text-white text-nowrap">{{ $spt->jenis_pajak }}</td>
                                                <td class="text-end fw-semibold text-white text-nowrap">Rp {{ number_format((int) $spt->nominal_pajak, 0, ',', '.') }}</td>
                                                <td class="text-center text-nowrap">
                                                    @if($spt->request_type === 'hapus')
                                                        <span class="badge bg-danger">Request Hapus</span>
                                                    @elseif($spt->request_type === 'edit')
                                                        <span class="badge bg-warning text-dark">Request Edit</span>
                                                    @else
                                                        <span class="badge bg-secondary">-</span>
                                                    @endif
                                                </td>
                                                <td style="max-width: 200px; white-space: normal;">
                                                    {{ $spt->request_reason ?: ($spt->request_type === 'edit' ? 'Izin edit (tanpa alasan)' : '-') }}
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    @if($rowIsUnlocked)
                                                        <span class="badge bg-success">Disetujui (6 Jam)</span>
                                                    @elseif($rowIsPending)
                                                        <span class="badge bg-warning text-dark">Menunggu ACC</span>
                                                    @elseif($rowIsRejected)
                                                        <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                                    @else
                                                        <span class="badge bg-secondary">Terkunci</span>
                                                    @endif
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        @if($spt->request_type === 'hapus' && $rowIsPending)
                                                            <form action="{{ route('spt-masa.approve-hapus') }}" method="POST" class="m-0" onsubmit="return confirm('Setujui penghapusan SPT {{ $spt->nomor_spt }}?')">
                                                                @csrf
                                                                <input type="hidden" name="ids[]" value="{{ $spt->id }}">
                                                                <input type="hidden" name="batch_ids" value="{{ $batchIdsParam }}">
                                                                <input type="hidden" name="stay_on_approval" value="1">
                                                                <button type="submit" class="btn btn-sm btn-danger py-1 px-2 fs-11 fw-semibold" title="Setujui Hapus File Ini">
                                                                    <i class="ri-delete-bin-line"></i> Hapus
                                                                </button>
                                                            </form>
                                                        @else
                                                            <form action="{{ route('spt-masa.approve-edit') }}" method="POST" class="m-0">
                                                                @csrf
                                                                <input type="hidden" name="ids[]" value="{{ $spt->id }}">
                                                                <input type="hidden" name="batch_ids" value="{{ $batchIdsParam }}">
                                                                <input type="hidden" name="stay_on_approval" value="1">
                                                                <button type="submit" class="btn btn-sm btn-success py-1 px-2 fs-11 fw-semibold" title="Izinkan Edit File Ini (6 Jam)">
                                                                    <i class="ri-check-line"></i> Izinkan
                                                                </button>
                                                            </form>
                                                        @endif

                                                        <form action="{{ route('spt-masa.reject-request') }}" method="POST" class="m-0">
                                                            @csrf
                                                            <input type="hidden" name="ids[]" value="{{ $spt->id }}">
                                                            <input type="hidden" name="batch_ids" value="{{ $batchIdsParam }}">
                                                            <input type="hidden" name="stay_on_approval" value="1">
                                                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2 fs-11 fw-semibold" title="Tolak / Kunci File Ini">
                                                                <i class="ri-close-line"></i> Tolak
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- TOMBOL KEPUTUSAN MASSAL BERDASARKAN FILE YANG DICENTANG --}}
                            <div class="pt-3 border-top border-top-dashed">
                                <div class="approval-section-title">Keputusan untuk File yang Dicentang</div>
                                <form id="formApprovalBatchAction" method="POST">
                                    @csrf
                                    <input type="hidden" name="batch_ids" value="{{ $batchIdsParam }}">
                                    <input type="hidden" name="stay_on_approval" value="1">
                                    <div id="approvalBatchIdsContainer"></div>

                                    <div class="row g-3">
                                        @if($hasHapusRequest)
                                            <div class="col-md-4">
                                                <button type="button"
                                                        class="btn btn-danger w-100 fw-semibold py-2 btn-approval-batch"
                                                        data-action="{{ route('spt-masa.approve-hapus') }}"
                                                        data-confirm="Setujui penghapusan untuk file SPT Masa yang dicentang?">
                                                    <i class="ri-delete-bin-line me-1"></i> Setujui Hapus (<span class="js-sel-count">0</span> Dipilih)
                                                </button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button"
                                                        class="btn btn-success w-100 fw-semibold py-2 btn-approval-batch"
                                                        data-action="{{ route('spt-masa.approve-edit') }}">
                                                    <i class="ri-lock-unlock-line me-1"></i> Izinkan Edit 6 Jam (<span class="js-sel-count">0</span> Dipilih)
                                                </button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button"
                                                        class="btn btn-outline-light w-100 fw-semibold py-2 btn-approval-batch"
                                                        data-action="{{ route('spt-masa.reject-request') }}">
                                                    <i class="ri-close-line me-1"></i> Tolak yang Dipilih (<span class="js-sel-count">0</span> Dipilih)
                                                </button>
                                            </div>
                                        @else
                                            <div class="col-md-7">
                                                <button type="button"
                                                        class="btn btn-success w-100 fw-semibold py-2 btn-approval-batch"
                                                        data-action="{{ route('spt-masa.approve-edit') }}">
                                                    <i class="ri-lock-unlock-line me-1"></i> Setujui &amp; Buka Akses Edit 6 Jam (<span class="js-sel-count">0</span> Dipilih)
                                                </button>
                                            </div>
                                            <div class="col-md-5">
                                                <button type="button"
                                                        class="btn btn-outline-danger w-100 fw-semibold py-2 btn-approval-batch"
                                                        data-action="{{ route('spt-masa.reject-request') }}">
                                                    <i class="ri-close-line me-1"></i> Tolak yang Dipilih (<span class="js-sel-count">0</span> Dipilih)
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script>
(function () {
    const checkAll = document.getElementById('approvalCheckAll');
    const rowChecks = Array.from(document.querySelectorAll('.approval-row-check'));
    const countTop = document.getElementById('approvalSelectedCount');
    const countBadges = Array.from(document.querySelectorAll('.js-sel-count'));
    const batchBtns = Array.from(document.querySelectorAll('.btn-approval-batch'));
    const btnSelectAll = document.getElementById('btnApprovalSelectAll');
    const btnClearAll = document.getElementById('btnApprovalClearAll');
    const batchForm = document.getElementById('formApprovalBatchAction');
    const idsContainer = document.getElementById('approvalBatchIdsContainer');

    function syncSelectionUI() {
        const checked = rowChecks.filter((cb) => cb.checked);
        const total = rowChecks.length;
        if (countTop) countTop.textContent = checked.length;
        countBadges.forEach((el) => { el.textContent = checked.length; });
        batchBtns.forEach((btn) => { btn.disabled = checked.length === 0; });

        if (checkAll && total > 0) {
            checkAll.checked = checked.length === total;
            checkAll.indeterminate = checked.length > 0 && checked.length < total;
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', () => {
            rowChecks.forEach((cb) => { cb.checked = checkAll.checked; });
            syncSelectionUI();
        });
    }
    rowChecks.forEach((cb) => cb.addEventListener('change', syncSelectionUI));

    if (btnSelectAll) {
        btnSelectAll.addEventListener('click', () => {
            rowChecks.forEach((cb) => { cb.checked = true; });
            syncSelectionUI();
        });
    }
    if (btnClearAll) {
        btnClearAll.addEventListener('click', () => {
            rowChecks.forEach((cb) => { cb.checked = false; });
            syncSelectionUI();
        });
    }

    batchBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const checked = rowChecks.filter((cb) => cb.checked);
            if (checked.length === 0) return;

            const confirmMsg = btn.getAttribute('data-confirm');
            if (confirmMsg && !confirm(confirmMsg + ' (' + checked.length + ' data)')) {
                return;
            }

            idsContainer.innerHTML = '';
            checked.forEach((cb) => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = cb.value;
                idsContainer.appendChild(inp);
            });

            batchForm.action = btn.getAttribute('data-action');
            batchForm.submit();
        });
    });

    syncSelectionUI();
})();
</script>
@endsection
