@extends('layout.template')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        @include('pages.developer.partials.nav')

        <div class="dev-card">
            <div class="dev-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="ri-route-line text-info fs-16"></i>
                    <h6 class="mb-0 text-white fw-semibold fs-14">Route List Inspector (Read-Only)</h6>
                    <span class="dev-pill dev-pill-info">{{ count($routes) }} Route</span>
                </div>
                <form method="GET" action="{{ route('developer.routes') }}" class="d-flex flex-wrap align-items-center gap-2">
                    <select name="method" class="form-select form-select-sm" style="width: 120px;" onchange="this.form.submit()">
                        @foreach(['ALL', 'GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $m)
                            <option value="{{ $m }}" {{ $methodFilter === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="search" class="form-control form-control-sm" style="width: 240px;"
                           value="{{ $search }}" placeholder="Cari URI, nama, controller, middleware...">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ri-search-line me-1"></i>Cari
                    </button>
                    @if($search !== '' || $methodFilter !== 'ALL')
                        <a href="{{ route('developer.routes') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table dev-table">
                    <thead>
                        <tr>
                            <th style="width: 110px;">Method</th>
                            <th>URI</th>
                            <th>Name</th>
                            <th>Action</th>
                            <th>Middleware</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routes as $r)
                        <tr>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($r['methods'] as $method)
                                        @php
                                            $mClass = match($method) {
                                                'GET' => 'dev-pill-info',
                                                'POST' => 'dev-pill-ok',
                                                'PUT', 'PATCH' => 'dev-pill-warn',
                                                'DELETE' => 'dev-pill-err',
                                                default => 'dev-pill-purple',
                                            };
                                        @endphp
                                        <span class="dev-pill {{ $mClass }} fs-10">{{ $method }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="dev-mono text-white fw-semibold">{{ $r['uri'] }}</td>
                            <td class="dev-mono fs-12 text-info">{{ $r['name'] }}</td>
                            <td class="dev-mono fs-12 text-muted text-break">{{ $r['action'] }}</td>
                            <td class="dev-mono fs-11 text-muted">{{ $r['middleware'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Tidak ada route yang sesuai filter.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
