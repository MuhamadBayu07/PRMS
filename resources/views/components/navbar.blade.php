<header class="topbar">

    <div class="topbar-heading-group">

        <button type="button"
            class="mobile-menu-toggle"
            id="mobileMenuButton"
            aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h5>@yield('page-heading', 'Dashboard')</h5>
            <p>Production Report Management System</p>
        </div>

    </div>

    <div class="topbar-user">

        <div class="user-avatar">
            <i class="bi bi-person"></i>
        </div>

        <div class="user-info">
            <strong>{{ Auth::user()->name }}</strong>
            <small>{{ ucfirst(Auth::user()->role) }}</small>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="logout-button"
                title="Keluar">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>

    </div>

</header>