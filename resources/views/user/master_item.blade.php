{{-- resources/views/user/sections/tournaments.blade.php --}}

{{-- ======================== FEATURED TOURNAMENT ======================== --}}
<section class="py-4" style="background:#09090f;">
    <div class="container">
        <div class="mb-3">
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#2e1b4d;color:#c4a5ff;">
                <i class="bi bi-stars me-1"></i> DON'T MISS OUT
            </span>
            <h2 class="text-white fw-bold mb-1">Featured <span style="color:#a78bfa;">Tournament</span></h2>
            <p class="text-secondary mb-0">Discover our special tournaments and compete for amazing rewards.</p>
        </div>

        @if ($weekendTournaments->isNotEmpty())
            @php
                $featured = $weekendTournaments->first();
                $maxSlots = (int) ($featured->max_slots ?? 0);
                $occupiedSlots = min($maxSlots, (int) ($featured->filled_slots ?? 0));
                $availableSlots = max(0, $maxSlots - $occupiedSlots);
                $percentage = $maxSlots > 0 ? (int) round(($occupiedSlots / $maxSlots) * 100) : 0;
                $registrationOpen = $availableSlots > 0
                    && (!$featured->registration_deadline || now()->lt($featured->registration_deadline));
            @endphp

            <div class="card border rounded-4 overflow-hidden shadow-lg" style="background:#111118;border-color:#492b6e!important;">
                <div class="row g-0">
                    <div class="col-12 col-lg-7">
                        <div class="p-3 p-lg-4 h-100" style="background:linear-gradient(135deg,#301451,#171023);">
                            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                                <span class="badge rounded-pill px-3 py-2" style="background:#7c3aed;">
                                    <i class="bi bi-star-fill me-1"></i> FEATURED TOURNAMENT
                                </span>
                                <span class="badge rounded-pill px-3 py-2 {{ $registrationOpen ? 'bg-success' : 'bg-danger' }}">
                                    {{ $registrationOpen ? 'Registration Open' : 'Registration Closed' }}
                                </span>
                            </div>

                            <h3 class="text-white fw-bold mb-2">{{ $featured->title }}</h3>
                            <p class="text-white-50 mb-3">
                                {{ $featured->description
                                    ? \Illuminate\Support\Str::limit($featured->description, 160)
                                    : 'Get your squad ready and compete against the best players in an exciting Free Fire battle.' }}
                            </p>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-dark border border-secondary px-3 py-2">
                                    <i class="bi bi-controller me-1"></i> {{ $featured->game ?? 'Free Fire' }}
                                </span>
                                <span class="badge bg-dark border border-secondary px-3 py-2">
                                    <i class="bi bi-people me-1"></i> {{ $featured->mode }}
                                </span>
                                <span class="badge bg-dark border border-secondary px-3 py-2">
                                    <i class="bi bi-geo-alt me-1"></i> {{ $featured->map_mode ?? 'TBA' }}
                                </span>
                            </div>

                            <div class="border-top pt-3" style="border-color:#59416f!important;">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <div class="rounded-3 p-2 flex-shrink-0" style="background:#49246e;">
                                        <i class="bi bi-calendar-event fs-4 text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-white-50 d-block">MATCH STARTS</small>
                                        <strong class="text-white">
                                            {{ $featured->start_at ? \Carbon\Carbon::parse($featured->start_at)->format('d M Y, h:i A') : 'To be announced' }}
                                        </strong>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 flex-shrink-0" style="background:#49246e;">
                                        <i class="bi bi-calendar-event fs-4 text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-white-50 d-block">Last date</small>
                                        <strong class="text-white">
                                            {{ $featured->registration_deadline ? \Carbon\Carbon::parse($featured->registration_deadline)->format('d M Y, h:i A') : 'To be announced' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="p-3 p-lg-4 h-100 d-flex flex-column justify-content-center">
                            <div class="rounded-4 p-3 mb-2" style="background:linear-gradient(135deg,#272033,#1b1924);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-secondary small"><i class="bi bi-trophy me-2"></i> TOTAL PRIZE POOL</span>
                                    <i class="bi bi-gem fs-5" style="color:#a3e635;"></i>
                                </div>
                                <h3 class="fw-bold mb-0" style="color:#a3e635;">৳{{ number_format((float) $featured->prize_pool, 2) }}</h3>
                            </div>

                            <div class="rounded-4 p-3 mb-3" style="background:#1c1a26;">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="text-secondary"><i class="bi bi-ticket-perforated me-2"></i> Entry Fee</span>
                                    <h5 class="text-white fw-bold mb-0">৳{{ number_format((float) $featured->entry_fee, 2) }}</h5>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-white fw-semibold">Available Slots</span>
                                    <strong style="color:#c4a5ff;">{{ $availableSlots }} / {{ $maxSlots }}</strong>
                                </div>
                                <div class="progress rounded-pill" style="height:8px;background:#34303d;">
                                    <div class="progress-bar rounded-pill" style="width:{{ $percentage }}%;background:#a78bfa;"></div>
                                </div>
                                <small class="text-secondary mt-2 d-block">{{ $percentage }}% slots occupied</small>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('show.page', $featured->slug) }}" class="btn btn-outline-light rounded-3 flex-fill fw-semibold">
                                    <i class="bi bi-eye me-1"></i> View Details
                                </a>
                                @if ($registrationOpen)
                                    <form action="{{ route('bkash.payment.create') }}" method="POST" class="flex-fill">
                                        @csrf
                                        <input type="hidden" name="tournament_id" value="{{ $featured->id }}">
                                        <button type="submit" class="btn w-100 rounded-3 fw-bold text-white" style="background:#7c3aed;">
                                            <i class="bi bi-ticket-perforated me-1"></i> Book Now
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-secondary rounded-3 flex-fill fw-bold" disabled>
                                        <i class="bi bi-lock me-1"></i> Closed
                                    </button>
                                @endif
                            </div>
                            <p class="text-secondary text-center small mt-3 mb-0">
                                <i class="bi bi-shield-check me-1"></i> Get ready for the ultimate battle!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card border rounded-4 overflow-hidden shadow-lg" style="background:#111118;border-color:#492b6e!important;">
                <div class="row g-0 align-items-center">
                    <div class="col-12 col-lg-7">
                        <div class="p-3 p-lg-4 h-100" style="background:linear-gradient(135deg,#301451,#171023);">
                            <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#7c3aed;">
                                <i class="bi bi-star-fill me-1"></i> FEATURED TOURNAMENT
                            </span>
                            <h3 class="text-white fw-bold mb-2">Something Big Is Coming!</h3>
                            <p class="text-white-50 mb-3">
                                Prepare your squad for the next exciting battle. A new featured tournament is coming soon.
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-dark border border-secondary px-3 py-2">FREE FIRE</span>
                                <span class="badge bg-dark border border-secondary px-3 py-2">SQUAD</span>
                                <span class="badge bg-dark border border-secondary px-3 py-2">COMING SOON</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="p-3 p-lg-4 text-center">
                            <i class="bi bi-trophy-fill display-3" style="color:#a78bfa;"></i>
                            <h4 class="text-white fw-bold mt-2 mb-2">Weekend Battle Cup</h4>
                            <p class="text-secondary mb-3">Stay connected. The next big battle is on its way!</p>
                            <div class="rounded-3 p-3 mb-3" style="background:#1c1a26;">
                                <h6 class="text-warning fw-bold mb-2">Entry Fee: TBA</h6>
                                <h6 class="fw-bold mb-0" style="color:#a3e635;">Prize Pool: TBA</h6>
                            </div>
                            <button type="button" class="btn w-100 rounded-3 py-2 fw-bold text-white" style="background:#392653;" disabled>
                                <i class="bi bi-clock-history me-2"></i> COMING SOON
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>


