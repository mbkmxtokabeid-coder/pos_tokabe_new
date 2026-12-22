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
    .info-kv {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid #262D38;
        border-radius: 10px;
        padding: 12px 14px;
        height: 100%;
    }
    .info-kv .k {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94A3B8;
        margin-bottom: 4px;
    }
    .info-kv .v {
        font-size: 14px;
        font-weight: 600;
        color: #F8FAFC;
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
    .request-highlight-box.is-batal {
        background: rgba(239, 68, 68, 0.12);
        border: 1px solid rgba(239, 68, 68, 0.4);
    }
    .request-highlight-box.is-approved {
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.35);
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
    .sph-items-mini th {
        background: #1B212C !important;
        color: #94A3B8 !important;
        font-size: 11px;
        text-transform: uppercase;
        border-color: #282E37 !important;
    }
    .sph-items-mini td {
        color: #E2E8F0 !important;
        border-color: rgba(255, 255, 255, 0.06) !important;
        font-size: 13px;
        vertical-align: top;
    }
    .approval-richtext-preview {
        background: #FFFFFF;
        color: #111827;
        border-radius: 10px;
        padding: 16px 20px;
        font-size: 13px;
        line-height: 1.6;
        border: 1px solid #32394A;
        overflow-x: auto;
    }
    .approval-richtext-preview p { margin: 0 0 8px; }
    .approval-richtext-preview p:last-child { margin-bottom: 0; }
    .approval-richtext-preview table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
    }
    .approval-richtext-preview th,
    .approval-richtext-preview td {
        border: 1px solid #1F2937;
        padding: 7px 9px;
        color: #111827;
        vertical-align: top;
    }
    .approval-richtext-preview th {
        font-weight: 700;
    }
</style>
@endsection

@section('content')
@php
    $isBatal = ($sph->status ?? 'Aktif') === 'Batal';
    $unlockExpiresAt = ($sph->approval === 'Unlock' && !empty($sph->approved_at))
        ? \Carbon\Carbon::parse($sph->approved_at)->addHours(\App\Http\Controllers\SphController::EDIT_UNLOCK_HOURS)
        : null;
    $isUnlocked = !$isBatal && $unlockExpiresAt && $unlockExpiresAt->gt(now());
    $isPending = ($sph->request_status ?? null) === 'Pending';
    $requesterName = optional($sph->requester)->nama ?? optional($sph->requester)->name ?? '-';
    $requesterRole = optional($sph->requester)->role ?? '';
    $approverName = optional($sph->approver)->nama ?? optional($sph->approver)->name ?? '-';

    $boxClass = 'is-neutral';
    if ($isBatal) {
        $boxClass = 'is-batal';
    } elseif ($isPending) {
        $boxClass = 'is-pending';
    } elseif ($isUnlocked) {
        $boxClass = 'is-approved';
    }
@endphp

