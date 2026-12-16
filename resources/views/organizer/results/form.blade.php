
@extends('user.master')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-white fw-bold mb-1">Submit Tournament Results</h3>
            <p class="text-secondary mb-0">{{ $tournament->title }}</p>
        </div>

        <a href="{{ url()->previous() }}" class="btn btn-outline-light">Back</a>
    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tournament Information --}}
    <div class="card bg-dark border-secondary mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-secondary">Tournament</small>
                    <h6 class="text-white">{{ $tournament->title }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Mode</small>
                    <h6 class="text-white text-uppercase">{{ $tournament->mode }}</h6>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Tournament ID</small>
                    <h6 class="text-white">{{ $tournament->account_id }}</h6>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Form --}}
    <form action="{{ route('organizer.results.store', $tournament->account_id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="resultForm">

        @csrf

        <div id="resultContainer"></div>

        <div class="d-flex flex-wrap gap-2 mt-4">

            <button type="button" class="btn btn-outline-primary" id="addResultBtn">
                <i class="bi bi-plus-circle me-1"></i> Add Result
            </button>

            <button type="submit" class="btn btn-primary ms-auto" id="submitAllBtn">
                <i class="bi bi-check-circle me-1"></i> Submit All Results
            </button>

        </div>
    </form>

</div>

{{-- Result Template --}}
<template id="resultTemplate">

    <div class="card bg-dark border-secondary mb-4 result-card">

        <div class="card-header border-secondary d-flex justify-content-between align-items-center">

            <h5 class="text-white mb-0 result-heading">Result</h5>

            <button type="button" class="btn btn-sm btn-outline-danger remove-result">
                <i class="bi bi-trash"></i> Remove
            </button>

        </div>

        <div class="card-body">

            {{-- Player / Team Search --}}
            <div class="mb-3 position-relative">

                <label class="form-label text-white search-label"></label>

                <input type="text"
                       class="form-control result-search"
                       placeholder="Type at least 2 letters..."
                       autocomplete="off">

                <div class="suggestion-box list-group position-absolute w-100"
                     style="z-index:1000; display:none;"></div>

                <input type="hidden" class="registration-id">

                <div class="selected-info mt-3"></div>

            </div>

            {{-- Placement --}}
            <div class="row g-3 mb-4">

                <div class="col-md-6">

                    <label class="form-label text-white">Placement</label>

                    <select class="form-select placement-select" required>
                        <option value="">Select Placement</option>

                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">
                                {{ $i }}{{ $i === 1 ? 'st' : ($i === 2 ? 'nd' : ($i === 3 ? 'rd' : 'th')) }} Place
                            </option>
                        @endfor
                    </select>

                </div>

                <div class="col-md-6">
                    <label class="form-label text-white">Placement Points</label>

                    <input type="number"
                           class="form-control placement-points"
                           readonly>
                </div>

            </div>

            {{-- Players --}}
            <div class="player-container">
                <div class="text-secondary text-center py-3 empty-player-message">
                    Search and select a registered player/team.
                </div>
            </div>

            {{-- Total --}}
            <div class="card bg-black border-secondary mt-4">

                <div class="card-body">

                    <div class="row text-center g-3">

                        <div class="col-4">
                            <small class="text-secondary">Total Kills</small>
                            <h4 class="text-white total-kills">0</h4>
                        </div>

                        <div class="col-4">
                            <small class="text-secondary">Kill Points</small>
                            <h4 class="text-white total-kill-points">0</h4>
                        </div>

                        <div class="col-4">
                            <small class="text-secondary">Total Points</small>
                            <h4 class="text-primary total-points">0</h4>
                        </div>

                    </div>

                </div>
            </div>

            {{-- Images --}}
            <div class="mt-4">

                <label class="form-label text-white">
                    Proof Images
                    @if(strtolower($tournament->mode) === 'solo')
                        <span class="text-danger">*</span>
                    @else
                        <small class="text-secondary">(Optional)</small>
                    @endif
                </label>

                <input type="file"
                       class="form-control result-images"
                       accept="image/jpeg,image/png,image/webp"
                       multiple
                       @if(strtolower($tournament->mode) === 'solo') required @endif>

                <small class="text-secondary">
                    JPG, JPEG, PNG, WEBP. Maximum 5MB per image.
                </small>

                <div class="image-preview d-flex flex-wrap gap-3 mt-3"></div>

            </div>

        </div>
    </div>

