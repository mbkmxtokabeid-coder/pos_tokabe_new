@extends('layout.template')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @include('pages.developer.partials.nav')

        {{-- KPI Ringkas --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="dev-card h-100">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Runtime</div>
                        <div class="fs-18 fw-bold text-white mt-1 dev-mono">PHP {{ $health['php_version'] }}</div>
                        <div class="text-muted fs-12 mt-1">Laravel <span class="text-info dev-mono">{{ $health['laravel_version'] }}</span></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="dev-card h-100">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Environment</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="fs-18 fw-bold text-white text-uppercase">{{ $health['app_env'] }}</span>
                            <span class="dev-pill {{ $health['app_debug'] ? 'dev-pill-warn' : 'dev-pill-ok' }}">
                                DEBUG: {{ $health['app_debug'] ? 'ON' : 'OFF' }}
                            </span>
                        </div>
                        <div class="text-muted fs-12 mt-1">TZ: {{ $health['app_timezone'] }} &bull; Locale: {{ $health['app_locale'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="dev-card h-100">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Database</div>
                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="dev-pill {{ $health['db_connected'] ? 'dev-pill-ok' : 'dev-pill-err' }}">
                                <i class="{{ $health['db_connected'] ? 'ri-checkbox-circle-line' : 'ri-close-circle-line' }}"></i>
                                {{ $health['db_connected'] ? 'Connected' : 'Error' }}
                            </span>
                            <span class="text-white fw-semibold fs-13">{{ strtoupper($health['db_driver']) }}</span>
                        </div>
                        <div class="text-muted fs-12 mt-1 text-truncate" title="{{ $health['db_version'] }}">
                            DB: <span class="text-light dev-mono">{{ $health['db_name'] }}</span> ({{ $health['db_version'] }})
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="dev-card h-100">
                    <div class="dev-card-body">
                        <div class="text-muted fs-11 text-uppercase fw-semibold">Kapasitas Disk</div>
                        <div class="d-flex justify-content-between align-items-baseline mt-1">
                            <span class="fs-16 fw-bold text-white">{{ $health['disk_free'] }} bebas</span>
                            <span class="fs-12 text-muted">{{ $health['disk_used_pct'] }}% terpakai</span>
                        </div>
                        <div class="progress mt-2" style="height: 6px; background: #21262D;">
                            <div class="progress-bar {{ $health['disk_used_pct'] > 85 ? 'bg-danger' : ($health['disk_used_pct'] > 70 ? 'bg-warning' : 'bg-info') }}"
                                 style="width: {{ min(100, $health['disk_used_pct']) }}%;"></div>
                        </div>
                        <div class="text-muted fs-11 mt-1">Total kapasitas: {{ $health['disk_total'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            {{-- Maintenance Mode & Cache Tools --}}
            <div class="col-lg-6">
                <div class="dev-card mb-4">
                    <div class="dev-card-header d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-tools-line text-warning fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Maintenance Mode</h6>
                        </div>
                        <span class="dev-pill {{ $maintenance['is_down'] ? 'dev-pill-err' : 'dev-pill-ok' }}">
                            {{ $maintenance['is_down'] ? 'MAINTENANCE AKTIF' : 'ONLINE' }}
                        </span>
                    </div>
                    <div class="dev-card-body">
                        <p class="text-muted fs-13 mb-3">
                            Saat diaktifkan, aplikasi akan menghasilkan <strong>secret bypass URL</strong> otomatis dan langsung mengatur cookie bypass pada browser Anda agar Developer tidak ikut terkunci.
                        </p>

                        @if($maintenance['is_down'] && $maintenance['bypass_url'])
                            <div class="p-3 rounded mb-3" style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.3);">
                                <div class="fs-11 text-uppercase fw-semibold text-warning mb-1">Bypass URL Aktif (Simpan / Bagikan ke Tim Teknis)</div>
                                <div class="dev-mono fs-12 text-white text-break">{{ $maintenance['bypass_url'] }}</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('developer.maintenance.toggle') }}"
                              onsubmit="return confirm('{{ $maintenance['is_down'] ? 'Nonaktifkan Maintenance Mode agar aplikasi kembali online?' : 'Aktifkan Maintenance Mode? Pengguna biasa sementara tidak dapat mengakses aplikasi.' }}')">
                            @csrf
                            @if($maintenance['is_down'])
                                <button type="submit" class="btn btn-success fw-semibold">
                                    <i class="ri-play-circle-line me-1"></i> Nonaktifkan Maintenance (Online)
                                </button>
                            @else
                                <button type="submit" class="btn btn-warning text-dark fw-semibold">
                                    <i class="ri-pause-circle-line me-1"></i> Aktifkan Maintenance Mode
                                </button>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="dev-card">
                    <div class="dev-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-flashlight-line text-info fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Cache & Optimization Tools (Allowlist)</h6>
                        </div>
                        <form method="POST" action="{{ route('developer.artisan') }}" class="m-0"
                              onsubmit="return confirm('Jalankan semua perintah cache & optimasi secara berurutan?')">
                            @csrf
                            <input type="hidden" name="command" value="__run_all__">
                            <button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                                    style="background: linear-gradient(90deg, #6366F1 0%, #8B5CF6 100%); border: none; color: #FFFFFF; border-radius: 7px; padding: 5px 12px;">
                                <i class="ri-play-fill fs-14"></i>Jalankan Semua
                            </button>
                        </form>
                    </div>
                    <div class="dev-card-body">
                        <div class="row g-2">
                            @foreach($allowedCommands as $cmd => $label)
                                <div class="col-sm-6">
                                    <form method="POST" action="{{ route('developer.artisan') }}" class="m-0">
                                        @csrf
                                        <input type="hidden" name="command" value="{{ $cmd }}">
                                        <button type="submit" class="btn w-100 text-start d-flex align-items-center justify-content-between"
                                                style="background: #12161D; border: 1px solid #282E37; color: #E2E8F0; border-radius: 8px; padding: 9px 12px; font-size: 12.5px;">
                                            <span class="text-truncate">
                                                <i class="ri-terminal-line text-info me-1"></i>{{ $label }}
                                            </span>
                                            <code class="fs-11 text-muted ms-2">{{ $cmd }}</code>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- System Health Details --}}
            <div class="col-lg-6">
                <div class="dev-card mb-4">
                    <div class="dev-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-cpu-line text-primary fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Drivers & PHP Limits (Aman / Tanpa Secret)</h6>
                        </div>
                    </div>
                    <div class="dev-card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="dev-kv-row"><span class="text-muted">Cache Driver</span><span class="dev-mono text-white">{{ $health['cache_driver'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Session Driver</span><span class="dev-mono text-white">{{ $health['session_driver'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Queue Driver</span><span class="dev-mono text-white">{{ $health['queue_driver'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Mail Driver</span><span class="dev-mono text-white">{{ $health['mail_driver'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Log Channel</span><span class="dev-mono text-white">{{ $health['log_channel'] }}</span></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="dev-kv-row"><span class="text-muted">Memory Limit</span><span class="dev-mono text-info">{{ $health['memory_limit'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Upload Max</span><span class="dev-mono text-info">{{ $health['upload_max'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Post Max Size</span><span class="dev-mono text-info">{{ $health['post_max'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Max Exec Time</span><span class="dev-mono text-info">{{ $health['max_exec_time'] }}</span></div>
                                <div class="dev-kv-row"><span class="text-muted">Log Files</span><span class="dev-mono text-white">{{ count($logFiles) }} file</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dev-card">
                    <div class="dev-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <i class="ri-shield-check-line text-success fs-16"></i>
                            <h6 class="mb-0 text-white fw-semibold fs-14">Permissions & PHP Extensions</h6>
                        </div>
                    </div>
                    <div class="dev-card-body">
                        <div class="mb-3">
                            <div class="fs-11 text-uppercase text-muted fw-semibold mb-2">Directory Permissions</div>
                            @foreach($health['permissions'] as $perm)
                                <div class="dev-kv-row">
                                    <span class="dev-mono text-white">{{ $perm['label'] }}</span>
                                    <div class="d-flex gap-1">
                                        <span class="dev-pill {{ $perm['readable'] ? 'dev-pill-ok' : 'dev-pill-err' }}">
                                            {{ $perm['readable'] ? 'Readable' : 'Unreadable' }}
                                        </span>
                                        <span class="dev-pill {{ $perm['writable'] ? 'dev-pill-ok' : 'dev-pill-err' }}">
                                            {{ $perm['writable'] ? 'Writable' : 'Not Writable' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div>
                            <div class="fs-11 text-uppercase text-muted fw-semibold mb-2">Ekstensi PHP Penting</div>
                            <div class="d-flex flex-wrap gap-1.5">
                                @foreach($health['extensions'] as $ext)
                                    <span class="dev-pill {{ $ext['loaded'] ? 'dev-pill-ok' : 'dev-pill-err' }}">
                                        <i class="{{ $ext['loaded'] ? 'ri-check-line' : 'ri-close-line' }}"></i>
                                        {{ $ext['name'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Impersonate User Table --}}
        <div class="dev-card mb-4">
            <div class="dev-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-spy-line fs-17" style="color: #C084FC;"></i>
                    <h6 class="mb-0 text-white fw-semibold fs-14">Impersonate User (Login Sebagai User Lain)</h6>
                </div>
                <span class="text-muted fs-12">Mendukung akun Aktif maupun Non Aktif untuk debugging UI & hak akses</span>
            </div>
            <div class="table-responsive">
                <table class="table dev-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td class="fw-semibold text-white">
                                {{ $u->nama }}
                                @if($u->id === Auth::id())
                                    <span class="dev-pill dev-pill-purple ms-1">Anda</span>
                                @endif
                            </td>
                            <td class="dev-mono fs-12">{{ $u->email }}</td>
                            <td class="text-center">
                                <span class="dev-pill {{ $u->isDeveloper() ? 'dev-pill-purple' : ($u->role === 'Pemilik' ? 'dev-pill-info' : 'dev-pill-warn') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="dev-pill {{ $u->status === 'Aktif' ? 'dev-pill-ok' : 'dev-pill-err' }}">
                                    {{ $u->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if($u->id !== Auth::id())
                                    <form method="POST" action="{{ route('developer.impersonate.start', $u->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm fw-semibold"
                                                style="background: rgba(168,85,247,0.16); color: #D8B4FE; border: 1px solid rgba(168,85,247,0.4); border-radius: 7px;">
                                            <i class="ri-spy-line me-1"></i>Login Sebagai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted fs-12">Sesi saat ini</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
