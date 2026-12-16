<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TeamController extends Controller
{
    /**
     * Display all teams belonging to the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();

        $teams = Team::with([
            'captain:id,account_id,in_game_name,avatar,player_uid',
            'members:id,account_id,in_game_name,avatar,player_uid',
        ])
            ->withCount('members')
            ->whereHas('members', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->latest()
            ->get();

        $captainedTeams = Team::where('captain_id', $user->id)
            ->withCount('members')
            ->get();

        return view('user.dashboard.team-page', compact(
            'teams',
            'captainedTeams'
        ));
    }


    /**
     * Create a new Duo or Squad team.
     *
     * Rules:
     * - A player can captain one Duo.
     * - A player can captain one Squad.
     * - A normal team member cannot create a team.
     */

public function store(Request $request)
{
    // Normalize mode so both "Duo" and "duo" work.
    $request->merge([
        'mode' => strtolower(trim($request->input('mode', ''))),
    ]);

    $data = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'mode' => ['required', 'in:duo,squad'],
    ]);

    $userId = Auth::id();

    $team = DB::transaction(function () use ($data, $userId) {

        // Lock user row to prevent simultaneous team creation.
        $user = User::whereKey($userId)
            ->lockForUpdate()
            ->firstOrFail();

        /*
         * A user cannot create a team if they are already
         * a member of another captain's team.
         *
         * Membership in their own team is not a problem.
         */
        $belongsToOtherCaptain = DB::table('team_user')
            ->join('teams', 'teams.id', '=', 'team_user.team_id')
            ->where('team_user.user_id', $user->id)
            ->where('teams.captain_id', '!=', $user->id)
            ->exists();

        if ($belongsToOtherCaptain) {
            throw ValidationException::withMessages([
                'team' => 'You are already a member of another captain\'s team. Leave that team before creating your own team.',
            ]);
        }

        // One Duo and one Squad per captain.
        $existingTeam = Team::where('captain_id', $user->id)
            ->where('mode', $data['mode'])
            ->exists();

        if ($existingTeam) {
            throw ValidationException::withMessages([
                'mode' => 'You already have a team in this mode.',
            ]);
        }

        $memberLimit = $data['mode'] === 'duo' ? 2 : 4;

        // Generate unique 6-character account ID.
        do {
            $accountId = strtoupper(Str::random(6));
        } while (Team::where('account_id', $accountId)->exists());

        // Create team.
        $team = Team::create([
            'name' => trim($data['name']),
            'account_id' => $accountId,
            'created_by' => $user->name,

            'slug' => Str::slug($data['name'])
                . '-'
                . Str::lower(Str::random(6)),

            'game' => 'Free Fire',
            'mode' => $data['mode'],
            'captain_id' => $user->id,
            'member_limit' => $memberLimit,
            'status' => 'active',
        ]);

        // Add captain to team_user.
        $team->members()->attach($user->id, [
            'role' => 'captain',
        ]);

        return $team;
    });

    return back()->with(
        'success',
        ucfirst($team->mode) . ' team created successfully.'
    );
}



    /**
     * Search a player using Free Fire UID.
     */

 
public function searchPlayer(Request $request)
{
    $data = $request->validate([
        'uid' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:50'],
        'team_id' => ['required', 'integer', 'exists:teams,id'],
    ]);

    $team = Team::findOrFail($data['team_id']);

    // Only captain can search players.
    abort_unless(
        (int) $team->captain_id === (int) Auth::id(),
        403,
        'Only team captain can add members.'
    );

    // Team name is required.
    if (blank($team->name)) {
        return response()->json([
            'success' => false,
            'message' => 'Please create your team name first.',
        ], 422);
    }

    // Team must be active.
    if ($team->status !== 'active') {
        return response()->json([
            'success' => false,
            'message' => 'This team is not active.',
        ], 422);
    }

    // Prevent changes after tournament registration.
    if ($this->hasRegistration($team)) {
        return response()->json([
            'success' => false,
            'message' => 'Team members cannot be changed after tournament registration.',
        ], 422);
    }

    // Check team capacity.
    if ($team->members()->count() >= $team->member_limit) {
        return response()->json([
            'success' => false,
            'message' => 'Your team is already full.',
        ], 422);
    }

    $uid = trim($data['uid']);
    $captainId = (int) $team->captain_id;

    $players = User::query()

        // Search by UID prefix.
        ->where('player_uid', 'LIKE', $uid . '%')

        // Exclude current captain.
        ->where('id', '!=', $captainId)

        // A team captain cannot join another team as a member.
        ->whereDoesntHave('captainedTeams')

        // Exclude players already in another captain's team.
        ->whereNotExists(function ($query) use ($captainId) {
            $query->select(DB::raw(1))
                ->from('team_user')
                ->join('teams', 'teams.id', '=', 'team_user.team_id')
                ->whereColumn('team_user.user_id', 'users.id')
                ->where('teams.captain_id', '!=', $captainId);
        })

        // Exclude players already in this particular team.
        ->whereNotExists(function ($query) use ($team) {
            $query->select(DB::raw(1))
                ->from('team_user')
                ->whereColumn('team_user.user_id', 'users.id')
                ->where('team_user.team_id', $team->id);
        })

        ->select([
            'id',
            'account_id',
            'name',
            'in_game_name',
            'player_uid',
            'avatar',
        ])

        ->orderBy('player_uid')
        ->limit(10)
        ->get();

    return response()->json([
        'success' => true,
        'players' => $players,
        'message' => $players->isEmpty()
            ? 'No matching players found.'
            : 'Players found successfully.',
    ]);
}

    /**
     * Add a player to the team.
     *
     * Only captain can add members.
     */

