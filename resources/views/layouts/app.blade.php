<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | PRMS</title>

    <!-- Favicon PRMS -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    <div class="app-wrapper">

        @include('components.sidebar')

        <button type="button"
            class="sidebar-overlay"
            id="sidebarOverlay"
            aria-label="Tutup menu">
        </button>

        <main class="main-content">

            @include('components.navbar')

            <section class="page-content">
                @yield('content')
            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const menuButton = document.getElementById('mobileMenuButton');
            const closeButton = document.getElementById('sidebarCloseButton');
            const overlay = document.getElementById('sidebarOverlay');

            function openSidebar() {
                sidebar.classList.add('sidebar-open');
                overlay.classList.add('overlay-active');
                document.body.classList.add('sidebar-visible');
            }

            function closeSidebar() {
                sidebar.classList.remove('sidebar-open');
                overlay.classList.remove('overlay-active');
                document.body.classList.remove('sidebar-visible');
            }

            menuButton.addEventListener('click', openSidebar);
            closeButton.addEventListener('click', closeSidebar);
            overlay.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
        });
    </script>

</body>

</html>