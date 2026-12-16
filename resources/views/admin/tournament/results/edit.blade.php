
@extends('admin.master')

@section('content')

<div class="container-fluid py-3">

    <div class="card bg-dark border-secondary mb-4">

        {{-- Header --}}
        <div class="card-header border-secondary p-3">

            <h5 class="text-white mb-1">
                <i class="bi bi-pencil-square"></i>
                Edit Tournament Result
            </h5>

            <small class="text-secondary">
                {{ $matchResult->tournament_title }}
                | Result ID: {{ $matchResult->account_id }}
            </small>

        </div>

        <div class="card-body">

            {{-- Validation Errors --}}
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

            {{-- Update Form --}}
            <form
                action="{{ route('admin.results.update', $matchResult->id) }}"
                method="POST"
                id="resultUpdateForm"
            >

                @csrf
                @method('PUT')

                {{-- Main Result --}}
                <h6 class="text-info mb-3">
                    <i class="bi bi-trophy"></i>
                    Main Result Information
                </h6>

                <div class="row g-3">

                    {{-- Placement --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Placement
                        </label>

                        <input
                            type="number"
                            name="placement"
                            id="placement"
                            min="1"
                            max="100"
                            class="form-control bg-dark text-white border-secondary"
                            value="{{ old('placement', $matchResult->placement) }}"
                            required
                        >

                    </div>

                    {{-- Total Kills --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Total Kills
                        </label>

                        <input
                            type="number"
                            id="mainTotalKills"
                            class="form-control bg-dark text-white border-secondary"
                            value="{{ $matchResult->total_kills }}"
                            readonly
                        >

                    </div>

                    {{-- Total Kill Points --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Total Kill Points
                        </label>

                        <input
                            type="number"
                            id="mainKillPoints"
                            class="form-control bg-dark text-white border-secondary"
                            value="{{ $matchResult->kill_points }}"
                            readonly
                        >

                    </div>

                    {{-- Placement Points --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Placement Points
                        </label>

                        <input
                            type="number"
                            id="mainPlacementPoints"
                            class="form-control bg-dark text-white border-secondary"
                            value="{{ $matchResult->placement_points }}"
                            readonly
                        >

                    </div>

                    {{-- Total Points --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Total Points
                        </label>

                        <input
                            type="number"
                            id="mainTotalPoints"
                            class="form-control bg-dark text-white border-secondary"
                            value="{{ $matchResult->total_points }}"
                            readonly
                        >

                    </div>

                    {{-- Winner --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Winner Status
                        </label>

                        <div class="form-control bg-dark border-secondary">

                            <span
                                id="winnerStatus"
                                class="{{ old('placement', $matchResult->placement) == 1 ? 'text-success' : 'text-secondary' }}"
                            >
                                {{ old('placement', $matchResult->placement) == 1 ? 'Winner' : 'Not Winner' }}
                            </span>

                        </div>

                        <small class="text-secondary">
                            Automatically determined by placement.
                        </small>

                    </div>

                    {{-- Status --}}
                    <div class="col-md-4">

                        <label class="form-label text-white">
                            Result Status
                        </label>

                        <select
                            name="status"
                            class="form-select bg-dark text-white border-secondary"
                            required
                        >

                            <option
                                value="pending"
                                {{ old('status', $matchResult->status) === 'pending' ? 'selected' : '' }}
                            >
                                Pending
                            </option>

                            <option
                                value="approved"
                                {{ old('status', $matchResult->status) === 'approved' ? 'selected' : '' }}
                            >
                                Approved
                            </option>

                        </select>

                    </div>

                </div>

                <hr class="border-secondary my-4">

                {{-- Player Results --}}
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h6 class="text-info mb-0">
                        <i class="bi bi-people"></i>
                        Player Results
                    </h6>

                    <span class="badge text-bg-primary">
                        {{ $players->count() }} Players
                    </span>

                </div>

                @forelse($players as $index => $player)

                    <div class="card bg-black border-secondary mb-3 player-result-card">

                        <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>

                                <span class="badge text-bg-secondary">
                                    Player {{ $index + 1 }}
                                </span>

                                <strong class="text-white ms-2">
                                    {{ $player->player_name }}
                                </strong>

                            </div>

                            <small class="text-info">
                                {{ $player->player_account_id }}
                            </small>

                        </div>

                        <div class="card-body">

                            {{-- Player ID --}}
                            <input
                                type="hidden"
                                name="players[{{ $index }}][id]"
                                value="{{ $player->id }}"
                            >

                            <div class="row g-3">

                                {{-- In Game Name --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        In-Game Name
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control bg-dark text-white border-secondary"
                                        value="{{ $player->in_game_name ?? 'N/A' }}"
                                        readonly
                                    >

                                </div>

                                {{-- Player UID --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        Player UID
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control bg-dark text-white border-secondary"
                                        value="{{ $player->player_uid ?? 'N/A' }}"
                                        readonly
                                    >

                                </div>

                                {{-- Kills --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        Kills
                                    </label>

                                    <input
                                        type="number"
                                        name="players[{{ $index }}][kills]"
                                        class="form-control bg-dark text-white border-secondary player-kills"
                                        min="0"
                                        value="{{ old("players.$index.kills", $player->kills) }}"
                                        required
                                    >

                                </div>

                                {{-- Kill Points --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        Kill Points
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control bg-dark text-white border-secondary player-kill-points"
                                        value="{{ $player->kill_points }}"
                                        readonly
                                    >

                                </div>

                                {{-- Placement Points --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        Placement Points
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control bg-dark text-white border-secondary player-placement-points"
                                        value="{{ $player->placement_points }}"
                                        readonly
                                    >

                                </div>

                                {{-- Total Points --}}
                                <div class="col-md-4">

                                    <label class="form-label text-secondary">
                                        Total Points
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control bg-dark text-white border-secondary player-total-points"
                                        value="{{ $player->total_points }}"
                                        readonly
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="alert alert-warning">
                        No player results found for this tournament result.
                    </div>

                @endforelse

                <hr class="border-secondary my-4">

                {{-- Result Images --}}
                <div class="mb-3">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <h6 class="text-info mb-0">
                            <i class="bi bi-images"></i>
                            Uploaded Result Images
                        </h6>

                        <span class="badge text-bg-secondary">
                            {{ $images->count() }} Images
                        </span>

                    </div>

                    @if($images->isNotEmpty())

                        <div class="row g-3">

                            @foreach($images as $image)

                                <div class="col-6 col-md-4 col-lg-3">

                                    <div class="card bg-black border-secondary h-100">

                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                            target="_blank"
                                        >

                                            <img
                                                src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                                class="card-img-top"
                                                alt="Result Image"
                                                style="height:180px; object-fit:cover;"
                                            >

                                        </a>

                                        <div class="card-body p-2 text-center">

                                            <small class="text-secondary">
                                                Result Image #{{ $loop->iteration }}
                                            </small>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <small class="text-secondary d-block mt-2">
                            Images are displayed for preview only.
                            They will not be modified during update.
                        </small>

                    @else

                        <div class="text-secondary text-center py-4 border border-secondary rounded">

                            <i class="bi bi-image fs-2"></i>

                            <p class="mb-0 mt-2">
                                No images uploaded.
                            </p>

                        </div>

                    @endif

                </div>

                {{-- Actions --}}
                <div class="d-flex flex-wrap gap-2 mt-4">

                    <button
                        type="submit"
                        class="btn btn-warning"
                        {{ $players->isEmpty() ? 'disabled' : '' }}
                    >

                        <i class="bi bi-save"></i>
                        Update Result

                    </button>

                    <a
                        href="{{ route('admin.tournaments.results.show', $matchResult->tournament_account_id) }}"
                        class="btn btn-outline-light"
                    >

                        <i class="bi bi-arrow-left"></i>
                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

{{-- Automatic Points Preview --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const placementInput = document.getElementById('placement');

    const totalKillsInput = document.getElementById('mainTotalKills');
    const totalKillPointsInput = document.getElementById('mainKillPoints');
    const mainPlacementPointsInput = document.getElementById('mainPlacementPoints');
    const mainTotalPointsInput = document.getElementById('mainTotalPoints');
    const winnerStatus = document.getElementById('winnerStatus');

    const placementPoints = {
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

    function calculateResults() {

        const placement = parseInt(placementInput.value) || 0;

        const placementScore = placementPoints[placement] || 0;

        let totalKills = 0;
        let totalKillPoints = 0;
        let totalPoints = 0;

        document.querySelectorAll('.player-result-card').forEach(function (card) {

            const killsInput = card.querySelector('.player-kills');

            const killPointsInput = card.querySelector('.player-kill-points');

            const playerPlacementInput = card.querySelector('.player-placement-points');

            const playerTotalInput = card.querySelector('.player-total-points');

            const kills = Math.max(0, parseInt(killsInput.value) || 0);

            const killPoints = kills;

            const playerPlacementPoints = placementScore;

            const playerTotalPoints = killPoints + playerPlacementPoints;

            killPointsInput.value = killPoints;

            playerPlacementInput.value = playerPlacementPoints;

            playerTotalInput.value = playerTotalPoints;

            totalKills += kills;

            totalKillPoints += killPoints;

            totalPoints += playerTotalPoints;

        });

        // Main result calculation
        totalKillsInput.value = totalKills;

        totalKillPointsInput.value = totalKillPoints;

        mainPlacementPointsInput.value = placementScore;

        mainTotalPointsInput.value = placementScore + totalKills;

        // Winner preview
        if (placement === 1) {

            winnerStatus.textContent = 'Winner';

            winnerStatus.className = 'text-success';

        } else {

            winnerStatus.textContent = 'Not Winner';

            winnerStatus.className = 'text-secondary';

        }

    }

    // Placement change
    placementInput.addEventListener('input', calculateResults);

    // Player kills change
    document.querySelectorAll('.player-kills').forEach(function (input) {

        input.addEventListener('input', calculateResults);

    });

    // Calculate on page load.
    // This also restores the preview from old() values after validation errors.
    calculateResults();

});
</script>

@endsection
