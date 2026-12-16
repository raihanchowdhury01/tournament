<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Tournament Admin</title>

    {{-- NOTIFICATION TAG LIS --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0e17">
    {{-- NOTIFICATION TAG LIS --}}

    {{-- favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" type="image/x-icon">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Your Custom CSS (Always after Bootstrap) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/paginate.css') }}?v={{ filemtime(public_path('css/paginate.css')) }}">
</head>

<body>

    <div class="admin-layout">

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">

            <a href="{{ route('owner.dashboard') }}" class="admin-logo">
                BDFF <span>ADMIN</span>
            </a>

            <p class="sidebar-label">Main Menu</p>

            <nav class="sidebar-nav">
                <a href="{{ route('owner.world') }}" class="btn btn-black">My World</a>
                <a href="{{ route('owner.dashboard.page') }}" class="btn btn-primary">Admin Observation Dashboard</a>
                <a href="{{ route('owner.tournament.page') }}" class="btn btn-secondary">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Tournament Registrations</span>
                </a>
                <a href="{{ route('admin.tournament.checkin.history') }}" class="btn btn-warning">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Tournament Check In</span>
                </a>

                <a href="{{ route('leaderboard.page') }}" class="btn btn-warning">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Leaderboard</span>
                </a>

                <a href="{{ url('/admin/tournaments') }}"
                    class="sidebar-link {{ request()->is('admin/tournaments') ? 'active' : '' }}">
                    <span class="nav-icon">🏆</span>
                    <span>Tournaments</span>
                </a>

                <a href="{{ route('owner.create.page') }}">
                    <span class="nav-icon">➕</span>
                    <span>Create Tournament</span>
                </a>


                <a href="{{ route('subscription-plans.create') }}">
                    <span class="nav-icon">➕</span>
                    <span>Create Subscription</span>
                </a>

                {{-- @foreach ($tournaments as $tournament)
                    <a href="{{ route('admin.tournaments.matches.index', $tournament->id) }}"
                        class="btn btn-sm btn-primary">
                        <i class="bi bi-controller"></i>
                        Manage Matches
                    </a>
                @endforeach --}}

            </nav>

            <p class="sidebar-label">Website</p>

            <nav class="sidebar-nav">
                <a href="{{ url('/') }}" target="_blank" class="sidebar-link">
                    <span class="nav-icon">🌐</span>
                    <span>Visit Website</span>
                </a>
            </nav>

        </aside>

        <!-- Mobile Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main -->
        <div class="admin-main">

            <!-- Topbar -->
            <header class="admin-topbar">

                <div class="topbar-left">

                    <button type="button" class="menu-toggle" id="adminMenuToggle" aria-label="Toggle admin menu"
                        aria-expanded="false">
                        ☰
                    </button>

                    <h2 class="topbar-title">
                        @yield('page-heading', 'Admin Panel')
                    </h2>

                </div>


                <div class="admin-user">

                    <div class="admin-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>

                    <div class="admin-info">
                        <span class="user-name">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </span>

                        <span class="user-role">Administrator</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <span>Log Out</span>
                        </button>
                    </form>

                </div>


            </header>

            <!-- Page Content -->
            <main class="admin-content">

                @if (session('success'))
                    <div class="admin-alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="admin-alert error">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

            <!-- Footer -->
            <footer class="admin-footer">
                &copy; {{ date('Y') }} BDFF Tournament.
                All rights reserved.
            </footer>

        </div>

    </div>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const menuToggle = document.getElementById('adminMenuToggle');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            const isOpen = sidebar.classList.toggle('show');

            overlay.classList.toggle('show', isOpen);
            menuToggle.setAttribute('aria-expanded', isOpen);
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', closeSidebar);
    </script>
    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
