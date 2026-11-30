<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | SAKUIN</title>

    <link rel="stylesheet"
          href="{{ asset('css/sakuin.css') }}">
</head>

<body>

    <div class="app-layout">

        <aside class="sidebar" id="sidebar">

            <a href="{{ route('dashboard') }}" class="brand">
                sakuin<span>.</span>
            </a>

            <p class="brand-description">
                Atur uangmu, capai tujuanmu.
            </p>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="navigation">

                <a href="{{ route('dashboard') }}"
                   class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">⌂</span>
                    Dashboard
                </a>


                <a href="{{ route('transactions.index') }}"
                class="nav-item {{
                    request()->routeIs('transactions.index')
                    && !in_array(request('type'), ['income', 'expense'], true)
                        ? 'active' : ''
                }}">

                <span class="nav-icon">⇄</span>
                Transaksi
                </a>

                <a href="{{ route('transactions.index', ['type' => 'income']) }}"
                class="nav-item {{
                    request()->routeIs('transactions.index')
                    && request('type') === 'income'
                        ? 'active' : ''
                }}">

                <span class="nav-icon">↙</span>
                Pemasukan
                </a>

                <a href="{{ route('transactions.index', ['type' => 'expense']) }}"
                class="nav-item {{
                    request()->routeIs('transactions.index')
                    && request('type') === 'expense'
                        ? 'active' : ''
                }}">

                <span class="nav-icon">↗</span>
                Pengeluaran
                </a>


                <div class="menu-label">
                    PERENCANAAN
                </div>

                <span class="nav-item unavailable">
                    <span class="nav-icon">◎</span>
                    Target Tabungan
                </span>

                <span class="nav-item unavailable">
                    <span class="nav-icon">▤</span>
                    Anggaran
                </span>

                <span class="nav-item unavailable">
                    <span class="nav-icon">▥</span>
                    Laporan Keuangan
                </span>

            </nav>

            <div class="sidebar-footer">
                <strong>SAKUIN</strong>
                <p>Personal Finance Management</p>
                <small>Versi 1.0</small>
            </div>

        </aside>

        <div class="sidebar-overlay"
             id="sidebarOverlay"></div>

        <div class="main-wrapper">

            <header class="topbar">

                <div class="topbar-left">

                    <button type="button"
                            class="menu-toggle"
                            id="menuToggle"
                            aria-label="Buka menu"
                            aria-expanded="false"
                            aria-controls="sidebar">
                        ☰
                    </button>

                    <div class="topbar-title">
                        @yield('title', 'Dashboard')
                    </div>

                </div>

                <div class="profile">
                    <div class="profile-avatar">S</div>

                    <div class="profile-info">
                        <strong>SAKUIN</strong>
                        <small>Dompet pribadi</small>
                    </div>
                </div>

            </header>

            <main class="main-content">
                @yield('content')
            </main>

            <footer class="main-footer">
                SAKUIN &copy; {{ date('Y') }}
                — Atur uangmu, capai tujuanmu.
            </footer>

        </div>

    </div>

    <script>
        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('show', isOpen);
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
