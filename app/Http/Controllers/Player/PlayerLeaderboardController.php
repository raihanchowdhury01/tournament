<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlayerLeaderboardController extends Controller
{
    /**
     * Display the overall player leaderboard.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        /*
    |--------------------------------------------------------------------------
    | 1. Tournament / Team Results
    |--------------------------------------------------------------------------
    | Data source: match_results
    | Only approved results are visible publicly.
    */

        $teamQuery = DB::table('match_results as mr')
            ->leftJoin('tournaments as t', 't.id', '=', 'mr.tournament_id')
            ->leftJoin('teams as tm', 'tm.id', '=', 'mr.team_id')
            ->leftJoin('tournament_registrations as tr', 'tr.id', '=', 'mr.tournament_registration_id')
            ->leftJoin('users as u', 'u.id', '=', 'tr.user_id')
            ->where('mr.status', 'approved')
            ->select([
                'mr.id',
                'mr.account_id',
                'mr.tournament_id',
                'mr.tournament_account_id',
                'mr.tournament_title',
                'mr.team_id',
                'mr.team_account_id',
                'mr.team_name',
                'mr.placement',
                'mr.placement_points',
                'mr.total_kills',
                'mr.kill_points',
                'mr.total_points',
                'mr.winner',
                'mr.created_at',
                't.mode',
                'tm.name as current_team_name',
                'u.in_game_name',
                'u.name as solo_player_name',
                'tm.logo as team_logo',
            ])
            ->selectRaw("
            COALESCE(
                NULLIF(mr.team_name, ''),
                NULLIF(tm.name, ''),
                NULLIF(u.in_game_name, ''),
                NULLIF(u.name, ''),
                'Unknown Player'
            ) as display_name
        ");

        $teamResults = (clone $teamQuery)
            ->orderByDesc('mr.total_points')
            ->orderByDesc('mr.total_kills')
            ->orderBy('mr.placement')
            ->paginate(25, ['*'], 'team_page')
            ->withQueryString();

        /*
    |--------------------------------------------------------------------------
    | 2. Individual Player Results
    |--------------------------------------------------------------------------
    | Data source: match_result_players + match_results + users
    */

        $query = $this->leaderboardQuery($search);

        $players = (clone $query)
            ->orderByDesc('total_points')
            ->orderByDesc('total_kills')
            ->orderByDesc('wins')
            ->orderBy('user_id')
            ->paginate(25, ['*'], 'player_page')
            ->withQueryString();

        /*
    |--------------------------------------------------------------------------
    | 3. Top 3 Players
    |--------------------------------------------------------------------------
    */

        $topPlayers = collect();

        if ($search === '') {
            $topPlayers = (clone $query)
                ->orderByDesc('total_points')
                ->orderByDesc('total_kills')
                ->orderByDesc('wins')
                ->orderBy('user_id')
                ->limit(3)
                ->get();
        }

        return view('user.leaderboard', compact(
            'teamResults',
            'players',
            'topPlayers',
            'search'
        ));
    }

    /**
     * Return live player suggestions for the autocomplete search.
     * Searches account ID, name, in-game name, phone and player UID.
     */
    public function suggestions(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $like = '%' . addcslashes($term, '%_\\') . '%';

        $players = DB::table('users as u')->where('u.userType', 'player')->whereExists(function ($subquery) {
            $subquery->selectRaw('1')->from('match_result_players as mrp')->join('match_results as mr', 'mr.id', '=', 'mrp.match_result_id')->whereColumn('mrp.user_id', 'u.id')->where('mr.status', 'approved');
        })->where(function ($query) use ($like) {
            $query->where('u.account_id', 'like', $like)->orWhere('u.name', 'like', $like)->orWhere('u.in_game_name', 'like', $like)->orWhere('u.phone', 'like', $like)->orWhere('u.player_uid', 'like', $like);
        })->select(['u.account_id', 'u.name', 'u.in_game_name', 'u.phone', 'u.player_uid',])->orderBy('u.in_game_name')->limit(8)->get()->map(function ($player) {
            return [
                'account_id' => $player->account_id,
                'display_name' => $player->in_game_name ?: $player->name ?: 'Unknown Player',
                'name' => $player->name,
                'in_game_name' => $player->in_game_name,
                'phone' => $player->phone,
                'player_uid' => $player->player_uid,
            ];
        });

        return response()->json($players);
    }

    /**
     * Build one row per player from approved match results.
     * Points are read from match_result_players (player-level result data).
     */


    /*
|--------------------------------------------------------------------------
| Individual Player Leaderboard Query
|--------------------------------------------------------------------------
*/


    private function leaderboardQuery(string $search = '')
    {
        $query = DB::table('match_result_players as mrp')
            ->join('match_results as mr', 'mr.id', '=', 'mrp.match_result_id')
            ->join('users as u', 'u.id', '=', 'mrp.user_id')
            ->where('mr.status', 'approved');

        /*
    |--------------------------------------------------------------------------
    | Player Search
    |--------------------------------------------------------------------------
    */

        if ($search !== '') {

            $like = '%' . addcslashes($search, '%_\\') . '%';

            $query->where(function ($builder) use ($like) {

                $builder->where('u.account_id', 'like', $like)
                    ->orWhere('u.name', 'like', $like)
                    ->orWhere('u.in_game_name', 'like', $like)
                    ->orWhere('u.phone', 'like', $like)
                    ->orWhere('u.player_uid', 'like', $like);
            });
        }

        /*
    |--------------------------------------------------------------------------
    | Player Leaderboard
    |--------------------------------------------------------------------------
    */

        return $query

            ->select([
                'u.id as user_id',
                'u.account_id',
                'u.name',
                'u.in_game_name',
                'u.phone',
                'u.player_uid',

                // Player Avatar
                'u.avatar as avatar',
            ])

            ->selectRaw("
            COALESCE(
                NULLIF(u.in_game_name, ''),
                NULLIF(u.name, ''),
                'Unknown Player'
            ) as display_name
        ")

            ->selectRaw('COUNT(DISTINCT mr.id) as matches_played')

            ->selectRaw('COUNT(DISTINCT mr.tournament_id) as tournaments_played')

            ->selectRaw("
            COUNT(DISTINCT CASE
                WHEN mr.placement = 1 THEN mr.id
            END) as wins
        ")

            ->selectRaw('COALESCE(SUM(mrp.kills), 0) as total_kills')

            ->selectRaw('COALESCE(SUM(mrp.kill_points), 0) as kill_points')

            ->selectRaw('COALESCE(SUM(mrp.placement_points), 0) as placement_points')

            ->selectRaw('COALESCE(SUM(mrp.total_points), 0) as total_points')

            ->groupBy(
                'u.id',
                'u.account_id',
                'u.name',
                'u.in_game_name',
                'u.phone',
                'u.player_uid',
                'u.avatar'
            );
    }
}
