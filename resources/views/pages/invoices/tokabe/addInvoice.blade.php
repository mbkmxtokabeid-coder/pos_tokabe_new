@section('head')
<!-- dropzone css -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
{{-- <link rel="stylesheet" href="{{asset('libs/dropzone/dropzone.css')}}" type="text/css" /> --}}

<!-- Sweet Alert css-->
<link href="{{asset('libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('css/invoice-tokabe-form.css')}}?v=20261223m" rel="stylesheet" type="text/css" />

<script>
$(document).ready(function () {
    $('#loading-overlay').hide();
    $("#loading-spinner").hide();

    $("#invoice_form").submit(function (e) {
    e.preventDefault();

    var formElem = this;
    if (formElem.checkValidity && !formElem.checkValidity()) {
        formElem.reportValidity();
        return false;
    }

    // Validasi Nomor Invoice jika mode manual
    if ($('#opt_mode_manual').is(':checked') && !$.trim($('#manual_invoice_input').val())) {
        Swal.fire({
            icon: "warning",
            title: "Nomor Invoice Belum Diisi",
            text: "Silakan masukkan nomor invoice manual Anda.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#manual_invoice_input').focus(); });
        return false;
    }

    // Validasi Customer & Telepon
    if (!$.trim($('#customer').val())) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Nama Customer wajib diisi.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#customer').focus(); });
        return false;
    }

    if (!$.trim($('#phone-number').val())) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Nomor Telepon wajib diisi.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#phone-number').focus(); });
        return false;
    }

    if (!$('#choices-admin').val()) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Nama Admin wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#choices-admin').focus(); });
        return false;
    }

    if (!$('#choices-orderBy').val()) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Order Dari wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#choices-orderBy').focus(); });
        return false;
    }

    // Validasi Sales jika Order Dari Sales
    var orderVal = ($('#choices-orderBy').val() || '').toLowerCase();
    if (orderVal === 'sales') {
        var salesVal = $.trim($('#colFormLabelNamaSales').val());
        if (!salesVal) {
            Swal.fire({
                icon: "warning",
                title: "Data Belum Lengkap",
                text: "Nama Sales wajib diisi karena Order Dari Sales dipilih.",
                confirmButtonColor: "#6366F1",
            }).then(function() {
                $('#colFormLabelNamaSales').focus();
            });
            return false;
        }
    }

    if (!$.trim($('#dateInput').val())) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Target Penyelesaian wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#dateInput').focus(); });
        return false;
    }

    if (!$('#select-layanan').val()) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Layanan wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#select-layanan').focus(); });
        return false;
    }

    if (!$('#select-pengantaran').val()) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Pengantaran wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#select-pengantaran').focus(); });
        return false;
    }

    // Validasi baris item
    var rows = $('#newlink tr.product');
    if (rows.length === 0) {
        Swal.fire({
            icon: "warning",
            title: "Data Belum Lengkap",
            text: "Minimal harus ada 1 baris item.",
            confirmButtonColor: "#6366F1",
        });
        return false;
    }

    var itemValid = true;
    rows.each(function(index) {
        var rowNum = index + 1;
        var itemSelect = $(this).find('select[name^="item_id"]');
        var descInput = $(this).find('textarea[name^="deskripsi_item"]');
        var satuanSelect = $(this).find('select[name^="satuan"]');
        var hrgInput = $(this).find('input[name^="hrg"]');
        var qtyInput = $(this).find('input[name^="qty"]');

        if (!itemSelect.val()) {
            Swal.fire({
                icon: "warning",
                title: "Item Belum Dipilih",
                text: "Baris #" + rowNum + ": Silakan pilih item terlebih dahulu.",
                confirmButtonColor: "#6366F1",
            }).then(function() { itemSelect.focus(); });
            itemValid = false;
            return false;
        }

        if (!$.trim(descInput.val())) {
            Swal.fire({
                icon: "warning",
                title: "Deskripsi Kosong",
                text: "Baris #" + rowNum + ": Deskripsi item wajib diisi.",
                confirmButtonColor: "#6366F1",
            }).then(function() { descInput.focus(); });
            itemValid = false;
            return false;
        }

        if (!satuanSelect.val()) {
            Swal.fire({
                icon: "warning",
                title: "Satuan Kosong",
                text: "Baris #" + rowNum + ": Satuan item wajib dipilih.",
                confirmButtonColor: "#6366F1",
            }).then(function() { satuanSelect.focus(); });
            itemValid = false;
            return false;
        }

        var hrgNum = parseInt((hrgInput.val() || '').replace(/[^0-9]/g, '')) || 0;
        if (hrgNum <= 0) {
            Swal.fire({
                icon: "warning",
                title: "Harga Tidak Valid",
                text: "Baris #" + rowNum + ": Harga item wajib diisi dan lebih dari 0.",
                confirmButtonColor: "#6366F1",
            }).then(function() { hrgInput.focus(); });
            itemValid = false;
            return false;
        }

        var qtyNum = parseInt(qtyInput.val()) || 0;
        if (qtyNum < 1) {
            Swal.fire({
                icon: "warning",
                title: "Quantity Tidak Valid",
                text: "Baris #" + rowNum + ": Quantity item minimal 1.",
                confirmButtonColor: "#6366F1",
            }).then(function() { qtyInput.focus(); });
            itemValid = false;
            return false;
        }
    });

    if (!itemValid) return false;

    // Validasi Jenis Pembayaran
    var jnsPem = $('#choices-payment-type').val();
    if (!jnsPem) {
        Swal.fire({
            icon: "warning",
            title: "Jenis Pembayaran Kosong",
            text: "Jenis Pembayaran wajib dipilih.",
            confirmButtonColor: "#6366F1",
        }).then(function() { $('#choices-payment-type').focus(); });
        return false;
    }

    if (window.__tkbSubmittingInvoice) return false;
    window.__tkbSubmittingInvoice = true;
    $('#simpan').prop('disabled', true);

    // Temporarily enable inputs so serialize captures values
    $('#input-ppn, #input-pph').prop('disabled', false);
    var formData = $(this).serialize();
    if (typeof syncTaxInputs === 'function') syncTaxInputs();

    $.ajax({
      type: $(this).attr("method"),
      url: $(this).attr("action"),
      data: formData,
      dataType: "json",
      beforeSend: function () {
        $("#loading-spinner").show();
        $('#loading-overlay').show();
      },
      success: function (response) {
        $("#loading-spinner").hide();
        $('#loading-overlay').hide();

        if (response.status === "success") {
          if (typeof clearInvoiceDraft === 'function') clearInvoiceDraft();
          // Data berhasil disimpan
          Swal.fire({
            icon: "success",
            title: "Berhasil",
            text: response.message,
            confirmButtonColor: "#6366F1",
          }).then(function () {
            // Redirect ke /list-invoice/tokabe (pertahankan nomor halaman list sebelumnya)
            window.location.href = "{{ route('list_invoice_tokabe', array_filter(['list_page' => request()->query('list_page')])) }}";
          });
        } else {
          window.__tkbSubmittingInvoice = false;
          $('#simpan').prop('disabled', false);
        }
      },
      error: function (xhr, status, error) {
        window.__tkbSubmittingInvoice = false;
        $('#simpan').prop('disabled', false);
        $("#loading-spinner").hide();
        $('#loading-overlay').hide();

        // Tangkap pesan error dari server JSON response
        var msg = "Terjadi kesalahan! Data belum lengkap.";
        if (xhr.responseJSON) {
            if (xhr.responseJSON.errors) {
                var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                msg = xhr.responseJSON.errors[firstKey][0];
            } else if (xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
        }

        Swal.fire({
          icon: "error",
          title: "Oops...",
          text: msg,
          confirmButtonColor: "#6366F1",
        });
      },
    });
  });
});

