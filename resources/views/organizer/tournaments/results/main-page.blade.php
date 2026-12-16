
@extends('user.master')

@section('title', 'Tournament Results')

@section('content')

<div class="container-fluid px-3 px-md-4 py-4 result-page">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="text-purple small fw-semibold text-uppercase">
                RFF Tournament / Management
            </span>
            <h3 class="text-white fw-bold mb-1">Result Management</h3>
            <p class="text-secondary mb-0 small">
                Manage and publish tournament results.
            </p>
        </div>

        <a href="{{ route('tournament.page') }}"
           class="btn btn-outline-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Tournaments
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    @php
        $totalResults = $results->total();
        $publishedResults = \App\Models\MatchResult::where('status', 'approved')->count();
        $pendingResults = \App\Models\MatchResult::where('status', 'pending')->count();
    @endphp

    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-4">
            <div class="result-stat-card">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small">Total Results</span>
                    <i class="bi bi-trophy text-purple fs-5"></i>
                </div>
                <h3 class="text-white fw-bold mt-2 mb-0">
                    {{ number_format($totalResults) }}
                </h3>
            </div>
        </div>

        <div class="col-6 col-xl-4">
            <div class="result-stat-card">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small">Approved</span>
                    <i class="bi bi-check-circle text-success fs-5"></i>
                </div>
                <h3 class="text-white fw-bold mt-2 mb-0">
                    {{ number_format($publishedResults) }}
                </h3>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="result-stat-card">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small">Pending</span>
                    <i class="bi bi-clock-history text-warning fs-5"></i>
                </div>
                <h3 class="text-white fw-bold mt-2 mb-0">
                    {{ number_format($pendingResults) }}
                </h3>
            </div>
        </div>

    </div>

    {{-- Results Table --}}
    <div class="result-main-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 p-md-4 border-bottom border-secondary border-opacity-25">
            <div>
                <h5 class="text-white fw-bold mb-1">Tournament Results</h5>
                <p class="text-secondary small mb-0">
                    All submitted tournament results.
                </p>
            </div>
        </div>

        @if($results->isNotEmpty())

            {{-- Desktop Table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table result-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tournament</th>
                            <th>Participant</th>
                            <th>Placement</th>
                            <th>Kills</th>
                            <th>Points</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($results as $result)
                            <tr>
                                <td>
                                    <div class="text-white fw-semibold">
                                        {{ $result->tournament_title }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $result->tournament->mode ?? 'N/A' }}
                                    </small>
                                </td>

                                <td>
                                    <div class="text-white fw-semibold">
                                        {{ $result->team_name
                                            ?: ($result->players->first()?->player_name ?? 'Player') }}
                                    </div>
                                    <small class="text-secondary">
                                        {{ $result->players->count() }} Player(s)
                                    </small>
                                </td>

                                <td>
                                    <span class="placement-badge">
                                        #{{ $result->placement }}
                                    </span>
                                </td>

                                <td class="text-white">
                                    {{ $result->total_kills }}
                                </td>

                                <td>
                                    <span class="text-purple fw-bold">
                                        {{ $result->total_points }}
                                    </span>
                                </td>

                                <td>
                                    @if($result->status === 'approved')
                                        <span class="status-approved">Approved</span>
                                    @else
                                        <span class="status-pending">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('results.edit', $result->account_id) }}"
                                           class="btn btn-sm btn-outline-info rounded-2">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('results.destroy', $result->account_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this result?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger rounded-2">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="d-md-none p-3">

                @foreach($results as $result)

                    <div class="mobile-result-card mb-3">

                        <div class="d-flex justify-content-between gap-2 mb-3">
                            <div class="min-width-0">
                                <h6 class="text-white fw-bold mb-1 text-break">
                                    {{ $result->tournament_title }}
                                </h6>

                                <small class="text-secondary">
                                    {{ ucfirst($result->tournament->mode ?? 'N/A') }}
                                </small>
                            </div>

                            @if($result->status === 'approved')
                                <span class="status-approved align-self-start">Approved</span>
                            @else
                                <span class="status-pending align-self-start">Pending</span>
                            @endif
                        </div>

                        <div class="border-top border-secondary border-opacity-25 pt-3">

                            <div class="text-white fw-semibold mb-3">
                                {{ $result->team_name
                                    ?: ($result->players->first()?->player_name ?? 'Player') }}
                            </div>

                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="mobile-stat">
                                        <small>Position</small>
                                        <strong>#{{ $result->placement }}</strong>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="mobile-stat">
                                        <small>Kills</small>
                                        <strong>{{ $result->total_kills }}</strong>
                                    </div>
                                </div>

                                <div class="col-4">
                                    <div class="mobile-stat">
                                        <small>Points</small>
                                        <strong class="text-purple">{{ $result->total_points }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-3">

                                <a href="{{ route('results.edit', $result->account_id) }}"
                                   class="btn btn-outline-info flex-fill rounded-3">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>

                                <form action="{{ route('results.destroy', $result->account_id) }}"
                                      method="POST"
                                      class="flex-fill"
                                      onsubmit="return confirm('Delete this result?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-outline-danger w-100 rounded-3">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="p-3 p-md-4">
                {{ $results->links('pagination::bootstrap-5') }}
            </div>

        @else

            <div class="text-center py-5 px-3">
                <div class="empty-result-icon mx-auto mb-3">
                    <i class="bi bi-trophy"></i>
                </div>

                <h5 class="text-white fw-bold">No Results Yet</h5>

                <p class="text-secondary small mb-0">
                    Tournament results will appear here after submission.
                </p>
            </div>

        @endif

    </div>

</div>

<style>
    .result-page {
        color: #fff;
    }

    .text-purple {
        color: #a78bfa !important;
    }

    .result-stat-card,
    .result-main-card {
        background: #121219;
        border: 1px solid #292936;
        border-radius: 15px;
    }

    .result-stat-card {
        padding: 20px;
    }

    .result-table {
        --bs-table-bg: transparent;
        --bs-table-color: #fff;
        --bs-table-border-color: #292936;
    }

    .result-table thead th {
        color: #9ca3af;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 15px;
        white-space: nowrap;
        background: #171720;
    }

    .result-table tbody td {
        padding: 16px 15px;
    }

    .result-table tbody tr:hover {
        background: #1b1b27;
    }

    .placement-badge {
        background: #8b5cf622;
        color: #c4b5fd;
        padding: 6px 10px;
        border-radius: 7px;
        font-weight: 700;
    }

    .status-approved,
    .status-pending {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 10px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .status-approved {
        background: #16a34a20;
        color: #4ade80;
    }

    .status-pending {
        background: #f59e0b20;
        color: #fbbf24;
    }

    .mobile-result-card {
        background: #191922;
        border: 1px solid #30303d;
        border-radius: 13px;
        padding: 15px;
    }

    .mobile-stat {
        background: #101017;
        border-radius: 9px;
        padding: 10px 5px;
        text-align: center;
    }

    .mobile-stat small {
        display: block;
        color: #9ca3af;
        font-size: 11px;
    }

    .mobile-stat strong {
        display: block;
        color: white;
        font-size: 17px;
        margin-top: 4px;
    }

    .empty-result-icon {
        height: 65px;
        width: 65px;
        border-radius: 18px;
        background: #8b5cf622;
        color: #a78bfa;
        display: grid;
        place-items: center;
        font-size: 27px;
    }

    .pagination {
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination .page-link {
        background: #191922;
        border-color: #30303d;
        color: #d1d5db;
        border-radius: 7px;
    }

    .pagination .active .page-link {
        background: #8b5cf6;
        border-color: #8b5cf6;
        color: white;
    }

    .pagination .disabled .page-link {
        background: #121219;
    }

    @media(max-width:575.98px) {
        .result-stat-card {
            padding: 15px;
        }

        .result-stat-card h3 {
            font-size: 22px;
        }
    }
</style>

@endsection
