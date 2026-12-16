<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\MatchResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MatchResultController extends Controller
{

    public function index()
    {
        $results = MatchResult::with([
            'tournament',
            'team',
            'registration.user',
            'players',
            'images',
        ])
            ->whereHas('tournament', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->paginate(15);

        return view('organizer.results.home', compact('results'));
    }

    /*
    |--------------------------------------------------------------------------
    | Check Organizer Tournament Ownership
    |--------------------------------------------------------------------------
    */

    private function authorizeTournament(Tournament $tournament): void
    {
        abort_unless(
            $tournament->user_id === Auth::id(),
            403,
            'Unauthorized tournament access.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Account ID Generator
    |--------------------------------------------------------------------------
    */

    private function generateAccountId(
        string $model,
        int $length
    ): string {

        do {
            $accountId = strtoupper(Str::random($length));

            $exists = $model::where(
                'account_id',
                $accountId
            )->exists();
        } while ($exists);

        return $accountId;
    }

    /*
    |--------------------------------------------------------------------------
    | Create Result Page
    |--------------------------------------------------------------------------
    */

    public function create(Tournament $tournament)
    {
        $this->authorizeTournament($tournament);

        return view('organizer.results.form', compact(
            'tournament'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Registered Player / Team Autocomplete
    |--------------------------------------------------------------------------
    */

    public function players(Request $request, Tournament $tournament)
    {


        $this->authorizeTournament($tournament);

        $search = trim((string) $request->query('search'));

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $mode = strtolower($tournament->mode);

        $registrations = TournamentRegistration::query()
            ->where('tournament_id', $tournament->id)

            // Already submitted registrations cannot be selected again.
            ->whereDoesntHave('matchResult')

            ->with([
                'user',
                'team.members',
                'players',
            ])

            ->where(function ($query) use ($search, $mode) {


                if ($mode === 'solo') {

                    $query->whereHas('user', function ($userQuery) use ($search) {

                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('account_id', 'like', "%{$search}%")
                            ->orWhere('in_game_name', 'like', "%{$search}%")
                            ->orWhere('player_uid', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
                } else {

                    $query->where(function ($teamQuery) use ($search) {

                        // Search by Team information
                        $teamQuery->whereHas('team', function ($q) use ($search) {

                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('account_id', 'like', "%{$search}%");
                        })

                            // Search by current team members
                            ->orWhereHas('team.members', function ($q) use ($search) {

                                $q->where('name', 'like', "%{$search}%")
                                    ->orWhere('account_id', 'like', "%{$search}%")
                                    ->orWhere('in_game_name', 'like', "%{$search}%")
                                    ->orWhere('player_uid', 'like', "%{$search}%");
                            })

                            // Search by registered tournament players
                            ->orWhereHas('players', function ($q) use ($search) {

                                $q->where('name', 'like', "%{$search}%")
                                    ->orWhere('account_id', 'like', "%{$search}%")
                                    ->orWhere('in_game_name', 'like', "%{$search}%")
                                    ->orWhere('player_uid', 'like', "%{$search}%");
                            });
                    });
                }
            })

            ->latest()
            ->limit(15)
            ->get();

        $results = $registrations->map(function ($registration) use ($mode) {

            if ($mode === 'solo') {

                $player = $registration->user;

                if (!$player) {
                    return null;
                }

                return [
                    'registration_id' => $registration->id,
                    'name' => $player->name,
                    'account_id' => $player->account_id,
                    'team_name' => null,
                    'captain' => null,

                    'players' => [[
                        'id' => $player->id,
                        'name' => $player->name,
                        'in_game_name' => $player->in_game_name,
                        'player_uid' => $player->player_uid,
                        'account_id' => $player->account_id,
                        'role' => 'player',
                    ]],
                ];
            }

            $team = $registration->team;

            if (!$team) {
                return null;
            }

            $members = $team->members;

            $captain = $members->first(
                fn($member) => $member->pivot->role === 'captain'
            );

            return [
                'registration_id' => $registration->id,

                'name' => $team->name,

                'account_id' => $team->account_id,

                'team_name' => $team->name,

                'captain' => $captain ? [
                    'name' => $captain->name,
                    'in_game_name' => $captain->in_game_name,
                    'player_uid' => $captain->player_uid,
                ] : null,

                'players' => $members->map(fn($member) => [

                    'id' => $member->id,
                    'name' => $member->name,
                    'in_game_name' => $member->in_game_name,
                    'player_uid' => $member->player_uid,
                    'account_id' => $member->account_id,
                    'role' => $member->pivot->role,

                ])->values(),

            ];
        })->filter()->values();

        return response()->json($results);
    }

    /*
    |--------------------------------------------------------------------------
    | Store All Results
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Tournament $tournament)
    {
        $this->authorizeTournament($tournament);

        $mode = strtolower(trim($tournament->mode));

        if (!in_array($mode, ['solo', 'duo', 'squad'])) {
            abort(422, 'Invalid tournament mode.');
        }

        /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([

            'results' => 'required|array|min:1',

            'results.*.registration_id' => 'required|integer',

            'results.*.placement' => 'required|integer|min:1|max:100',

            'results.*.players' => 'required|array|min:1',

            'results.*.players.*.user_id' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],

            'results.*.players.*.kills' => [
                'required',
                'integer',
                'min:0',
            ],

            // Images are optional for every mode.
            'results.*.images' => 'nullable|array',

            'results.*.images.*' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

        ]);

        /*
    |--------------------------------------------------------------------------
    | Placement Points
    |--------------------------------------------------------------------------
    */

        $placementPoints = [
            1 => 12,
            2 => 9,
            3 => 8,
            4 => 7,
            5 => 6,
            6 => 5,
            7 => 4,
            8 => 3,
            9 => 2,
            10 => 1,
        ];

        $submittedRegistrationIds = [];

        /*
    |--------------------------------------------------------------------------
    | Database Transaction
    |--------------------------------------------------------------------------
    */

        DB::transaction(function () use (
            $validated,
            $request,
            $tournament,
            $mode,
            $placementPoints,
            &$submittedRegistrationIds
        ) {

            foreach ($validated['results'] as $index => $item) {

                /*
            |--------------------------------------------------------------------------
            | Get Registration
            |--------------------------------------------------------------------------
            */

                $registration = TournamentRegistration::query()
                    ->where('id', $item['registration_id'])
                    ->where('tournament_id', $tournament->id)
                    ->with([
                        'user',
                        'team.members',
                    ])
                    ->lockForUpdate()
                    ->first();

                if (!$registration) {
                    throw ValidationException::withMessages([
                        "results.$index.registration_id" =>
                        'Invalid tournament registration.',
                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Results
            |--------------------------------------------------------------------------
            */

                if ($registration->matchResult()->exists()) {

                    throw ValidationException::withMessages([
                        "results.$index.registration_id" =>
                        'This registration already has a result.',
                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Get Actual Registered Players
            |--------------------------------------------------------------------------
            */

                if ($mode === 'solo') {

                    $registeredPlayers = collect([
                        $registration->user,
                    ])->filter();
                } else {

                    $registeredPlayers = $registration->team
                        ? $registration->team->members
                        : collect();
                }

                if ($registeredPlayers->isEmpty()) {

                    throw ValidationException::withMessages([
                        "results.$index.registration_id" =>
                        'No registered players found.',
                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Verify Submitted Players
            |--------------------------------------------------------------------------
            */

                $registeredIds = $registeredPlayers
                    ->pluck('id')
                    ->map(fn($id) => (int) $id)
                    ->sort()
                    ->values()
                    ->all();

                // New Blade form uses sequential indexes.
                $submittedPlayers = collect($item['players'])
                    ->values();

                $submittedIds = $submittedPlayers
                    ->pluck('user_id')
                    ->map(fn($id) => (int) $id)
                    ->sort()
                    ->values()
                    ->all();

                if (
                    count($registeredIds) !== count($submittedIds) ||
                    $registeredIds !== $submittedIds
                ) {

                    throw ValidationException::withMessages([
                        "results.$index.players" =>
                        'Player list does not match this registration.',
                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Verify Kills
            |--------------------------------------------------------------------------
            */

                $playersById = $submittedPlayers->keyBy(
                    fn($player) => (int) $player['user_id']
                );

                foreach ($registeredPlayers as $player) {

                    if (!isset($playersById[$player->id])) {

                        throw ValidationException::withMessages([
                            "results.$index.players" =>
                            'Registered player information is missing.',
                        ]);
                    }

                    $kills = $playersById[$player->id]['kills'];

                    if (!is_numeric($kills) || (int) $kills < 0 || (string)(int)$kills !== (string)$kills) {

                        throw ValidationException::withMessages([
                            "results.$index.players" =>
                            'Kills must be a non-negative integer.',
                        ]);
                    }
                }

                /*
            |--------------------------------------------------------------------------
            | Optional Image Upload
            |--------------------------------------------------------------------------
            */

                $images = $request->file(
                    "results.$index.images",
                    []
                ) ?? [];

                /*
            |--------------------------------------------------------------------------
            | Calculate Points
            |--------------------------------------------------------------------------
            */

                $placement = (int) $item['placement'];

                $placementScore = $placementPoints[$placement] ?? 0;

                $totalKills = 0;

                foreach ($registeredPlayers as $player) {

                    $totalKills += (int) $playersById[$player->id]['kills'];
                }

                $totalPoints = $placementScore + $totalKills;

                /*
            |--------------------------------------------------------------------------
            | Get Team Information
            |--------------------------------------------------------------------------
            */

                $team = $mode === 'solo'
                    ? null
                    : $registration->team;

                /*
            |--------------------------------------------------------------------------
            | Create Parent Result
            |--------------------------------------------------------------------------
            */

                $result = MatchResult::create([

                    'account_id' => $this->generateAccountId(
                        MatchResult::class,
                        6
                    ),

                    'tournament_id' => $tournament->id,

                    'tournament_account_id' => $tournament->account_id,

                    'tournament_title' => $tournament->title,

                    'tournament_registration_id' => $registration->id,

                    'team_id' => $team?->id,

                    'team_account_id' => $team?->account_id,

                    'team_name' => $team?->name,

                    'placement' => $placement,

                    'placement_points' => $placementScore,

                    'total_kills' => $totalKills,

                    'kill_points' => $totalKills,

                    'total_points' => $totalPoints,

                    'status' => 'pending',

                    'submitted_by' => Auth::id(),

                    'approved_by' => Auth::id(),

                    'approved_at' => now(),

                    'winner' => $placement === 1 ? 'winner' : 'none',

                ]);

                /*
            |--------------------------------------------------------------------------
            | Create Individual Player Results
            |--------------------------------------------------------------------------
            */

                foreach ($registeredPlayers as $player) {

                    $kills = (int) $playersById[$player->id]['kills'];

                    $result->players()->create([

                        'account_id' => $this->generateAccountId(
                            \App\Models\MatchResultPlayer::class,
                            26
                        ),

                        'user_id' => $player->id,

                        'player_account_id' => $player->account_id,

                        'player_name' => $player->name,

                        'in_game_name' => $player->in_game_name,

                        'player_uid' => $player->player_uid,

                        'kills' => $kills,

                        'kill_points' => $kills,

                        'placement_points' => $placementScore,

                        'total_points' => $placementScore + $kills,

                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Upload Images (Optional)
            |--------------------------------------------------------------------------
            */

                foreach ($images as $image) {

                    if (!$image || !$image->isValid()) {
                        continue;
                    }

                    $path = $image->store(
                        'match-results/' . $result->account_id,
                        'public'
                    );

                    $result->images()->create([

                        'image_path' => $path,

                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | Save Submitted Registration ID
            |--------------------------------------------------------------------------
            */

                $submittedRegistrationIds[] = $registration->id;
            }
        });

        /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

        return redirect()
            ->route('organizer.results.create', $tournament->account_id)
            ->with(
                'success',
                count($submittedRegistrationIds) .
                    ' results submitted successfully.'
            );
    }
}
