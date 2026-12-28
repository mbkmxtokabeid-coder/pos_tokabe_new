@section('head')
<!-- dropzone css -->

<link rel="stylesheet" href="{{asset('libs/dropzone/dropzone.css')}}" type="text/css" />

<!-- Sweet Alert css-->
<link href="{{asset('libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('css/invoice-tokabe-form.css')}}?v=20261223m" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  .error-help-block{
    color: #ca131e;
  }
</style>
@endsection
@extends('layout.template')
@section('content')
@php
    $waTargetEditForm = '628116029999';
    $msgUnlockEditForm = urlencode("Halo, saya ingin meminta approval untuk membuka akses (Unlock / Edit) invoice *#{$inv->nomor_invoice}* atas nama *{$inv->customer}* guna perubahan data / pengisian Nomor Faktur Pajak. Mohon untuk segera ditinjau 🙏 \n\nKlik link berikut untuk membuka halaman approval:\n" . url("/tokabe-approval/{$inv->id}"));
@endphp
@if($isLocked)
<div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mx-3 mt-3 mb-0" role="alert" style="background: rgba(245, 158, 11, 0.12); border-left: 4px solid #f59e0b !important; border-radius: 10px;">
    <i class="ri-lock-2-line fs-20 text-warning mt-1 flex-shrink-0"></i>
    <div class="flex-grow-1" style="min-width: 0;">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h6 class="mb-0 fw-semibold text-warning">Status: Invoice Terkunci (Read-Only)</h6>
            <span class="badge {{ !empty($inv->no_faktur_pajak) ? 'bg-success' : 'bg-warning text-dark' }}">
                {{ !empty($inv->no_faktur_pajak) ? 'Faktur Pajak Lengkap (Selesai)' : 'Faktur Pajak Belum Diisi' }}
            </span>
        </div>
        <p class="mb-2 text-muted" style="font-size: 13.5px;">
            Invoice ini dalam keadaan terkunci. Anda tidak dapat melakukan perubahan atau mengisi Nomor Faktur Pajak sampai mendapatkan persetujuan (approval) melalui WhatsApp (+62 811-6029-999).
        </p>
        @if(isset($latestApprovalRequest) && $latestApprovalRequest && $latestApprovalRequest->status === 'Pending')
            <div class="alert alert-info py-1 px-2 mb-2 d-inline-flex align-items-center gap-1" style="font-size: 12px;">
                <i class="ri-time-line"></i> Permintaan akses edit sedang menunggu verifikasi Owner (Diajukan pada {{ $latestApprovalRequest->created_at->format('d/m/Y H:i') }}).
            </div>
        @endif
        <div class="d-flex flex-wrap gap-2 align-items-center mt-1">
            <a href="https://wa.me/{{ $waTargetEditForm }}?text={{ $msgUnlockEditForm }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning">
                <i class="ri-whatsapp-line me-1"></i>Request Unlock / Edit via WA (+62 811-6029-999)
            </a>
            @if($isOwner)
                <a href="{{ route('tokabe.approval.page', $inv->id) }}" class="btn btn-sm btn-success">
                    <i class="ri-shield-check-line me-1"></i>Halaman Approval
                </a>
            @endif
        </div>
    </div>
</div>
@else
<div class="alert alert-success border-0 shadow-sm d-flex align-items-start gap-3 p-3 mx-3 mt-3 mb-0" role="alert" style="background: rgba(16, 185, 129, 0.12); border-left: 4px solid #10b981 !important; border-radius: 10px;">
    <i class="ri-lock-unlock-line fs-20 text-success mt-1 flex-shrink-0"></i>
    <div class="flex-grow-1" style="min-width: 0;">
        <h6 class="mb-1 fw-semibold text-success">Akses Edit Terbuka (Unlocked)</h6>
        <p class="mb-0 text-muted" style="font-size: 13.5px;">
            Silakan periksa data dan masukkan <strong>Nomor Faktur Pajak</strong> pada form di bawah. Setelah Anda menekan tombol <strong>Simpan & Kunci Faktur Pajak</strong>, invoice akan otomatis terkunci kembali secara permanen (Status: Selesai).
        </p>
    </div>
</div>
@endif

