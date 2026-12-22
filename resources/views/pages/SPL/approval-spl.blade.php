@extends('layout.template')

@section('head')
<style>
    .approval-card {
        background: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 14px !important;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.32);
        overflow: hidden;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #232A35;
        gap: 14px;
        font-size: 13.5px;
    }
    .info-row:last-child { border-bottom: none; }
    .info-lbl { color: #94A3B8; font-weight: 600; min-width: 150px; }
    .info-val { color: #F8FAFC; font-weight: 600; text-align: right; }
    .alasan-panel {
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.35);
        border-left: 4px solid #F59E0B;
        border-radius: 10px;
        padding: 16px;
        color: #FEF3C7;
        font-size: 14px;
        line-height: 1.55;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <h4 class="mb-0 text-white fw-bold">Persetujuan Request SPL (Owner)</h4>
                <p class="mb-0 mt-1 text-muted" style="font-size: 13px;">Tinjau permintaan edit / batal SPL sebelum menyetujui atau menolak</p>
            </div>
            <a href="{{ route('spl.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2" style="border-radius: 8px;">
                <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar SPL
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="approval-card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between p-4" style="background: #181E26; border-bottom: 1px solid #282E37;">
                        <div>
                            <span class="text-muted fs-12 text-uppercase fw-semibold d-block">Nomor SPL</span>
                            <h5 class="mb-0 text-white fw-bold mt-1">{{ $spl->nomor_spl }}</h5>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($spl->request_type === 'cancel')
                                <span class="badge bg-danger px-3 py-2">Request Batal</span>
                            @elseif($spl->request_type === 'edit')
                                <span class="badge bg-warning text-dark px-3 py-2">Request Edit</span>
                            @endif

                            @if($spl->request_status === 'pending')
                                <span class="badge bg-info text-dark px-3 py-2">Menunggu Persetujuan</span>
                            @elseif($spl->request_status === 'approved')
                                <span class="badge bg-success px-3 py-2">Disetujui ({{ $spl->approval }})</span>
                            @elseif($spl->request_status === 'rejected')
                                <span class="badge bg-secondary px-3 py-2">Ditolak</span>
                            @else
                                <span class="badge bg-dark border border-secondary px-3 py-2">{{ $spl->approval }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="mb-4">
                            <div class="info-row">
                                <span class="info-lbl">Tanggal Surat</span>
                                <span class="info-val">{{ \Carbon\Carbon::parse($spl->tanggal)->locale('id')->isoFormat('DD MMMM YYYY') }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-lbl">Hal</span>
                                <span class="info-val">{{ $spl->hal }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-lbl">Kepada Yth.</span>
                                <span class="info-val">{!! nl2br(e($spl->kepada_yth)) !!}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-lbl">Status SPL</span>
                                <span class="info-val">
                                    @if(($spl->status ?? 'Aktif') === 'Batal')
                                        <span class="badge bg-danger">Batal</span>
                                    @else
                                        <span class="badge bg-success">Aktif</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-lbl">Diajukan Oleh</span>
                                <span class="info-val">{{ $spl->requester->nama ?? '-' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-lbl">Waktu Request</span>
                                <span class="info-val">
                                    {{ $spl->requested_at ? \Carbon\Carbon::parse($spl->requested_at)->locale('id')->isoFormat('DD MMM YYYY HH:mm') : '-' }}
                                </span>
                            </div>
                        </div>

                        @if($spl->request_type === 'cancel' || !empty($spl->request_reason))
                        <div class="mb-4">
                            <label class="form-label text-uppercase fw-bold fs-12 text-warning mb-2">
                                <i class="ri-chat-quote-line me-1"></i> Alasan Pembatalan
                            </label>
                            <div class="alasan-panel">
                                {!! nl2br(e($spl->request_reason ?: 'Tidak ada alasan yang dicantumkan.')) !!}
                            </div>
                        </div>
                        @endif

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3" style="border-top: 1px solid #282E37;">
                            <a href="{{ route('spl.cetak', $spl->id) }}" target="_blank" class="btn btn-soft-info px-3" style="border-radius: 8px;">
                                <i class="ri-eye-line me-1"></i> Lihat / Preview SPL
                            </a>

                            <div class="d-flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('spl.approval.reject', $spl->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger px-4 fw-semibold" style="border-radius: 8px;">
                                        <i class="ri-close-line me-1"></i> Tolak
                                    </button>
                                </form>

                                @if($spl->request_type === 'cancel')
                                    <form method="POST" action="{{ route('spl.approval.approve', $spl->id) }}" class="d-inline" onsubmit="return confirm('Yakin menyetujui dan membatalkan SPL ini sekarang?');">
                                        @csrf
                                        <input type="hidden" name="request_type" value="cancel">
                                        <input type="hidden" name="execute_cancel" value="1">
                                        <button type="submit" class="btn btn-danger px-4 fw-semibold" style="border-radius: 8px;">
                                            <i class="ri-close-circle-line me-1"></i> Setujui &amp; Batalkan Sekarang
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('spl.approval.approve', $spl->id) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="request_type" value="edit">
                                        <button type="submit" class="btn btn-success px-4 fw-semibold" style="border-radius: 8px;">
                                            <i class="ri-check-line me-1"></i> Setujui (Buka Akses Edit)
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
