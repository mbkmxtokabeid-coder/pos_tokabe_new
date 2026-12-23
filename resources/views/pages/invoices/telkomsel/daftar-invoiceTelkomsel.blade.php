@extends('layout.template')

@section('head')
<style>
    .ts-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    .ts-card .card-header {
        background-color: #161B22 !important;
        border-bottom: 1px solid #282E37 !important;
        padding: 16px 22px !important;
    }
    .ts-kpi {
        background: #161B22;
        border: 1px solid #282E37;
        border-radius: 12px;
        padding: 16px 18px;
        height: 100%;
    }
    .ts-kpi-label {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94A3B8;
        font-weight: 600;
    }
    .ts-kpi-val {
        font-size: 20px;
        font-weight: 700;
        color: #F8FAFC;
        margin-top: 6px;
    }
    .btn-ts-primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #DC2626;
        border: 1px solid #DC2626;
        color: #FFFFFF !important;
        font-weight: 600;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 150ms ease;
    }
    .btn-ts-primary:hover {
        background: #B91C1C;
        border-color: #B91C1C;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.35);
    }
    .ts-table {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    .ts-table thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        border-bottom: 1px solid #282E37 !important;
        font-weight: 600 !important;
        font-size: 11.5px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 13px 14px !important;
        white-space: nowrap;
    }
    .ts-table tbody td {
        border: none !important;
        border-bottom: 1px solid #21262D !important;
        padding: 13px 14px !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        color: #CBD5E1 !important;
    }
    .ts-table tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.025) !important;
    }
    .ts-badge-lunas {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(16, 185, 129, 0.14);
        color: #34D399;
        border: 1px solid rgba(16, 185, 129, 0.32);
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .ts-badge-belum {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(239, 68, 68, 0.14);
        color: #F87171;
        border: 1px solid rgba(239, 68, 68, 0.32);
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .ts-filter-input, .ts-filter-select {
        background-color: #212529 !important;
        border: 1px solid #383E45 !important;
        color: #F8F9FA !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        padding: 8px 12px !important;
    }
    .ts-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #383E45;
        background: #212529;
        color: #E2E8F0 !important;
        transition: all 140ms ease;
    }
    .ts-action-btn:hover {
        background: #2D333B;
        border-color: #64748B;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        {{-- Header --}}
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="mb-0" style="font-size: 20px; font-weight: 700; color: #F1F5F9;">Invoice Telkomsel</h4>
                            <span style="display:inline-flex;align-items:center;height:21px;padding:0 9px;font-size:11px;font-weight:700;border-radius:9999px;background:rgba(220,38,38,0.16);color:#FCA5A5;border:1px solid rgba(220,38,38,0.35);">Format Khusus Telkomsel</span>
                        </div>
                        <p class="mb-0 mt-1" style="font-size: 13px; color: #94A3B8;">Kelola invoice khusus Telkomsel lengkap dengan NO PO, NO BAST, dan NPWP (penomoran mengikuti template standar Tokabe)</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('add.inv.telkomsel') }}" class="btn-ts-primary">
                            <i class="ri-add-line fs-16"></i> Tambah Invoice Telkomsel
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary KPI --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="ts-kpi">
                    <div class="ts-kpi-label">Total Invoice</div>
                    <div class="ts-kpi-val">{{ $summary['total_count'] }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="ts-kpi">
                    <div class="ts-kpi-label">Total Nilai (Net Amount)</div>
                    <div class="ts-kpi-val" style="color: #60A5FA;">Rp {{ number_format($summary['total_nominal'], 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="ts-kpi">
                    <div class="ts-kpi-label">Lunas</div>
                    <div class="ts-kpi-val" style="color: #34D399;">{{ $summary['lunas_count'] }}</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="ts-kpi">
                    <div class="ts-kpi-label">Belum Lunas</div>
                    <div class="ts-kpi-val" style="color: #F87171;">{{ $summary['belum_lunas_count'] }}</div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="ts-card">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="las la-broadcast-tower text-danger fs-20"></i>
                    <h5 class="mb-0 fs-15 text-white fw-semibold">Daftar Invoice Telkomsel</h5>
                </div>
                <form method="GET" action="{{ route('list_invoice_telkomsel') }}" class="d-flex flex-wrap align-items-center gap-2 w-100 w-lg-auto" style="max-width: 100%;">
                    <input type="text" name="search" value="{{ request('search') }}" class="ts-filter-input" placeholder="Cari No Invoice / PO / BAST / NPWP..." style="flex: 1 1 200px; min-width: 0; max-width: 100%;">
                    <select name="status" class="ts-filter-select">
                        <option value="">Semua Status</option>
                        <option value="Lunas" {{ request('status') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        <option value="Belum Lunas" {{ request('status') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    </select>
                    <button type="submit" class="ts-action-btn" style="padding: 8px 14px; background: #6366F1; border-color: #6366F1;">
                        <i class="ri-search-line"></i> Filter
                    </button>
                    @if(request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('list_invoice_telkomsel') }}" class="ts-action-btn" style="padding: 8px 12px;">Reset</a>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table ts-table align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 48px;">No</th>
                                <th>No. Invoice</th>
                                <th>NO PO</th>
                                <th>NO BAST</th>
                                <th>Bill To &amp; NPWP</th>
                                <th>Invoice Date</th>
                                <th class="text-end">Net Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width: 190px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($invoices as $inv)
                                <tr>
                                    <td class="text-center text-muted fw-semibold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-white">{{ $inv->nomor_invoice }}</div>
                                        @if(!empty($inv->reference_buyer))
                                            <small class="text-muted">Ref: {{ $inv->reference_buyer }}</small>
                                        @endif
                                    </td>
                                    <td class="font-monospace text-white">{{ $inv->no_po ?: '-' }}</td>
                                    <td class="font-monospace text-white">{{ $inv->no_bast ?: '-' }}</td>
                                    <td>
                                        <div class="fw-semibold text-white">{{ $inv->customer }}</div>
                                        <small class="text-muted">NPWP: {{ $inv->npwp ?: '-' }}</small>
                                    </td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($inv->tgl_penjualan)->format('d/m/Y') }}</div>
                                        @if($inv->tgl_selesai)
                                            <small class="text-muted">Deliv: {{ \Carbon\Carbon::parse($inv->tgl_selesai)->format('d/m/y') }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold text-white">
                                        Rp {{ number_format($inv->total_pembayaran, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if($inv->status === 'Lunas')
                                            <span class="ts-badge-lunas"><i class="ri-checkbox-circle-line"></i> Lunas</span>
                                        @else
                                            <span class="ts-badge-belum"><i class="ri-time-line"></i> Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-center">
                                            <a href="{{ route('cetak.inv.telkomsel', $inv->id) }}" target="_blank" class="ts-action-btn" title="Pratinjau / Cetak / PDF">
                                                <i class="ri-printer-line text-info"></i> Cetak
                                            </a>
                                            <a href="{{ route('edit.inv.telkomsel', $inv->id) }}" class="ts-action-btn" title="Edit Invoice">
                                                <i class="ri-edit-line text-warning"></i> Edit
                                            </a>
                                            @if(Auth::user()->role === 'Pemilik')
                                                <form method="POST" action="{{ route('delete.inv.telkomsel', $inv->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus invoice Telkomsel {{ $inv->nomor_invoice }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ts-action-btn" title="Hapus Invoice">
                                                        <i class="ri-delete-bin-line text-danger"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="las la-file-invoice fs-36 d-block mb-2 opacity-50"></i>
                                        Belum ada invoice Telkomsel. Klik <strong>Tambah Invoice Telkomsel</strong> untuk membuat invoice pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
