
@extends('user.master')

@section('title', $organizer->name . ' - Tournaments')

@push('styles')
<style>
    .organizer-show {
        color: #e5e7eb;
        padding: 30px 0;
    }

    .organizer-header {
        background: linear-gradient(135deg, #17152d, #211b42);
        border: 1px solid rgba(139, 92, 246, .25);
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .organizer-avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #8b5cf6;
    }

    .organizer-name {
        color: #fff;
        font-weight: 700;
    }

    .organizer-meta {
        color: #a1a1aa;
        font-size: 14px;
    }

    .tournament-card {
        background: #171725;
        border: 1px solid #29293d;
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
        transition: .3s ease;
    }

    .tournament-card:hover {
        transform: translateY(-5px);
        border-color: #8b5cf6;
    }

    .tournament-banner {
        height: 175px;
        background: #24243a;
        overflow: hidden;
    }

    .tournament-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .tournament-content {
        padding: 20px;
    }

    .tournament-title {
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    .tournament-info {
        color: #a1a1aa;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .tournament-value {
        color: #fff;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        background: rgba(139, 92, 246, .15);
        color: #c4b5fd;
    }

    .section-title {
        color: #fff;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .empty-state {
        background: #171725;
        border: 1px dashed #39394f;
        border-radius: 15px;
        padding: 50px 20px;
        text-align: center;
        color: #a1a1aa;
    }

    .back-btn {
        color: #c4b5fd;
        text-decoration: none;
    }

    .back-btn:hover {
        color: #fff;
    }
</style>
@endpush

@section('content')

<div class="container organizer-show">

    {{-- Back Button --}}
    <div class="mb-4">
        <a href="{{ route('organizers.index') }}" class="back-btn">
            <i class="fas fa-arrow-left me-2"></i>
            Back to Organizers
        </a>
    </div>

    {{-- Organizer Profile --}}
    <div class="organizer-header">

        <div class="d-flex align-items-center flex-wrap gap-4">

            <div>
                @if($organizer->avatar)
                    <img
                        src="{{ asset('storage/' . $organizer->avatar) }}"
                        alt="{{ $organizer->name }}"
                        class="organizer-avatar"
                    >
                @else
                    <div class="organizer-avatar d-flex align-items-center justify-content-center bg-dark">
                        <i class="fas fa-user fa-2x text-light"></i>
                    </div>
                @endif
            </div>

            <div class="flex-grow-1">

                <h2 class="organizer-name mb-2">
                    {{ $organizer->name }}
                </h2>

                <p class="organizer-meta mb-2">
                    <i class="fas fa-trophy me-2"></i>
                    Tournament Organizer
                </p>

                <div class="d-flex flex-wrap gap-3 organizer-meta">

                    <span>
                        <i class="fas fa-gamepad me-1"></i>
                        {{ $organizer->tournaments_count }} Tournaments
                    </span>

                    <span>
                        <i class="fas fa-calendar-check me-1"></i>
                        Active Organizer
                    </span>

                </div>

            </div>

        </div>

    </div>

    {{-- Tournament Section --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="section-title mb-0">
            All Tournaments
        </h4>

        <span class="status-badge">
            {{ $organizer->tournaments->count() }} Available
        </span>

    </div>

    @if($organizer->tournaments->count() > 0)

        <div class="row g-4">

            @foreach($organizer->tournaments as $tournament)

                <div class="col-lg-4 col-md-6">

                    <div class="tournament-card">

                        {{-- Tournament Image --}}
                        <div class="tournament-banner">

                            @if($tournament->image)
                                <img
                                    src="{{ asset('storage/' . $tournament->image) }}"
                                    alt="{{ $tournament->title }}"
                                >
                            @else
                                <div class="h-100 d-flex align-items-center justify-content-center">
                                    <i class="fas fa-gamepad fa-3x text-secondary"></i>
                                </div>
                            @endif

                        </div>

                        <div class="tournament-content">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="status-badge">
                                    {{ ucfirst($tournament->status) }}
                                </span>

                                <span class="tournament-info mb-0">
                                    {{ $tournament->game }}
                                </span>

                            </div>

                            <h5 class="tournament-title mb-3">
                                {{ $tournament->title }}
                            </h5>

                            <div class="tournament-info">
                                <i class="fas fa-map me-2"></i>
                                {{ $tournament->map ?? 'Not specified' }}
                            </div>

                            <div class="tournament-info">
                                <i class="fas fa-users me-2"></i>
                                {{ $tournament->max_slots }} Slots
                            </div>

                            <div class="tournament-info">
                                <i class="fas fa-ticket-alt me-2"></i>
                                Entry Fee:
                                <span class="tournament-value">
                                    ৳{{ number_format($tournament->entry_fee, 2) }}
                                </span>
                            </div>

                            <div class="tournament-info">
                                <i class="fas fa-trophy me-2"></i>
                                Prize Pool:
                                <span class="tournament-value">
                                    ৳{{ number_format($tournament->prize_pool, 2) }}
                                </span>
                            </div>

                            <div class="tournament-info">
                                <i class="fas fa-clock me-2"></i>
                                Start:
                                <span class="tournament-value">
                                    {{ $tournament->start_at
                                        ? \Carbon\Carbon::parse($tournament->start_at)->format('d M Y, h:i A')
                                        : 'Not scheduled' }}
                                </span>
                            </div>

                            <a
                                href="{{ route('tournaments.show', $tournament->slug) }}"
                                class="btn btn-primary w-100 mt-3"
                            >
                                View Tournament
                            </a>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty-state">
            <i class="fas fa-trophy fa-3x mb-3"></i>

            <h5 class="text-white">
                No Tournaments Available
            </h5>

            <p class="mb-0">
                This organizer has not published any tournaments yet.
            </p>
        </div>

    @endif

</div>

@endsection
