<x-app-layout>

    <div class="tournament-page">
        <div class="tournament-container">

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <div class="page-heading">
                <div>
                    <h1>Available Tournaments</h1>
                    <p>Choose a tournament and register your team.</p>
                </div>

                <a href="{{ route('player.tournaments.my-registrations') }}"
                   class="secondary-btn">
                    My Registrations
                </a>
            </div>

            @if($tournaments->count())

                <div class="tournament-grid">

                    @foreach($tournaments as $tournament)

                        <div class="tournament-card">

                            <span class="game-label">
                                {{ $tournament->game }}
                            </span>

                            <h2>{{ $tournament->title }}</h2>

                            <p class="tournament-slug">
                                {{ $tournament->slug }}
                            </p>

                            <a href="{{ route('player.tournaments.register', $tournament) }}"
                               class="register-btn">
                                Register Your Team
                            </a>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <h2>No Tournaments Available</h2>
                    <p>Please check again later.</p>
                </div>

            @endif

        </div>
    </div>

</x-app-layout>