</template>

@endsection

@push('styles')
<style>
    .result-card {
        border-radius: 14px;
    }

    .suggestion-box {
        max-height: 300px;
        overflow-y: auto;
        background: #171717;
    }

    .suggestion-item {
        background: #171717;
        color: #fff;
        border-color: #343434;
        cursor: pointer;
        padding: 12px;
    }

    .suggestion-item:hover {
        background: #29203d;
        color: #fff;
    }

    .selected-info,
    .player-row {
        background: #171717;
        border: 1px solid #343434;
        border-radius: 10px;
        padding: 15px;
    }

    .player-row {
        margin-bottom: 12px;
    }

    .image-preview-item {
        position: relative;
        width: 115px;
        height: 105px;
    }

    .image-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #555;
    }

    .remove-image {
        position: absolute;
        top: -8px;
        right: -8px;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        padding: 0;
    }

    .player-uid {
        font-size: 12px;
        color: #aaa;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('resultContainer');
    const template = document.getElementById('resultTemplate');
    const addButton = document.getElementById('addResultBtn');
    const form = document.getElementById('resultForm');

    const mode = @json(strtolower($tournament->mode));

    const searchUrl = @json(
        route('organizer.results.players', $tournament->account_id)
    );

    const placementMap = {
        1: 12,
        2: 9,
        3: 8,
        4: 7,
        5: 6,
        6: 5,
        7: 4,
        8: 3,
        9: 2,
        10: 1
    };

    let resultCounter = 0;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    // Add Result
    function addResult() {

        const index = resultCounter++;

        const fragment = template.content.cloneNode(true);
        const card = fragment.querySelector('.result-card');

        card.dataset.index = index;

        card.querySelector('.registration-id').name =
            `results[${index}][registration_id]`;

        card.querySelector('.placement-select').name =
            `results[${index}][placement]`;

        card.querySelector('.result-images').name =
            `results[${index}][images][]`;

        card.querySelector('.search-label').textContent =
            `Search Registered ${mode === 'solo' ? 'Player' : 'Team'}`;

        container.appendChild(fragment);

        setupCard(card);
        updateHeadings();
    }

    // Update Headings
    function updateHeadings() {
        container.querySelectorAll('.result-card').forEach((card, index) => {
            card.querySelector('.result-heading').textContent =
                `Result #${index + 1}`;
        });
    }

    // Initialize Result Card
    function setupCard(card) {

        const searchInput = card.querySelector('.result-search');
        const suggestionBox = card.querySelector('.suggestion-box');
        const registrationInput = card.querySelector('.registration-id');
        const playerContainer = card.querySelector('.player-container');

        let searchTimer = null;
        let searchRequest = 0;

        // Search
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimer);

            const search = this.value.trim();

            registrationInput.value = '';
            suggestionBox.innerHTML = '';
            suggestionBox.style.display = 'none';

            playerContainer.innerHTML = `
                <div class="text-secondary text-center py-3">
                    Search and select a registered ${mode === 'solo' ? 'player' : 'team'}.
                </div>
            `;

            card.querySelector('.selected-info').innerHTML = '';
            calculateResult(card);

            if (search.length < 2) return;

            searchTimer = setTimeout(async () => {

                const requestNumber = ++searchRequest;

                try {

                    const response = await fetch(
                        searchUrl + '?search=' + encodeURIComponent(search),
                        {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );

                    if (!response.ok) throw new Error('Search failed');

                    const data = await response.json();

                    if (requestNumber !== searchRequest) return;

                    suggestionBox.innerHTML = '';

                    if (!Array.isArray(data) || data.length === 0) {

                        suggestionBox.innerHTML = `
                            <div class="list-group-item suggestion-item">
                                No registered ${mode === 'solo' ? 'players' : 'teams'} found.
                            </div>
                        `;

                    } else {

                        data.forEach(item => {

                            const button = document.createElement('button');

                            button.type = 'button';
                            button.className =
                                'list-group-item list-group-item-action suggestion-item';

                            const captain = item.captain;

                            button.innerHTML = `
                                <div class="fw-bold">${escapeHtml(item.name)}</div>

                                ${
                                    mode !== 'solo' && captain
                                    ? `<small class="text-secondary">
                                        Captain: ${escapeHtml(captain.in_game_name)}
                                       </small>`
                                    : `<small class="text-secondary">
                                        ${escapeHtml(item.players?.[0]?.in_game_name)}
                                       </small>`
                                }

                                <small class="d-block text-secondary">
                                    Account: ${escapeHtml(item.account_id)}
                                </small>
                            `;

                            button.addEventListener('click', () => {

                                selectRegistration(card, item);

                                searchInput.value = item.name;
                                suggestionBox.style.display = 'none';

                            });

                            suggestionBox.appendChild(button);

                        });
                    }

                    suggestionBox.style.display = 'block';

                } catch (error) {

                    suggestionBox.innerHTML = `
                        <div class="list-group-item text-danger">
                            Unable to load registered players.
                        </div>
                    `;

                    suggestionBox.style.display = 'block';
                }

            }, 300);
        });

        // Close suggestions
        document.addEventListener('click', function (event) {
            if (!card.contains(event.target)) {
                suggestionBox.style.display = 'none';
            }
        });

        // Placement
        card.querySelector('.placement-select').addEventListener('change', () => {
            calculateResult(card);
        });

        // Remove Result
        card.querySelector('.remove-result').addEventListener('click', () => {
            card.remove();
            updateHeadings();
        });

        // Image Preview
        const imageInput = card.querySelector('.result-images');

        imageInput.addEventListener('change', function () {

            const preview = card.querySelector('.image-preview');
            preview.innerHTML = '';

            const files = Array.from(this.files);

            if (files.some(file => file.size > 5 * 1024 * 1024)) {
                alert('Each image must be maximum 5MB.');
                this.value = '';
                return;
            }

            if (files.some(file => ![
                'image/jpeg',
                'image/png',
                'image/webp'
            ].includes(file.type))) {
                alert('Only JPG, PNG and WEBP images are allowed.');
                this.value = '';
                return;
            }

            files.forEach(file => {

                const reader = new FileReader();

                reader.onload = function (event) {

                    const wrapper = document.createElement('div');
                    wrapper.className = 'image-preview-item';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.alt = 'Proof preview';

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'btn btn-danger btn-sm remove-image';
                    removeButton.textContent = '×';

                    removeButton.addEventListener('click', () => {
                        removeImage(imageInput, file);
                        wrapper.remove();
                    });

                    wrapper.appendChild(img);
                    wrapper.appendChild(removeButton);

                    preview.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        });
    }

    // Remove Individual Image
    function removeImage(input, targetFile) {

        const dataTransfer = new DataTransfer();

        Array.from(input.files).forEach(file => {

            const sameFile =
                file.name === targetFile.name &&
                file.size === targetFile.size &&
                file.lastModified === targetFile.lastModified;

            if (!sameFile) {
                dataTransfer.items.add(file);
            }
        });

        input.files = dataTransfer.files;
    }

    // Select Player / Team
    function selectRegistration(card, item) {

        const index = card.dataset.index;

        const registrationInput = card.querySelector('.registration-id');
        const playerContainer = card.querySelector('.player-container');
        const selectedInfo = card.querySelector('.selected-info');

        if (!Array.isArray(item.players) || item.players.length === 0) {
            alert('No players found for this registration.');
            return;
        }

        registrationInput.value = item.registration_id;

        selectedInfo.innerHTML = `
            <h6 class="text-white mb-2">${escapeHtml(item.name)}</h6>

            <small class="text-secondary">
                Registration ID: ${escapeHtml(item.registration_account_id)}
            </small>

            ${
                mode !== 'solo' && item.captain
                ? `<div class="mt-2 text-success">
                    Captain: ${escapeHtml(item.captain.name)}
                    (${escapeHtml(item.captain.in_game_name)})
                   </div>
                   <small class="text-secondary">
                    UID: ${escapeHtml(item.captain.player_uid)}
                   </small>`
                : ''
            }
        `;

        playerContainer.innerHTML = '';

        // IMPORTANT: Use sequential player index in input names.
        item.players.forEach((player, playerIndex) => {

            const row = document.createElement('div');
            row.className = 'player-row';

            const playerName = player.in_game_name || player.name || 'Unknown';

            row.innerHTML = `

                <div class="row align-items-center g-3">

                    <div class="col-md-6">

                        <h6 class="text-white mb-1">
                            ${escapeHtml(playerName)}
                        </h6>

                        <div class="small text-secondary">
                            ${escapeHtml(player.name)}
                        </div>

                        <div class="player-uid">
                            UID: ${escapeHtml(player.player_uid || 'N/A')}
                        </div>

                        ${
                            player.role === 'captain'
                            ? '<span class="badge bg-success mt-1">Captain</span>'
                            : ''
                        }

                    </div>

                    <div class="col-md-6">

                        <label class="form-label text-white">Kills</label>

                        <input
                            type="number"
                            class="form-control player-kills"
                            name="results[${index}][players][${playerIndex}][user_id]"
                            value="${Number(player.id)}"
                            hidden
                        >

                        <input
                            type="number"
                            class="form-control player-kills-value"
                            name="results[${index}][players][${playerIndex}][kills]"
                            min="0"
                            step="1"
                            inputmode="numeric"
                            required
                        >

                    </div>

                </div>
            `;

            playerContainer.appendChild(row);
        });

        playerContainer.querySelectorAll('.player-kills-value').forEach(input => {

            input.addEventListener('input', () => {
                calculateResult(card);
            });

            input.addEventListener('change', () => {

                if (input.value === '' || !Number.isInteger(Number(input.value)) || Number(input.value) < 0) {
                    input.value = '0';
                }

                calculateResult(card);
            });
        });

        calculateResult(card);
    }

    // Calculate Points
    function calculateResult(card) {

        let kills = 0;

        card.querySelectorAll('.player-kills-value').forEach(input => {

            const value = Number(input.value);

            if (Number.isInteger(value) && value >= 0) {
                kills += value;
            }
        });

        const placement = parseInt(
            card.querySelector('.placement-select').value
        ) || 0;

        const placementScore = placementMap[placement] || 0;

        card.querySelector('.placement-points').value = placementScore;
        card.querySelector('.total-kills').textContent = kills;
        card.querySelector('.total-kill-points').textContent = kills;
        card.querySelector('.total-points').textContent = kills + placementScore;
    }

    // Validate Before Submit
    form.addEventListener('submit', function (event) {

        const cards = container.querySelectorAll('.result-card');

        if (cards.length === 0) {
            event.preventDefault();
            alert('Please add at least one result.');
            return;
        }

        let valid = true;

        cards.forEach(card => {

            const registration = card.querySelector('.registration-id').value;
            const placement = card.querySelector('.placement-select').value;
            const players = card.querySelectorAll('.player-kills-value');
            const images = card.querySelector('.result-images');

            if (!registration || !placement || players.length === 0) {
                valid = false;
            }

            players.forEach(input => {

                const value = input.value;

                if (
                    value.trim() === '' ||
                    !Number.isInteger(Number(value)) ||
                    Number(value) < 0
                ) {
                    valid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (mode === 'solo' && images.files.length === 0) {
                valid = false;
            }
        });

        if (!valid) {
            event.preventDefault();
            alert('Please select registrations, placement, valid integer kills and required proof images.');
            return;
        }

        if (!confirm(`Submit all ${cards.length} results?`)) {
            event.preventDefault();
            return;
        }

        document.getElementById('submitAllBtn').disabled = true;
        document.getElementById('submitAllBtn').innerHTML = 'Submitting...';
    });

    // First Result
    addResult();

    // Add Another Result
    addButton.addEventListener('click', addResult);

});
</script>
@endpush