</script>
@endsection
@extends('layout.template')
@section('content')
@include('layout.loading-overlay')
<div class="page-content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Tambah Invoice Tokabe</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Invoice</a></li>
                                        <li class="breadcrumb-item active">Tambah Invoice</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                       <div class="col-xxl-12">
                         <div class="card">
                           <form method="POST" action="{{ route('storeInvoice.Tokabe') }}" validate id="invoice_form" enctype="multipart/form-data">
                            @csrf
                             <div class="card-body border-bottom border-bottom-dashed p-4">
                               <div class="row">
                                 <div class="col-lg-6">
                                   <div class="row g-3 mb-2">
                                        <div class="col-lg-8 col-sm-6">
                                         <label for="choices-invoice">Invoice</label>
                                            <div class="input-light">
                                               <input type="text" class="form-control bg-light border-0 fw-medium @error('inv') is-invalid @enderror" id="choices-invoice" name="inv" value="Tokabe" readonly>

                                                @error('inv')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                      </div>

                                         {{-- End coloumn --}}
                                   </div>
                                   {{-- SECTION PENOMORAN INVOICE --}}
                                   <div class="row mb-3 col-lg-8 col-sm-12">
                                       <div class="col-12">
                                           <label class="form-label mb-2 fw-semibold text-white fs-13 d-flex align-items-center gap-1.5">
                                               <i class="ri-barcode-box-line text-primary"></i> Penomoran Invoice
                                           </label>

                                           {{-- Radio Option Modes: Sesuai Permintaan User --}}
                                           <div class="d-flex flex-wrap gap-3 mb-2 p-2 rounded" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08);">
                                               <div class="form-check mb-0">
                                                   <input class="form-check-input" type="radio" name="opt_mode_penomoran" id="opt_mode_kategori" value="kategori" checked onchange="switchInvoiceNumberMode('kategori')">
                                                   <label class="form-check-label text-white fs-12 cursor-pointer" for="opt_mode_kategori">
                                                       Nomor Otomatis (Standar Sistem / Kategori)
                                                   </label>
                                               </div>
                                               <div class="form-check mb-0">
                                                   <input class="form-check-input" type="radio" name="opt_mode_penomoran" id="opt_mode_manual" value="manual" onchange="switchInvoiceNumberMode('manual')">
                                                   <label class="form-check-label text-white fs-12 cursor-pointer" for="opt_mode_manual">
                                                       Input Nomor Manual Bebas
                                                   </label>
                                               </div>
                                           </div>

                                           {{-- Panel 1: Dari Kategori / Standar Sistem --}}
                                           <div id="panel_mode_kategori" class="mb-2">
                                               <select class="form-select bg-light border-0" id="kategori_invoice_id" name="kategori_invoice_id">
                                                   @if(isset($kategoriInvoices) && $kategoriInvoices->isNotEmpty())
                                                       @foreach($kategoriInvoices as $katInv)
                                                           <option value="{{ $katInv->id }}" data-prefix="{{ $katInv->prefix ?? 'TKB' }}" data-custom="{{ $katInv->use_custom_format ? '1' : '0' }}" data-format="{{ $katInv->format_nomor }}" {{ $katInv->prefix === 'TKB' || str_contains(strtolower($katInv->nama_kategori), 'standar') ? 'selected' : '' }}>
                                                               {{ $katInv->nama_kategori }} (Prefix: {{ $katInv->prefix ?? 'TKB' }})
                                                           </option>
                                                       @endforeach
                                                   @else
                                                       <option value="" data-prefix="TKB" selected>Invoice Standar Tokabe (Prefix: TKB)</option>
                                                   @endif
                                               </select>
                                           </div>

                                           {{-- Panel 2: Input Nomor Manual Bebas (Sesuai Gambar User) --}}
                                           <div id="panel_mode_manual" style="display: none;" class="mb-2">
                                               <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.25);">
                                                   <small class="text-warning d-block mb-1 fw-medium"><i class="ri-information-line"></i> Masukkan nomor invoice manual sesuai kebutuhan dokumen Anda:</small>
                                                   <input type="text" id="manual_invoice_input" class="form-control form-control-sm bg-dark text-white border-secondary fw-semibold" placeholder="Contoh: 001/INV-IKL/2026" oninput="applyManualInvoiceNumber()">
                                               </div>
                                           </div>

                                           {{-- Tampilan Hasil Nomor Invoice Aktif --}}
                                           <div class="row g-2 align-items-center">
                                               <div class="col-lg-4 col-4">
                                                   <label class="fs-11 text-muted mb-0 d-flex align-items-center justify-content-between">
                                                       <span>Kode Prefix</span>
                                                       <small id="prefix_status_label" class="text-muted fw-normal" style="font-size: 10px;">(Otomatis)</small>
                                                   </label>
                                                   <input type="text" class="form-control text-center fw-bold bg-light border-0" id="invoicenoInput" placeholder="Kode" name="kode" value="{{ explode('/', $no_invoice)[1] ?? 'TKB' }}" readonly title="Kode prefix otomatis sesuai format pilihan" oninput="onPrefixCustomChange()">
                                               </div>
                                               <div class="col-lg-8 col-8">
                                                   <label class="fs-11 text-muted mb-0">Nomor Invoice Aktif</label>
                                                   <input type="text" class="form-control bg-light border-0 fw-bold" id="noInvoice" placeholder="Nomor Invoice Aktif" name="kodeUnik" value="{{ $no_invoice }}" readonly style="color: #6366F1 !important; letter-spacing: 0.02em;">
                                                   <input type="hidden" id="nomor_invoice_custom" name="nomor_invoice_custom" value="">
                                               </div>
                                           </div>
                                       </div>
                                   </div>

                                  <div class="row mb-2 col-lg-9">
                                      <label for="date-field">Tanggal Penjualan</label>
                                      <div class="col-lg-4">
                                          <input type="text" class="form-control bg-light border-0 flatpickr-input" id="date-field" name="tgl_jual" data-provider="flatpickr" value="{{ $hariIni }}" readonly="readonly">
                                      </div>
                                      <div class="col-lg-5">
                                          <div class="input-group">
                                              <input type="text" class="form-control bg-light border-0" id="time-field" placeholder="HH:mm" name="jam" value="{{ old('jam', $formatJam) }}" title="Jam transaksi (dapat diedit bebas)">
                                              <span class="input-group-text bg-light border-0 text-muted"><i class="ri-time-line"></i></span>
                                          </div>
                                      </div>
                                  </div>
                                        {{-- </div> --}}

                                 </div>
                                  <div class="col-lg-4 ms-auto">
                                  <div class="profile-user mx-auto  mb-3">
                                   <input id="profile-img-file-input" type="file" class="profile-img-file-input"/>
                                   <label for="profile-img-file-input" class="d-block" tabindex="0">
                                    <span class="overflow-hidden border border-dashed d-flex align-items-center justify-content-center rounded" style=" width: 256px;">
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
                                      <label for="customer" class="col-lg-5 col-form-label col-form-label-md">Nama Customer <span class="text-danger">*</span></label>
                                      <div class="col-lg-7">
                                          <input type="text" class="form-control form-control-md @error('pelanggan') is-invalid @enderror" name="pelanggan" id="customer" placeholder="Nama Customer" value="{{ old('pelanggan') }}" list="customerList" required>
                                          <datalist id="customerList">
                                              @foreach ($kontak as $data)
                                                  <option value="{{ $data->customer }}" data-company="{{ $data->perusahaan }}" data-phone="{{ $data->no_telepon }}" data-npwp="{{ $data->npwp ?? '' }}" data-jenis-identitas="{{ $data->jenis_identitas_pajak ?? (!empty($data->npwp) ? 'NPWP' : 'Non-PKP') }}">{{ $data->customer }}</option>
                                              @endforeach
                                          </datalist>
                                          @error('pelanggan')
                                              <div class="invalid-feedback">{{ $message }}</div>
                                          @enderror
                                      </div>
                                  </div>

                                  @php
                                      $defaultJenisIdentitas = old('jenis_identitas_pajak', 'NPWP');
                                  @endphp
                                  <div class="row mb-3" style="margin-top: -10px;">
                                      <div class="col-lg-5">
                                          <label for="jenis_identitas_pajak" class="form-label col-form-label col-form-label-md">Jenis Identitas Pajak</label>
                                      </div>
                                      <div class="col-lg-7">
                                          <select class="form-select @error('jenis_identitas_pajak') is-invalid @enderror" id="jenis_identitas_pajak" name="jenis_identitas_pajak" onchange="syncJenisIdentitasPajak(true)">
                                              <option value="NPWP" {{ $defaultJenisIdentitas === 'NPWP' ? 'selected' : '' }}>NPWP</option>
                                              <option value="NIK" {{ $defaultJenisIdentitas === 'NIK' ? 'selected' : '' }}>NIK</option>
                                              <option value="Non-PKP" {{ $defaultJenisIdentitas === 'Non-PKP' ? 'selected' : '' }}>Non-PKP</option>
                                          </select>
                                          @error('jenis_identitas_pajak')
                                              <div class="invalid-feedback">{{ $message }}</div>
                                          @enderror
                                      </div>
                                  </div>

                                  <div class="row mb-3" id="row-identitas-pajak-input" style="margin-top: -10px; {{ $defaultJenisIdentitas === 'Non-PKP' ? 'display: none;' : '' }}">
                                      <div class="col-lg-5">
                                          <label for="npwp" id="label-identitas-pajak" class="form-label col-form-label col-form-label-md">{{ $defaultJenisIdentitas === 'NIK' ? 'NIK' : 'NPWP' }}</label>
                                      </div>
                                      <div class="col-lg-7">
                                          <input type="text" class="form-control @error('npwp') is-invalid @enderror" id="npwp" name="npwp" placeholder="{{ $defaultJenisIdentitas === 'NIK' ? 'Contoh: 1271012345670001 (16 digit)' : 'Contoh: 01.234.567.8-901.000' }}" value="{{ old('npwp') }}" maxlength="{{ $defaultJenisIdentitas === 'NIK' ? '16' : '50' }}" inputmode="{{ $defaultJenisIdentitas === 'NIK' ? 'numeric' : 'text' }}">
                                          <small class="text-muted d-block mt-1" id="hint-identitas-pajak">{{ $defaultJenisIdentitas === 'NIK' ? 'Masukkan 16 digit NIK sesuai KTP.' : 'Masukkan nomor NPWP pelanggan jika tersedia.' }}</small>
                                          @error('npwp')
                                              <div class="invalid-feedback">{{ $message }}</div>
                                          @enderror
                                      </div>
                                  </div>

                                  <div class="row mb-3" style="margin-top: -10px;">
                                      <div class="col-lg-5">
                                          <label for="phone-number" class="form-label col-form-label col-form-label-md">Nomor Telepon <span class="text-danger">*</span></label>
                                      </div>
                                      <div class="col-lg-7">
                                          <input type="text" class="form-control @error('tlp') is-invalid @enderror" id="phone-number" name="tlp" placeholder="08xxxxxxxx" value="{{ old('tlp') }}" required>
                                          @error('tlp')
                                              <div class="invalid-feedback">{{ $message }}</div>
                                          @enderror
                                      </div>
                                  </div>
                                      {{-- End No.Telepon --}}
                                      {{-- Start Admin --}}
                                      <div class="row mb-3">
                                       <div class="col-lg-5">
                                        <label for="choices-admin" class="form-label col-form-label col-form-label-md">Nama Admin <span class="text-danger">*</span></label>
                                       </div>
                                       {{-- test --}}

                                       <div class="col-lg-7">
                                        <select class="form-select @error('adm') is-invalid @enderror" name="adm" id="choices-admin" aria-placeholder="Admin" required>
                                         <option value="">Pilih Admin</option>
                                         @foreach ($admin as $adm)
                                         <option value="{{$adm->id}}" {{old('adm') == $adm->id ? 'selected' : ''}}>{{$adm->nama}}</option>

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
                                          <label for="choices-orderBy" class="form-label col-form-label col-form-label-md">Order Dari <span class="text-danger">*</span></label>
                                       </div>
                                       <div class="col-lg-7">
                                        <select class="form-select @error('order') is-invalid @enderror"  id="choices-orderBy" name="order" required>
                                        <option value="">Order By</option>
                                        @foreach ($order as $ord)
                                        <option value="{{$ord->order_by}}" {{old('order') == $ord->order_by ? 'selected' : ''}}>{{$ord->order_by}}</option>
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
                                              <label for="colFormLabelNamaSales" class="col-form-label col-form-label-md">Nama Sales <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-lg-7" style="margin-top: -10px;">
                                                <input type="text" class="form-control form-control-md mt-2 @error('sales') is-invalid @enderror" id="colFormLabelNamaSales" placeholder="Nama Sales" name="sales" value="{{ old('sales') }}">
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
                                        <label for="dateInput" class="form-label col-form-label col-form-label-md">Target Penyelesaian <span class="text-danger">*</span></label>
                                       </div>
                                       <div class="col-lg-7">
                                        <input type="text" class="form-control flatpickr-input @error ('tgl_selesai') is-invalid @enderror" data-provider="flatpickr" data-date-format="Y-m-d" name="tgl_selesai" id="dateInput" placeholder="YYYY-MM-DD" value="{{ old('tgl_selesai') }}" autocomplete="off" required>
                                        @error('tgl_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                       </div>
                                      </div>
                                     {{-- End Date --}}

                                     {{-- Start Layanan --}}
                                     <div class="row mb-3">
                                       <div class="col-lg-5">
                                         <label for="select-layanan" class="form-label col-form-label col-form-label-md">Layanan <span class="text-danger">*</span></label>
                                       </div>
                                       <div class="col-lg-7">
                                         <select class="form-select @error('layanan') is-invalid @enderror" id="select-layanan" name="layanan" required>
                                           <option value="Reguler" {{ old('layanan', 'Reguler') === 'Reguler' ? 'selected' : '' }}>Reguler</option>
                                           <option value="Express" {{ old('layanan') === 'Express' ? 'selected' : '' }}>Express</option>
                                         </select>
                                         @error('layanan')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                       </div>
                                     </div>

                                     {{-- Conditional Biaya Express --}}
                                     <div id="div-biaya-express" style="display: {{ old('layanan') === 'Express' ? 'block' : 'none' }};">
                                       <div class="row mb-3">
                                         <div class="col-lg-5">
                                           <label for="input-biaya-express" class="form-label col-form-label col-form-label-md">Biaya Express (Rp)</label>
                                         </div>
                                         <div class="col-lg-7">
                                           <input type="text" class="form-control @error('biaya_express') is-invalid @enderror" id="input-biaya-express" name="biaya_express" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' placeholder="60,000" value="{{ old('biaya_express', '60,000') }}">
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
                                           <option value="Ambil di Tempat" {{ old('pengantaran', 'Ambil di Tempat') === 'Ambil di Tempat' ? 'selected' : '' }}>Ambil di Tempat</option>
                                           <option value="Dikirim" {{ old('pengantaran') === 'Dikirim' ? 'selected' : '' }}>Dikirim</option>
                                         </select>
                                         @error('pengantaran')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                       </div>
                                     </div>

                                     {{-- Conditional Ongkir & Alamat Pengiriman --}}
                                     <div id="div-pengantaran-dikirim" style="display: {{ old('pengantaran') === 'Dikirim' ? 'block' : 'none' }};">
                                       <div class="row mb-3">
                                         <div class="col-lg-5">
                                           <label for="input-ongkir" class="form-label col-form-label col-form-label-md">Ongkir (Rp)</label>
                                         </div>
                                         <div class="col-lg-7">
                                           <input type="text" class="form-control @error('ongkir') is-invalid @enderror" id="input-ongkir" name="ongkir" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' placeholder="0" value="{{ old('ongkir', '') }}">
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
                                           <textarea class="form-control @error('alamat_pengiriman') is-invalid @enderror" id="input-alamat-pengiriman" name="alamat_pengiriman" rows="2" placeholder="Masukkan alamat lengkap pengiriman">{{ old('alamat_pengiriman') }}</textarea>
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

                                 
                                 <div id="template-options-barang" style="display: none;">
                                    <option value="" selected disabled>Pilih Item</option>
                                     @foreach ($jenisBarang as $jns)
                                         <option value="{{$jns->id}}" data-jenis-pajak="{{$jns->jenis_pajak}}" data-harga="{{$jns->harga_jual ?? 0}}">{{$jns->nama_item}}</option>
                                     @endforeach
                                 </div>
                                 <!-- END TEMPLATE -->

                                 <div class="table-responsive invoice-table-wrap">
                                 <table class="invoice-table dt-responsive table table-borderless table-nowrap mb-0">
                                  <thead class="align-middle">
                                   <tr class="table-active">
                                    <th scope="col" style="width: 42px;">#</th>
                                    <th scope="col" style="min-width: 240px;">Item <span class="text-danger">*</span></th>
                                    <th scope="col" style="width: 100px; min-width: 92px;">Satuan <span class="text-danger">*</span></th>
                                    <th scope="col" style="width: 130px; min-width: 115px;">
                                     <div class="d-flex currency-select input-light align-items-center">Harga <span class="text-danger me-1">*</span>
                                      <select class="form-select border-0 bg-light" data-choices data-choices-search-false id="choices-payment-currency" onchange="otherPayment()">
                                      <option value="Rp">(Rp)</option>
                                      </select>
                                     </div></th>
                                    <th scope="col" style="width: 90px; min-width: 80px;">Quantity <span class="text-danger">*</span></th>
                                    <th scope="col" class="text-center" style="width: 135px; min-width: 120px;">Jumlah Harga</th>
                                    <th scope="col" class="text-end" style="width: 88px; min-width: 84px;"></th>
                                   </tr>
                                  </thead>
                                  <tbody id="newlink">
                                   <tr id="1" class="product">
                                    <th scope="row" class="product-id">1</th>
                                     <td class="text-start">
                                      <div class="mb-2">
                                        <label class="visually-hidden" for="productName">Item</label>

                                        <!-- INDEX [0] DITAMBAHKAN SECARA EKSPLISIT -->
                                        <select class="form-select @error('item_id.0') is-invalid @enderror" id="productName-1" name="item_id[0]" required>
                                            <option value="" selected disabled>Pilih Item</option>
                                             @foreach ($jenisBarang as $jns)
                                             <option value="{{$jns->id}}" data-jenis-pajak="{{$jns->jenis_pajak}}" data-harga="{{$jns->harga_jual ?? 0}}" {{old('item_id.0') == $jns->id ? 'selected' : ''}}>{{$jns->nama_item}}</option>
                                             @endforeach
                                        </select>
                                        <small class="form-text text-muted item-tax-type" id="item-tax-type-1"></small>
                                        @error('item_id.0')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                      </div>
                                       <textarea class="form-control bg-light border-0 @error('deskripsi_item.0') is-invalid @enderror" id="productDetails-1" name="deskripsi_item[0]" rows="2" placeholder="Deskripsi Item" required></textarea>
                                       @error('deskripsi_item.0')
                                       <div class="invalid-feedback">{{ $message }}</div>
                                       @enderror

                                       

                                     </td>
                                     <td>
                                      <!-- INDEX [0] DITAMBAHKAN SECARA EKSPLISIT -->
                                      <select class="form-select bg-light border-0 @error ('satuan.0') is-invalid @enderror" style="min-width: 95px;" id="satuan-1" name="satuan[0]" required>
                                      <option value="">Pilih</option>
                                      <option value="Pcs" selected>Pcs</option>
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
                                      @error('satuan.0')
                                       <div class="invalid-feedback">{{ $message }}</div>
                                       @enderror
                                     </td>
                                     <td>
                                      <input type="text" class="form-control product-price bg-light border-0 @error('hrg.0') is-invalid @enderror" id="productRate-1" name="hrg[0]" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand" }'  placeholder="Rp. 0.000" onchange="autoCalc(this)" required/>

                                      @error('hrg.0')
                                       <div class="invalid-feedback">{{ $message }}</div>
                                       @enderror
                                     </td>
                                     <td>
                                      <div class="input-step">
                                       <input type="number" class="text-center @error('qty.0') is-invalid @enderror" id="product-qty-1" value="1" min="1" name="qty[0]" onchange="autoCalc(this)" required>
                                       @error('qty.0')
                                       <div class="invalid-feedback">{{ $message }}</div>
                                       @enderror
                                      </div>
                                     </td>
                                     <td class="text-end">
                                      <div>
                                       <input type="text" class="form-control bg-light border-0 product-line-price" id="productPrice-1" name="jlh_hrg[0]" placeholder="Rp.0.000" onchange="autoCalc(this)" readonly/>
                                      </div>
                                     </td>
                                      <td class="product-removal"><a href="javascript:void(0)" class="btn btn-danger btn-sm"><i class="ri-delete-bin-5-line me-1"></i>Hapus</a>
                                      </td>
                                    </tr>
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
                                   <div class="row">
                                     <div class="col-lg-4">
                                     <label for="jenisPembayaran" class="form-label col-form-label col-form-label-md">Jenis Pembayaran <span class="text-danger">*</span></label>
                                     </div>
                                       <div class="col-lg-6">
                                         <select class="form-select bg-light @error('jns_pem') is-invalid @enderror" id="choices-payment-type" name="jns_pem" value="{{ old('jns_pem') }}" required>
                                           <option disabled selected value="">Payment Method</option>
                                           <option value="Cash Belum Lunas">Cash Belum Lunas</option>
                                           <option value="Transfer DP">Transfer Dp</option>
                                           <option value="Transfer Lunas">Transfer Lunas</option>
                                           <option value="PO">PO</option>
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
                                       <select class="form-select bg-light @error('norek') is-invalid @enderror" id="select-norek" name="norek" required>
                                         @forelse($rekenings as $rek)
                                           <option value="{{ $rek->id }}" {{ old('norek', $defaultRekeningId ?? '') == $rek->id ? 'selected' : '' }}>
                                             {{ $rek->nama_bank }} - {{ $rek->nomor_rekening }} ({{ $rek->atas_nama }})
                                           </option>
                                         @empty
                                           <option value="TKB" selected>BSI - 3557999999 (PT. Total Karya Berkah)</option>
                                         @endforelse
                                       </select>
                                       @error('norek')
                                         <div class="invalid-feedback">{{ $message }}</div>
                                       @enderror
                                     </div>
                                   </div>
                                 <div class="row">
                                   <div class="col-lg-4">
                                   <label for="total-harga" class="form-label col-form-label col-form-label-md">Jumlah Harga</label>
                                   </div>
                                     <div class="col-lg-6">
                                       <input type="text" class="form-control bg-light border-0" rows="1" naplaceholder="" id="total-harga" name ="tot_harga" value="{{ old('tot_harga') }}"readonly >
                                     </div>
                                   </div>
                                   {{-- Input untuk Dp --}}
                                   <div class="row mb-1" id="div-dp-row">
                                     <div class="col-lg-4" id="div-label" style="display: none" >
                                       <label for="dp" class="form-label col-form-label col-form-label-md" id="label-dp">Dp</label>
                                     </div>
                                       <div class="col-lg-6" id="dp" style="display: none;">
                                         <input id="input-dp" name="dp" type="text" data-cleave='{ "numeral": true, "numeralThousandsGroupStyle": "thousand", "numeralDecimalScale": 0, "numeralPositiveOnly": true }' class="form-control bg-light border-0" rows="1" placeholder="Rp. 0,000" value="{{ old('dp') }}">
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
                                        <input type="number" step="any" min="0" max="100" class="form-control bg-light border-0" id="input-ppn" name="ppn" placeholder="0" value="{{ old('ppn') }}">
                                        <span class="input-group-text bg-light border-0 text-muted">%</span>
                                      </div>
                                      <small class="text-success fw-medium mt-1" id="preview-nominal-ppn" style="display: none;"></small>
                                       <small class="text-danger fw-medium mt-1" id="hint-locked-ppn" style="display: none;"><i class="ri-lock-line me-1"></i>Terkunci: Item tidak dikenakan PPN</small>
                                    </div>
                                  </div>

                                  {{-- Kode Transaksi PPN (Tampil otomatis jika PPN diisi) --}}
                                  <div class="row mb-2" id="row-kode-ppn" style="display: none;">
                                    <div class="col-lg-4">
                                      <label for="select-kode-ppn" class="form-label col-form-label col-form-label-md">Kode Transaksi PPN</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <select class="form-select bg-light border-0" name="kode_ppn" id="select-kode-ppn">
                                        <option value="01" selected>01 - Non Pemungut PPN (Swasta)</option>
                                        <option value="02">02 - Pemungut Instansi Pemerintah</option>
                                        <option value="03">03 - Pemungut BUMN / Pemungut Lainnya</option>
                                        <option value="04">04 - DPP Nilai Lain</option>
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
                                        <input type="number" step="any" min="0" max="100" class="form-control bg-light border-0" id="input-pph" name="pph" placeholder="0" value="{{ old('pph') }}">
                                        <span class="input-group-text bg-light border-0 text-muted">%</span>
                                      </div>
                                      <small class="text-danger fw-medium mt-1" id="preview-nominal-pph" style="display: none;"></small>
                                       <small class="text-danger fw-medium mt-1" id="hint-locked-pph" style="display: none;"><i class="ri-lock-line me-1"></i>Terkunci: Item tidak dikenakan PPh</small>
                                    </div>
                                  </div>
                                  {{-- End Input PPh --}}
                                  <div class="row mb-2" id="row-bupot-pph" style="display: none;">
                                    <div class="col-lg-4">
                                      <label for="input-bupot-pph" class="form-label col-form-label col-form-label-md">No. Bukti Potong PPh</label>
                                    </div>
                                    <div class="col-lg-6">
                                      <input type="text" class="form-control bg-light border-0" id="input-bupot-pph" name="no_bukti_potong_pph" placeholder="No. Bukti Potong PPh 23 dari Customer (opsional)" value="{{ old('no_bukti_potong_pph') }}">
                                    </div>
                                  </div>
                                  <div class="row mb-1">
                                   <div class="col-lg-4">
                                   <label for="totalPembayaran" class="form-label col-form-label col-form-label-md">Total Pembayaran</label>
                                   </div>
                                     <div class="col-lg-6">
                                       <input type="text" class="form-control bg-light border-0" rows="1" placeholder="Total Pembayaran" id="total-pembelian" name="tot_pem" value="{{ old('tot_pem') }}" readonly>
                                     </div>
                                   </div>
                                   <div class="row mb-1">
                                   <div class="col-lg-4">
                                   <label for="sisaPembayaran" class="form-label col-form-label col-form-label-md">Sisa Pembayaran</label>
                                   </div>
                                     <div class="col-lg-6">
                                       <input type="text" class="form-control bg-light border-0" rows="1" placeholder="Sisa Pembayaran" id="sisa-pembayaran" name="sisa_pem" value="{{ old('sisa_pem') }}" readonly>
                                     </div>
                                   </div>
                               </div>
                              </div>
                               <!--end row-->
                               <div class="hstack gap-2 justify-content-start d-print-none mt-4">
                                <button type="submit" id="simpan" class="btn btn-primary btn-load btn-simpan-tokabe">
                                  <span class="d-flex align-items-center">
                                      <span id="loading-spinner" class="spinner-border flex-shrink-0" role="status">
                                          <span class="visually-hidden">Loading...</span>
                                      </span>
                                      <span class="flex-grow-1 ms-2">
                                        <i class="ri-printer-line align-bottom me-1"></i>Simpan
                                      </span>
                                  </span>
                                </button>
                                <button type="button" id="btn-save-draft" class="btn btn-save-draft-tokabe"><i class="ri-draft-line align-bottom me-1"></i>Simpan Draf</button>
                                <a href="{{ route('list_invoice_tokabe', array_filter(['list_page' => request()->query('list_page')])) }}" class="btn btn-secondary btn-cancel-tokabe"><i class="ri-close-line align-bottom me-1"></i>Batal</a>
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
             <script>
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

               document.getElementById('customer').addEventListener('change', function() {
                   var selectedOption = this.value;
                   var dataList = document.getElementById('customerList').getElementsByTagName('option');
                   for (var i = 0; i < dataList.length; i++) {
                       var option = dataList[i];
                       if (option.value === selectedOption) {
                           var usahaEl = document.getElementById('usaha');
                           if (usahaEl) usahaEl.value = option.getAttribute('data-company') || '';
                           var phoneEl = document.getElementById('phone-number');
                           if (phoneEl) phoneEl.value = option.getAttribute('data-phone') || '';
                           var jenisVal = option.getAttribute('data-jenis-identitas');
                           var npwpVal = option.getAttribute('data-npwp');
                           var jenisEl = document.getElementById('jenis_identitas_pajak');
                           if (jenisEl && (jenisVal === 'NPWP' || jenisVal === 'NIK' || jenisVal === 'Non-PKP')) {
                               jenisEl.value = jenisVal;
                               syncJenisIdentitasPajak(true);
                           }
                           if (npwpVal && document.getElementById('npwp') && (!jenisEl || jenisEl.value !== 'Non-PKP')) {
                               document.getElementById('npwp').value = npwpVal;
                           }
                           break;
                       }
                   }
               });
           </script>
           
          <script>
    let isPrefixManuallyEdited = false;

    function onPrefixCustomChange() {
        isPrefixManuallyEdited = true;
        const customPrefix = ($('#invoicenoInput').val() || '').trim().toUpperCase();
        
        if ($('#opt_mode_kategori').is(':checked')) {
            let currentNo = $('#noInvoice').val() || '';
            const opt = $('#kategori_invoice_id')[0] ? $('#kategori_invoice_id')[0].selectedOptions[0] : null;
            const oldPrefix = (opt && opt.dataset.prefix) ? opt.dataset.prefix : 'TKB';
            
            if (currentNo && oldPrefix && customPrefix && oldPrefix !== customPrefix) {
                const regex = new RegExp('/' + oldPrefix + '/', 'i');
                if (regex.test(currentNo)) {
                    currentNo = currentNo.replace(regex, '/' + customPrefix + '/');
                } else if (currentNo.includes(oldPrefix)) {
                    currentNo = currentNo.replace(oldPrefix, customPrefix);
                }
                $('#noInvoice').val(currentNo);
                $('#nomor_invoice_custom').val(currentNo);
            }
        }
    }

    function switchInvoiceNumberMode(mode) {
        if (mode === 'kategori') {
            $('#panel_mode_kategori').show();
            $('#panel_mode_manual').hide();
            $('#nomor_invoice_custom').val('');
            isPrefixManuallyEdited = false;

            // Kunci prefix dan nomor invoice agar tidak bisa diedit saat mode otomatis
            $('#invoicenoInput')
                .prop('readonly', true)
                .removeClass('bg-dark text-white border-secondary')
                .addClass('bg-light border-0')
                .attr('title', 'Kode prefix terisi otomatis sesuai format pilihan');
            $('#prefix_status_label').text('(Otomatis)').removeClass('text-primary').addClass('text-muted');

            if (typeof window.refreshGeneratedInvoiceNumber === 'function') {
                window.refreshGeneratedInvoiceNumber();
            }
        } else if (mode === 'manual') {
            $('#panel_mode_kategori').hide();
            $('#panel_mode_manual').show();

            // Buka kunci prefix agar BISA dikustomisasi saat mode manual bebas
            $('#invoicenoInput')
                .prop('readonly', false)
                .removeClass('bg-light border-0')
                .addClass('bg-dark text-white border-secondary')
                .attr('title', 'Kode prefix dapat diketik/dikustomisasi bebas');
            $('#prefix_status_label').text('(Bisa Diedit)').removeClass('text-muted').addClass('text-primary');

            $('#manual_invoice_input').focus();
            applyManualInvoiceNumber();
        }
    }

    function applyManualInvoiceNumber() {
        const manualVal = ($('#manual_invoice_input').val() || '').trim();
        if (manualVal) {
            $('#noInvoice').val(manualVal);
            $('#nomor_invoice_custom').val(manualVal);

            // Hanya auto-set prefix jika user belum mengedit kolom prefix secara manual
            if (!isPrefixManuallyEdited) {
                const parts = manualVal.split('/');
                if (parts.length >= 3 && isNaN(parts[1])) {
                    $('#invoicenoInput').val(parts[1].toUpperCase());
                } else if (!isNaN(parts[1]) || !$('#invoicenoInput').val()) {
                    // Jika format tanggal seperti 19/04/2005, gunakan default TKB daripada angka bulan '04'
                    const opt = $('#kategori_invoice_id')[0] ? $('#kategori_invoice_id')[0].selectedOptions[0] : null;
                    $('#invoicenoInput').val(opt && opt.dataset.prefix ? opt.dataset.prefix : 'TKB');
                }
            }
        } else {
            $('#nomor_invoice_custom').val('');
            if (typeof window.refreshGeneratedInvoiceNumber === 'function') {
                window.refreshGeneratedInvoiceNumber();
            }
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
      let dateField = document.getElementById("date-field");
      let invoiceInput = document.getElementById("noInvoice");
      let invoiceKodeInput = document.getElementById("invoicenoInput");
      let kategoriSelect = document.getElementById("kategori_invoice_id");
      let dateInput = document.getElementById("dateInput");

      window.refreshGeneratedInvoiceNumber = function() {
          if ($('#opt_mode_manual').is(':checked')) {
              return;
          }
          const tgl = dateField ? dateField.value : '{{ $hariIni }}';
          const katId = kategoriSelect ? kategoriSelect.value : '';
          
          let url = katId ? `/kategori-invoice/generate-number?kategori_id=${katId}&date=${tgl}` : `/invoice/get-invoice-number?tanggal=${tgl}`;
          fetch(url)
              .then(response => response.json())
              .then(data => {
                  const no = data.no_invoice || data.nomor_invoice || data.invoiceNumber;
                  if (no) {
                      invoiceInput.value = no;
                      const parts = no.split('/');
                      const opt = kategoriSelect ? kategoriSelect.selectedOptions[0] : null;
                      const prefix = data.prefix || (opt && opt.dataset.prefix ? opt.dataset.prefix : (parts.length > 1 ? parts[1] : 'TKB'));
                      if (invoiceKodeInput && !isPrefixManuallyEdited) {
                          invoiceKodeInput.value = prefix;
                      }
                  }
              })
              .catch(error => console.error('Error fetching invoice number:', error));
      };

      if (kategoriSelect) {
          kategoriSelect.addEventListener("change", window.refreshGeneratedInvoiceNumber);
      }

      if (dateField) {
        flatpickr(dateField, {
            dateFormat: "Y-m-d",
            defaultDate: "{{ $hariIni }}",
            onChange: function (selectedDates, dateStr) {
                window.refreshGeneratedInvoiceNumber();
            }
        });
      }
      if (dateInput) {
        flatpickr(dateInput, {
            dateFormat: "Y-m-d",
            allowInput: true,
            @if(old('tgl_selesai'))
            defaultDate: "{{ old('tgl_selesai') }}"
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
            defaultDate: timeField.value || "{{ $formatJam }}"
        });
      }
    });
   </script> 
           
{!! JsValidator::formRequest('App\Http\Requests\InvoiceRequest') !!}
@endsection

@section('plugins')

<!-- dropzone min -->
<script src="{{asset('libs/dropzone/dropzone-min.js')}}"></script>

<!-- cleave.js -->
<script src="{{asset('libs/cleave.js/cleave.min.js')}}"></script>

<!--Invoice create init js-->
{{-- <script src="{{asset('js/pages/invoicecreate.init.js')}}"></script> --}}

<!-- Sweet Alerts js -->
<script src="{{asset('libs/sweetalert2/sweetalert2.min.js')}}"></script>

{{-- choices.js & flatpickr --}}
<script src="{{asset('libs/choices.js/public/assets/scripts/choices.min.js')}}"></script>
<script src="{{asset('libs/flatpickr/flatpickr.min.js')}}"></script>

<script src="{{asset('vendor/jsvalidation/js/jsvalidation.js')}}"></script>
<script src="{{asset('js/halaman/tabel-item-tokabe.js')}}?v=20261223b"></script>
<script src="{{asset('js/halaman/invoice.js')}}"></script>
<script src="{{asset('js/halaman/searchable-item-select.js')}}"></script>
<script src="{{asset('js/halaman/draft-invoice-tokabe.js')}}?v=20261224a"></script>
{{-- <script src="{{asset('js/halaman/form-masks.js')}}"></script> --}}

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
        // Fallback jika tabel-item-tokabe.js di server masih versi lama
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
    // OVERRIDE FUNGSI new_link DARI tabel-item.js
    // Masalah: Fungsi bawaan tabel-item.js tidak mengetahui adanya form Material yang baru ditambahkan.
    // Solusi: Kita timpa fungsi tersebut di sini agar baris baru menyertakan kolom Material.
    
    // Pastikan count sesuai dengan jumlah baris yang ada saat ini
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

    var count = document.querySelectorAll('#newlink tr.product').length;
    
    window.new_link = function() {
        var tr = document.createElement("tr");
        tr.id = count;
        tr.className = "product";
        
        // MENGAMBIL DATA DARI ELEMEN HIDDEN HTML (BUKAN MELOOPING PHP DI DALAM SCRIPT)
        // Ini adalah kunci yang mengembalikan kecepatan web Anda menjadi normal
        

        var itemOptionsDOM = document.getElementById('template-options-barang');
        var itemOptions = itemOptionsDOM ? itemOptionsDOM.innerHTML : '<option selected disabled>Pilih Item</option>';

        // 3. Template HTML Baris Baru
        var template = `
            <th scope="row" class="product-id">${count + 1}</th>
            <td class="text-start">
                <div class="mb-2">
                    <select class="form-select" name="item_id[${count}]" id="productName-${count + 1}" required>
                        ${itemOptions}
                    </select>
                    <small class="form-text text-muted item-tax-type" id="item-tax-type-${count + 1}"></small>
                </div>
                <textarea class="form-control bg-light border-0" id="productDetails-${count + 1}" name="deskripsi_item[${count}]" rows="2" placeholder="Deskripsi Item" required></textarea>
                
                
            </td>
            <td>
                <select class="form-select bg-light border-0" style="min-width: 95px;" name="satuan[${count}]" id="satuan-${count + 1}" required>
                    <option value="">Pilih</option>
                    <option value="Pcs" selected>Pcs</option>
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
                    <input type="number" class="text-center" id="product-qty-${count + 1}" value="1" min="1" name="qty[${count}]" onchange="autoCalc(this)" required>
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

        // Init Cleave.js untuk input harga yang baru
        if (typeof Cleave !== 'undefined') {
             new Cleave(`#productRate-${count + 1}`, {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
        }
        
        count++;
    }
</script>
@endsection