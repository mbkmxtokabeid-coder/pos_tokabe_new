@extends('layout.template')

@section('head')
<style>
    .ts-form-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.28);
    }
    .ts-form-card .card-body { padding: 22px !important; }
    .ts-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        margin-bottom: 6px;
        display: block;
    }
    .ts-form-card .form-control,
    .ts-form-card .form-select {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #F8F9FA !important;
        border-radius: 8px !important;
        font-size: 13.5px !important;
        padding: 9px 12px !important;
    }
    .ts-section-title {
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
    .ts-items-table th {
        background: #181E26 !important;
        color: #94A3B8 !important;
        font-size: 11.5px !important;
        text-transform: uppercase;
        border-color: #282E37 !important;
        padding: 10px !important;
    }
    .ts-items-table td {
        background: #161B22 !important;
        border-color: #282E37 !important;
        vertical-align: top !important;
        padding: 10px 8px !important;
    }
    .ts-summary-box {
        background: #181E26;
        border: 1px solid #282E37;
        border-radius: 10px;
        padding: 16px;
    }
    .ts-sum-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13.5px;
        color: #CBD5E1;
        border-bottom: 1px solid #21262D;
    }
    .ts-sum-row:last-child {
        border-bottom: none;
        padding-top: 10px;
        font-size: 16px;
        font-weight: 700;
        color: #34D399;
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

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h4 class="mb-0 text-white fw-bold" style="font-size: 20px;">Edit Invoice Telkomsel</h4>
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
                <p class="mb-0 mt-1 text-muted" style="font-size: 13px;">Perbarui rincian NO PO, NO BAST, NPWP, No. Faktur Pajak, dan item invoice Telkomsel</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                @if($isOwner)
                    @if($isUnlocked)
                        <a href="{{ route('tokabe.lock', $inv->id) }}" class="btn btn-warning btn-sm px-3 py-2 text-dark fw-semibold" style="border-radius: 8px;">
                            <i class="ri-lock-line me-1"></i> Lock Invoice
                        </a>
                    @else
                        <a href="{{ route('tokabe.approval.page', $inv->id) }}" class="btn btn-success btn-sm px-3 py-2 fw-semibold" style="border-radius: 8px;">
                            <i class="ri-lock-unlock-line me-1"></i> Unlock / Approval
                        </a>
                    @endif
                @endif
                <a href="{{ route('list_invoice_tokabe') }}" class="btn btn-outline-secondary btn-sm px-3 py-2" style="border-radius: 8px;">
                    <i class="ri-arrow-left-line me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        @if($isLocked)
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3 p-3 mb-4" role="alert" style="background: rgba(245, 158, 11, 0.12); border-left: 4px solid #f59e0b !important; border-radius: 10px;">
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
            <div class="alert alert-danger mb-4" style="border-radius: 10px;">
                <strong>Periksa kembali isian Anda:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('update.inv.telkomsel', $inv->id) }}" id="telkomsel_edit_form">
            @csrf
            @method('PUT')
            <div class="ts-form-card mb-4">
                <div class="card-body">
                    <div class="ts-section-title">
                        <i class="ri-file-text-line text-danger"></i> Informasi Dokumen Telkomsel
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="ts-label">Invoice No</label>
                            <input type="text" class="form-control fw-bold" value="{{ $inv->nomor_invoice }}" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="no_po">NO PO <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_po" name="no_po" value="{{ old('no_po', $inv->no_po) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="no_bast">NO BAST <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_bast" name="no_bast" value="{{ old('no_bast', $inv->no_bast) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="npwp">NPWP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="npwp" name="npwp" value="{{ old('npwp', $inv->npwp) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="reference_buyer">Reference / Buyer (Opsional)</label>
                            <input type="text" class="form-control" id="reference_buyer" name="reference_buyer" value="{{ old('reference_buyer', $inv->reference_buyer) }}">
                        </div>
                        <div class="col-md-2">
                            <label class="ts-label" for="tgl_jual">Invoice Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tgl_jual" name="tgl_jual" value="{{ old('tgl_jual', $tglJual) }}" required>
                            <input type="hidden" name="jam" value="{{ $jamJual }}">
                        </div>
                        <div class="col-md-2">
                            <label class="ts-label" for="tgl_selesai">Delivery Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tgl_selesai" name="tgl_selesai" value="{{ old('tgl_selesai', $tglSelesai) }}" required>
                        </div>
                        @if($isUnlocked || $isOwner || !empty($inv->no_faktur_pajak))
                        <div class="col-md-6">
                            <label class="ts-label" for="no_faktur_pajak" style="color: #38BDF8;">
                                <i class="ri-file-shield-2-line me-1"></i>No. Faktur Pajak (Diisi saat Unlock)
                            </label>
                            <input type="text" class="form-control" id="no_faktur_pajak" name="no_faktur_pajak" placeholder="Contoh: 010.000-26.00000001" value="{{ old('no_faktur_pajak', $inv->no_faktur_pajak) }}" style="border-color: rgba(56, 189, 248, 0.5) !important;">
                            <small class="text-muted">Nomor Faktur Pajak akan otomatis tampil pada pratinjau cetak &amp; PDF invoice Telkomsel.</small>
                        </div>
                        @endif
                    </div>

                    <div class="ts-section-title">
                        <i class="ri-building-2-line text-primary"></i> Bill To &amp; Administrasi
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="ts-label" for="pelanggan">Bill To <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pelanggan" name="pelanggan" value="{{ old('pelanggan', $inv->customer) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="tlp">No. Telepon</label>
                            <input type="text" class="form-control" id="tlp" name="tlp" value="{{ old('tlp', $inv->no_telepon) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="adm">Nama Admin <span class="text-danger">*</span></label>
                            <select class="form-select" id="adm" name="adm" required>
                                @foreach($admins as $a)
                                    <option value="{{ $a->id }}" {{ old('adm', $inv->admin) == $a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="ts-label" for="bill_to_address">Alamat Bill To</label>
                            <textarea class="form-control" id="bill_to_address" name="bill_to_address" rows="3">{{ old('bill_to_address', $inv->bill_to_address) }}</textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="ts-label" for="jns_pem">Jenis Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="jns_pem" name="jns_pem" required>
                                @foreach(['PO' => 'PO (Belum Lunas)', 'Transfer DP' => 'Transfer DP', 'Transfer Lunas' => 'Transfer Lunas', 'Cash Belum Lunas' => 'Cash Belum Lunas'] as $val => $lbl)
                                    <option value="{{ $val }}" {{ old('jns_pem', $inv->jenis_pembayaran) == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="ts-label" for="no_rek">Rekening Pembayaran</label>
                            @php $curTelkomselRek = old('no_rek', $inv->no_rek); @endphp
                            <select class="form-select" id="no_rek" name="no_rek" required>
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
                        </div>
                    </div>

                    <div class="ts-section-title">
                        <i class="ri-bank-card-line text-success"></i> Pay To (Kustomisasi)
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="ts-label" for="pay_to_name">Nama Pay To</label>
                            <input type="text" class="form-control" id="pay_to_name" name="pay_to_name" value="{{ old('pay_to_name', $inv->pay_to_name ?: $defaultPayToName) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="pay_to_email">Email Pay To</label>
                            <input type="text" class="form-control" id="pay_to_email" name="pay_to_email" value="{{ old('pay_to_email', $inv->pay_to_email !== null ? $inv->pay_to_email : $defaultPayToEmail) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="ts-label" for="pay_to_address">Alamat Pay To</label>
                            <textarea class="form-control" id="pay_to_address" name="pay_to_address" rows="3">{{ old('pay_to_address', $inv->pay_to_address ?: $defaultPayToAddress) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="ts-section-title mb-0 border-0 pb-0">
                            <i class="ri-list-check-2 text-success"></i> Rincian Pekerjaan / Layanan
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" id="btnAddRow" style="border-radius: 7px;">
                            <i class="ri-add-line"></i> Tambah Baris
                        </button>
                    </div>
                    <div class="table-responsive mb-4" style="max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                        <table class="table table-bordered ts-items-table mb-0" style="min-width: 720px; width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 80px; min-width: 75px;" class="text-center">Quantity</th>
                                    <th style="min-width: 240px;">Description</th>
                                    <th style="width: 96px; min-width: 88px;">Unit</th>
                                    <th style="width: 145px; min-width: 125px;">Unit Price (IDR)</th>
                                    <th style="width: 145px; min-width: 125px;" class="text-end">Amount IDR</th>
                                    <th style="width: 48px; min-width: 44px;" class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                @forelse($inv->penjualanBarang as $line)
                                    <tr class="item-row">
                                        <td><input type="number" name="qty[]" class="form-control text-center input-qty" min="1" value="{{ $line->qty }}" required></td>
                                        <td><textarea name="deskripsi_item[]" class="form-control" rows="2" required>{{ $line->deskripsi_item }}</textarea></td>
                                        <td><input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control text-center input-unit" value="{{ preg_replace('/[^0-9]/', '', (string) $line->satuan) }}" placeholder="Opsional"></td>
                                        <td><input type="text" name="hrg[]" class="form-control text-end input-price" value="{{ (float)$line->harga > 0 ? number_format($line->harga, 0, ',', '.') : '' }}" placeholder="Opsional"></td>
                                        <td><input type="text" name="amount[]" class="form-control text-end fw-bold input-amount" value="{{ number_format($line->jumlah_harga, 0, ',', '.') }}" placeholder="0" required></td>
                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="ri-delete-bin-line"></i></button></td>
                                    </tr>
                                @empty
                                    <tr class="item-row">
                                        <td><input type="number" name="qty[]" class="form-control text-center input-qty" min="1" value="1" required></td>
                                        <td><textarea name="deskripsi_item[]" class="form-control" rows="2" required></textarea></td>
                                        <td><input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control text-center input-unit" placeholder="Opsional"></td>
                                        <td><input type="text" name="hrg[]" class="form-control text-end input-price" placeholder="Opsional"></td>
                                        <td><input type="text" name="amount[]" class="form-control text-end fw-bold input-amount" placeholder="0" required></td>
                                        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="ri-delete-bin-line"></i></button></td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <div class="ts-summary-box">
                                <div class="row g-2 align-items-center mb-2">
                                    <div class="col-6">
                                        <label class="ts-label mb-0" for="ppn">VAT / PPN (%)</label>
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="0.01" min="0" max="100" class="form-control text-end" id="ppn" name="ppn" value="{{ old('ppn', $inv->ppn ?? 11) }}">
                                    </div>
                                </div>
                                <div class="ts-sum-row">
                                    <span>Gross Amount</span>
                                    <strong id="dispGross">IDR 0</strong>
                                </div>
                                <div class="ts-sum-row">
                                    <span>VAT (<span id="dispPpnPct">{{ $inv->ppn ?? 11 }}</span>%)</span>
                                    <strong id="dispVat">IDR 0</strong>
                                </div>
                                <div class="ts-sum-row">
                                    <span>Net Amount</span>
                                    <strong id="dispNet">IDR 0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end gap-2" style="background: #181E26; border-top: 1px solid #282E37; padding: 14px 22px;">
                    <a href="{{ route('list_invoice_tokabe') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px;">Batal</a>
                    @if($isLocked)
                        <button type="button" class="btn btn-secondary px-4 fw-semibold" disabled style="border-radius: 8px;">
                            <i class="ri-lock-line me-1"></i> Terkunci (Read-Only)
                        </button>
                    @else
                        <button type="submit" class="btn btn-warning px-4 fw-semibold text-dark" style="border-radius: 8px;">
                            <i class="ri-save-3-line me-1"></i> Perbarui Invoice Telkomsel
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('plugins')
<script>
(function () {
    const itemsBody = document.getElementById('itemsBody');
    const btnAddRow = document.getElementById('btnAddRow');
    const ppnInput = document.getElementById('ppn');

    function formatIDR(num) {
        return Math.round(num || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    function parseNum(val) {
        return parseFloat(String(val || '').replace(/[^0-9]/g, '')) || 0;
    }
    function parseUnitNum(val) {
        return parseInt(String(val || '').replace(/[^0-9]/g, ''), 10) || 0;
    }
    function recalcSummary() {
        let gross = 0;
        itemsBody.querySelectorAll('tr.item-row').forEach((row) => {
            gross += parseNum(row.querySelector('.input-amount').value);
        });
        const ppnPct = Math.max(0, parseFloat(ppnInput.value) || 0);
        const vat = Math.round((ppnPct / 100) * gross);
        const net = gross + vat;
        document.getElementById('dispPpnPct').textContent = ppnPct;
        document.getElementById('dispGross').textContent = 'IDR ' + formatIDR(gross);
        document.getElementById('dispVat').textContent = 'IDR ' + formatIDR(vat);
        document.getElementById('dispNet').textContent = 'IDR ' + formatIDR(net);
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
        recalcSummary();
    });
    btnAddRow.addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td><input type="number" name="qty[]" class="form-control text-center input-qty" min="1" value="1" required></td>
            <td><textarea name="deskripsi_item[]" class="form-control" rows="2" required></textarea></td>
            <td><input type="text" inputmode="numeric" pattern="[0-9]*" name="satuan[]" class="form-control text-center input-unit" placeholder="Opsional"></td>
            <td><input type="text" name="hrg[]" class="form-control text-end input-price" placeholder="Opsional"></td>
            <td><input type="text" name="amount[]" class="form-control text-end fw-bold input-amount" placeholder="0" required></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-row"><i class="ri-delete-bin-line"></i></button></td>
        `;
        itemsBody.appendChild(tr);
        recalcSummary();
    });
    ppnInput.addEventListener('input', recalcSummary);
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
