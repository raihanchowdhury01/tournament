<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Tournament;
use App\Models\TournamentRoomDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TournamentRoomController extends Controller
{
    //ROOM DETAILS PROVIDER FROM ORGANIZER

    public function index(Request $request)
    {
        // =====================================
        // ORGANIZER TOURNAMENTS
        // =====================================

        $baseQuery = Tournament::query()
            ->where('user_id', Auth::id());

        // =====================================
        // TOURNAMENT STATISTICS
        // =====================================

        $tournamentStats = (clone $baseQuery)
            ->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'upcoming' THEN 1 ELSE 0 END) as upcoming,
            SUM(CASE WHEN status = 'ongoing' THEN 1 ELSE 0 END) as ongoing,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft,
            SUM(CASE WHEN status = 'weekend' THEN 1 ELSE 0 END) as weekend,
            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
        ")
            ->first();

        $totalTournaments = $tournamentStats->total ?? 0;

        // =====================================
        // SEARCH & FILTER
        // =====================================

        $query = clone $baseQuery;

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('mode')) {
            $query->where('mode', $request->mode);
        }

        if ($request->filled('date')) {
            $request->validate([
                'date' => ['date_format:Y-m-d'],
            ]);

            $query->whereDate('start_at', $request->date);
        }

        // =====================================
        // PAGINATION
        // =====================================

        $tournaments = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        // =====================================
        // VIEW
        // =====================================

        return view('organizer.tournaments.room', compact(
            'tournaments',
            'totalTournaments',
            'tournamentStats'
        ));
    }

    // =====================================
    // FIND ORGANIZER'S TOURNAMENT
    // =====================================

    private function getOrganizerTournament(string $account_id)
    {
        return Tournament::query()
            ->where('account_id', $account_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }


    // =====================================
    // ROOM SETUP PAGE
    // =====================================

    public function roomSetUp(string $account_id)
    {
        $tournament = $this->getOrganizerTournament($account_id);

        $roomDetail = TournamentRoomDetail::where(
            'tournament_id',
            $tournament->id
        )->first();

        return view('organizer.tournaments.room-setup', compact(
            'tournament',
            'roomDetail'
        ));
    }


    // =====================================
    // STORE AND PUBLISH ROOM
    // =====================================

    public function store(Request $request, string $account_id)
    {
        $tournament = $this->getOrganizerTournament($account_id);

        $validated = $request->validate([
            'room_id' => ['required', 'string', 'max:100'],
            'room_password' => ['nullable', 'string', 'max:255'],
            'organizer_message' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($tournament, $validated) {

            $roomDetail = TournamentRoomDetail::firstOrNew([
                'tournament_id' => $tournament->id,
            ]);

            // Required account_id
            $roomDetail->account_id = $tournament->account_id;

            $roomDetail->room_id = $validated['room_id'];

            if (filled($validated['room_password'] ?? null)) {
                $roomDetail->room_password = $validated['room_password'];
            }

            $roomDetail->organizer_message =
                $validated['organizer_message'] ?? null;

            $roomDetail->published_at = now();

            $roomDetail->save();
        });

        return redirect()
            ->route('organizer.tournament.room', [
                'account_id' => $tournament->account_id,
            ])
            ->with('success', 'Tournament room published successfully!');
    }
}