<div class="page-content">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Edit Invoice</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Invoice</a></li>
                                        <li class="breadcrumb-item active">Edit Invoice</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row justify-content-center">
                       <div class="col-xxl-12">
                         <div class="card">
                           <form action="{{ route('update-invoiceTokabe',['id'=> $inv->id]) }}" method ="POST" enctype="multipart/form-data" id="invoice_form" data-invoice-id="{{ $inv->id }}">
                            @csrf
                            @method('put')
                            <input type="hidden" name="list_page" value="{{ request()->query('list_page') }}">
                             <div class="card-body border-bottom border-bottom-dashed p-4">
                               <div class="row">
                                 <div class="col-lg-6">
                                   <div class="row g-3 mb-2">
                                       <!--end col-->

                                      <div class="col-lg-8 col-sm-6">
                                         <label for="choices-invoice">Invoice</label>
                                            <div class="input-light">
                                               <input type="text" class="form-control bg-light border-0 fw-medium" value="Tokabe" readonly><input type="hidden" id="choices-invoice" name="inv" value="5">

                                            </div>
                                      </div>

                                         {{-- End coloumn --}}
                                   </div>
                                   @if(isset($kategoriInvoices) && $kategoriInvoices->count() > 0)
                                   <div class="row g-3 mb-2">
                                       <div class="col-lg-8 col-sm-6">
                                           <label for="kategori_invoice_id">Kategori Invoice</label>
                                           <select class="form-select bg-light border-0" id="kategori_invoice_id" name="kategori_invoice_id">
                                               <option value="">-- Standar Reguler --</option>
                                               @foreach($kategoriInvoices as $katInv)
                                                   <option value="{{ $katInv->id }}" {{ old('kategori_invoice_id', $inv->kategori_invoice_id ?? '') == $katInv->id ? 'selected' : '' }}>{{ $katInv->nama_kategori }}</option>
                                               @endforeach
                                           </select>
                                       </div>
                                   </div>
                                   @endif
                                      <div class="row mb-2 col-lg-8 col-sm-6">
                                          <label for="invoicenoInput">Invoice No</label>
                                          
                                          <div class="col-lg-7">
                                            <input type="text" class="form-control bg-light border-0" id="noInvoice" placeholder="kode Unik" name="kodeUnik" value="{{$nomor_unik}}" readonly="readonly">
                                          </div>
                                      </div>
                                        <!--end col-->
                                      <div class="row mb-2 col-lg-9">

                                          <label for="date-field">Tanggal Penjualan</label>
                                          <div class="col-lg-4">
                                            <input type="text" class="form-control bg-light border-0 flatpickr-input" id="date-field" name="tgl_jual" data-provider="flatpickr" value="{{$inv->tgl_penjualan}}" readonly>
                                          </div>
                                          <div class="col-lg-5">
                                            <div class="input-group">
                                              <input type="text" class="form-control bg-light border-0" id="time-field" placeholder="HH:mm" name="jam" value="{{ $jam }}" title="Jam transaksi (dapat diedit bebas)">
                                              <span class="input-group-text bg-light border-0 text-muted"><i class="ri-time-line"></i></span>
                                            </div>
                                          </div>

                                        </div>
                                        <!--end col-->


                                        <!--end col-->
                                    {{-- </div> --}}

                                 </div>
                                  <!--end col-->
                                 <div class="col-lg-4 ms-auto">
                                  <div class="profile-user mx-auto  mb-3">
                                   <input id="profile-img-file-input" type="file" class="profile-img-file-input"/>
                                   <label for="profile-img-file-input" class="d-block" tabindex="0">
                                    <span class="overflow-hidden border border-dashed d-flex align-items-center justify-content-center rounded" style="width: 256px;">
                                       <img src="{{asset('images/LogoTKB.png')}}" class="card-logo card-logo-dark user-profile-image img-fluid" alt="logo dark">
                                      <img src="{{asset('images/LogoTKB.png')}}" class="card-logo card-logo-light user-profile-image img-fluid" alt="logo light">
                                    </span>
                                   </label>
                                  </div>
                                 </div>
                                {{-- Customer Form --}}
                                 <div class="row mt-2">
                                  <div class="col-xxl-5">
                                  </div>
                                  <div class="col-xxl-7">
                                   {{-- <div class="card no-border border-0"> --}}
                                    <div class="row mb-3">
                                     <label for="customer" class="col-lg-5 col-form-label col-form-label-md">Nama Customer</label>
                                       <div class="col-lg-7">
                                        <input type="text" class="form-control form-control-md @error('pelanggan') is-invalid @enderror" name="pelanggan" id="customer" placeholder="Nama Customer" value="{{ $inv->customer }}" {{ $isLocked ? 'readonly' : '' }}>
                                        @error('pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>
                                      </div>

                                         @php
                                             $currentJenisIdentitas = old('jenis_identitas_pajak', $inv->effective_jenis_identitas_pajak);
                                         @endphp
                                         <div class="row mb-3" style="margin-top: -10px;">
                                           <div class="col-lg-5">
                                               <label for="jenis_identitas_pajak" class="form-label col-form-label col-form-label-md">Jenis Identitas Pajak</label>
                                           </div>
                                           <div class="col-lg-7">
                                               <select class="form-select @error('jenis_identitas_pajak') is-invalid @enderror" id="jenis_identitas_pajak" name="jenis_identitas_pajak" onchange="syncJenisIdentitasPajak(true)" {{ $isLocked ? 'disabled' : '' }}>
                                                   <option value="NPWP" {{ $currentJenisIdentitas === 'NPWP' ? 'selected' : '' }}>NPWP</option>
                                                   <option value="NIK" {{ $currentJenisIdentitas === 'NIK' ? 'selected' : '' }}>NIK</option>
                                                   <option value="Non-PKP" {{ $currentJenisIdentitas === 'Non-PKP' ? 'selected' : '' }}>Non-PKP</option>
                                               </select>
                                               @error('jenis_identitas_pajak')
                                                   <div class="invalid-feedback">{{ $message }}</div>
                                               @enderror
                                           </div>
                                         </div>

                                         <div class="row mb-3" id="row-identitas-pajak-input" style="margin-top: -10px; {{ $currentJenisIdentitas === 'Non-PKP' ? 'display: none;' : '' }}">
                                           <div class="col-lg-5">
                                               <label for="npwp" id="label-identitas-pajak" class="form-label col-form-label col-form-label-md">{{ $currentJenisIdentitas === 'NIK' ? 'NIK' : 'NPWP' }}</label>
                                           </div>
                                           <div class="col-lg-7">
                                               <input type="text" class="form-control @error('npwp') is-invalid @enderror" id="npwp" name="npwp" placeholder="{{ $currentJenisIdentitas === 'NIK' ? 'Contoh: 1271012345670001 (16 digit)' : 'Contoh: 01.234.567.8-901.000' }}" value="{{ old('npwp', $inv->npwp) }}" maxlength="{{ $currentJenisIdentitas === 'NIK' ? '16' : '50' }}" inputmode="{{ $currentJenisIdentitas === 'NIK' ? 'numeric' : 'text' }}" {{ $isLocked ? 'readonly' : '' }}>
                                               <small class="text-muted d-block mt-1" id="hint-identitas-pajak">{{ $currentJenisIdentitas === 'NIK' ? 'Masukkan 16 digit NIK sesuai KTP.' : 'Masukkan nomor NPWP pelanggan jika tersedia.' }}</small>
                                               @error('npwp')
                                                   <div class="invalid-feedback">{{ $message }}</div>
                                               @enderror
                                           </div>
                                       </div>

                                       <div class="row mb-3" style="margin-top: -10px;">
                                           <div class="col-lg-5">
                                               <label for="no_faktur_pajak" class="form-label col-form-label col-form-label-md d-flex align-items-center justify-content-between">
                                                   <span>Nomor Faktur Pajak</span>
                                                   <span class="badge {{ !empty($inv->no_faktur_pajak) ? 'bg-success' : 'bg-warning text-dark' }}" style="font-size: 11px;">
                                                       {{ !empty($inv->no_faktur_pajak) ? 'Lengkap' : 'Wajib Diisi Setelah Unlock' }}
                                                   </span>
                                               </label>
                                           </div>
                                           <div class="col-lg-7">
                                               <input type="text" class="form-control fw-semibold @error('no_faktur_pajak') is-invalid @enderror" id="no_faktur_pajak" name="no_faktur_pajak" placeholder="Contoh: 010.000-24.00000001" value="{{ old('no_faktur_pajak', $inv->no_faktur_pajak) }}" maxlength="50" {{ $isLocked ? 'readonly' : '' }}>
                                               <small class="text-muted d-block mt-1"><i class="ri-information-line me-1"></i>Diisi saat invoice telah dibuka oleh Owner. Menyimpan nomor faktur pajak akan otomatis mengunci invoice secara permanen.</small>
                                               @error('no_faktur_pajak')
                                                   <div class="invalid-feedback">{{ $message }}</div>
                                               @enderror
                                           </div>
                                       </div>


                                       {{-- Start No.Telepon --}}
                                      <div class="row mb-3" style="margin-top: -10px;">
                                       <div class="col-lg-5">
                                        <label for="contactNumber" class="form-label col-form-label col-form-label-md">Nomor Telepon</label>
                                       </div>
                                       <div class="col-lg-7">
                                        <input type="text" class="form-control @error('tlp') is-invalid @enderror" id="phone-number" name="tlp" placeholder="08xxxxxxxx" value="{{ $inv->no_telepon }}">
                                        @error('tlp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>
                                      </div>
                                      {{-- End No.Telepon --}}
                                      {{-- Start Admin --}}
                                      <div class="row mb-3">
                                       <div class="col-lg-5">
                                        <label for="choices-admin" class="form-label col-form-label col-form-label-md">Nama Admin</label>
                                       </div>
                                       {{-- test --}}

                                       <div class="col-lg-7">
                                        <select class="form-control bg-light border-0 @error('adm') is-invalid @enderror" name="adm" data-choices data-choices-search-false id="choices-admin" required>
                                          <option value="{{ $inv->admin }}" selected>{{$nama_adm}}</option>
                                          @foreach ($admin as $adm)
                                          @if ($adm->id != $inv->admin)
                                             <option value="{{$adm->id}}">{{$adm->nama}}</option>
                                          @endif
                                         @endforeach
                                        </select>
                                        @error('adm')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>

                                      </div>
                                      {{-- End Admin --}}
                                      {{-- Start Order By --}}
                                      <div class="row mb-3">
                                       <div class="col-lg-5">
                                          <label for="choices-orderBy" class="form-label col-form-label col-form-label-md">Order Dari</label>
                                       </div>
                                       <div class="col-lg-7">
                                        <select class="form-select bg-light border-0 @error('order') is-invalid @enderror" id="choices-orderBy" name="order" required>
                                        <option value="{{ $inv->order_by }}" selected>{{ $inv->order_by }}</option>
                                        @foreach ($order as $ord)

                                        @if ($inv->order_by != $ord->order_by)
                                        <option value="{{ $ord->order_by }}">{{ $ord->order_by }}</option>
                                        @endif
                                        @endforeach
                                        </select>
                                        @error('order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>
                                      </div>
                                      {{-- End Order By--}}
                                      {{-- start Hide div --}}
                                        <div id="divSales"style="display: none; margin-bottom: -5px;">
                                          <div class="row mb-3">
                                            <div class="col-lg-5">
                                              <label for="colFormLabelNamaSales" class="col-form-label col-form-label-md">Nama Sales</label>
                                            </div>
                                            <div class="col-lg-7" style="margin-top: -10px;">
                                                <input type="text" class="form-control form-control-md mt-2 @error('sales') is-invalid @enderror" id="colFormLabelNamaSales" placeholder="Nama Sales" name="sales" value="{{ $sales }}">
                                                @error('sales')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                          </div>
                                        </div>
                                      {{-- end Hide div --}}
                                      {{-- Start Date --}}
                                      <div class="row mb-3">
                                       <div class="col-lg-5">
                                        <label for="dateInput" class="form-label col-form-label col-form-label-md">Target Penyelesaian  </label>
                                       </div>
                                       <div class="col-lg-7">
                                        <input type="text" class="form-control flatpickr-input @error ('tgl_selesai') is-invalid @enderror" data-provider="flatpickr" data-date-format="Y-m-d" name="tgl_selesai" id="dateInput" placeholder="YYYY-MM-DD" value="{{ $inv->tgl_selesai }}" autocomplete="off">
                                        @error('tgl_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>
                                      </div>
                                     {{-- End Date --}}

                                     @php
                                         $currentLayanan = old('layanan', $inv->layanan ?: 'Reguler');
                                         $currentBiayaExpress = old('biaya_express', $inv->biaya_express > 0 ? number_format($inv->biaya_express, 0, '', ',') : '60,000');
                                         $currentPengantaran = old('pengantaran', $inv->pengantaran ?: 'Ambil di Tempat');
                                         $currentOngkir = old('ongkir', $inv->ongkir > 0 ? number_format($inv->ongkir, 0, '', ',') : '');
                                         $currentAlamatPengiriman = old('alamat_pengiriman', $inv->alamat_pengiriman ?? '');
                                     @endphp

                                     {{-- Start Layanan --}}
                                     <div class="row mb-3">
                                       <div class="col-lg-5">
                                         <label for="select-layanan" class="form-label col-form-label col-form-label-md">Layanan <span class="text-danger">*</span></label>
                                       </div>
                                       <div class="col-lg-7">
                                         <select class="form-select @error('layanan') is-invalid @enderror" id="select-layanan" name="layanan" required>
                                           <option value="Reguler" {{ $currentLayanan === 'Reguler' ? 'selected' : '' }}>Reguler</option>
                                           <option value="Express" {{ $currentLayanan === 'Express' ? 'selected' : '' }}>Express</option>
                                         </select>
                                         @error('layanan')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                       </div>
                                     </div>

                                     {{-- Conditional Biaya Express --}}
                                     <div id="div-biaya-express" style="display: {{ $currentLayanan === 'Express' ? 'block' : 'none' }};">
                                       <div class="row mb-3">
                                         <div class="col-lg-5">
                                           <label for="input-biaya-express" class="form-label col-form-label col-form-label-md">Biaya Express (Rp)</label>
                                         </div>
                                         <div class="col-lg-7">
                                           <input type="text" class="form-control @error('biaya_express') is-invalid @enderror" id="input-biaya-express" name="biaya_express" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' placeholder="60,000" value="{{ $currentBiayaExpress }}">
                                           <small class="text-muted d-block mt-1"><i class="ri-information-line me-1"></i>Default Rp 60.000, dapat diubah sesuai kebutuhan</small>
                                           @error('biaya_express')
                                           <div class="invalid-feedback">{{ $message }}</div>
                                           @enderror
                                         </div>
                                       </div>
                                     </div>
                                     {{-- End Layanan --}}

                                     {{-- Start Pengantaran --}}
                                     <div class="row mb-3">
                                       <div class="col-lg-5">
                                         <label for="select-pengantaran" class="form-label col-form-label col-form-label-md">Pengantaran <span class="text-danger">*</span></label>
                                       </div>
                                       <div class="col-lg-7">
                                         <select class="form-select @error('pengantaran') is-invalid @enderror" id="select-pengantaran" name="pengantaran" required>
                                           <option value="Ambil di Tempat" {{ $currentPengantaran === 'Ambil di Tempat' ? 'selected' : '' }}>Ambil di Tempat</option>
                                           <option value="Dikirim" {{ $currentPengantaran === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                         </select>
                                         @error('pengantaran')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                       </div>
                                     </div>

                                     {{-- Conditional Ongkir & Alamat Pengiriman --}}
                                     <div id="div-pengantaran-dikirim" style="display: {{ $currentPengantaran === 'Dikirim' ? 'block' : 'none' }};">
                                       <div class="row mb-3">
                                         <div class="col-lg-5">
                                           <label for="input-ongkir" class="form-label col-form-label col-form-label-md">Ongkir (Rp)</label>
                                         </div>
                                         <div class="col-lg-7">
                                           <input type="text" class="form-control @error('ongkir') is-invalid @enderror" id="input-ongkir" name="ongkir" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' placeholder="0" value="{{ $currentOngkir }}">
                                           @error('ongkir')
                                           <div class="invalid-feedback">{{ $message }}</div>
                                           @enderror
                                         </div>
                                       </div>
                                       <div class="row mb-3">
                                         <div class="col-lg-5">
                                           <label for="input-alamat-pengiriman" class="form-label col-form-label col-form-label-md">Alamat Pengiriman</label>
                                         </div>
                                         <div class="col-lg-7">
                                           <textarea class="form-control @error('alamat_pengiriman') is-invalid @enderror" id="input-alamat-pengiriman" name="alamat_pengiriman" rows="2" placeholder="Masukkan alamat lengkap pengiriman">{{ $currentAlamatPengiriman }}</textarea>
                                           @error('alamat_pengiriman')
                                           <div class="invalid-feedback">{{ $message }}</div>
                                           @enderror
                                         </div>
                                       </div>
                                     </div>
                                     {{-- End Pengantaran --}}
                                   {{-- </div> --}}
                                  </div>
                                 </div>
                                        {{-- End Customer Form --}}
                                   <!--end row-->
                             <div class="card-body p-4">

                                 <!-- TEMPLATE TERSEMBUNYI UNTUK OPTION MATERIAL DAN BARANG -->
                                 
                                 <div id="template-options-barang" style="display: none;">
                                    <option selected disabled>Pilih Item</option>
                                    @foreach ($jenisBarang as $jns)
                                        <option value="{{$jns->id}}" data-kategori-id="{{$jns->kategori_id}}">{{$jns->jenis_barang}}</option>
                                    @endforeach
                                 </div>
                                 <div id="template-options-item" style="display: none;">
                                    <option selected disabled>Pilih Item</option>
                                    @foreach ($items as $catalogItem)
                                        <option value="{{$catalogItem->id}}" data-jenis-pajak="{{$catalogItem->jenis_pajak}}" data-harga="{{$catalogItem->harga_jual ?? 0}}">{{$catalogItem->nama_item}}</option>
                                    @endforeach
                                 </div>
                                 <!-- END TEMPLATE -->

                               <div class="table-responsive invoice-table-wrap">
                               <table class="invoice-table dt-responsive table table-borderless table-nowrap mb-0">
                                <thead class="align-middle">
                                 <tr class="table-active">
                                  <th scope="col" style="width: 42px;">#</th>
                                  <th scope="col" style="min-width: 240px;">Item</th>
                                  <th scope="col" style="width: 100px; min-width: 92px;">Satuan</th>
                                  <th scope="col" style="width: 130px; min-width: 115px;">
                                   <div class="d-flex currency-select input-light align-items-center">Harga
                                    <select class="form-select border-0 bg-light" data-choices data-choices-search-false id="choices-payment-currency" onchange="otherPayment()">
                                    <option value="Rp">(Rp)</option>
                                    </select>
                                   </div></th>
                                  <th scope="col" style="width: 90px; min-width: 80px;">Quantity</th>
                                  <th scope="col" class="text-center" style="width: 135px; min-width: 120px;">Jumlah Harga</th>
                                  <th scope="col" class="text-end" style="width: 88px; min-width: 84px;"></th>
                                 </tr>
                                </thead>
                                <tbody id="newlink">
                                  @foreach ($penjualan_barang as $index => $jual)
                                  @foreach ($barang[$index] as $item)
                                 <tr id="{{$index + 1}}" class="product">
                                  <th scope="row" class="product-id">{{$index + 1}}</th>
                                   <td class="text-start">
                                    <div class="mb-2">
                                      <label class="visually-hidden" for="productName">Item</label>

                                      {{-- PENTING: NAME MENGGUNAKAN EXPLICIT INDEX AGAR ARRAY TIDAK TERTUKAR SAAT DISUBMIT --}}
                                      @if ($jual->item_id)
                                      <select class="form-select @error('item_id.'.$index) is-invalid @enderror" data-choices data-choices-sorting="true" id="productName-{{$index+1}}" name="item_id[{{$index}}]" >
                                          @foreach ($items as $catalogItem)
                                            <option value="{{$catalogItem->id}}" data-jenis-pajak="{{$catalogItem->jenis_pajak}}" data-harga="{{$catalogItem->harga_jual ?? 0}}" {{ $catalogItem->id == $jual->item_id ? 'selected' : '' }}>{{$catalogItem->nama_item}}</option>
                                          @endforeach
                                      </select>
                                      @else
                                      <select class="form-select @error('barang_id.'.$index) is-invalid @enderror" data-choices data-choices-sorting="true" id="productName-{{$index+1}}" name="barang_id[{{$index}}]" >
                                          <option value="{{ $item->id }}" data-kategori-id="{{$item->kategori_id}}">{{ $item->jenis_barang }}</option>
                                          @foreach ($jenisBarang as $jns)
                                            @if ($item->id != $jns->id)
                                            <option value="{{$jns->id}}" data-kategori-id="{{$jns->kategori_id}}">{{$jns->jenis_barang}}</option>
                                            @endif
                                          @endforeach
                                      </select>
                                      @endif
                                      @error('barang_id.'.$index)
                                      <div class="invalid-feedback">{{ $message }}</div>
                                      @enderror
                                  </div>
                                     <textarea class="form-control bg-light border-0 @error('deskripsi_item.'.$index) is-invalid @enderror" id="productDetails-{{$index+1}}" name="deskripsi_item[{{$index}}]" rows="2" placeholder="Deskripsi Item" >{{$jual->deskripsi_item}}</textarea>
                                     @error('deskripsi_item.'.$index)
                                     <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror

                                     

                                   </td>
                                   <td>
                                    <select class="form-select bg-light border-0 @error ('satuan.'.$index) is-invalid @enderror" style="min-width: 95px;" id="satuan-{{$index+1}}" name="satuan[{{$index}}]" required>
                                    
                                    <option value="{{$jual->satuan}}"selected>{{$jual->satuan}}</option>
                                    @foreach(['Pcs', 'Set', 'Und', 'Blok', 'Rim', 'Lbr', 'Ktk', 'Unit', 'Kg', 'Lainnya', 'Pax'] as $option)
                                        @if($option !== $jual->satuan)
                                            <option value="{{$option}}">{{$option}}</option>
                                        @endif
                                    @endforeach
                                    </select>
                                    @error('satuan.'.$index)
                                     <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                   </td>
                                   <td>
                                    <input type="text" class="form-control product-price bg-light border-0 @error('hrg.'.$index) is-invalid @enderror" id="productRate-{{$index+1}}" name="hrg[{{$index}}]" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }' placeholder="Rp. 0.000" onchange="autoCalc(this)" value="{{$jual->hargaBarang}}" required/>
                                    @error('hrg.'.$index)
                                     <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror

                                    </td>
                                    <td>
                                     <div class="input-step">
                                      <input type="number" class="text-center @error('qty.'.$index) is-invalid @enderror" id="product-qty-{{$index+1}}" value="{{$jual->qty}}" name="qty[{{$index}}]" onchange="autoCalc(this)">
                                      @error('qty.'.$index)
                                     <div class="invalid-feedback">{{ $message }}</div>
                                     @enderror
                                     </div>
                                    </td>
                                    <td class="text-end">
                                     <div>
                                      <input type="text" class="form-control bg-light border-0 product-line-price" id="productPrice-{{$index+1}}" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }' name="jlh_hrg[{{$index}}]" placeholder="Rp.0.000" value="{{$jual->jumlah_harga}}" onchange="autoCalc(this)"readonly/>
                                     </div>
                                    </td>
                                    <td class="product-removal"><a href="javascript:void(0)" class="btn btn-danger btn-sm"><i class="ri-delete-bin-5-line me-1"></i>Hapus</a>
                                    </td>
                                   </tr>
                                   @endforeach
                                   @endforeach
                                  </tbody>

                                  <tbody>
                                   <tr id="newForm" style="display: none;">
                                    <td class="d-none" colspan="5"><p>Add New Form</p>
                                    </td>
                                   </tr>
                                   <tr>
                                    <td colspan="2"><a href="javascript:new_link()" id="add-item" class="btn btn-soft-secondary fw-medium"><i class="ri-add-fill me-1 align-bottom"></i> Add Item</a>
                                    </td>
                                   </tr>
                                  </tbody>
                                 </table>
                                 </div>
                                 <!--end table-->
                                 {{-- Start detail Payment --}}
                                <div class="col-lg-4">
                                  <div class="col-lg-12"></div>
                                </div>
                                <div class="col-lg-8">
                                  <div class="row mb-1">
                                    <div class="col-lg-4">
                                    <label for="jenisPembayaran" class="form-label col-form-label col-form-label-md">Jenis Pembayaran</label>
                                    </div>
                                      <div class="col-lg-6">
                                        <select class="form-select bg-light border-0 @error('jns_pem') is-invalid @enderror" id="choices-payment-type" name="jns_pem">
                                          <option selected value="{{ $inv->jenis_pembayaran }}">{{ $inv->jenis_pembayaran }}</option>
                                          @foreach (['Cash Lunas', 'Cash Belum Lunas', 'Transfer DP', 'Transfer Lunas', 'PO'] as $option)
                                            @if ($option !== $inv->jenis_pembayaran)
                                              <option value="{{ $option }}">{{ $option }}</option>
                                            @endif
                                          @endforeach
                                        </select>

                                        @error('jns_pem')
                                          <div class="invalid-feedback">{{ $message }}</div>
                                          @enderror
                                      </div>
                                    </div>
                                    <div class="row mb-2 mt-2">
                                      <div class="col-lg-4">
                                        <label for="select-norek" class="form-label col-form-label col-form-label-md">Rekening Tujuan <span class="text-danger">*</span></label>
                                      </div>
                                      <div class="col-lg-6">
                                        @php
                                          $currentNorek = old('norek', $inv->no_rek);
                                          $matchedAnyRek = false;
                                        @endphp
                                        <select class="form-select bg-light @error('norek') is-invalid @enderror" id="select-norek" name="norek" required>
                                          @forelse($rekenings as $rek)
                                            @php
                                              $isSelectedRek = ((string) $currentNorek === (string) $rek->id)
                                                || (strtoupper((string) $currentNorek) === 'TKB' && stripos((string) $rek->nama_bank, 'bsi') !== false)
                                                || (mb_strtolower(trim((string) $currentNorek)) === mb_strtolower(trim((string) $rek->nama_bank)));
                                              if ($isSelectedRek) { $matchedAnyRek = true; }
                                            @endphp
                                            <option value="{{ $rek->id }}" {{ $isSelectedRek ? 'selected' : '' }}>
                                              {{ $rek->nama_bank }} - {{ $rek->nomor_rekening }} ({{ $rek->atas_nama }})
                                            </option>
                                          @empty
                                            <option value="TKB" selected>BSI - 3557999999 (PT. Total Karya Berkah)</option>
                                            @php $matchedAnyRek = true; @endphp
                                          @endforelse
                                          @if(!$matchedAnyRek && !empty($currentNorek))
                                            @if($currentNorek === 'BNI')
                                              <option value="BNI" selected>BNI - 8331119999 (Yusni Kurniasih)</option>
                                            @elseif($currentNorek === 'TKBBNI')
                                              <option value="TKBBNI" selected>BNI - 3528289999 (PT. Total Karya Berkah)</option>
                                            @endif
                                          @endif
                                        </select>
                                        @error('norek')
                                          <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                      </div>
                                    </div>
                                  <div class="row mb-1">
                                    <div class="col-lg-4">
                                    <label for="total-harga" class="form-label col-form-label col-form-label-md">Jumlah Harga</label>
                                    </div>
                                      <div class="col-lg-6">
                                        <input type="text" class="form-control bg-light border-0" rows="1" naplaceholder="" id="total-harga" name ="tot_harga" value="{{ $inv->total_harga }}"readonly >
                                      </div>
                                    </div>
                                    {{-- Input untuk Dp --}}
                                    <div class="row mb-1" id="div-dp-row">
                                      <div class="col-lg-4" id="div-label" style="display: {{ ($inv->jns_pem === 'Transfer DP' || $inv->jns_pem === 'Cash Belum Lunas') ? 'block' : 'none' }};" >
                                        <label for="dp" class="form-label col-form-label col-form-label-md" id="label-dp">Dp</label>
                                      </div>
                                      <div class="col-lg-6" id="dp" style="display: {{ ($inv->jns_pem === 'Transfer DP' || $inv->jns_pem === 'Cash Belum Lunas') ? 'block' : 'none' }};">
                                        @if (!empty($inv->dp))
                                          <input id="input-dp" name="dp" type="text" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }'  class="form-control bg-light border-0" rows="1" placeholder="Rp. 0,000" value="{{ $inv->dp }}">
                                        @else
                                          <input id="input-dp" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' name="dp" type="text" class="form-control bg-light border-0" rows="1" placeholder="Rp. 0,000">
                                        @endif
                                        <small class="text-muted d-block mt-1"><i class="ri-information-line me-1"></i>Default 70%, dapat diedit manual jika negosiasi</small>
                                      </div>

                                      </div>
                                      {{-- End Input --}}
                                                                    {{-- Start Input PPN --}}
                                  <div class="row mb-2">
                                    <div class="col-lg-4">
                                      <label for="input-ppn" class="form-label col-form-label col-form-label-md">PPN (%)</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <div class="input-group">
                                        <input type="number" step="any" min="0" max="100" class="form-control bg-light border-0" id="input-ppn" name="ppn" placeholder="0" value="{{ old('ppn', $inv->ppn) }}">
                                        <span class="input-group-text bg-light border-0 text-muted">%</span>
                                      </div>
                                      <small class="text-success fw-medium mt-1" id="preview-nominal-ppn" style="display: {{ ($inv->ppn && $inv->ppn > 0) ? 'block' : 'none' }};">
                                        @if ($inv->ppn && $inv->ppn > 0)
                                          + Rp. {{ number_format(($inv->ppn / 100) * $inv->total_harga, 0, ',', '.') }}
                                        @endif
                                      </small>
                                      <small class="text-danger fw-medium mt-1" id="hint-locked-ppn" style="display: none;"><i class="ri-lock-line me-1"></i>Terkunci: Item tidak dikenakan PPN</small>
                                    </div>
                                  </div>

                                  {{-- Kode Transaksi PPN --}}
                                  <div class="row mb-2" id="row-kode-ppn" style="display: {{ ($inv->ppn && $inv->ppn > 0) ? 'flex' : 'none' }};">
                                    <div class="col-lg-4">
                                      <label for="select-kode-ppn" class="form-label col-form-label col-form-label-md">Kode Transaksi PPN</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <select class="form-select bg-light border-0" name="kode_ppn" id="select-kode-ppn">
                                        <option value="01" {{ ($inv->kode_ppn ?? '01') == '01' ? 'selected' : '' }}>01 - Non Pemungut PPN (Swasta)</option>
                                        <option value="02" {{ ($inv->kode_ppn ?? '') == '02' ? 'selected' : '' }}>02 - Pemungut Instansi Pemerintah</option>
                                        <option value="03" {{ ($inv->kode_ppn ?? '') == '03' ? 'selected' : '' }}>03 - Pemungut BUMN / Pemungut Lainnya</option>
                                        <option value="04" {{ ($inv->kode_ppn ?? '') == '04' ? 'selected' : '' }}>04 - DPP Nilai Lain</option>
                                      </select>
                                    </div>
                                  </div>
                                  {{-- End Input PPN --}}

                                  {{-- Start Input PPh --}}
                                  <div class="row mb-2">
                                    <div class="col-lg-4">
                                      <label for="input-pph" class="form-label col-form-label col-form-label-md">PPh (%)</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <div class="input-group">
                                        <input type="number" step="any" min="0" max="100" class="form-control bg-light border-0" id="input-pph" name="pph" placeholder="0" value="{{ old('pph', $inv->pph) }}">
                                        <span class="input-group-text bg-light border-0 text-muted">%</span>
                                      </div>
                                      <small class="text-danger fw-medium mt-1" id="preview-nominal-pph" style="display: {{ ($inv->pph && $inv->pph > 0) ? 'block' : 'none' }};">
                                        @if ($inv->pph && $inv->pph > 0)
                                          - Rp. {{ number_format($inv->pph_nominal_calc, 0, ',', '.') }}
                                        @endif
                                      </small>
                                      <small class="text-danger fw-medium mt-1" id="hint-locked-pph" style="display: none;"><i class="ri-lock-line me-1"></i>Terkunci: Item tidak dikenakan PPh</small>
                                    </div>
                                  </div>
                                  {{-- End Input PPh --}}
                                  <div class="row mb-2" id="row-bupot-pph" style="display: {{ ($inv->pph && $inv->pph > 0) ? 'flex' : 'none' }};">
                                    <div class="col-lg-4">
                                      <label for="input-bupot-pph" class="form-label col-form-label col-form-label-md">No. Bukti Potong PPh</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <input type="text" class="form-control bg-light border-0" id="input-bupot-pph" name="no_bukti_potong_pph" placeholder="No. Bukti Potong PPh 23 dari Customer (opsional)" value="{{ old('no_bukti_potong_pph', $inv->no_bukti_potong_pph) }}">
                                    </div>
                                  </div>
                                  <div class="row mb-1">
                                    <div class="col-lg-4">
                                    <label for="totalPembayaran" class="form-label col-form-label col-form-label-md">Total Pembayaran</label>
                                    </div>
                                      <div class="col-lg-6">
                                        <input type="text" class="form-control bg-light border-0" rows="1" placeholder="Total Pembayaran" id="total-pembelian" name="tot_pem" value="{{ old('tot_pem', number_format($inv->total_pembayaran)) }}" readonly>
                                      </div>
                                    </div>
                                    <div class="row mb-1">
                                    <div class="col-lg-4">
                                    <label for="sisaPembayaran" class="form-label col-form-label col-form-label-md">Sisa Pembayaran</label>
                                    </div>
                                      <div class="col-lg-6">
                                        <input type="text" class="form-control bg-light border-0" rows="1" placeholder="Sisa Pembayaran" id="sisa-pembayaran" name="sisa_pem" value="{{$inv->sisa_pembayaran}}" readonly>
                                      </div>
                                    </div>
                                </div>
                               </div>
                               <!--end row-->
                               <div class="hstack gap-2 justify-content-start d-print-none mt-4">
                                  @if($isLocked)
                                      <button type="button" class="btn btn-secondary disabled" title="Invoice sedang terkunci (Read-Only)">
                                          <i class="ri-lock-line align-bottom me-1"></i>Terkunci (Read-Only)
                                      </button>
                                      <a href="https://wa.me/{{ $waTargetEditForm }}?text={{ $msgUnlockEditForm }}" target="_blank" rel="noopener noreferrer" class="btn btn-warning">
                                          <i class="ri-whatsapp-line align-bottom me-1"></i>Request Unlock / Edit (WA)
                                      </a>
                                      @if($isOwner)
                                          <a href="{{ route('tokabe.approval.page', $inv->id) }}" class="btn btn-success">
                                              <i class="ri-shield-check-line align-bottom me-1"></i>Halaman Approval
                                          </a>
                                      @endif
                                  @else
                                      <button type="submit" id="update" class="btn btn-info">
                                          <i class="ri-save-line align-bottom me-1"></i>Simpan & Kunci Faktur Pajak
                                      </button>
                                  @endif
                                  <a href="{{ $inv->is_custom == 1 ? route('list_invoice_tokabe_custom', array_filter(['list_page' => request()->query('list_page')])) : route('list_invoice_tokabe', array_filter(['list_page' => request()->query('list_page')])) }}" class="btn btn-secondary btn-cancel-tokabe"><i class="ri-close-line align-bottom me-1"></i>Kembali</a>
                                </div>
                             </div>
                            </form>
                           </div>
                          </div>
                         </div>
                        </div>
                        <!--end col-->
                      </div>
                    <!--end row-->
                <!-- container-fluid -->

              {{-- @extends('layout.vendor-script') --}}
<script>
  // var jenisBarang = @json($jenisBarang);
</script>

{!! JsValidator::formRequest('App\Http\Requests\InvoiceRequest') !!}
@endsection

@section('plugins')
<!-- dropzone min -->
<script src="{{asset('libs/dropzone/dropzone-min.js')}}"></script>

<!-- cleave.js -->
<script src="{{asset('libs/cleave.js/cleave.min.js')}}"></script>


<!-- Sweet Alerts js -->
<script src="{{asset('libs/sweetalert2/sweetalert2.min.js')}}"></script>

{{-- choices.js & flatpickr --}}
<script src="{{asset('libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>
<script src="{{asset('libs/flatpickr/flatpickr.min.js')}}"></script>
<script src="{{asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
<script src="{{asset('js/halaman/update-invoice.js')}}"></script>
<script src="{{asset('js/halaman/tabel-item-tokabe.js')}}?v=20261223b"></script>
<script src="{{asset('js/halaman/invoice.js')}}"></script>
<script src="{{asset('js/halaman/searchable-item-select.js')}}"></script>
<script src="{{asset('js/halaman/draft-invoice-tokabe.js')}}?v=20261224a"></script>

<script>
    // Fallback inline untuk Layanan & Pengantaran agar selalu jalan meski browser/hosting men-cache JS eksternal
    (function () {
      function parseNumSafe(val) {
        if (!val) return 0;
        var num = parseInt(val.toString().replace(/[^0-9]/g, ''), 10);
        return isNaN(num) ? 0 : num;
      }
      function fmtNumSafe(num) {
        return Math.round(num || 0).toLocaleString('en-US');
      }
      function toggleLayananPengantaranInline(isUserChange) {
        var selLayanan = document.getElementById('select-layanan');
        var divExpress = document.getElementById('div-biaya-express');
        var inpExpress = document.getElementById('input-biaya-express');
        if (selLayanan && divExpress) {
          if (selLayanan.value === 'Express') {
            divExpress.style.display = 'block';
            if (isUserChange && inpExpress && (!inpExpress.value.trim() || parseNumSafe(inpExpress.value) === 0)) {
              inpExpress.value = fmtNumSafe(60000);
            }
          } else {
            divExpress.style.display = 'none';
          }
        }
        var selPengantaran = document.getElementById('select-pengantaran');
        var divDikirim = document.getElementById('div-pengantaran-dikirim');
        if (selPengantaran && divDikirim) {
          divDikirim.style.display = (selPengantaran.value === 'Dikirim') ? 'block' : 'none';
        }
      }
      function recalcWithLayananPengantaran() {
        if (typeof window.syncLayananPengantaran === 'function') {
          window.syncLayananPengantaran(false);
          if (typeof window.totalPembayaran === 'function') window.totalPembayaran();
          return;
        }
        if (typeof window.totalPembayaran === 'function') window.totalPembayaran();
        var totalHarga = parseNumSafe((document.getElementById('total-harga') || {}).value);
        var ppnVal = parseFloat(((document.getElementById('input-ppn') || {}).value || '0').replace(/,/g, '.')) || 0;
        var pphVal = parseFloat(((document.getElementById('input-pph') || {}).value || '0').replace(/,/g, '.')) || 0;
        var kodePpn = (document.getElementById('select-kode-ppn') || {}).value || '01';
        var isWapu = ppnVal > 0 && (kodePpn === '02' || kodePpn === '03');
        var nomPpn = ppnVal > 0 ? Math.round((ppnVal / 100) * totalHarga) : 0;
        var nomPph = pphVal > 0 ? Math.round((pphVal / 100) * totalHarga) : 0;
        var selLayanan = document.getElementById('select-layanan');
        var inpExpress = document.getElementById('input-biaya-express');
        var biayaExpress = (selLayanan && selLayanan.value === 'Express' && inpExpress) ? parseNumSafe(inpExpress.value) : 0;
        var selPengantaran = document.getElementById('select-pengantaran');
        var inpOngkir = document.getElementById('input-ongkir');
        var biayaOngkir = (selPengantaran && selPengantaran.value === 'Dikirim' && inpOngkir) ? parseNumSafe(inpOngkir.value) : 0;
        var grandTotal = Math.max(0, Math.round(totalHarga + (isWapu ? 0 : nomPpn) - nomPph + biayaExpress + biayaOngkir));
        var totalField = document.getElementById('total-pembelian');
        if (totalField) totalField.value = fmtNumSafe(grandTotal);
        if (typeof window.sisaPembayaran === 'function') window.sisaPembayaran();
      }
      $(document).on('change', '#select-layanan, #select-pengantaran', function () {
        toggleLayananPengantaranInline(true);
        recalcWithLayananPengantaran();
      });
      $(document).on('input change', '#input-biaya-express, #input-ongkir', function () {
        recalcWithLayananPengantaran();
      });
      $(document).ready(function () {
        toggleLayananPengantaranInline(false);
        recalcWithLayananPengantaran();
      });
    })();
</script>

<script>


    document.addEventListener("DOMContentLoaded", function () {
        let dateField = document.getElementById("date-field");
        let dateInput = document.getElementById("dateInput");

        if (dateField && !dateField._flatpickr) {
            flatpickr(dateField, {
                dateFormat: "Y-m-d",
                @if(!empty($inv->tgl_penjualan))
                defaultDate: "{{ $inv->tgl_penjualan }}",
                @endif
            });
        }

        if (dateInput && !dateInput._flatpickr) {
            flatpickr(dateInput, {
                dateFormat: "Y-m-d",
                allowInput: true,
                @if(!empty($inv->tgl_selesai))
                defaultDate: "{{ $inv->tgl_selesai }}",
                @endif
            });
        }

        let timeField = document.getElementById("time-field");
        if (timeField && !timeField._flatpickr) {
            flatpickr(timeField, {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                allowInput: true,
                defaultDate: timeField.value || "{{ $jam }}"
            });
        }
    });

    $(document).ready(function() {
        $('.material-select').each(function() {
            if ($(this).val() !== '') {
                $(this).trigger('change', [true]); 
            }
        });
    });

    function calcTokabeEditMaterialQty(row) {
        var panjang = parseFloat(row.find('.material-panjang').val());
        var lebar = parseFloat(row.find('.material-lebar').val());
        var productRow = row.closest('tr.product');
        if (!productRow.length) {
            productRow = row.closest('tr');
        }
        var itemQty = parseFloat(productRow.find('input[name="qty[]"], [id^="product-qty-"]').val()) || 1;

        if (!isNaN(panjang) && !isNaN(lebar)) {
            var hasil = (panjang * lebar) * itemQty;
            row.find('.material-qty').val(parseFloat(hasil.toFixed(4))).trigger('input');
        } else if (!isNaN(panjang)) {
            var hasil = panjang * itemQty;
            row.find('.material-qty').val(parseFloat(hasil.toFixed(4))).trigger('input');
        }
    }

    // Auto Hitung "Hasil" berdasarkan input Panjang, Lebar, dan Quantity Tokabe Edit
    $(document).on('input', '.material-panjang, .material-lebar', function() {
        calcTokabeEditMaterialQty($(this).closest('.material-row'));
    });

    $(document).on('input change', 'input[name="qty[]"], [id^="product-qty-"]', function() {
        var productRow = $(this).closest('tr.product');
        if (!productRow.length) {
            productRow = $(this).closest('tr');
        }
        productRow.find('.material-row').each(function() {
            calcTokabeEditMaterialQty($(this));
        });
    });

    // Validasi Qty/Hasil Input tidak boleh melebihi stok & Update Angka Sisa Secara Realtime
    $(document).on('input', '.material-qty', function() {
        var max = parseFloat($(this).attr('max'));
        var val = parseFloat($(this).val()) || 0; // Jika kosong anggap 0
        var row = $(this).closest('.material-row');
        
        if (!isNaN(max)) {
            if (val > max) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Kurang',
                    text: 'Jumlah material (Hasil) melebihi stok (Maksimal: ' + parseFloat(max) + ')',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                $(this).val(parseFloat(max));
                val = max; // Set val ke max agar sisa tidak minus
            }
            
            // Hitung dan update tampilan sisa. ParseFloat membunuh angka nol di belakang koma (misal: 10.00 -> 10)
            var sisa = max - val;
            row.find('.sisa-stok-angka').text(parseFloat(sisa.toFixed(4))); 
        }
    });

    // 1. BUAT MAPPING MATERIAL REQUIRED DI JAVASCRIPT
    const isMaterialRequiredMap = {};
    @if(isset($jenisBarang))
        @foreach ($jenisBarang as $jns)
            isMaterialRequiredMap["{{$jns->id}}"] = "{{$jns->is_material_required ?? 0}}";
        @endforeach
    @endif

    function updateMaterialVisibility($select) {
        var selectedBarangId = $select.val();
        var td = $select.closest('td');
        var materialContainers = td.find('.materials-container, [class*="material-container-"], .material-row');
        var tambahBtn = td.find('.add-material, .btn-tambah-material');
        var isNonMaterial = (isMaterialRequiredMap[selectedBarangId] == "1"); // ON = Non-Material

        if (isNonMaterial) {
            materialContainers.hide();
            tambahBtn.hide();
            materialContainers.find('select.material-select').val('');
            materialContainers.find('input.material-panjang, input.material-lebar, input.material-qty').val('');
        } else {
            materialContainers.show();
            tambahBtn.show();
        }
    }

    $(document).on('change', 'select[name^="barang_id"]', function() {
        updateMaterialVisibility($(this));
    });

    setTimeout(function() {
        $('select[name^="barang_id"]').each(function() {
            updateMaterialVisibility($(this));
        });
    }, 200);

    


    // OVERRIDE FUNGSI new_link DARI update-invoice.js / tabel-item.js
    var count = document.querySelectorAll('#newlink tr.product').length;
    
    window.new_link = function() {
        var tr = document.createElement("tr");
        tr.id = count + 1;
        tr.className = "product";
        
        // 1. Siapkan Opsi Material (dari PHP ke JS)
        

        // 2. Siapkan Opsi Item Barang (dari PHP ke JS)
        var itemOptionsDOM = document.getElementById('template-options-item');
        var itemOptions = itemOptionsDOM ? itemOptionsDOM.innerHTML : '<option selected disabled>Pilih Item</option>';

        // 3. Template HTML Baris Baru
        var template = `
            <th scope="row" class="product-id">${count + 1}</th>
            <td class="text-start">
                <div class="mb-2">
                    <select class="form-select" name="item_id[${count}]" id="productName-${count + 1}">
                        ${itemOptions}
                    </select>
                </div>
                <textarea class="form-control bg-light border-0" id="productDetails-${count + 1}" name="deskripsi_item[${count}]" rows="2" placeholder="Deskripsi Item"></textarea>
                
                
            </td>
            <td>
                <select class="form-select bg-light border-0" style="min-width: 95px;" name="satuan[${count}]" id="satuan-${count + 1}" required>
                    <option value="">Pilih</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Set">Set</option>
                    <option value="Und">Und</option>
                    <option value="Blok">Blok</option>
                    <option value="Rim">Rim</option>
                    <option value="Lbr">Lbr</option>
                    <option value="Ktk">Ktk</option>
                    <option value="Unit">Unit</option>
                    <option value="Kg">Kg</option>
                    <option value="Lainnya">Lainnya</option>
                    <option value="Pax">Pax</option>
                </select>
            </td>
            <td>
                <input type="text" class="form-control product-price bg-light border-0" id="productRate-${count + 1}" name="hrg[${count}]" placeholder="Rp. 0.000" onchange="autoCalc(this)" required />
            </td>
            <td>
                <div class="input-step">
                    <input type="number" class="text-center" id="product-qty-${count + 1}" value="1" name="qty[${count}]" onchange="autoCalc(this)">
                </div>
            </td>
            <td class="text-end">
                <div>
                    <input type="text" class="form-control bg-light border-0 product-line-price" id="productPrice-${count + 1}" name="jlh_hrg[${count}]" placeholder="Rp.0.000" readonly />
                </div>
            </td>
            <td class="product-removal">
                <a href="javascript:void(0)" class="btn btn-danger btn-sm"><i class="ri-delete-bin-5-line me-1"></i>Hapus</a>
            </td>
        `;

        tr.innerHTML = template;
        document.getElementById("newlink").appendChild(tr);

        if (typeof Cleave !== 'undefined') {
             new Cleave(`#productRate-${count + 1}`, {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
        }
        
        count++; // Increment AFTER rendering so indices are correct (0, 1, 2, ...)
    }
    const invoiceTaxLabels = {
      ppn: 'PPN',
      pph: 'PPh',
      ppn_pph: 'PPN dan PPh',
      tanpa_pajak: 'Tanpa Pajak'
    };

    function setInputLockState(input, isLocked, hintElem, message) {
      if (!input) return;
      if (isLocked) {
        input.value = '0';
        input.readOnly = true;
        input.disabled = true;
        input.style.backgroundColor = '#f1f3f5';
        input.style.cursor = 'not-allowed';
        input.style.pointerEvents = 'none';
        input.tabIndex = -1;
        if (hintElem) {
          hintElem.innerHTML = '<i class="ri-lock-line me-1"></i>' + message;
          hintElem.style.display = 'block';
        }
      } else {
        input.readOnly = false;
        input.disabled = false;
        input.style.backgroundColor = '';
        input.style.cursor = 'auto';
        input.style.pointerEvents = 'auto';
        input.removeAttribute('tabindex');
        if (hintElem) {
          hintElem.style.display = 'none';
        }
      }
    }

    function syncTaxInputs() {
      const itemSelects = document.querySelectorAll('select[name^="item_id"]');
      const ppnInput = document.getElementById('input-ppn');
      const pphInput = document.getElementById('input-pph');
      const hintPpn = document.getElementById('hint-locked-ppn');
      const hintPph = document.getElementById('hint-locked-pph');

      if (!ppnInput || !pphInput) return;

      let canHavePpn = false;
      let canHavePph = false;
      let hasItemChosen = false;
      let allTanpaPajak = true;

      itemSelects.forEach(function (select) {
        const opt = select.selectedOptions && select.selectedOptions[0];
        if (opt && opt.value && !opt.disabled) {
          hasItemChosen = true;
          const taxType = opt.dataset.jenisPajak;
          if (taxType === 'ppn') {
            canHavePpn = true;
            allTanpaPajak = false;
          } else if (taxType === 'pph') {
            canHavePph = true;
            allTanpaPajak = false;
          } else if (taxType === 'ppn_pph') {
            canHavePpn = true;
            canHavePph = true;
            allTanpaPajak = false;
          } else if (taxType !== 'tanpa_pajak') {
            allTanpaPajak = false;
          }
        }
      });

      if (!hasItemChosen) {
        setInputLockState(ppnInput, false, hintPpn);
        setInputLockState(pphInput, false, hintPph);
      } else if (allTanpaPajak) {
        setInputLockState(ppnInput, true, hintPpn, 'Terkunci: Item Tanpa Pajak');
        setInputLockState(pphInput, true, hintPph, 'Terkunci: Item Tanpa Pajak');
      } else {
        if (!canHavePpn) {
          setInputLockState(ppnInput, true, hintPpn, 'Terkunci: Item tidak dikenakan PPN');
        } else {
          setInputLockState(ppnInput, false, hintPpn);
        }

        if (!canHavePph) {
          setInputLockState(pphInput, true, hintPph, 'Terkunci: Item tidak dikenakan PPh');
        } else {
          setInputLockState(pphInput, false, hintPph);
        }
      }

      if (typeof totalPembayaran === 'function') {
        totalPembayaran();
      }
    }

    function applyItemTaxDefaults(taxType) {
      const ppnInput = document.getElementById('input-ppn');
      const pphInput = document.getElementById('input-pph');
      if (!ppnInput || !pphInput) return;

      if (taxType === 'ppn') {
        if (!ppnInput.value || ppnInput.value === '0') ppnInput.value = '11';
        pphInput.value = '0';
      } else if (taxType === 'pph') {
        ppnInput.value = '0';
        if (!pphInput.value || pphInput.value === '0') pphInput.value = '2';
      } else if (taxType === 'ppn_pph') {
        if (!ppnInput.value || ppnInput.value === '0') ppnInput.value = '11';
        if (!pphInput.value || pphInput.value === '0') pphInput.value = '2';
      } else if (taxType === 'tanpa_pajak') {
        ppnInput.value = '0';
        pphInput.value = '0';
      }
    }

    function updateItemTaxType(select, isUserChange = false) {
      const container = select.closest('.mb-2') || select.closest('td') || select.parentElement;
      const label = container ? container.querySelector('.item-tax-type') : null;
      const opt = select.selectedOptions && select.selectedOptions[0];
      const taxType = opt ? opt.dataset.jenisPajak : '';
      if (label) {
        label.textContent = taxType && invoiceTaxLabels[taxType] ? `Jenis pajak item: ${invoiceTaxLabels[taxType]}` : '';
      }
      if (isUserChange && taxType) {
        applyItemTaxDefaults(taxType);
      }
      syncTaxInputs();
    }

    document.addEventListener('change', function (event) {
      if (event.target.matches('select[name^="item_id"]')) {
        updateItemTaxType(event.target, true);
        const sel = event.target;
        const opt = sel.selectedOptions && sel.selectedOptions[0];
        if (opt && opt.dataset.harga && parseInt(opt.dataset.harga) > 0) {
          const row = sel.closest('tr.product') || sel.closest('tr');
          if (row) {
            const rateInput = row.querySelector('input[id^="productRate-"]');
            if (rateInput && (!rateInput.value || rateInput.value === '0' || rateInput.value === 'Rp. 0.000' || rateInput.value === 'Rp.0.000' || rateInput.value === '')) {
              rateInput.value = parseInt(opt.dataset.harga).toLocaleString('id-ID');
              if (typeof autoCalc === 'function') {
                autoCalc(rateInput);
              }
            }
          }
        }
      }
    });

    $(document).on('click', '.product-removal a, .product-removal button', function () {
      setTimeout(syncTaxInputs, 150);
    });

    document.querySelectorAll('select[name^="item_id"]').forEach(function(el) {
      updateItemTaxType(el, false);
    });

    function syncJenisIdentitasPajak(clearOnNonPkp) {
      var sel = document.getElementById('jenis_identitas_pajak');
      var row = document.getElementById('row-identitas-pajak-input');
      var label = document.getElementById('label-identitas-pajak');
      var input = document.getElementById('npwp');
      var hint = document.getElementById('hint-identitas-pajak');
      if (!sel || !row || !input) return;

      var val = sel.value;
      if (val === 'Non-PKP') {
        row.style.display = 'none';
        if (clearOnNonPkp) input.value = '';
        input.setAttribute('inputmode', 'text');
        input.setAttribute('maxlength', '50');
      } else if (val === 'NIK') {
        row.style.display = '';
        if (label) label.textContent = 'NIK';
        input.setAttribute('placeholder', 'Contoh: 1271012345670001 (16 digit)');
        input.setAttribute('maxlength', '16');
        input.setAttribute('inputmode', 'numeric');
        if (hint) hint.textContent = 'Masukkan 16 digit NIK sesuai KTP.';
      } else {
        row.style.display = '';
        if (label) label.textContent = 'NPWP';
        input.setAttribute('placeholder', 'Contoh: 01.234.567.8-901.000');
        input.setAttribute('maxlength', '50');
        input.setAttribute('inputmode', 'text');
        if (hint) hint.textContent = 'Masukkan nomor NPWP pelanggan jika tersedia.';
      }
    }
    window.syncJenisIdentitasPajak = syncJenisIdentitasPajak;
    document.addEventListener('DOMContentLoaded', function () {
      syncJenisIdentitasPajak(false);
    });

    $('#invoice_form').on('submit', function() {
      $('#input-ppn, #input-pph').prop('disabled', false);
    });

</script>
@endsection
<span id="locked-state-handler"></span>
@if($isLocked)
<script>
$(document).ready(function() {
    // Disable inputs & selects when invoice is locked for Admin
    $('#invoice_form input, #invoice_form select, #invoice_form textarea').not('[name="_token"], [name="_method"]').prop('disabled', true);
    $('.add-material, .btn-tambah-material, #btn-add-item, .product-removal, .remove-material').hide();
});
</script>
@endif
