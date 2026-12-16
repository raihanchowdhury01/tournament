
@extends('user.master')

@section('title', isset($result) ? 'Update Tournament Result' : 'Create Tournament Result')

@section('content')

@php
    $isEdit = isset($result);

    $oldResults = $isEdit ? [[
        'registration_id' => $result->tournament_registration_id,
        'placement' => $result->placement,
        'players' => $result->players->map(fn($p) => [
            'user_id' => $p->user_id,
            'kills' => $p->kills,
        ])->values()->all(),
    ]] : [];

    $placementPoints = [
        1 => 12, 2 => 9, 3 => 8, 4 => 7, 5 => 6,
        6 => 5, 7 => 4, 8 => 3, 9 => 2, 10 => 1,
    ];
@endphp

<div class="container-fluid px-3 px-md-4 py-4 result-create-page">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <span class="text-purple small fw-semibold text-uppercase">
                RFF Tournament / Results
            </span>

            <h3 class="text-white fw-bold mb-1">
                {{ $isEdit ? 'Update Result' : 'Create Result' }}
            </h3>

            <p class="text-secondary small mb-0">
                Enter placement and player kills.
            </p>
        </div>

        <a href="{{ route('results.index.mainPage') }}"
           class="btn btn-outline-light rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

    {{-- Errors --}}
    @if($errors->any())
        <div class="alert alert-danger rounded-3 border-0">
            <strong>Unable to save result.</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tournament Information --}}
    <div class="tournament-info-card mb-4">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

            <div>
                <span class="info-label">SELECTED TOURNAMENT</span>

                <h4 class="text-white fw-bold mt-2 mb-2">
                    {{ $tournament->title }}
                </h4>

                <div class="d-flex flex-wrap gap-2">

                    <span class="info-chip">
                        <i class="bi bi-controller me-1"></i>
                        {{ $tournament->game }}
                    </span>

                    <span class="info-chip">
                        <i class="bi bi-people me-1"></i>
                        {{ ucfirst($tournament->mode) }}
                    </span>

                    <span class="info-chip">
                        <i class="bi bi-map me-1"></i>
                        {{ $tournament->map_mode }}
                    </span>

                </div>
            </div>

            <div class="tournament-mode-icon">
                <i class="bi bi-trophy"></i>
            </div>

        </div>

    </div>

    {{-- Search and Add Participants --}}
    <div class="result-panel mb-4">

        <div class="panel-heading">
            <div>
                <h5 class="text-white fw-bold mb-1">Registered Participants</h5>
                <p class="text-secondary small mb-0">
                    Search by player name or account ID.
                </p>
            </div>

            <span class="participant-count" id="participantCount">
                0 Found
            </span>
        </div>

        <div class="p-3 p-md-4">

            <div class="search-wrapper mb-3">
                <i class="bi bi-search"></i>

                <input type="search"
                       id="playerSearch"
                       class="form-control dark-input"
                       placeholder="Search player or team..."
                       autocomplete="off">
            </div>

            <div id="participantLoading" class="text-center py-4 d-none">
                <div class="spinner-border spinner-border-sm text-purple"></div>
                <p class="text-secondary small mt-2 mb-0">
                    Loading participants...
                </p>
            </div>

            <div id="participantList" class="participant-list">

                <div class="text-center py-4 text-secondary">
                    <i class="bi bi-hourglass-split fs-3"></i>
                    <p class="small mb-0 mt-2">Loading participants...</p>
                </div>

            </div>

        </div>

    </div>

    {{-- Result Form --}}
    <form id="resultForm"
          action="{{ $isEdit
              ? route('results.update', $result->account_id)
              : route('results.store', $tournament->account_id) }}"
          method="POST">

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        <div class="result-panel">

            <div class="panel-heading">
                <div>
                    <h5 class="text-white fw-bold mb-1">
                        Result Entry
                    </h5>

                    <p class="text-secondary small mb-0">
                        Add participants and enter match scores.
                    </p>
                </div>

                <span class="result-count" id="resultCount">0 Added</span>
            </div>

            <div class="p-3 p-md-4">

                <div id="emptyResults" class="empty-result text-center py-5">

                    <div class="empty-icon mx-auto mb-3">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <h6 class="text-white fw-bold">
                        No Participants Added
                    </h6>

                    <p class="text-secondary small mb-0">
                        Select participants from above to start entering results.
                    </p>

                </div>

                <div id="resultEntries"></div>

            </div>

        </div>

        {{-- Live Summary --}}
        <div class="result-summary mt-4">

            <div class="row g-3 align-items-center">

                <div class="col-4">
                    <div class="summary-item">
                        <small>Participants</small>
                        <strong id="summaryParticipants">0</strong>
                    </div>
                </div>

                <div class="col-4">
                    <div class="summary-item">
                        <small>Total Kills</small>
                        <strong id="summaryKills">0</strong>
                    </div>
                </div>

                <div class="col-4">
                    <div class="summary-item">
                        <small>Total Points</small>
                        <strong class="text-purple" id="summaryPoints">0</strong>
                    </div>
                </div>

            </div>

            <div class="mt-3">
                <button type="submit"
                        id="submitResult"
                        class="btn btn-purple w-100 py-3 rounded-3 fw-bold">

                    <i class="bi bi-cloud-check me-2"></i>

                    {{ $isEdit ? 'Update Tournament Result' : 'Save Tournament Results' }}

                </button>
            </div>

            <p class="text-secondary small text-center mt-3 mb-0">
                <i class="bi bi-shield-check me-1"></i>
                Results will be published after successful submission.
            </p>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const mode = @json(strtolower($tournament->mode));

    const playersUrl = @json(route(
        'results.players',
        $tournament->account_id
    ));

    const isEdit = @json($isEdit);

    const oldResults = @json($oldResults);

    const csrfToken = @json(csrf_token());

    const placementPoints = {
        1: 12, 2: 9, 3: 8, 4: 7, 5: 6,
        6: 5, 7: 4, 8: 3, 9: 2, 10: 1
    };

    const playerSearch = document.getElementById('playerSearch');
    const participantList = document.getElementById('participantList');
    const participantLoading = document.getElementById('participantLoading');
    const resultEntries = document.getElementById('resultEntries');
    const emptyResults = document.getElementById('emptyResults');
    const resultForm = document.getElementById('resultForm');

    let participants = [];
    let addedRegistrations = new Set();

    let searchTimer = null;
    let requestController = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function formatPoints(placement) {
        return placementPoints[placement] || 0;
    }

    function getModeLabel() {
        return mode.charAt(0).toUpperCase() + mode.slice(1);
    }

    /*
    |--------------------------------------------------------------------------
    | Fetch Participants
    |--------------------------------------------------------------------------
    */

    async function loadParticipants(search = '') {

        if (requestController) {
            requestController.abort();
        }

        requestController = new AbortController();

        participantLoading.classList.remove('d-none');
        participantList.innerHTML = '';

        try {

            const url = new URL(playersUrl, window.location.origin);

            if (search) {
                url.searchParams.set('search', search);
            }

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: requestController.signal
            });

            if (!response.ok) {
                throw new Error('Unable to load participants.');
            }

            const data = await response.json();

            participants = data.participants || [];

            renderParticipants();

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            participantList.innerHTML = `
                <div class="alert alert-danger">
                    ${escapeHtml(error.message)}
                </div>
            `;

        } finally {
            participantLoading.classList.add('d-none');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Render Participants
    |--------------------------------------------------------------------------
    */

    function renderParticipants() {

        const filtered = participants.filter(item =>
            !addedRegistrations.has(String(item.registration_id))
        );

        document.getElementById('participantCount').textContent =
            `${filtered.length} Found`;

        if (!filtered.length) {

            participantList.innerHTML = `
                <div class="text-center py-4">
                    <i class="bi bi-person-x text-secondary fs-2"></i>
                    <p class="text-secondary small mt-2 mb-0">
                        No available participants found.
                    </p>
                </div>
            `;

            return;
        }

        participantList.innerHTML = filtered.map(item => {

            const teamName = item.team_name || 'Individual Player';

            const playerNames = item.players
                .map(player => escapeHtml(player.name))
                .join(', ');

            return `
                <div class="participant-card">

                    <div class="participant-info">

                        <div class="participant-avatar">
                            <i class="bi ${mode === 'solo'
                                ? 'bi-person'
                                : 'bi-people'}"></i>
                        </div>

                        <div class="min-width-0">

                            <div class="text-white fw-semibold text-break">
                                ${escapeHtml(teamName)}
                            </div>

                            <div class="text-secondary small text-break">
                                ${playerNames}
                            </div>

                            <div class="text-purple small mt-1">
                                ${item.players.length} Player(s)
                            </div>

                        </div>

                    </div>

                    <button type="button"
                            class="btn btn-sm btn-add"
                            data-registration="${item.registration_id}">

                        <i class="bi bi-plus-lg me-1"></i>
                        Add

                    </button>

                </div>
            `;

        }).join('');
    }

    /*
    |--------------------------------------------------------------------------
    | Add Participant to Result
    |--------------------------------------------------------------------------
    */

    function addParticipant(registrationId) {

        const item = participants.find(
            p => String(p.registration_id) === String(registrationId)
        );

        if (!item || addedRegistrations.has(String(registrationId))) {
            return;
        }

        addedRegistrations.add(String(registrationId));

        const index = addedRegistrations.size - 1;

        const playerInputs = item.players.map((player, playerIndex) => {

            return `
                <div class="player-kill-row">

                    <div class="player-kill-info">

                        <div class="player-number">
                            ${playerIndex + 1}
                        </div>

                        <div class="min-width-0">
                            <div class="text-white fw-semibold text-break">
                                ${escapeHtml(player.name)}
                            </div>

                            <small class="text-secondary">
                                ${escapeHtml(player.account_id || '')}
                            </small>
                        </div>

                    </div>

                    <div class="kill-input-wrapper">

                        <label>Kill</label>

                        <input type="number"
                               min="0"
                               step="1"
                               required
                               class="form-control dark-input kill-input"
                               name="results[${index}][players][${playerIndex}][kills]"
                               value="0">

                        <input type="hidden"
                               name="results[${index}][players][${playerIndex}][user_id]"
                               value="${player.id}">

                    </div>

                </div>
            `;

        }).join('');

        const card = document.createElement('div');

        card.className = 'result-entry-card mb-3';

        card.dataset.registration = registrationId;

        card.innerHTML = `

            <input type="hidden"
                   name="results[${index}][registration_id]"
                   value="${item.registration_id}">

            <div class="entry-card-heading">

                <div class="d-flex align-items-center gap-2 min-width-0">

                    <div class="entry-icon">
                        <i class="bi ${mode === 'solo'
                            ? 'bi-person'
                            : 'bi-people'}"></i>
                    </div>

                    <div class="min-width-0">

                        <h6 class="text-white fw-bold mb-1 text-break">
                            ${escapeHtml(item.team_name || item.players[0]?.name || 'Player')}
                        </h6>

                        <small class="text-secondary">
                            Registration #${item.registration_id}
                        </small>

                    </div>

                </div>

                <button type="button"
                        class="btn btn-remove remove-entry"
                        aria-label="Remove participant">

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>

            <div class="placement-section">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <label class="text-white fw-semibold">
                        Placement Position
                    </label>

                    <span class="text-secondary small">
                        Placement Points:
                        <strong class="text-purple placement-preview">12</strong>
                    </span>

                </div>

                <select name="results[${index}][placement]"
                        class="form-select dark-input placement-input"
                        required>

                    ${Array.from({length: 30}, (_, i) => {

                        const position = i + 1;

                        return `
                            <option value="${position}" ${position === 1 ? 'selected' : ''}>
                                ${position}${position === 1 ? 'st' :
                                    position === 2 ? 'nd' :
                                    position === 3 ? 'rd' : 'th'} Position
                            </option>
                        `;

                    }).join('')}

                </select>

            </div>

            <div class="player-kill-section">

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <span class="text-white fw-semibold">
                        Player Kills
                    </span>

                    <span class="text-secondary small">
                        ${item.players.length} Players
                    </span>

                </div>

                ${playerInputs}

            </div>

            <div class="entry-total">

                <div>
                    <small>Team Total Kills</small>
                    <strong class="entry-kills">0</strong>
                </div>

                <div>
                    <small>Kill Points</small>
                    <strong class="entry-kill-points">0</strong>
                </div>

                <div>
                    <small>Total Points</small>
                    <strong class="text-purple entry-points">12</strong>
                </div>

            </div>
        `;

        resultEntries.appendChild(card);

        renderParticipants();

        updateSummary();
        calculateEntry(card);
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate Individual and Team Scores
    |--------------------------------------------------------------------------
    */

    function calculateEntry(card) {

        const placement = Number(
            card.querySelector('.placement-input').value
        );

        const placementScore = formatPoints(placement);

        const killInputs = [
            ...card.querySelectorAll('.kill-input')
        ];

        const totalKills = killInputs.reduce(
            (total, input) => total + Math.max(0, Number(input.value) || 0),
            0
        );

        const totalPoints = placementScore + totalKills;

        card.querySelector('.placement-preview').textContent =
            placementScore;

        card.querySelector('.entry-kills').textContent =
            totalKills;

        card.querySelector('.entry-kill-points').textContent =
            totalKills;

        card.querySelector('.entry-points').textContent =
            totalPoints;

        killInputs.forEach(input => {

            const row = input.closest('.player-kill-row');

            const kills = Math.max(0, Number(input.value) || 0);

            const individualPlacement = mode === 'solo'
                ? placementScore
                : 0;

            const individualPoints = kills + individualPlacement;

            let preview = row.querySelector('.individual-points');

            if (!preview) {

                preview = document.createElement('small');

                preview.className = 'individual-points text-purple';

                row.querySelector('.kill-input-wrapper').appendChild(preview);
            }

            preview.textContent = `${individualPoints} pts`;

        });

        updateSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Summary Calculation
    |--------------------------------------------------------------------------
    */

    function updateSummary() {

        const cards = [...resultEntries.querySelectorAll('.result-entry-card')];

        let totalKills = 0;
        let totalPoints = 0;

        cards.forEach(card => {

            totalKills += Number(
                card.querySelector('.entry-kills').textContent
            ) || 0;

            totalPoints += Number(
                card.querySelector('.entry-points').textContent
            ) || 0;

        });

        document.getElementById('summaryParticipants').textContent =
            cards.length;

        document.getElementById('summaryKills').textContent =
            totalKills;

        document.getElementById('summaryPoints').textContent =
            totalPoints;

        document.getElementById('resultCount').textContent =
            `${cards.length} Added`;

        emptyResults.classList.toggle('d-none', cards.length > 0);
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Participant
    |--------------------------------------------------------------------------
    */

    function removeParticipant(card) {

        const registrationId = card.dataset.registration;

        addedRegistrations.delete(String(registrationId));

        card.remove();

        /*
         * Reindex input names after removing a card.
         */

        [...resultEntries.querySelectorAll('.result-entry-card')]
            .forEach((entry, index) => {

                entry.querySelectorAll('[name]').forEach(input => {

                    input.name = input.name.replace(
                        /^results\[\d+\]/,
                        `results[${index}]`
                    );

                });

            });

        renderParticipants();

        updateSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    */

    playerSearch.addEventListener('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            loadParticipants(this.value.trim());
        }, 350);

    });

    participantList.addEventListener('click', function (event) {

        const button = event.target.closest('[data-registration]');

        if (!button) {
            return;
        }

        addParticipant(button.dataset.registration);

    });

    resultEntries.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-entry');

        if (!removeButton) {
            return;
        }

        const card = removeButton.closest('.result-entry-card');

        removeParticipant(card);

    });

    resultEntries.addEventListener('input', function (event) {

        const card = event.target.closest('.result-entry-card');

        if (!card) {
            return;
        }

        if (event.target.classList.contains('kill-input')) {
            calculateEntry(card);
        }

    });

    resultEntries.addEventListener('change', function (event) {

        const card = event.target.closest('.result-entry-card');

        if (!card) {
            return;
        }

        if (event.target.classList.contains('placement-input')) {
            calculateEntry(card);
        }

    });

    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    resultForm.addEventListener('submit', function (event) {

        const cards = [
            ...resultEntries.querySelectorAll('.result-entry-card')
        ];

        if (!cards.length) {

            event.preventDefault();

            alert('Please add at least one participant.');

            return;
        }

        const placements = cards.map(card =>
            Number(card.querySelector('.placement-input').value)
        );

        if (new Set(placements).size !== placements.length) {

            event.preventDefault();

            alert('Two participants cannot have the same placement.');

            return;
        }

        const button = document.getElementById('submitResult');

        button.disabled = true;

        button.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Saving Results...
        `;

    });

    /*
    |--------------------------------------------------------------------------
    | Load Existing Results in Edit Mode
    |--------------------------------------------------------------------------
    */

    async function initialize() {

        await loadParticipants();

        if (!isEdit || !oldResults.length) {
            return;
        }

        const old = oldResults[0];

        const participant = participants.find(
            p => Number(p.registration_id) === Number(old.registration_id)
        );

        if (!participant) {
            alert('Existing registered participants could not be loaded.');
            return;
        }

        addParticipant(old.registration_id);

        const card = resultEntries.querySelector(
            `[data-registration="${old.registration_id}"]`
        );

        if (!card) {
            return;
        }

        card.querySelector('.placement-input').value = old.placement;

        old.players.forEach(oldPlayer => {

            const input = [...card.querySelectorAll('.kill-input')]
                .find(killInput => {

                    const hidden = killInput.parentElement.querySelector(
                        'input[type="hidden"]'
                    );

                    return Number(hidden.value) === Number(oldPlayer.user_id);
                });

            if (input) {
                input.value = oldPlayer.kills;
            }

        });

        calculateEntry(card);
    }

    initialize();

});
</script>

<style>
    .result-create-page {
        color: #fff;
    }

    .text-purple {
        color: #a78bfa !important;
    }

    .tournament-info-card,
    .result-panel,
    .result-summary {
        background: #121219;
        border: 1px solid #292936;
        border-radius: 15px;
    }

    .tournament-info-card {
        padding: 22px;
        border-left: 3px solid #8b5cf6;
    }

    .info-label {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        color: #a78bfa;
    }

    .info-chip {
        display: inline-flex;
        align-items: center;
        background: #22222e;
        border: 1px solid #353545;
        border-radius: 7px;
        padding: 6px 10px;
        color: #d1d5db;
        font-size: 12px;
    }

    .tournament-mode-icon {
        width: 55px;
        height: 55px;
        display: grid;
        place-items: center;
        background: #8b5cf622;
        color: #a78bfa;
        border-radius: 13px;
        font-size: 25px;
    }

    .panel-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #292936;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .participant-count,
    .result-count {
        color: #c4b5fd;
        background: #8b5cf622;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .search-wrapper {
        position: relative;
    }

    .search-wrapper i {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        color: #9ca3af;
        z-index: 2;
    }

    .dark-input {
        background-color: #1b1b26 !important;
        border: 1px solid #363646 !important;
        color: #fff !important;
        border-radius: 9px;
        min-height: 45px;
    }

    .search-wrapper .dark-input {
        padding-left: 43px;
    }

    .dark-input:focus {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 3px #8b5cf622 !important;
    }

    .dark-input option {
        background: #191922;
        color: white;
    }

    .dark-input::placeholder {
        color: #777784;
    }

    .participant-list {
        display: grid;
        gap: 9px;
    }

    .participant-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: #191922;
        border: 1px solid #30303d;
        border-radius: 11px;
        padding: 12px;
    }

    .participant-info,
    .player-kill-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .participant-avatar,
    .entry-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: grid;
        place-items: center;
        background: #8b5cf622;
        color: #a78bfa;
        border-radius: 10px;
        font-size: 18px;
    }

    .btn-add {
        background: #8b5cf6;
        color: white;
        border: 1px solid #8b5cf6;
        border-radius: 8px;
        white-space: nowrap;
    }

    .btn-add:hover {
        background: #7c3aed;
        color: white;
    }

    .result-entry-card {
        background: #191922;
        border: 1px solid #363646;
        border-radius: 13px;
        overflow: hidden;
    }

    .entry-card-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        border-bottom: 1px solid #30303d;
    }

    .btn-remove {
        width: 35px;
        height: 35px;
        color: #f87171;
        background: #ef444418;
        border: 1px solid #ef444433;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .placement-section,
    .player-kill-section {
        padding: 16px;
        border-bottom: 1px solid #30303d;
    }

    .player-kill-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #121219;
        border: 1px solid #30303d;
        border-radius: 10px;
        padding: 11px;
        margin-bottom: 9px;
    }

    .player-number {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        background: #292936;
        color: #c4b5fd;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        flex-shrink: 0;
    }

    .kill-input-wrapper {
        width: 95px;
        flex-shrink: 0;
    }

    .kill-input-wrapper label {
        display: block;
        font-size: 10px;
        color: #9ca3af;
        margin-bottom: 4px;
    }

    .individual-points {
        display: block;
        text-align: right;
        margin-top: 4px;
        font-size: 10px;
        font-weight: 700;
    }

    .entry-total {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        padding: 15px;
        background: #15151e;
    }

    .entry-total div,
    .summary-item {
        text-align: center;
    }

    .entry-total small,
    .summary-item small {
        display: block;
        color: #9ca3af;
        font-size: 10px;
    }

    .entry-total strong {
        display: block;
        color: white;
        font-size: 19px;
        margin-top: 4px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: #8b5cf622;
        color: #a78bfa;
        font-size: 28px;
    }

    .result-summary {
        padding: 20px;
        position: sticky;
        bottom: 10px;
        z-index: 10;
        box-shadow: 0 -5px 25px #00000055;
    }

    .summary-item strong {
        display: block;
        color: #fff;
        font-size: 22px;
        margin-top: 5px;
    }

    .btn-purple {
        background: #8b5cf6;
        color: white;
        border: 1px solid #8b5cf6;
        transition: .2s;
    }

    .btn-purple:hover {
        background: #7c3aed;
        border-color: #7c3aed;
        color: white;
    }

    .btn-purple:disabled {
        opacity: .7;
    }

    .min-width-0 {
        min-width: 0;
    }

    @media(max-width:575.98px) {

        .tournament-info-card {
            padding: 16px;
        }

        .panel-heading {
            padding: 15px;
        }

        .participant-card {
            padding: 10px;
        }

        .participant-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
        }

        .entry-card-heading,
        .placement-section,
        .player-kill-section {
            padding: 12px;
        }

        .kill-input-wrapper {
            width: 78px;
        }

        .player-kill-row {
            padding: 9px;
            gap: 6px;
        }

        .entry-total {
            padding: 12px 5px;
        }

        .entry-total strong {
            font-size: 17px;
        }

        .result-summary {
            padding: 15px 12px;
            bottom: 5px;
        }

        .summary-item strong {
            font-size: 19px;
        }
    }
</style>

@endsection