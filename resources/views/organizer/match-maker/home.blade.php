@extends('user.master')

@section('title', 'Admin Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

    <div class="dashboard container">

        {{-- Welcome Section --}}
        <div class="dashboard-welcome">
            <div>
                <h1>Welcome Back, {{ auth()->user()->name ?? 'Admin' }} 👋</h1>
                <p>Manage your esports tournaments, players, matches and results.</p>
            </div>

            <a href="{{ route('admin.create.page') }}" class="btn-primary">
                + Create Tournament
            </a>
            <a href="{{ route('tournament.index') }}" class="btn-primary">
                + Create Tournament Room Passwords
            </a>
        </div>


        {{-- Statistics --}}
        <div class="stats-grid">

            <div class="stat-card purple">
                <div class="stat-icon">🏆</div>
                <div>
                    <p>Total Tournaments</p>
                    <h2>{{ $stats['tournaments'] ?? 100 }}+</h2>
                    <span>All tournaments</span>
                </div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">📝</div>
                <div>
                    <p>Total Registrations</p>
                    <h2>{{ $stats['registrations'] ?? 1000 }}+</h2>
                    <span>Registered entries</span>
                </div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon">👥</div>
                <div>
                    <p>Total Players</p>
                    <h2>{{ $stats['players'] ?? 500 }}+</h2>
                    <span>Registered players</span>
                </div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">⚔️</div>
                <div>
                    <p>Total Teams</p>
                    <h2>{{ $stats['teams'] ?? 100 }}+</h2>
                    <span>Registered teams</span>
                </div>
            </div>

            <div class="stat-card cyan">
                <div class="stat-icon">⏳</div>
                <div>
                    <p>Progress Payment</p>
                    <h2>{{ $stats['progress'] ?? 5000 }}+</h2>
                    <span>Need your attention</span>
                </div>
            </div>

            <div class="stat-card pink">
                <div class="stat-icon">💰</div>
                <div>
                    <p>Total Earning</p>
                    <h2>৳{{ number_format($stats['revenue'] ?? 3000, 2) }}+</h2>
                    <span>Collected entry fees</span>
                </div>
            </div>

        </div>


        {{-- Quick Actions --}}
        <div class="dashboard-section">

            <div class="section-heading">
                <div>
                    <h2>Quick Actions</h2>
                    <p>Quickly access important management features.</p>
                </div>
            </div>

            <div class="quick-actions">

                <a href="{{ route('admin.create.page') }}" class="quick-action">
                    <span>🏆</span>
                    <strong>Create Tournament</strong>
                    <small>Organize a new tournament</small>
                </a>

                <a href="{{ url('/admin/registrations') }}" class="quick-action">
                    <span>📋</span>
                    <strong>Registrations</strong>
                    <small>Manage player applications</small>
                </a>

                <a href="{{ url('/admin/matches') }}" class="quick-action">
                    <span>🎮</span>
                    <strong>Manage Matches</strong>
                    <small>Schedule and manage matches</small>
                </a>

                <a href="{{ url('/admin/teams') }}" class="quick-action">
                    <span>👥</span>
                    <strong>Manage Teams</strong>
                    <small>View registered teams</small>
                </a>

                <a href="{{ url('/admin/players') }}" class="quick-action">
                    <span>🧑‍💻</span>
                    <strong>Manage Players</strong>
                    <small>View player information</small>
                </a>

                <a href="{{ url('/admin/payments') }}" class="quick-action">
                    <span>💳</span>
                    <strong>Payments</strong>
                    <small>Verify payment transactions</small>
                </a>

                <a href="{{ route('match.manage') }}" class="quick-action">
                    <span>🥇</span>
                    <strong>Match Results</strong>
                    <small>Publish match results</small>
                </a>

                <a href="{{ route('match.manage') }}" class="quick-action">
                    <span>📊</span>
                    <strong>Leaderboard</strong>
                    <small>Manage player rankings</small>
                </a>

            </div>
        </div>


        {{-- Tournament Management --}}
        <div class="dashboard-section">

            <div class="section-heading">
                <div>
                    <h2>Tournament Management</h2>
                    <p>Monitor and manage your latest tournaments.</p>
                </div>

                <a href="{{ url('/admin/tournaments') }}" class="view-all">
                    View All →
                </a>
            </div>

            <div class="table-wrapper">

                <table class="dashboard-table">

                    <thead>
                        <tr>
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

                                <td>
                                    <strong>{{ $tournament->title }}</strong>
                                    <small>
                                        {{ $tournament->created_at?->format('d M Y') }}
                                    </small>
                                </td>

                                <td>
                                    {{ ucfirst($tournament->mode) }}
                                </td>

                                <td>
                                    ৳{{ number_format($tournament->entry_fee, 2) }}
                                </td>

                                <td>
                                    ৳{{ number_format($tournament->prize_pool, 2) }}
                                </td>

                                <td>
                                    <div class="slot-info">
                                        <strong>
                                            {{ $tournament->filled_slots }}/{{ $tournament->max_slots }}
                                        </strong>

                                        <div class="slot-progress">
                                            <div
                                                style="width: {{ $tournament->max_slots > 0 ? min(100, ($tournament->filled_slots / $tournament->max_slots) * 100) : 0 }}%">
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="status-badge status-{{ strtolower($tournament->status) }}">
                                        {{ ucfirst($tournament->status) }}
                                    </span>
                                </td>

                                <td>
                                <td>
                                    <div class="table-actions">

                                        {{-- View Tournament --}}
                                        {{-- <a href="{{ route('tournament.page') }}" class="action-view">
                                            <i class="bi bi-eye"></i>
                                            View
                                        </a> --}}

                                        {{-- Edit Tournament --}}
                                        <a href="{{ route('admin.change', ['account_id' => $tournament->account_id]) }}" class="action-edit">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        {{-- Check-in Monitor --}}
                                        <a href=""
                                            class="btn btn-sm btn-info">
                                            <i class="bi bi-people"></i>
                                            Check-in
                                        </a>
                                        {{-- <a href="{{ route('admin.tournaments.check-ins', $tournament) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="bi bi-people"></i>
                                            Check-in
                                        </a> --}}

                                        {{-- Delete Tournament --}}
                                        <form action="" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this tournament?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-delete">
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>

                                        </form>
                                    </div>
                                </td>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-state">
                                    No tournaments found.
                                    <a href="{{ url('/admin/tournaments/create') }}">
                                        Create your first tournament.
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $tournaments->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>

        </div>


        {{-- Management Modules --}}
        <div class="dashboard-section">

            <div class="section-heading">
                <div>
                    <h2>System Management</h2>
                    <p>Manage the complete esports platform environment.</p>
                </div>
            </div>

            <div class="management-grid">

                <a href="{{ url('/admin/map_modes') }}" class="management-card">
                    <span>🗺️</span>
                    <div>
                        <strong>Game map_modes</strong>
                        <small>Manage Bermuda, Purgatory, Kalahari and other map_modes.</small>
                    </div>
                </a>

                <a href="{{ url('/admin/rooms') }}" class="management-card">
                    <span>🔐</span>
                    <div>
                        <strong>Room Management</strong>
                        <small>Manage room IDs and passwords securely.</small>
                    </div>
                </a>

                <a href="{{ url('/admin/payments') }}" class="management-card">
                    <span>💵</span>
                    <div>
                        <strong>Payment Management</strong>
                        <small>Manage entry fees and payment verification.</small>
                    </div>
                </a>

                <a href="{{ url('/admin/prizes') }}" class="management-card">
                    <span>🎁</span>
                    <div>
                        <strong>Prize Distribution</strong>
                        <small>Manage tournament prize distributions.</small>
                    </div>
                </a>

                <a href="{{ url('/admin/leaderboard') }}" class="management-card">
                    <span>📈</span>
                    <div>
                        <strong>Leaderboard</strong>
                        <small>Manage rankings, kills and placement points.</small>
                    </div>
                </a>

                <a href="{{ url('/admin/settings') }}" class="management-card">
                    <span>⚙️</span>
                    <div>
                        <strong>Website Settings</strong>
                        <small>Configure website and tournament settings.</small>
                    </div>
                </a>

            </div>

        </div>

    </div>

@endsection
