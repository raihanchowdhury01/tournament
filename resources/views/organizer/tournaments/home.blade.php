@extends('user.master')

@section('content')
    @php
        $sections = [
            [
                'key' => 'ongoing',
                'title' => 'Ongoing Tournaments',
                'subtitle' => 'ONGOING BATTLES',
                'description' => 'Watch the action and explore tournaments currently in progress.',
                'items' => collect($ongoingTournaments ?? []),
                'badge' => 'Ongoing',
                'badgeClass' => 'status-live',
                'emptyTitle' => 'No Ongoing Tournaments',
                'emptyText' => 'There are no tournaments in progress right now. Stay tuned for upcoming battles.',
                'icon' => 'bi-broadcast',
            ],
            [
                'key' => 'upcoming',
                'title' => 'Upcoming Tournaments',
                'subtitle' => 'GET READY FOR BATTLE',
                'description' => 'Find your next competition and secure your place.',
                'items' => collect($upcomingTournaments ?? []),
                'badge' => 'UPCOMING',
                'badgeClass' => 'status-upcoming',
                'emptyTitle' => 'No Upcoming Tournaments',
                'emptyText' => 'No upcoming tournaments have been published yet. Please check back soon.',
                'icon' => 'bi-calendar-event',
            ],
            [
                'key' => 'weekend',
                'title' => 'Weekend Tournaments',
                'subtitle' => 'WEEKEND SPECIAL',
                'description' => 'Make your weekend exciting with competitive gaming.',
                'items' => collect($weekendTournaments ?? []),
                'badge' => 'WEEKEND',
                'badgeClass' => 'status-weekend',
                'emptyTitle' => 'No Weekend Tournaments',
                'emptyText' => 'Weekend competitions will appear here as soon as they are announced.',
                'icon' => 'bi-controller',
            ],
        ];

        $mapImages = [
            'bermuda' => 'map_image/Bermuda.jpeg',
            'purgatory' => 'map_image/Purgatory.jpeg',
            'kalahari' => 'map_image/Kalahari.jpeg',
            'nexterra' => 'map_image/NeXTerra.jpeg',
            'solara' => 'map_image/Solara.jpeg',
            'alpine' => 'map_image/Alpine.jpeg',
            'bermuda-remastered' => 'map_image/Bermuda_Remastered.jpeg',
        ];
    @endphp

    <main class="organizer-tournament-page">
        <div class="container py-4 py-lg-5">

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-4 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            {{-- PAGE HEADER --}}
            <header class="tournament-hero mb-5">
                <div class="hero-content">
                    <div class="hero-icon"><i class="bi bi-trophy-fill"></i></div>
                    <div class="hero-text">
                        <span class="hero-eyebrow"><span class="live-dot"></span> RFF TOURNAMENT ARENA</span>
                        <h1>Discover <span>Tournaments</span></h1>
                        <p>Explore competitive battles, find your next challenge and compete with the best players.</p>
                    </div>
                </div>
                <i class="bi bi-controller hero-decoration" aria-hidden="true"></i>
            </header>

            {{-- TOURNAMENT SECTIONS --}}
            @foreach ($sections as $section)
                <section class="tournament-section mb-5" id="{{ $section['key'] }}-tournaments">
                    <div class="section-heading mb-4">
                        <div class="section-heading-left">
                            <div class="section-icon"><i class="bi {{ $section['icon'] }}"></i></div>
                            <div>
                                <span class="section-eyebrow">{{ $section['subtitle'] }}</span>
                                <h2>{{ $section['title'] }}</h2>
                                <p>{{ $section['description'] }}</p>
                            </div>
                        </div>
                        <span class="section-count">{{ $section['items']->count() }} Tournaments</span>
                    </div>

                    @if ($section['items']->isNotEmpty())
                        <div class="row g-3 g-lg-4">
                            @foreach ($section['items'] as $tournament)
                                @php
                                    $maxSlots = (int) ($tournament->max_slots ?? 0);
                                    $occupiedSlots = min($maxSlots, (int) ($tournament->filled_slots ?? 0));
                                    $availableSlots = max(0, $maxSlots - $occupiedSlots);
                                    $percentage =
                                        $maxSlots > 0 ? (int) min(100, round(($occupiedSlots / $maxSlots) * 100)) : 0;
                                    $registrationOpen =
                                        $availableSlots > 0 &&
                                        (!$tournament->registration_deadline ||
                                            now()->lt($tournament->registration_deadline));
                                    $isRegistered = in_array($tournament->id, $registeredTournamentIds ?? []);

                                    $mapImage = null;
                                    if ($tournament->map_mode) {
                                        $mapName = \Illuminate\Support\Str::slug($tournament->map_mode);
                                        foreach (['jpeg', 'png', 'jpg'] as $extension) {
                                            $candidate = "map_image/{$mapName}.{$extension}";
                                            if (is_file(public_path($candidate))) {
                                                $mapImage = $candidate;
                                                break;
                                            }
                                        }
                                    }

                                    $detailsUrl = route('show.page', ['slug' => $tournament->slug]);
                                    $isLive = $section['key'] === 'ongoing';
                                    $canRegister =
                                        in_array($section['key'], ['upcoming', 'weekend'], true) && $registrationOpen;
                                @endphp

                                <div class="col-12 col-md-6 col-xl-4">
                                    <article class="tournament-card h-100">
                                        {{-- IMAGE --}}
                                        <div class="tournament-cover">
                                            @if ($mapImage)
                                                <img src="{{ asset($mapImage) }}" alt="{{ $tournament->title }} map"
                                                    class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center"
                                                    style="background:linear-gradient(135deg,#1d1930,#09090f);">
                                                    <i class="bi bi-map display-3 text-secondary"></i>
                                                </div>
                                            @endif
                                            <div class="cover-overlay"></div>

                                            <span class="tournament-status {{ $section['badgeClass'] }}">
                                                @if ($isLive)
                                                    <span class="live-dot"></span>
                                                @endif
                                                {{ $section['badge'] }}
                                            </span>

                                            <span class="mode-badge">{{ strtoupper($tournament->mode ?? 'SOLO') }}</span>

                                            <span class="map-badge">
                                                <i class="bi bi-geo-alt-fill me-1"></i>
                                                {{ $tournament->map_mode ?? 'Random Map' }}
                                            </span>
                                        </div>

                                        {{-- DETAILS --}}
                                        <div class="tournament-card-body">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <div class="flex-grow-1">
                                                    <h3 class="tournament-title">{{ $tournament->title }}</h3>
                                                </div>
                                                <span class="mode-icon"><i class="bi bi-controller"></i></span>
                                            </div>

                                            <div class="tournament-info">
                                                @if ($tournament->registration_deadline)
                                                    <div class="info-row">
                                                        <span><i class="bi bi-clock me-2"></i>Last Date</span>
                                                        <strong>{{ \Carbon\Carbon::parse($tournament->registration_deadline)->format('d M Y, h:i A') }}</strong>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- ENTRY / PRIZE --}}
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="money-box">
                                                        <span>Entry Fee</span>
                                                        <strong>৳{{ number_format((float) ($tournament->entry_fee ?? 0), 2) }}</strong>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="money-box prize-box">
                                                        <span>Prize Pool</span>
                                                        <strong>৳{{ number_format((float) ($tournament->prize_pool ?? 0), 2) }}</strong>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- CAPACITY --}}
                                            <div class="slot-area">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Available Slots</span>
                                                    <strong>{{ $availableSlots }} / {{ $maxSlots }}</strong>
                                                </div>
                                                <div class="progress tournament-progress" role="progressbar"
                                                    aria-label="Tournament slots occupied"
                                                    aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                    <div class="progress-bar" style="width: {{ $percentage }}%"></div>
                                                </div>
                                                <div class="slot-caption mt-2">{{ $occupiedSlots }} slots occupied</div>
                                            </div>

                                            {{-- ACTIONS --}}
                                            <div class="mt-auto">
                                                @if ($isRegistered)
                                                    <button type="button" class="btn btn-success btn-sm w-100 py-2"
                                                        disabled>
                                                        <i class="bi bi-check-circle-fill me-1"></i> Already Registered
                                                    </button>
                                                @elseif ($registrationOpen)
                                                    <form action="{{ route('bkash.payment.create') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="tournament_id"
                                                            value="{{ $tournament->id }}">
                                                        <button type="submit" class="btn btn-primary btn-sm w-100 py-2">
                                                            <i class="bi bi-controller me-1"></i> Book Now
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" class="btn btn-secondary btn-sm w-100 py-2"
                                                        disabled>
                                                        <i class="bi bi-lock-fill me-1"></i> Registration Closed
                                                    </button>
                                                @endif

                                                <a href="{{ route('show.page', ['slug' => $tournament->slug]) }}"
                                                    class="btn btn-outline-warning btn-sm w-100 mt-2 py-2">
                                                    View Details <i class="bi bi-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi {{ $section['icon'] }}"></i></div>
                            <h3>{{ $section['emptyTitle'] }}</h3>
                            <p>{{ $section['emptyText'] }}</p>
                            <span class="empty-note"><i class="bi bi-info-circle me-1"></i>New competitions will be
                                displayed here.</span>
                        </div>
                    @endif
                </section>
            @endforeach

            <div class="tournament-footer-note text-center mt-5">
                <i class="bi bi-lightning-charge-fill"></i>
                Stay ready. Your next battle could be just around the corner.
            </div>
        </div>
    </main>

    <style>
        :root {
            --arena-bg: #08080d;
            --arena-card: #11111b;
            --arena-soft: #171724;
            --arena-purple: #8b5cf6;
            --arena-light: #a78bfa;
            --arena-primary: #6d28d9;
            --arena-muted: #9ca3af;
            --arena-border: rgba(167, 139, 250, .17);
            --arena-green: #a3e635;
        }

        .organizer-tournament-page {
            min-height: 100vh;
            padding-bottom: 40px;
            color: #f8fafc;
            background: radial-gradient(ellipse at 10% 0%, rgba(109, 40, 217, .13), transparent 35%), var(--arena-bg);
        }

        .organizer-tournament-page .container {
            max-width: 1320px;
        }

        .tournament-hero {
            position: relative;
            overflow: hidden;
            padding: 28px 22px;
            border: 1px solid var(--arena-border);
            border-radius: 24px;
            background: linear-gradient(120deg, #19112e, #11111b 65%, #171127);
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .hero-icon {
            display: grid;
            place-items: center;
            width: 62px;
            height: 62px;
            flex-shrink: 0;
            border-radius: 18px;
            color: white;
            font-size: 28px;
            background: linear-gradient(135deg, var(--arena-purple), var(--arena-primary));
            box-shadow: 0 8px 30px rgba(139, 92, 246, .3);
        }

        .hero-eyebrow,
        .section-eyebrow {
            color: var(--arena-light);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .hero-text h1 {
            margin: 7px 0;
            font-size: clamp(27px, 5vw, 42px);
            font-weight: 850;
            letter-spacing: -1.3px;
        }

        .hero-text h1 span {
            color: var(--arena-light);
        }

        .hero-text p {
            max-width: 590px;
            margin: 0;
            color: #b8b6c7;
            font-size: 14px;
            line-height: 1.7;
        }

        .hero-decoration {
            position: absolute;
            top: 50%;
            right: 35px;
            transform: translateY(-50%) rotate(-18deg);
            color: rgba(167, 139, 250, .09);
            font-size: 130px;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 5px;
            border-radius: 50%;
            background: #fb4545;
            box-shadow: 0 0 10px rgba(251, 69, 69, .8);
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .section-heading-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .section-icon {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border: 1px solid var(--arena-border);
            border-radius: 15px;
            color: var(--arena-light);
            background: rgba(139, 92, 246, .13);
            font-size: 21px;
        }

        .section-heading h2 {
            margin: 3px 0 4px;
            font-size: clamp(20px, 3vw, 27px);
            font-weight: 800;
        }

        .section-heading p {
            margin: 0;
            color: var(--arena-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .section-count {
            padding: 8px 12px;
            border: 1px solid var(--arena-border);
            border-radius: 30px;
            color: var(--arena-light);
            background: rgba(139, 92, 246, .12);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .tournament-card {
            overflow: hidden;
            height: 100%;
            border: 1px solid var(--arena-border);
            border-radius: 20px;
            background: var(--arena-card);
            transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        .tournament-card:hover {
            transform: translateY(-5px);
            border-color: rgba(167, 139, 250, .55);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .3);
        }

        .tournament-cover {
            position: relative;
            height: 185px;
            overflow: hidden;
            background: #211638;
        }

        .tournament-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .tournament-card:hover .tournament-cover img {
            transform: scale(1.05);
        }

        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, .35), transparent 35%, rgba(0, 0, 0, .75));
        }

        .tournament-status,
        .mode-badge,
        .map-badge {
            position: absolute;
            z-index: 1;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .tournament-status {
            top: 13px;
            left: 13px;
        }

        .status-live {
            color: white;
            background: #dc2626;
        }

        .status-upcoming {
            color: white;
            background: var(--arena-primary);
        }

        .status-weekend {
            color: #111827;
            background: var(--arena-green);
        }

        .mode-badge {
            top: 13px;
            right: 13px;
            border: 1px solid rgba(255, 255, 255, .2);
            color: white;
            background: rgba(0, 0, 0, .7);
        }

        .map-badge {
            bottom: 13px;
            left: 13px;
            color: white;
            background: rgba(0, 0, 0, .65);
        }

        .tournament-card-body {
            display: flex;
            flex-direction: column;
            padding: 10px;
            height: calc(100% - 185px);
        }

        .game-label {
            color: var(--arena-light);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .tournament-title {
            margin: 5px 0 0;
            font-size: 18px;
            line-height: 1.4;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .mode-icon {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 11px;
            color: var(--arena-light);
            background: rgba(139, 92, 246, .13);
            font-size: 17px;
        }

        .tournament-info {
            padding: 2px 0;
            border-top: 1px solid rgba(255, 255, 255, .07);
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 2px;
            margin: 3px 0;
            font-size: 12px;
        }

        .info-row span {
            flex-shrink: 0;
            color: var(--arena-muted);
        }

        .info-row strong {
            color: #e5e7eb;
            text-align: right;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .money-box {
            height: 100%;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, .06);
            border-radius: 13px;
            background: var(--arena-soft);
        }

        .money-box span {
            display: block;
            margin-bottom: 5px;
            color: var(--arena-muted);
            font-size: 11px;
        }

        .money-box strong {
            display: block;
            color: #f8fafc;
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .prize-box {
            border-color: rgba(163, 230, 53, .15);
            background: rgba(163, 230, 53, .06);
        }

        .prize-box strong {
            color: var(--arena-green);
        }

        .slot-area {
            color: var(--arena-muted);
            font-size: 12px;
        }

        .slot-area strong {
            color: var(--arena-light);
        }

        .tournament-progress {
            height: 7px;
            overflow: hidden;
            border-radius: 20px;
            background: #292538;
        }

        .tournament-progress .progress-bar {
            border-radius: 20px;
            background: linear-gradient(90deg, var(--arena-primary), var(--arena-light));
        }

        .slot-caption {
            color: #777487;
            font-size: 10px;
        }

        .card-actions {
            display: flex;
            align-items: stretch;
            gap: 9px;
            margin-top: auto;
        }

        .card-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            min-height: 43px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .btn-register {
            border: 0;
            color: white;
            background: linear-gradient(135deg, var(--arena-primary), var(--arena-purple));
        }

        .btn-register:hover {
            color: white;
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
        }

        .btn-details {
            padding-inline: 14px;
            border: 1px solid rgba(167, 139, 250, .4);
            color: var(--arena-light);
            background: rgba(139, 92, 246, .08);
        }

        .btn-details:hover {
            border-color: var(--arena-primary);
            color: white;
            background: var(--arena-primary);
        }

        .btn-disabled {
            border: 1px solid rgba(255, 255, 255, .06);
            color: #9994a8;
            background: #242231;
            cursor: not-allowed;
        }

        .btn-live {
            flex: 1;
            border: 1px solid rgba(220, 38, 38, .25);
            color: #fca5a5;
            background: rgba(220, 38, 38, .1);
        }

        .empty-state {
            padding: 38px 20px;
            border: 1px dashed rgba(167, 139, 250, .28);
            border-radius: 20px;
            text-align: center;
            background: linear-gradient(145deg, rgba(139, 92, 246, .07), rgba(17, 17, 27, .8));
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 16px;
            border-radius: 20px;
            color: var(--arena-light);
            background: rgba(139, 92, 246, .13);
            font-size: 28px;
        }

        .empty-state h3 {
            margin-bottom: 8px;
            font-size: 19px;
            font-weight: 800;
        }

        .empty-state p {
            max-width: 430px;
            margin: 0 auto 14px;
            color: var(--arena-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .empty-note {
            color: var(--arena-light);
            font-size: 11px;
            font-weight: 700;
        }

        .tournament-footer-note {
            color: #777487;
            font-size: 12px;
        }

        .tournament-footer-note i {
            margin-right: 5px;
            color: var(--arena-light);
        }

        @media (max-width: 575.98px) {
            .organizer-tournament-page .container {
                padding-right: 14px;
                padding-left: 14px;
            }

            .tournament-hero {
                margin-bottom: 38px !important;
                padding: 22px 17px;
                border-radius: 19px;
            }

            .hero-content {
                align-items: flex-start;
                gap: 13px;
            }

            .hero-icon {
                width: 47px;
                height: 47px;
                border-radius: 14px;
                font-size: 21px;
            }

            .hero-text h1 {
                font-size: 25px;
                letter-spacing: -.7px;
            }

            .hero-text p {
                font-size: 12px;
            }

            .hero-eyebrow {
                font-size: 9px;
                letter-spacing: 1.2px;
            }

            .hero-decoration {
                top: auto;
                right: -10px;
                bottom: -28px;
                transform: none;
                font-size: 90px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .section-heading-left {
                align-items: flex-start;
                gap: 10px;
            }

            .section-icon {
                width: 40px;
                height: 40px;
                border-radius: 12px;
                font-size: 17px;
            }

            .section-heading h2 {
                font-size: 19px;
            }

            .section-heading p {
                font-size: 11px;
            }

            .section-eyebrow {
                font-size: 9px;
            }

            .section-count {
                padding: 6px 8px;
                font-size: 9px;
            }

            .tournament-cover {
                height: 175px;
            }

            .tournament-card-body {
                padding: 16px;
            }

            .tournament-title {
                font-size: 17px;
            }

            .money-box {
                padding: 11px;
            }

            .money-box strong {
                font-size: 16px;
            }

            .card-actions .btn {
                min-height: 45px;
                font-size: 11px;
            }

            .btn-details {
                padding-inline: 11px;
            }

            .empty-state {
                padding: 32px 17px;
            }
        }

        @media (min-width: 576px) and (max-width: 767.98px) {
            .tournament-cover {
                height: 165px;
            }

            .tournament-card-body {
                padding: 15px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .tournament-card,
            .tournament-cover img {
                transition: none;
            }
        }
    </style>
@endsection
