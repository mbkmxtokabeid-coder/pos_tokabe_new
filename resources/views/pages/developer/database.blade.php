@extends('layout.template')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @include('pages.developer.partials.nav')

        @if($dbError)
            <div class="alert alert-danger mb-4">{{ $dbError }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="dev-card">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Database</div>
                        <div class="fs-16 fw-bold text-white dev-mono mt-1">{{ $dbName ?: '-' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="dev-card">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Total Tabel</div>
                        <div class="fs-18 fw-bold text-info mt-1">{{ count($tables) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="dev-card">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Estimasi Baris / Ukuran</div>
                        <div class="fs-15 fw-bold text-white mt-1">{{ number_format($totalRows, 0, ',', '.') }} rows &bull; {{ $totalSizeHuman }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="dev-card">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Status Migrasi</div>
                        <div class="mt-1 d-flex gap-2">
                            <span class="dev-pill dev-pill-ok">Ran: {{ $ranCount }}</span>
                            <span class="dev-pill {{ $pendingCount > 0 ? 'dev-pill-warn' : 'dev-pill-info' }}">Pending: {{ $pendingCount }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Daftar Tabel --}}
            <div class="col-lg-7">
                <div class="dev-card">
                    <div class="dev-card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-table-line text-info fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Daftar Tabel (Read-Only)</h6>
                        </div>
                        <input type="text" id="filterDbTable" class="form-control form-control-sm" style="width: 200px;" placeholder="Cari nama tabel...">
                    </div>
                    <div class="table-responsive" style="max-height: 540px; overflow: auto;">
                        <table class="table dev-table" id="devDbTable">
                            <thead>
                                <tr>
                                    <th>Nama Tabel</th>
                                    <th>Engine</th>
                                    <th class="text-end">Est. Baris</th>
                                    <th class="text-end">Data</th>
                                    <th class="text-end">Index</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tables as $t)
                                <tr class="db-table-row" data-name="{{ strtolower($t['name']) }}">
                                    <td class="dev-mono text-white fw-semibold">{{ $t['name'] }}</td>
                                    <td class="fs-12 text-muted">{{ $t['engine'] }}</td>
                                    <td class="text-end dev-mono">{{ number_format($t['rows'], 0, ',', '.') }}</td>
                                    <td class="text-end dev-mono fs-12 text-muted">{{ $t['data_size'] }}</td>
                                    <td class="text-end dev-mono fs-12 text-muted">{{ $t['index_size'] }}</td>
                                    <td class="text-end dev-mono text-info fw-semibold">{{ $t['total_size'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada tabel ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Status Migrasi --}}
            <div class="col-lg-5">
                <div class="dev-card">
                    <div class="dev-card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-git-commit-line text-warning fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Migration Inspector</h6>
                        </div>
                        <span class="text-muted fs-12">{{ count($migrationFiles) }} file</span>
                    </div>
                    <div class="table-responsive" style="max-height: 540px; overflow: auto;">
                        <table class="table dev-table">
                            <thead>
                                <tr>
                                    <th>Nama Migrasi</th>
                                    <th class="text-center" style="width: 90px;">Status</th>
                                    <th class="text-center" style="width: 65px;">Batch</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($migrationFiles as $m)
                                <tr>
                                    <td class="dev-mono fs-12 text-break">{{ $m['name'] }}</td>
                                    <td class="text-center">
                                        <span class="dev-pill {{ $m['status'] === 'Ran' ? 'dev-pill-ok' : 'dev-pill-warn' }}">
                                            {{ $m['status'] }}
                                        </span>
                                    </td>
                                    <td class="text-center dev-mono fs-12 text-muted">{{ $m['batch'] ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tidak ada file migrasi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('plugins')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('filterDbTable');
        if (!input) return;
        input.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('#devDbTable tr.db-table-row').forEach(function (row) {
                row.style.display = (q === '' || (row.dataset.name || '').includes(q)) ? '' : 'none';
            });
        });
    });
</script>
@endsection
