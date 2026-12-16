<x-app-layout>

    <div class="my-registration-page">
        <div class="registration-container">

            {{-- Page Header --}}
            <div class="registration-header">
                <div class="header-content">
                    <div class="header-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>

                    <div>
                        <h1>My Registrations</h1>
                        <p>Manage and track your tournament applications.</p>
                    </div>
                </div>

                <a href="{{ route('player.tournaments.index') }}" class="browse-tournament-btn">
                    <i class="fas fa-gamepad"></i>
                    Browse Tournaments
                </a>
            </div>

            {{-- Registration Statistics --}}
            <div class="registration-stats">

                <div class="stat-card">
                    <div class="stat-icon total-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div>
                        <span>Total Registrations</span>
                        <h3>{{ $registrations->count() }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon pending-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <span>Pending</span>
                        <h3>{{ $registrations->where('status', 'pending')->count() }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon approved-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <span>Approved</span>
                        <h3>{{ $registrations->where('status', 'approved')->count() }}</h3>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon rejected-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <span>Rejected</span>
                        <h3>{{ $registrations->where('status', 'rejected')->count() }}</h3>
                    </div>
                </div>

            </div>

            {{-- Registration List --}}
            <div class="registration-section">

                <div class="section-heading">
                    <div>
                        <h2>Registration History</h2>
                        <p>All your submitted tournament applications.</p>
                    </div>

                    <span class="total-count">
                        {{ $registrations->count() }} Applications
                    </span>
                </div>

                @if ($registrations->count())

                    <div class="registration-list">

                        @foreach ($registrations as $registration)
                            <div class="registration-card">

                                <div class="registration-main">

                                    <div class="tournament-icon">
                                        <i class="fas fa-trophy"></i>
                                    </div>

                                    <div class="tournament-info">

                                        <h3>
                                            {{ $registration->tournament->title ?? 'Tournament Unavailable' }}
                                        </h3>

                                        <div class="registration-meta">

                                            <span>
                                                <i class="fas fa-users"></i>
                                                {{ $registration->team->name ?? 'Team Unavailable' }}
                                            </span>

                                            <span>
                                                <i class="far fa-calendar-alt"></i>
                                                {{ $registration->created_at->format('d M Y') }}
                                            </span>

                                        </div>

                                        <small class="submitted-time">
                                            Submitted at
                                            {{ $registration->created_at->format('h:i A') }}
                                        </small>

                                    </div>

                                </div>


                                <div class="registration-side">

                                    {{-- Registration Status --}}
                                    <span class="status-badge status-{{ strtolower($registration->status) }}">
                                        <span class="status-dot"></span>
                                        {{ ucfirst($registration->status) }}
                                    </span>

                                    {{-- Admin Feedback --}}
                                    @if ($registration->admin_note)
                                        <div class="admin-note">
                                            <i class="fas fa-info-circle"></i>

                                            <div>
                                                <strong>Admin Feedback</strong>
                                                <p>{{ $registration->admin_note }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Tournament Check-in --}}
                                    @if ($registration->status === 'approved')
                                        @if ($registration->checked_in_at)
                                            <div class="checkin-success">
                                                <span>✓</span>
                                                <strong>Successfully Checked In</strong>

                                                <small>
                                                    {{ $registration->checked_in_at->format('d M Y, h:i A') }}
                                                </small>
                                            </div>
                                        @elseif(
                                            $registration->tournament &&
                                                $registration->tournament->check_in_opens_at &&
                                                $registration->tournament->check_in_closes_at &&
                                                now()->between($registration->tournament->check_in_opens_at, $registration->tournament->check_in_closes_at))
                                            @if ($registration->team && (int) $registration->team->captain_id === (int) auth()->id())
                                                <form action="{{ route('registrations.check-in', $registration->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <button type="submit" class="checkin-btn">
                                                        <i class="fas fa-check-circle"></i>
                                                        Confirm Check-in
                                                    </button>
                                                </form>
                                            @else
                                                <p class="checkin-info">
                                                    Only your team captain can check in.
                                                </p>
                                            @endif
                                        @else
                                            <p class="checkin-info">
                                                Check-in is not currently available.
                                            </p>

                                            @if ($registration->tournament?->check_in_opens_at)
                                                <small>
                                                    Opens:
                                                    {{ $registration->tournament->check_in_opens_at->format('d M Y, h:i A') }}
                                                </small>
                                            @endif
                                        @endif
                                    @endif

                                </div>
                            </div>
                        @endforeach

                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="registration-empty">

                        <div class="empty-illustration">
                            <i class="fas fa-trophy"></i>
                        </div>

                        <h2>No Registrations Yet</h2>

                        <p>
                            You haven't joined any tournaments yet.
                            Explore available competitions, register your team
                            and start your esports journey.
                        </p>

                        <a href="{{ route('player.tournaments.index') }}" class="empty-action-btn">
                            <i class="fas fa-rocket"></i>
                            Explore Tournaments
                        </a>

                        <div class="empty-helper">
                            <i class="fas fa-info-circle"></i>
                            Your tournament applications will appear here.
                        </div>

                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>
