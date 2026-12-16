@csrf

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">

    <div class="card-header bg-white border-bottom p-3 p-md-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                <i class="bi bi-trophy-fill fs-4"></i>
            </div>

            <div>
                <h5 class="mb-1 fw-bold">Tournament Setup</h5>
                <p class="text-muted small mb-0">
                    Manage tournament information and settings.
                </p>
            </div>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">

        {{-- BASIC INFORMATION --}}

        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-info-circle me-2"></i>
                Basic Information
            </h6>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tournament Title <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $tournament->title ?? '') }}" placeholder="Enter tournament title"
                        required>

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Game</label>

                    <input type="text" name="game" class="form-control @error('game') is-invalid @enderror"
                        value="{{ old('game', $tournament->game ?? 'Free Fire') }}" required>

                    @error('game')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Game Mode <span class="text-danger">*</span>
                    </label>

                    <select name="mode" class="form-select @error('mode') is-invalid @enderror" required>

                        @foreach (['Solo', 'Duo', 'Squad'] as $mode)
                            <option value="{{ $mode }}" @selected(old('mode', $tournament->mode ?? '') == $mode)>
                                {{ $mode }}
                            </option>
                        @endforeach

                    </select>

                    @error('mode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Map Mode</label>

                    <select name="map_mode" class="form-select @error('map_mode') is-invalid @enderror">

                        <option value="">-- Select Map --</option>

                        @foreach (['Bermuda', 'Purgatory', 'Kalahari', 'NeXTerra', 'Solara', 'Alpine', 'Bermuda Remastered', 'Random'] as $map)
                            <option value="{{ $map }}" @selected(old('map_mode', $tournament->map_mode ?? '') == $map)>
                                {{ $map }}
                            </option>
                        @endforeach

                    </select>

                    @error('map_mode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Total Matches <span class="text-danger">*</span>
                    </label>

                    <input type="number" name="total_match" min="1"
                        class="form-control @error('total_match') is-invalid @enderror"
                        value="{{ old('total_match', $tournament->total_match ?? 1) }}" required>

                    @error('total_match')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tournament Status <span class="text-danger">*</span>
                    </label>

                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>

                        @foreach (['draft', 'upcoming', 'ongoing', 'weekend', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $tournament->status ?? 'draft') == $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <hr class="my-4">

        {{-- PRIZE POOL & DISTRIBUTION --}}

        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-2">
                <i class="bi bi-cash-stack me-2"></i>
                Prize Pool & Distribution
            </h6>

            <p class="text-muted small mb-3">
                Set the total prize pool and distribute prizes among
                tournament winners and kill performers.
            </p>

            <div class="row g-3">
                @php
                    $isEdit = isset($tournament);
                @endphp

                {{-- ENTRY FEE --}}

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Entry Fee (BDT) <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">৳</span>

                        @if ($isEdit)
                            <p>{{ number_format($tournament->entry_fee, 2) }}</p>

                            <input type="hidden" name="entry_fee" value="{{ $tournament->entry_fee }}">
                        @else
                            <input type="number" name="entry_fee" min="0" step="0.01"
                                class="form-control @error('entry_fee') is-invalid @enderror"
                                value="{{ old('entry_fee', 0) }}" required>
                        @endif
                    </div>

                    @error('entry_fee')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                </div>

                {{-- TOTAL PRIZE POOL --}}

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Total Prize Pool (BDT)
                        <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">৳</span>

                        @if ($isEdit)
                            <p>{{ number_format($tournament->prize_pool, 2) }}</p>

                            <input type="hidden" name="prize_pool" value="{{ $tournament->prize_pool }}">
                        @else
                            <input type="number" id="prize_pool" name="prize_pool" min="0" step="0.01"
                                class="form-control @error('prize_pool') is-invalid @enderror"
                                value="{{ old('prize_pool', 0) }}" required>
                        @endif
                    </div>

                    @error('prize_pool')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <div class="bg-light rounded-3 p-3 mt-4">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-trophy me-2 text-warning"></i>
                    Placement Prize
                </h6>

                <div class="row g-3">

                    {{-- WINNER --}}

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="bi bi-award-fill text-warning me-1"></i>
                            1st Place / Winner
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">৳</span>

                            @if ($isEdit)
                                <p>{{ number_format($tournament->winner_prize, 2) }}</p>

                                <input type="hidden" name="winner_prize" value="{{ $tournament->winner_prize }}">
                            @else
                                <input type="number" id="winner_prize" name="winner_prize" min="0"
                                    step="0.01" class="form-control @error('winner_prize') is-invalid @enderror"
                                    value="{{ old('winner_prize', 0) }}" required>
                            @endif

                        </div>

                        @error('winner_prize')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- SECOND --}}

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="bi bi-award text-secondary me-1"></i>
                            2nd Place
                            <small class="text-muted">(Optional)</small>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">৳</span>

                            @if ($isEdit)
                                <p>{{ number_format($tournament->second_prize, 2) }}</p>

                                <input type="hidden" name="second_prize" value="{{ $tournament->second_prize }}">
                            @else
                                <input type="number" id="second_prize" name="second_prize" min="0"
                                    step="0.01" class="form-control @error('second_prize') is-invalid @enderror"
                                    value="{{ old('second_prize', 0) }}">
                            @endif

                        </div>

                        @error('second_prize')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- THIRD --}}

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            <i class="bi bi-award text-danger me-1"></i>
                            3rd Place
                            <small class="text-muted">(Optional)</small>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">৳</span>

                            @if ($isEdit)
                                <p>{{ number_format($tournament->third_prize, 2) }}</p>

                                <input type="hidden" name="third_prize" value="{{ $tournament->third_prize }}">
                            @else
                                <input type="number" id="third_prize" name="third_prize" min="0"
                                    step="0.01" class="form-control @error('third_prize') is-invalid @enderror"
                                    value="{{ old('third_prize', 0) }}">
                            @endif

                        </div>

                        @error('third_prize')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>

                </div>
            </div>

            {{-- KILL PRIZE --}}

            <div class="bg-light rounded-3 p-3 mt-3">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-crosshair text-danger me-2"></i>
                    Kill Reward Configuration
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Prize Per Kill (BDT)
                            <small class="text-muted">(Optional)</small>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">৳</span>

                            @if ($isEdit)
                                <p>{{ number_format($tournament->per_kill_prize, 2) }}</p>

                                <input type="hidden" name="per_kill_prize"
                                    value="{{ $tournament->per_kill_prize }}">
                            @else
                                <input type="number" id="per_kill_prize" name="per_kill_prize" min="0"
                                    step="0.01" class="form-control @error('per_kill_prize') is-invalid @enderror"
                                    value="{{ old('per_kill_prize', 0) }}">
                            @endif

                        </div>

                        @error('per_kill_prize')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Maximum Slots
                        </label>

                        @if ($isEdit)
                            {{-- Update: Readonly Max Slots --}}
                            <p>{{ $tournament->max_slots }}</p>

                            <input type="hidden" id="max_slots" name="max_slots"
                                value="{{ $tournament->max_slots }}">
                        @else
                            {{-- Create: Editable Max Slots --}}
                            <input type="number" id="max_slots" name="max_slots" min="1"
                                class="form-control @error('max_slots') is-invalid @enderror"
                                value="{{ old('max_slots', 48) }}" required>
                        @endif

                        @error('max_slots')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @error('max_slots')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <div class="alert alert-info border-0 mt-3 mb-0 small">

                    <i class="bi bi-info-circle-fill me-2"></i>

                    Maximum Kill Reserve =
                    Per Kill Prize × Maximum Slots.

                    <br>

                    <strong>Note:</strong>
                    1st, 2nd and 3rd Place Winner will receive only the Winner Prize.
                    No additional Kill Reward will be given to the Winner.

                </div>

            </div>

            {{-- PRIZE CALCULATION --}}

            <div class="border rounded-3 p-3 mt-3">

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-calculator me-2"></i>
                    Prize Distribution Summary
                </h6>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Prize Pool</span>
                    <strong id="summary_pool">৳0.00</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">1st Place Prize</span>
                    <strong id="summary_winner">৳0.00</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">2nd Place Prize</span>
                    <strong id="summary_second">৳0.00</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">3rd Place Prize</span>
                    <strong id="summary_third">৳0.00</strong>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">
                        Maximum Kill Prize Reserve
                    </span>
                    <strong id="summary_kill">৳0.00</strong>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <strong>Total Allocated Prize</strong>
                    <strong id="summary_total">৳0.00</strong>
                </div>

                <div class="d-flex justify-content-between">
                    <strong>Remaining Prize Pool</strong>
                    <strong id="summary_remaining" class="text-success">
                        ৳0.00
                    </strong>
                </div>

                <div id="prize_warning" class="alert alert-danger mt-3 mb-0 d-none small">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    Total distribution exceeds the total prize pool.
                    Please reduce the prize amounts.

                </div>

                <div id="prize_success" class="alert alert-success mt-3 mb-0 d-none small">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    Prize distribution is within the total prize pool.

                </div>

            </div>

        </div>

        <hr class="my-4">

        {{-- TOURNAMENT SCHEDULE --}}

        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-calendar-event me-2"></i>
                Tournament Schedule
            </h6>

            <div class="row g-3">

                @php
                    $dateFields = [
                        'start_at' => 'Start Date & Time',
                        'registration_deadline' => 'Registration Deadline',
                        'check_in_opens_at' => 'Check-in Opens At',
                        'check_in_closes_at' => 'Check-in Closes At',
                    ];
                @endphp

                @foreach ($dateFields as $field => $label)
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            {{ $label }}
                        </label>

                        <input type="datetime-local" name="{{ $field }}"
                            class="form-control @error($field) is-invalid @enderror"
                            value="{{ old($field, isset($tournament) && $tournament->$field ? $tournament->$field->format('Y-m-d\TH:i') : '') }}">

                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>
                @endforeach

            </div>

        </div>

        <hr class="my-4">

        {{-- DESCRIPTION & RULES --}}

        <div class="mb-2">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-card-text me-2"></i>
                Description & Rules
            </h6>

            <div class="row g-3">

                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Tournament Description
                    </label>

                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                        placeholder="Describe your tournament...">{{ old('description', $tournament->description ?? '') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Tournament Rules
                    </label>

                    <textarea name="rules" rows="5" class="form-control @error('rules') is-invalid @enderror"
                        placeholder="Enter tournament rules...">{{ old('rules', $tournament->rules ?? '') }}</textarea>

                    @error('rules')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

            </div>

        </div>

    </div>

    {{-- FOOTER --}}

    <div class="card-footer bg-light border-top p-3 p-md-4">

        <div class="d-flex flex-column flex-sm-row
            justify-content-between align-items-sm-center gap-3">

            <small class="text-muted">
                <span class="text-danger">*</span>
                Required fields
            </small>

            <div class="d-grid d-sm-flex gap-2">

                <a href="{{ route('admin.create.page') }}" class="btn btn-outline-secondary px-4">

                    <i class="bi bi-x-circle me-1"></i>
                    Cancel

                </a>

                <button type="submit" id="submitTournament" class="btn btn-primary px-4">

                    <i class="bi bi-check-circle me-1"></i>
                    {{ $buttonText }}

                </button>

            </div>

        </div>

    </div>

</div>
