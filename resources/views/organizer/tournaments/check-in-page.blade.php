
@extends('admin.master')

@section('title', 'Tournament Check-in History')

@section('content')

<div class="container-fluid py-4">

    <h3 class="fw-bold mb-3">Tournament Check-in History</h3>

    {{-- Filters --}}
    <form method="GET" class="row g-3 mb-4">

        <div class="col-md-5">
            <select name="tournament_id" class="form-select">
                <option value="">All Tournaments</option>

                @foreach($tournaments as $tournament)
                    <option value="{{ $tournament->id }}"
                        @selected(request('tournament_id') == $tournament->id)>
                        {{ $tournament->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <input type="date" name="date"
                class="form-control"
                value="{{ request('date') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.tournament.checkin.history') }}"
                class="btn btn-secondary">Reset</a>
        </div>

    </form>

    {{-- History Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Player account ID</th>
                            <th>Player name</th>
                            <th>Game name</th>
                            <th>Game UID</th>
                            <th>Phone</th>
                            <th>Tournament</th>
                            <th>Team</th>
                            <th>Registration</th>
                            <th>Check-in Date</th>
                            <th>Check-in Time</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($checkIns as $checkIn)
                            <tr>
                                <td>{{ $checkIns->firstItem() + $loop->index }}</td>
                                <td>{{ Auth::user()->account_id }}</td>
                                <td>
                                    {{ $checkIn->user?->name ?? 'Team Captain / N/A' }}
                                </td>
                                <td>{{ Auth::user()->in_game_name }}</td>
                                <td>{{ Auth::user()->player_uid }}</td>
                                <td>{{ Auth::user()->phone }}</td>


                                <td>
                                    {{ $checkIn->tournament?->title ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $checkIn->team?->name ?? 'Solo' }}
                                </td>

                                <td>
                                    {{ ucfirst($checkIn->status) }}
                                </td>

                                <td>
                                    {{ $checkIn->checked_in_at->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $checkIn->checked_in_at->format('h:i:s A') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    No check-in history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                     <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$checkIns" />
                </table>
            </div>

            {{ $checkIns->links() }}

        </div>
    </div>

</div>

@endsection
