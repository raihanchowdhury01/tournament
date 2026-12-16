
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <x-application-logo class="d-block" style="height: 36px; width: auto;" />
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Content -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Left Navigation -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold text-primary' : '' }}"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

            </ul>

            <!-- Right Navigation -->
            <ul class="navbar-nav ms-auto">

                <!-- User Dropdown -->
                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                       href="#"
                       id="userDropdown"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">

                        <i class="bi bi-person-circle fs-5"></i>

                        <span>{{ Auth::user()->name }}</span>

                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
                        aria-labelledby="userDropdown">

                        <!-- User Information -->
                        <li class="px-3 py-2">
                            <div class="fw-semibold text-dark">
                                {{ Auth::user()->name }}
                            </div>

                            <small class="text-muted">
                                {{ Auth::user()->email }}
                            </small>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Profile -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('profile.edit') }}">

                                <i class="bi bi-person me-2"></i>
                                Profile

                            </a>
                        </li>

                        <!-- Logout -->
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Log Out
                                </button>

                            </form>
                        </li>

                    </ul>

                </li>

            </ul>

        </div>

    </div>
</nav>
