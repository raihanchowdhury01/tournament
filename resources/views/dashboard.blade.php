<x-app-layout>

    <style>
        .es-dashboard {
            --bg: #080d19;
            --panel: #111a2c;
            --panel-2: #0c1424;
            --line: #263650;
            --muted: #91a0b8;
            --text: #f4f7fc;
            --purple: #a78bfa;
            --blue: #60a5fa;
            --green: #4ade80;
            --yellow: #fbbf24;
            min-height: 100vh;
            padding: 28px 14px 54px;
            background: var(--bg);
            color: var(--text);
        }

        .es-wrap {
            width: min(1180px, 100%);
            margin: 0 auto;
        }

        .es-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .es-title h1 {
            margin: 0;
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 850;
            letter-spacing: -.5px;
        }

        .es-title p {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .es-actions {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .es-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 10px 14px;
            color: #eaf0ff;
            background: #18243a;
            text-decoration: none;
            font-size: 12px;
            font-weight: 750;
            transition: .2s;
        }

        .es-btn:hover {
            transform: translateY(-2px);
            color: white;
            border-color: #6475a0;
        }

        .es-btn-primary {
            border-color: transparent;
            background: linear-gradient(120deg, #7c3aed, #4f46e5);
        }

        .es-btn-gold {
            border-color: #8a6827;
            background: #392b14;
            color: #fcd878;
        }

        .es-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 25px;
            border: 1px solid #344365;
            border-radius: 18px;
            margin-bottom: 18px;
            background: radial-gradient(circle at 85% 15%, rgba(124, 58, 237, .28), transparent 34%),
                linear-gradient(120deg, #182640, #111a2d);
        }

        .es-hero:after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: 4%;
            top: -155px;
            border: 1px solid rgba(196, 181, 253, .18);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(196, 181, 253, .025), 0 0 0 50px rgba(196, 181, 253, .02);
            pointer-events: none;
        }

        .es-identity {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
            position: relative;
            z-index: 1;
        }

        .es-avatar {
            width: 76px;
            height: 76px;
            flex: 0 0 76px;
            border-radius: 18px;
            object-fit: cover;
            border: 2px solid #9b82f5;
        }

        .es-identity h2 {
            margin: 0;
            font-size: 21px;
            font-weight: 850;
            overflow-wrap: anywhere;
        }

        .es-identity p {
            margin: 5px 0 10px;
            color: #b8c5dc;
            font-size: 12px;
        }

        .es-tags {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .es-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
            background: #28234b;
            color: #d5c9ff;
            border: 1px solid #51417f;
        }

        .es-tag-green {
            background: #123126;
            border-color: #245b43;
            color: #86efac;
        }

        .es-hero-note {
            position: relative;
            z-index: 1;
            color: #c4cee0;
            font-size: 12px;
            text-align: right;
            max-width: 230px;
            line-height: 1.6;
        }

        .es-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 19px;
        }

        .es-stat,
        .es-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
        }

        .es-stat {
            padding: 17px;
            min-width: 0;
        }

        .es-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: var(--muted);
            font-size: 11px;
        }

        .es-stat-icon {
            display: grid;
            place-items: center;
            width: 31px;
            height: 31px;
            border-radius: 9px;
            background: #28234b;
            color: #c4b5fd;
            font-size: 15px;
        }

        .es-stat strong {
            display: block;
            margin-top: 11px;
            font-size: 24px;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .es-stat small {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
        }

        .es-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(270px, .85fr);
            gap: 17px;
            align-items: start;
        }

        .es-card {
            padding: 19px;
            margin-bottom: 17px;
            min-width: 0;
        }

        .es-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
        }

        .es-card-head h3 {
            margin: 0;
            font-size: 15px;
            font-weight: 850;
        }

        .es-card-head span {
            color: var(--muted);
            font-size: 10px;
        }

        .es-link {
            color: #b8a5ff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
        }

        .es-link:hover {
            color: white;
        }

        .es-list {
            display: grid;
            gap: 10px;
        }

        .es-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px;
            background: var(--panel-2);
            border: 1px solid #22314a;
            border-radius: 10px;
        }

        .es-row-main {
            min-width: 0;
        }

        .es-row-main strong {
            display: block;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .es-row-main small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
            line-height: 1.5;
        }

        .es-status {
            flex: 0 0 auto;
            border-radius: 20px;
            padding: 5px 8px;
            font-size: 9px;
            font-weight: 850;
            text-transform: capitalize;
            background: #26334b;
            color: #cbd5e1;
        }

        .es-status.approved,
        .es-status.completed,
        .es-status.active {
            background: #123526;
            color: #86efac;
        }

        .es-status.pending,
        .es-status.processing {
            background: #3a2d14;
            color: #fcd34d;
        }

        .es-status.rejected,
        .es-status.failed,
        .es-status.expired {
            background: #3b1d29;
            color: #fda4af;
        }

        .es-empty {
            padding: 22px 12px;
            text-align: center;
            border: 1px dashed #34445f;
            border-radius: 10px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .es-empty i {
            display: block;
            font-size: 22px;
            color: #9c8be0;
            margin-bottom: 8px;
        }

        .es-profile-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid #263650;
            font-size: 11px;
        }

        .es-profile-line:last-child {
            border: 0;
        }

        .es-profile-line span:first-child {
            color: var(--muted);
        }

        .es-profile-line strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .es-subscription {
            border: 1px solid #5a4a87;
            border-radius: 12px;
            padding: 15px;
            background: radial-gradient(circle at top right, rgba(124, 58, 237, .2), transparent 55%), #17172d;
        }

        .es-subscription h4 {
            margin: 0 0 6px;
            font-size: 14px;
            font-weight: 850;
        }

        .es-subscription p {
            color: #b9c4d8;
            font-size: 10px;
            line-height: 1.6;
            margin: 0 0 12px;
        }

        .es-sub-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .es-notice {
            margin-top: 10px;
            padding: 10px 11px;
            border-radius: 9px;
            background: #0d1d2c;
            border: 1px solid #23445a;
            color: #a8d9ee;
            font-size: 10px;
            line-height: 1.6;
        }

        .es-table-wrap {
            overflow-x: auto;
        }

        .es-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 520px;
        }

        .es-table th,
        .es-table td {
            padding: 11px 9px;
            text-align: left;
            border-bottom: 1px solid #263650;
            font-size: 10px;
        }

        .es-table th {
            color: var(--muted);
            font-weight: 750;
        }

        .es-table td {
            color: #e5eaf4;
        }

        .es-table tr:last-child td {
            border-bottom: 0;
        }

        .es-bottom-nav {
            display: none;
        }

        @media(max-width:850px) {
            .es-main-grid {
                grid-template-columns: 1fr;
            }

            .es-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .es-hero-note {
                display: none;
            }
        }

        @media(max-width:560px) {
            .es-dashboard {
                padding: 19px 11px 88px;
            }

            .es-topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .es-actions {
                width: 100%;
            }

            .es-actions .es-btn {
                flex: 1;
            }

            .es-hero {
                padding: 18px 15px;
            }

            .es-identity {
                align-items: flex-start;
                gap: 12px;
            }

            .es-avatar {
                width: 59px;
                height: 59px;
                flex-basis: 59px;
                border-radius: 14px;
            }

            .es-identity h2 {
                font-size: 17px;
            }

            .es-identity p {
                font-size: 10px;
            }

            .es-stat {
                padding: 13px;
            }

            .es-stat strong {
                font-size: 21px;
            }

            .es-card {
                padding: 15px 12px;
            }

            .es-row {
                align-items: flex-start;
                padding: 11px;
            }

            .es-bottom-nav {
                position: fixed;
                z-index: 50;
                left: 10px;
                right: 10px;
                bottom: 9px;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 3px;
                padding: 7px;
                border: 1px solid #34435d;
                border-radius: 15px;
                background: rgba(12, 20, 36, .96);
                backdrop-filter: blur(14px);
                box-shadow: 0 10px 35px rgba(0, 0, 0, .4);
            }

            .es-bottom-nav a {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                color: #aab7cd;
                text-decoration: none;
                font-size: 9px;
                font-weight: 700;
                padding: 5px 2px;
            }

            .es-bottom-nav i {
                font-size: 15px;
            }

            .es-bottom-nav a.active {
                color: #c4b5fd;
            }
        }
    </style>

    <div class="es-dashboard">
        <div class="es-wrap">
            <header class="es-topbar">
                <div class="es-title">
                    <h1>Dashboard</h1>
                    <p>Welcome back, {{ Auth::user()->name }}. Here's your account overview.</p>
                </div>
                <div class="es-actions">
                    <a href="{{ route('home.page') }}" class="es-btn"><i class="fas fa-home"></i> Home</a>
                    @if ($hasValidPayment && $hasOrganizerSubscription)
                        <a href="{{ route('admin.page') }}" class="es-btn es-btn-primary">
                            <i class="fas fa-crown"></i> Admin Dashboard
                        </a>
                    @elseif ($hasValidPayment && !$hasOrganizerSubscription)
                        <a href="{{ route('organizer.application') }}" class="es-btn es-btn-primary">
                            <i class="fas fa-user-edit"></i> Organizer Verify
                        </a>
                    @else
                        <a href="{{ route('subscription.page') }}" class="es-btn es-btn-primary">
                            <i class="fas fa-user-edit"></i> Plan
                        </a>
                    @endif
                </div>
            </header>

            <section class="es-hero">
                <div class="es-identity">
                    @php
                        $user = Auth::user();

                        $avatar = $user->avatarUrl;

                        $defaultAvatars = [
                            'images/Boy.png',
                            'images/Girl.png',
                            'images/Man.png',
                            'images/free_fire_Girl.png',
                        ];

                        if (empty($avatar)) {
                            $avatar = asset($defaultAvatars[array_rand($defaultAvatars)]);
                        }
                    @endphp

                    <img src="{{ $avatar }}" alt="Profile avatar" class="es-avatar">
                    <div>
                        <h2>{{ Auth::user()->name }}</h2>
                        <p>{{ Auth::user()->in_game_name ?: 'In-game name not added' }} ·
                            {{ ucfirst(str_replace('_', ' ', Auth::user()->userType)) }}</p>
                        <div class="es-tags">
                            <span class="es-tag"><i class="fas fa-gamepad"></i> E-Sports Member</span>
                            @if (Auth::user()->hasVerifiedEmail())
                                <span class="es-tag es-tag-green"><i class="fas fa-check-circle"></i> Email
                                    Verified</span>
                            @else
                                <span class="es-tag"><i class="fas fa-exclamation-circle"></i>Not Verify Email</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="es-hero-note">
                    Manage your tournaments, registrations, payments and account activities from one place.
                </div>
            </section>

            <section class="es-stats">
                <div class="es-stat">
                    <div class="es-stat-top"><span>Total Tournament</span>
                        <span class="es-stat-icon">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                    </div>
                    @if ($totalTournaments > 0)
                        <strong>{{ $totalTournaments }}</strong><small>Total tournament entries</small>
                    @else
                        <strong>0</strong><small>Total tournament entries</small>
                    @endif
                </div>
                <div class="es-stat">
                    <div class="es-stat-top"><span>Ongoing Tournament</span>
                        <span class="es-stat-icon">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                    </div>
                    @if ($ongoingCount > 0)
                        <strong>{{ $ongoingCount }}</strong><small>Total tournament entries</small>
                    @else
                        <strong>0</strong><small>Total tournament entries</small>
                    @endif
                </div>
                <div class="es-stat">
                    <div class="es-stat-top"><span>Upcoming</span>
                        <!-- Calendar -->
                        <span class="es-stat-icon">
                            <i class="bi bi-calendar-event"></i>
                        </span>
                    </div>
                    @if ($upcomingCount > 0)
                        <strong>{{ $upcomingCount }}</strong>
                    @else
                        <strong>0</strong>
                        <small>Future tournament dates</small>
                    @endif
                </div>
                <div class="es-stat">
                    <div class="es-stat-top"><span>Completed</span>
                        <!-- Tournament / Flag -->
                        <span class="es-stat-icon">
                            <i class="bi bi-flag-fill"></i>
                        </span>
                    </div>
                    @if ($completedCount > 0)
                        <strong>{{ $completedCount }}</strong><small>Past tournament dates</small>
                    @else
                        <strong>0</strong><small>Past tournament dates</small>
                    @endif
                </div>
                <div class="es-stat">
                    <div class="es-stat-top"><span>Total Paid</span>
                        <!-- Wallet -->
                        <span class="es-stat-icon">
                            <i class="bi bi-wallet2"></i>
                        </span>
                    </div>
                    @if ($totalPayments > 0)
                        <strong>৳ {{ number_format((float) $totalPayments, 2) }}</strong><small>Successful payments
                            only</small>
                    @else
                        <strong>৳ 0.00</strong><small>Successful payments only</small>
                    @endif
                </div>
            </section>

            <div class="es-main-grid">
                <main>
                    <section class="es-card">
                        <div class="es-card-head">
                            <h3><i class="fas fa-trophy" style="color:#a78bfa;margin-right:7px"></i> My Registrations
                            </h3>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if ($tournaments->isNotEmpty())

                            <div class="es-tournament-table-wrapper">

                                <table class="es-tournament-table">

                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Tournament</th>
                                            <th>Mode</th>
                                            <th>Map Mode</th>
                                            <th>Start Date</th>
                                            <th>Team</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($tournaments as $index => $tournament)
                                            <tr>
                                                <td data-label="#">
                                                    {{ $index + 1 }}
                                                </td>

                                                <td data-label="Tournament">
                                                    <strong>
                                                        {{ $tournament->title }}
                                                    </strong>

                                                    @if ($tournament->admin_note)
                                                        <small class="es-admin-note">
                                                            {{ $tournament->admin_note }}
                                                        </small>
                                                    @endif
                                                </td>

                                                <td data-label="Mode">
                                                    {{ $tournament->mode ? strtoupper($tournament->mode) : 'N/A' }}
                                                </td>
                                                <td data-label="Mode">
                                                    {{ $tournament->mode ? strtoupper($tournament->map_mode) : 'N/A' }}
                                                </td>

                                                <td data-label="Start Date">
                                                    {{ $tournament->start_at
                                                        ? \Illuminate\Support\Carbon::parse($tournament->start_at)->format('d M Y, h:i A')
                                                        : 'Not scheduled' }}
                                                </td>

                                                <td data-label="Team">
                                                    {{ $tournament->team?->name ?? 'Solo / N/A' }}
                                                </td>

                                                <td data-label="Status">

                                                    @php
                                                        $now = now();

                                                        $checkInOpen = $tournament->check_in_opens_at
                                                            ? \Carbon\Carbon::parse($tournament->check_in_opens_at)
                                                            : null;

                                                        $checkInClose = $tournament->check_in_closes_at
                                                            ? \Carbon\Carbon::parse($tournament->check_in_closes_at)
                                                            : null;

                                                        $canCheckIn =
                                                            $checkInOpen &&
                                                            $checkInClose &&
                                                            $now->between($checkInOpen, $checkInClose);
                                                    @endphp

                                                    @if (!$checkInOpen || !$checkInClose)
                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            Check In Unavailable
                                                        </button>
                                                    @elseif ($now->lt($checkInOpen))
                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            Check In Not Started
                                                        </button>
                                                    @elseif ($canCheckIn)
                                                        <form
                                                            action="{{ route('tournament.checkin', [
                                                                'account_id' => $tournament->account_id,
                                                            ]) }}"
                                                            method="POST">

                                                            @csrf

                                                            <button type="submit" class="btn btn-success btn-sm">
                                                                <i class="fas fa-check-circle"></i>
                                                                Check In
                                                            </button>

                                                        </form>
                                                    @else
                                                        <button class="btn btn-danger btn-sm" disabled>
                                                            Check In Closed
                                                        </button>
                                                    @endif

                                                </td>
                                            </tr>
                                        @endforeach
                                        <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$tournamentsRegistration" />

                                    </tbody>

                                </table>

                            </div>
                        @else
                            <div class="es-empty">
                                <i class="fas fa-trophy"></i> You haven't registered for any tournament yet.
                                <br>
                                <a class="es-link" href="{{ route('organizer.page') }}">
                                    Explore tournaments
                                </a>
                            </div>

                        @endif

                    </section>
                    <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$tournamentsRegistration" />

                    <section class="es-card" id="payment-history">
                        <div class="es-card-head">
                            <h3><i class="fas fa-receipt" style="color:#60a5fa;margin-right:7px"></i> Recent Payment
                                History</h3>
                            <span>Latest transactions</span>
                        </div>
                        @if ($paymentsHistory->isNotEmpty())
                            <div class="es-table-wrap">
                                <table class="es-table">
                                    <thead>
                                        <tr>
                                            <th>Payment</th>
                                            <th>Reason</th>
                                            <th>Amount</th>
                                            <th>Transaction ID</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($paymentsHistory as $payment)
                                            @php $payStatus = strtolower($payment->status ?? 'pending'); @endphp
                                            <tr>
                                                <td>{{ $payment->payment_method ?? ($payment->method ?? 'Tournament / Subscription') }}
                                                </td>
                                                <td>
                                                    @if ($payment->subscription_plan_id)
                                                        {{ $payment->subscriptionPlan->name ?? 'Subscription Plan' }}
                                                    @elseif ($payment->tournament_id)
                                                        {{ $payment->tournament->title ?? 'Tournament Payment' }}
                                                    @else
                                                        {{ $payment->purpose ?? 'Other Payment' }}
                                                    @endif
                                                </td>
                                                <td>৳{{ number_format((float) ($payment->amount ?? 0), 2) }}</td>
                                                <td>{{ $payment->transaction_id ?: 'Processing' }}</td>
                                                <td><span
                                                        class="es-status {{ $payStatus }}">{{ ucfirst($payStatus) }}</span>
                                                </td>
                                                <td>{{ $payment->created_at?->format('d M Y') ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="es-empty"><i class="fas fa-wallet"></i>No payment records found.</div>
                        @endif
                        <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$paymentsHistory" />
                    </section>
                </main>

                <aside>
                    <section class="es-card">

                        {{-- Active Subscription Demo --}}
                        <div class="container py-4">

                            <h4 class="mb-4">My Tournament Rooms</h4>

                            @forelse($roomAndPassword as $tournament)
                                <div class="card mb-3">
                                    <div class="card-body">

                                        <h5>{{ $tournament->title }}</h5>

                                        <p>
                                            Room ID:
                                            <strong>{{ $tournament->roomDetail->room_id }}</strong>
                                        </p>

                                        <p>
                                            Room Password:
                                            <strong>
                                                {{ $tournament->roomDetail->room_password }}
                                            </strong>
                                        </p>

                                        @if ($tournament->roomDetail->organizer_message)
                                            <p>
                                                Organizer Message:
                                                {{ $tournament->roomDetail->organizer_message }}
                                            </p>
                                        @endif

                                        <p>
                                            Published:
                                            {{ $tournament->roomDetail->published_at->format('d M Y, h:i A') }}
                                        </p>

                                    </div>
                                </div>

                            @empty

                                <div class="alert alert-info">
                                    No published tournament rooms are available for your account.
                                </div>
                            @endforelse

                        </div>

                        {{-- Pending Subscription Demo --}}
                        <div style="margin-top:13px">

                            <div class="es-card-head" style="margin-bottom:9px">
                                <h3 style="font-size:12px">
                                    Pending Confirmation
                                </h3>
                            </div>

                            <div class="es-list">

                                <div class="es-row">

                                    <div class="es-row-main">
                                        <strong>Premium Organizer Plan</strong>
                                        <small>Purchased: 28 Nov 2026</small>
                                    </div>

                                    <span class="es-status pending"> Pending </span>

                                </div>

                            </div>
                        </div>

                        {{-- Subscription Notice --}}
                        <div class="es-notice">
                            Your organizer subscription is currently active. Please renew your subscription before the
                            expiration date to continue enjoying organizer features.
                        </div>

                    </section>


                    <section class="es-card">
                        <div class="es-card-head">
                            <h3><i class="fas fa-user-circle" style="color:#a78bfa;margin-right:7px"></i> Account
                                Details</h3>
                        </div>
                        <div class="es-profile-line"><span>Account
                                type</span><strong>{{ ucfirst(str_replace('_', ' ', Auth::user()->userType)) }}</strong>
                        </div>
                        <div class="es-profile-line"><span>Account
                                ID</span><strong>{{ ucfirst(str_replace('_', ' ', Auth::user()->account_id)) }}</strong>
                        </div>
                        <div class="es-profile-line"><span>Email</span><strong>{{ Auth::user()->email }}</strong>
                        </div>
                        <div class="es-profile-line">
                            <span>Phone</span><strong>{{ Auth::user()->phone ?: 'Not added' }}</strong>
                        </div>
                        <div class="es-profile-line"><span>Player
                                UID</span><strong>{{ Auth::user()->player_uid ?: 'Not added' }}</strong></div>
                        <div class="es-profile-line"><span>Member
                                since</span><strong>{{ Auth::user()->created_at?->format('d M Y') ?? '—' }}</strong>
                        </div>
                        <a href="#" class="es-btn" style="width:100%;margin-top:14px"><i
                                class="fas fa-edit"></i> Update Profile</a>
                    </section>

                    {{-- @if ($isAdmin) --}}
                    <section class="es-card">
                        <div class="es-card-head">
                            <h3><i class="fas fa-shield-alt" style="color:#4ade80;margin-right:7px"></i>
                                Administration</h3>
                        </div>
                        <p style="font-size:11px;color:#91a0b8;line-height:1.7;margin:0 0 12px">Manage tournaments,
                            users, registrations and platform operations.</p>
                        <a href="{{ route('dashboard.teams.index') }}" class="es-btn es-btn-primary"
                            style="width:100%"><i class="fas fa-user-shield"></i> Open Admin Panel</a>
                        {{-- <a href="{{ $adminUrl }}" class="es-btn es-btn-primary" style="width:100%"><i class="fas fa-user-shield"></i> Open Admin Panel</a> --}}
                    </section>
                    {{-- @endif --}}
                </aside>
            </div>
        </div>

        <nav class="es-bottom-nav" aria-label="Dashboard navigation">
            <a href="#"><i class="fas fa-home"></i><span>Home</span></a>
            <a href="#" class="active"><i class="fas fa-trophy"></i><span>My Games</span></a>
            <a href="#payment-history"><i class="fas fa-wallet"></i><span>Payments</span></a>
            <a href="#"><i class="fas fa-user"></i><span>Profile</span></a>
        </nav>
    </div>
</x-app-layout>
