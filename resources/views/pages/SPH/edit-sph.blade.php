@extends('layout.template')

@section('head')
<link href="{{ asset('libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('css/invoice-tokabe-form.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('css/sph-word-editor.css') }}" rel="stylesheet" type="text/css" />
<style>
    input[type="date"].form-control {
        color-scheme: dark;
    }
    .sph-design-row {
        background: rgba(255, 255, 255, 0.025);
        border: 1px dashed #383E45;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }
    .sph-existing-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #383E45;
    }
    .sph-existing-pdf-thumb {
        width: 72px;
        height: 72px;
        border-radius: 8px;
        border: 1px solid rgba(239, 68, 68, 0.45);
        background: rgba(239, 68, 68, 0.14);
        color: #FCA5A5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        gap: 2px;
        font-size: 11px;
        font-weight: 700;
        transition: all 0.15s ease;
    }
    .sph-existing-pdf-thumb:hover {
        background: rgba(239, 68, 68, 0.25);
        color: #FFFFFF;
    }
    .sph-existing-pdf-thumb i {
        font-size: 24px;
        line-height: 1;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="mb-sm-0">Edit Surat Penawaran Harga (SPH)</h4>
                        <span style="display:inline-flex;align-items:center;height:21px;padding:0 9px;font-size:11px;font-weight:700;border-radius:9999px;background:rgba(99,102,241,0.18);color:#A5B4FC;border:1px solid rgba(99,102,241,0.35);">{{ $sph->nomor_sph }}</span>
                    </div>
                    <div class="page-title-right d-flex align-items-center gap-2">
                        <a href="{{ route('sph.cetak', $sph->id) }}" target="_blank" class="btn btn-sm btn-info text-dark fw-semibold" style="border-radius: 7px;">
                            <i class="ri-printer-line me-1"></i> Pratinjau / Cetak
                        </a>
                        <ol class="breadcrumb m-0 ms-1">
                            <li class="breadcrumb-item"><a href="{{ route('sph.index') }}">SPH</a></li>
                            <li class="breadcrumb-item active">Edit SPH</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3" style="border-radius: 10px;">
                <strong>Periksa kembali isian Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(isset($isOwner) && !$isOwner && isset($unlockExpiresAt) && $unlockExpiresAt)
            <div class="alert mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" id="sphUnlockTimerBanner"
                 style="background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.35); color: #BAE6FD; border-radius: 10px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-time-line fs-18"></i>
                    <span>
                        Akses edit disetujui Owner selama <strong>6 jam</strong> (berakhir pukul <strong>{{ $unlockExpiresAt->format('H:i') }}</strong>).
                    </span>
                </div>
                <span class="badge bg-info text-dark fw-semibold" id="sphUnlockCountdown" data-expires-ms="{{ $unlockExpiresAt->timestamp * 1000 }}">
                    Menghitung sisa waktu...
                </span>
            </div>
        @endif

        <div class="row justify-content-center mb-4">
            <div class="col-xxl-12">
                <div class="card mb-4">
                    <form method="POST" action="{{ route('sph.update', $sph->id) }}" id="sphEditForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body border-bottom border-bottom-dashed p-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="row g-3 mb-2">
                                        <div class="col-lg-8 col-sm-6">
                                            <label>Jenis Surat</label>
                                            <input type="text" class="form-control bg-light border-0 fw-medium" value="Surat Penawaran Harga (SPH)" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3 col-lg-8 col-sm-12">
                                        <div class="col-12">
                                            <label class="form-label mb-2 fw-semibold text-white fs-13 d-flex align-items-center gap-1.5" for="nomor_sph">
                                                <i class="ri-barcode-box-line text-primary"></i> Nomor Surat SPH <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control bg-light border-0 fw-bold @error('nomor_sph') is-invalid @enderror" id="nomor_sph" name="nomor_sph" value="{{ old('nomor_sph', $sph->nomor_sph) }}" style="color: #6366F1 !important; letter-spacing: 0.02em;" required>
                                            @error('nomor_sph')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-2 col-lg-9">
                                        <div class="col-lg-6 mb-2 mb-lg-0">
                                            <label for="tanggal_sph">Tanggal Surat <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control bg-light border-0 @error('tanggal_sph') is-invalid @enderror" id="tanggal_sph" name="tanggal_sph" value="{{ old('tanggal_sph', optional($sph->tanggal_sph)->format('Y-m-d')) }}" required>
                                            @error('tanggal_sph')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="kota">Kota</label>
                                            <input type="text" class="form-control bg-light border-0" id="kota" name="kota" value="{{ old('kota', $sph->kota ?: 'Medan') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 ms-auto">
                                    <div class="profile-user mx-auto mb-3">
                                        <div class="d-block">
                                            <span class="overflow-hidden border border-dashed d-flex align-items-center justify-content-center rounded mx-auto" style="width: 240px; max-width: 100%; padding: 16px !important;">
                                                <img src="{{ asset('images/LogoTKB.png') }}" class="user-profile-image img-fluid" alt="Logo TKB" style="height: 108px; width: 108px; object-fit: contain;">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 g-4">
                                <div class="col-lg-6">
                                    <div class="mb-3 pb-2 border-bottom border-bottom-dashed">
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-mail-send-line text-primary"></i> Kepada Yth. &amp; Informasi Surat
                                        </span>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="lampiran" class="col-md-4 col-form-label col-form-label-md">Lampiran</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="lampiran" name="lampiran" value="{{ old('lampiran', $sph->lampiran) }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="perihal" class="col-md-4 col-form-label col-form-label-md">Hal / Perihal <span class="text-danger">*</span></label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" value="{{ old('perihal', $sph->perihal) }}" required>
                                            @error('perihal')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_instansi" class="col-md-4 col-form-label col-form-label-md">Tujuan / Instansi <span class="text-danger">*</span></label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control @error('tujuan_instansi') is-invalid @enderror" id="tujuan_instansi" name="tujuan_instansi" value="{{ old('tujuan_instansi', $sph->tujuan_instansi) }}" required>
                                            @error('tujuan_instansi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_nama" class="col-md-4 col-form-label col-form-label-md">Nama Penerima / Pejabat</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="tujuan_nama" name="tujuan_nama" value="{{ old('tujuan_nama', $sph->tujuan_nama) }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_lokasi" class="col-md-4 col-form-label col-form-label-md">Lokasi Tujuan</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="tujuan_lokasi" name="tujuan_lokasi" value="{{ old('tujuan_lokasi', $sph->tujuan_lokasi ?: 'Ditempat.') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-3 pb-2 border-bottom border-bottom-dashed">
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-quill-pen-line text-success"></i> Penandatangan &amp; Catatan Penutup
                                        </span>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="nama_penandatangan" class="col-md-4 col-form-label col-form-label-md">Nama Penandatangan</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="nama_penandatangan" name="nama_penandatangan" value="{{ old('nama_penandatangan', $sph->nama_penandatangan ?: 'Yusni Kurniasih') }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="jabatan_penandatangan" class="col-md-4 col-form-label col-form-label-md">Jabatan</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="jabatan_penandatangan" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', $sph->jabatan_penandatangan ?: 'Direktur') }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <label for="catatan" class="col-md-4 col-form-label col-form-label-md">Catatan Bawah Tabel</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control" id="catatan" name="catatan" rows="2">{{ old('catatan', $sph->catatan ?: $defaultCatatan) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <label for="penutup" class="col-md-4 col-form-label col-form-label-md">Kalimat Penutup</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control" id="penutup" name="penutup" rows="2">{{ old('penutup', $sph->penutup ?: $defaultPenutup) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN TENGAH: EDITOR RICH TEXT FULL-WIDTH (PARAGRAF PEMBUKA + TABEL PENAWARAN SEPERTI WORD) --}}
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div>
                                    <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                        <i class="ri-file-word-2-line text-primary"></i> Paragraf Pembuka &amp; Tabel Rincian Penawaran (Rich Text)
                                    </span>
                                    <small class="d-block text-muted">
                                        Edit narasi pembuka beserta tabel rincian penawaran langsung layaknya di Microsoft Word. Klik di dalam sel tabel untuk memunculkan <strong>Alat Tabel</strong>.
                                    </small>
                                </div>
                            </div>

                            <div class="mb-2">
                                <textarea class="form-control" id="pembuka" name="pembuka" rows="10">{{ old('pembuka', $pembukaEditorContent ?? ($sph->pembuka ?: $defaultPembuka)) }}</textarea>
                            </div>

                            {{-- PREVIEW DESAIN EXISTING + TAMBAH BARU --}}
                            <div class="mt-4 pt-3 border-top border-top-dashed">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                    <div>
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-attachment-2 text-info"></i> Lampiran Preview Desain (Halaman 2 — Opsional)
                                        </span>
                                        <small class="d-block text-muted">Kelola gambar mockup desain atau file PDF yang tampil di halaman ke-2 surat SPH.</small>
                                    </div>
                                    <button type="button" id="btnAddDesignRow" class="btn btn-soft-secondary btn-sm fw-medium">
                                        <i class="ri-file-add-line me-1"></i> Tambah Lampiran
                                    </button>
                                </div>

                                <div id="deletedDesignIds"></div>

                                <div id="existingDesignContainer">
                                @foreach($sph->images as $img)
                                    @php
                                        $isPdfAttachment = strtolower(pathinfo((string) $img->image_path, PATHINFO_EXTENSION)) === 'pdf';
                                    @endphp
                                    <div class="sph-design-row existing-design-row">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-auto">
                                                @if($isPdfAttachment)
                                                    <a href="{{ route('sph.preview-image', $img->id) }}" target="_blank" class="sph-existing-pdf-thumb" title="Buka Lampiran PDF">
                                                        <i class="ri-file-pdf-2-line"></i>
                                                        <span>PDF</span>
                                                    </a>
                                                @else
                                                    <img src="{{ route('sph.preview-image', $img->id) }}" alt="{{ $img->caption }}" class="sph-existing-thumb">
                                                @endif
                                            </div>
                                            <div class="col">
                                                <label class="form-label fs-12 mb-1">
                                                    Keterangan / Judul Lampiran
                                                    @if($isPdfAttachment)
                                                        <span class="badge bg-danger-subtle text-danger ms-1">PDF</span>
                                                        <a href="{{ route('sph.preview-image', $img->id) }}" target="_blank" class="ms-1 text-info text-decoration-underline fs-11">Lihat PDF</a>
                                                    @endif
                                                </label>
                                                <input type="text" name="existing_captions[{{ $img->id }}]" class="form-control form-control-sm" value="{{ $img->caption }}" placeholder="Contoh: Kalender Dinding / Lampiran Katalog">
                                            </div>
                                            <div class="col-md-2 text-md-end pt-md-3">
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-existing-design" data-img-id="{{ $img->id }}">
                                                    <i class="ri-delete-bin-line me-1"></i>Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                </div>

                                <div id="designPreviewContainer"></div>
                            </div>

                            <div class="hstack gap-2 justify-content-start d-print-none mt-4">
                                <button type="submit" id="update" class="btn btn-primary btn-simpan-tokabe">
                                    <i class="ri-save-3-line align-bottom me-1"></i>Perbarui Surat SPH
                                </button>
                                <a href="{{ route('sph.index') }}" class="btn btn-secondary btn-cancel-tokabe">
                                    <i class="ri-close-line align-bottom me-1"></i>Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script src="{{ asset('js/sph-word-editor.js') }}"></script>
<script>
(function () {
    const designContainer = document.getElementById('designPreviewContainer');
    const existingDesignContainer = document.getElementById('existingDesignContainer');
    const deletedDesignIds = document.getElementById('deletedDesignIds');
    const btnAddDesign = document.getElementById('btnAddDesignRow');
    const pembukaEl = document.getElementById('pembuka');

    if (window.SphWordEditor && pembukaEl) {
        window.SphWordEditor.init(pembukaEl);
    }

    if (btnAddDesign && designContainer) {
        btnAddDesign.addEventListener('click', () => {
            const div = document.createElement('div');
            div.className = 'sph-design-row';
            div.innerHTML = `
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <label class="form-label fs-12 mb-1">File Lampiran Desain (JPG / PNG / WEBP / PDF)</label>
                        <input type="file" name="preview_images[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fs-12 mb-1">Keterangan / Judul Lampiran</label>
                        <input type="text" name="preview_captions[]" class="form-control form-control-sm" placeholder="Contoh: Kalender Dinding / Lampiran Katalog">
                    </div>
                    <div class="col-md-2 text-md-end pt-md-3">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-design">
                            <i class="ri-delete-bin-line me-1"></i>Hapus
                        </button>
                    </div>
                </div>
            `;
            designContainer.appendChild(div);
        });

        designContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-remove-design');
            if (btn) btn.closest('.sph-design-row').remove();
        });
    }

    if (existingDesignContainer) {
        existingDesignContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-remove-existing-design');
            if (!btn) return;
            const imgId = btn.getAttribute('data-img-id');
            if (imgId && deletedDesignIds) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'delete_image_ids[]';
                hidden.value = imgId;
                deletedDesignIds.appendChild(hidden);
            }
            const row = btn.closest('.sph-design-row');
            if (row) row.remove();
        });
    }

    const countdownEl = document.getElementById('sphUnlockCountdown');
    if (countdownEl) {
        const expiresMs = parseInt(countdownEl.getAttribute('data-expires-ms'), 10);
        const submitBtn = document.getElementById('update');
        const bannerEl = document.getElementById('sphUnlockTimerBanner');

        function tickUnlockTimer() {
            const diff = expiresMs - Date.now();
            if (diff <= 0) {
                countdownEl.textContent = 'Waktu edit 6 jam telah habis';
                countdownEl.className = 'badge bg-danger text-white fw-semibold';
                if (bannerEl) {
                    bannerEl.style.background = 'rgba(239, 68, 68, 0.14)';
                    bannerEl.style.borderColor = 'rgba(239, 68, 68, 0.4)';
                    bannerEl.style.color = '#FCA5A5';
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.title = 'Batas waktu edit 6 jam sudah berakhir';
                }
                return;
            }
            const totalSec = Math.floor(diff / 1000);
            const h = Math.floor(totalSec / 3600);
            const m = Math.floor((totalSec % 3600) / 60);
            const s = totalSec % 60;
            countdownEl.textContent = `Sisa ${h}j ${String(m).padStart(2, '0')}m ${String(s).padStart(2, '0')}d`;
            setTimeout(tickUnlockTimer, 1000);
        }

        tickUnlockTimer();
    }
})();
</script>
@endsection
