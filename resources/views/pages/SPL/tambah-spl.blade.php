@extends('layout.template')

@section('head')
<style>
    .spl-form-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.28);
    }
    .spl-form-card .card-body { padding: 22px !important; }
    .spl-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        margin-bottom: 6px;
        display: block;
    }
    .spl-form-card .form-control,
    .spl-form-card .form-select {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #F8F9FA !important;
        border-radius: 8px !important;
        font-size: 13.5px !important;
        padding: 9px 12px !important;
    }
    input[type="date"].form-control { color-scheme: dark; }
    .spl-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #F1F5F9;
        padding-bottom: 8px;
        margin-bottom: 14px;
        border-bottom: 1px solid #282E37;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* WORD-LIKE CKEDITOR CANVAS WITH HIGH-CONTRAST BLACK TOOLBAR */
    .ck-editor-wrapper .ck.ck-toolbar {
        background: #0F172A !important;
        border-color: #334155 !important;
        border-top-left-radius: 8px !important;
        border-top-right-radius: 8px !important;
        padding: 6px 8px !important;
    }
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button {
        color: #F8FAFC !important;
        background: transparent !important;
        border-radius: 5px !important;
    }
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button .ck-icon,
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button .ck-icon *,
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button .ck-button__label {
        color: #F8FAFC !important;
        fill: #F8FAFC !important;
    }
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button:hover,
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-button.ck-on {
        background: #334155 !important;
        color: #FFFFFF !important;
    }
    .ck-editor-wrapper .ck.ck-toolbar .ck.ck-toolbar__separator {
        background: #475569 !important;
    }
    .ck.ck-dropdown__panel {
        background: #1E293B !important;
        border-color: #334155 !important;
    }
    .ck.ck-list__item .ck-button {
        color: #F8FAFC !important;
    }
    .ck.ck-list__item .ck-button:hover,
    .ck.ck-list__item .ck-button.ck-on {
        background: #334155 !important;
        color: #FFFFFF !important;
    }
    .ck-editor-wrapper .ck.ck-editor__main > .ck-editor__editable {
        background: #FFFFFF !important;
        color: #1E293B !important;
        min-height: 520px !important;
        max-height: 75vh;
        overflow-y: auto;
        padding: 20px 26px !important;
        border-color: #CBD5E1 !important;
        border-bottom-left-radius: 8px !important;
        border-bottom-right-radius: 8px !important;
        font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
        font-size: 13px;
        line-height: 1.55;
    }
    .ck-editor-wrapper .ck-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
    }
    .ck-editor-wrapper .ck-content table th,
    .ck-editor-wrapper .ck-content table td {
        border: 1px solid #334155 !important;
        padding: 5px 8px !important;
        color: #111827 !important;
        font-size: 12px;
        text-align: center;
    }
    .ck-editor-wrapper .ck-content table thead th,
    .ck-editor-wrapper .ck-content table tr:first-child th {
        background: #9BC2E6 !important;
        font-weight: 700 !important;
        color: #0F172A !important;
    }
    .ck-editor-wrapper .ck-content figure.table {
        width: 100%;
        margin: 12px 0;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <h4 class="mb-0 text-white fw-bold" style="font-size: 20px;">Tambah Surat Penawaran Lokasi (SPL)</h4>
                <p class="mb-0 mt-1 text-muted" style="font-size: 13px;">Isi informasi surat dan sesuaikan teks atau tabel lokasi layaknya di Microsoft Word</p>
            </div>
            <a href="{{ route('spl.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2" style="border-radius: 8px;">
                <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar SPL
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-4" style="border-radius: 10px;">
                <strong>Periksa kembali isian Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('spl.store') }}" id="splForm">
            @csrf
            <div class="spl-form-card mb-4">
                <div class="card-body">
                    {{-- BAGIAN 1: TANGGAL, NOMOR, HAL, KEPADA YTH --}}
                    <div class="spl-section-title">
                        <i class="ri-file-text-line text-primary"></i> Informasi Surat SPL
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="spl-label" for="tanggal">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal', $today) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="spl-label" for="nomor_spl">Nomor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control fw-bold" id="nomor_spl" name="nomor_spl" value="{{ old('nomor_spl', $nomorSpl) }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="spl-label" for="hal">Hal <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="hal" name="hal" value="{{ old('hal', $defaultHal) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="spl-label" for="kepada_yth">Kepada Yth. <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="kepada_yth" name="kepada_yth" rows="3" placeholder="Nama Penerima&#10;Nama Perusahaan / Instansi&#10;Ditempat" required>{{ old('kepada_yth', $defaultKepadaYth) }}</textarea>
                            <small class="text-muted">Baris pertama &amp; kedua akan dicetak tebal seperti format surat resmi.</small>
                        </div>
                    </div>

                    {{-- BAGIAN 2: RICH TEXT EDITOR (SEPERTI WORD) --}}
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                        <div class="spl-section-title mb-0 border-0 pb-0">
                            <i class="ri-file-word-2-line text-info"></i> Isi Surat &amp; Tabel Lokasi (Editor Seperti Word)
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-warning" id="btnResetTemplate" style="border-radius: 7px;">
                            <i class="ri-refresh-line me-1"></i> Reset ke Template &amp; 128 Lokasi Default
                        </button>
                    </div>
                    <p class="text-muted mb-2" style="font-size: 12.5px;">
                        Anda dapat langsung mengedit teks, mengatur <strong>Bold</strong> / <em>Italic</em>, menambah atau menghapus baris/kolom tabel (klik di dalam sel tabel lalu gunakan menu tabel pada toolbar).
                    </p>
                    <div class="ck-editor-wrapper mb-4">
                        <textarea name="isi_surat" id="isi_surat_editor">{!! old('isi_surat', $defaultIsiSurat) !!}</textarea>
                    </div>

                    {{-- BAGIAN 3: TANDA TANGAN (KIRI BAWAH) --}}
                    <div class="spl-section-title">
                        <i class="ri-quill-pen-line text-success"></i> Tanda Tangan (Kiri Bawah)
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="spl-label" for="penandatangan_id">Nama Penandatangan (Dari Karyawan)</label>
                            <select class="form-select" id="penandatangan_id" name="penandatangan_id">
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($karyawan as $k)
                                    <option value="{{ $k->id }}" {{ old('penandatangan_id', Auth::id()) == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }} ({{ $k->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="spl-label" for="jabatan_penandatangan">Jabatan (Ditampilkan di Bawah Nama)</label>
                            <input type="text" class="form-control" id="jabatan_penandatangan" name="jabatan_penandatangan" placeholder="Contoh: Direktur / Marketing / Account Executive" value="{{ old('jabatan_penandatangan', 'Direktur') }}">
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end flex-wrap gap-2" style="background: #181E26; border-top: 1px solid #282E37; padding: 14px 22px;">
                    <a href="{{ route('spl.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px;">Batal</a>
                    <button type="submit" name="action" value="save" class="btn btn-primary px-4 fw-semibold" style="border-radius: 8px;">
                        <i class="ri-save-3-line me-1"></i> Simpan SPL
                    </button>
                    <button type="submit" name="action" value="save_and_print" class="btn btn-success px-4 fw-semibold" style="border-radius: 8px;">
                        <i class="ri-printer-line me-1"></i> Simpan &amp; Cetak SPL
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('plugins')
<script src="{{ asset('libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
<script src="{{ asset('libs/@ckeditor/ckeditor5-build-classic/build/translations/id.js') }}"></script>
<script>
(function () {
    const defaultTemplateHtml = @json($defaultIsiSurat);
    let splEditor = null;

    ClassicEditor
        .create(document.querySelector('#isi_surat_editor'), {
            language: 'id',
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                    'insertTable', 'blockQuote', '|',
                    'undo', 'redo'
                ],
                shouldNotGroupWhenFull: true
            },
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells'
                ]
            }
        })
        .then((editor) => {
            splEditor = editor;
        })
        .catch((err) => {
            console.error('CKEditor init error:', err);
        });

    document.getElementById('btnResetTemplate').addEventListener('click', () => {
        if (!splEditor) return;
        Swal.fire({
            title: 'Reset ke Template Default?',
            text: 'Isi editor akan dikembalikan ke paragraf pembuka & 128 lokasi default.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) {
                splEditor.setData(defaultTemplateHtml);
            }
        });
    });

    // Update nomor SPL otomatis saat tanggal berubah
    const tglInput = document.getElementById('tanggal');
    const noInput = document.getElementById('nomor_spl');
    tglInput.addEventListener('change', () => {
        if (!tglInput.value) return;
        fetch(`{{ route('spl.generate-number') }}?tanggal=${encodeURIComponent(tglInput.value)}`)
            .then((r) => r.json())
            .then((d) => {
                if (d && d.nomor_spl) noInput.value = d.nomor_spl;
            })
            .catch(() => {});
    });

    document.getElementById('splForm').addEventListener('submit', () => {
        if (splEditor) {
            document.querySelector('#isi_surat_editor').value = splEditor.getData();
        }
    });
})();
</script>
@endsection
