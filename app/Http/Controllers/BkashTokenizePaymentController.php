<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\UserSubscription;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Karim007\LaravelBkashTokenize\Facade\BkashPaymentTokenize;
use Illuminate\Validation\ValidationException;

use Throwable;

class BkashTokenizePaymentController extends Controller
{
    /**
     * Create bKash payment for a subscription.
     */


    /**
     * Create bKash payment for subscription or tournament.
     */



    public function createPayment(Request $request)
    {
        // =====================================================
        // 1. VALIDATE REQUEST
        // =====================================================

        $validated = $request->validate([
            'plan_id' => [
                'nullable',
                'required_without:tournament_id',
                'integer',
                'exists:subscription_plans,id',
            ],

            'tournament_id' => [
                'nullable',
                'required_without:plan_id',
                'integer',
                'exists:tournaments,id',
            ],
        ]);

        // Exactly one payment type is allowed
        if (
            isset($validated['plan_id']) ===
            isset($validated['tournament_id'])
        ) {
            return back()->with('error', 'Invalid payment request.');
        }

        $user = Auth::user();

        $invoice = 'RFF-' . strtoupper(Str::random(24));

        // =====================================================
        // 2. CREATE PAYMENT + TEAM + RESERVE SLOT
        // =====================================================

        try {

            $result = DB::transaction(function () use (
                $validated,
                $user,
                $invoice
            ) {

                $team = null;

                // ---------------------------------------------
                // SUBSCRIPTION PAYMENT
                // ---------------------------------------------

                if (isset($validated['plan_id'])) {

                    $plan = SubscriptionPlan::query()
                        ->whereKey($validated['plan_id'])
                        ->where('status', true)
                        ->firstOrFail();

                    if ($plan->price <= 0) {
                        throw new \RuntimeException(
                            'Invalid subscription payment amount.'
                        );
                    }

                    $payment = Payment::create([
                        'user_id' => $user->id,
                        'team_id' => null,

                        'subscription_plan_id' => $plan->id,
                        'tournament_id' => null,
                        'payment_type' => 'subscription',

                        'amount' => $plan->price,
                        'payment_method' => 'bkash',

                        'merchant_invoice_number' => $invoice,
                        'status' => 'pending',

                        'slot_reserved' => false,
                    ]);

                    return [
                        'payment' => $payment,
                        'team' => null,
                    ];
                }

                // ---------------------------------------------
                // TOURNAMENT PAYMENT
                // ---------------------------------------------

                $tournament = Tournament::query()
                    ->whereKey($validated['tournament_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $mode = strtolower(
                    trim($tournament->mode ?? 'solo')
                );

                // Validate mode
                if (!in_array($mode, ['solo', 'duo', 'squad'], true)) {
                    throw new \RuntimeException(
                        'Invalid tournament mode.'
                    );
                }

                // ---------------------------------------------
                // CHECK TOURNAMENT STATUS
                // ---------------------------------------------

                if (
                    in_array(
                        $tournament->status,
                        ['draft', 'completed', 'cancelled'],
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        'This tournament is not accepting registrations.'
                    );
                }

                // ---------------------------------------------
                // CHECK REGISTRATION DEADLINE
                // ---------------------------------------------

                if (
                    $tournament->registration_deadline &&
                    now()->greaterThanOrEqualTo(
                        $tournament->registration_deadline
                    )
                ) {
                    throw new \RuntimeException(
                        'Tournament registration deadline has passed.'
                    );
                }

                // ---------------------------------------------
                // CHECK AVAILABLE SLOTS
                // ---------------------------------------------

                $totalOccupied =
                    (int) $tournament->filled_slots +
                    (int) $tournament->reserved_slots;

                if ($totalOccupied >= $tournament->max_slots) {
                    throw new \RuntimeException(
                        'Tournament is already full.'
                    );
                }

                // ---------------------------------------------
                // GET ENTRY FEE
                // ---------------------------------------------

                $amount = $tournament->entry_fee;

                if ($amount <= 0) {
                    throw new \RuntimeException(
                        'This is a free tournament. Use free registration.'
                    );
                }

                // =================================================
                // 3. AUTOMATIC TEAM DETECTION / CREATION
                // =================================================

                if ($mode === 'solo') {

                    // Solo tournament does not require a team
                    $team = null;
                } elseif (in_array($mode, ['duo', 'squad'], true)) {

                    // Lock user row to prevent concurrent
                    // duplicate team creation for the same captain.
                    \App\Models\User::query()
                        ->whereKey($user->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // -----------------------------------------
                    // FIND EXISTING TEAM
                    // -----------------------------------------

                    $team = Team::query()
                        ->where('captain_id', $user->id)
                        ->where('mode', $mode)
                        ->where('status', 'active')
                        ->lockForUpdate()
                        ->first();

                    // -----------------------------------------
                    // CREATE TEAM IF NOT EXISTS
                    // -----------------------------------------

                    if (!$team) {

                        $team = Team::create([
                            'captain_id' => $user->id,
                            'mode' => $mode,
                            'status' => 'active',
                        ]);
                    }

                    // -----------------------------------------
                    // ONLY CAPTAIN CAN REGISTER
                    // -----------------------------------------

                    if ((int) $team->captain_id !== (int) $user->id) {
                        throw new \RuntimeException(
                            'Only the team captain can register this team.'
                        );
                    }

                    // -----------------------------------------
                    // CHECK DUPLICATE REGISTRATION
                    // -----------------------------------------

                    $alreadyRegistered = TournamentRegistration::query()
                        ->where('tournament_id', $tournament->id)
                        ->where('team_id', $team->id)
                        ->exists();

                    if ($alreadyRegistered) {
                        throw new \RuntimeException(
                            'Your team is already registered in this tournament.'
                        );
                    }
                }

                // =================================================
                // 4. RESERVE TOURNAMENT SLOT
                // =================================================

                $tournament->increment('reserved_slots');

                // =================================================
                // 5. CREATE PENDING PAYMENT
                // =================================================

                $payment = Payment::create([
                    'user_id' => $user->id,

                    // Solo = NULL
                    // Duo/Squad = teams.id (Primary Key)
                    'team_id' => $team?->id,

                    'subscription_plan_id' => null,
                    'tournament_id' => $tournament->id,
                    'payment_type' => 'tournament',

                    'amount' => $amount,
                    'payment_method' => 'bkash',

                    'merchant_invoice_number' => $invoice,
                    'status' => 'pending',

                    'slot_reserved' => true,
                ]);

                return [
                    'payment' => $payment,
                    'team' => $team,
                ];
            }, 3);

            $payment = $result['payment'];
            $team = $result['team'];
        } catch (\RuntimeException $e) {

            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {

            Log::error('Payment record creation failed', [
                'user_id' => $user->id,
                'invoice' => $invoice,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Unable to create payment. Please try again.'
            );
        }

        // =====================================================
        // 6. DD TEST CODE
        // =====================================================

        // =====================================================
        // 7. INITIALIZE BKASH PAYMENT
        // =====================================================

        try {

            $paymentRequest = [
                'mode' => '0011',

                'payerReference' => $payment->merchant_invoice_number,

                'intent' => 'sale',
                'currency' => 'BDT',

                'amount' => number_format(
                    (float) $payment->amount,
                    2,
                    '.',
                    ''
                ),

                'merchantInvoiceNumber' =>
                $payment->merchant_invoice_number,

                'callbackURL' => config('bkash.callbackURL'),
            ];

            $response = BkashPaymentTokenize::cPayment(
                json_encode($paymentRequest)
            );

            if (
                !is_array($response) ||
                empty($response['bkashURL']) ||
                empty($response['paymentID'])
            ) {
                throw new \RuntimeException(
                    'Invalid bKash payment initialization response.'
                );
            }

            // Save bKash information
            $payment->forceFill([
                'bkash_payment_id' => $response['paymentID'],
                'gateway_response' => $response,
            ])->save();

            return redirect()->away($response['bkashURL']);
        } catch (\Throwable $e) {

            // =================================================
            // 8. RELEASE RESERVED SLOT
            // =================================================

            try {

                DB::transaction(function () use ($payment) {

                    $lockedPayment = Payment::query()
                        ->whereKey($payment->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedPayment) {
                        return;
                    }

                    if (
                        $lockedPayment->status === 'pending' &&
                        $lockedPayment->slot_reserved &&
                        $lockedPayment->tournament_id
                    ) {

                        $tournament = Tournament::query()
                            ->whereKey($lockedPayment->tournament_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ((int) $tournament->reserved_slots < 1) {
                            throw new \RuntimeException(
                                'Reserved slot counter is inconsistent.'
                            );
                        }

                        $tournament->decrement('reserved_slots');

                        $lockedPayment->update([
                            'slot_reserved' => false,
                            'status' => 'failed',
                        ]);
                    } elseif ($lockedPayment->status === 'pending') {

                        $lockedPayment->update([
                            'status' => 'failed',
                        ]);
                    }
                }, 3);
            } catch (\Throwable $releaseException) {

                Log::critical('Reserved slot release failed', [
                    'payment_id' => $payment->id,
                    'tournament_id' => $payment->tournament_id,
                    'error' => $releaseException->getMessage(),
                ]);
            }

            Log::error('bKash payment initialization failed', [
                'payment_id' => $payment->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Payment initialization failed. Please try again.'
            );
        }
    }



    /**
     * Create bKash payment for wallet deposit.
     */
    public function createWalletDeposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:1',
                'max:100000',
            ],
        ]);

        $user = Auth::user();

        $invoice = 'RFF-WALLET-' . strtoupper(Str::random(18));

        $payment = null;

        try {

            // 1. Create pending wallet deposit payment.
            $payment = DB::transaction(function () use (
                $user,
                $validated,
                $invoice
            ) {
                return Payment::create([
                    'user_id' => $user->id,

                    'team_id' => null,
                    'subscription_plan_id' => null,
                    'tournament_id' => null,

                    'payment_type' => 'wallet_deposit',

                    'amount' => number_format(
                        (float) $validated['amount'],
                        2,
                        '.',
                        ''
                    ),

                    'payment_method' => 'bkash',

                    'merchant_invoice_number' => $invoice,

                    'status' => 'pending',

                    'slot_reserved' => false,
                    'registration_status' => null,
                ]);
            }, 3);

            // 2. Initialize bKash payment.
            $paymentRequest = [
                'mode' => '0011',

                'payerReference' => $payment->merchant_invoice_number,

                'intent' => 'sale',
                'currency' => 'BDT',

                'amount' => number_format(
                    (float) $payment->amount,
                    2,
                    '.',
                    ''
                ),

                'merchantInvoiceNumber' =>
                $payment->merchant_invoice_number,

                'callbackURL' => config('bkash.callbackURL'),
            ];

            $response = BkashPaymentTokenize::cPayment(
                json_encode($paymentRequest)
            );

            if (
                !is_array($response) ||
                empty($response['bkashURL']) ||
                empty($response['paymentID'])
            ) {
                throw new \RuntimeException(
                    'Invalid bKash payment initialization response.'
                );
            }

            // 3. Save bKash payment information.
            $payment->forceFill([
                'bkash_payment_id' => $response['paymentID'],
                'gateway_response' => $response,
            ])->save();

            return redirect()->away($response['bkashURL']);
        } catch (Throwable $e) {

            // 4. Mark payment failed if initialization failed.
            if ($payment) {
                try {
                    Payment::whereKey($payment->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'failed',
                        ]);
                } catch (Throwable $updateException) {

                    Log::critical(
                        'Wallet deposit failure status update failed',
                        [
                            'payment_id' => $payment->id,
                            'error' => $updateException->getMessage(),
                        ]
                    );
                }
            }

            Log::error('Wallet deposit initialization failed', [
                'user_id' => $user->id,
                'payment_id' => $payment?->id,
                'invoice' => $invoice,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Wallet deposit initialization failed. Please try again.'
            );
        }
    }



    /**
     * Process and verify bKash wallet deposit callback.
     */
    private function processWalletDepositCallback(
        Request $request,
        Payment $payment
    ) {
        $paymentID = $request->query('paymentID');
        $callbackStatus = $request->query('status');

        // Already credited.
        if ($payment->wallet_credited_at !== null) {
            return redirect()
                ->route('player.wallet.index')
                ->with(
                    'success',
                    'Your wallet deposit has already been credited.'
                );
        }

        if ($payment->status !== 'pending') {
            return redirect()
                ->route('player.wallet.index')
                ->with(
                    'error',
                    'This wallet deposit is no longer pending.'
                );
        }

        try {

            // 1. Verify payment with bKash.
            if ($callbackStatus === 'success') {

                $response = BkashPaymentTokenize::executePayment(
                    $paymentID
                );

                if (
                    !is_array($response) ||
                    ($response['statusCode'] ?? null) !== '0000' ||
                    ($response['transactionStatus'] ?? null) !== 'Completed'
                ) {
                    $response = BkashPaymentTokenize::queryPayment(
                        $paymentID
                    );
                }
            } else {

                $response = BkashPaymentTokenize::queryPayment(
                    $paymentID
                );
            }

            if (!is_array($response)) {
                throw new \RuntimeException(
                    'Invalid bKash verification response.'
                );
            }

            // 2. Handle confirmed failure.
            $gatewayStatus = strtolower(
                (string) ($response['transactionStatus'] ?? '')
            );

            if (in_array($gatewayStatus, [
                'failed',
                'declined',
                'cancelled',
                'canceled',
            ], true)) {

                DB::transaction(function () use ($payment, $response) {

                    $lockedPayment = Payment::whereKey($payment->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        $lockedPayment->status === 'pending' &&
                        $lockedPayment->wallet_credited_at === null
                    ) {
                        $lockedPayment->update([
                            'status' => 'failed',
                            'gateway_response' => $response,
                        ]);
                    }
                }, 3);

                return redirect()
                    ->route('player.wallet.index')
                    ->with(
                        'error',
                        'Wallet deposit failed or was cancelled.'
                    );
            }

            // 3. Verify successful payment.
            if (
                ($response['statusCode'] ?? null) !== '0000' ||
                ($response['transactionStatus'] ?? null) !== 'Completed' ||
                ($response['paymentID'] ?? null) !== $paymentID ||
                ($response['currency'] ?? null) !== 'BDT' ||
                empty($response['trxID']) ||
                !isset($response['amount'])
            ) {
                return redirect()
                    ->route('player.wallet.index')
                    ->with(
                        'error',
                        'Payment is not confirmed yet. Please check again later.'
                    );
            }

            // 4. Verify amount.
            if (!is_numeric($response['amount'])) {
                throw new \RuntimeException(
                    'Invalid bKash amount.'
                );
            }

            $bkashAmount = number_format(
                (float) $response['amount'],
                2,
                '.',
                ''
            );

            $databaseAmount = number_format(
                (float) $payment->amount,
                2,
                '.',
                ''
            );

            if ($bkashAmount !== $databaseAmount) {

                Log::critical('Wallet deposit amount mismatch', [
                    'payment_id' => $payment->id,
                    'database_amount' => $databaseAmount,
                    'bkash_amount' => $bkashAmount,
                ]);

                throw new \RuntimeException(
                    'Wallet deposit amount mismatch.'
                );
            }

            $trxID = trim((string) $response['trxID']);

            $gatewayData = [
                'statusCode' => $response['statusCode'],
                'transactionStatus' => $response['transactionStatus'],
                'paymentID' => $response['paymentID'],
                'trxID' => $trxID,
                'amount' => $response['amount'],
                'currency' => $response['currency'],
                'payerAccount' => $response['payerAccount'] ?? null,
                'customerName' => $response['customerName'] ?? null,
            ];

            // 5. Atomically credit wallet and complete payment.
            DB::transaction(function () use (
                $payment,
                $trxID,
                $gatewayData
            ) {

                $lockedPayment = Payment::whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Prevent duplicate credit.
                if ($lockedPayment->wallet_credited_at !== null) {
                    return;
                }

                if ($lockedPayment->status !== 'pending') {
                    throw new \RuntimeException(
                        'Wallet deposit is no longer pending.'
                    );
                }

                if (
                    $lockedPayment->payment_type !== 'wallet_deposit' ||
                    $lockedPayment->subscription_plan_id !== null ||
                    $lockedPayment->tournament_id !== null
                ) {
                    throw new \RuntimeException(
                        'Invalid wallet deposit payment information.'
                    );
                }

                if (
                    (string) $lockedPayment->bkash_payment_id !==
                    (string) $gatewayData['paymentID']
                ) {
                    throw new \RuntimeException(
                        'bKash payment ID mismatch.'
                    );
                }

                // Credit wallet.
                app(WalletService::class)->credit(
                    user: $lockedPayment->user,
                    amount: $lockedPayment->amount,
                    type: 'deposit',
                    description: 'Wallet deposit via bKash',
                    transactionId: 'WDP-' . $lockedPayment->id,
                    options: [
                        'payment_id' => $lockedPayment->id,

                        'reference' => $trxID,

                        'metadata' => [
                            'payment_method' => 'bkash',
                            'bkash_payment_id' =>
                            $gatewayData['paymentID'],
                            'bkash_trx_id' => $trxID,
                            'currency' => 'BDT',
                        ],
                    ]
                );

                // Mark payment completed.
                $lockedPayment->update([
                    'transaction_id' => $trxID,
                    'status' => 'completed',
                    'paid_at' => now(),
                    'wallet_credited_at' => now(),
                    'gateway_response' => $gatewayData,
                ]);
            }, 3);

            return redirect()
                ->route('player.wallet.index')
                ->with(
                    'success',
                    'Wallet deposit successful! Your balance has been updated.'
                );
        } catch (Throwable $e) {

            Log::error('Wallet deposit callback processing failed', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id,
                'bkash_payment_id' => $paymentID,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('player.wallet.index')
                ->with(
                    'error',
                    'Wallet deposit verification or processing failed. Please contact support.'
                );
        }
    }




    /**
     * bKash callback.
     *
     * Verify payment directly with bKash.
     * Never trust callback status alone.
     */




    public function callBack(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | 1. Validate Callback
    |--------------------------------------------------------------------------
    */

        $paymentID = $request->query('paymentID');
        $callbackStatus = $request->query('status');

        if (
            !is_string($paymentID) ||
            $paymentID === '' ||
            strlen($paymentID) > 100 ||
            !in_array($callbackStatus, ['success', 'cancel', 'failure'], true)
        ) {
            abort(400, 'Invalid payment callback.');
        }

        /*
    |--------------------------------------------------------------------------
    | 2. Find Payment
    |--------------------------------------------------------------------------
    */

        $payment = Payment::where('bkash_payment_id', $paymentID)->first();

        if (!$payment) {
            Log::warning('Unknown bKash callback', [
                'payment_id' => $paymentID,
            ]);

            abort(404, 'Payment record not found.');
        }

        // =====================================================
        // WALLET DEPOSIT CALLBACK
        // =====================================================

        if ($payment->payment_type === 'wallet_deposit') {

            return $this->processWalletDepositCallback(
                $request,
                $payment
            );
        }

        $hasPlan = $payment->subscription_plan_id !== null;
        $hasTournament = $payment->tournament_id !== null;

        if ($hasPlan === $hasTournament) {
            Log::error('Invalid payment type', [
                'payment_id' => $payment->id,
            ]);

            return redirect()
                ->route('subscription.result')
                ->with('error', 'Invalid payment information.');
        }

        /*
    |--------------------------------------------------------------------------
    | 3. Release Reserved Tournament Slot
    |--------------------------------------------------------------------------
    */

        $releaseTournamentSlot = function ($paymentId, $gatewayData = null) {

            DB::transaction(function () use ($paymentId, $gatewayData) {

                $lockedPayment = Payment::whereKey($paymentId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPayment->status !== 'pending') {
                    return;
                }

                if (
                    $lockedPayment->slot_reserved &&
                    $lockedPayment->tournament_id
                ) {
                    $tournament = Tournament::whereKey(
                        $lockedPayment->tournament_id
                    )
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ((int) $tournament->reserved_slots < 1) {
                        throw new \RuntimeException(
                            'Reserved slot counter is inconsistent.'
                        );
                    }

                    $tournament->decrement('reserved_slots');
                }

                $lockedPayment->update([
                    'status' => 'failed',
                    'slot_reserved' => false,
                    'gateway_response' => $gatewayData,
                ]);
            }, 3);
        };

        /*
    |--------------------------------------------------------------------------
    | 4. Register Tournament After Successful Payment
    |--------------------------------------------------------------------------
    */

        $registerTournament = function ($paymentId) {

            return DB::transaction(function () use ($paymentId) {

                $lockedPayment = Payment::whereKey($paymentId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Payment must be completed.
                if ($lockedPayment->status !== 'completed') {
                    throw new \RuntimeException(
                        'Payment is not completed.'
                    );
                }

                // Prevent duplicate registration.
                if ($lockedPayment->registration_status === 'approved') {
                    return true;
                }

                if (
                    !$lockedPayment->tournament_id ||
                    !$lockedPayment->slot_reserved
                ) {
                    throw new \RuntimeException(
                        'Tournament reservation not found.'
                    );
                }

                $tournament = Tournament::whereKey(
                    $lockedPayment->tournament_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $tournament->reserved_slots < 1) {
                    throw new \RuntimeException(
                        'Reserved slot counter is inconsistent.'
                    );
                }

                /*
            |--------------------------------------------------------------------------
            | TEAM REGISTRATION
            |--------------------------------------------------------------------------
            */

                if ($lockedPayment->team_id !== null) {

                    /*
    |--------------------------------------------------------------------------
    | DUO / SQUAD TEAM REGISTRATION
    |--------------------------------------------------------------------------
    */

                    $team = \App\Models\Team::whereKey($lockedPayment->team_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Verify team captain.
                    if (
                        (int) $team->captain_id !==
                        (int) $lockedPayment->user_id
                    ) {
                        throw new \RuntimeException(
                            'Team captain verification failed.'
                        );
                    }

                    // Check tournament mode.
                    if (
                        strtolower($team->mode) !==
                        strtolower($tournament->mode)
                    ) {
                        throw ValidationException::withMessages([
                            'team' => 'This team is not compatible with this tournament mode.',
                        ]);
                    }

                    // Check if team is already registered.
                    $alreadyRegistered = DB::table('tournament_registrations')
                        ->where('tournament_id', $tournament->id)
                        ->where('team_id', $team->id)
                        ->exists();

                    if ($alreadyRegistered) {
                        throw ValidationException::withMessages([
                            'team' => 'This team is already registered in this tournament.',
                        ]);
                    }

                    /*
    |--------------------------------------------------------------------------
    | GET ALL TEAM MEMBERS
    |--------------------------------------------------------------------------
    */

                    $currentTeamPlayerIds = $team->members()
                        ->pluck('users.id')
                        ->unique()
                        ->values()
                        ->toArray();

                    // Ensure captain is included.
                    if (!in_array((int) $team->captain_id, $currentTeamPlayerIds)) {
                        throw ValidationException::withMessages([
                            'team' => 'Team captain must be a member of the team.',
                        ]);
                    }

                    if (empty($currentTeamPlayerIds)) {
                        throw ValidationException::withMessages([
                            'team' => 'No players found in this team.',
                        ]);
                    }

                    /*
    |--------------------------------------------------------------------------
    | PREVENT DUPLICATE PLAYER REGISTRATION
    |--------------------------------------------------------------------------
    */

                    $conflictingPlayers = DB::table(
                        'tournament_registrations as registrations'
                    )

                        ->join(
                            'tournament_registration_players as registered_players',
                            'registered_players.tournament_registration_id',
                            '=',
                            'registrations.id'
                        )

                        ->join(
                            'users',
                            'users.id',
                            '=',
                            'registered_players.user_id'
                        )

                        ->join(
                            'teams as registered_teams',
                            'registered_teams.id',
                            '=',
                            'registrations.team_id'
                        )

                        ->where('registrations.tournament_id', $tournament->id)

                        ->where('registrations.status', 'approved')

                        ->whereIn(
                            'registered_players.user_id',
                            $currentTeamPlayerIds
                        )

                        ->select([
                            'users.id',
                            'users.in_game_name',
                            'users.player_uid',
                            'registered_teams.name as registered_team_name',
                        ])

                        ->distinct()
                        ->get();

                    if ($conflictingPlayers->isNotEmpty()) {

                        $messages = $conflictingPlayers->map(
                            function ($player) {

                                $playerName = $player->in_game_name
                                    ?: 'Unknown Player';

                                $playerUid = $player->player_uid
                                    ?: 'N/A';

                                $registeredTeamName = $player->registered_team_name
                                    ?: 'Unknown Team';

                                return $playerName
                                    . ' (UID: ' . $playerUid . ')'
                                    . ' is already registered through team "'
                                    . $registeredTeamName
                                    . '" in this tournament.';
                            }
                        );

                        throw ValidationException::withMessages([
                            'team' => $messages->toArray(),
                        ]);
                    }

                    /*
    |--------------------------------------------------------------------------
    | CREATE TEAM REGISTRATION
    |--------------------------------------------------------------------------
    */

                    $registrationId = DB::table('tournament_registrations')
                        ->insertGetId([

                            // Team registration has no individual user.
                            'user_id' => null,

                            'team_id' => $team->id,

                            'tournament_id' => $tournament->id,

                            'registered_by' => $lockedPayment->user_id,

                            'status' => 'approved',

                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                    /*
    |--------------------------------------------------------------------------
    | SAVE TOURNAMENT REGISTRATION PLAYERS
    |--------------------------------------------------------------------------
    */

                    $now = now();

                    $registrationPlayers = collect($currentTeamPlayerIds)
                        ->map(function ($playerId) use (
                            $registrationId,
                            $team,
                            $now
                        ) {

                            return [
                                'tournament_registration_id' => $registrationId,
                                'user_id' => $playerId,
                                'team_id' => $team->id,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        })->toArray();

                    DB::table('tournament_registration_players')
                        ->insert($registrationPlayers);
                } else {

                    /*
    |--------------------------------------------------------------------------
    | SOLO PLAYER REGISTRATION
    |--------------------------------------------------------------------------
    */

                    $alreadyRegistered = DB::table('tournament_registrations')
                        ->where('tournament_id', $tournament->id)
                        ->where('user_id', $lockedPayment->user_id)
                        ->exists();

                    if ($alreadyRegistered) {

                        throw ValidationException::withMessages([
                            'registration' => 'You are already registered in this tournament.',
                        ]);
                    }

                    /*
    |--------------------------------------------------------------------------
    | CREATE SOLO REGISTRATION
    |--------------------------------------------------------------------------
    */

                    $registrationId = DB::table('tournament_registrations')
                        ->insertGetId([

                            'user_id' => $lockedPayment->user_id,

                            'team_id' => null,

                            'tournament_id' => $tournament->id,

                            'registered_by' => $lockedPayment->user_id,

                            'status' => 'approved',

                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                    /*
    |--------------------------------------------------------------------------
    | SAVE SOLO PLAYER SNAPSHOT
    |--------------------------------------------------------------------------
    */

                    DB::table('tournament_registration_players')->insert([

                        'tournament_registration_id' => $registrationId,

                        'user_id' => $lockedPayment->user_id,

                        'team_id' => null,

                        'created_at' => now(),
                        'updated_at' => now(),

                    ]);
                }

                /*
            |--------------------------------------------------------------------------
            | UPDATE TOURNAMENT SLOT COUNTERS
            |--------------------------------------------------------------------------
            */

                // Reserved slots - 1.
                $tournament->decrement('reserved_slots');

                // Filled slots + 1.
                $tournament->increment('filled_slots');

                /*
            |--------------------------------------------------------------------------
            | UPDATE PAYMENT REGISTRATION STATUS
            |--------------------------------------------------------------------------
            */

                $lockedPayment->update([
                    'registration_status' => 'approved',
                    'slot_reserved' => false,
                ]);

                return true;
            }, 3);
        };

        /*
    |--------------------------------------------------------------------------
    | 5. Already Completed Payment
    |--------------------------------------------------------------------------
    */

        if ($payment->status === 'completed') {

            if ($hasTournament) {

                try {

                    $registerTournament($payment->id);

                    return redirect()
                        ->route('subscription.result')
                        ->with(
                            'success',
                            'Your tournament registration has been approved successfully!'
                        );
                } catch (ValidationException $e) {

                    $errorMessage = collect($e->errors())
                        ->flatten()
                        ->implode(' ');

                    return redirect()
                        ->route('subscription.result')
                        ->with('error', $errorMessage);
                } catch (Throwable $e) {

                    Log::error('Tournament registration retry failed', [
                        'payment_id' => $payment->id,
                        'error' => $e->getMessage(),
                    ]);

                    return redirect()
                        ->route('subscription.result')
                        ->with(
                            'error',
                            'Payment received, but registration needs verification.'
                        );
                }
            }

            return redirect()
                ->route('subscription.result')
                ->with(
                    'success',
                    'Your subscription payment has already been processed.'
                );
        }

        /*
    |--------------------------------------------------------------------------
    | 6. Check Pending Payment
    |--------------------------------------------------------------------------
    */

        if ($payment->status !== 'pending') {

            return redirect()
                ->route('subscription.result')
                ->with(
                    'error',
                    'This payment is no longer pending.'
                );
        }

        try {

            /*
        |--------------------------------------------------------------------------
        | 7. Verify Payment With bKash
        |--------------------------------------------------------------------------
        */

            if ($callbackStatus === 'success') {

                $response = BkashPaymentTokenize::executePayment($paymentID);

                if (
                    !is_array($response) ||
                    ($response['statusCode'] ?? null) !== '0000' ||
                    ($response['transactionStatus'] ?? null) !== 'Completed'
                ) {
                    $response = BkashPaymentTokenize::queryPayment(
                        $paymentID
                    );
                }
            } else {

                // Never trust browser cancellation alone.
                $response = BkashPaymentTokenize::queryPayment(
                    $paymentID
                );
            }

            /*
        |--------------------------------------------------------------------------
        | 8. Validate Gateway Response
        |--------------------------------------------------------------------------
        */

            if (!is_array($response)) {
                throw new \RuntimeException(
                    'Invalid bKash verification response.'
                );
            }

            $gatewayTransactionStatus = strtolower(
                (string) ($response['transactionStatus'] ?? '')
            );

            /*
        |--------------------------------------------------------------------------
        | 9. Handle Failed / Cancelled Payment
        |--------------------------------------------------------------------------
        */

            if (in_array($gatewayTransactionStatus, [
                'failed',
                'declined',
                'cancelled',
                'canceled',
            ], true)) {

                $releaseTournamentSlot(
                    $payment->id,
                    $response
                );

                return redirect()
                    ->route('subscription.result')
                    ->with(
                        'error',
                        'Payment failed or cancelled. Reserved slot has been released.'
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | 10. Verify Successful Payment
        |--------------------------------------------------------------------------
        */

            if (
                ($response['statusCode'] ?? null) !== '0000' ||
                ($response['transactionStatus'] ?? null) !== 'Completed' ||
                ($response['paymentID'] ?? null) !== $paymentID ||
                ($response['currency'] ?? null) !== 'BDT' ||
                empty($response['trxID']) ||
                !isset($response['amount'])
            ) {

                // Keep payment pending if status is uncertain.
                return redirect()
                    ->route('subscription.result')
                    ->with(
                        'error',
                        'Payment is not confirmed yet. Please contact support if money was deducted.'
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | 11. Verify Payment Amount
        |--------------------------------------------------------------------------
        */

            if (!is_numeric($response['amount'])) {
                throw new \RuntimeException(
                    'Invalid bKash amount.'
                );
            }

            $bkashAmount = number_format(
                (float) $response['amount'],
                2,
                '.',
                ''
            );

            $databaseAmount = number_format(
                (float) $payment->amount,
                2,
                '.',
                ''
            );

            if ($bkashAmount !== $databaseAmount) {

                Log::critical('bKash amount mismatch', [
                    'payment_id' => $payment->id,
                    'database_amount' => $databaseAmount,
                    'bkash_amount' => $bkashAmount,
                ]);

                throw new \RuntimeException(
                    'Payment amount mismatch.'
                );
            }

            /*
        |--------------------------------------------------------------------------
        | 12. Extract Gateway Information
        |--------------------------------------------------------------------------
        */

            $trxID = trim((string) $response['trxID']);

            $gatewayPaymentID = (string) $response['paymentID'];

            $gatewayData = [
                'statusCode' => $response['statusCode'],
                'transactionStatus' => $response['transactionStatus'],
                'paymentID' => $gatewayPaymentID,
                'trxID' => $trxID,
                'amount' => $response['amount'],
                'currency' => $response['currency'],
                'payerAccount' => $response['payerAccount'] ?? null,
                'customerName' => $response['customerName'] ?? null,
            ];

            /*
        |--------------------------------------------------------------------------
        | 13. SUBSCRIPTION PAYMENT SUCCESS
        |--------------------------------------------------------------------------
        */

            if ($hasPlan) {

                DB::transaction(function () use (
                    $payment,
                    $trxID,
                    $gatewayPaymentID,
                    $gatewayData
                ) {

                    $lockedPayment = Payment::whereKey($payment->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedPayment->status === 'completed') {
                        return;
                    }

                    if ($lockedPayment->status !== 'pending') {
                        throw new \RuntimeException(
                            'Payment is no longer pending.'
                        );
                    }

                    $plan = SubscriptionPlan::whereKey(
                        $lockedPayment->subscription_plan_id
                    )
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ((int) $plan->duration_months < 1) {
                        throw new \RuntimeException(
                            'Invalid subscription duration.'
                        );
                    }

                    $user = \App\Models\User::whereKey(
                        $lockedPayment->user_id
                    )
                        ->lockForUpdate()
                        ->firstOrFail();

                    $now = now();

                    $latestSubscription = UserSubscription::where(
                        'user_id',
                        $lockedPayment->user_id
                    )
                        ->where('expires_at', '>', $now)
                        ->orderByDesc('expires_at')
                        ->lockForUpdate()
                        ->first();

                    $startsAt = $latestSubscription
                        ? \Illuminate\Support\Carbon::parse(
                            $latestSubscription->expires_at
                        )
                        : $now;

                    $expiresAt = $startsAt->copy()->addMonthsNoOverflow(
                        $plan->duration_months
                    );

                    UserSubscription::create([
                        'user_id' => $lockedPayment->user_id,
                        'subscription_plan_id' => $plan->id,
                        'payment_id' => $lockedPayment->id,
                        'starts_at' => $startsAt,
                        'expires_at' => $expiresAt,
                        'status' => $startsAt->greaterThan($now)
                            ? 'scheduled'
                            : 'active',
                    ]);

                    $lockedPayment->update([
                        'transaction_id' => $trxID,
                        'bkash_payment_id' => $gatewayPaymentID,
                        'status' => 'completed',
                        'paid_at' => now(),
                        'slot_reserved' => false,
                        'gateway_response' => $gatewayData,
                    ]);
                }, 3);

                return redirect()
                    ->route('subscription.result')
                    ->with(
                        'success',
                        'Payment successful! Your subscription has been activated.'
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | 14. TOURNAMENT PAYMENT SUCCESS
        |--------------------------------------------------------------------------
        */

            DB::transaction(function () use (
                $payment,
                $trxID,
                $gatewayPaymentID,
                $gatewayData
            ) {

                $lockedPayment = Payment::whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedPayment->status === 'completed') {
                    return;
                }

                if ($lockedPayment->status !== 'pending') {
                    throw new \RuntimeException(
                        'Payment is no longer pending.'
                    );
                }

                if (
                    !$lockedPayment->tournament_id ||
                    !$lockedPayment->slot_reserved
                ) {
                    throw new \RuntimeException(
                        'Tournament slot reservation is missing.'
                    );
                }

                $lockedPayment->update([
                    'transaction_id' => $trxID,
                    'bkash_payment_id' => $gatewayPaymentID,
                    'status' => 'completed',
                    'paid_at' => now(),

                    // Registration will be processed automatically.
                    'registration_status' => 'pending',

                    // Keep reserved until registration transaction.
                    'slot_reserved' => true,

                    'gateway_response' => $gatewayData,
                ]);
            }, 3);

            /*
        |--------------------------------------------------------------------------
        | 15. AUTOMATIC TOURNAMENT APPROVAL
        |--------------------------------------------------------------------------
        */

            try {

                $registerTournament($payment->id);
            } catch (ValidationException $e) {

                // Show the actual player conflict message.
                $errorMessage = collect($e->errors())
                    ->flatten()
                    ->implode(' ');

                Log::warning('Tournament registration blocked by player conflict', [
                    'payment_id' => $payment->id,
                    'tournament_id' => $payment->tournament_id,
                    'team_id' => $payment->team_id,
                    'errors' => $e->errors(),
                ]);

                return redirect()
                    ->route('subscription.result')
                    ->with('error', $errorMessage);
            } catch (Throwable $e) {

                Log::error('Automatic tournament approval failed', [
                    'payment_id' => $payment->id,
                    'tournament_id' => $payment->tournament_id,
                    'user_id' => $payment->user_id,
                    'team_id' => $payment->team_id,
                    'transaction_id' => $trxID,
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->route('subscription.result')
                    ->with(
                        'error',
                        'Payment received, but automatic registration approval failed. Please contact support.'
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | 16. Final Success
        |--------------------------------------------------------------------------
        */

            return redirect()
                ->route('subscription.result')
                ->with(
                    'success',
                    'Payment successful! Your tournament registration has been automatically approved.'
                );
        } catch (Throwable $e) {

            Log::error('bKash payment processing failed', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id,
                'tournament_id' => $payment->tournament_id,
                'subscription_plan_id' => $payment->subscription_plan_id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('subscription.result')
                ->with(
                    'error',
                    'Payment verification or processing failed. Please contact support.'
                );
        }
    }







    /**
     * Subscription payment result page.
     */
    public function result()
    {
        $tournaments = UserSubscription::query()
            ->where('user_id', Auth::id())
            ->with('plan', 'payment')
            ->latest()
            ->get();

        return view('user.subscription.result', compact('tournaments'));
    }

    public function tournamentResult()
    {
        $tournaments = Tournament::query()
            ->latest()
            ->get();

        $registeredTournamentIds = Payment::query()
            ->where('user_id', Auth::id())
            ->whereNotNull('tournament_id')
            ->where('status', 'completed')
            ->pluck('tournament_id')
            ->toArray();

        return view('user.tournament.index', compact(
            'tournaments',
            'registeredTournamentIds'
        ));
    }
}
