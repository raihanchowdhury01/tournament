<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TournamentController extends Controller
{
    // TOURNAMENT PAGE

    public function index(string $account_id): View
    {
        // Find Organizer
        $organizer = User::where('account_id', $account_id)
            ->firstOrFail();

        // Base relationship query
        $baseQuery = $organizer->tournaments();

        // Ongoing Tournaments
        $ongoingTournaments = (clone $baseQuery)
            ->where('status', 'ongoing')
            ->latest()
            ->get();

        // Upcoming Tournaments
        $upcomingTournaments = (clone $baseQuery)
            ->where('status', 'upcoming')
            ->latest()
            ->get();

        // Weekend Tournaments
        $weekendTournaments = (clone $baseQuery)
            ->where('status', 'weekend')
            ->latest()
            ->get();

        return view('organizer.tournaments.home', compact(
            'organizer',
            'ongoingTournaments',
            'upcomingTournaments',
            'weekendTournaments'
        ));
    }



    public function tournamentCreate()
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
        $isEdit = false;
        return view('organizer.tournaments.create', compact(
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings',
            'isEdit',
        ));
    }



    private function validateTournamentData(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'game' => 'nullable|string|max:255',

            'mode' => 'required|in:Solo,Duo,Squad',

            'map_mode' => [
                'nullable',
                'in:Bermuda,Purgatory,Kalahari,NeXTerra,Solara,Alpine,Bermuda Remastered,Random'
            ],

            'total_match' => 'required|integer|min:1',

            // Financial Information
            'entry_fee' => 'required|numeric|min:0',
            'prize_pool' => 'required|numeric|min:0',

            // Prize Distribution
            'winner_prize' => 'required|numeric|min:0',
            'second_prize' => 'nullable|numeric|min:0',
            'third_prize' => 'nullable|numeric|min:0',
            'per_kill_prize' => 'nullable|numeric|min:0',

            // Slots
            'max_slots' => 'required|integer|min:1',

            // Schedule
            'start_at' => 'nullable|date',
            'registration_deadline' => 'nullable|date',
            'check_in_opens_at' => 'nullable|date',
            'check_in_closes_at' => 'nullable|date',

            // Status
            'status' => 'required|in:draft,upcoming,ongoing,completed,cancelled,weekend',

            // Additional Information
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        $validator->after(function ($validator) use ($request) {

            // Stop custom validation if basic validation fails
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            /*
        |--------------------------------------------------------------------------
        | 1. Date Validation
        |--------------------------------------------------------------------------
        */

            $startAt = $request->start_at;
            $deadline = $request->registration_deadline;

            $checkInOpen = $request->check_in_opens_at;
            $checkInClose = $request->check_in_closes_at;

            // Registration deadline must be before tournament start
            if ($deadline && $startAt) {
                if (
                    Carbon::parse($deadline)
                    ->greaterThanOrEqualTo(Carbon::parse($startAt))
                ) {
                    $validator->errors()->add(
                        'registration_deadline',
                        'Registration deadline must be before tournament start.'
                    );
                }
            }

            // Check-in opening must be before closing
            if ($checkInOpen && $checkInClose) {
                if (
                    Carbon::parse($checkInOpen)
                    ->greaterThanOrEqualTo(Carbon::parse($checkInClose))
                ) {
                    $validator->errors()->add(
                        'check_in_closes_at',
                        'Check-in closing time must be after opening time.'
                    );
                }
            }

            // Check-in must close before tournament starts
            if ($checkInClose && $startAt) {
                if (
                    Carbon::parse($checkInClose)
                    ->greaterThanOrEqualTo(Carbon::parse($startAt))
                ) {
                    $validator->errors()->add(
                        'check_in_closes_at',
                        'Check-in must close before tournament starts.'
                    );
                }
            }

            // Registration must close before check-in opens
            if ($deadline && $checkInOpen) {
                if (
                    Carbon::parse($deadline)
                    ->greaterThan(Carbon::parse($checkInOpen))
                ) {
                    $validator->errors()->add(
                        'check_in_opens_at',
                        'Check-in cannot open before registration closes.'
                    );
                }
            }

            /*
        |--------------------------------------------------------------------------
        | 2. Prize Pool Distribution Validation
        |--------------------------------------------------------------------------
        |
        | Maximum Kill Reserve = Per Kill Prize × Maximum Slots
        |
        | Total Distribution =
        | Winner + Second + Third + Maximum Kill Reserve
        |
        | IMPORTANT:
        | Total Distribution MUST be exactly equal to Prize Pool.
        |
        */

            // Convert money into cents to avoid floating-point calculation errors
            $toCents = fn($amount) => (int) round(
                (float) ($amount ?? 0) * 100
            );

            $prizePool = $toCents($request->prize_pool);

            $winnerPrize = $toCents($request->winner_prize);

            $secondPrize = $toCents($request->second_prize);

            $thirdPrize = $toCents($request->third_prize);

            $perKillPrize = $toCents($request->per_kill_prize);

            $maxSlots = (int) $request->max_slots;

            // Maximum amount reserved for kill rewards
            $maximumKillReserve = $perKillPrize * $maxSlots;

            // Calculate total prize distribution
            $totalDistribution =
                $winnerPrize +
                $secondPrize +
                $thirdPrize +
                $maximumKillReserve;

            /*
        |--------------------------------------------------------------------------
        | 3. Exact Prize Pool Matching
        |--------------------------------------------------------------------------
        */

            if ($totalDistribution !== $prizePool) {

                $difference = abs($prizePool - $totalDistribution);

                $differenceAmount = number_format($difference / 100, 2);

                if ($totalDistribution > $prizePool) {

                    $validator->errors()->add(
                        'prize_pool',
                        "Your prize distribution exceeds the prize pool by ৳{$differenceAmount}. Please reduce the prize amounts."
                    );
                } else {

                    $validator->errors()->add(
                        'prize_pool',
                        "Your prize distribution is ৳{$differenceAmount} less than the prize pool. Please allocate the remaining amount."
                    );
                }
            }
        });

        return $validator;
    }

    public function store(Request $request)
    {
        $validator = $this->validateTournamentData($request);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        DB::transaction(function () use ($validated) {

            $tournament = new Tournament();

            $tournament->user_id = Auth::id();

            $tournament->account_id = strtoupper(Str::random(6));

            $tournament->title = $validated['title'];

            $tournament->slug = Str::slug($validated['title'])
                . '-' . uniqid();

            $tournament->game = $validated['game'] ?? 'Free Fire';

            $tournament->mode = $validated['mode'];

            $tournament->map_mode = $validated['map_mode'] ?? null;

            $tournament->total_match = $validated['total_match'];

            /*
        |--------------------------------------------------------------------------
        | Financial Information
        |--------------------------------------------------------------------------
        */

            $tournament->entry_fee = $validated['entry_fee'];

            $tournament->prize_pool = $validated['prize_pool'];

            /*
        |--------------------------------------------------------------------------
        | Prize Distribution
        |--------------------------------------------------------------------------
        */

            $tournament->winner_prize = $validated['winner_prize'];

            $tournament->second_prize = $validated['second_prize'] ?? 0;

            $tournament->third_prize = $validated['third_prize'] ?? 0;

            $tournament->per_kill_prize = $validated['per_kill_prize'] ?? 0;

            /*
        |--------------------------------------------------------------------------
        | Slot Information
        |--------------------------------------------------------------------------
        */

            $tournament->max_slots = $validated['max_slots'];

            $tournament->filled_slots = 0;

            $tournament->reserved_slots = 0;

            /*
        |--------------------------------------------------------------------------
        | Schedule
        |--------------------------------------------------------------------------
        */

            $tournament->start_at = $validated['start_at'] ?? null;

            $tournament->registration_deadline =
                $validated['registration_deadline'] ?? null;

            $tournament->check_in_opens_at =
                $validated['check_in_opens_at'] ?? null;

            $tournament->check_in_closes_at =
                $validated['check_in_closes_at'] ?? null;

            /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

            $tournament->status = $validated['status'];

            /*
        |--------------------------------------------------------------------------
        | Description & Rules
        |--------------------------------------------------------------------------
        */

            $tournament->description = $validated['description'] ?? null;

            $tournament->rules = $validated['rules'] ?? null;

            $tournament->save();
        });

        return redirect()->back()
            ->with('success', 'Tournament created successfully!');
    }


    public function show(string $slug)
    {
        $match = Tournament::where('slug', $slug)->where('user_id', Auth::id())
            ->firstOrFail();

        return view('organizer.tournaments.visit', compact(
            'match',
        ));
    }

    public function edit(string $account_id)
    {
        $tournament = Tournament::where(
            'account_id',
            $account_id
        )->where('user_id', Auth::id())->firstOrFail();

        $totalTournaments = Tournament::count();

        $totalPlayers = User::where('userType', 'player')->count();

        $totalPrizePool = Tournament::sum('prize_pool');

        $totalEarnings = Payment::where('status', 'completed')
            ->whereNotNull('tournament_id')
            ->sum(DB::raw('amount * 0.10'));
        $isEdit = true;
        return view('organizer.match-maker.edit', compact(
            'tournament',
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings',
            'isEdit',
        ));
    }



    public function change(Request $request, string $account_id)
    {
        /*
    |--------------------------------------------------------------------------
    | 1. Find Tournament
    |--------------------------------------------------------------------------
    */

        $tournament = Tournament::where('account_id', $account_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        /*
    |--------------------------------------------------------------------------
    | 2. Validation
    |--------------------------------------------------------------------------
    */

        $validator = $this->validateTournamentData($request);

        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        /*
    |--------------------------------------------------------------------------
    | 3. Prevent Reducing Maximum Slots
    |--------------------------------------------------------------------------
    */

        $minimumSlots = $tournament->filled_slots
            + $tournament->reserved_slots;

        if ($validated['max_slots'] < $minimumSlots) {

            return redirect()->back()
                ->withErrors([
                    'max_slots' => 'Maximum slots cannot be less than currently filled and reserved slots (' .
                        $minimumSlots . ').'
                ])
                ->withInput();
        }

        /*
    |--------------------------------------------------------------------------
    | 4. Update Slug
    |--------------------------------------------------------------------------
    */

        if ($tournament->title !== $validated['title']) {

            $tournament->slug = Str::slug($validated['title'])
                . '-' . uniqid();
        }

        /*
    |--------------------------------------------------------------------------
    | 5. Basic Information
    |--------------------------------------------------------------------------
    */

        $tournament->title = $validated['title'];

        $tournament->game = $validated['game'] ?? 'Free Fire';

        $tournament->mode = $validated['mode'];

        $tournament->map_mode = $validated['map_mode'] ?? null;

        $tournament->total_match = $validated['total_match'];

        /*
    |--------------------------------------------------------------------------
    | 6. Financial Information
    |--------------------------------------------------------------------------
    */

        // $tournament->entry_fee = $validated['entry_fee'];

        // $tournament->prize_pool = $validated['prize_pool'];

        /*
    |--------------------------------------------------------------------------
    | 7. Prize Distribution
    |--------------------------------------------------------------------------
    */

        // $tournament->winner_prize = $validated['winner_prize'];

        // $tournament->second_prize = $validated['second_prize'] ?? 0;

        // $tournament->third_prize = $validated['third_prize'] ?? 0;

        // $tournament->per_kill_prize = $validated['per_kill_prize'] ?? 0;

        /*
    |--------------------------------------------------------------------------
    | 8. Slot Information
    |--------------------------------------------------------------------------
    */

        $tournament->max_slots = $validated['max_slots'];

        // Do not reset filled_slots.
        // Do not reset reserved_slots.

        /*
    |--------------------------------------------------------------------------
    | 9. Schedule
    |--------------------------------------------------------------------------
    */

        $tournament->start_at = $validated['start_at'] ?? null;

        $tournament->registration_deadline =
            $validated['registration_deadline'] ?? null;

        $tournament->check_in_opens_at =
            $validated['check_in_opens_at'] ?? null;

        $tournament->check_in_closes_at =
            $validated['check_in_closes_at'] ?? null;

        /*
    |--------------------------------------------------------------------------
    | 10. Status
    |--------------------------------------------------------------------------
    */

        $tournament->status = $validated['status'];

        /*
    |--------------------------------------------------------------------------
    | 11. Description & Rules
    |--------------------------------------------------------------------------
    */

        $tournament->description = $validated['description'] ?? null;

        $tournament->rules = $validated['rules'] ?? null;

        /*
    |--------------------------------------------------------------------------
    | IMPORTANT: Do not change these fields
    |--------------------------------------------------------------------------
    |
    | account_id
    | user_id
    | filled_slots
    | reserved_slots
    |
    */

        $tournament->save();

        return redirect()
            ->route('admin.change', [
                'account_id' => $tournament->account_id
            ])
            ->with('success', 'Tournament updated successfully!');
    }



    public function delete($account_id)
    {
        $tournament = Tournament::where('account_id', $account_id)->firstOrFail();

        $tournament->delete();

        return back()->with('success', 'Tournament deleted successfully!');
    }




    public function checkIn(string $account_id)
    {
        $user = Auth::user();

        /*
    |--------------------------------------------------------------------------
    | 1. Find Tournament By Account ID
    |--------------------------------------------------------------------------
    */

        $tournament = Tournament::where(
            'account_id',
            $account_id
        )->firstOrFail();

        /*
    |--------------------------------------------------------------------------
    | 2. Check Check-in Schedule
    |--------------------------------------------------------------------------
    */

        if (
            !$tournament->check_in_opens_at ||
            !$tournament->check_in_closes_at
        ) {
            return back()->with(
                'error',
                'Check-in time is not available.'
            );
        }

        $now = now();

        if ($now->lt($tournament->check_in_opens_at)) {
            return back()->with(
                'error',
                'Check-in has not started yet.'
            );
        }

        if ($now->gte($tournament->check_in_closes_at)) {
            return back()->with(
                'error',
                'Check-in time has expired.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | 3. Find Eligible Registration
    |--------------------------------------------------------------------------
    */

        $registration = TournamentRegistration::query()
            ->where('tournament_id', $tournament->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($user) {

                // Solo registration
                $query->where('user_id', $user->id)

                    // Team Captain registration
                    ->orWhereIn('team_id', function ($subQuery) use ($user) {

                        $subQuery->select('id')
                            ->from('teams')
                            ->where('captain_id', $user->id);
                    });
            })
            ->first();

        if (!$registration) {
            return back()->with(
                'error',
                'You are not eligible for check-in.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | 4. Save Check-in
    |--------------------------------------------------------------------------
    */

        $result = DB::transaction(function () use ($registration, $user) {

            $lockedRegistration = TournamentRegistration::query()
                ->whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRegistration->checked_in_at) {
                return false;
            }

            $lockedRegistration->checked_in_at = now();
            $lockedRegistration->checked_in_by = $user->id;

            $lockedRegistration->save();

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'You have already checked in.'
            );
        }

        /*
    |--------------------------------------------------------------------------
    | 5. Success
    |--------------------------------------------------------------------------
    */

        return back()->with(
            'success',
            'Check-in completed successfully!'
        );
    }
}
