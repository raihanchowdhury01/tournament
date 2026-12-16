@extends('user.master')

@section('title', 'Player Leaderboard')

@section('content')

    @php
        use Illuminate\Support\Str;

        $topPlayers = collect($topPlayers ?? []);
        $search = $search ?? request('search', '');
        $medals = [1 => '🥇', 2 => '🥈', 3 => '🥉'];

        /*
    |--------------------------------------------------------------------------
    | Random fallback images
    |--------------------------------------------------------------------------
    */

        $randomLogoFiles = glob(public_path('logo/*.{png,jpg,jpeg,webp,svg}'), GLOB_BRACE) ?: [];

        $randomPlayerFiles = glob(public_path('images/*.{png,jpg,jpeg,webp}'), GLOB_BRACE) ?: [];

        $getRandomPublicImage = function ($files) {
            if (empty($files)) {
                return null;
            }

            $file = $files[array_rand($files)];

            $relativePath = str_replace(public_path(), '', $file);
            $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');

            return asset($relativePath);
        };

        /*
    |--------------------------------------------------------------------------
    | Resolve uploaded image path
    |--------------------------------------------------------------------------
    | Supports:
    | 1. Full URL
    | 2. Public path: logo/example.png
    | 3. Storage path: teams/example.png
    */

        $resolveImage = function ($path) {
            if (!$path) {
                return null;
            }

            if (filter_var($path, FILTER_VALIDATE_URL)) {
                return $path;
            }

            $path = ltrim(str_replace('\\', '/', $path), '/');

            if (str_starts_with($path, 'logo/') || str_starts_with($path, 'images/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        };
    @endphp


    <div class="bg-black text-white min-vh-100">

        {{-- HEADER --}}
        <section class="bg-dark border-bottom border-secondary py-5">
            <div class="container text-center">

                <span class="badge text-bg-primary mb-3">
                    COMPETITIVE RANKINGS
                </span>

                <h1 class="display-5 fw-bold">
                    Player <span class="text-primary">Leaderboard</span>
                </h1>

                <p class="text-secondary mb-0">
                    Rise through the ranks, dominate the battlefield,
                    and prove that you are the best.
                </p>

            </div>
        </section>
        {{-- SEARCH --}}
        <div class="w-100 mx-auto mt-5" style="max-width:520px;">

            <form action="{{ route('leaderboard.index') }}" method="GET" id="leaderboardSearchForm" class="d-flex gap-2">

                <div class="dropdown flex-grow-1 position-relative">

                    <input type="search" name="search" id="playerSearch"
                        class="form-control bg-dark text-white border-secondary" value="{{ $search }}"
                        placeholder="Name / Account ID / Phone / UID..." autocomplete="off" aria-label="Search players"
                        aria-expanded="false">

                    <div id="playerSuggestions" class="dropdown-menu dropdown-menu-dark w-100 p-0 mt-1 shadow">
                    </div>

                </div>

                <button type="submit" class="btn btn-primary fw-semibold px-3">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

            </form>

            @if ($search !== '')
                <div class="text-end mt-2">
                    <a href="{{ route('leaderboard.index') }}" class="link-info small text-decoration-none">
                        Clear search
                    </a>
                </div>
            @endif

        </div>
        <section class="py-4 py-lg-5">
            <div class="container">
                {{-- TOP THREE PLAYERS --}}
                @if ($search === '' && $topPlayers->isNotEmpty())

                    <div class="text-center mb-4">

                        <span class="text-primary small fw-bold">
                            HALL OF FAME
                        </span>

                        <h2 class="h4 fw-bold">Top 3 Players</h2>

                    </div>


                    <div class="row justify-content-center align-items-end g-3 mb-5">

                        @foreach ([1, 0, 2] as $podiumIndex)
                            @if (isset($topPlayers[$podiumIndex]))
                                @php
                                    $podiumPlayer = $topPlayers[$podiumIndex];
                                    $podiumRank = $podiumIndex + 1;
                                @endphp

                                <div
                                    class="col-4 col-md-3
                                {{ $podiumRank === 1 ? 'order-2' : ($podiumRank === 2 ? 'order-1' : 'order-3') }}">

                                    <div
                                        class="card bg-dark border
                                    {{ $podiumRank === 1 ? 'border-primary' : 'border-secondary' }}
                                    text-center h-100">

                                        <div class="card-body px-2 {{ $podiumRank === 1 ? 'py-5' : 'py-4' }}">

                                            <div class="fs-2 mb-2">
                                                {{ $medals[$podiumRank] }}
                                            </div>

                                            <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center mx-auto mb-2"
                                                style="width:55px;height:55px;">

                                                {{ mb_strtoupper(mb_substr($podiumPlayer->display_name ?: 'P', 0, 2)) }}

                                            </div>

                                            <div class="fw-bold text-break fs-4 text-white">
                                                {{ $podiumPlayer->display_name }}
                                            </div>

                                            <div class="text-primary fw-bold mt-2">
                                                {{ number_format($podiumPlayer->total_points) }}
                                            </div>

                                            <small class="text-secondary">Points</small>

                                            <div class="mt-2">
                                                <span class="badge text-bg-secondary">
                                                    #{{ $podiumRank }}
                                                </span>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                    </div>

                @endif


                {{-- ================================================= --}}
                {{-- SECTION 1: TOURNAMENT / TEAM RESULTS --}}
                {{-- ================================================= --}}

                <div class="card bg-dark border-secondary mb-5">

                    <div
                        class="card-header bg-black border-secondary d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">

                        <div>
                            <span class="text-primary small fw-bold">
                                TOURNAMENT STATISTICS
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                <i class="bi bi-trophy-fill text-warning me-2"></i>
                                Tournament / Team Results
                            </h2>

                            <small class="text-secondary">
                                Official published tournament results
                            </small>
                        </div>

                        <span class="badge text-bg-primary">
                            {{ number_format($teamResults->total()) }} Results
                        </span>

                    </div>


                    <div class="table-responsive center-heading">

                        <table class="table table-dark table-hover align-middle mb-0">

                            <thead>
                                <tr class="small text-secondary text-nowrap">
                                    <th class="ps-3">RANK</th>
                                    <th>TOURNAMENT</th>
                                    <th>TEAM</th>
                                    <th>ACCOUNT ID</th>
                                    <th>MODE</th>
                                    <th class="text-center">KILLS</th>
                                    <th class="text-center">KILL PTS</th>
                                    <th class="text-center">PLACE PTS</th>
                                    <th class="text-center pe-3">TOTAL PTS</th>
                                </tr>
                            </thead>


                            <tbody>

                                @forelse($teamResults as $result)
                                    @php
                                        // Team logo: uploaded logo অথবা random fallback
                                        $teamLogo = $result->team_logo
                                            ? $resolveImage($result->team_logo)
                                            : $getRandomPublicImage($randomLogoFiles);

                                        // Tournament title limit
                                        $tournamentTitle = Str::limit(
                                            $result->tournament_title ?? 'Untitled Tournament',
                                            25,
                                        );
                                    @endphp

                                    <tr>

                                        {{-- RANK --}}
                                        <td class="ps-3 fw-bold text-nowrap">

                                            @if ($result->placement)
                                                {{ $medals[$result->placement] ?? '' }}
                                                #{{ $result->placement }}
                                            @else
                                                -
                                            @endif

                                        </td>


                                        {{-- TOURNAMENT --}}
                                        <td>

                                            <div class="fw-semibold text-white" title="{{ $result->tournament_title }}">

                                                {{ $tournamentTitle }}

                                            </div>

                                            <small class="text-secondary">
                                                ID: {{ $result->tournament_account_id }}
                                            </small>

                                        </td>


                                        {{-- TEAM / PLAYER --}}
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                @if ($result->team_id && $teamLogo)
                                                    <img src="{{ $teamLogo }}" alt="Team Logo"
                                                        class="rounded-circle flex-shrink-0"
                                                        style="width:42px;height:42px;object-fit:cover;" loading="lazy">
                                                @endif

                                                <div class="min-w-0">

                                                    <div class="fw-semibold text-info text-break">
                                                        {{ $result->display_name }}
                                                    </div>

                                                    @if ($result->team_id)
                                                        <small class="text-secondary">
                                                            Team
                                                        </small>
                                                    @else
                                                        <small class="text-secondary">
                                                            Solo Player
                                                        </small>
                                                    @endif

                                                    @if ($result->winner === 'winner')
                                                        <div>
                                                            <span class="text-warning small">
                                                                <i class="bi bi-trophy-fill"></i>
                                                                Winner
                                                            </span>
                                                        </div>
                                                    @endif

                                                </div>

                                            </div>

                                        </td>


                                        {{-- ACCOUNT ID --}}
                                        <td>
                                            <span class="text-secondary text-nowrap">
                                                {{ $result->team_account_id ?? $result->account_id }}
                                            </span>
                                        </td>


                                        {{-- MODE --}}
                                        <td>
                                            <span class="badge text-bg-secondary">
                                                {{ strtoupper($result->mode ?? 'N/A') }}
                                            </span>
                                        </td>


                                        {{-- KILLS --}}
                                        <td class="text-center">
                                            {{ number_format($result->total_kills) }}
                                        </td>


                                        {{-- KILL POINTS --}}
                                        <td class="text-center">
                                            {{ number_format($result->kill_points) }}
                                        </td>


                                        {{-- PLACEMENT POINTS --}}
                                        <td class="text-center">
                                            {{ number_format($result->placement_points) }}
                                        </td>


                                        {{-- TOTAL POINTS --}}
                                        <td class="text-center pe-3">

                                            <span class="badge text-bg-primary fs-6">
                                                {{ number_format($result->total_points) }}
                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-5">

                                            <div class="fs-1 mb-2">🏆</div>

                                            <h3 class="h5 fw-bold text-white">
                                                No Tournament Results Yet
                                            </h3>

                                            <p class="text-secondary mb-0">
                                                Published tournament results will appear here.
                                            </p>

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- TEAM RESULTS PAGINATION --}}
                    @if ($teamResults->hasPages())
                        <div
                            class="card-footer bg-black border-secondary d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                            <small class="text-secondary">
                                Showing {{ $teamResults->firstItem() }}
                                to {{ $teamResults->lastItem() }}
                                of {{ $teamResults->total() }} results
                            </small>

                            {{ $teamResults->onEachSide(1)->links('pagination::bootstrap-5') }}

                        </div>
                    @endif

                </div>



                {{-- ================================================= --}}
                {{-- SECTION 2: INDIVIDUAL PLAYER RESULTS --}}
                {{-- ================================================= --}}

                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">

                    <div>
                        <span class="text-primary small fw-bold">
                            INDIVIDUAL STATISTICS
                        </span>

                        <h2 class="h4 fw-bold mb-0">
                            <i class="bi bi-people-fill text-info me-2"></i>
                            Individual Player Leaderboard
                        </h2>

                        <p class="text-secondary small mb-0">
                            Every player's individual performance and points.
                        </p>
                    </div>
                </div>



                {{-- PLAYER TABLE --}}
                <div class="card bg-dark border-secondary">

                    <div
                        class="card-header bg-black border-secondary d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">

                        <div>
                            <span class="text-primary small fw-bold">
                                PLAYER STATISTICS
                            </span>

                            <h2 class="h5 fw-bold mb-0">
                                {{ $search !== '' ? 'Search Results' : 'Top Players' }}
                            </h2>
                        </div>

                        <span class="badge text-bg-primary">
                            {{ number_format($players->total()) }} Players
                        </span>

                    </div>


                    <div class="table-responsive center-heading">

                        <table class="table table-dark table-hover align-middle mb-0">

                            <thead>

                                <tr class="small text-secondary text-nowrap">

                                    <th class="ps-3">RANK</th>
                                    <th>PLAYER</th>
                                    <th class="text-center">MATCHES</th>
                                    <th class="text-center">TOURNAMENTS</th>
                                    <th class="text-center">WINS</th>
                                    <th class="text-center">KILLS</th>
                                    <th class="text-center">KILL POINTS</th>
                                    <th class="text-center">PLACEMENT POINTS</th>
                                    <th class="text-center pe-3">TOTAL POINTS</th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($players as $index => $player)
                                    @php

                                        $rank = ($players->firstItem() ?? 0) + $index;

                                        $displayName = $player->display_name ?: 'Unknown Player';

                                        $initials = collect(preg_split('/\s+/', trim($displayName)))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))
                                            ->implode('');

                                        // Uploaded avatar অথবা random fallback image
                                        $playerAvatar = !empty($player->avatar)
                                            ? $resolveImage($player->avatar)
                                            : $getRandomPublicImage($randomPlayerFiles);

                                    @endphp


                                    <tr>

                                        {{-- RANK --}}
                                        <td class="ps-3 fw-bold text-nowrap">

                                            {{ $medals[$rank] ?? '' }}
                                            #{{ $rank }}

                                        </td>


                                        {{-- PLAYER --}}
                                        <td>

                                            <div class="d-flex align-items-center gap-2">

                                                @if ($playerAvatar)
                                                    <img src="{{ $playerAvatar }}" alt="{{ $displayName }}"
                                                        class="rounded-circle flex-shrink-0"
                                                        style="width:42px;height:42px;object-fit:cover;" loading="lazy"
                                                        onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.png') }}';">
                                                @else
                                                    <div class="rounded-circle bg-primary bg-opacity-25 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                                        style="width:42px;height:42px;">

                                                        {{ $initials ?: 'P' }}

                                                    </div>
                                                @endif


                                                <div class="min-w-0">

                                                    <div class="fw-semibold text-white">
                                                        {{ $displayName }}
                                                    </div>

                                                    <small class="text-secondary">
                                                        ID: {{ $player->account_id ?: 'N/A' }}
                                                    </small>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- MATCHES --}}
                                        <td class="text-center">
                                            {{ number_format($player->matches_played) }}
                                        </td>


                                        {{-- TOURNAMENTS --}}
                                        <td class="text-center">
                                            {{ number_format($player->tournaments_played) }}
                                        </td>


                                        {{-- WINS --}}
                                        <td class="text-center text-warning fw-semibold">
                                            {{ number_format($player->wins) }}
                                        </td>


                                        {{-- KILLS --}}
                                        <td class="text-center">
                                            {{ number_format($player->total_kills) }}
                                        </td>


                                        {{-- KILL POINTS --}}
                                        <td class="text-center">
                                            {{ number_format($player->kill_points) }}
                                        </td>


                                        {{-- PLACEMENT POINTS --}}
                                        <td class="text-center">
                                            {{ number_format($player->placement_points) }}
                                        </td>


                                        {{-- TOTAL POINTS --}}
                                        <td class="text-center pe-3">

                                            <span class="badge text-bg-primary fs-6">
                                                {{ number_format($player->total_points) }}
                                            </span>

                                        </td>

                                    </tr>


                                @empty

                                    <tr>

                                        <td colspan="9" class="text-center py-5">

                                            <div class="fs-1 mb-2">
                                                {{ $search !== '' ? '🔍' : '🏆' }}
                                            </div>

                                            <h3 class="h5 fw-bold text-white">
                                                {{ $search !== '' ? 'No Results Found' : 'No Player Results Yet' }}
                                            </h3>

                                            <p class="text-secondary mb-0">

                                                @if ($search !== '')
                                                    No player matched "{{ $search }}".
                                                    Try another name, account ID, phone number or UID.
                                                @else
                                                    Player rankings will appear here after approved match results are
                                                    published.
                                                @endif

                                            </p>

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    {{-- PLAYER PAGINATION --}}
                    @if ($players->hasPages())
                        <div
                            class="card-footer bg-black border-secondary d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

                            <small class="text-secondary">
                                Showing {{ $players->firstItem() }}
                                to {{ $players->lastItem() }}
                                of {{ $players->total() }} players
                            </small>

                            {{ $players->onEachSide(1)->links('pagination::bootstrap-5') }}

                        </div>
                    @endif

                </div>



                {{-- INFORMATION --}}
                <div class="alert alert-dark border-secondary text-secondary small mt-4 mb-0" role="note">

                    <i class="bi bi-info-circle me-2 text-primary"></i>

                    Rankings are calculated from approved tournament results.
                    Individual players are ordered by total points, then kills and wins.

                </div>

            </div>
        </section>



        {{-- FOOTER CTA --}}
        <section class="bg-dark border-top border-secondary py-5">

            <div class="container text-center">

                <h2 class="h3 fw-bold">
                    Think You Can Reach the Top?
                </h2>

                <p class="text-secondary">
                    Join tournaments, earn points, and make your name in the arena.
                </p>

                <a href="{{ url('/tournaments') }}" class="btn btn-primary fw-semibold">

                    Explore Tournaments
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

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

                if (player.account_id) {
                    details.push('Account: ' + player.account_id);
                }

                if (player.player_uid) {
                    details.push('UID: ' + player.player_uid);
                }

                if (player.phone) {
                    details.push('Phone: ' + player.phone);
                }

                meta.textContent = details.join(' • ');


                button.appendChild(name);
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

                if (activeRequest) {
                    activeRequest.abort();
                }


                if (term.length < 2) {

                    closeSuggestions();

                    return;

                }


                debounceTimer = setTimeout(async function() {

                    const controller = new AbortController();

                    activeRequest = controller;

                    showMessage('Searching players...');


                    try {

                        const url = new URL(endpoint, window.location.origin);

                        url.searchParams.set('q', term);


                        const response = await fetch(url, {

                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },

                            signal: controller.signal

                        });


                        if (!response.ok) {
                            throw new Error('Search request failed');
                        }


                        const data = await response.json();


                        if (activeRequest !== controller) return;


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

                if (!event.target.closest('#leaderboardSearchForm')) {

                    closeSuggestions();

                }

            });



            input.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    closeSuggestions();

                }

            });

        });
    </script>

@endsection
