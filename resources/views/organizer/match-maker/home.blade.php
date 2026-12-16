@extends('user.master')

@section('title', 'Organizer Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

    <div class="container-fluid bg-black text-white py-3 py-md-4">

        {{-- Welcome Banner --}}
        <div class="card border border-secondary bg-dark rounded-4 mb-4 overflow-hidden">
            <div class="card-body p-3 p-md-4">
                <div class="row align-items-center g-3">

                    <div class="col-12 col-lg-8">
                        <span class="badge bg-primary bg-opacity-25 text-info mb-3">
                            <i class="bi bi-shield-check me-1"></i>
                            ORGANIZER CONTROL CENTER
                        </span>

                        <h3 class="fw-bold mb-2">
                            Welcome back, {{ $user->name ?? 'Organizer' }} 👋
                        </h3>

                        <p class="text-secondary mb-0 small">
                            Manage your tournaments, players, teams, payments and match results.
                        </p>
                    </div>

                    <div class="col-12 col-lg-4">
                        <div class="d-grid gap-2 d-sm-flex justify-content-lg-end">

                            <a href="{{ route('admin.create.page') }}" class="btn btn-primary fw-semibold">
                                <i class="bi bi-plus-circle me-1"></i>
                                Create Tournament
                            </a>

                            <a href="{{ route('tournament.index') }}" class="btn btn-outline-light">
                                <i class="bi bi-key-fill me-1"></i>
                                Rooms
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- Dashboard Statistics --}}
        <div class="container mb-3">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-speedometer2 text-primary me-2"></i>
                Dashboard Overview
            </h5>

            <p class="text-secondary small mb-0">
                Your tournament performance at a glance.
            </p>
        </div>

        <div class="row g-2 g-md-3 mb-4">

            {{-- Tournaments --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-trophy-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Tournaments</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1">
                            {{ $stats['tournaments'] ?? 0 }}
                        </h4>

                        <small class="text-secondary">Created by you</small>
                    </div>
                </div>
            </div>

            {{-- Registrations --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-info bg-opacity-25 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-clipboard-check-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Registrations</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1">
                            {{ $stats['registrations'] ?? 0 }}
                        </h4>

                        <small class="text-secondary">Total registrations</small>
                    </div>
                </div>
            </div>

            {{-- Players --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-success bg-opacity-25 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-people-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Players</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1">
                            {{ $stats['players'] ?? 0 }}
                        </h4>

                        <small class="text-secondary">Unique players</small>
                    </div>
                </div>
            </div>

            {{-- Teams --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-warning bg-opacity-25 text-warning d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-shield-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Teams</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1">
                            {{ $stats['teams'] ?? 0 }}
                        </h4>

                        <small class="text-secondary">Registered teams</small>
                    </div>
                </div>
            </div>

            {{-- Pending Payments --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-info bg-opacity-25 text-info d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-hourglass-split fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Pending Payments</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1 text-break">
                            ৳{{ number_format($stats['pending_payments'] ?? 0, 2) }}
                        </h4>

                        <small class="text-secondary">
                            Payments awaiting for approval
                        </small>

                        <small class="text-secondary">Awaiting attention</small>
                    </div>
                </div>
            </div>

            {{-- Earnings --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-success bg-opacity-25 text-success d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-wallet-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Total Earnings</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1 text-break">
                            ৳{{ number_format($stats['revenue'] ?? 0, 2) }}
                        </h4>

                        <small class="text-secondary">Completed payments</small>
                    </div>
                </div>
            </div>

            {{-- Published Results --}}
            <div class="col-6 col-xl-3">
                <div class="card h-100 bg-dark border-secondary rounded-3">
                    <div class="card-body p-2 p-md-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div
                                class="rounded-3 bg-danger bg-opacity-25 text-danger d-flex align-items-center justify-content-center flex-shrink-0">
                                <i class="bi bi-bar-chart-fill fs-5 p-2"></i>
                            </div>
                            <span class="text-secondary small fw-semibold">Published Results</span>
                        </div>

                        <h4 class="fw-bold text-white mb-1">
                            {{ $stats['results'] ?? 0 }}
                        </h4>

                        <small class="text-secondary">Approved results</small>
                    </div>
                </div>
            </div>

        </div>


        {{-- Quick Actions --}}
        <div class="card bg-dark border-secondary rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">

                <div class="mb-3">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>
                        Quick Actions
                    </h5>

                    <p class="text-secondary small mb-0">
                        Quickly access your management features.
                    </p>
                </div>

                <div class="row g-2 g-md-3">

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ route('admin.create.page') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-primary bg-opacity-25 text-primary d-inline-flex p-2 mb-3">
                                    <i class="bi bi-trophy fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Create Tournament</h6>
                                <p class="text-secondary small mb-0">Organize a new tournament</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ url('/admin/registrations') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-info bg-opacity-25 text-info d-inline-flex p-2 mb-3">
                                    <i class="bi bi-clipboard-check fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Registrations</h6>
                                <p class="text-secondary small mb-0">Manage player applications</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ url('/admin/matches') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-success bg-opacity-25 text-success d-inline-flex p-2 mb-3">
                                    <i class="bi bi-controller fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Manage Matches</h6>
                                <p class="text-secondary small mb-0">Schedule tournament matches</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ url('/admin/teams') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-warning bg-opacity-25 text-warning d-inline-flex p-2 mb-3">
                                    <i class="bi bi-people fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Manage Teams</h6>
                                <p class="text-secondary small mb-0">View registered teams</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="" class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-info bg-opacity-25 text-info d-inline-flex p-2 mb-3">
                                    <i class="bi bi-person-badge fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Manage Players</h6>
                                <p class="text-secondary small mb-0">View player information</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ url('/admin/payments') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-success bg-opacity-25 text-success d-inline-flex p-2 mb-3">
                                    <i class="bi bi-credit-card fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Payments</h6>
                                <p class="text-secondary small mb-0">Monitor transactions</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ route('tournament.ranking', $tournament->account_id) }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-danger bg-opacity-25 text-danger d-inline-flex p-2 mb-3">
                                    <i class="bi bi-award fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Match Results</h6>
                                <p class="text-secondary small mb-0">Submit and publish results</p>
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ url('/admin/leaderboard') }}"
                            class="card bg-black border-secondary h-100 text-decoration-none">
                            <div class="card-body p-3">
                                <div class="rounded-3 bg-primary bg-opacity-25 text-primary d-inline-flex p-2 mb-3">
                                    <i class="bi bi-bar-chart fs-5"></i>
                                </div>
                                <h6 class="text-white fw-bold small mb-1">Leaderboard</h6>
                                <p class="text-secondary small mb-0">Monitor player rankings</p>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>


        {{-- Tournament Management --}}
        <div class="card bg-dark border-secondary rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-trophy-fill text-warning me-2"></i>
                            Tournament Management
                        </h5>

                        <p class="text-secondary small mb-0">
                            Manage tournaments created by you.
                        </p>
                    </div>

                    <a href="{{ url('/admin/tournaments') }}" class="btn btn-sm btn-outline-primary">
                        View All
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">

                        <thead>
                            <tr class="text-secondary small text-nowrap">
                                <th>Tournament</th>
                                <th>Mode</th>
                                <th>Entry Fee</th>
                                <th>Prize Pool</th>
                                <th>Slots</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($tournaments as $tournament)
                                <tr>
                                    <td class="text-nowrap">
                                        <div class="fw-semibold text-white">
                                            {{ $tournament->title ?? 'Missing name' }}
                                        </div>

                                        <small class="text-secondary">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $tournament->created_at?->format('d M Y') ?? 'N/A' }}
                                        </small>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary bg-opacity-25 text-info">
                                            {{ ucfirst($tournament->mode ?? 'N/A') }}
                                        </span>
                                    </td>

                                    <td class="text-nowrap">
                                        ৳{{ number_format((float) ($tournament->entry_fee ?? 0), 2) }}
                                    </td>

                                    <td class="text-nowrap text-success fw-semibold">
                                        ৳{{ number_format((float) ($tournament->prize_pool ?? 0), 2) }}
                                    </td>

                                    <td class="text-nowrap">
                                        {{ $tournament->filled_slots ?? 0 }}/{{ $tournament->max_slots ?? 0 }}
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary bg-opacity-25 text-light">
                                            {{ ucfirst($tournament->status ?? 'draft') }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.change', ['account_id' => $tournament->account_id]) }}"
                                            class="btn btn-sm btn-outline-primary text-nowrap">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>
                                        <a href="{{ route('tournament.ranking', $tournament->account_id) }}"
                                            class="btn btn-sm btn-outline-warning text-nowrap">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-trophy fs-1 text-secondary d-block mb-3"></i>

                                        <h6 class="text-white">
                                            No tournaments found
                                        </h6>

                                        <p class="text-secondary small">
                                            Start by creating your first tournament.
                                        </p>

                                        <a href="{{ route('admin.create.page') }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-circle me-1"></i>
                                            Create Tournament
                                        </a>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($tournaments->hasPages())
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">

                        <small class="text-secondary">
                            Showing {{ $tournaments->firstItem() }}
                            to {{ $tournaments->lastItem() }}
                            of {{ $tournaments->total() }} tournaments
                        </small>

                        <div>
                            {{ $tournaments->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                @endif

            </div>
        </div>


        {{-- Platform Management --}}
        <div class="card bg-dark border-secondary rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">

                <div class="mb-3">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-gear-fill text-primary me-2"></i>
                        Platform Management
                    </h5>

                    <p class="text-secondary small mb-0">
                        Manage your tournament environment.
                    </p>
                </div>

                <div class="row g-2 g-md-3">

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/map_modes') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-map fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Game Map Management</h6>
                                <p class="text-secondary small mb-0">
                                    Manage Bermuda, Purgatory and other maps.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/rooms') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-shield-lock fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Room Management</h6>
                                <p class="text-secondary small mb-0">
                                    Manage room IDs and passwords.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/payments') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-cash-stack fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Payment Management</h6>
                                <p class="text-secondary small mb-0">
                                    Manage entry fees and transactions.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/prizes') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-gift fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Prize Distribution</h6>
                                <p class="text-secondary small mb-0">
                                    Manage tournament prize distributions.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/leaderboard') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-bar-chart-line fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Leaderboard</h6>
                                <p class="text-secondary small mb-0">
                                    Manage player rankings and points.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                    <div class="col-12 col-md-6 col-xl-4">
                        <a href="{{ url('/admin/settings') }}"
                            class="d-flex align-items-center gap-3 p-3 bg-black border border-secondary rounded-3 text-decoration-none h-100">

                            <div
                                class="rounded-3 bg-primary bg-opacity-25 text-primary d-flex align-items-center justify-content-center flex-shrink-0 p-2">
                                <i class="bi bi-gear fs-5"></i>
                            </div>

                            <div class="overflow-hidden">
                                <h6 class="text-white fw-bold small mb-1">Website Settings</h6>
                                <p class="text-secondary small mb-0">
                                    Configure website settings.
                                </p>
                            </div>

                            <i class="bi bi-chevron-right text-secondary ms-auto"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>


        {{-- Footer --}}
        <div class="text-center py-3">
            <small class="text-secondary">
                <i class="bi bi-shield-check text-success me-1"></i>
                Organizer Control Panel · RFF Tournament
            </small>
        </div>

    </div>

@endsection
