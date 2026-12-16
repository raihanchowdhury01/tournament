<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RFF Tournament')</title>

    <meta name="description" content="@yield('description', 'Join RFF Tournament.')">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b0e17">

    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Your Custom CSS (Always after Bootstrap) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/leaderboard.css') }}?v={{ filemtime(public_path('css/leaderboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/paginate.css') }}?v={{ filemtime(public_path('css/paginate.css')) }}">
    @livewireStyles
</head>

<body>

    <!-- ================= HEADER ================= -->
    <header class="site-header">

        <div class="px-5 navbar">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="logo" aria-label="RFF Tournament Home">

                <span class="logo-icon">R</span>

                <span class="logo-text">
                    RFF<span class="logo-highlight">TOURNAMENT</span>
                </span>

            </a>

            <!-- Mobile Menu Button -->
            <button class="menu-toggle" id="menuToggle" type="button" aria-label="Open navigation menu"
                aria-controls="navMenu" aria-expanded="false">

                <i class="bi bi-list" id="menuIcon" aria-hidden="true"></i>

            </button>

            <!-- Navigation -->
            <nav class="nav-menu" id="navMenu" aria-label="Main navigation">

                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                    <i class="bi bi-house-door" aria-hidden="true"></i>
                    Home
                </a>

                <a href="{{ route('tournament.page') }}" class="{{ request()->is('tournament*') ? 'active' : '' }}">
                    <i class="bi bi-trophy" aria-hidden="true"></i>
                    Tournament
                </a>

                <a href="{{ route('organizer.page') }}" class="{{ request()->is('organizer*') ? 'active' : '' }}">
                    <i class="bi bi-award-fill"  aria-hidden="true"></i>
                    Organizer
                </a>
                <a href="{{ route('subscription.page') }}" class="{{ request()->is('plan*') ? 'active' : '' }}">
                    <i class="bi bi-trophy" aria-hidden="true"></i>
                    plan
                </a>

                <a href="{{ route('leaderboard.index') }}" class="{{ request()->is('leaderboard*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart" aria-hidden="true"></i>
                    Leaderboard
                </a>

                <a href="{{ route('about.page') }}" class="{{ request()->is('about') ? 'active' : '' }}">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    About
                </a>

                <!-- Authentication -->
                <div class="nav-auth">

                    @auth

                        <a href="{{ url('/dashboard') }}" class="btn btn-outline">
                            <i class="bi bi-person-circle"></i>
                            Dashboard
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline">
                                Login
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Register
                            </a>
                        @endif

                    @endauth

                </div>

            </nav>

        </div>

    </header>


    <!-- ================= MAIN CONTENT ================= -->
    <main id="main-content" class="">

        @yield('content')

    </main>


    <!-- ================= FOOTER ================= -->
    <footer class="site-footer">

        <div class="container footer-content">

            <!-- Brand -->
            <div class="footer-brand">

                <a href="{{ url('/') }}" class="logo">

                    <span class="logo-icon">R</span>

                    <span class="logo-text">
                        RFF<span class="logo-highlight">TOURNAMENT</span>
                    </span>

                </a>

                <p>
                    Compete, improve your skills and rise to the top.
                    Join our gaming community and become a champion.
                </p>

                <div class="social-links">

                    <a href="#" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>

                    <a href="#" aria-label="Discord">
                        <i class="bi bi-discord"></i>
                    </a>

                </div>

            </div>


            <!-- Quick Links -->
            <div class="footer-links">

                <h3>Quick Links</h3>

                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/tournaments') }}">Tournaments</a>
                <a href="{{ url('/leaderboard') }}">Leaderboard</a>
                <a href="{{ url('/about') }}">About Us</a>

            </div>


            <!-- Support -->
            <div class="footer-links">

                <h3>Support</h3>

                <a href="{{ url('/contact') }}">Contact Us</a>
                <a href="{{ url('/faq') }}">FAQ</a>
                <a href="{{ url('/terms') }}">Terms & Conditions</a>
                <a href="{{ url('/privacy') }}">Privacy Policy</a>

            </div>

        </div>


        <!-- Footer Bottom -->
        <div class="footer-bottom">

            <div class="container footer-bottom-content">

                <p>
                    &copy; {{ date('Y') }} RFF Tournament.
                    All rights reserved.
                </p>

                <p class="disclaimer">
                    Independent community platform.
                    Not affiliated with or endorsed by Garena.
                </p>

            </div>

        </div>

    </footer>


    <!-- ================= MOBILE NAVIGATION ================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const menuToggle = document.getElementById('menuToggle');
            const navMenu = document.getElementById('navMenu');
            const menuIcon = document.getElementById('menuIcon');

            if (!menuToggle || !navMenu || !menuIcon) {
                return;
            }

            const desktopScreen = window.matchMedia('(min-width: 900px)');

            // Open / Close Menu
            function setMenuState(isOpen) {

                navMenu.classList.toggle('show', isOpen);

                menuToggle.setAttribute('aria-expanded', String(isOpen));

                menuToggle.setAttribute(
                    'aria-label',
                    isOpen ? 'Close navigation menu' : 'Open navigation menu'
                );

                menuIcon.className = isOpen ?
                    'bi bi-x-lg' :
                    'bi bi-list';
            }

            // Toggle Button
            menuToggle.addEventListener('click', function() {

                const isOpen = navMenu.classList.contains('show');

                setMenuState(!isOpen);

            });

            // Close after navigation
            navMenu.querySelectorAll('a').forEach(function(link) {

                link.addEventListener('click', function() {
                    setMenuState(false);
                });

            });

            // Close when clicking outside
            document.addEventListener('click', function(event) {

                if (
                    navMenu.classList.contains('show') &&
                    !navMenu.contains(event.target) &&
                    !menuToggle.contains(event.target)
                ) {
                    setMenuState(false);
                }

            });

            // Close with Escape key
            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    setMenuState(false);

                    menuToggle.focus();

                }

            });

            // Reset menu on desktop
            desktopScreen.addEventListener('change', function(event) {

                if (event.matches) {
                    setMenuState(false);
                }

            });

        });
    </script>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @livewireScripts
    
</body>

</html>
