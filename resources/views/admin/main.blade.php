<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Tournament Admin</title>

    {{-- NOTIFICATION TAG LIS --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0e17">
    <meta name="vapid-public-key" content="{{ config('services.rff_push.public_key') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    {{-- NOTIFICATION TAG LIS --}}

    {{-- favicon --}}
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" type="image/x-icon">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Your Custom CSS (Always after Bootstrap) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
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
                <a href="{{ route('owner.dashboard.page') }}" class="btn btn-primary">Admin Observation Dashboard</a>
                <a href="{{ route('owner.tournament.page') }}" class="btn btn-secondary">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Tournament Registrations</span>
                </a>
                <a href="{{ route('admin.tournament.checkin.history') }}" class="btn btn-warning">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Tournament Check In</span>
                </a>

                <a href="{{ url('/admin/tournaments') }}"
                    class="sidebar-link {{ request()->is('admin/tournaments') ? 'active' : '' }}">
                    <span class="nav-icon">🏆</span>
                    <span>Tournaments</span>
                </a>

                <a href="{{ route('admin.create.page') }}">
                    <span class="nav-icon">➕</span>
                    <span>Create Tournament</span>
                </a>


                <a href="{{ route('subscription-plans.create') }}">
                    <span class="nav-icon">➕</span>
                    <span>Create Subscription</span>
                </a>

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
                <div class="kingdom-title">
                    <div class="kingdom-crown">
                        <i class="bi bi-gem"></i>
                    </div>

                    <div class="kingdom-text">
                        <span class="kingdom-subtitle">WELCOME TO YOUR ROYAL EMPIRE</span>
                        <h1>You are the King of this Kingdom.</h1>
                        <p>Rule your empire. Build your legacy.</p>
                    </div>
                </div>

                <div class="kingdom-hero">
                    <div class="kingdom-glow"></div>

                    <!-- Animated Stars -->
                    <div class="royal-stars">
                        <span>✦</span>
                        <span>✧</span>
                        <span>✦</span>
                        <span>✧</span>
                        <span>✦</span>
                        <span>✧</span>
                    </div>

                    <div class="kingdom-content">

                        <div class="crown-wrapper">
                            <div class="crown-circle">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <div class="crown-rays"></div>
                        </div>

                        <p class="royal-subtitle">
                            <span></span>
                            THE ROYAL EXPERIENCE
                            <span></span>
                        </p>

                        <h1 class="kingdom-title">
                            Welcome To Your
                            <span>Kingdom</span>
                        </h1>

                        <div class="royal-divider">
                            <i class="bi bi-gem"></i>
                        </div>

                        <p class="kingdom-description">
                            Rule Your Empire. Lead Your Warriors.
                            Build Your Legacy.
                        </p>

                        <div class="royal-badge">
                            <i class="bi bi-shield-fill-check"></i>
                            THE KING IS IN CONTROL
                        </div>

                    </div>

                    <div class="kingdom-bottom-line"></div>
                </div>


                <div class="container-fluid kingdom-stats-section">

                    <div class="kingdom-stats-heading">
                        <div>
                            <h4>👑 Kingdom Overview</h4>
                            <p>Your Empire At A Glance</p>
                        </div>
                        <span class="royal-live">
                            <i class="bi bi-circle-fill"></i> LIVE STATS
                        </span>
                    </div>

                    <div class="row g-3">

                        {{-- Total Tournaments --}}
                        <div class="col-6 col-lg-3">
                            <div class="royal-stat-card">
                                <div class="royal-stat-icon">
                                    <i class="bi bi-trophy-fill"></i>
                                </div>
                                <h3>{{ number_format($totalTournaments) }}</h3>
                                <p>Total Tournaments</p>
                                <small>Your Royal Events</small>
                            </div>
                        </div>

                        {{-- Total Players --}}
                        <div class="col-6 col-lg-3">
                            <div class="royal-stat-card">
                                <div class="royal-stat-icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <h3>{{ number_format($totalPlayers) }}</h3>
                                <p>Total Players</p>
                                <small>Your Royal Warriors</small>
                            </div>
                        </div>

                        {{-- Total Prize Pool --}}
                        <div class="col-6 col-lg-3">
                            <div class="royal-stat-card">
                                <div class="royal-stat-icon">
                                    <i class="bi bi-wallet2"></i>
                                </div>
                                <h3>৳{{ number_format($totalPrizePool, 2) }}</h3>
                                <p>Total Prize Pool</p>
                                <small>Tournament Rewards</small>
                            </div>
                        </div>

                        {{-- Total Earnings --}}
                        <div class="col-6 col-lg-3">
                            <div class="royal-stat-card">
                                <div class="royal-stat-icon">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <h3>৳{{ number_format($totalEarnings, 2) }}</h3>
                                <p>Total Earnings</p>
                                <small>Platform Commission</small>
                            </div>
                        </div>

                    </div>
                </div>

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
