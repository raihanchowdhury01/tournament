@extends('user.master')

@section('title', 'My Teams')

@section('content')

    <div class=" container container-fluid py-4">

        {{-- Page Heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="text-white fw-bold mb-2">
                    <i class="bi bi-people-fill me-2 text-primary"></i>
                    My Teams
                </h2>
                <p class="text-light opacity-75 mb-0">
                    Create your team and manage your players.
                </p>
            </div>

            <span class="badge rounded-pill bg-primary px-3 py-2 fs-6">
                {{ $teams->count() }} Teams
            </span>
        </div>

        {{-- Success / Error Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                @foreach ($errors->all() as $error)
                    <div><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- Create Team Section --}}
        <div class="mb-4">
            <h5 class="text-white fw-bold mb-3">
                <i class="bi bi-plus-circle-fill text-primary me-2"></i>
                Create New Team
            </h5>

            <div class="row g-3">

                {{-- Duo Team --}}
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary border-opacity-50 rounded-4 h-100 shadow">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-people-fill text-primary fs-3"></i>
                                </div>

                                <div>
                                    <h5 class="text-white fw-bold mb-1">Duo Team</h5>
                                    <small class="text-light opacity-75">Create a team with 2 players</small>
                                </div>
                            </div>

                            <form action="{{ route('dashboard.teams.store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="mode" value="Duo">

                                <label class="form-label text-light fw-semibold">
                                    Team Name
                                </label>

                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-secondary text-white border-secondary">
                                        <i class="bi bi-shield-fill"></i>
                                    </span>

                                    <input type="text" name="name"
                                        class="form-control bg-secondary bg-opacity-25 text-white border-secondary"
                                        placeholder="Enter your Duo team name" maxlength="100" required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Create Duo Team
                                </button>
                            </form>

                        </div>
                    </div>
                </div>


                {{-- Squad Team --}}
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary border-opacity-50 rounded-4 h-100 shadow">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-info bg-opacity-25 rounded-3 p-3">
                                    <i class="bi bi-people-fill text-info fs-3"></i>
                                </div>

                                <div>
                                    <h5 class="text-white fw-bold mb-1">Squad Team</h5>
                                    <small class="text-light opacity-75">Create a team with 4 players</small>
                                </div>
                            </div>

                            <form action="{{ route('dashboard.teams.store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="mode" value="Squad">

                                <label class="form-label text-light fw-semibold">
                                    Team Name
                                </label>

                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-secondary text-white border-secondary">
                                        <i class="bi bi-shield-fill"></i>
                                    </span>

                                    <input type="text" name="name"
                                        class="form-control bg-secondary bg-opacity-25 text-white border-secondary"
                                        placeholder="Enter your Squad team name" maxlength="100" required>
                                </div>

                                <button type="submit" class="btn btn-info text-dark w-100 fw-semibold">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Create Squad Team
                                </button>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>


        {{-- Team List --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-white fw-bold mb-0">
                <i class="bi bi-shield-check text-primary me-2"></i>
                Your Teams
            </h5>
        </div>


        @forelse ($teams as $team)

            @php
                $isCaptain = (int) $team->captain_id === (int) auth()->id();

                $memberLimit = (int) ($team->member_limit ?? ($team->mode === 'Duo' ? 2 : 4));
                $memberCount = (int) ($team->members_count ?? $team->members->count());

                $progress = $memberLimit > 0 ? min(100, ($memberCount / $memberLimit) * 100) : 0;

                $teamHasName = !empty(trim($team->name ?? ''));

                $isLocked = in_array($team->status, ['registered', 'locked']);
            @endphp

            <div class="card bg-dark border-secondary border-opacity-50 rounded-4 shadow mb-4">

                {{-- Team Header --}}
                <div class="card-header bg-secondary bg-opacity-10 border-secondary border-opacity-50 p-3 p-md-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 bg-primary bg-opacity-25 p-3">
                                <i class="bi bi-shield-fill text-primary fs-3"></i>
                            </div>

                            <div>
                                <h5 class="text-white fw-bold mb-1">
                                    {{ $team->name ?: 'Unnamed Team' }}
                                </h5>

                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="badge bg-primary">
                                        {{ $team->mode }}
                                    </span>

                                    <span class="badge bg-secondary text-white">
                                        {{ $team->game ?? 'Free Fire' }}
                                    </span>

                                    @if ($isCaptain)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-star-fill me-1"></i> Captain
                                        </span>
                                    @else
                                        <span class="badge bg-info text-dark">
                                            Member
                                        </span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <span class="badge rounded-pill bg-success px-3 py-2">
                            {{ ucfirst($team->status ?? 'Active') }}
                        </span>

                    </div>
                </div>


                <div class="card-body p-3 p-md-4">

                    {{-- Team Capacity --}}
                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-light fw-semibold">
                                <i class="bi bi-people me-1 text-primary"></i>
                                Team Members
                            </span>

                            <span class="text-white fw-bold">
                                {{ $memberCount }} / {{ $memberLimit }}
                            </span>
                        </div>

                        <div class="progress bg-secondary bg-opacity-50" style="height: 9px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progress }}%"
                                aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                            </div>
                        </div>

                    </div>


                    {{-- Member List --}}
                    <h6 class="text-white fw-bold mb-3">
                        <i class="bi bi-person-lines-fill text-primary me-2"></i>
                        Team Players
                    </h6>

                    <div class="row g-3 mb-4">

                        {{-- Captain --}}
                        @if ($team->captain)
                            <div class="col-md-6">
                                <div
                                    class="d-flex align-items-center gap-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-50 rounded-3 p-3">

                                    <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center overflow-hidden"
                                        style="width: 48px; height: 48px; flex-shrink: 0;">

                                        @if ($team->captain->avatar)
                                            <img src="{{ asset($team->captain->avatar) }}" alt="Captain"
                                                class="w-100 h-100 object-fit-cover">
                                        @else
                                            <i class="bi bi-person-fill text-primary fs-4"></i>
                                        @endif

                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="text-white fw-semibold text-truncate">
                                            {{ $team->captain->in_game_name ?? $team->captain->name }}
                                        </div>

                                        <small class="text-light opacity-75">
                                            Captain
                                        </small>

                                        @if ($team->captain->player_uid)
                                            <div class="small text-light opacity-75">
                                                UID: {{ $team->captain->player_uid }}
                                            </div>
                                        @endif
                                    </div>

                                    <i class="bi bi-patch-check-fill text-warning fs-5"></i>

                                </div>
                            </div>
                        @endif


                        {{-- Other Members --}}
                        @foreach ($team->members as $member)
                            @if ((int) $member->id === (int) $team->captain_id)
                                @continue
                            @endif

                            <div class="col-md-6">
                                <div
                                    class="d-flex align-items-center gap-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-50 rounded-3 p-3">

                                    <div class="rounded-circle bg-info bg-opacity-25 d-flex align-items-center justify-content-center overflow-hidden"
                                        style="width: 48px; height: 48px; flex-shrink: 0;">

                                        @if ($member->avatar)
                                            <img src="{{ asset($member->avatar) }}" alt="Player"
                                                class="w-100 h-100 object-fit-cover">
                                        @else
                                            <i class="bi bi-person-fill text-info fs-4"></i>
                                        @endif

                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="text-white fw-semibold text-truncate">
                                            {{ $member->in_game_name ?? $member->name }}
                                        </div>

                                        <small class="text-light opacity-75">
                                            Team Member
                                        </small>

                                        @if ($member->player_uid)
                                            <div class="small text-light opacity-75">
                                                UID: {{ $member->player_uid }}
                                            </div>
                                        @endif
                                    </div>

                                    @if ($isCaptain && !$isLocked)
                                        <form
                                            action="{{ route('dashboard.teams.members.remove', [
                                                'team' => $team->id,
                                                'user' => $member->id,
                                            ]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to remove this player?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>
                                    @endif

                                </div>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $teamType = ucfirst(strtolower($team->mode ?? 'Squad'));

                        $teamLabel = $teamType === 'Duo' ? 'Duo Team' : 'Squad Team';

                        $memberLabel = $teamType === 'Duo' ? 'Duo Partner' : 'Squad Member';
                    @endphp

                    {{-- Captain: Add Member --}}
                    @if ($isCaptain)
                        <div
                            class="border border-secondary border-opacity-50 rounded-4 p-3 p-md-4 bg-secondary bg-opacity-10">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h6 class="text-white fw-bold mb-1">
                                        <i class="bi bi-person-plus-fill text-primary me-2"></i>
                                        Add {{ $memberLabel }}
                                        <span class="badge bg-primary ms-2">
                                            {{ $teamLabel }}
                                        </span>
                                    </h6>

                                    <small class="text-light opacity-75">
                                        Search a {{ strtolower($memberLabel) }} using their Free Fire UID.
                                    </small>
                                </div>

                                @if ($isLocked)
                                    <span class="badge bg-warning text-dark">
                                        Team Locked
                                    </span>
                                @endif
                            </div>


                            @if (!$isLocked && $memberCount < $memberLimit)
                                <div class="team-search-wrapper" data-team-id="{{ $team->id }}"
                                    data-team-name="{{ $team->name ?? '' }}">

                                    <label class="form-label text-light fw-semibold">
                                        {{ $memberLabel }} Free Fire UID
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-dark text-primary border-secondary">
                                            <i class="bi bi-search"></i>
                                        </span>

                                        <input type="text"
                                            class="form-control bg-dark text-white border-secondary player-uid-search"
                                            placeholder="Enter {{ strtolower($memberLabel) }} UID..." autocomplete="off"
                                            inputmode="numeric" maxlength="20">

                                        <button type="button" class="btn btn-primary search-player-button">
                                            Search
                                        </button>
                                    </div>

                                    <small class="text-light opacity-75 d-block mt-2">
                                        Enter at least 2 digits to search players.
                                    </small>

                                    {{-- Search Results --}}
                                    <div class="player-search-results mt-2"></div>

                                    {{-- Selected Player --}}
                                    <div class="selected-player-preview mt-3"></div>

                                    {{-- Add Member Form --}}
                                    <form action="{{ route('dashboard.teams.members.add', $team->id) }}" method="POST"
                                        class="add-member-form mt-3 d-none">

                                        @csrf

                                        <input type="hidden" name="user_id" class="selected-user-id">

                                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                                            <i class="bi bi-person-plus-fill me-1"></i>
                                            Add {{ $memberLabel }} to Your {{ $teamType }}
                                        </button>
                                    </form>

                                </div>
                            @elseif ($isLocked)
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-lock-fill me-2"></i>
                                    This team is locked because it has been registered for a tournament.
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Your team is full. You cannot add more players.
                                </div>
                            @endif

                        </div>
                    @else
                        {{-- Non-captain: Leave Team --}}
                        <div class="d-flex justify-content-end">
                            <form action="{{ route('dashboard.teams.leave', $team->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to leave this team?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    Leave Team
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            </div>

        @empty

            <div class="card bg-dark border-secondary border-opacity-50 rounded-4">
                <div class="card-body text-center py-5">

                    <i class="bi bi-shield-plus text-primary" style="font-size: 55px;"></i>

                    <h5 class="text-white fw-bold mt-3">
                        You Haven't Created Any Team Yet
                    </h5>

                    <p class="text-light opacity-75 mb-0">
                        Create a Duo or Squad team to start adding players.
                    </p>

                </div>
            </div>

        @endforelse

    </div>


    {{-- Team Name Required Modal --}}
    <div class="modal fade" id="teamNameRequiredModal" tabindex="-1" aria-labelledby="teamNameRequiredModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border border-secondary">

                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold" id="teamNameRequiredModalLabel">
                        <i class="bi bi-exclamation-circle-fill text-warning me-2"></i>
                        Team Name Required
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body text-center py-4">

                    <div class="mb-3">
                        <i class="bi bi-shield-plus text-primary" style="font-size: 55px;"></i>
                    </div>

                    <h5 class="text-white fw-bold">
                        Create Your Team First!
                    </h5>

                    <p class="text-light opacity-75 mb-0">
                        Please create or select a team name before adding team members.
                        A team name is required to continue.
                    </p>

                </div>

                <div class="modal-footer border-secondary">

                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="focusTeamNameButton">
                        <i class="bi bi-plus-lg me-1"></i>
                        Create Team
                    </button>

                </div>

            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchUrl = @json(route('dashboard.teams.search-player'));

            let searchTimer = null;
            let activeController = null;
            let currentWrapper = null;

            const teamNameModalElement = document.getElementById('teamNameRequiredModal');

            const teamNameModal = teamNameModalElement ?
                new bootstrap.Modal(teamNameModalElement) :
                null;


            // Show Team Name Required Popup
            function showTeamNamePopup(wrapper) {
                currentWrapper = wrapper;
                teamNameModal?.show();
            }


            // Focus the first Team Name input after popup
            document.getElementById('focusTeamNameButton')?.addEventListener('click', function() {
                const firstTeamNameInput = document.querySelector('input[name="name"]');

                if (firstTeamNameInput) {
                    firstTeamNameInput.focus();
                    firstTeamNameInput.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });


            // Escape HTML before inserting player data
            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    } [character];
                });
            }


            // Reset selected player
            function resetSelection(wrapper) {
                wrapper.querySelector('.selected-player-preview').innerHTML = '';
                wrapper.querySelector('.selected-user-id').value = '';
                wrapper.querySelector('.add-member-form').classList.add('d-none');
            }


            // Select a player
            function selectPlayer(wrapper, player) {

                wrapper.querySelector('.player-search-results').innerHTML = '';

                wrapper.querySelector('.selected-user-id').value = player.id;

                wrapper.querySelector('.selected-player-preview').innerHTML = `
            <div class="card bg-dark border-success">
                <div class="card-body d-flex align-items-center gap-3">

                    <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center overflow-hidden"
                         style="width:48px;height:48px;flex-shrink:0;">

                        ${
                            player.avatar
                                ? `<img src="${escapeHtml(player.avatar)}"
                                                                class="w-100 h-100 object-fit-cover"
                                                                alt="Player">`
                                : `<i class="bi bi-person-fill text-primary fs-4"></i>`
                        }

                    </div>

                    <div class="flex-grow-1 overflow-hidden">
                        <div class="text-white fw-bold text-truncate">
                            ${escapeHtml(player.in_game_name || player.name)}
                        </div>

                        <small class="text-light opacity-75">
                            UID: ${escapeHtml(player.player_uid)}
                        </small>
                    </div>

                    <span class="badge bg-success">
                        Selected
                    </span>

                </div>
            </div>
        `;

                wrapper.querySelector('.add-member-form').classList.remove('d-none');
            }


            // Search players by UID
            async function searchPlayers(wrapper) {

                const input = wrapper.querySelector('.player-uid-search');
                const results = wrapper.querySelector('.player-search-results');

                const uid = input.value.trim();
                const teamId = wrapper.dataset.teamId;

                resetSelection(wrapper);

                if (!wrapper.dataset.teamName || !wrapper.dataset.teamName.trim()) {
                    showTeamNamePopup(wrapper);
                    return;
                }

                if (!/^\d+$/.test(uid) || uid.length < 2) {
                    results.innerHTML = `
                <div class="alert alert-warning mb-0">
                    Please enter at least 2 numeric UID digits.
                </div>
            `;
                    return;
                }

                if (activeController) {
                    activeController.abort();
                }

                activeController = new AbortController();

                results.innerHTML = `
            <div class="text-light py-2">
                <span class="spinner-border spinner-border-sm text-primary me-2"></span>
                Searching players...
            </div>
        `;

                try {

                    const url = new URL(searchUrl, window.location.origin);

                    url.searchParams.set('uid', uid);
                    url.searchParams.set('team_id', teamId);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: activeController.signal
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Unable to search players.');
                    }

                    const players = data.players || [];

                    if (players.length === 0) {
                        results.innerHTML = `
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        No matching players found.
                    </div>
                `;
                        return;
                    }

                    results.innerHTML = '';

                    players.forEach(function(player) {

                        const button = document.createElement('button');

                        button.type = 'button';
                        button.className = 'btn btn-dark border border-secondary w-100 text-start mb-2';

                        button.innerHTML = `
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center overflow-hidden"
                             style="width:42px;height:42px;flex-shrink:0;">

                            ${
                                player.avatar
                                    ? `<img src="${escapeHtml(player.avatar)}"
                                                                    class="w-100 h-100 object-fit-cover"
                                                                    alt="Player">`
                                    : `<i class="bi bi-person-fill text-white fs-5"></i>`
                            }

                        </div>

                        <div class="flex-grow-1 overflow-hidden">
                            <div class="text-white fw-semibold text-truncate">
                                ${escapeHtml(player.in_game_name || player.name)}
                            </div>

                            <small class="text-light opacity-75">
                                UID: ${escapeHtml(player.player_uid)}
                            </small>
                        </div>

                        <i class="bi bi-plus-circle text-primary fs-5"></i>

                    </div>
                `;

                        button.addEventListener('click', function() {
                            selectPlayer(wrapper, player);
                        });

                        results.appendChild(button);
                    });

                } catch (error) {

                    if (error.name === 'AbortError') {
                        return;
                    }

                    results.innerHTML = `
                <div class="alert alert-danger mb-0">
                    ${escapeHtml(error.message || 'Something went wrong.')}
                </div>
            `;
                }
            }


            // UID input events
            document.querySelectorAll('.team-search-wrapper').forEach(function(wrapper) {

                const input = wrapper.querySelector('.player-uid-search');
                const searchButton = wrapper.querySelector('.search-player-button');
                const addForm = wrapper.querySelector('.add-member-form');

                input.addEventListener('input', function() {

                    // Allow numbers only
                    this.value = this.value.replace(/\D/g, '');

                    resetSelection(wrapper);

                    clearTimeout(searchTimer);

                    if (!wrapper.dataset.teamName || !wrapper.dataset.teamName.trim()) {
                        showTeamNamePopup(wrapper);
                        return;
                    }

                    if (this.value.length < 2) {
                        wrapper.querySelector('.player-search-results').innerHTML = '';
                        return;
                    }

                    searchTimer = setTimeout(function() {
                        searchPlayers(wrapper);
                    }, 350);

                });


                searchButton.addEventListener('click', function() {

                    if (!wrapper.dataset.teamName || !wrapper.dataset.teamName.trim()) {
                        showTeamNamePopup(wrapper);
                        return;
                    }

                    searchPlayers(wrapper);
                });


                // Check Team Name before submitting Add Member form
                addForm.addEventListener('submit', function(event) {

                    if (!wrapper.dataset.teamName || !wrapper.dataset.teamName.trim()) {
                        event.preventDefault();
                        showTeamNamePopup(wrapper);
                        return;
                    }

                    if (!wrapper.querySelector('.selected-user-id').value) {
                        event.preventDefault();
                        alert('Please select a player first.');
                    }
                });

            });

        });
    </script>
@endpush
