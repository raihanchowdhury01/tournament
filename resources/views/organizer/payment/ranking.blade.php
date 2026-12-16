
@extends('user.master')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h4 class="text-white mb-1">
                <i class="bi bi-trophy text-warning"></i>
                Tournament Ranking
            </h4>

            <p class="text-secondary mb-0">
                {{ $tournament->title }}
                <span class="mx-2">|</span>
                {{ strtoupper($tournament->mode) }}
            </p>
        </div>

        <a href="{{ url()->previous() }}"
           class="btn btn-outline-light">
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

    </div>


    {{-- Tie-breaker Alert --}}
    @if($hasTieBreakers)

        <div class="alert alert-warning border-0 mb-4">

            <h5 class="mb-2">
                <i class="bi bi-exclamation-triangle"></i>
                Tie-breaker Required
            </h5>

            <p class="mb-2">
                কিছু Player/Team-এর Placement, Total Kills এবং
                Total Points একই হয়েছে।
            </p>

            <p class="mb-0">
                সংশ্লিষ্ট Player/Team-দের ম্যানুয়ালি Message পাঠিয়ে
                Tie-breaker নিষ্পত্তি করুন। নিষ্পত্তি না হওয়া পর্যন্ত
                Prize Finalize করবেন না।
            </p>

        </div>

    @else

        <div class="alert alert-success border-0 mb-4">
            <i class="bi bi-check-circle"></i>
            বর্তমানে কোনো Tie-breaker পাওয়া যায়নি।
            তবে এটি এখনো Final Ranking নয়।
        </div>

    @endif


    {{-- Ranking Table --}}
    <div class="card bg-dark border-secondary">

        <div class="card-header border-secondary p-3">
            <h5 class="text-white mb-0">
                <i class="bi bi-list-ol"></i>
                Overall Ranking
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-dark table-hover align-middle mb-0">

                    <thead>
                        <tr class="text-secondary">
                            <th class="ps-3">Rank</th>
                            <th>Player / Team</th>
                            <th>Account ID</th>
                            <th>Placement</th>
                            <th>Kills</th>
                            <th>Points</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($ranking as $entry)

                            <tr>

                                <td class="ps-3">

                                    @if($entry['rank'] === 1)
                                        <span class="text-warning fw-bold">
                                            <i class="bi bi-trophy-fill"></i>
                                            1st
                                        </span>
                                    @elseif($entry['rank'] === 2)
                                        <span class="text-light fw-bold">
                                            2nd
                                        </span>
                                    @elseif($entry['rank'] === 3)
                                        <span class="text-info fw-bold">
                                            3rd
                                        </span>
                                    @else
                                        <span class="text-secondary">
                                            {{ $entry['rank'] }}
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    <div class="text-white fw-semibold">
                                        {{ $entry['entity_name'] }}
                                    </div>

                                    <small class="text-secondary">
                                        {{ ucfirst($entry['entity_type']) }}

                                        @if($entry['entity_type'] === 'team')
                                            | Captain:
                                            {{ $entry['captain_name'] ?? 'N/A' }}
                                        @endif
                                    </small>
                                </td>

                                <td>
                                    <code class="text-info">
                                        {{ $entry['account_id'] }}
                                    </code>
                                </td>

                                <td>
                                    {{ $entry['placement'] ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $entry['total_kills'] }}
                                </td>

                                <td class="fw-bold">
                                    {{ $entry['total_points'] }}
                                </td>

                                <td>
                                    @if($entry['is_tied'])
                                        <span class="badge bg-warning text-dark">
                                            Tie-breaker
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Ranked
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7"
                                    class="text-center text-secondary py-4">
                                    No ranking data available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- Tie-breaker Participants --}}
    @if($hasTieBreakers)

        <div class="card bg-dark border-warning mt-4">

            <div class="card-header border-warning p-3">

                <h5 class="text-warning mb-1">
                    <i class="bi bi-exclamation-circle"></i>
                    Tie-breaker Participants
                </h5>

                <small class="text-secondary">
                    Manually contact these participants to resolve the tie.
                </small>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-dark align-middle mb-0">

                        <thead>
                            <tr class="text-secondary">
                                <th class="ps-3">Rank</th>
                                <th>Player / Team</th>
                                <th>Account ID</th>
                                <th>Placement</th>
                                <th>Kills</th>
                                <th>Points</th>
                                <th>Contact</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($tieBreakers as $entry)

                                <tr>

                                    <td class="ps-3">
                                        {{ $entry['rank'] }}
                                    </td>

                                    <td class="text-white">
                                        {{ $entry['entity_name'] }}
                                    </td>

                                    <td>
                                        <code class="text-info">
                                            {{ $entry['account_id'] }}
                                        </code>
                                    </td>

                                    <td>
                                        {{ $entry['placement'] }}
                                    </td>

                                    <td>
                                        {{ $entry['total_kills'] }}
                                    </td>

                                    <td>
                                        {{ $entry['total_points'] }}
                                    </td>

                                    <td>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-info"
                                            onclick="copyAccountId('{{ $entry['account_id'] }}')">

                                            <i class="bi bi-copy"></i>
                                            Copy ID

                                        </button>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    @endif

</div>


<script>
    function copyAccountId(accountId) {
        navigator.clipboard.writeText(accountId)
            .then(() => {
                alert('Account ID copied successfully.');
            })
            .catch(() => {
                alert('Unable to copy Account ID.');
            });
    }
</script>

@endsection
