<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrganizerController extends Controller
{
    // ORGANIZER HOME PAGE
    // ORGANIZER HOME PAGE
    public function index(): View
    {
        $organizers = User::whereHas('userSubscriptions', function ($query) {
            $query->where('status', 'active')
                ->where('starts_at', '<=', now())
                ->where('expires_at', '>', now());
        })
            ->latest()
            ->paginate(12);

        return view('organizer.index', compact('organizers'));
    }

    /**
     * Show organizer application verification form.
     */
    public function organizerVerify()
    {
        return view('organizer.application');
    }

    /**
     * Verify transaction and activate organizer account.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $organizer = DB::transaction(function () use ($request, $validated) {

            // 1. Authenticated user lock
            $user = User::whereKey($request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Check existing organizer
            $existingOrganizer = Organizer::where(
                'user_id',
                $user->id
            )->exists();

            if ($existingOrganizer) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'You are already registered as an organizer.',
                ]);
            }

            // 3. Find payment using users.id
            $payment = Payment::where(
                'transaction_id',
                $validated['transaction_id']
            )
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Payment not found. Please check your Transaction ID.',
                ]);
            }

            // 4. Check payment status
            if ($payment->status !== 'completed') {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Your payment is not completed.',
                ]);
            }

            // 5. Find subscription using payments.id
            $subscription = UserSubscription::where(
                'payment_id',
                $payment->id
            )
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$subscription) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'No subscription found for this payment.',
                ]);
            }

            // 6. Verify subscription status
            if ($subscription->status !== 'active') {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Your subscription is not active.',
                ]);
            }

            // 7. Verify subscription dates
            if (
                !$subscription->starts_at ||
                !$subscription->expires_at ||
                $subscription->starts_at->isFuture() ||
                $subscription->expires_at->lte(now())
            ) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Your subscription is not currently valid.',
                ]);
            }

            // 8. Find subscription plan
            $plan = $subscription->subscriptionPlan;

            if (!$plan) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Subscription plan not found.',
                ]);
            }

            // 9. Verify payment amount
            if (
                number_format((float) $payment->amount, 2, '.', '') !==
                number_format((float) $plan->price, 2, '.', '')
            ) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'Payment amount does not match the subscription plan.',
                ]);
            }

            // 10. Prevent payment reuse
            $paymentAlreadyUsed = Organizer::where(
                'payment_id',
                $payment->id
            )->exists();

            if ($paymentAlreadyUsed) {
                throw ValidationException::withMessages([
                    'transaction_id' =>
                    'This transaction has already been used.',
                ]);
            }

            // 11. Generate unique 6-digit organizer account ID
            do {
                $accountId = (string) random_int(100000, 999999);
            } while (
                Organizer::where('account_id', $accountId)->exists()
            );

            // 12. Create organizer
            $organizer = Organizer::create([
                'account_id' => $accountId,
                'user_id' => $user->id,
                'payment_id' => $payment->id,
                'subscription_plan_id' =>
                $subscription->subscription_plan_id,

                'organization_name' => $user->name,
                'phone' => $user->phone,
                'address' => $user->address,
            ]);

            // 13. Update user role
            $user->update([
                'userType' => 'admin',
            ]);

            return $organizer;
        });

        return redirect()
            ->route('admin.page')
            ->with(
                'success',
                'Your Organizer account has been approved successfully!'
            );
    }


    public function adminProfile()
    {
        $tournaments = Tournament::where('user_id', Auth::id())->latest()->paginate(10);
        return view('organizer.match-maker.home', compact('tournaments'));
    }

    public function matchRanking(Request $request): View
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

        return view('organizer.results.show', compact(
            'tournaments',
            'totalTournaments',
            'tournamentStats'
        ));
    }
}
