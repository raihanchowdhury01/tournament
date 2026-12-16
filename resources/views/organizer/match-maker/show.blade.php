```blade
@extends('admin.master')

@section('title', $tournament->title)

@section('content')

    @php
        // Registration Statistics
        $totalApproved = $tournament->registrations()->where('status', 'approved')->count();

        $totalCheckedIn = $tournament
            ->registrations()
            ->where('status', 'approved')
            ->whereNotNull('checked_in_at')
            ->count();

        $totalPending = $tournament->registrations()->where('status', 'pending')->count();

        $totalRejected = $tournament->registrations()->where('status', 'rejected')->count();

        // Check-in Percentage
        $checkInPercentage = $totalApproved > 0 ? round(($totalCheckedIn / $totalApproved) * 100, 2) : 0;

        // Available Slots
        $availableSlots = max(0, $tournament->max_slots - $tournament->filled_slots);
    @endphp

    <div class="container admin-page">

        {{-- Page Header --}}
        <div class="page-header">

            <div>
                <h1>{{ $tournament->title }}</h1>
                <p>Tournament details and management overview.</p>
            </div>

            <div class="header-actions">

                <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-primary">
                    Edit Tournament
                </a>

                <a href="{{ route('admin.tournaments.index') }}" class="btn btn-secondary">
                    Back to List
                </a>

            </div>

        </div>


        {{-- Tournament Information --}}
        <div class="admin-card">

            <h3>Tournament Information</h3>

            <div class="details-grid">

                <div class="detail-item">
                    <span>Game</span>
                    <strong>{{ $tournament->game }}</strong>
                </div>

                <div class="detail-item">
                    <span>Mode</span>
                    <strong>{{ $tournament->mode }}</strong>
                </div>

                <div class="detail-item">
                    <span>map_mode</span>
                    <strong>{{ $tournament->map_mode ?? 'Not specified' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Entry Fee</span>
                    <strong>৳{{ number_format((float) $tournament->entry_fee, 2) }}</strong>
                </div>

                <div class="detail-item">
                    <span>Prize Pool</span>
                    <strong>৳{{ number_format((float) $tournament->prize_pool, 2) }}</strong>
                </div>

                <div class="detail-item">
                    <span>Maximum Slots</span>
                    <strong>{{ $tournament->max_slots }}</strong>
                </div>

                <div class="detail-item">
                    <span>Filled Slots</span>
                    <strong>{{ $tournament->filled_slots }}</strong>
                </div>

                <div class="detail-item">
                    <span>Available Slots</span>
                    <strong>{{ $availableSlots }}</strong>
                </div>

                <div class="detail-item">
                    <span>Status</span>
                    <strong class="status-badge">
                        {{ ucfirst($tournament->status) }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Start Date</span>
                    <strong>
                        {{ $tournament->start_at ? $tournament->start_at->format('d M Y, h:i A') : 'Not scheduled' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Registration Deadline</span>
                    <strong>
                        {{ $tournament->registration_deadline
                            ? $tournament->registration_deadline->format('d M Y, h:i A')
                            : 'Not specified' }}
                    </strong>
                </div>

            </div>

        </div>


        {{-- Registration Statistics --}}
        <div class="admin-card">

            <h3>Registration Overview</h3>

            <div class="stats-grid">

                <div class="stat-box">
                    <span>Total Approved</span>
                    <h2>{{ $totalApproved }}</h2>
                </div>

                <div class="stat-box">
                    <span>Pending</span>
                    <h2>{{ $totalPending }}</h2>
                </div>

                <div class="stat-box">
                    <span>Rejected</span>
                    <h2>{{ $totalRejected }}</h2>
                </div>

            </div>

        </div>


        {{-- Team Check-in Overview --}}
        <div class="admin-card">

            <h3>Team Check-in Overview</h3>

            <div class="checkin-summary">

                <div>
                    <span>Teams Checked In</span>

                    <h2>
                        {{ $totalCheckedIn }} / {{ $totalApproved }}
                    </h2>
                </div>

                <div class="checkin-percentage">
                    {{ $checkInPercentage }}%
                </div>

            </div>

            <div class="progress">
                <div class="progress-bar" style="width: {{ $checkInPercentage }}%">
                </div>
            </div>

            <div class="checkin-footer">

                <span>
                    {{ $totalCheckedIn }} Teams Checked In
                </span>

                <span>
                    {{ max(0, $totalApproved - $totalCheckedIn) }}
                    Teams Remaining
                </span>

            </div>

            <div class="checkin-time">

                <p>
                    <strong>Check-in Opens:</strong>

                    {{ $tournament->check_in_opens_at ? $tournament->check_in_opens_at->format('d M Y, h:i A') : 'Not scheduled' }}
                </p>

                <p>
                    <strong>Check-in Closes:</strong>

                    {{ $tournament->check_in_closes_at ? $tournament->check_in_closes_at->format('d M Y, h:i A') : 'Not scheduled' }}
                </p>

            </div>

        </div>


        {{-- Description --}}
        <div class="admin-card">

            <h3>Description</h3>

            <p>
                {{ $tournament->description ?? 'No description available.' }}
            </p>

        </div>


        {{-- Tournament Rules --}}
        <div class="admin-card">

            <h3>Tournament Rules</h3>

            <p>
                {{ $tournament->rules ?? 'No rules added.' }}
            </p>

        </div>


        {{-- Footer Actions --}}
        <div class="page-actions">

            <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-primary">
                Edit Tournament
            </a>

            <a href="{{ route('admin.tournaments.index') }}" class="btn btn-secondary">
                Back to Tournaments
            </a>

        </div>

    </div>

@endsection
