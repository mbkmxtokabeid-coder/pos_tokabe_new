@extends('layout.template')

@section('head')
<link href="{{ asset('libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('css/invoice-tokabe-form.css') }}?v=20261223m" rel="stylesheet" type="text/css" />
<style>
    input[type="date"].form-control {
        color-scheme: dark;
    }
    .invoice-table .product-removal button.btn-danger {
        background-color: var(--danger-subtle) !important;
        color: var(--danger-text) !important;
        border: 1px solid var(--danger-border) !important;
        border-radius: var(--radius-sm, 6px) !important;
        font-size: 12px !important;
        font-weight: 500 !important;
        padding: 6px 12px !important;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 120ms ease !important;
        cursor: pointer;
    }
    .invoice-table .product-removal button.btn-danger:hover {
        background-color: rgba(239, 68, 68, 0.25) !important;
        color: #FFFFFF !important;
        border-color: rgba(239, 68, 68, 0.6) !important;
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @php
            $waTargetEditForm = '628116029999';
            $msgUnlockEditForm = urlencode("Halo, saya ingin meminta approval untuk membuka akses (Unlock / Edit) invoice Telkomsel *#{$inv->nomor_invoice}* atas nama *{$inv->customer}* guna perubahan data / pengisian Nomor Faktur Pajak. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));
        @endphp

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <h4 class="mb-sm-0">Edit Invoice Telkomsel</h4>
                        <span style="display:inline-flex;align-items:center;height:21px;padding:0 9px;font-size:11px;font-weight:700;border-radius:9999px;background:rgba(220,38,38,0.16);color:#FCA5A5;border:1px solid rgba(220,38,38,0.35);">{{ $inv->nomor_invoice }}</span>
                        @if($isUnlocked)
                            <span class="badge bg-success"><i class="ri-lock-unlock-line me-1"></i>Unlocked</span>
                        @else
                            <span class="badge bg-warning text-dark"><i class="ri-lock-line me-1"></i>Terkunci</span>
                        @endif
                        <span class="badge {{ !empty($inv->no_faktur_pajak) ? 'bg-info text-dark' : 'bg-secondary' }}">
                            {{ !empty($inv->no_faktur_pajak) ? 'Faktur Pajak Lengkap' : 'Faktur Pajak Belum Diisi' }}
                        </span>
                    </div>

                    <div class="page-title-right d-flex align-items-center flex-wrap gap-2">
                        @if($isOwner)
                            @if($isUnlocked)
                                <a href="{{ route('tokabe.lock', $inv->id) }}" class="btn btn-warning btn-sm px-3 py-1 text-dark fw-semibold" style="border-radius: 7px;">
                                    <i class="ri-lock-line me-1"></i> Lock Invoice
                                </a>
                            @else
                                <a href="{{ route('tokabe.approval.page', $inv->id) }}" class="btn btn-success btn-sm px-3 py-1 fw-semibold" style="border-radius: 7px;">
                                    <i class="ri-lock-unlock-line me-1"></i> Unlock / Approval
                                </a>
                            @endif
                        @endif
                        <ol class="breadcrumb m-0 ms-1">
                            <li class="breadcrumb-item"><a href="{{ route('list_invoice_tokabe') }}">Invoice</a></li>
                            <li class="breadcrumb-item active">Edit Invoice Telkomsel</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        @if($isLocked)
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mb-3" role="alert" style="background: rgba(245, 158, 11, 0.12); border-left: 4px solid #f59e0b !important; border-radius: 10px;">
                <i class="ri-lock-2-line fs-20 text-warning mt-1"></i>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-semibold text-warning">Status: Invoice Telkomsel Terkunci (Read-Only)</h6>
                    <p class="mb-2 text-muted" style="font-size: 13px;">
                        Invoice ini dalam keadaan terkunci. Anda tidak dapat mengubah data atau mengisi <strong>No. Faktur Pajak</strong> sampai mendapatkan persetujuan (Unlock) dari Owner melalui WhatsApp (+62 811-6029-999).
                    </p>
                    <a href="https://wa.me/{{ $waTargetEditForm }}?text={{ $msgUnlockEditForm }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning text-dark fw-semibold">
                        <i class="ri-whatsapp-line me-1"></i>Request Unlock / Edit via WA (+62 811-6029-999)
                    </a>
                </div>
            </div>
        @endif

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
                    <form method="POST" action="{{ route('update.inv.telkomsel', $inv->id) }}" id="telkomsel_edit_form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="list_page" value="{{ request()->query('list_page') }}">

                        {{-- BAGIAN ATAS: INFORMASI INVOICE (KIRI), LOGO TKB & TELKOMSEL (KANAN), & DATA BILL TO / PAY TO --}}
                        <div class="card-body border-bottom border-bottom-dashed p-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="row g-3 mb-2">
                                        <div class="col-lg-8 col-sm-6">
                                            <label for="format-invoice-display">Invoice</label>
                                            <div class="input-light">
                                                <input type="text" class="form-control bg-light border-0 fw-medium" id="format-invoice-display" value="Telkomsel Format" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- NOMOR INVOICE --}}
                                    <div class="row mb-3 col-lg-8 col-sm-12">
                                        <div class="col-12">
                                            <label class="form-label mb-2 fw-semibold text-white fs-13 d-flex align-items-center gap-1.5" for="nomor_invoice">
                                                <i class="ri-barcode-box-line text-primary"></i> Invoice No
                                            </label>
                                            <input type="text" class="form-control bg-light border-0 fw-bold" id="nomor_invoice" value="{{ $inv->nomor_invoice }}" style="color: #6366F1 !important; letter-spacing: 0.02em;" readonly>
                                        </div>
                                    </div>

                                    {{-- INVOICE DATE & DELIVERY DATE --}}
                                    <div class="row mb-2 col-lg-9">
                                        <div class="col-lg-6 mb-2 mb-lg-0">
                                            <label for="tgl_jual">Invoice Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control bg-light border-0 @error('tgl_jual') is-invalid @enderror" id="tgl_jual" name="tgl_jual" value="{{ old('tgl_jual', $tglJual) }}" required>
                                            <input type="hidden" name="jam" value="{{ $jamJual }}">
                                            @error('tgl_jual')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-lg-6">
                                            <label for="tgl_selesai">Delivery Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control bg-light border-0 @error('tgl_selesai') is-invalid @enderror" id="tgl_selesai" name="tgl_selesai" value="{{ old('tgl_selesai', $tglSelesai) }}" required>
                                            @error('tgl_selesai')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- LOGO TKB & TELKOMSEL DI POJOK KANAN ATAS --}}
                                <div class="col-lg-5 ms-auto">
                                    <div class="profile-user mx-auto mb-3">
                                        <div class="d-block">
                                            <span class="overflow-hidden border border-dashed d-flex align-items-center justify-content-center gap-3 gap-sm-4 rounded mx-auto" style="width: fit-content; max-width: 100%; padding: 16px 24px !important;">
                                                <img src="{{ asset('images/LogoTKB.png') }}" class="user-profile-image img-fluid" alt="Logo TKB" style="height: clamp(72px, 9vw, 112px); width: auto; object-fit: contain;">
                                                <span style="display: inline-block; width: 1px; height: 64px; background: rgba(255, 255, 255, 0.14); flex-shrink: 0;"></span>
                                                <img src="{{ asset('images/logo-telkomsel.svg') }}" class="user-profile-image img-fluid" alt="Logo Telkomsel" style="height: clamp(72px, 9vw, 112px); width: auto; object-fit: contain;">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- FORM BILL TO (KIRI) & PAY TO KUSTOMISASI + FAKTUR PAJAK (KANAN) --}}
                            <div class="row mt-4 g-4">
                                {{-- KOLOM KIRI: BILL TO & INFORMASI DOKUMEN --}}
                                <div class="col-lg-6">
                                    <div class="mb-3 pb-2 border-bottom border-bottom-dashed">
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-building-2-line text-primary"></i> Bill To &amp; Informasi Dokumen
                                        </span>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="pelanggan" class="col-md-5 col-form-label col-form-label-md">Bill To (Nama Instansi / Tujuan) <span class="text-danger">*</span></label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control form-control-md @error('pelanggan') is-invalid @enderror" id="pelanggan" name="pelanggan" value="{{ old('pelanggan', $inv->customer) }}" required>
                                            @error('pelanggan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <div class="col-md-5 pt-md-1">
                                            <label for="bill_to_address" class="form-label col-form-label col-form-label-md mb-0">Alamat Bill To</label>
                                            <small class="d-block text-muted" style="font-size: 11px;">(Ditampilkan di bawah Bill To)</small>
                                        </div>
                                        <div class="col-md-7">
                                            <textarea class="form-control @error('bill_to_address') is-invalid @enderror" id="bill_to_address" name="bill_to_address" rows="4">{{ old('bill_to_address', $inv->bill_to_address) }}</textarea>
                                            @error('bill_to_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="npwp" class="col-md-5 col-form-label col-form-label-md">NPWP <span class="text-danger">*</span></label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control @error('npwp') is-invalid @enderror" id="npwp" name="npwp" placeholder="40.705.203.4-124.000" value="{{ old('npwp', $inv->npwp) }}" required>
                                            @error('npwp')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="tlp" class="col-md-5 col-form-label col-form-label-md">No. Telepon</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control @error('tlp') is-invalid @enderror" id="tlp" name="tlp" value="{{ old('tlp', $inv->no_telepon) }}">
                                            @error('tlp')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="no_po" class="col-md-5 col-form-label col-form-label-md">NO PO <span class="text-danger">*</span></label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control @error('no_po') is-invalid @enderror" id="no_po" name="no_po" placeholder="Contoh: 4300022091" value="{{ old('no_po', $inv->no_po) }}" required>
                                            @error('no_po')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="no_bast" class="col-md-5 col-form-label col-form-label-md">NO BAST <span class="text-danger">*</span></label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control @error('no_bast') is-invalid @enderror" id="no_bast" name="no_bast" placeholder="Contoh: 0101808504" value="{{ old('no_bast', $inv->no_bast) }}" required>
                                            @error('no_bast')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="reference_buyer" class="col-md-5 col-form-label col-form-label-md">Reference / Buyer (Opsional)</label>
                                        <div class="col-md-7">
                                            <input type="text" class="form-control @error('reference_buyer') is-invalid @enderror" id="reference_buyer" name="reference_buyer" placeholder="Opsional" value="{{ old('reference_buyer', $inv->reference_buyer) }}">
                                            @error('reference_buyer')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="adm" class="col-md-5 col-form-label col-form-label-md">Nama Admin <span class="text-danger">*</span></label>
                                        <div class="col-md-7">
                                            <select class="form-select @error('adm') is-invalid @enderror" id="adm" name="adm" required>
                                                @foreach($admins as $a)
                                                    <option value="{{ $a->id }}" {{ old('adm', $inv->admin) == $a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
                                                @endforeach
                                            </select>
                                            @error('adm')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- KOLOM KANAN: PAY TO (KUSTOMISASI) & NO. FAKTUR PAJAK --}}
                                <div class="col-lg-6">
                                    <div class="mb-3 pb-2 border-bottom border-bottom-dashed">
                                        <span class="fw-semibold text-white fs-13 d-inline-flex align-items-center gap-1.5">
                                            <i class="ri-bank-card-line text-success"></i> Pay To (Kustomisasi)
                                        </span>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="pay_to_name" class="col-md-4 col-form-label col-form-label-md">Nama Pay To</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control form-control-md @error('pay_to_name') is-invalid @enderror" id="pay_to_name" name="pay_to_name" placeholder="PT. Total Karya Berkah" value="{{ old('pay_to_name', $inv->pay_to_name ?: $defaultPayToName) }}">
                                            @error('pay_to_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-start">
                                        <div class="col-md-4 pt-md-1">
                                            <label for="pay_to_address" class="form-label col-form-label col-form-label-md mb-0">Alamat Pay To</label>
                                            <small class="d-block text-muted" style="font-size: 11px;">(Ditampilkan di bawah Pay To)</small>
                                        </div>
                                        <div class="col-md-8">
                                            <textarea class="form-control @error('pay_to_address') is-invalid @enderror" id="pay_to_address" name="pay_to_address" rows="4" placeholder="Alamat perusahaan penerima pembayaran">{{ old('pay_to_address', $inv->pay_to_address ?: $defaultPayToAddress) }}</textarea>
                                            @error('pay_to_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <label for="pay_to_email" class="col-md-4 col-form-label col-form-label-md">Email Pay To</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control @error('pay_to_email') is-invalid @enderror" id="pay_to_email" name="pay_to_email" placeholder="totalkaryaberkah@gmail.com" value="{{ old('pay_to_email', $inv->pay_to_email !== null ? $inv->pay_to_email : $defaultPayToEmail) }}">
                                            @error('pay_to_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    @if($isUnlocked || $isOwner || !empty($inv->no_faktur_pajak))
                                    <div class="mt-4 pt-3 border-top border-top-dashed">
                                        <div class="mb-2">
                                            <span class="fw-semibold fs-13 d-inline-flex align-items-center gap-1.5" style="color: #38BDF8;">
                                                <i class="ri-file-shield-2-line"></i> Nomor Faktur Pajak (Diisi saat Unlock)
                                            </span>
                                        </div>
                                        <div class="row mb-2 align-items-start">
                                            <label for="no_faktur_pajak" class="col-md-4 col-form-label col-form-label-md">No. Faktur Pajak</label>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control @error('no_faktur_pajak') is-invalid @enderror" id="no_faktur_pajak" name="no_faktur_pajak" placeholder="Contoh: 010.000-26.00000001" value="{{ old('no_faktur_pajak', $inv->no_faktur_pajak) }}" style="border-color: rgba(56, 189, 248, 0.5) !important;">
                                                <small class="text-muted d-block mt-1">Nomor Faktur Pajak akan otomatis tampil pada pratinjau cetak &amp; PDF invoice Telkomsel.</small>
                                                @error('no_faktur_pajak')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN TENGAH & BAWAH: TABEL ITEM, PEMBAYARAN, TOTAL, & TOMBOL AKSI --}}
                        <div class="card-body p-4">
                            <div class="table-responsive invoice-table-wrap">
                                <table class="invoice-table dt-responsive table table-borderless table-nowrap mb-0" id="itemsTable">
                                    <thead class="align-middle">
                                        <tr class="table-active">
                                            <th scope="col" style="width: 42px;">#</th>
                                            <th scope="col" style="min-width: 240px;">Description <span class="text-danger">*</span></th>
                                            <th scope="col" style="width: 96px; min-width: 88px;">Unit</th>
                                            <th scope="col" style="width: 135px; min-width: 120px;">Unit Price (IDR)</th>
                                            <th scope="col" style="width: 88px; min-width: 78px;">Quantity <span class="text-danger">*</span></th>
                                            <th scope="col" class="text-center" style="width: 140px; min-width: 125px;">Amount IDR <span class="text-danger">*</span></th>
                                            <th scope="col" class="text-end" style="width: 88px; min-width: 84px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        @forelse($inv->penjualanBarang as $idx => $line)
                                            <tr class="product item-row">
                                                <th scope="row" class="product-id">{{ $idx + 1 }}</th>
                                                <td class="text-start">
                                                    <textarea name="deskripsi_item[]" class="form-control bg-light border-0" rows="2" placeholder="Deskripsi pekerjaan / layanan" required>{{ $line->deskripsi_item }}</textarea>
                                                </td>
                                                <td>
                                                    <input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control bg-light border-0 text-center input-unit" value="{{ preg_replace('/[^0-9]/', '', (string) $line->satuan) }}" placeholder="Opsional">
                                                </td>
                                                <td>
                                                    <input type="text" name="hrg[]" class="form-control product-price bg-light border-0 text-end input-price" value="{{ (float)$line->harga > 0 ? number_format($line->harga, 0, ',', '.') : '' }}" placeholder="Opsional">
                                                </td>
                                                <td>
                                                    <div class="input-step">
                                                        <input type="number" name="qty[]" class="text-center input-qty" min="1" value="{{ $line->qty }}" required>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <input type="text" name="amount[]" class="form-control bg-light border-0 product-line-price text-end fw-bold input-amount" value="{{ number_format($line->jumlah_harga, 0, ',', '.') }}" placeholder="0" required>
                                                </td>
                                                <td class="product-removal">
                                                    <button type="button" class="btn btn-danger btn-sm btn-remove-row" title="Hapus baris">
                                                        <i class="ri-delete-bin-5-line me-1"></i>Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr class="product item-row">
                                                <th scope="row" class="product-id">1</th>
                                                <td class="text-start">
                                                    <textarea name="deskripsi_item[]" class="form-control bg-light border-0" rows="2" placeholder="Deskripsi pekerjaan / layanan" required></textarea>
                                                </td>
                                                <td>
                                                    <input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control bg-light border-0 text-center input-unit" placeholder="Opsional">
                                                </td>
                                                <td>
                                                    <input type="text" name="hrg[]" class="form-control product-price bg-light border-0 text-end input-price" placeholder="Opsional">
                                                </td>
                                                <td>
                                                    <div class="input-step">
                                                        <input type="number" name="qty[]" class="text-center input-qty" min="1" value="1" required>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <input type="text" name="amount[]" class="form-control bg-light border-0 product-line-price text-end fw-bold input-amount" placeholder="0" required>
                                                </td>
                                                <td class="product-removal">
                                                    <button type="button" class="btn btn-danger btn-sm btn-remove-row" title="Hapus baris">
                                                        <i class="ri-delete-bin-5-line me-1"></i>Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td colspan="2">
                                                <button type="button" id="btnAddRow" class="btn btn-soft-secondary fw-medium">
                                                    <i class="ri-add-fill me-1 align-bottom"></i> Tambah Baris
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            {{-- DETAIL PEMBAYARAN & TOTAL (SERASI DENGAN HALAMAN TAMBAH INVOICE TELKOMSEL) --}}
                            <div class="mt-3" style="max-width: 760px; width: 100%;">
                                <div class="row mb-2 align-items-center g-2">
                                    <label for="jns_pem" class="col-md-4 col-form-label col-form-label-md mb-0">Jenis Pembayaran <span class="text-danger">*</span></label>
                                    <div class="col-md-8">
                                        <select class="form-select bg-light @error('jns_pem') is-invalid @enderror" id="jns_pem" name="jns_pem" required>
                                            @foreach(['PO' => 'PO (Belum Lunas)', 'Transfer DP' => 'Transfer DP', 'Transfer Lunas' => 'Transfer Lunas', 'Cash Belum Lunas' => 'Cash Belum Lunas'] as $val => $lbl)
                                                <option value="{{ $val }}" {{ old('jns_pem', $inv->jenis_pembayaran) == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                        @error('jns_pem')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="no_rek" class="col-md-4 col-form-label col-form-label-md mb-0">Rekening Pembayaran (Bank) <span class="text-danger">*</span></label>
                                    <div class="col-md-8">
                                        @php $curTelkomselRek = old('no_rek', $inv->no_rek); @endphp
                                        <select class="form-select bg-light @error('no_rek') is-invalid @enderror" id="no_rek" name="no_rek" required>
                                            @forelse($rekenings as $rek)
                                                @php
                                                    $selTelRek = ((string) $curTelkomselRek === (string) $rek->id)
                                                        || (mb_strtolower(trim((string) $curTelkomselRek)) === mb_strtolower(trim((string) $rek->nama_bank)));
                                                @endphp
                                                <option value="{{ $rek->id }}" {{ $selTelRek ? 'selected' : '' }}>
                                                    {{ $rek->nama_bank }} - {{ $rek->nomor_rekening }} ({{ $rek->atas_nama }})
                                                </option>
                                            @empty
                                                <option value="Bank Mandiri">Bank Mandiri - 1050009589999 (PT. Total Karya Berkah)</option>
                                            @endforelse
                                        </select>
                                        @error('no_rek')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="dispGross" class="col-md-4 col-form-label col-form-label-md mb-0">Gross Amount</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control bg-light border-0" id="dispGross" value="IDR 0" readonly>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="ppn" class="col-md-4 col-form-label col-form-label-md mb-0">VAT / PPN (%)</label>
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" max="100" class="form-control bg-light border-0 @error('ppn') is-invalid @enderror" id="ppn" name="ppn" value="{{ old('ppn', $inv->ppn ?? 11) }}">
                                            <span class="input-group-text bg-light border-0 text-muted">%</span>
                                        </div>
                                        @error('ppn')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="kode_ppn" class="col-md-4 col-form-label col-form-label-md mb-0">Kode Faktur PPN</label>
                                    <div class="col-md-8">
                                        @php $selKodePpn = old('kode_ppn', $inv->kode_ppn ?: '03'); @endphp
                                        <select class="form-select bg-light border-0" id="kode_ppn" name="kode_ppn">
                                            <option value="03" {{ $selKodePpn === '03' ? 'selected' : '' }}>03 - Pemungut BUMN / Telkomsel (WAPU)</option>
                                            <option value="02" {{ $selKodePpn === '02' ? 'selected' : '' }}>02 - Pemungut Instansi Pemerintah (WAPU)</option>
                                            <option value="01" {{ $selKodePpn === '01' ? 'selected' : '' }}>01 - Non Pemungut PPN (Swasta)</option>
                                            <option value="04" {{ $selKodePpn === '04' ? 'selected' : '' }}>04 - DPP Nilai Lain</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="dispVat" class="col-md-4 col-form-label col-form-label-md mb-0">VAT (<span id="dispPpnPct">{{ $inv->ppn ?? 11 }}</span>%)</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control bg-light border-0" id="dispVat" value="IDR 0" readonly>
                                        <small class="text-info d-none" id="wapuHint">PPN dipungut &amp; disetor langsung oleh Pemungut (WAPU), tidak menambah tagihan kas.</small>
                                    </div>
                                </div>

                                <div class="row mb-2 align-items-center g-2">
                                    <label for="pph" class="col-md-4 col-form-label col-form-label-md mb-0">PPh 23 (%)</label>
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <input type="number" step="0.01" min="0" max="100" class="form-control bg-light border-0" id="pph" name="pph" value="{{ old('pph', $inv->pph ?? 0) }}">
                                            <span class="input-group-text bg-light border-0 text-muted">%</span>
                                        </div>
                                        <small class="text-danger" id="dispPph"></small>
                                    </div>
                                </div>

                                <div class="row mb-1 align-items-center g-2">
                                    <label for="dispNet" class="col-md-4 col-form-label col-form-label-md mb-0">Net Amount (Tagihan)</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control bg-light border-0 fw-bold" id="dispNet" value="IDR 0" style="color: #34D399 !important;" readonly>
                                    </div>
                                </div>
                            </div>

                            {{-- TOMBOL AKSI (RATA KIRI SAMA SEPERTI TAMBAH INVOICE TELKOMSEL) --}}
                            <div class="hstack gap-2 justify-content-start d-print-none mt-4">
                                @if($isLocked)
                                    <button type="button" class="btn btn-secondary btn-cancel-tokabe" disabled>
                                        <i class="ri-lock-line align-bottom me-1"></i>Terkunci (Read-Only)
                                    </button>
                                @else
                                    <button type="submit" id="update" class="btn btn-primary btn-simpan-tokabe">
                                        <i class="ri-save-3-line align-bottom me-1"></i>Perbarui Invoice Telkomsel
                                    </button>
                                @endif
                                <a href="{{ route('list_invoice_tokabe', array_filter(['list_page' => request()->query('list_page')])) }}" class="btn btn-secondary btn-cancel-tokabe">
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
<script>
(function () {
    const itemsBody = document.getElementById('itemsBody');
    const btnAddRow = document.getElementById('btnAddRow');
    const ppnInput = document.getElementById('ppn');
    const kodePpnInput = document.getElementById('kode_ppn');
    const pphInput = document.getElementById('pph');

    function formatIDR(num) {
        return Math.round(num || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    function parseNum(val) {
        return parseFloat(String(val || '').replace(/[^0-9]/g, '')) || 0;
    }
    function parseUnitNum(val) {
        return parseInt(String(val || '').replace(/[^0-9]/g, ''), 10) || 0;
    }
    function renumberRows() {
        itemsBody.querySelectorAll('tr.item-row').forEach((row, idx) => {
            const numCell = row.querySelector('.product-id');
            if (numCell) numCell.textContent = idx + 1;
        });
    }
    function recalcSummary() {
        let gross = 0;
        itemsBody.querySelectorAll('tr.item-row').forEach((row) => {
            gross += parseNum(row.querySelector('.input-amount').value);
        });
        const ppnPct = Math.max(0, parseFloat(ppnInput.value) || 0);
        const kodePpn = kodePpnInput ? kodePpnInput.value : '03';
        const pphPct = pphInput ? Math.max(0, parseFloat(pphInput.value) || 0) : 0;
        const vat = Math.round((ppnPct / 100) * gross);
        const pphNom = Math.round((pphPct / 100) * gross);
        const isWapu = ppnPct > 0 && (kodePpn === '02' || kodePpn === '03');
        const net = Math.max(0, gross + (isWapu ? 0 : vat) - pphNom);
        document.getElementById('dispPpnPct').textContent = ppnPct;
        document.getElementById('dispGross').value = 'IDR ' + formatIDR(gross);
        document.getElementById('dispVat').value = 'IDR ' + formatIDR(vat) + (isWapu ? ' (WAPU)' : '');
        const wapuHint = document.getElementById('wapuHint');
        if (wapuHint) wapuHint.classList.toggle('d-none', !isWapu);
        const dispPph = document.getElementById('dispPph');
        if (dispPph) dispPph.textContent = pphNom > 0 ? ('Potongan PPh: - IDR ' + formatIDR(pphNom)) : '';
        document.getElementById('dispNet').value = 'IDR ' + formatIDR(net);
    }
    function recalcRowFromUnitPrice(row) {
        const price = parseNum(row.querySelector('.input-price').value);
        const unitVal = row.querySelector('.input-unit').value;
        const unitNum = parseUnitNum(unitVal);
        const qty = Math.max(1, parseFloat(row.querySelector('.input-qty').value) || 1);
        const amountEl = row.querySelector('.input-amount');

        if (price > 0) {
            const multiplier = unitNum > 0 ? unitNum : qty;
            amountEl.value = formatIDR(Math.round(price * multiplier));
        }
    }

    itemsBody.addEventListener('input', (e) => {
        const row = e.target.closest('tr.item-row');
        if (!row) return;

        if (e.target.classList.contains('input-price')) {
            const raw = parseNum(e.target.value);
            e.target.value = raw > 0 ? formatIDR(raw) : '';
            recalcRowFromUnitPrice(row);
        } else if (e.target.classList.contains('input-unit')) {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            recalcRowFromUnitPrice(row);
        } else if (e.target.classList.contains('input-qty')) {
            recalcRowFromUnitPrice(row);
        } else if (e.target.classList.contains('input-amount')) {
            const raw = parseNum(e.target.value);
            e.target.value = raw > 0 ? formatIDR(raw) : '';
        }
        recalcSummary();
    });

    itemsBody.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-remove-row');
        if (!btn) return;
        if (itemsBody.querySelectorAll('tr.item-row').length <= 1) return;
        btn.closest('tr.item-row').remove();
        renumberRows();
        recalcSummary();
    });

    btnAddRow.addEventListener('click', () => {
        const nextIdx = itemsBody.querySelectorAll('tr.item-row').length + 1;
        const tr = document.createElement('tr');
        tr.className = 'product item-row';
        tr.innerHTML = `
            <th scope="row" class="product-id">${nextIdx}</th>
            <td class="text-start"><textarea name="deskripsi_item[]" class="form-control bg-light border-0" rows="2" placeholder="Deskripsi pekerjaan / layanan" required></textarea></td>
            <td><input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control bg-light border-0 text-center input-unit" placeholder="Opsional"></td>
            <td><input type="text" name="hrg[]" class="form-control product-price bg-light border-0 text-end input-price" placeholder="Opsional"></td>
            <td><div class="input-step"><input type="number" name="qty[]" class="text-center input-qty" min="1" value="1" required></div></td>
            <td class="text-end"><input type="text" name="amount[]" class="form-control bg-light border-0 product-line-price text-end fw-bold input-amount" placeholder="0" required></td>
            <td class="product-removal"><button type="button" class="btn btn-danger btn-sm btn-remove-row" title="Hapus baris"><i class="ri-delete-bin-5-line me-1"></i>Hapus</button></td>
        `;
        itemsBody.appendChild(tr);
        recalcSummary();
    });

    ppnInput.addEventListener('input', recalcSummary);
    if (kodePpnInput) kodePpnInput.addEventListener('change', recalcSummary);
    if (pphInput) pphInput.addEventListener('input', recalcSummary);
    recalcSummary();

    @if($isLocked)
    document.querySelectorAll('#telkomsel_edit_form input, #telkomsel_edit_form select, #telkomsel_edit_form textarea, #telkomsel_edit_form button[type="button"]').forEach((el) => {
        if (el.name !== '_token' && el.name !== '_method') {
            el.disabled = true;
        }
    });
    @endif
})();
</script>
@endsection
