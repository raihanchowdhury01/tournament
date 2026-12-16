<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\AdminTournamentController;
use App\Http\Controllers\BkashTokenizePaymentController;
use App\Http\Controllers\Organizer\MatchResultController;
use App\Http\Controllers\Organizer\TournamentController;
use App\Http\Controllers\Organizer\TournamentRankingController;
use App\Http\Controllers\Organizer\TournamentRoomController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\Player\PlayerLeaderboardController;
use App\Http\Controllers\Player\WalletController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Models\Organizer;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/welcome-pages', function () {
    return view('welcome');
});

// GENERAL USER ROUTE LIST
// home page route
Route::get('/', [UserController::class, 'index'])->name('home.page');
// about page route
Route::get('website/about-page', [UserController::class, 'about'])->name('about.page');
// leaderboard page route
Route::get('player/tournaments', [UserController::class, 'tournament'])->name('tournament.page');

Route::get('/tournament/{slug}/view', [TournamentController::class, 'show'])->name('show.page');

Route::get('/dashboard', function () {
    $userId = Auth::id();
    $payments = Payment::where('user_id', Auth::id())->latest()->get();
    // THIS IS TEMPORARY INSTED OF WITHDRAW PAYMENT AMOUNT(totalPayments);
    $totalPayments = Payment::where('user_id', Auth::id())->where('status', 'completed')->sum('amount');
    $paymentsHistory = Payment::where('user_id', Auth::id())->latest()->paginate(10);
    $tournamentsRegistration = TournamentRegistration::where('user_id', Auth::id())->latest()->paginate(10);
    $upcomingCount = Tournament::where('status', 'upcoming')->count();
    $ongoingCount = Tournament::where('status', 'ongoing')->count();
    $completedCount = Tournament::where('status', 'completed')->count();
    $totalTournaments = Tournament::count();
    $tournaments = Tournament::join('tournament_registrations', 'tournaments.id', '=', 'tournament_registrations.tournament_id')->where('tournament_registrations.user_id', Auth::id())->select('tournaments.*')->distinct()->latest('tournaments.created_at')->paginate(10);
    $subscriptionPlans = SubscriptionPlan::all();
    $validPayment = $payments->first(function ($payment) use ($subscriptionPlans) {
        $plan = $subscriptionPlans->firstWhere('id', $payment->subscription_plan_id);
        return $payment->subscription_plan_id && $plan && (float) $payment->amount == (float) $plan->price;
    });

    $hasValidPayment = $validPayment !== null;

    // Organizer table-এ login user-এর subscription data আছে কি না
    $hasOrganizerSubscription = Organizer::where('user_id', Auth::id())->exists();


    $roomAndPassword = Tournament::query()->whereHas('registrations', function ($query) use ($userId) {
        $query->where('user_id', $userId)->where('status', 'approved');
    })->whereHas('roomDetail', function ($query) {
        $query->whereNotNull('published_at');
    })->with('roomDetail')->latest()->get();

    return view('dashboard', compact(
        'payments',
        'totalPayments',
        'paymentsHistory',
        'tournaments',
        'tournamentsRegistration',
        'upcomingCount',
        'ongoingCount',
        'completedCount',
        'totalTournaments',
        'hasValidPayment',
        'hasOrganizerSubscription',
        'roomAndPassword',
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    /*
    // PROFILE ROUTE LIST
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // already register massage
    Route::get('register/massage', [UserController::class, 'registered'])->name('user.register');
});

// Subscription page route
Route::get('/plan', [SubscriptionController::class, 'index'])->name('subscription.page');
/*
// ADMIN ROUTE LIST
*/
Route::prefix("website")->middleware(['auth', 'owner'])->group(function () {
    Route::get('/king-of-kingdom', [AdminController::class, 'home'])->name('owner.world');
    Route::get('dashboard', [AdminController::class, 'index'])->name('owner.dashboard');
    Route::get('owner/dashboard', [AdminController::class, 'dashboardPage'])->name('owner.dashboard.page');
    Route::get('owner/tournament', [AdminController::class, 'tournamentPage'])->name('owner.tournament.page');
    // CREATE TOURNAMENT
    Route::get('/create', [AdminTournamentController::class, 'tournamentCreate'])->name('owner.create.page');
    Route::post('/store', [AdminTournamentController::class, 'store'])->name('owner.match.create');
    Route::get('/edit/{account_id}', [AdminTournamentController::class, 'edit'])->name('owner.change');
    Route::put('/update/{account_id}', [AdminTournamentController::class, 'change'])->name('owner.update');
    Route::delete('/delete/{account_id}', [AdminTournamentController::class, 'delete'])->name('owner.tournament.delete');

    // Check-in Out List
    Route::get('/admin/tournament/check-in-history', [AdminController::class, 'checkInHistory'])->name('admin.tournament.checkin.history');


    // ADMIN SUBSCRIPTION PLANE CREATE ROUTE LIST
    Route::get('/subscription-plans/create', [SubscriptionPlanController::class, 'create'])->name('subscription-plans.create');

    Route::post('/subscription-plans', [SubscriptionPlanController::class, 'store'])->name('subscription-plans.store');

    // TOURNAMENT LEADERBOARD
    Route::get('/player/leaderboard', [AdminController::class, 'leaderboard'])->name('leaderboard.page');
    // Route::get('player/leaderboard/suggestions', [AdminController::class, 'suggestions'])->name('leaderboard.suggestions');


    // Tournament Result Management

    Route::get(
        '/admin/tournament-results',
        [AdminController::class, 'leaderboard']
    )->name('admin.tournaments.leaderboard');

    Route::get(
        '/admin/tournament-results/{account_id}',
        [AdminController::class, 'tournamentResults']
    )->name('admin.tournaments.results.show');

    // Individual Result Edit / Delete

    Route::get(
        '/admin/match-results/{result}/edit',
        [AdminController::class, 'editResult']
    )->name('admin.results.edit');

    Route::put(
        '/admin/match-results/{result}',
        [AdminController::class, 'updateResult']
    )->name('admin.results.update');

    Route::delete(
        '/admin/match-results/{result}',
        [AdminController::class, 'destroyResult']
    )->name('admin.results.destroy');
});
/*
    // ORGANIZER PAGE ROUTE LIST
    */
Route::get('/organizer/tournament-page', [OrganizerController::class, 'index'])->name('organizer.page');
Route::get('/organizer/{account_id}/tournaments', [TournamentController::class, 'index'])->name('organizer.tournament.page');
Route::get('player/leaderboard', [
    PlayerLeaderboardController::class,
    'index'
])->name('leaderboard.index');

Route::get('player/leaderboard/suggestions', [
    PlayerLeaderboardController::class,
    'suggestions'
])->name('leaderboard.suggestions');


Route::prefix('tournament')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/organizer', [OrganizerController::class, 'adminProfile'])->name('admin.page');
    Route::get('/admin/tournament/check-in-history', [AdminController::class, 'checkInHistory'])->name('admin.tournament.checkin.history');
    // TOURNAMENT PAGE ROUTE
    Route::get('/create', [TournamentController::class, 'tournamentCreate'])->name('admin.create.page');
    Route::post('/store', [TournamentController::class, 'store'])->name('admin.match.create');
    Route::get('/edit/{account_id}', [TournamentController::class, 'edit'])->name('admin.change');
    Route::put('/update/{account_id}', [TournamentController::class, 'change'])->name('admin.update');

    // ORGANIZER TOURNAMENT ROOM UID AND PASSWORD DETAILS


    Route::get('/match/management', [OrganizerController::class, 'matchRanking'])
        ->name('match.manage');

    Route::get('/list', [TournamentRoomController::class, 'index'])
        ->name('tournament.index');

    Route::get(
        '/organizer/tournament/{account_id}/room',
        [TournamentRoomController::class, 'roomSetUp']
    )->name('organizer.tournament.room');

    Route::post(
        '/organizer/tournament/{account_id}/room-store',
        [TournamentRoomController::class, 'store']
    )->name('organizer.tournament.room.store');
});

/*
        |--------------------------------------------------------------------------
        | Match Result Management
        |--------------------------------------------------------------------------
        */
Route::prefix('organizer')->name('organizer.')->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get(
            '/results',
            [MatchResultController::class, 'index']
        )->name('results.index');

        // Result creation
        Route::get(
            '/tournaments/{tournament:account_id}/results/create',
            [MatchResultController::class, 'create']
        )->name('results.create');

        // Registered players / teams autocomplete
        Route::get(
            '/tournaments/{tournament:account_id}/results/players',
            [MatchResultController::class, 'players']
        )->name('results.players');

        // Submit all results
        Route::post(
            '/tournaments/{tournament:account_id}/results',
            [MatchResultController::class, 'store']
        )->name('results.store');

        // Player Payment Mthod create route
        });


