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

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Tournament Title <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter tournament title" value="{{ old('title', $tournament->title ?? '') }}"
                        required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Game <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="game" class="form-control @error('game') is-invalid @enderror"
                        placeholder="Enter game name" value="{{ old('game', $tournament->game ?? 'Free Fire') }}"
                        required>
                    @error('game')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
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

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Map Mode</label>

                    <select name="map_mode" class="form-select @error('map_mode') is-invalid @enderror">

                        <option value="">-- Select Free Fire Map --</option>

                        <optgroup label="Current / Competitive Maps">
                            <option value="Bermuda"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Bermuda' ? 'selected' : '' }}>
                                Bermuda</option>

                            <option value="Purgatory"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Purgatory' ? 'selected' : '' }}>
                                Purgatory</option>

                            <option value="Kalahari"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Kalahari' ? 'selected' : '' }}>
                                Kalahari</option>

                            <option value="NeXTerra"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'NeXTerra' ? 'selected' : '' }}>
                                NeXTerra</option>

                            <option value="Solara"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Solara' ? 'selected' : '' }}>Solara
                            </option>
                        </optgroup>

                        <optgroup label="Classic / Legacy Maps">
                            <option value="Alpine"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Alpine' ? 'selected' : '' }}>Alpine
                            </option>

                            <option value="Bermuda Remastered"
                                {{ old('map_mode', $tournament->map_mode ?? '') == 'Bermuda Remastered' ? 'selected' : '' }}>
                                Bermuda Remastered</option>
                        </optgroup>

                        <option value="Random"
                            {{ old('map_mode', $tournament->map_mode ?? '') == 'Random' ? 'selected' : '' }}>
                            Random Map
                        </option>

                    </select>

                    @error('map_mode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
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

        {{-- PRIZE & SLOTS --}}
        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-cash-stack me-2"></i>
                Prize & Participation
            </h6>

            <div class="row g-3">

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Total Match (Min:1) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">৳</span>
                        <input type="number" name="total_match" min="1" step="1"
                            class="form-control @error('total_match') is-invalid @enderror"
                            value="{{ old('total_match', $tournament->total_match ?? 1) }}" required>
                    </div>
                    @error('total_match')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Entry Fee (BDT) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">৳</span>
                        <input type="number" name="entry_fee" min="0" step="0.01"
                            class="form-control @error('entry_fee') is-invalid @enderror"
                            value="{{ old('entry_fee', $tournament->entry_fee ?? 0) }}" required>
                    </div>
                    @error('entry_fee')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Prize Pool (BDT) <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">৳</span>
                        <input type="number" name="prize_pool" min="0" step="0.01"
                            class="form-control @error('prize_pool') is-invalid @enderror"
                            value="{{ old('prize_pool', $tournament->prize_pool ?? 0) }}" required>
                    </div>
                    @error('prize_pool')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">
                        Maximum Slots <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="max_slots" min="1"
                        class="form-control @error('max_slots') is-invalid @enderror"
                        value="{{ old('max_slots', $tournament->max_slots ?? 48) }}" required>
                    @error('max_slots')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <hr class="my-4">

        {{-- SCHEDULE --}}
        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-calendar-event me-2"></i>
                Tournament Schedule
            </h6>

            <div class="row g-3">

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Start Date & Time</label>
                    <input type="datetime-local" name="start_at"
                        class="form-control @error('start_at') is-invalid @enderror"
                        value="{{ old('start_at', isset($tournament) && $tournament->start_at ? $tournament->start_at->format('Y-m-d\TH:i') : '') }}">
                    @error('start_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Registration Deadline</label>
                    <input type="datetime-local" name="registration_deadline"
                        class="form-control @error('registration_deadline') is-invalid @enderror"
                        value="{{ old('registration_deadline', isset($tournament) && $tournament->registration_deadline ? $tournament->registration_deadline->format('Y-m-d\TH:i') : '') }}">
                    @error('registration_deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Check-in Opens At</label>
                    <input type="datetime-local" name="check_in_opens_at"
                        class="form-control @error('check_in_opens_at') is-invalid @enderror"
                        value="{{ old('check_in_opens_at', isset($tournament) && $tournament->check_in_opens_at ? $tournament->check_in_opens_at->format('Y-m-d\TH:i') : '') }}">
                    @error('check_in_opens_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Check-in Closes At</label>
                    <input type="datetime-local" name="check_in_closes_at"
                        class="form-control @error('check_in_closes_at') is-invalid @enderror"
                        value="{{ old('check_in_closes_at', isset($tournament) && $tournament->check_in_closes_at ? $tournament->check_in_closes_at->format('Y-m-d\TH:i') : '') }}">
                    @error('check_in_closes_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <hr class="my-4">

        {{-- DESCRIPTION --}}
        <div class="mb-4">

            <h6 class="fw-bold text-primary mb-3">
                <i class="bi bi-card-text me-2"></i>
                Description & Rules
            </h6>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label fw-semibold">Tournament Description</label>
                    <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                        placeholder="Describe your tournament...">{{ old('description', $tournament->description ?? '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Tournament Rules</label>
                    <textarea name="rules" rows="5" class="form-control @error('rules') is-invalid @enderror"
                        placeholder="Enter tournament rules and regulations...">{{ old('rules', $tournament->rules ?? '') }}</textarea>
                    @error('rules')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

    </div>

    {{-- FOOTER --}}
    <div class="card-footer bg-light border-top p-3 p-md-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">

            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                <span class="text-danger">*</span> Required fields
            </small>

            <div class="d-grid d-sm-flex gap-2">

                <a href="{{ route('admin.create.page') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-x-circle me-1"></i>
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ $buttonText }}
                </button>

            </div>

        </div>
    </div>

</div>