public function addMember(Request $request, Team $team)
{
    $data = $request->validate([
        'user_id' => [
            'required',
            'integer',
            'exists:users,id',
        ],
    ]);

    DB::transaction(function () use ($team, $data) {

        // Lock team.
        $team = Team::whereKey($team->id)
            ->lockForUpdate()
            ->firstOrFail();

        // Lock captain.
        $captain = User::whereKey(Auth::id())
            ->lockForUpdate()
            ->firstOrFail();

        // Lock selected player.
        $player = User::whereKey($data['user_id'])
            ->lockForUpdate()
            ->firstOrFail();

        // Only captain can add members.
        if ((int) $team->captain_id !== (int) $captain->id) {
            abort(403, 'Only team captain can add members.');
        }

        // Team name is required.
        if (blank($team->name)) {
            throw ValidationException::withMessages([
                'team' => 'Please create your team name first.',
            ]);
        }

        // Team must be active.
        if ($team->status !== 'active') {
            throw ValidationException::withMessages([
                'team' => 'This team is not active.',
            ]);
        }

        // Prevent changes after tournament registration.
        if ($this->hasRegistration($team)) {
            throw ValidationException::withMessages([
                'team' => 'You cannot add members after tournament registration.',
            ]);
        }

        // Captain cannot add himself.
        if ((int) $player->id === (int) $captain->id) {
            throw ValidationException::withMessages([
                'user_id' => 'You are already the captain of this team.',
            ]);
        }

        // A captain cannot become a normal member.
        if ($player->captainedTeams()->exists()) {
            throw ValidationException::withMessages([
                'user_id' => 'This player is already a team captain.',
            ]);
        }

        // Prevent duplicate membership in the same team.
        $alreadyInThisTeam = $team->members()
            ->where('users.id', $player->id)
            ->exists();

        if ($alreadyInThisTeam) {
            throw ValidationException::withMessages([
                'user_id' => 'This player is already in your team.',
            ]);
        }

        /*
         * Player may belong to another team of the SAME captain.
         * But player cannot belong to a team of a DIFFERENT captain.
         */
        $belongsToOtherCaptain = DB::table('team_user')
            ->join('teams', 'teams.id', '=', 'team_user.team_id')
            ->where('team_user.user_id', $player->id)
            ->where('teams.captain_id', '!=', $captain->id)
            ->exists();

        if ($belongsToOtherCaptain) {
            throw ValidationException::withMessages([
                'user_id' => $player->in_game_name
                    . ' is already a member of another captain\'s team.',
            ]);
        }

        // Check team capacity.
        if ($team->members()->count() >= $team->member_limit) {
            throw ValidationException::withMessages([
                'team' => 'Your team is full.',
            ]);
        }

        // Add player.
        $team->members()->attach($player->id, [
            'role' => 'member',
        ]);
    });

    return back()->with(
        'success',
        'Player added to your team successfully.'
    );
}



    /**
     * Remove a member from the team.
     *
     * Only captain can remove members.
     */
    public function removeMember(Team $team, User $user)
    {
        DB::transaction(function () use ($team, $user) {

            $team = Team::whereKey($team->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only captain can remove members
            if ($team->captain_id !== Auth::id()) {
                abort(403, 'Only team captain can remove members.');
            }

            // Captain cannot remove himself
            if ($team->captain_id === $user->id) {
                throw ValidationException::withMessages([
                    'team' => 'Captain cannot remove himself.',
                ]);
            }

            // Check registration
            if ($this->hasRegistration($team)) {
                throw ValidationException::withMessages([
                    'team' => 'You cannot remove members after tournament registration.',
                ]);
            }

            // Check whether player belongs to this team
            $isMember = $team->members()
                ->where('users.id', $user->id)
                ->wherePivot('role', 'member')
                ->exists();

            if (!$isMember) {
                throw ValidationException::withMessages([
                    'user' => 'This player is not a member of your team.',
                ]);
            }

            // Remove member
            $team->members()->detach($user->id);
        });

        return back()->with(
            'success',
            'Team member removed successfully.'
        );
    }


    /**
     * Allow a normal member to leave a team.
     *
     * Captain cannot leave directly.
     */
    public function leave(Team $team)
    {
        DB::transaction(function () use ($team) {

            $team = Team::whereKey($team->id)
                ->lockForUpdate()
                ->firstOrFail();

            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            // Captain cannot leave directly
            if ($team->captain_id === $user->id) {
                throw ValidationException::withMessages([
                    'team' => 'Captain cannot leave the team directly.',
                ]);
            }

            // Check whether user is a member
            $isMember = $team->members()
                ->where('users.id', $user->id)
                ->wherePivot('role', 'member')
                ->exists();

            if (!$isMember) {
                throw ValidationException::withMessages([
                    'team' => 'You are not a member of this team.',
                ]);
            }

            // Do not allow leaving after tournament registration
            if ($this->hasRegistration($team)) {
                throw ValidationException::withMessages([
                    'team' => 'You cannot leave after tournament registration.',
                ]);
            }

            // Leave team
            $team->members()->detach($user->id);
        });

        return back()->with(
            'success',
            'You left the team successfully.'
        );
    }


    /**
     * Check whether this team has a tournament registration.
     *
     * This intentionally locks the roster once registered.
     */
    private function hasRegistration(Team $team): bool
    {
        return $team->registrations()->exists();
    }
}
