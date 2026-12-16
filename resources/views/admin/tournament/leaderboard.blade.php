@extends('admin.master')

@section('title', 'Player Leaderboard')

@section('content')
    @php
        $topPlayers = collect($topPlayers ?? []);
        $search = $search ?? request('search', '');
        $medals = [1 => '🥇', 2 => '🥈', 3 => '🥉'];
    @endphp

    <div class="bg-black text-white min-vh-100">
        {{-- HEADER --}}
        <section class="bg-dark border-bottom border-secondary py-5">
            <div class="container text-center">
                <span class="badge text-bg-primary mb-3">COMPETITIVE RANKINGS</span>
                <h1 class="display-5 fw-bold">Player <span class="text-primary">Leaderboard</span></h1>
                <p class="text-secondary mb-0">Rise through the ranks, dominate the battlefield, and prove that you are the
                    best.</p>
            </div>
        </section>

        <section class="py-4 py-lg-5">
            <div class="container">
                {{-- SEARCH --}}
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
                    <div>
                        <span class="text-primary small fw-bold">ALL TIME RANKING</span>
                        <h2 class="h4 fw-bold mb-0">Find a player</h2>
                        <p class="text-secondary small mb-0">Search by account ID, name, game name, phone or UID.</p>
                    </div>

                    <div class="w-100" style="max-width: 520px;">
                        <form action="{{ route('leaderboard.index') }}" method="GET" id="leaderboardSearchForm"
                            class="d-flex gap-2">
                            <div class="dropdown flex-grow-1 position-relative">
                                <input type="search" name="search" id="playerSearch"
                                    class="form-control bg-dark text-white border-secondary" value="{{ $search }}"
                                    placeholder="Name / Account ID / Phone / UID..." autocomplete="off"
                                    aria-label="Search players" aria-expanded="false">
                                <div id="playerSuggestions" class="dropdown-menu dropdown-menu-dark w-100 p-0 mt-1 shadow">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary fw-semibold px-3">
                                <i class="bi bi-search me-1"></i> Search
                            </button>
                        </form>

                        @if ($search !== '')
                            <div class="text-end mt-2">
                                <a href="{{ route('leaderboard.index') }}"
                                    class="link-info small text-decoration-none">Clear search</a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- TOP THREE --}}
                @if ($search === '' && $topPlayers->isNotEmpty())
                    <div class="row justify-content-center align-items-end g-3 mb-5">
                        @foreach ([1, 0, 2] as $podiumIndex)
                            @if (isset($topPlayers[$podiumIndex]))
                                @php
                                    $podiumPlayer = $topPlayers[$podiumIndex];
                                    $podiumRank = $podiumIndex + 1;
                                    $podiumHeight = $podiumRank === 1 ? 'py-5' : 'py-4';
                                @endphp
                                <div
                                    class="col-4 col-md-3 {{ $podiumRank === 1 ? 'order-2' : ($podiumRank === 2 ? 'order-1' : 'order-3') }}">
                                    <div
                                        class="card bg-dark border {{ $podiumRank === 1 ? 'border-primary' : 'border-secondary' }} text-center h-100">
                                        <div class="card-body px-2 {{ $podiumHeight }}">
                                            <div class="fs-2 mb-2">{{ $medals[$podiumRank] }}</div>
                                            <div
                                                class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center mx-auto mb-2">
                                                {{ mb_strtoupper(mb_substr($podiumPlayer->display_name ?: 'P', 0, 2)) }}
                                            </div>
                                            <div class="fw-bold text-break small">
                                                {{ $podiumPlayer->display_name ?: 'Unknown Player' }}</div>
                                            <div class="text-primary fw-bold mt-2">
                                                {{ number_format($podiumPlayer->total_points) }}</div>
                                            <small class="text-secondary">Points</small>
                                            <div class="mt-2"><span
                                                    class="badge text-bg-secondary">#{{ $podiumRank }}</span></div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                {{-- LEADERBOARD TABLE --}}
                <div class="card bg-dark border-secondary">
                    <div
                        class="card-header bg-black border-secondary d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                        <div>
                            <span class="text-primary small fw-bold">PLAYER STATISTICS</span>
                            <h2 class="h5 fw-bold mb-0">{{ $search !== '' ? 'Search Results' : 'Top Players' }}</h2>
                        </div>
                        <span class="badge text-bg-primary">Total Players</span>
                    </div>

                    <div class="table-responsive">

                        <div class="card bg-dark border-secondary">
                            <div class="card-header bg-dark border-secondary p-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <h5 class="text-white mb-1">Tournament Results</h5>
                                        <small class="text-secondary">
                                            Manage submitted tournament results
                                        </small>
                                    </div>

                                    <form action="{{ route('admin.tournaments.leaderboard') }}" method="GET"
                                        class="d-flex gap-2">

                                        <input type="search" name="search" value="{{ $search }}"
                                            class="form-control bg-dark text-white border-secondary"
                                            placeholder="Search tournament..." style="min-width:230px;">

                                        <button class="btn btn-primary" type="submit">
                                            Search
                                        </button>

                                        @if ($search !== '')
                                            <a href="{{ route('admin.tournaments.leaderboard') }}"
                                                class="btn btn-outline-secondary">
                                                Reset
                                            </a>
                                        @endif
                                    </form>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-dark table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="small text-secondary text-nowrap">
                                            <th class="ps-3">#</th>
                                            <th>TOURNAMENT</th>
                                            <th>ACCOUNT ID</th>
                                            <th>GAME</th>
                                            <th>MODE</th>
                                            <th>MAP</th>
                                            <th class="text-center">MATCHES</th>
                                            <th class="text-center">RESULTS</th>
                                            <th>LAST SUBMITTED</th>
                                            <th class="text-center pe-3">ACTION</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse($tournaments as $index => $tournament)
                                            <tr>
                                                <td class="ps-3 fw-bold">
                                                    {{ $tournaments->firstItem() + $index }}
                                                </td>

                                                <td>
                                                    <div class="fw-semibold text-white">
                                                        {{ $tournament->title }}
                                                    </div>
                                                    <small class="text-secondary">
                                                        {{ $tournament->organizer_name ?? 'Unknown Organizer' }}
                                                    </small>
                                                </td>

                                                <td>
                                                    <span class="text-info">
                                                        {{ $tournament->account_id }}
                                                    </span>
                                                </td>

                                                <td>{{ $tournament->game }}</td>

                                                <td>
                                                    <span class="badge text-bg-secondary">
                                                        {{ strtoupper($tournament->mode) }}
                                                    </span>
                                                </td>

                                                <td>{{ $tournament->map_mode }}</td>

                                                <td class="text-center">
                                                    {{ number_format($tournament->matches_count) }}
                                                </td>

                                                <td class="text-center">
                                                    <span class="badge text-bg-primary">
                                                        {{ number_format($tournament->results_count) }}
                                                    </span>
                                                </td>

                                                <td class="text-nowrap">
                                                    {{ $tournament->last_result_at
                                                        ? \Carbon\Carbon::parse($tournament->last_result_at)->format('d M Y, h:i A')
                                                        : 'N/A' }}
                                                </td>

                                                <td class="text-center pe-3">
                                                    <a href="{{ route('admin.tournaments.results.show', $tournament->account_id) }}"
                                                        class="btn btn-sm btn-primary">
                                                        <i class="bi bi-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>

                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center py-5">
                                                    <div class="fs-1 mb-2">
                                                        {{ $search !== '' ? '🔍' : '🏆' }}
                                                    </div>

                                                    <h5 class="text-white">
                                                        {{ $search !== '' ? 'No Tournament Found' : 'No Submitted Results Yet' }}
                                                    </h5>

                                                    <p class="text-secondary mb-0">
                                                        @if ($search !== '')
                                                            No tournament matched "{{ $search }}".
                                                        @else
                                                            Tournaments will appear here after results are submitted.
                                                        @endif
                                                    </p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer bg-dark border-secondary">
                                {{ $tournaments->links() }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAGINATION --}}
                @if ($players->hasPages())
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3">
                        <small class="text-secondary">
                            Showing {{ $players->firstItem() }} to {{ $players->lastItem() }} of {{ $players->total() }}
                            players
                        </small>
                        {{ $players->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                @endif

                {{-- <div class="alert alert-dark border-secondary text-secondary small mt-4 mb-0" role="note">
                    <i class="bi bi-info-circle me-2 text-primary"></i>
                    Rankings are calculated from approved match results. Players are ordered by total points, then kills and
                    wins.
                </div> --}}
            </div>
        </section>

        <section class="bg-dark border-top border-secondary py-5">
            <div class="container text-center">
                <h2 class="h3 fw-bold">Think You Can Reach the Top?</h2>
                <p class="text-secondary">Join tournaments, earn points, and make your name in the arena.</p>
                <a href="{{ url('/tournaments') }}" class="btn btn-primary fw-semibold">Explore Tournaments <i
                        class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </section>
    </div>

    {{-- LIVE AUTOCOMPLETE --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('playerSearch');
            const suggestions = document.getElementById('playerSuggestions');
            const form = document.getElementById('leaderboardSearchForm');

            if (!input || !suggestions || !form) return;

            const endpoint = @json(route('leaderboard.suggestions'));
            let debounceTimer = null;
            let activeRequest = null;

            function closeSuggestions() {
                suggestions.classList.remove('show');
                suggestions.innerHTML = '';
                input.setAttribute('aria-expanded', 'false');
            }

            function showMessage(message) {
                suggestions.innerHTML = '';
                const item = document.createElement('div');
                item.className = 'dropdown-item text-secondary small py-3';
                item.textContent = message;
                suggestions.appendChild(item);
                suggestions.classList.add('show');
                input.setAttribute('aria-expanded', 'true');
            }

            function addSuggestion(player) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'dropdown-item text-wrap py-2';

                const name = document.createElement('div');
                name.className = 'fw-semibold';
                name.textContent = player.display_name || 'Unknown Player';

                const meta = document.createElement('small');
                meta.className = 'text-secondary d-block';
                const details = [];
                if (player.account_id) details.push('Account: ' + player.account_id);
                if (player.player_uid) details.push('UID: ' + player.player_uid);
                if (player.phone) details.push('Phone: ' + player.phone);
                button.appendChild(name);
                meta.textContent = details.join('  •  ');
                button.appendChild(meta);

                button.addEventListener('click', function() {
                    input.value = player.account_id || player.display_name || '';
                    closeSuggestions();
                    form.requestSubmit();
                });

                suggestions.appendChild(button);
            }

            input.addEventListener('input', function() {
                const term = input.value.trim();
                clearTimeout(debounceTimer);
                if (activeRequest) activeRequest.abort();

                if (term.length < 2) {
                    closeSuggestions();
                    return;
                }

                debounceTimer = setTimeout(async function() {
                    activeRequest = new AbortController();
                    showMessage('Searching players...');

                    try {
                        const url = new URL(endpoint, window.location.origin);
                        url.searchParams.set('q', term);

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            signal: activeRequest.signal
                        });

                        if (!response.ok) throw new Error('Search request failed');
                        const data = await response.json();

                        suggestions.innerHTML = '';
                        if (!data.length) {
                            showMessage(
                                'No matching players found. You can still press Search.');
                            return;
                        }

                        data.forEach(addSuggestion);
                        suggestions.classList.add('show');
                        input.setAttribute('aria-expanded', 'true');
                    } catch (error) {
                        if (error.name !== 'AbortError') {
                            showMessage('Unable to load suggestions. Please press Search.');
                        }
                    }
                }, 250);
            });

            form.addEventListener('submit', function() {
                closeSuggestions();
            });

            document.addEventListener('click', function(event) {
                if (!event.target.closest('#leaderboardSearchForm')) closeSuggestions();
            });

            input.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') closeSuggestions();
            });
        });
    </script>
@endsection