// Player Wallet Routes
Route::middleware(['auth'])
    ->prefix('player/wallet')
    ->name('player.wallet.')
    ->group(function () {

        Route::get('/', [WalletController::class, 'index'])
            ->name('index');

        Route::get('/transaction/{transactionId}', [
            WalletController::class,
            'show'
        ])->name('show');

    });

        
Route::prefix('subscription')->middleware('auth')->group(function () {

    Route::get('/organizer/application', [OrganizerController::class, 'organizerVerify'])->name('organizer.application');

    Route::post('/organizer/application', [OrganizerController::class, 'store'])->name('organizer.application.store');

    // Check in and out
    Route::post('/tournament/{account_id}/check-in', [TournamentController::class, 'checkIn'])->name('tournament.checkin');
});

Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {

    Route::get('/teams', [TeamController::class, 'index'])
        ->name('teams.index');

    Route::post('/teams', [TeamController::class, 'store'])
        ->name('teams.store');

    Route::get('/teams/search-player', [TeamController::class, 'searchPlayer'])
        ->name('teams.search-player');

    Route::post('/teams/{team}/members', [TeamController::class, 'addMember'])
        ->name('teams.members.add');

    Route::delete('/teams/{team}/members/{user}', [TeamController::class, 'removeMember'])
        ->name('teams.members.remove');

    Route::delete('/teams/{team}/leave', [TeamController::class, 'leave'])
        ->name('teams.leave');
});

/*
|--------------------------------------------------------------------------
| bKash Subscription and Tournament Registration Payment Routes
|--------------------------------------------------------------------------
*/
// Authenticated user routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Start subscription payment
    Route::post('/subscription/payment', [BkashTokenizePaymentController::class, 'createPayment'])->middleware('throttle:5,1')->name('subscription.payment');
    Route::post('/bkash/payment/create', [BkashTokenizePaymentController::class, 'createPayment'])->name('bkash.payment.create');

    // Subscription payment result
    Route::get('/subscription/result', [BkashTokenizePaymentController::class, 'result'])->name('subscription.result');
    Route::get('/tournament/result', [BkashTokenizePaymentController::class, 'tournamentResult'])->name('tournament.result');
});
// Public bKash callback
// bKash must be able to access this route without login.
Route::get('/bkash/callback', [BkashTokenizePaymentController::class, 'callBack'])->middleware('throttle:30,1')->name('bkash.callback');

// // Payment search - authenticated users only
Route::middleware(['auth'])->group(function () {

    Route::get('/bkash/search/{trxID}', [BkashTokenizePaymentController::class, 'searchTnx'])->middleware('throttle:10,1')->name('bkash.search');
});



require __DIR__ . '/auth.php';
