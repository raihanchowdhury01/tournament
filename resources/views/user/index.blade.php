@extends('user.master')

@section('title', 'Home | RFF Tournament')

@section('description', 'Join Free Fire tournaments, compete with players and win prizes.')

@section('content')

    {{-- Hero Section --}}
    <section class="hero">
        <div class="container hero-grid">

            <div class="hero-content">
                <span class="hero-badge">YOUR NEXT BATTLE STARTS HERE</span>

                <h1>
                    YOUR GAME.
                    <span>YOUR GLORY.</span>
                </h1>

                <p>
                    Join exciting Free Fire tournaments, challenge talented
                    players and prove your skills.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('organizer.page') }}" class="btn btn-primary">
                        Explore Tournaments
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-outline">
                        Join Now
                    </a>
                </div>

                <div class="hero-features">
                    <span>✓ Competitive Matches</span>
                    <span>✓ Fair Play</span>
                    <span>✓ Gaming Community</span>
                </div>
            </div>

            <div class="hero-image">
                <div class="hero-image-content">
                    <span>READY FOR BATTLE?</span>
                    <h2>ENTER THE ARENA</h2>
                </div>
            </div>

        </div>
    </section>

    {{-- Statistics --}}
    <section class="stats-section">
        <div class="container stats-grid">

            <div class="stat-card">
                <span>👥</span>
                <h2>{{ $user->count() }}+</h2>
                <p>Players</p>
            </div>

            <div class="stat-card">
                <span>🏆</span>
                <h2>{{ $tournament->count() }}+</h2>
                <p>Tournaments</p>
            </div>

            <div class="stat-card">
                <span>🎮</span>
                <h2>{{ $tournamentMatch->count() }}+</h2>
                <p>Matches</p>
            </div>

            <div class="stat-card">
                <span>💰</span>
                <h2>৳{{ number_format($totalPrizePool) }}+</h2>
                <p>Prize Pool</p>
            </div>

        </div>
    </section>
    @include('user.master_item')

    {{-- How to Participate --}}
    <section class="section">
        <div class="container">

            <div class="section-heading center-heading">
                <div>
                    <span class="section-subtitle">GET STARTED</span>
                    <h2>How to Participate</h2>
                    <p>Four simple steps to enter the competition.</p>
                </div>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <span class="step-number">01</span>
                    <div class="step-icon">👤</div>
                    <h3>Create Account</h3>
                    <p>Register your account on our platform.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">02</span>
                    <div class="step-icon">🎮</div>
                    <h3>Verify Your UID</h3>
                    <p>Submit your Free Fire player details.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">03</span>
                    <div class="step-icon">🏆</div>
                    <h3>Join Tournament</h3>
                    <p>Select a tournament and complete registration.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">04</span>
                    <div class="step-icon">🥇</div>
                    <h3>Play & Win</h3>
                    <p>Compete and climb the leaderboard.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section class="section">
        <div class="container">

            <div class="cta-card">
                <span class="section-subtitle">YOUR JOURNEY STARTS TODAY</span>

                <h2>Ready to Become a Champion?</h2>

                <p>
                    Create your account and get ready for your next competitive battle.
                </p>

                <a href="{{ url('/register') }}" class="btn btn-primary">
                    Create Your Account →
                </a>
            </div>

        </div>
    </section>

@endsection
