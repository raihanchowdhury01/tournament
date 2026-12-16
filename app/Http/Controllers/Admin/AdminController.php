<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchResult;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    // ADMIN DASHBOARD
    public function index()
    {
        return view('admin.master');
    }

    public function home()
    {
        // Total tournaments
        $totalTournaments = Tournament::count();

        // Total players
        $totalPlayers = User::where('userType', 'player')->count();

        // Total prize pool
        $totalPrizePool = Tournament::sum('prize_pool');

        // Total platform earnings
        // আপনার commission calculation অনুযায়ী এটি পরিবর্তন করবেন।
        $totalEarnings = Payment::where('status', 'completed')
            ->whereNotNull('tournament_id')
            ->sum(DB::raw('amount * 0.10'));

        return view('admin.main', compact(
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings'
        ));
    }

    public function dashboardPage()
    {
        $totalUsers = User::count();

        // গত মাস শেষ হওয়ার আগ পর্যন্ত মোট ইউজার
        $previousUsers = User::where(
            'created_at',
            '<',
            now()->startOfMonth()
        )->count();

        // Growth percentage
        $growth = $previousUsers > 0
            ? (($totalUsers - $previousUsers) / $previousUsers) * 100
            : 0;

        $userStats = [
            'title' => 'Total Users',
            'value' => number_format($totalUsers),
            'icon' => 'bi-people-fill',
            'color' => 'primary',
            'change' => ($growth >= 0 ? '+' : '') . number_format($growth, 1) . '%',
            'description' => 'Compared to last month',
        ];


        // =====================================
        // 1. REVENUE OVERVIEW
        // =====================================

        // Last 6 months
        $startDate = now()->startOfMonth()->subMonths(5);
        $endDate = now()->endOfMonth();

        // Monthly subscription revenue
        $monthlyRevenue = Payment::query()->where('status', 'completed')->whereNotNull('paid_at')->whereNotNull('subscription_plan_id')->whereBetween('paid_at', [$startDate, $endDate])->selectRaw("
                DATE_FORMAT(paid_at, '%Y-%m') as month,
                SUM(amount) as total
            ")->groupBy('month')->pluck('total', 'month');

        $revenueLabels = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = now()->startOfMonth()->subMonths($i);

            $monthKey = $date->format('Y-m');

            $revenueLabels[] = $date->format('M Y');

            $revenueData[] = (float) ($monthlyRevenue[$monthKey] ?? 0);
        }

        // Current month revenue
        $currentRevenue = Payment::where('status', 'completed')->whereNotNull('paid_at')->whereNotNull('subscription_plan_id')->whereBetween('paid_at', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ])
            ->sum('amount');

        // Previous month revenue
        $previousRevenue = Payment::where('status', 'completed')->whereNotNull('paid_at')->whereNotNull('subscription_plan_id')->whereBetween('paid_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth()
        ])
            ->sum('amount');

        $revenueChange = $previousRevenue > 0
            ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100
            : ($currentRevenue > 0 ? null : 0);

        $revenueChangeLabel = $revenueChange === null
            ? 'New'
            : ($revenueChange >= 0 ? '+' : '')
            . number_format($revenueChange, 1) . '%';


        // =====================================
        // 2. TOURNAMENT OVERVIEW
        // =====================================

        $tournamentStatuses = [
            'upcoming' => [
                'name' => 'Upcoming',
                'color' => 'primary',
            ],

            'ongoing' => [
                'name' => 'Ongoing',
                'color' => 'success',
            ],

            'completed' => [
                'name' => 'Completed',
                'color' => 'info',
            ],

            'cancelled' => [
                'name' => 'Cancelled',
                'color' => 'danger',
            ],

            'draft' => [
                'name' => 'Draft',
                'color' => 'secondary',
            ],
        ];

        $totalTournaments = Tournament::count();

        $tournamentStats = [];

        foreach ($tournamentStatuses as $status => $config) {

            $count = Tournament::where('status', $status)->count();

            $percentage = $totalTournaments > 0
                ? ($count / $totalTournaments) * 100
                : 0;

            $tournamentStats[] = [
                'name' => $config['name'],
                'count' => $count,
                'color' => $config['color'],
                'percentage' => round($percentage, 1),
            ];
        }


        // =====================================
        // 3. RETURN DASHBOARD
        // =====================================

        $revenueChart = [
            'labels' => $revenueLabels,
            'data' => $revenueData,
        ];


        // =====================================
        // RECENT TRANSACTIONS
        // =====================================

        $recentPayments = Payment::latest('created_at')->take(5)->get()->map(function ($payment) {

            return [
                'user' => $payment->payer_name
                    ?? $payment->payer_account
                    ?? 'Unknown User',

                'transaction' => $payment->transaction_id
                    ?? $payment->bkash_payment_id
                    ?? 'N/A',

                'amount' => $payment->amount,

                'method' => 'bKash',

                'status' => $payment->status,
            ];
        });

        // =====================================
        // TOP ORGANIZERS
        // =====================================
        $topOrganizers = DB::table('organizers')->leftJoin(
            'tournaments',
            'organizers.account_id',
            '=',
            'tournaments.account_id'
        )->leftJoin('payments', function ($join) {
            $join->on(
                'tournaments.id',
                '=',
                'payments.tournament_id'
            )->where('payments.status', 'completed');
        })->select(
            'organizers.account_id',
            'organizers.organization_name as name',
            DB::raw('COUNT(DISTINCT tournaments.id) as tournaments'),
            DB::raw('COALESCE(SUM(payments.amount), 0) as revenue')
        )->groupBy(
            'organizers.account_id',
            'organizers.organization_name'
        )->orderByDesc('tournaments')->take(5)->get()->map(function ($organizer) {
            return [
                'name' => $organizer->name,
                'tournaments' => $organizer->tournaments,
                'revenue' => $organizer->revenue,
            ];
        });

        // =====================================
        // RECENT TOURNAMENTS
        // =====================================

        $recentTournaments = Tournament::latest('created_at')
            ->paginate(5)
            ->through(function ($tournament) {

                return [
                    'title' => $tournament->title,

                    'organizer' => $tournament->org_account_id ?? 'N/A',

                    'mode' => $tournament->mode,

                    'entry_fee' => $tournament->entry_fee,

                    'prize_pool' => $tournament->prize_pool,

                    'date' => $tournament->start_at
                        ? \Carbon\Carbon::parse($tournament->start_at)->format('d M Y, h:i A')
                        : 'Not Scheduled',

                    'status' => $tournament->status,
                    'account_id' => $tournament->account_id,
                ];
            });

        // =====================================
        // RECENT PLAYERS
        // =====================================

        $recentPlayers = User::where('userType', 'player')->latest('created_at')->take(5)->get()->map(function ($player) {

            return [
                'name' => $player->name ?? 'N/A',

                'username' => $player->username ?? 'N/A',

                'uid' => $player->free_fire_uid ?? 'N/A',
            ];
        });

        return view('admin.dashboard', compact(
            'userStats',
            'totalUsers',
            'revenueChart',
            'revenueChangeLabel',
            'tournamentStats',
            'recentPayments',
            'topOrganizers',
            'recentTournaments',
            'recentPlayers',
        ));
    }

    public function tournamentPage()
    {
        $tournaments = Tournament::where('user_id', Auth::id())->paginate(10);
        return view("admin.tournament.tournament", compact('tournaments'));
    }

    public function checkInHistory(Request $request)
    {
        abort_unless(
            in_array(Auth::user()->userType, ['admin', 'owner']),
            403
        );

        $query = TournamentRegistration::with([
            'user',
            'team',
            'tournament'
        ])->whereNotNull('checked_in_at');

        // Tournament filter
        if ($request->filled('tournament_id')) {
            $query->where('tournament_id', $request->tournament_id);
        }

        // Date filter
        if ($request->filled('date')) {
            $query->whereDate('checked_in_at', $request->date);
        }

        $checkIns = $query->latest('checked_in_at')
            ->paginate(20)
            ->withQueryString();

        $tournaments = Tournament::latest()->paginate(10);

        return view('organizer.tournaments.check-in-page', compact(
            'checkIns',
            'tournaments'
        ));
    }


    // LEADERBOARD CONTROLLER
    // public function leaderboard(Request $request){
    //     $search = trim((string) $request->query('search', ''));

    //     $query = $this->leaderboardQuery($search);

    //     $players = (clone $query)
    //         ->orderByDesc('total_points')
    //         ->orderByDesc('total_kills')
    //         ->orderByDesc('wins')
    //         ->orderBy('user_id')
    //         ->paginate(25)
    //         ->withQueryString();

    //     // Top 3 are shown only on the unfiltered leaderboard.
    //     $topPlayers = collect();

    //     if ($search === '') {
    //         $topPlayers = (clone $query)
    //             ->orderByDesc('total_points')
    //             ->orderByDesc('total_kills')
    //             ->orderByDesc('wins')
    //             ->orderBy('user_id')
    //             ->limit(3)
    //             ->get();
    //     }

    //     return view('admin.tournament.leaderboard', compact(
    //         'players',
    //         'topPlayers',
    //         'search'
    //     ));
    // }


    public function leaderboard(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = DB::table('tournaments')
            ->join(
                'match_results',
                'tournaments.id',
                '=',
                'match_results.tournament_id'
            )
            ->leftJoin(
                'users',
                'tournaments.user_id',
                '=',
                'users.id'
            )
            ->select([
                'tournaments.id',
                'tournaments.account_id',
                'tournaments.title',
                'tournaments.game',
                'tournaments.mode',
                'tournaments.map_mode',
                'tournaments.status',
                'tournaments.start_at',
                'users.name as organizer_name',
            ])
            ->selectRaw('COUNT(match_results.id) as results_count')->selectRaw('(
    SELECT COUNT(*)
    FROM tournament_matches
    WHERE tournament_matches.tournament_id = tournaments.id
) as matches_count')
            ->selectRaw('MAX(match_results.created_at) as last_result_at')
            ->groupBy(
                'tournaments.id',
                'tournaments.account_id',
                'tournaments.title',
                'tournaments.game',
                'tournaments.mode',
                'tournaments.map_mode',
                'tournaments.status',
                'tournaments.start_at',
                'users.name'
            );

        // Search
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('tournaments.title', 'like', "%{$search}%")
                    ->orWhere('tournaments.account_id', 'like', "%{$search}%")
                    ->orWhere('tournaments.game', 'like', "%{$search}%")
                    ->orWhere('tournaments.mode', 'like', "%{$search}%")
                    ->orWhere('tournaments.map_mode', 'like', "%{$search}%")
                    ->orWhere('tournaments.status', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        $tournaments = $query
            ->orderByDesc('last_result_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.tournament.leaderboard', compact(
            'tournaments',
            'search'
        ));
    }



    public function tournamentResults(string $account_id)
    {
        $tournament = Tournament::where('account_id', $account_id)
            ->firstOrFail();

        $results = MatchResult::where('tournament_id', $tournament->id)
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('admin.tournament.leaderboard-view', compact(
            'tournament',
            'results'
        ));
    }



    public function editResult(string $result)
    {
        $matchResult = MatchResult::findOrFail($result);

        // Get all players belonging to this result
        $players = DB::table('match_result_players')
            ->where('match_result_id', $matchResult->id)
            ->orderBy('id')
            ->get();

        // Get all uploaded images belonging to this result
        $images = DB::table('match_result_images')
            ->where('match_result_id', $matchResult->id)
            ->orderBy('id')
            ->get();

        return view('admin.tournament.results.edit', compact(
            'matchResult',
            'players',
            'images'
        ));
    }




public function updateResult(Request $request, string $result)
{
    $matchResult = MatchResult::findOrFail($result);

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    $validated = $request->validate([

        'placement' => [
            'required',
            'integer',
            'min:1',
            'max:100',
        ],

        'status' => [
            'required',
            Rule::in(['approved', 'pending']),
        ],

        'players' => [
            'required',
            'array',
            'min:1',
        ],

        'players.*.id' => [
            'required',
            'integer',
            'distinct',
        ],

        'players.*.kills' => [
            'required',
            'integer',
            'min:0',
        ],

    ]);

    /*
    |--------------------------------------------------------------------------
    | Placement Points
    |--------------------------------------------------------------------------
    */

    $placementPoints = [
        1  => 12,
        2  => 9,
        3  => 8,
        4  => 7,
        5  => 6,
        6  => 5,
        7  => 4,
        8  => 3,
        9  => 2,
        10 => 1,
    ];

    $placement = (int) $validated['placement'];

    $placementScore = $placementPoints[$placement] ?? 0;

    /*
    |--------------------------------------------------------------------------
    | Database Transaction
    |--------------------------------------------------------------------------
    */

    DB::transaction(function () use (
        $matchResult,
        $validated,
        $placement,
        $placementScore
    ) {

        // Get existing players
        $existingPlayers = DB::table('match_result_players')
            ->where('match_result_id', $matchResult->id)
            ->lockForUpdate()
            ->get();

        if ($existingPlayers->isEmpty()) {
            throw ValidationException::withMessages([
                'players' => 'No player results found.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Player IDs
        |--------------------------------------------------------------------------
        */

        $existingPlayerIds = $existingPlayers
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $submittedPlayers = collect($validated['players']);

        $submittedPlayerIds = $submittedPlayers
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        if ($existingPlayerIds !== $submittedPlayerIds) {
            throw ValidationException::withMessages([
                'players' => 'Submitted players do not match this result.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Initialize Main Totals
        |--------------------------------------------------------------------------
        */

        $totalKills = 0;
        $totalKillPoints = 0;
        $totalPoints = 0;

        /*
        |--------------------------------------------------------------------------
        | Update Individual Player Results
        |--------------------------------------------------------------------------
        */

        foreach ($submittedPlayers as $playerData) {

            $playerId = (int) $playerData['id'];

            $kills = (int) $playerData['kills'];

            // 1 Kill = 1 Kill Point
            $killPoints = $kills;

            // Automatically calculated placement points
            $playerPlacementPoints = $placementScore;

            // Player total points
            $playerTotalPoints = $killPoints + $playerPlacementPoints;

            DB::table('match_result_players')
                ->where('id', $playerId)
                ->where('match_result_id', $matchResult->id)
                ->update([

                    'kills' => $kills,

                    'kill_points' => $killPoints,

                    'placement_points' => $playerPlacementPoints,

                    'total_points' => $playerTotalPoints,

                    'updated_at' => now(),

                ]);

            // Calculate main result totals
            $totalKills += $kills;

            $totalKillPoints += $killPoints;

            $totalPoints += $playerTotalPoints;
        }

        /*
        |--------------------------------------------------------------------------
        | Update Main Tournament Result
        |--------------------------------------------------------------------------
        */

        $matchResult->update([

            'placement' => $placement,

            // Placement points counted only once
            'placement_points' => $placementScore,

            'total_kills' => $totalKills,

            'kill_points' => $totalKillPoints,

            'total_points' => $placementScore + $totalKills,

            'status' => $validated['status'],

            // Automatically update winner
            'winner' => $placement === 1 ? 'winner' : 'none',

        ]);

    });

    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */

    return redirect()
        ->route(
            'admin.tournaments.results.show',
            $matchResult->tournament_account_id
        )
        ->with(
            'success',
            'Tournament result updated successfully.'
        );
}




    public function destroyResult(string $result)
    {
        $matchResult = MatchResult::findOrFail($result);

        $tournamentAccountId = $matchResult->tournament_account_id;

        DB::transaction(function () use ($matchResult) {

            // Delete associated player results
            DB::table('match_result_players')
                ->where('match_result_id', $matchResult->id)
                ->delete();

            // Delete main result
            $matchResult->delete();
        });

        return redirect()
            ->route(
                'admin.tournaments.results.show',
                $tournamentAccountId
            )
            ->with('success', 'Tournament result deleted successfully.');
    }


    private function leaderboardQuery(string $search = '')
    {
        $query = DB::table('match_result_players as mrp')
            ->join('match_results as mr', 'mr.id', '=', 'mrp.match_result_id')
            ->join('users as u', 'u.id', '=', 'mrp.user_id')
            ->where('mr.status', 'pending')
            ->where('u.userType', 'player');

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

        return $query
            ->select([
                'u.id as user_id',
                'u.account_id',
                'u.name',
                'u.in_game_name',
                'u.phone',
                'u.player_uid',
            ])
            ->selectRaw('COALESCE(NULLIF(u.in_game_name, ""), NULLIF(u.name, ""), "Unknown Player") as display_name')
            ->selectRaw('COUNT(DISTINCT mr.id) as matches_played')
            ->selectRaw('COUNT(DISTINCT mr.tournament_id) as tournaments_played')
            ->selectRaw('COUNT(DISTINCT CASE WHEN mr.placement = 1 THEN mr.id END) as wins')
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
                'u.player_uid'
            );
    }
    public function suggestions(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $like = '%' . addcslashes($term, '%_\\') . '%';

        $players = DB::table('users as u')
            ->where('u.userType', 'player')
            ->whereExists(function ($subquery) {
                $subquery->selectRaw('1')
                    ->from('match_result_players as mrp')
                    ->join('match_results as mr', 'mr.id', '=', 'mrp.match_result_id')
                    ->whereColumn('mrp.user_id', 'u.id')
                    ->where('mr.status', 'pending');
            })
            ->where(function ($query) use ($like) {
                $query->where('u.account_id', 'like', $like)
                    ->orWhere('u.name', 'like', $like)
                    ->orWhere('u.in_game_name', 'like', $like)
                    ->orWhere('u.phone', 'like', $like)
                    ->orWhere('u.player_uid', 'like', $like);
            })
            ->select([
                'u.account_id',
                'u.name',
                'u.in_game_name',
                'u.phone',
                'u.player_uid',
            ])
            ->orderBy('u.in_game_name')
            ->limit(8)
            ->get()
            ->map(function ($player) {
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
}
