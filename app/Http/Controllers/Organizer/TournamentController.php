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

        return view('organizer.tournaments.create', compact(
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings',
        ));
    }

    public function store(Request $request)
    {
        // 1. Validation rules
        $rules = [
            'title' => 'required|string|max:255',
            'game' => 'nullable|string|max:255',
            'mode' => 'required|in:Solo,Duo,Squad',
            'map_mode' => 'nullable|in:Bermuda,Purgatory,Kalahari,NeXTerra,Solara,Alpine,Bermuda Remastered,Random',

            'entry_fee' => 'required|numeric|min:0',
            'prize_pool' => 'required|numeric|min:0',
            'max_slots' => 'required|integer|min:1',

            'start_at' => 'nullable|date',
            'registration_deadline' => 'nullable|date',
            'check_in_opens_at' => 'nullable|date',
            'check_in_closes_at' => 'nullable|date',

            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'status' => 'required|in:draft,upcoming,ongoing,completed,cancelled,weekend',
        ];

        // 2. Create validator
        $validator = Validator::make($request->all(), $rules);

        // 3. Custom date validation
        $validator->after(function ($validator) use ($request) {

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $startAt = $request->start_at;
            $deadline = $request->registration_deadline;
            $checkInOpen = $request->check_in_opens_at;
            $checkInClose = $request->check_in_closes_at;

            // Registration deadline must be before tournament start
            if ($deadline && $startAt) {
                if (Carbon::parse($deadline)->greaterThanOrEqualTo(Carbon::parse($startAt))) {
                    $validator->errors()->add(
                        'registration_deadline',
                        'Registration deadline must be before tournament start.'
                    );
                }
            }

            // Check-in opening must be before check-in closing
            if ($checkInOpen && $checkInClose) {
                if (Carbon::parse($checkInOpen)->greaterThanOrEqualTo(Carbon::parse($checkInClose))) {
                    $validator->errors()->add(
                        'check_in_closes_at',
                        'Check-in closing time must be after opening time.'
                    );
                }
            }

            // Check-in must close before tournament starts
            if ($checkInClose && $startAt) {
                if (Carbon::parse($checkInClose)->greaterThanOrEqualTo(Carbon::parse($startAt))) {
                    $validator->errors()->add(
                        'check_in_closes_at',
                        'Check-in must close before tournament starts.'
                    );
                }
            }

            // Registration must close before check-in opens
            if ($deadline && $checkInOpen) {
                if (Carbon::parse($deadline)->greaterThan(Carbon::parse($checkInOpen))) {
                    $validator->errors()->add(
                        'check_in_opens_at',
                        'Check-in cannot open before registration closes.'
                    );
                }
            }
        });

        // 4. Validation failed
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // 5. Get validated data
        $validated = $validator->validated();

        // 6. Create tournament
        $tournament = new Tournament();


        $accountId = strtoupper(Str::random(6));
        $tournament->user_id = Auth::id();
        $tournament->account_id = $accountId;
        $tournament->title = $validated['title'];
        $tournament->slug = Str::slug($validated['title']) . '-' . uniqid();

        $tournament->game = $validated['game'] ?? 'Free Fire';
        $tournament->mode = $validated['mode'];
        $tournament->map_mode = $validated['map_mode'] ?? null;

        $tournament->entry_fee = $validated['entry_fee'];
        $tournament->prize_pool = $validated['prize_pool'];
        $tournament->max_slots = $validated['max_slots'];

        // Initial registration count
        $tournament->filled_slots = 0;

        $tournament->start_at = $validated['start_at'] ?? null;
        $tournament->registration_deadline = $validated['registration_deadline'] ?? null;

        $tournament->check_in_opens_at = $validated['check_in_opens_at'] ?? null;
        $tournament->check_in_closes_at = $validated['check_in_closes_at'] ?? null;

        // Initial status
        $tournament->status = $validated['status'];

        $tournament->description = $validated['description'] ?? null;
        $tournament->rules = $validated['rules'] ?? null;

        // 7. Save
        $tournament->save();

        // 8. Redirect
        return redirect()->back()->with('success', 'Tournament created successfully!');
    }

    public function show(string $slug)
    {
        $match = Tournament::where('slug', $slug)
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
        )->firstOrFail();

        $totalTournaments = Tournament::count();

        $totalPlayers = User::where('userType', 'player')->count();

        $totalPrizePool = Tournament::sum('prize_pool');

        $totalEarnings = Payment::where('status', 'completed')
            ->whereNotNull('tournament_id')
            ->sum(DB::raw('amount * 0.10'));

        return view('organizer.match-maker.edit', compact(
            'tournament',
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings'
        ));
    }


    public function change(Request $request, string $account_id)
    {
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
    | 2. Validation Rules
    |--------------------------------------------------------------------------
    */

        $rules = [
            'title' => 'required|string|max:255',

            'game' => 'nullable|string|max:255',

            'mode' => 'required|in:Solo,Duo,Squad',

            'map_mode' => 'nullable|in:Bermuda,Purgatory,Kalahari,NeXTerra,Solara,Alpine,Bermuda Remastered,Random',

            'entry_fee' => 'required|numeric|min:0',

            'prize_pool' => 'required|numeric|min:0',

            'max_slots' => 'required|integer|min:1',

            'start_at' => 'nullable|date',

            'registration_deadline' => 'nullable|date',

            'check_in_opens_at' => 'nullable|date',

            'check_in_closes_at' => 'nullable|date',

            'status' => 'required|in:draft,upcoming,ongoing,completed,cancelled,weekend',

            'description' => 'nullable|string',

            'rules' => 'nullable|string',
        ];

        $validator = Validator::make(
            $request->all(),
            $rules
        );

        /*
    |--------------------------------------------------------------------------
    | 3. Custom Date Validation
    |--------------------------------------------------------------------------
    */

        $validator->after(function ($validator) use ($request) {

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $startAt = $request->start_at;

            $deadline = $request->registration_deadline;

            $checkInOpen = $request->check_in_opens_at;

            $checkInClose = $request->check_in_closes_at;

            // Registration deadline before tournament start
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

            // Check-in opening before closing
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

            // Check-in closing before tournament start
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

            // Registration deadline before check-in opens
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
        });

        /*
    |--------------------------------------------------------------------------
    | 4. Validation Failed
    |--------------------------------------------------------------------------
    */

        if ($validator->fails()) {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        /*
    |--------------------------------------------------------------------------
    | 5. Prevent Reducing Slots
    |--------------------------------------------------------------------------
    */

        if ($validated['max_slots'] < $tournament->filled_slots) {

            return redirect()->back()
                ->withErrors([
                    'max_slots' => 'Maximum slots cannot be less than currently registered players (' .
                        $tournament->filled_slots . ').'
                ])
                ->withInput();
        }

        /*
    |--------------------------------------------------------------------------
    | 6. Update Slug If Title Changes
    |--------------------------------------------------------------------------
    */

        if ($tournament->title !== $validated['title']) {

            $tournament->slug = Str::slug($validated['title'])
                . '-' . uniqid();
        }

        /*
    |--------------------------------------------------------------------------
    | 7. Update Tournament Information
    |--------------------------------------------------------------------------
    */

        $tournament->title = $validated['title'];

        $tournament->game = $validated['game'] ?? 'Free Fire';

        $tournament->mode = $validated['mode'];

        $tournament->map_mode = $validated['map_mode'] ?? null;

        /*
    |--------------------------------------------------------------------------
    | 8. Financial Information
    |--------------------------------------------------------------------------
    */

        $tournament->entry_fee = $validated['entry_fee'];

        $tournament->prize_pool = $validated['prize_pool'];

        /*
    |--------------------------------------------------------------------------
    | 9. Slot Information
    |--------------------------------------------------------------------------
    */

        $tournament->max_slots = $validated['max_slots'];

        // Do not reset filled_slots.
        // Do not reset reserved_slots.

        /*
    |--------------------------------------------------------------------------
    | 10. Tournament Schedule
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
    | 11. Status
    |--------------------------------------------------------------------------
    */

        $tournament->status = $validated['status'];

        /*
    |--------------------------------------------------------------------------
    | 12. Description And Rules
    |--------------------------------------------------------------------------
    */

        $tournament->description = $validated['description'] ?? null;

        $tournament->rules = $validated['rules'] ?? null;

        /*
    |--------------------------------------------------------------------------
    | IMPORTANT
    |--------------------------------------------------------------------------
    |
    | Do not change:
    | - account_id
    | - user_id
    | - filled_slots
    | - reserved_slots
    |
    */

        /*
    |--------------------------------------------------------------------------
    | 13. Save Tournament
    |--------------------------------------------------------------------------
    */

        $tournament->save();

        /*
    |--------------------------------------------------------------------------
    | 14. Redirect
    |--------------------------------------------------------------------------
    */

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
