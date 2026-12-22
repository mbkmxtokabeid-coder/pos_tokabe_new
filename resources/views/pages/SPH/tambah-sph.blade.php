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
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Tambah Surat Penawaran Harga (SPH)</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('sph.index') }}">SPH</a></li>
                            <li class="breadcrumb-item active">Tambah SPH</li>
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

        <div class="row justify-content-center mb-4">
            <div class="col-xxl-12">
                <div class="card mb-4">
                    <form method="POST" action="{{ route('sph.store') }}" id="sphForm" enctype="multipart/form-data">
                        @csrf

                        {{-- BAGIAN ATAS: IDENTITAS SURAT (KIRI) & LOGO TKB (KANAN) --}}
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
                                            <input type="text" class="form-control bg-light border-0 fw-bold @error('nomor_sph') is-invalid @enderror" id="nomor_sph" name="nomor_sph" value="{{ old('nomor_sph', $nomorSph) }}" style="color: #6366F1 !important; letter-spacing: 0.02em;" required>
                                            <small class="text-muted d-block mt-1">Otomatis dibuat sistem, tetap bisa diedit manual sesuai kebutuhan (contoh: 189/SPH-TKB/XII/2026).</small>
                                            @error('nomor_sph')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-2 col-lg-9">
                                        <div class="col-lg-6 mb-2 mb-lg-0">
                                            <label for="tanggal_sph">Tanggal Surat <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control bg-light border-0 @error('tanggal_sph') is-invalid @enderror" id="tanggal_sph" name="tanggal_sph" value="{{ old('tanggal_sph', $hariIni) }}" required>
                                            @error('tanggal_sph')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="kota">Kota</label>
                                            <input type="text" class="form-control bg-light border-0 @error('kota') is-invalid @enderror" id="kota" name="kota" value="{{ old('kota', 'Medan') }}" placeholder="Medan">
                                            @error('kota')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- LOGO TKB DI POJOK KANAN ATAS --}}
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

                            {{-- 2 KOLOM: KEPADA YTH. & INFORMASI SURAT (KIRI) + PENANDATANGAN & CATATAN PENUTUP (KANAN) --}}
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
                                            <input type="text" class="form-control" id="lampiran" name="lampiran" value="{{ old('lampiran', '1 (Satu) Hal') }}" placeholder="Contoh: 1 (Satu) Hal">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="perihal" class="col-md-4 col-form-label col-form-label-md">Hal / Perihal <span class="text-danger">*</span></label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control @error('perihal') is-invalid @enderror" id="perihal" name="perihal" value="{{ old('perihal', 'Penawaran Harga') }}" placeholder="Contoh: Penawaran Harga" required>
                                            @error('perihal')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_instansi" class="col-md-4 col-form-label col-form-label-md">Tujuan / Instansi <span class="text-danger">*</span></label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control @error('tujuan_instansi') is-invalid @enderror" id="tujuan_instansi" name="tujuan_instansi" value="{{ old('tujuan_instansi') }}" placeholder="Contoh: Komandan Pangkalan TNI AL (Danlanal) Lhokseumawe" required>
                                            @error('tujuan_instansi')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_nama" class="col-md-4 col-form-label col-form-label-md">Nama Penerima / Pejabat</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="tujuan_nama" name="tujuan_nama" value="{{ old('tujuan_nama') }}" placeholder="Opsional (Contoh: Kolonel Laut (P) Akhbar Faizal Harahap, S.E.)">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tujuan_lokasi" class="col-md-4 col-form-label col-form-label-md">Lokasi Tujuan</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="tujuan_lokasi" name="tujuan_lokasi" value="{{ old('tujuan_lokasi', 'Ditempat.') }}" placeholder="Ditempat.">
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
                                            <input type="text" class="form-control" id="nama_penandatangan" name="nama_penandatangan" value="{{ old('nama_penandatangan', 'Yusni Kurniasih') }}" placeholder="Yusni Kurniasih">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="jabatan_penandatangan" class="col-md-4 col-form-label col-form-label-md">Jabatan</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" id="jabatan_penandatangan" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', 'Direktur') }}" placeholder="Direktur">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <label for="catatan" class="col-md-4 col-form-label col-form-label-md">Catatan Bawah Tabel</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control" id="catatan" name="catatan" rows="2" placeholder="{{ $defaultCatatan }}">{{ old('catatan', $defaultCatatan) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <label for="penutup" class="col-md-4 col-form-label col-form-label-md">Kalimat Penutup</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control" id="penutup" name="penutup" rows="2" placeholder="{{ $defaultPenutup }}">{{ old('penutup', $defaultPenutup) }}</textarea>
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
                                        Tulis narasi pembuka sekaligus atur tabel penawaran layaknya di Microsoft Word (tebal, miring, garis bawah, ukuran huruf, rata teks, tambah/hapus baris &amp; kolom tabel). Klik di dalam sel tabel untuk memunculkan <strong>Alat Tabel</strong>.
                                    </small>
                                </div>
                            </div>

                            <div class="mb-2">
                                <textarea class="form-control" id="pembuka" name="pembuka" rows="10">{{ old('pembuka', $defaultPembuka) }}</textarea>
                            </div>

                            {{-- LAMPIRAN PREVIEW DESAIN (HALAMAN 2 OPSIONAL) --}}
                            <div class="mt-4 pt-3 border-top border-top-dashed">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                    <div>
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-attachment-2 text-info"></i> Lampiran Preview Desain (Halaman 2 — Opsional)
                                        </span>
                                        <small class="d-block text-muted">Jika diunggah, gambar (JPG/PNG/WEBP) atau file PDF akan otomatis tampil rapi di halaman ke-2 saat cetak SPH.</small>
                                    </div>
                                    <button type="button" id="btnAddDesignRow" class="btn btn-soft-secondary btn-sm fw-medium">
                                        <i class="ri-file-add-line me-1"></i> Tambah Lampiran
                                    </button>
                                </div>
                                <div id="designPreviewContainer"></div>
                            </div>

                            {{-- TOMBOL AKSI --}}
                            <div class="hstack gap-2 justify-content-start d-print-none mt-4">
                                <button type="submit" id="simpan" class="btn btn-primary btn-simpan-tokabe">
                                    <i class="ri-save-3-line align-bottom me-1"></i>Simpan Surat SPH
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
    const btnAddDesign = document.getElementById('btnAddDesignRow');
    const tglInput = document.getElementById('tanggal_sph');
    const nomorInput = document.getElementById('nomor_sph');
    const pembukaEl = document.getElementById('pembuka');
    let nomorEditedManually = false;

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

    if (nomorInput) {
        nomorInput.addEventListener('input', () => {
            nomorEditedManually = true;
        });
    }

    if (tglInput && nomorInput) {
        tglInput.addEventListener('change', () => {
            if (nomorEditedManually || !tglInput.value) return;
            fetch(`{{ route('sph.generate-number') }}?tanggal=${encodeURIComponent(tglInput.value)}`)
                .then((r) => r.json())
                .then((data) => {
                    if (data && data.nomor_sph) nomorInput.value = data.nomor_sph;
                })
                .catch(() => {});
        });
    }
})();
</script>
@endsection