{{-- ================= ONGOING & UPCOMING TOURNAMENTS ================= --}}
@foreach ([
    [
        'items' => $ongoingTournament,
        'type' => 'ongoing',
        'title' => 'Ongoing Tournaments',
        'subtitle' => 'Explore the battles currently happening.',
        'badge' => 'ONGOING BATTLES',
        'empty' => 'No Ongoing Tournaments',
        'empty_icon' => 'broadcast',
    ],
    [
        'items' => $upcomingTournament,
        'type' => 'upcoming',
        'title' => 'Upcoming Tournaments',
        'subtitle' => 'Get ready and register for your next battle.',
        'badge' => 'COMING SOON',
        'empty' => 'No Upcoming Tournaments',
        'empty_icon' => 'calendar-event',
    ],
] as $section)
    @php $isUpcoming = $section['type'] === 'upcoming'; @endphp

    <section class="bg-dark text-white py-5">
        <div class="container">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4 pb-3 border-bottom border-secondary">
                <div>
                    <span class="badge {{ $isUpcoming ? 'bg-primary bg-opacity-25 text-primary' : 'bg-danger bg-opacity-25 text-danger' }} px-3 py-2 mb-2">
                        <i class="bi bi-{{ $isUpcoming ? 'calendar-event' : 'broadcast' }} me-1"></i>
                        {{ $section['badge'] }}
                    </span>
                    <h2 class="fw-bold mb-1">{{ $section['title'] }}</h2>
                    <p class="text-white-50 mb-0">{{ $section['subtitle'] }}</p>
                </div>

                @if ($section['items']->isNotEmpty())
                    <a href="{{ route('tournament.page') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        View All <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>

            <div class="row g-3">
                @forelse ($section['items'] as $tournament)
                    @php
                        $maxSlots = (int) ($tournament->max_slots ?? 0);
                        $occupiedSlots = min($maxSlots, (int) ($tournament->filled_slots ?? 0));
                        $availableSlots = max(0, $maxSlots - $occupiedSlots);
                        $percentage = $maxSlots > 0 ? (int) min(100, round(($occupiedSlots / $maxSlots) * 100)) : 0;
                        $registrationOpen = $availableSlots > 0
                            && (!$tournament->registration_deadline || now()->lt($tournament->registration_deadline));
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
                    @endphp

                    {{-- Mobile: 1 | Tablet: 2 | Large desktop: 4 --}}
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card h-100 border-secondary rounded-4 overflow-hidden text-white" style="background:#111118;">
                            <div class="position-relative overflow-hidden bg-black" style="height:200px;">
                                @if ($mapImage)
                                    <img src="{{ asset($mapImage) }}" alt="{{ $tournament->title }} map"
                                        class="w-100 h-100" style="object-fit:cover;" loading="lazy">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center"
                                        style="background:linear-gradient(135deg,#1d1930,#09090f);">
                                        <i class="bi bi-map display-3 text-secondary"></i>
                                    </div>
                                @endif

                                <span class="badge {{ $isUpcoming ? 'bg-primary' : 'bg-danger' }} position-absolute top-0 start-0 m-2">
                                    <i class="bi bi-{{ $isUpcoming ? 'calendar-event' : 'broadcast' }} me-1"></i>
                                    {{ $isUpcoming ? 'Upcoming' : 'Ongoing' }}
                                </span>
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                    {{ $tournament->mode }}
                                </span>

                                <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-dark bg-opacity-75">
                                    @if ($isUpcoming)
                                        <small class="text-white-50 d-block">BATTLE MAP</small>
                                    @endif
                                    <h5 class="text-white fw-bold mb-0">
                                        <i class="bi bi-geo-alt-fill me-1 text-info"></i>
                                        {{ $tournament->map_mode ?? 'Map TBA' }}
                                    </h5>
                                </div>
                            </div>

                            <div class="card-body p-3 d-flex flex-column">
                                <h5 class="fw-bold mb-3">{{ $tournament->title }}</h5>

                                @if ($isUpcoming)
                                    <div class="d-flex justify-content-between gap-2 small mb-2">
                                        <span class="text-secondary">Game</span>
                                        <strong>{{ $tournament->game ?? 'Free Fire' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between gap-2 small mb-3">
                                        <span class="text-secondary">Map</span>
                                        <strong>{{ $tournament->map_mode ?? 'Map TBA' }}</strong>
                                    </div>
                                    <hr class="border-secondary my-3">
                                    <div class="d-flex justify-content-between gap-2 mb-3">
                                        <span class="text-secondary small">
                                            <i class="bi bi-calendar-event text-info me-1"></i> Match Starts
                                        </span>
                                        <strong class="small text-end">
                                            {{ $tournament->start_at ? \Carbon\Carbon::parse($tournament->start_at)->format('d M Y, h:i A') : 'Not announced' }}
                                        </strong>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-between gap-2 mb-3">
                                    <span class="text-secondary small">
                                        <i class="bi bi-clock-history text-warning me-1"></i> Last Date
                                    </span>
                                    <strong class="small text-warning text-end">
                                        {{ $tournament->registration_deadline ? \Carbon\Carbon::parse($tournament->registration_deadline)->format('d M Y, h:i A') : 'Not announced' }}
                                    </strong>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="rounded-3 p-2 h-100" style="background:#1c1a26;">
                                            <small class="text-secondary">Entry Fee</small>
                                            <h5 class="text-warning fw-bold mb-0">৳{{ number_format((float) $tournament->entry_fee, 2) }}</h5>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="rounded-3 p-2 h-100" style="background:#1c1a26;">
                                            <small class="text-secondary">Prize Pool</small>
                                            <h5 class="text-success fw-bold mb-0">৳{{ number_format((float) $tournament->prize_pool, 2) }}</h5>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between gap-2 mb-2">
                                        <small class="text-secondary">Slots</small>
                                        <small class="text-info fw-bold">{{ $availableSlots }} / {{ $maxSlots }} Available</small>
                                    </div>
                                    <div class="progress" style="height:6px;background:#34303d;">
                                        <div class="progress-bar {{ $availableSlots > 0 ? 'bg-warning' : 'bg-danger' }}"
                                            style="width:{{ $percentage }}%;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between gap-2 mt-2">
                                        <small class="text-secondary">{{ $occupiedSlots }} Registered</small>
                                        <small class="{{ $availableSlots > 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $availableSlots > 0 ? 'Slots Available' : 'Fully Booked' }}
                                        </small>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    @if ($isRegistered)
                                        <button type="button" class="btn btn-success btn-sm w-100 py-2" disabled>
                                            <i class="bi bi-check-circle-fill me-1"></i> Already Registered
                                        </button>
                                    @elseif ($registrationOpen)
                                        <form action="{{ route('bkash.payment.create') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="tournament_id" value="{{ $tournament->id }}">
                                            <button type="submit" class="btn btn-primary btn-sm w-100 py-2">
                                                <i class="bi bi-controller me-1"></i> Book Now
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary btn-sm w-100 py-2" disabled>
                                            <i class="bi bi-lock-fill me-1"></i> Registration Closed
                                        </button>
                                    @endif

                                    <a href="{{ route('show.page', ['slug' => $tournament->slug]) }}"
                                        class="btn btn-outline-warning btn-sm w-100 mt-2 py-2">
                                        View Details <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 border border-secondary rounded-4 bg-black">
                            <i class="bi bi-{{ $section['empty_icon'] }} display-3 text-warning"></i>
                            <h4 class="fw-bold mt-3">{{ $section['empty'] }}</h4>
                            <p class="text-secondary mb-3">New battles are coming soon. Stay connected!</p>
                            <a href="{{ url('/tournaments') }}" class="btn btn-outline-warning">
                                Explore Tournaments <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($section['items']->hasPages())
                <div class="mt-4">
                    <x-es-pagination :paginator="$section['items']" />
                </div>
            @endif
        </div>
    </section>
@endforeach