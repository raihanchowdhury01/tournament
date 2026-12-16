@extends('user.master')

@section('content')

    <div class="container py-4">

        {{-- PAGE HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold mb-1">Tournament Room Setup</h3>
                <p class="text-muted mb-0">
                    Set room UID and password for registered players.
                </p>
            </div>

            <a href="{{ route('tournament.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

        </div>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TOURNAMENT INFORMATION --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between flex-wrap gap-3">

                    <div>
                        <span class="text-muted small">Tournament</span>
                        <h5 class="fw-bold mb-1">
                            {{ $tournament->title }}
                        </h5>

                        <span class="badge bg-primary">
                            {{ $tournament->mode }}
                        </span>
                    </div>

                    <div>
                        <span class="text-muted small">Tournament ID</span>
                        <h5 class="fw-bold">
                            #{{ $tournament->account_id }}
                        </h5>
                    </div>

                    <div>
                        <span class="text-muted small">Start Date</span>
                        <h6 class="fw-bold">
                            {{ $tournament->start_at?->format('d M Y, h:i A') ?? 'Not Set' }}
                        </h6>
                    </div>

                </div>

            </div>

        </div>

        {{-- ROOM FORM --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-controller text-primary me-2"></i>
                    Room Credentials
                </h5>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('organizer.tournament.room.store', $tournament->account_id) }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Tournament</label>

                        <input type="text" class="form-control" value="{{ $tournament->title }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room UID</label>

                        <input type="text" name="room_id" class="form-control"
                            value="{{ old('room_id', $roomDetail?->room_id) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Password</label>

                        <input type="text" name="room_password" class="form-control"
                            placeholder="Leave blank to keep existing password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Organizer Message</label>

                        <textarea name="organizer_message" class="form-control" rows="4">{{ old('organizer_message', $roomDetail?->organizer_message) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload me-2"></i>
                        Save & Publish Room
                    </button>

                </form>

            </div>

        </div>

    </div>

@endsection
