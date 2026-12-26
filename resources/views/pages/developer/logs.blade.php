@extends('layout.template')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @include('pages.developer.partials.nav')

        <div class="dev-card mb-4">
            <div class="dev-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-file-warning-line text-warning fs-16"></i>
                    <h6 class="mb-0 text-white fw-semibold fs-14">Log Viewer (<code class="text-info">storage/logs/*.log</code>)</h6>
                </div>
                @if($fileMeta)
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="text-muted fs-12">Ukuran: <strong class="text-white">{{ $fileMeta['size_human'] }}</strong> &bull; Update: {{ $fileMeta['modified'] }}</span>
                        <a href="{{ route('developer.logs.download', ['file' => $fileMeta['name']]) }}" class="btn btn-sm btn-outline-info">
                            <i class="ri-download-line me-1"></i>Download
                        </a>
                        <form method="POST" action="{{ route('developer.logs.clear') }}" class="d-inline" onsubmit="return confirm('Kosongkan isi file log {{ $fileMeta['name'] }}?')">
                            @csrf
                            <input type="hidden" name="file" value="{{ $fileMeta['name'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                <i class="ri-eraser-line me-1"></i>Kosongkan
                            </button>
                        </form>
                        <form method="POST" action="{{ route('developer.logs.delete') }}" class="d-inline" onsubmit="return confirm('Hapus permanen file log {{ $fileMeta['name'] }}?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="file" value="{{ $fileMeta['name'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="ri-delete-bin-line me-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="dev-card-body border-bottom border-secondary border-opacity-25">
                <form method="GET" action="{{ route('developer.logs') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fs-11 text-uppercase text-muted mb-1">File Log</label>
                        <select name="file" class="form-select form-select-sm" onchange="this.form.submit()">
                            @forelse($logFiles as $lf)
                                <option value="{{ $lf['name'] }}" {{ $selectedFile === $lf['name'] ? 'selected' : '' }}>
                                    {{ $lf['name'] }} ({{ $lf['size_human'] }})
                                </option>
                            @empty
                                <option value="">Tidak ada file log</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-11 text-uppercase text-muted mb-1">Level</label>
                        <select name="level" class="form-select form-select-sm">
                            @foreach(['ALL','EMERGENCY','ALERT','CRITICAL','ERROR','WARNING','NOTICE','INFO','DEBUG'] as $lvl)
                                <option value="{{ $lvl }}" {{ $levelFilter === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fs-11 text-uppercase text-muted mb-1">Cari Kata Kunci</label>
                        <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="Exception, SQL, controller...">
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="ri-search-line me-1"></i>Filter
                        </button>
                        <a href="{{ route('developer.logs', ['file' => $selectedFile]) }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </form>

                @if($truncated)
                    <div class="mt-2 fs-12 text-warning">
                        <i class="ri-information-line me-1"></i>File berukuran besar; menampilkan bagian 512 KB terbaru (maks. 300 entri terakhir). Gunakan tombol Download untuk log penuh.
                    </div>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table dev-table">
                    <thead>
                        <tr>
                            <th style="width: 155px;">Timestamp</th>
                            <th style="width: 100px;">Level</th>
                            <th>Pesan & Stack Trace</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $idx => $entry)
                            @php
                                $lvl = $entry['level'];
                                $pillClass = match($lvl) {
                                    'EMERGENCY', 'ALERT', 'CRITICAL', 'ERROR' => 'dev-pill-err',
                                    'WARNING', 'NOTICE' => 'dev-pill-warn',
                                    'DEBUG' => 'dev-pill-purple',
                                    default => 'dev-pill-info',
                                };
                            @endphp
                            <tr>
                                <td class="dev-mono fs-12 text-muted align-top">{{ $entry['timestamp'] }}</td>
                                <td class="align-top"><span class="dev-pill {{ $pillClass }}">{{ $lvl }}</span></td>
                                <td class="align-top">
                                    <div class="text-white dev-mono fs-12 text-break">{{ $entry['message'] }}</div>
                                    @if(!empty($entry['stack']))
                                        <details class="mt-2">
                                            <summary class="text-info fs-12" style="cursor: pointer;">Lihat Stack Trace</summary>
                                            <pre class="mt-2 mb-0 p-2 rounded dev-mono fs-11" style="background: #0C0F14; color: #94A3B8; max-height: 260px; overflow: auto; white-space: pre-wrap;">{{ $entry['stack'] }}</pre>
                                        </details>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">
                                    Tidak ada entri log yang sesuai filter atau file log masih kosong.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
