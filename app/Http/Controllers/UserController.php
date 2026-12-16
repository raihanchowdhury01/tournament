<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // user home index function

    public function index()
    {

        $user = User::all();
        $tournament = Tournament::all();
        $weekendTournaments = Tournament::where('status', 'weekend')->visibleOnWebsite()->where('start_at', '>', now())->whereHas('user', function ($query) {
            $query->where('userType', 'owner');
        })->latest('updated_at')->take(1)->get();

        // Upcoming Tournaments
        $upcomingTournament = Tournament::where('status', 'upcoming')->visibleOnWebsite()->where('created_at', '<=', now())->where('start_at', '>', now())->whereHas('user', function ($query) {
            $query->where('userType', 'owner');
        })->latest()->paginate(6);


        // Ongoing Tournaments
        $ongoingTournament = Tournament::where('status', 'ongoing')->whereNotNull('registration_deadline')->whereNotNull('start_at')->where('registration_deadline', '>', now())->whereColumn('registration_deadline', '<', 'start_at')->whereHas('user', function ($query) {
            $query->where('userType', 'owner');
        })->latest('updated_at')->paginate(6);
        $totalPrizePool = Tournament::sum('prize_pool');
        $tournamentMatch = TournamentMatch::all();

        $registeredTournamentIds = [];

        if (Auth::check()) {
            $registeredTournamentIds = \App\Models\TournamentRegistration::where('user_id', Auth::id())
                ->pluck('tournament_id')
                ->toArray();
        }

        return view('user.index', compact('user', 'tournament', 'tournamentMatch', 'totalPrizePool', 'weekendTournaments', 'upcomingTournament', 'ongoingTournament', 'registeredTournamentIds'));
    }

    public function registered()
    {
        return view('user.tournament.member');
    }
    public function about()
    {
        return view('user.about');
    }

    public function tournament()
    {
        $tournament = Tournament::latest()->paginate(10);

        $weekendTournaments = Tournament::where('status', 'weekend')
            ->visibleOnWebsite()
            ->where('start_at', '>', now())
            ->whereHas('user', function ($query) {
                $query->where('userType', 'owner');
            })
            ->latest('updated_at')
            ->take(1)
            ->get();

        $ongoingTournament = Tournament::where('status', 'ongoing')
            ->latest()
            ->paginate(10);

        $upcomingTournament = Tournament::where('status', 'upcoming')
            ->latest()
            ->paginate(10);

        // Get teams created by the logged-in captain
        $teams = Team::where('captain_id', Auth::id())->get();
        // dd([
        //     'logged_in_user' => Auth::id(),
        //     'teams' => $teams->toArray(),
        //     'team_count' => $teams->count(),
        // ]);

        return view('user.tournament', compact(
            'tournament',
            'weekendTournaments',
            'ongoingTournament',
            'upcomingTournament',
            'teams'
        ));
    }
}
