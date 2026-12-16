@extends('admin.master')

@section('content')
    
<div class="card bg-dark border-secondary container">

    <div class="card-header bg-dark border-secondary p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

            <div>
                <h5 class="text-white mb-1">
                    {{ $tournament->title }}
                </h5>

                <small class="text-secondary">
                    Account ID: {{ $tournament->account_id }}
                    | {{ strtoupper($tournament->mode) }}
                    | {{ $tournament->map_mode }}
                </small>
            </div>

            <a href="{{ route('admin.tournaments.leaderboard') }}"
               class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">

            <thead>
                <tr class="small text-secondary">
                    <th class="ps-3">MATCH</th>
                    <th>PLAYER / TEAM</th>
                    <th>PLACEMENT</th>
                    <th>KILLS</th>
                    <th>KILL POINTS</th>
                    <th>PLACEMENT POINTS</th>
                    <th>TOTAL POINTS</th>
                    <th>STATUS</th>
                    <th class="text-center">ACTION</th>
                </tr>
            </thead>

            <tbody>
                @forelse($results as $result)
                    @php
                        $registration = $result->registration;

                        $playerName = $registration?->team
                            ? $registration->team->name
                            : ($registration?->user?->in_game_name
                                ?? $registration?->user?->name
                                ?? 'Unknown Player');
                    @endphp

                    <tr>
                        <td class="ps-3">
                            #{{ $result->match?->match_number ?? 'N/A' }}
                        </td>

                        <td class="fw-semibold text-white">
                            {{ $playerName }}
                        </td>

                        <td>{{ $result->placement }}</td>

                        <td>{{ $result->total_kills }}</td>

                        <td>{{ $result->kill_points }}</td>

                        <td>{{ $result->placement_points }}</td>

                        <td class="fw-bold text-info">
                            {{ $result->total_points }}
                        </td>

                        <td>
                            <span class="badge text-bg-secondary">
                                {{ ucfirst($result->status) }}
                            </span>
                        </td>

                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.results.edit', $result->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.results.destroy', $result->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this result?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-secondary">
                            No results found for this tournament.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="card-footer bg-dark border-secondary">
        {{ $results->links() }}
    </div>
</div>

@endsection