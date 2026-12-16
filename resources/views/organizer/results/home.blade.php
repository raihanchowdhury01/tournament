@extends('user.master')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="text-white">Tournament Results</h3>
            <p class="text-secondary">
                Manage your submitted tournament results.
            </p>
        </div>

    </div>

    <div class="card bg-dark border-secondary">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Result ID</th>
                        <th>Tournament</th>
                        <th>Team / Player</th>
                        <th>Placement</th>
                        <th>Kills</th>
                        <th>Total Points</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($results as $result)

                        <tr>

                            <td>
                                {{ $result->account_id }}
                            </td>

                            <td>
                                {{ $result->tournament_title }}
                            </td>

                            <td>
                                {{ $result->team_name
                                    ?? $result->players->first()?->player_name
                                    ?? 'N/A' }}
                            </td>

                            <td>
                                #{{ $result->placement }}
                            </td>

                            <td>
                                {{ $result->total_kills }}
                            </td>

                            <td class="text-info fw-bold">
                                {{ $result->total_points }}
                            </td>

                            <td>
                                <span class="badge
                                    {{ $result->status === 'approved'
                                        ? 'bg-success'
                                        : 'bg-warning text-dark' }}">

                                    {{ ucfirst($result->status) }}

                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center text-secondary py-5">

                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                No results found.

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

</div>

@endsection