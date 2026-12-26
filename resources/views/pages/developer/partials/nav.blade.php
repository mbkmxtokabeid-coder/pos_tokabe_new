<style>
    .dev-card {
        background-color: #161B22 !important;
        border: 1px solid #282E37 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25) !important;
        overflow: hidden;
    }
    .dev-card-header {
        background-color: #181E26 !important;
        border-bottom: 1px solid #232A35 !important;
        padding: 14px 18px !important;
    }
    .dev-card-body {
        padding: 18px !important;
    }
    .dev-tab-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        padding: 6px;
        background-color: #12161D;
        border: 1px solid #232A35;
        border-radius: 10px;
    }
    .dev-tab-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #94A3B8;
        text-decoration: none;
        transition: all 150ms ease;
    }
    .dev-tab-link:hover {
        color: #F8FAFC;
        background-color: rgba(255, 255, 255, 0.05);
    }
    .dev-tab-link.active {
        color: #FFFFFF;
        background-color: rgba(168, 85, 247, 0.2);
        border: 1px solid rgba(168, 85, 247, 0.45);
    }
    .dev-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
    }
    .dev-pill-ok {
        background: rgba(16, 185, 129, 0.14);
        color: #34D399;
        border: 1px solid rgba(16, 185, 129, 0.32);
    }
    .dev-pill-warn {
        background: rgba(245, 158, 11, 0.14);
        color: #FCD34D;
        border: 1px solid rgba(245, 158, 11, 0.32);
    }
    .dev-pill-err {
        background: rgba(239, 68, 68, 0.14);
        color: #F87171;
        border: 1px solid rgba(239, 68, 68, 0.32);
    }
    .dev-pill-info {
        background: rgba(56, 189, 248, 0.14);
        color: #38BDF8;
        border: 1px solid rgba(56, 189, 248, 0.32);
    }
    .dev-pill-purple {
        background: rgba(168, 85, 247, 0.14);
        color: #D8B4FE;
        border: 1px solid rgba(168, 85, 247, 0.35);
    }
    .dev-kv-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #21262D;
        font-size: 13px;
    }
    .dev-kv-row:last-child {
        border-bottom: none;
    }
    .dev-table {
        margin-bottom: 0 !important;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .dev-table thead th {
        background-color: #181E26 !important;
        color: #94A3B8 !important;
        border-bottom: 1px solid #282E37 !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 11px 14px !important;
        white-space: nowrap;
    }
    .dev-table tbody td {
        border-bottom: 1px solid #21262D !important;
        padding: 10px 14px !important;
        color: #CBD5E1 !important;
        font-size: 13px !important;
        vertical-align: middle;
    }
    .dev-table tbody tr:last-child td {
        border-bottom: none !important;
    }
    .dev-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h4 class="mb-0 text-white fw-bold">Developer Panel</h4>
            <span class="dev-pill dev-pill-purple"><i class="ri-code-s-slash-line"></i> Superadmin Teknis</span>
        </div>
        <p class="text-muted fs-13 mb-0 mt-1">Inspeksi sistem, manajemen cache, maintenance mode, log, database, route, dan impersonate.</p>
    </div>
</div>

<div class="dev-tab-nav">
    <a href="{{ route('developer.index') }}" class="dev-tab-link {{ request()->routeIs('developer.index') ? 'active' : '' }}">
        <i class="ri-dashboard-3-line fs-15"></i> Overview & Tools
    </a>
    <a href="{{ route('developer.logs') }}" class="dev-tab-link {{ request()->routeIs('developer.logs*') ? 'active' : '' }}">
        <i class="ri-file-warning-line fs-15"></i> Log Viewer
    </a>
    <a href="{{ route('developer.database') }}" class="dev-tab-link {{ request()->routeIs('developer.database') ? 'active' : '' }}">
        <i class="ri-database-2-line fs-15"></i> Database & Migrations
    </a>
    <a href="{{ route('developer.routes') }}" class="dev-tab-link {{ request()->routeIs('developer.routes') ? 'active' : '' }}">
        <i class="ri-route-line fs-15"></i> Route Inspector
    </a>
</div>

@if(session('dev_success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" style="background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.35); color: #6EE7B7; border-radius: 10px;">
        <div class="fw-semibold"><i class="ri-checkbox-circle-line me-1"></i> {{ session('dev_success') }}</div>
        @if(session('dev_output'))
            <pre class="mb-0 mt-2 p-2 rounded dev-mono fs-12" style="background: #0C0F14; color: #CBD5E1; max-height: 180px; overflow: auto;">{{ session('dev_output') }}</pre>
        @endif
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('dev_error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" style="background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.35); color: #FCA5A5; border-radius: 10px;">
        <i class="ri-error-warning-line me-1"></i> {{ session('dev_error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
@endif
