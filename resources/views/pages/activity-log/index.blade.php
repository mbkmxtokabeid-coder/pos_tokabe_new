@extends('layout.template')

@section('head')
<style>
    .log-kpi-card {
        background: var(--bg-surface, #111827);
        border: 1px solid var(--border-subtle, #1E293B);
        border-radius: 14px;
        padding: 16px 18px;
        height: 100%;
    }
    .log-kpi-label {
        font-size: 12px;
        font-weight: 600;
        color: #94A3B8;
        margin-bottom: 6px;
    }
    .log-kpi-value {
        font-size: 24px;
        font-weight: 800;
        color: #F8FAFC;
        line-height: 1.2;
    }
    .log-filter-card,
    .log-table-card {
        background: var(--bg-surface, #111827);
        border: 1px solid var(--border-subtle, #1E293B);
        border-radius: 14px;
    }
    .log-table thead th {
        background: var(--bg-surface-2, #1E293B);
        color: #CBD5E1;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        white-space: nowrap;
        padding: 12px 14px;
    }
    .log-table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid rgba(148, 163, 184, 0.08);
        color: #E2E8F0;
        font-size: 13px;
    }
    .log-table tbody tr:hover {
        background: rgba(99, 102, 241, 0.05);
    }
    .log-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(99, 102, 241, 0.16);
        border: 1px solid rgba(99, 102, 241, 0.35);
        color: #A5B4FC;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .log-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .log-badge-view     { background: rgba(148, 163, 184, 0.14); color: #CBD5E1; border: 1px solid rgba(148, 163, 184, 0.28); }
    .log-badge-add      { background: rgba(16, 185, 129, 0.15); color: #6EE7B7; border: 1px solid rgba(16, 185, 129, 0.35); }
    .log-badge-edit     { background: rgba(56, 189, 248, 0.15); color: #7DD3FC; border: 1px solid rgba(56, 189, 248, 0.35); }
    .log-badge-delete   { background: rgba(239, 68, 68, 0.15);  color: #FCA5A5; border: 1px solid rgba(239, 68, 68, 0.35); }
    .log-badge-print    { background: rgba(168, 85, 247, 0.15); color: #D8B4FE; border: 1px solid rgba(168, 85, 247, 0.35); }
    .log-badge-approval { background: rgba(245, 158, 11, 0.15); color: #FCD34D; border: 1px solid rgba(245, 158, 11, 0.35); }
    .log-badge-auth     { background: rgba(99, 102, 241, 0.18); color: #A5B4FC; border: 1px solid rgba(99, 102, 241, 0.38); }
    .log-method-pill {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 10.5px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 4px;
        background: rgba(148, 163, 184, 0.14);
        color: #94A3B8;
        margin-right: 4px;
    }
    .log-url-text {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11.5px;
        color: #94A3B8;
        word-break: break-all;
    }
    .log-detail-modal .modal-content {
        background: #0F172A;
        border: 1px solid #1E293B;
        color: #E2E8F0;
        border-radius: 14px;
    }
    .log-detail-modal .modal-header,
    .log-detail-modal .modal-footer {
        border-color: #1E293B;
    }
    .log-detail-box {
        background: #111827;
        border: 1px solid #1E293B;
        border-radius: 10px;
        padding: 12px 14px;
    }
    .log-diff-table th {
        background: #1E293B;
        color: #CBD5E1;
        font-size: 11.5px;
        text-transform: uppercase;
        border-color: #334155;
    }
    .log-diff-table td {
        border-color: #1E293B;
        font-size: 12.5px;
        vertical-align: top;
        word-break: break-word;
    }
    .diff-old {
        background: rgba(239, 68, 68, 0.12);
        color: #FCA5A5;
        border-radius: 6px;
        padding: 3px 8px;
        display: inline-block;
    }
    .diff-new {
        background: rgba(16, 185, 129, 0.14);
        color: #6EE7B7;
        border-radius: 6px;
        padding: 3px 8px;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        {{-- Page Header --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1 fw-bold">Log Activity Pengguna</h4>
                        <p class="text-muted mb-0 fs-13">Pantau aktivitas penting user (Login/Logout, Tambah, Edit, Hapus, Cetak/PDF, Export, Approval) beserta waktu &mdash; Khusus Pemilik.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2 mt-sm-0">
                        <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-soft-secondary">
                            <i class="ri-refresh-line me-1"></i>Refresh
                        </a>
                        <form action="{{ route('activity-log.clear') }}" method="POST" id="form-clear-30days" class="d-inline">
                            @csrf
                            <input type="hidden" name="scope" value="30days">
                            <button type="button" class="btn btn-sm btn-outline-warning" onclick="confirmClearLog('form-clear-30days', 'Hapus log yang lebih lama dari 30 hari?')">
                                <i class="ri-history-line me-1"></i>Bersihkan &gt; 30 Hari
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-3" role="alert">
                <i class="ri-checkbox-circle-line me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- KPI Cards --}}
        <div class="row g-3 mb-3">
            <div class="col-xl-3 col-md-6">
                <div class="log-kpi-card">
                    <div class="log-kpi-label"><i class="ri-pulse-line me-1 text-primary"></i>Aktivitas Hari Ini</div>
                    <div class="log-kpi-value">{{ number_format($todayCount, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="log-kpi-card">
                    <div class="log-kpi-label"><i class="ri-user-follow-line me-1 text-info"></i>User Aktif Hari Ini</div>
                    <div class="log-kpi-value">{{ number_format($activeUsersToday, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="log-kpi-card">
                    <div class="log-kpi-label"><i class="ri-edit-2-line me-1 text-warning"></i>Perubahan Data Hari Ini</div>
                    <div class="log-kpi-value">{{ number_format($mutationCount, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="log-kpi-card">
                    <div class="log-kpi-label"><i class="ri-database-2-line me-1 text-success"></i>Total Log (Sesuai Filter)</div>
                    <div class="log-kpi-value">{{ number_format($totalFiltered, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Card --}}
        <div class="card log-filter-card mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('activity-log.index') }}" class="row g-2 align-items-end">
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">User</label>
                        <select name="user_id" class="form-select form-select-sm">
                            <option value="">Semua User</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ (string) request('user_id') === (string) $u->id ? 'selected' : '' }}>
                                    {{ $u->nama }} ({{ $u->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Aksi</label>
                        <select name="action" class="form-select form-select-sm">
                            <option value="">Semua Aksi</option>
                            @foreach($actions as $act)
                                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Modul</label>
                        <select name="module" class="form-select form-select-sm">
                            <option value="">Semua Modul</option>
                            @foreach($modules as $mod)
                                <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label fs-12 text-muted mb-1">Cari</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama / URL / IP..." value="{{ request('search') }}">
                    </div>
                    <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                        <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-soft-secondary">Reset</a>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="ri-filter-3-line me-1"></i>Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Log Table --}}
        <div class="card log-table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table log-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 170px;">Waktu</th>
                                <th style="width: 210px;">Nama User</th>
                                <th style="width: 130px;">Aksi</th>
                                <th style="width: 150px;">Modul</th>
                                <th>Detail Aktivitas &amp; Halaman</th>
                                <th style="width: 140px;">IP Address</th>
                                <th style="width: 100px;" class="text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                @php
                                    $badgeClass = match($log->action) {
                                        'Tambah' => 'log-badge-add',
                                        'Edit', 'Ubah' => 'log-badge-edit',
                                        'Hapus' => 'log-badge-delete',
                                        'Cetak / PDF', 'Export' => 'log-badge-print',
                                        'Approval', 'Request' => 'log-badge-approval',
                                        'Login', 'Logout' => 'log-badge-auth',
                                        default => 'log-badge-view',
                                    };
                                    $waktu = $log->created_at ? $log->created_at->timezone('Asia/Jakarta') : null;
                                    $initial = strtoupper(mb_substr($log->user_name ?: 'U', 0, 1));
                                    $modalPayload = [
                                        'id' => $log->id,
                                        'waktu' => $waktu ? $waktu->format('d M Y, H:i:s') . ' WIB' : '-',
                                        'user_name' => $log->user_name,
                                        'user_role' => $log->user_role ?: '-',
                                        'action' => $log->action,
                                        'module' => $log->module,
                                        'description' => $log->description,
                                        'method' => $log->method,
                                        'url' => $log->url,
                                        'ip_address' => $log->ip_address ?: '-',
                                        'status_code' => $log->status_code ?: '-',
                                        'user_agent' => $log->user_agent ?: '-',
                                        'details' => $log->details ?: null,
                                    ];
                                @endphp
                                <tr>
                                    <td style="white-space: nowrap;">
                                        @if($waktu)
                                            <div class="fw-semibold text-white">{{ $waktu->format('d M Y') }}</div>
                                            <div class="fs-12 text-info fw-semibold">
                                                <i class="ri-time-line me-1"></i>{{ $waktu->format('H:i:s') }} WIB
                                            </div>
                                            <div class="fs-11 text-muted">{{ $waktu->diffForHumans() }}</div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="log-avatar">{{ $initial }}</div>
                                            <div>
                                                <div class="fw-semibold text-white">{{ $log->user_name }}</div>
                                                <span class="badge" style="background: rgba(148,163,184,0.14); color: #CBD5E1; font-size: 10.5px;">
                                                    {{ $log->user_role ?: '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="log-badge {{ $badgeClass }}">{{ $log->action }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-white">{{ $log->module }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-white mb-1">{{ $log->description }}</div>
                                        <div>
                                            <span class="log-method-pill">{{ $log->method }}</span>
                                            <span class="log-url-text">{{ $log->url }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-white fs-12">{{ $log->ip_address ?: '-' }}</div>
                                        @if($log->status_code)
                                            <span class="fs-11 text-muted">HTTP {{ $log->status_code }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            class="btn btn-sm btn-soft-info btn-detail-log"
                                            data-log-id="{{ $log->id }}">
                                            <i class="ri-eye-line me-1"></i>Detail
                                        </button>
                                        <script type="application/json" id="log-json-{{ $log->id }}">@json($modalPayload)</script>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="ri-file-list-3-line fs-28 d-block mb-2 opacity-50"></i>
                                        Belum ada catatan aktivitas untuk filter yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div class="d-flex flex-wrap align-items-center justify-content-between p-3 border-top border-secondary border-opacity-25 gap-2">
                        <div class="text-muted fs-12">
                            Menampilkan {{ $logs->firstItem() }} &ndash; {{ $logs->lastItem() }} dari {{ number_format($logs->total(), 0, ',', '.') }} aktivitas
                        </div>
                        <div>
                            {{ $logs->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Aktivitas --}}
<div class="modal fade log-detail-modal" id="modalLogDetail" tabindex="-1" aria-labelledby="modalLogDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-white mb-0" id="modalLogDetailLabel">Detail Aktivitas</h5>
                    <small class="text-muted" id="detail-subtitle"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detail-modal-body">
                {{-- Diisi via JS --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script src="{{ asset('libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
    function escapeHtml(str) {
        if (str === null || str === undefined) return '-';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatFieldLabel(key) {
        return String(key)
            .replace(/_/g, ' ')
            .replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-detail-log');
        if (!btn) return;

        var id = btn.getAttribute('data-log-id');
        var scriptEl = document.getElementById('log-json-' + id);
        if (!scriptEl) return;

        var data;
        try {
            data = JSON.parse(scriptEl.textContent);
        } catch (err) {
            return;
        }

        document.getElementById('detail-subtitle').textContent = data.action + ' • ' + data.module + ' • ' + data.waktu;

        var html = '';
        html += '<div class="log-detail-box mb-3">';
        html += '  <div class="row g-2 fs-13">';
        html += '    <div class="col-md-6"><span class="text-muted d-block fs-11">Nama User</span><strong class="text-white">' + escapeHtml(data.user_name) + '</strong> <span class="badge bg-secondary ms-1">' + escapeHtml(data.user_role) + '</span></div>';
        html += '    <div class="col-md-6"><span class="text-muted d-block fs-11">Waktu</span><strong class="text-info">' + escapeHtml(data.waktu) + '</strong></div>';
        html += '    <div class="col-12 mt-2"><span class="text-muted d-block fs-11">Aktivitas</span><strong class="text-white">' + escapeHtml(data.description) + '</strong></div>';
        html += '    <div class="col-md-8 mt-2"><span class="text-muted d-block fs-11">URL / Endpoint</span><span class="log-method-pill">' + escapeHtml(data.method) + '</span><span class="log-url-text">' + escapeHtml(data.url) + '</span></div>';
        html += '    <div class="col-md-4 mt-2"><span class="text-muted d-block fs-11">IP & Status</span><span class="text-white">' + escapeHtml(data.ip_address) + '</span> <span class="text-muted">(HTTP ' + escapeHtml(data.status_code) + ')</span></div>';
        html += '    <div class="col-12 mt-2"><span class="text-muted d-block fs-11">Browser / Perangkat</span><span class="fs-12 text-muted">' + escapeHtml(data.user_agent) + '</span></div>';
        html += '  </div>';
        html += '</div>';

        var details = data.details || {};
        var hasExtra = false;

        // 1. Perubahan Sebelum -> Sesudah (Edit / Approval)
        if (details.changes && Object.keys(details.changes).length > 0) {
            hasExtra = true;
            html += '<div class="mb-3">';
            html += '  <h6 class="fw-bold text-warning mb-2"><i class="ri-git-commit-line me-1"></i>Perubahan Data (Sebelum &rarr; Sesudah)</h6>';
            html += '  <div class="table-responsive"><table class="table table-sm log-diff-table mb-0">';
            html += '    <thead><tr><th style="width:28%;">Field</th><th style="width:36%;">Sebelum</th><th style="width:36%;">Sesudah</th></tr></thead><tbody>';
            Object.keys(details.changes).forEach(function (field) {
                var item = details.changes[field];
                html += '<tr>';
                html += '  <td class="fw-semibold text-white">' + escapeHtml(formatFieldLabel(field)) + '</td>';
                html += '  <td><span class="diff-old">' + escapeHtml(item.old) + '</span></td>';
                html += '  <td><span class="diff-new">' + escapeHtml(item.new) + '</span></td>';
                html += '</tr>';
            });
            html += '    </tbody></table></div>';
            html += '</div>';
        }

        // 2. Data yang Dihapus
        if (details.deleted_data && Object.keys(details.deleted_data).length > 0) {
            hasExtra = true;
            html += '<div class="mb-3">';
            html += '  <h6 class="fw-bold text-danger mb-2"><i class="ri-delete-bin-line me-1"></i>Data yang Dihapus</h6>';
            html += '  <div class="table-responsive"><table class="table table-sm log-diff-table mb-0">';
            html += '    <thead><tr><th style="width:34%;">Field</th><th>Nilai</th></tr></thead><tbody>';
            Object.keys(details.deleted_data).forEach(function (field) {
                var val = details.deleted_data[field];
                if (val === null || val === '') return;
                html += '<tr><td class="fw-semibold text-white">' + escapeHtml(formatFieldLabel(field)) + '</td><td class="text-danger-emphasis">' + escapeHtml(val) + '</td></tr>';
            });
            html += '    </tbody></table></div>';
            html += '</div>';
        }

        // 3. Ringkasan Dokumen yang Dicetak
        if (details.document && Object.keys(details.document).length > 0) {
            hasExtra = true;
            html += '<div class="mb-3">';
            html += '  <h6 class="fw-bold text-info mb-2"><i class="ri-printer-line me-1"></i>Detail Dokumen</h6>';
            html += '  <div class="table-responsive"><table class="table table-sm log-diff-table mb-0">';
            html += '    <thead><tr><th style="width:34%;">Field</th><th>Nilai</th></tr></thead><tbody>';
            Object.keys(details.document).forEach(function (field) {
                html += '<tr><td class="fw-semibold text-white">' + escapeHtml(formatFieldLabel(field)) + '</td><td>' + escapeHtml(details.document[field]) + '</td></tr>';
            });
            html += '    </tbody></table></div>';
            html += '</div>';
        }

        // 4. Data Input / Payload yang Dikirim
        if (details.payload && Object.keys(details.payload).length > 0) {
            hasExtra = true;
            html += '<div class="mb-3">';
            html += '  <h6 class="fw-bold text-success mb-2"><i class="ri-file-edit-line me-1"></i>Data yang Dikirim</h6>';
            html += '  <div class="table-responsive"><table class="table table-sm log-diff-table mb-0">';
            html += '    <thead><tr><th style="width:34%;">Field</th><th>Nilai</th></tr></thead><tbody>';
            Object.keys(details.payload).forEach(function (field) {
                html += '<tr><td class="fw-semibold text-white">' + escapeHtml(formatFieldLabel(field)) + '</td><td>' + escapeHtml(details.payload[field]) + '</td></tr>';
            });
            html += '    </tbody></table></div>';
            html += '</div>';
        }

        // 5. Query Parameter (jika ada)
        if (details.query && Object.keys(details.query).length > 0) {
            hasExtra = true;
            html += '<div class="mb-2">';
            html += '  <h6 class="fw-bold text-secondary mb-2"><i class="ri-links-line me-1"></i>Parameter Tambahan</h6>';
            html += '  <div class="table-responsive"><table class="table table-sm log-diff-table mb-0">';
            html += '    <thead><tr><th style="width:34%;">Parameter</th><th>Nilai</th></tr></thead><tbody>';
            Object.keys(details.query).forEach(function (field) {
                html += '<tr><td class="fw-semibold text-white">' + escapeHtml(formatFieldLabel(field)) + '</td><td>' + escapeHtml(details.query[field]) + '</td></tr>';
            });
            html += '    </tbody></table></div>';
            html += '</div>';
        }

        if (!hasExtra) {
            html += '<div class="text-center text-muted py-3 fs-13"><i class="ri-information-line me-1"></i>Tidak ada rincian perubahan field tambahan untuk aktivitas ini.</div>';
        }

        document.getElementById('detail-modal-body').innerHTML = html;
        var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalLogDetail'));
        modal.show();
    });

    function confirmClearLog(formId, text) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Pembersihan Log',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F59E0B',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Bersihkan',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        } else if (confirm(text)) {
            document.getElementById(formId).submit();
        }
    }
</script>
@endsection
