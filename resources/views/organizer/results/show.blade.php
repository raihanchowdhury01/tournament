@extends('user.master')

@section('content')
    <div class="container-fluid py-4">

        {{-- PAGE HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Tournament Management</h3>
                <p class="text-muted mb-0">
                    Manage, monitor and organize your tournaments.
                </p>
            </div>

            <a href="{{ route('admin.create.page') }}" class="btn btn-primary px-4">
                <i class="bi bi-plus-lg me-2"></i>
                Create Tournament
            </a>
        </div>

        {{-- STATISTICS CARDS --}}
        @php
            $statsCards = [
                [
                    'title' => 'Total Tournaments',
                    'value' => $totalTournaments ?? 0,
                    'icon' => 'bi-trophy-fill',
                    'color' => 'primary',
                ],
                [
                    'title' => 'Upcoming',
                    'value' => $tournamentStats->upcoming ?? 0,
                    'icon' => 'bi-calendar-event',
                    'color' => 'primary',
                ],
                [
                    'title' => 'Ongoing',
                    'value' => $tournamentStats->ongoing ?? 0,
                    'icon' => 'bi-play-circle-fill',
                    'color' => 'success',
                ],
                [
                    'title' => 'Completed',
                    'value' => $tournamentStats->completed ?? 0,
                    'icon' => 'bi-check-circle-fill',
                    'color' => 'info',
                ],
            ];
        @endphp

        <div class="row g-3 mb-4">

            @foreach ($statsCards as $card)
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">

                                <div>
                                    <p class="text-muted small mb-2">
                                        {{ $card['title'] }}
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        {{ number_format($card['value']) }}
                                    </h3>
                                </div>

                                <div class="rounded-3 bg-{{ $card['color'] }}-subtle
                                text-{{ $card['color'] }}
                                d-flex align-items-center justify-content-center"
                                    style="width:48px;height:48px;">

                                    <i class="bi {{ $card['icon'] }} fs-4"></i>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- ADDITIONAL STATISTICS --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Draft Tournaments</div>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($tournamentStats->draft ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Weekend Tournaments</div>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($tournamentStats->weekend ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small mb-2">Cancelled Tournaments</div>
                        <h4 class="fw-bold mb-0">
                            {{ number_format($tournamentStats->cancelled ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- SEARCH & FILTER --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3 p-lg-4">

                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-funnel text-primary fs-5"></i>
                    <h6 class="fw-bold mb-0">Search & Filter Tournaments</h6>
                </div>

                <form action="{{ route('tournament.index') }}" method="GET">

                    <div class="row g-3">

                        {{-- SEARCH --}}
                        <div class="col-12 col-md-6 col-xl-4">
                            <label class="form-label fw-semibold small">
                                Tournament Name
                            </label>

                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input type="text" name="search" class="form-control" placeholder="Search tournament..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="form-label fw-semibold small">Status</label>

                            <select name="status" class="form-select">
                                <option value="">All Status</option>

                                @foreach (['draft', 'upcoming', 'ongoing', 'weekend', 'completed', 'cancelled'] as $status)
                                    <option value="{{ $status }}" @selected(request('status') == $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- MODE --}}
                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="form-label fw-semibold small">Game Mode</label>

                            <select name="mode" class="form-select">
                                <option value="">All Modes</option>

                                @foreach (['Solo', 'Duo', 'Squad'] as $mode)
                                    <option value="{{ $mode }}" @selected(request('mode') == $mode)>
                                        {{ $mode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- DATE --}}
                        <div class="col-12 col-md-6 col-xl-2">
                            <label class="form-label fw-semibold small">Start Date</label>

                            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                        </div>

                        {{-- BUTTONS --}}
                        <div class="col-12 col-md-6 col-xl-2">
                            <label class="form-label d-none d-xl-block">&nbsp;</label>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    <i class="bi bi-search me-1"></i>
                                    Search
                                </button>

                                <a href="{{ route('tournament.index') }}" class="btn btn-outline-secondary"
                                    title="Reset Filters">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>

        {{-- TOURNAMENT TABLE --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-3 p-lg-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <div>
                        <h5 class="fw-bold mb-1">My Tournaments</h5>
                        <p class="text-muted small mb-0">
                            Manage your tournament activities.
                        </p>
                    </div>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        {{ $tournaments->total() }} Total Results
                    </span>

                </div>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tournament</th>
                                <th>Mode</th>
                                <th>Entry Fee</th>
                                <th>Prize Pool</th>
                                <th>Slots</th>
                                <th>Start Date</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($tournaments as $tournament)
                                @php
                                    $statusColors = [
                                        'draft' => 'secondary',
                                        'upcoming' => 'primary',
                                        'ongoing' => 'success',
                                        'weekend' => 'warning',
                                        'completed' => 'info',
                                        'cancelled' => 'danger',
                                    ];

                                    $statusColor = $statusColors[$tournament->status] ?? 'secondary';

                                    $maxSlots = (int) $tournament->max_slots;
                                    $filledSlots = (int) $tournament->filled_slots;

                                    $slotPercentage = $maxSlots > 0 ? min(100, ($filledSlots / $maxSlots) * 100) : 0;
                                @endphp

                                <tr>

                                    {{-- TOURNAMENT --}}
                                    <td class="ps-4">
                                        <div class="fw-bold">
                                            {{ $tournament->title }}
                                        </div>

                                        <small class="text-muted">
                                            ID: #{{ $tournament->account_id }}
                                        </small>
                                    </td>

                                    {{-- MODE --}}
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ ucfirst($tournament->mode) }}
                                        </span>
                                    </td>

                                    {{-- ENTRY FEE --}}
                                    <td class="fw-semibold">
                                        ৳{{ number_format((float) $tournament->entry_fee, 2) }}
                                    </td>

                                    {{-- PRIZE POOL --}}
                                    <td class="fw-bold text-success">
                                        ৳{{ number_format((float) $tournament->prize_pool, 2) }}
                                    </td>

                                    {{-- SLOTS --}}
                                    <td style="min-width:130px;">

                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="fw-semibold">
                                                {{ $filledSlots }}/{{ $maxSlots }}
                                            </small>

                                            <small class="text-muted">
                                                {{ number_format($slotPercentage, 0) }}%
                                            </small>
                                        </div>

                                        <div class="progress" style="height:6px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $slotPercentage }}%;"
                                                aria-valuenow="{{ $slotPercentage }}" aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>

                                    </td>

                                    {{-- DATE --}}
                                    <td>
                                        @if ($tournament->start_at)
                                            <div class="fw-semibold small">
                                                {{ $tournament->start_at->format('d M Y') }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $tournament->start_at->format('h:i A') }}
                                            </small>
                                        @else
                                            <span class="text-muted small">
                                                Not Scheduled
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span
                                            class="badge bg-{{ $statusColor }}-subtle
                                        text-{{ $statusColor }} px-3 py-2">
                                            {{ ucfirst($tournament->status) }}
                                        </span>
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">

                                            <a href="{{ route('show.page', $tournament->account_id) }}"
                                                class="btn btn-sm btn-outline-info" title="View Tournament">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('organizer.results.create', [
                                                'tournament' => $tournament->account_id,
                                            ]) }}"
                                                class="btn btn-sm btn-outline-success" title="Submit Match Result">
                                                <i class="bi bi-trophy-fill"></i>
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-5">

                                        <div class="mb-3">
                                            <i class="bi bi-trophy text-muted" style="font-size:50px;"></i>
                                        </div>

                                        <h6 class="fw-bold">No Tournaments Found</h6>

                                        <p class="text-muted small mb-3">
                                            No tournament matches your search or you haven't created any tournaments yet.
                                        </p>

                                        @if (request()->hasAny(['search', 'status', 'mode', 'date']))
                                            <a href="{{ route('tournament.index') }}"
                                                class="btn btn-sm btn-outline-primary">
                                                Reset Filters
                                            </a>
                                        @else
                                            <a href="{{ route('admin.create.page') }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg me-1"></i>
                                                Create Your First Tournament
                                            </a>
                                        @endif

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

            {{-- PAGINATION --}}
            @if ($tournaments->hasPages())
                <div class="card-footer bg-white border-0 p-3">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <small class="text-muted">
                            Showing
                            {{ $tournaments->firstItem() ?? 0 }}
                            to
                            {{ $tournaments->lastItem() ?? 0 }}
                            of
                            {{ $tournaments->total() }}
                            tournaments
                        </small>

                        {{ $tournaments->links() }}

                    </div>
                </div>
            @endif

        </div>

    </div>
@endsection
