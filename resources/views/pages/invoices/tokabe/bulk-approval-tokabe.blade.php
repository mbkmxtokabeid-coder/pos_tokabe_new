@extends('layout.template')

@section('head')
<style>
    .bulk-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 14px !important;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.35);
        overflow: hidden;
    }
    .bulk-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }
    .bulk-table thead th {
        background: #181E26 !important;
        color: #94A3B8 !important;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 14px;
        border-bottom: 1px solid #282E37;
    }
    .bulk-table tbody td {
        background: #161B22 !important;
        color: #E2E8F0 !important;
        font-size: 13.5px;
        padding: 12px 14px;
        border-bottom: 1px solid #21262D;
        vertical-align: middle;
    }
    .alasan-box {
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.28);
        border-left: 3px solid #F59E0B;
        border-radius: 8px;
        padding: 12px 14px;
        color: #FDE68A;
        font-size: 13.5px;
    }
    .pill-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 23px;
        padding: 0 9px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.01em;
        white-space: nowrap;
    }
    .pill-emerald {
        background: rgba(16, 185, 129, 0.14);
        color: #6EE7B7;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }
    .pill-amber {
        background: rgba(245, 158, 11, 0.14);
        color: #FCD34D;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }
    .pill-danger {
        background: rgba(239, 68, 68, 0.14);
        color: #FCA5A5;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }
    .pill-slate {
        background: rgba(148, 163, 184, 0.12);
        color: #CBD5E1;
        border: 1px solid rgba(148, 163, 184, 0.25);
    }
    .pill-indigo {
        background: rgba(99, 102, 241, 0.14);
        color: #A5B4FC;
        border: 1px solid rgba(99, 102, 241, 0.3);
    }
    .btn-bulk-reject {
        background: rgba(239, 68, 68, 0.12) !important;
        color: #FCA5A5 !important;
        border: 1px solid rgba(239, 68, 68, 0.35) !important;
        border-radius: 8px !important;
    }
    .btn-bulk-reject:hover {
        background: #DC2626 !important;
        color: #FFFFFF !important;
        border-color: #DC2626 !important;
    }
    .btn-bulk-approve-primary {
        background: #4F46E5 !important;
        color: #FFFFFF !important;
        border: 1px solid #6366F1 !important;
        border-radius: 8px !important;
    }
    .btn-bulk-approve-primary:hover {
        background: #4338CA !important;
    }
    .btn-bulk-approve-success {
        background: #059669 !important;
        color: #FFFFFF !important;
        border: 1px solid #10B981 !important;
        border-radius: 8px !important;
    }
    .btn-bulk-approve-success:hover {
        background: #047857 !important;
    }
    .btn-bulk-approve-danger {
        background: #DC2626 !important;
        color: #FFFFFF !important;
        border: 1px solid #EF4444 !important;
        border-radius: 8px !important;
    }
    .btn-bulk-approve-danger:hover {
        background: #B91C1C !important;
    }
</style>
@endsection

@section('content')
@php
    $actionMeta = [
        'edit' => ['label' => 'Edit / Unlock Invoice', 'badge' => 'pill-indigo', 'btn' => 'btn-bulk-approve-primary', 'btnText' => 'Setujui & Buka Akses Edit'],
        'pelunasan' => ['label' => 'Pelunasan Invoice', 'badge' => 'pill-emerald', 'btn' => 'btn-bulk-approve-success', 'btnText' => 'Setujui & Lunaskan Invoice'],
        'batal' => ['label' => 'Pembatalan Invoice', 'badge' => 'pill-danger', 'btn' => 'btn-bulk-approve-danger', 'btnText' => 'Setujui & Batalkan Invoice'],
        'hapus' => ['label' => 'Hapus Invoice', 'badge' => 'pill-danger', 'btn' => 'btn-bulk-approve-danger', 'btnText' => 'Setujui & Hapus Invoice'],
    ];
    $meta = $actionMeta[$bulk->action_type] ?? ['label' => strtoupper($bulk->action_type), 'badge' => 'pill-slate', 'btn' => 'btn-bulk-approve-primary', 'btnText' => 'Setujui'];
    $isPending = $bulk->status === 'pending';
@endphp

<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <h4 class="mb-0 text-white fw-bold">Persetujuan Request Massal Invoice (Owner)</h4>
                <p class="mb-0 mt-1 text-muted" style="font-size: 13px;">Satu tautan persetujuan untuk {{ $invoices->count() }} invoice terpilih — 1 perintah ({{ $meta['label'] }})</p>
            </div>
            <a href="{{ route('list_invoice_tokabe') }}" class="btn btn-outline-secondary btn-sm px-3 py-2" style="border-radius: 8px;">
                <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar Invoice
            </a>
        </div>

        <div class="bulk-card mb-4">
            <div class="card-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: #181E26; border-bottom: 1px solid #282E37;">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="pill-status {{ $meta['badge'] }}">{{ $meta['label'] }}</span>
                        @if($bulk->status === 'pending')
                            <span class="pill-status pill-amber">Menunggu Persetujuan</span>
                        @elseif($bulk->status === 'approved')
                            <span class="pill-status pill-emerald">Sudah Disetujui</span>
                        @elseif($bulk->status === 'rejected')
                            <span class="pill-status pill-slate">Ditolak</span>
                        @endif
                    </div>
                    <div class="mt-2 text-muted" style="font-size: 13px;">
                        Diajukan oleh <strong class="text-white">{{ $bulk->requester->nama ?? 'Admin' }}</strong>
                        pada {{ \Carbon\Carbon::parse($bulk->created_at)->locale('id')->isoFormat('DD MMM YYYY HH:mm') }}
                        @if($bulk->reviewer)
                            &bull; Ditinjau oleh <strong class="text-white">{{ $bulk->reviewer->nama }}</strong>
                        @endif
                    </div>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Total Nominal Invoice Terpilih</small>
                    <h5 class="mb-0 text-white fw-bold">Rp {{ number_format($invoices->sum('total_pembayaran'), 0, ',', '.') }}</h5>
                </div>
            </div>

            <form method="POST" action="{{ route('tokabe.bulk.approval.approve', $bulk->token) }}" id="bulkApproveForm">
                @csrf
                <div class="card-body p-4">
                    @if(!empty($bulk->reason))
                        <div class="mb-4">
                            <label class="form-label text-uppercase fw-bold fs-12 text-warning mb-2">
                                <i class="ri-chat-quote-line me-1"></i> Alasan / Catatan Pengaju
                            </label>
                            <div class="alasan-box">{!! nl2br(e($bulk->reason)) !!}</div>
                        </div>
                    @endif

                    @if($bulk->action_type === 'batal' && $isPending)
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: #F8FAFC;">Alasan Pembatalan yang Akan Dicatat</label>
                            <textarea name="alasan_batal" class="form-control" rows="2" style="background:#212529; border-color:#475569; color:#F8FAFC;" required>{{ $bulk->reason }}</textarea>
                        </div>
                    @endif

                    <div class="table-responsive rounded" style="border: 1px solid #282E37;">
                        <table class="table bulk-table align-middle">
                            <thead>
                                <tr>
                                    @if($isPending)
                                    <th style="width: 44px;" class="text-center">
                                        <input type="checkbox" class="form-check-input" id="checkAllBulkApprove" checked>
                                    </th>
                                    @endif
                                    <th style="width: 45px;" class="text-center">No</th>
                                    <th>Nomor Invoice</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Sisa</th>
                                    <th class="text-center">Status Saat Ini</th>
                                    <th class="text-center">Approval</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $idx => $inv)
                                    <tr>
                                        @if($isPending)
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input bulk-approve-item" name="selected_ids[]" value="{{ $inv->id }}" checked>
                                        </td>
                                        @endif
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td class="fw-semibold text-white">
                                            {{ $inv->nomor_invoice }}
                                            @if($inv->is_telkomsel)
                                                <span class="badge bg-danger ms-1" style="font-size: 10px;">Telkomsel</span>
                                            @endif
                                        </td>
                                        <td>{{ $inv->customer }}</td>
                                        <td>{{ \Carbon\Carbon::parse($inv->tgl_penjualan)->locale('id')->isoFormat('DD MMM YYYY') }}</td>
                                        <td class="text-end fw-semibold text-white">Rp {{ number_format((float) $inv->total_pembayaran, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format((float) $inv->sisa_pembayaran, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if($inv->trashed())
                                                <span class="pill-status pill-slate">Terhapus</span>
                                            @elseif($inv->status === 'Lunas')
                                                <span class="pill-status pill-emerald">Lunas</span>
                                            @elseif($inv->status === 'Batal')
                                                <span class="pill-status pill-danger">Batal</span>
                                            @else
                                                <span class="pill-status pill-amber">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="pill-status {{ $inv->approval === 'Unlock' ? 'pill-emerald' : 'pill-slate' }}">
                                                {{ $inv->approval ?? 'Lock' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($isPending)
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-4 mt-3" style="border-top: 1px solid #282E37;">
                            <small class="text-muted">Anda dapat menghapus centang pada invoice tertentu jika hanya ingin menyetujui sebagian.</small>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-bulk-reject px-4 fw-semibold" onclick="document.getElementById('bulkRejectForm').submit();">
                                    <i class="ri-close-line me-1"></i> Tolak Semua
                                </button>
                                <button type="submit" class="btn {{ $meta['btn'] }} px-4 fw-semibold"
                                    onclick="return confirm('Yakin menyetujui perintah {{ $meta['label'] }} untuk invoice yang dicentang?');">
                                    <i class="ri-check-double-line me-1"></i> {{ $meta['btnText'] }}
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </form>

            @if($isPending)
            <form method="POST" action="{{ route('tokabe.bulk.approval.reject', $bulk->token) }}" id="bulkRejectForm" class="d-none">
                @csrf
            </form>
            @endif
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script>
    const checkAll = document.getElementById('checkAllBulkApprove');
    if (checkAll) {
        checkAll.addEventListener('change', function () {
            document.querySelectorAll('.bulk-approve-item').forEach((cb) => {
                cb.checked = checkAll.checked;
            });
        });
    }
</script>
@endsection
