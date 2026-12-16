@extends('admin.master')

@section('content')
    <div class="container-fluid py-4 admin-dashboard">

        {{-- HEADER --}}
        <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Overview</h3>
                <p class="text-muted mb-0">
                    Welcome back, Admin! Here's what's happening on your platform.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ url('/admin/tournaments/create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Create Tournament
                </a>

                <a href="{{ url('/admin/users') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people me-1"></i>
                    Manage Users
                </a>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="d-flex justify-content-between w-25 align-items-start fw-bold fs-1">
                    <p>{{ $totalUsers }}</p>
                    <i class="bi-people-fill"></i>
                </div>
            </div>
        </div>

        {{-- CHART + TOURNAMENT STATUS --}}
        <div class="row g-3 mb-4">

            <div class="row g-3 mb-4">

                <div class="col-12 col-xl-8">
                    <div class="dashboard-panel h-100">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">Revenue Overview</h5>

                                <p class="text-muted small mb-0">
                                    Monthly platform subscription revenue
                                </p>
                            </div>

                            <span class="badge bg-success-subtle text-success">
                                {{ $revenueChangeLabel }}
                            </span>
                        </div>

                        <div style="height:280px;">
                            <canvas id="revenueChart"></canvas>
                        </div>

                    </div>
                </div>

                <div class="col-12 col-xl-4">
                    <div class="dashboard-panel h-100">

                        <h5 class="fw-bold mb-1">
                            Tournament Overview
                        </h5>

                        <p class="text-muted small mb-4">
                            Tournament status summary
                        </p>

                        @foreach ($tournamentStats as $item)
                            <div class="mb-4">

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="fw-semibold">
                                        {{ $item['name'] }}
                                    </span>

                                    <span class="fw-bold">
                                        {{ number_format($item['count']) }}
                                    </span>

                                </div>

                                <div class="progress" style="height:8px;">

                                    <div class="progress-bar bg-{{ $item['color'] }}"
                                        style="width: {{ $item['percentage'] ?? 0 }}%">
                                    </div>

                                </div>

                            </div>
                        @endforeach

                        <a href="{{ url('/admin/tournaments') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">

                            View All Tournaments

                        </a>

                    </div>
                </div>

            </div>

        </div>

        {{-- RECENT TOURNAMENTS --}}
        <div class="dashboard-panel mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Recent Tournaments</h5>
                    <p class="text-warning small mb-0">
                        Latest tournament activities
                    </p>
                </div>

                <a href="{{ url('/admin/tournaments') }}" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>

            {{-- RECENT TOURNAMENTS --}}
            <div class="dashboard-panel mb-4">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Recent Tournaments
                        </h5>

                        <p class="text-muted small mb-0">
                            Latest tournament activities
                        </p>
                    </div>

                    <a href="{{ url('/admin/tournaments') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="table align-middle dashboard-table">

                        <thead>
                            <tr>
                                <th>Tournament</th>
                                <th>Organizer</th>
                                <th>Mode</th>
                                <th>Entry Fee</th>
                                <th>Prize Pool</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>


                        <tbody>

                            @forelse ($recentTournaments as $tournament)
                                <tr>

                                    {{-- TOURNAMENT TITLE --}}
                                    <td class="fw-semibold">
                                        {{ $tournament['title'] }}
                                    </td>


                                    {{-- ORGANIZER --}}
                                    <td>
                                        <small class="text-muted">
                                            {{ $tournament['organizer'] }}
                                        </small>
                                    </td>


                                    {{-- MODE --}}
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ ucfirst($tournament['mode']) }}
                                        </span>
                                    </td>


                                    {{-- ENTRY FEE --}}
                                    <td>
                                        ৳{{ number_format((float) $tournament['entry_fee'], 2) }}
                                    </td>


                                    {{-- PRIZE POOL --}}
                                    <td class="fw-semibold text-success">
                                        ৳{{ number_format((float) $tournament['prize_pool'], 2) }}
                                    </td>


                                    {{-- DATE --}}
                                    <td>
                                        <small>
                                            {{ $tournament['date'] }}
                                        </small>
                                    </td>


                                    {{-- STATUS --}}
                                    <td>

                                        @php
                                            $statusClass = match (strtolower($tournament['status'])) {
                                                'upcoming' => 'bg-primary',
                                                'ongoing' => 'bg-success',
                                                'completed' => 'bg-info',
                                                'cancelled' => 'bg-danger',
                                                'draft' => 'bg-secondary',
                                                'weekend' => 'bg-warning text-dark',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge {{ $statusClass }}">
                                            {{ ucfirst($tournament['status']) }}
                                        </span>

                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            <a href="{{ route('owner.change', $tournament['account_id']) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <form
                                                action="{{ route('owner.tournament.delete', $tournament['account_id']) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this tournament?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5">

                                        <i class="bi bi-trophy fs-2 text-muted"></i>

                                        <p class="text-muted mt-2 mb-0">
                                            No tournaments available.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                    <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$recentTournaments" />

                </div>

            </div>
        </div>

        {{-- PAYMENTS + ORGANIZERS --}}
        <div class="row g-3 mb-4">

            {{-- RECENT TRANSACTIONS --}}
            <div class="col-12 col-xl-7">
                <div class="dashboard-panel h-100">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="fw-bold mb-1">
                                Recent Transactions
                            </h5>

                            <p class="text-muted small mb-0">
                                Latest payment activities
                            </p>
                        </div>

                        <a href="{{ url('/admin/payments') }}" class="btn btn-sm btn-outline-primary">
                            All Payments
                        </a>

                    </div>

                    <div class="table-responsive">

                        <table class="table align-middle dashboard-table">

                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($recentPayments as $payment)
                                    <tr>

                                        {{-- USER --}}
                                        <td class="fw-semibold">
                                            {{ $payment['user'] }}
                                        </td>

                                        {{-- TRANSACTION ID --}}
                                        <td>
                                            <small>
                                                {{ $payment['transaction'] }}
                                            </small>
                                        </td>

                                        {{-- AMOUNT --}}
                                        <td class="fw-bold">
                                            ৳{{ number_format((float) $payment['amount'], 2) }}
                                        </td>

                                        {{-- METHOD --}}
                                        <td>
                                            {{ $payment['method'] }}
                                        </td>

                                        {{-- STATUS --}}
                                        <td>

                                            @php
                                                $statusClass = match (strtolower($payment['status'])) {
                                                    'completed' => 'bg-success',
                                                    'pending' => 'bg-warning text-dark',
                                                    'failed' => 'bg-danger',
                                                    'refunded' => 'bg-secondary',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp

                                            <span class="badge {{ $statusClass }}">
                                                {{ ucfirst($payment['status']) }}
                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-4">

                                            <div class="text-muted">
                                                <i class="bi bi-receipt fs-3 d-block mb-2"></i>

                                                No transactions found.
                                            </div>

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>


            {{-- TOP ORGANIZERS --}}
            <div class="col-12 col-xl-5">

                <div class="dashboard-panel h-100">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>
                            <h5 class="fw-bold mb-1">
                                Top Organizers
                            </h5>

                            <p class="text-muted small mb-0">
                                Organizers with most tournaments
                            </p>
                        </div>

                        <span class="badge bg-primary-subtle text-primary">
                            Top 5
                        </span>

                    </div>


                    @forelse ($topOrganizers as $index => $organizer)
                        <div class="organizer-item d-flex align-items-center gap-3 mb-3">

                            {{-- RANK --}}
                            <div class="organizer-rank">
                                {{ $index + 1 }}
                            </div>


                            {{-- ORGANIZER INFO --}}
                            <div class="flex-grow-1 min-width-0">

                                <h6 class="fw-bold mb-1 text-truncate">
                                    {{ $organizer['name'] }}
                                </h6>

                                <small class="text-muted">
                                    {{ number_format($organizer['tournaments']) }}
                                    Tournaments
                                </small>

                            </div>


                            {{-- REVENUE --}}
                            <div class="text-end">

                                <strong class="text-success">
                                    ৳{{ number_format((float) $organizer['revenue'], 2) }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    Gross Collection
                                </small>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <i class="bi bi-people fs-2 text-muted"></i>

                            <p class="text-muted mt-2 mb-0">
                                No organizers found.
                            </p>

                        </div>
                    @endforelse


                    {{-- MANAGE ORGANIZERS --}}
                    <a href="{{ url('/admin/organizers') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">

                        <i class="bi bi-gear me-1"></i>
                        Manage Organizers

                    </a>

                </div>

            </div>

        </div>

        {{-- RECENT PLAYERS --}}
        <div class="dashboard-panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recently Registered Players</h5>

                <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-outline-primary">
                    View All Players
                </a>
            </div>

            {{-- RECENT PLAYERS --}}
            <div class="dashboard-panel">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Recent Players
                        </h5>

                        <p class="text-muted small mb-0">
                            Recently registered players
                        </p>
                    </div>

                    <a href="{{ url('/admin/users') }}" class="btn btn-sm btn-outline-primary">
                        View All Players
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="table align-middle dashboard-table mb-0">

                        <thead>
                            <tr>
                                <th>Player Name</th>
                                <th>In-game Name</th>
                                <th>Free Fire UID</th>
                                <th>Account Type</th>
                            </tr>
                        </thead>


                        <tbody>

                            @forelse ($recentPlayers as $player)
                                <tr>

                                    {{-- PLAYER NAME --}}
                                    <td class="fw-semibold">
                                        {{ $player['name'] }}
                                    </td>


                                    {{-- IN-GAME NAME --}}
                                    <td>
                                        {{ $player['username'] }}
                                    </td>


                                    {{-- FREE FIRE UID --}}
                                    <td>
                                        <small>
                                            {{ $player['uid'] }}
                                        </small>
                                    </td>


                                    {{-- ACCOUNT TYPE --}}
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            Player
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-5">

                                        <i class="bi bi-people fs-2 text-muted"></i>

                                        <p class="text-muted mt-2 mb-0">
                                            No players registered yet.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection

@push('styles')
    <style>
        .admin-dashboard {
            color: #202638;
        }

        .dashboard-header h3 {
            font-size: 25px;
        }

        .dashboard-stat-card,
        .dashboard-panel {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(25, 35, 60, .035);
        }

        .dashboard-stat-card {
            transition: .25s ease;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(25, 35, 60, .08);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-icon.primary {
            background: #e9efff;
            color: #4169e1;
        }

        .stat-icon.success {
            background: #e5f8ef;
            color: #16a36a;
        }

        .stat-icon.warning {
            background: #fff4dc;
            color: #d99816;
        }

        .stat-icon.info {
            background: #e4f6fc;
            color: #1595bd;
        }

        .dashboard-table thead th {
            background: #f8f9fc;
            color: #697386;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid #edf0f5;
        }

        .dashboard-table td {
            font-size: 13px;
            white-space: nowrap;
        }

        .dashboard-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .organizer-item {
            padding-bottom: 13px;
            border-bottom: 1px solid #edf0f5;
        }

        .organizer-item:last-of-type {
            border-bottom: 0;
        }

        .organizer-rank {
            width: 36px;
            height: 36px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #edf1ff;
            color: #4169e1;
            font-weight: 700;
            border-radius: 10px;
        }

        .progress {
            background: #eef1f6;
            border-radius: 20px;
        }

        @media(max-width: 576px) {

            .dashboard-panel,
            .dashboard-stat-card {
                padding: 16px;
            }

            .dashboard-header h3 {
                font-size: 21px;
            }

            .dashboard-header .btn {
                flex: 1;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const revenueLabels = @json($revenueChart['labels']);
        const revenueData = @json($revenueChart['data']);

        const ctx = document.getElementById('revenueChart');

        new Chart(ctx, {
            type: 'line',

            data: {
                labels: revenueLabels,

                datasets: [{
                    label: 'Revenue (BDT)',

                    data: revenueData,

                    borderWidth: 3,

                    tension: 0.4,

                    fill: true,

                    backgroundColor: 'rgba(139, 92, 246, 0.10)',

                    borderColor: '#8b5cf6',

                    pointRadius: 4,

                    pointBackgroundColor: '#8b5cf6'
                }]
            },

            options: {
                responsive: true,

                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '৳' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function(value) {
                                return '৳' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
@endpush
