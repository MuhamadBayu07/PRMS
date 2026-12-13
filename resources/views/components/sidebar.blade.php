@php
$currentUser = Auth::user();

$operatorPermissions = $currentUser->isAdmin()
? collect()
: \App\Models\OperatorPermission::pluck('is_enabled', 'feature');

$canAccess = function ($feature) use ($currentUser, $operatorPermissions) {
return $currentUser->isAdmin()
|| (bool) $operatorPermissions->get($feature, false);
};
@endphp

<aside class="sidebar">

    <div class="sidebar-brand">
        <i class="bi bi-buildings"></i>
        <span>PRMS</span>

        <button type="button"
            class="sidebar-close"
            id="sidebarCloseButton"
            aria-label="Tutup menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-label">MENU UTAMA</div>

    <nav class="sidebar-menu">

        @if ($canAccess('dashboard'))
        <a href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>
        @endif

        @if ($canAccess('reports'))
        <a href="{{ route('reports.index') }}"
            class="sidebar-link {{ request()->routeIs('reports.index', 'reports.summary', 'reports.daily.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i>
            <span>Laporan Produksi</span>
        </a>
        @endif

        @if ($canAccess('history'))
        <a href="{{ route('reports.history') }}"
            class="sidebar-link {{ request()->routeIs('reports.history*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Laporan</span>
        </a>
        @endif

        @if ($currentUser->isAdmin())
        <a href="{{ route('reports.export') }}"
            class="sidebar-link {{ request()->routeIs('reports.export*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-excel"></i>
            <span>Export Excel</span>
        </a>
        @endif

    </nav>

    @if ($currentUser->isAdmin())

    <div class="sidebar-label">PREFERENSI</div>

    <nav class="sidebar-menu">

        <a href="{{ route('settings.index') }}"
            class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Pengaturan</span>
        </a>

    </nav>

    @endif

    <div class="sidebar-footer">
        <div class="sidebar-footer-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div>
            <strong>PRMS System</strong>
            <small>Internal Production</small>
        </div>
    </div>

</aside>