<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h4 class="mb-0 text-white fw-bold">Approval &amp; Pembatalan Surat SPH (Owner)</h4>
                        <p class="text-muted mb-0 mt-1 fs-13">Tinjau detail surat dan setujui atau tolak permintaan dari tim</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('sph.cetak', $sph->id) }}" target="_blank" class="btn btn-sm btn-info text-dark fw-semibold">
                            <i class="ri-printer-line me-1"></i> Pratinjau / Cetak SPH
                        </a>
                        <a href="{{ route('sph.index') }}" class="btn btn-sm btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar SPH
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card approval-card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #1B212C; border-bottom: 1px solid #282E37; padding: 16px 22px;">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 text-white fw-bold">{{ $sph->nomor_sph }}</h5>
                            @if($isBatal)
                                <span class="badge bg-danger">Status: BATAL</span>
                            @else
                                <span class="badge bg-success">Status: AKTIF</span>
                            @endif

                            @if($isUnlocked)
                                <span class="badge bg-info text-dark">Akses Edit: UNLOCK</span>
                            @elseif($isPending)
                                <span class="badge bg-warning text-dark">
                                    {{ $sph->request_type === 'batal' ? 'MENUNGGU APPROVAL BATAL' : 'MENUNGGU APPROVAL EDIT' }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Akses Edit: LOCK</span>
                            @endif
                        </div>
                        <span class="text-muted fs-12">
                            Tanggal Surat: {{ optional($sph->tanggal_sph)->locale('id')->isoFormat('DD MMMM YYYY') }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        {{-- DETAIL PERMINTAAN & KOLOM ALASAN --}}
                        <div class="request-highlight-box {{ $boxClass }}">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div class="fw-bold text-white fs-14 d-flex align-items-center gap-2">
                                    <i class="ri-shield-user-line fs-18"></i>
                                    @if($isPending && $sph->request_type === 'batal')
                                        Permintaan Pembatalan SPH (Menunggu Keputusan Owner)
                                    @elseif($isPending && $sph->request_type === 'edit')
                                        Permintaan Akses Edit SPH (Menunggu Keputusan Owner)
                                    @elseif($isBatal)
                                        Surat SPH Ini Telah Dibatalkan
                                    @elseif($isUnlocked)
                                        Akses Edit Sedang Dibuka (Berlaku 6 Jam — s/d {{ $unlockExpiresAt->format('d/m/Y H:i') }})
                                    @elseif($sph->request_status === 'Rejected')
                                        Permintaan Terakhir Ditolak Owner
                                    @else
                                        Belum Ada Permintaan Aktif
                                    @endif
                                </div>
                                @if($sph->requested_at)
                                    <span class="text-muted fs-12">
                                        Diajukan: {{ $sph->requested_at->format('d/m/Y H:i') }}
                                    </span>
                                @endif
                            </div>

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
                                        @if($sph->request_type === 'batal')
                                            Pembatalan SPH
                                        @elseif($sph->request_type === 'edit')
                                            Edit SPH
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-muted fs-11 text-uppercase mb-1">Status Keputusan</div>
                                    <div class="text-white fw-semibold">
                                        @if($sph->request_status === 'Pending')
                                            Menunggu Persetujuan
                                        @elseif($sph->request_status === 'Approved')
                                            Disetujui oleh {{ $approverName }}
                                        @elseif($sph->request_status === 'Rejected')
                                            Ditolak oleh {{ $approverName }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="text-muted fs-11 text-uppercase fw-bold mb-1">Alasan</div>
                                    <div class="alasan-card">
                                        @if($isBatal && !empty($sph->alasan_batal))
                                            {{ $sph->alasan_batal }}
                                        @elseif(!empty($sph->request_reason))
                                            {{ $sph->request_reason }}
                                        @elseif($sph->request_type === 'edit')
                                            <span class="text-muted fst-italic">Permintaan izin edit surat SPH (tidak memerlukan alasan khusus).</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- RINGKASAN INFORMASI SURAT SPH --}}
                        <div class="approval-section-title">Ringkasan Surat SPH</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="info-kv">
                                    <div class="k">Kepada Yth. (Instansi / Tujuan)</div>
                                    <div class="v">{{ $sph->tujuan_instansi }}</div>
                                    @if(!empty($sph->tujuan_nama))
                                        <div class="text-muted fs-12 mt-1">{{ $sph->tujuan_nama }}</div>
                                    @endif
                                    <div class="text-muted fs-12">{{ $sph->tujuan_lokasi ?: 'Ditempat.' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-kv">
                                    <div class="k">Perihal &amp; Penandatangan</div>
                                    <div class="v">{{ $sph->perihal }}</div>
                                    <div class="text-muted fs-12 mt-1">
                                        Penandatangan: <strong class="text-white">{{ $sph->nama_penandatangan ?: 'Yusni Kurniasih' }}</strong> ({{ $sph->jabatan_penandatangan ?: 'Direktur' }})
                                    </div>
                                    <div class="text-muted fs-12">Lampiran: {{ $sph->lampiran ?: '-' }} ({{ $sph->images->count() }} file terlampir)</div>
                                </div>
                            </div>
                        </div>

                        {{-- ISI SURAT & TABEL PENAWARAN (RICH TEXT) --}}
                        <div class="approval-section-title">Isi Surat &amp; Tabel Penawaran</div>
                        <div class="approval-richtext-preview mb-4">
                            {!! \App\Http\Controllers\SphController::renderRichHtml($sph->pembuka, \App\Http\Controllers\SphController::DEFAULT_PEMBUKA) !!}
                        </div>

                        @if($sph->items->count() > 0 && stripos((string) $sph->pembuka, '<table') === false)
                        <div class="approval-section-title">Rincian Penawaran ({{ $sph->items->count() }} Item)</div>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered sph-items-mini mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;" class="text-center">#</th>
                                        <th>Uraian Pekerjaan</th>
                                        <th>Spesifikasi</th>
                                        <th class="text-center">Qty / Min Order</th>
                                        <th class="text-end">Harga Satuan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sph->items as $idx => $item)
                                        <tr>
                                            <td class="text-center text-muted">{{ $idx + 1 }}</td>
                                            <td class="fw-semibold text-white">{{ $item->uraian_pekerjaan }}</td>
                                            <td style="white-space: pre-line;">{{ $item->spesifikasi ?: '-' }}</td>
                                            <td class="text-center">{{ $item->qty_order ?: '-' }}</td>
                                            <td class="text-end fw-semibold">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif

                        {{-- TOMBOL KEPUTUSAN OWNER --}}
                        <div class="pt-3 border-top border-top-dashed">
                            <div class="approval-section-title">Tindakan &amp; Keputusan Owner</div>

                            @if($isBatal)
                                <div class="alert alert-danger mb-0" style="border-radius: 10px;">
                                    <i class="ri-close-circle-line me-1"></i>
                                    Surat SPH ini berstatus <strong>Batal</strong> dan tidak dapat diedit kembali.
                                </div>
                            @elseif($isPending && $sph->request_type === 'batal')
                                <div class="row g-3">
                                    <div class="col-md-7">
                                        <form action="{{ route('sph.approve-batal', $sph->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="alasan_batal" value="{{ $sph->request_reason }}">
                                            <button type="submit" class="btn btn-danger w-100 fw-semibold py-2">
                                                <i class="ri-check-double-line me-1"></i> Setujui Pembatalan SPH
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-md-5">
                                        <form action="{{ route('sph.reject-request', $sph->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-light w-100 fw-semibold py-2">
                                                <i class="ri-close-line me-1"></i> Tolak Permintaan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @elseif($isPending && $sph->request_type === 'edit')
                                <div class="row g-3">
                                    <div class="col-md-7">
                                        <form action="{{ route('sph.approve-edit', $sph->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                                                <i class="ri-lock-unlock-line me-1"></i> Setujui &amp; Buka Akses Edit (Unlock)
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-md-5">
                                        <form action="{{ route('sph.reject-request', $sph->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger w-100 fw-semibold py-2">
                                                <i class="ri-close-line me-1"></i> Tolak Permintaan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                {{-- Kontrol langsung Owner ketika tidak ada request pending --}}
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        @if($isUnlocked)
                                            <form action="{{ route('sph.lock', $sph->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-warning text-dark w-100 fw-semibold py-2">
                                                    <i class="ri-lock-line me-1"></i> Kunci Kembali (Lock)
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('sph.approve-edit', $sph->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                                                    <i class="ri-lock-unlock-line me-1"></i> Buka Akses Edit (Unlock)
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <div class="col-md-8">
                                        <form action="{{ route('sph.approve-batal', $sph->id) }}" method="POST" class="d-flex gap-2 flex-wrap flex-sm-nowrap">
                                            @csrf
                                            <input type="text" name="alasan_batal" class="form-control" placeholder="Masukkan alasan pembatalan langsung oleh Owner..." required>
                                            <button type="submit" class="btn btn-danger fw-semibold text-nowrap px-3">
                                                <i class="ri-close-circle-line me-1"></i> Batalkan SPH
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
