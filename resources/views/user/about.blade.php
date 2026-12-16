@extends('user.master')

@section('title', 'About Us')

@section('content')

<main class="about-page">

    {{-- HERO SECTION --}}
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content">
                <span class="about-label">ABOUT OUR PLATFORM</span>

                <h1>
                    Level Up Your Game.<br>
                    <span>Compete. Win. Repeat.</span>
                </h1>

                <p>
                    We are building a competitive gaming platform where
                    passionate players can join tournaments, showcase their
                    skills, and compete for exciting rewards.
                </p>

                <a href="{{ route('organizer.page') }}"
                   class="about-btn">
                    Explore Tournaments
                </a>
            </div>
        </div>
    </section>


    {{-- WHO WE ARE --}}
    <section class="about-section">
        <div class="container">
            <div class="about-grid">

                <div class="about-text">
                    <span class="section-label">WHO WE ARE</span>

                    <h2>
                        A Platform Built<br>
                        <span>For Gamers</span>
                    </h2>

                    <p>
                        Our platform is designed for gaming communities
                        and competitive players who want to experience
                        organized esports tournaments in a simple,
                        transparent, and accessible way.
                    </p>

                    <p>
                        From tournament registration to match results,
                        we aim to make the entire competition journey
                        easier for players and organizers.
                    </p>
                </div>

                <div class="about-visual">
                    <div class="about-visual-card">
                        <div class="visual-icon">🎮</div>
                        <h3>Play With Passion</h3>
                        <p>Compete with skill. Grow with every match.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- MISSION & VISION --}}
    <section class="mission-section">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">OUR PURPOSE</span>
                <h2>Mission & Vision</h2>
                <p>Our goals for the future of competitive gaming.</p>
            </div>

            <div class="mission-grid">

                <div class="mission-card">
                    <div class="mission-icon">🎯</div>
                    <h3>Our Mission</h3>
                    <p>
                        To make competitive gaming more accessible by
                        providing an organized platform where players
                        can join tournaments, compete fairly, and
                        improve their skills.
                    </p>
                </div>

                <div class="mission-card">
                    <div class="mission-icon">🚀</div>
                    <h3>Our Vision</h3>
                    <p>
                        To build a trusted esports community and create
                        opportunities for gamers to participate in
                        competitive events and grow together.
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- PLATFORM FEATURES --}}
    <section class="about-section features-section">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">WHAT WE OFFER</span>
                <h2>Everything You Need to Compete</h2>
                <p>
                    Essential tools for players and tournament organizers.
                </p>
            </div>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3>Competitive Tournaments</h3>
                    <p>
                        Discover tournaments and compete against
                        other players.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Team Registration</h3>
                    <p>
                        Register your team and manage your tournament
                        participation.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h3>Secure Payments</h3>
                    <p>
                        Complete entry payments through the available
                        payment system.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Match Results</h3>
                    <p>
                        Follow match results, placements, and
                        competition updates.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>Organizer Tools</h3>
                    <p>
                        Manage tournaments, registrations,
                        participants, and match information.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Easy Experience</h3>
                    <p>
                        Enjoy a simple and user-friendly
                        tournament experience.
                    </p>
                </div>

            </div>
        </div>
    </section>


    {{-- HOW IT WORKS --}}
    <section class="how-section">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">START PLAYING</span>
                <h2>How It Works</h2>
                <p>Getting started is simple.</p>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <span class="step-number">01</span>
                    <h3>Create Your Account</h3>
                    <p>Sign up and set up your player profile.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">02</span>
                    <h3>Choose a Tournament</h3>
                    <p>Find a tournament that matches your interest.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">03</span>
                    <h3>Register & Compete</h3>
                    <p>Complete registration and get ready to play.</p>
                </div>

                <div class="step-card">
                    <span class="step-number">04</span>
                    <h3>Play & Win</h3>
                    <p>Compete, perform, and track your results.</p>
                </div>

            </div>
        </div>
    </section>


    {{-- CTA --}}
    <section class="about-cta">
        <div class="container">
            <h2>Ready to Enter the Arena?</h2>

            <p>
                Find your next tournament, bring your team,
                and prove what you can do.
            </p>

            <a href="{{ route('organizer.page') }}"
               class="about-btn">
                Join a Tournament
            </a>
        </div>
    </section>

</main>

@endsection
