<x-app-layout>

    <div class="tournament-page">
        <div class="tournament-container">

            <div class="page-heading">
                <div>
                    <h1>Register Your Team</h1>
                    <p>{{ $tournament->title }}</p>
                </div>

                <a href="{{ route('player.tournaments.index') }}"
                   class="secondary-btn">
                    Back
                </a>
            </div>

            <div class="registration-card">

                <div class="tournament-info">
                    <h2>{{ $tournament->title }}</h2>
                    <p>Game: {{ $tournament->game }}</p>
                </div>

                @if($teams->count())

                    <form action="{{ route('player.tournaments.store', $tournament) }}"
                          method="POST">

                        @csrf

                        <div class="form-group">
                            <label>Select Your Team</label>

                            <select name="team_id" required>
                                <option value="">Choose a team</option>

                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}"
                                        {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('team_id')
                                <small class="error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="registration-notice">
                            <strong>Important:</strong>
                            <p>Only the Team Captain can submit a registration.</p>
                            <p>Your application will remain Pending until Admin approval.</p>
                        </div>

                        <button type="submit" class="register-btn">
                            Submit Registration
                        </button>

                    </form>

                @else

                    <div class="empty-state">
                        <h3>No Team Found</h3>
                        <p>You need to create a team and become its Captain first.</p>

                        <a href="{{ route('player.teams.create') }}"
                           class="register-btn">
                            Create Team
                        </a>
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>