<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminTournamentController extends Controller
{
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

        return view('admin.tournament.create', compact(
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings',
        ));
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'game' => 'nullable|string|max:255',
            'mode' => 'required|in:Solo,Duo,Squad',
            'map_mode' => 'nullable|in:Bermuda,Purgatory,Kalahari,NeXTerra,Solara,Alpine,Bermuda Remastered,Random',
            'total_match' => 'required|integer|min:1',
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
        ]);

        $validator->after(function ($validator) use ($request) {

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $startAt = $request->start_at;
            $deadline = $request->registration_deadline;
            $checkInOpen = $request->check_in_opens_at;
            $checkInClose = $request->check_in_closes_at;

            if (
                $deadline && $startAt &&
                Carbon::parse($deadline)->greaterThanOrEqualTo(Carbon::parse($startAt))
            ) {
                $validator->errors()->add(
                    'registration_deadline',
                    'Registration deadline must be before tournament start.'
                );
            }

            if (
                $checkInOpen && $checkInClose &&
                Carbon::parse($checkInOpen)->greaterThanOrEqualTo(Carbon::parse($checkInClose))
            ) {
                $validator->errors()->add(
                    'check_in_closes_at',
                    'Check-in closing time must be after opening time.'
                );
            }

            if (
                $checkInClose && $startAt &&
                Carbon::parse($checkInClose)->greaterThanOrEqualTo(Carbon::parse($startAt))
            ) {
                $validator->errors()->add(
                    'check_in_closes_at',
                    'Check-in must close before tournament starts.'
                );
            }

            if (
                $deadline && $checkInOpen &&
                Carbon::parse($deadline)->greaterThan(Carbon::parse($checkInOpen))
            ) {
                $validator->errors()->add(
                    'check_in_opens_at',
                    'Check-in cannot open before registration closes.'
                );
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        DB::transaction(function () use ($validated) {

            Tournament::create([
                'user_id' => Auth::id(),
                'account_id' => strtoupper(Str::random(6)),
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(8)),
                'game' => $validated['game'] ?? 'Free Fire',
                'mode' => $validated['mode'],
                'map_mode' => $validated['map_mode'] ?? null,
                'total_match' => $validated['total_match'],
                'entry_fee' => $validated['entry_fee'],
                'prize_pool' => $validated['prize_pool'],
                'max_slots' => $validated['max_slots'],
                'filled_slots' => 0,
                'start_at' => $validated['start_at'] ?? null,
                'registration_deadline' => $validated['registration_deadline'] ?? null,
                'check_in_opens_at' => $validated['check_in_opens_at'] ?? null,
                'check_in_closes_at' => $validated['check_in_closes_at'] ?? null,
                'status' => $validated['status'],
                'description' => $validated['description'] ?? null,
                'rules' => $validated['rules'] ?? null,
            ]);
        });

        return back()->with('success', 'Tournament created successfully!');
    }

    public function show(string $slug)
    {
        $match = Tournament::where('slug', $slug)
            ->firstOrFail();

        return view('admin.tournament.visit', compact(
            'match',
        ));
    }

    public function edit(string $account_id)
    {
        // Find tournament by ID
        $tournament = Tournament::where('account_id', $account_id)->firstOrFail();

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

        // Return edit page with tournament data
        return view('admin.tournament.edit', compact(
            'tournament',
            'totalTournaments',
            'totalPlayers',
            'totalPrizePool',
            'totalEarnings',
        ));
    }


    public function change(Request $request, string $account_id)
    {
        // 1. Find tournament by account_id
        $tournament = Tournament::where('account_id', $account_id)->firstOrFail();

        // 2. Validation
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'game' => 'nullable|string|max:255',
            'mode' => 'required|in:Solo,Duo,Squad',
            'map_mode' => 'nullable|in:Bermuda,Purgatory,Kalahari,NeXTerra,Solara,Alpine,Bermuda Remastered,Random',

            'total_match' => 'required|integer|min:1',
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
        ]);

        // 3. Custom date validation
        $validator->after(function ($validator) use ($request) {

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $startAt = $request->start_at;
            $deadline = $request->registration_deadline;
            $checkInOpen = $request->check_in_opens_at;
            $checkInClose = $request->check_in_closes_at;

            if (
                $deadline && $startAt &&
                Carbon::parse($deadline)->greaterThanOrEqualTo(Carbon::parse($startAt))
            ) {

                $validator->errors()->add(
                    'registration_deadline',
                    'Registration deadline must be before tournament start.'
                );
            }

            if (
                $checkInOpen && $checkInClose &&
                Carbon::parse($checkInOpen)->greaterThanOrEqualTo(Carbon::parse($checkInClose))
            ) {

                $validator->errors()->add(
                    'check_in_closes_at',
                    'Check-in closing time must be after opening time.'
                );
            }

            if (
                $checkInClose && $startAt &&
                Carbon::parse($checkInClose)->greaterThanOrEqualTo(Carbon::parse($startAt))
            ) {

                $validator->errors()->add(
                    'check_in_closes_at',
                    'Check-in must close before tournament starts.'
                );
            }

            if (
                $deadline && $checkInOpen &&
                Carbon::parse($deadline)->greaterThan(Carbon::parse($checkInOpen))
            ) {

                $validator->errors()->add(
                    'check_in_opens_at',
                    'Check-in cannot open before registration closes.'
                );
            }
        });

        // 4. Validation failed
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        // 5. Get validated data
        $validated = $validator->validated();

        // 6. Prevent reducing slots below registered players
        if ($validated['max_slots'] < $tournament->filled_slots) {
            return back()
                ->withErrors([
                    'max_slots' => 'Maximum slots cannot be less than currently registered players (' . $tournament->filled_slots . ').'
                ])
                ->withInput();
        }

        // 7. Prepare update data
        $data = [
            'title' => $validated['title'],
            'game' => $validated['game'] ?? 'Free Fire',
            'mode' => $validated['mode'],
            'map_mode' => $validated['map_mode'] ?? null,

            'total_match' => $validated['total_match'],
            'entry_fee' => $validated['entry_fee'],
            'prize_pool' => $validated['prize_pool'],

            'max_slots' => $validated['max_slots'],

            'start_at' => $validated['start_at'] ?? null,
            'registration_deadline' => $validated['registration_deadline'] ?? null,

            'check_in_opens_at' => $validated['check_in_opens_at'] ?? null,
            'check_in_closes_at' => $validated['check_in_closes_at'] ?? null,

            'status' => $validated['status'],

            'description' => $validated['description'] ?? null,
            'rules' => $validated['rules'] ?? null,
        ];

        // 8. Update slug only if title changes
        if ($tournament->title !== $validated['title']) {
            $data['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(8));
        }

        // 9. Update tournament
        DB::transaction(function () use ($tournament, $data) {
            $tournament->update($data);
        });

        // 10. Redirect
        return redirect()
            ->route('owner.change', $tournament->account_id)
            ->with('success', 'Tournament updated successfully!');
    }


    public function delete(string $account_id)
    {
        $tournament = Tournament::where('account$account_id', $account_id)->firstOrFail();

        $tournament->delete();

        return back()->with('success', 'Tournament deleted successfully!');
    }


    public function checkIn(Tournament $tournament)
    {
        $user = Auth::user();

        // Check-in time validation
        if (!$tournament->check_in_opens_at || !$tournament->check_in_closes_at) {
            return back()->with('error', 'Check-in time is not available.');
        }

        $now = now();

        if ($now->lt($tournament->check_in_opens_at)) {
            return back()->with('error', 'Check-in has not started yet.');
        }

        if ($now->gte($tournament->check_in_closes_at)) {
            return back()->with('error', 'Check-in time has expired.');
        }

        // Find registration
        $registration = TournamentRegistration::where(
            'tournament_id',
            $tournament->id
        )
            ->where('status', 'approved')
            ->where(function ($query) use ($user) {

                // Solo registration
                $query->where('user_id', $user->id)

                    // Team registration
                    ->orWhereIn('team_id', function ($subQuery) use ($user) {
                        $subQuery->select('id')
                            ->from('teams')
                            ->where('captain_id', $user->id);
                    });
            })
            ->first();

        if (!$registration) {
            return back()->with('error', 'You are not eligible for check-in.');
        }

        // Prevent duplicate check-in
        if ($registration->checked_in_at) {
            return back()->with('error', 'You have already checked in.');
        }

        // Save check-in
        DB::transaction(function () use ($registration) {

            $registration = TournamentRegistration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->checked_in_at) {
                abort(409, 'Already checked in.');
            }

            $registration->update([
                'checked_in_at' => now(),
            ]);
        });

        return back()->with('success', 'Check-in completed successfully!');
    }
}
