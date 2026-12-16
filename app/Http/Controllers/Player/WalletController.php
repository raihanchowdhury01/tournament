<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Display player wallet dashboard.
     */
    public function index(
        Request $request,
        WalletService $walletService
    ) {
        $user = Auth::user();

        // Get or create player's wallet
        $wallet = $walletService->getOrCreateWallet($user);

        // Transaction history
        $transactions = $wallet->transactions()
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('players.wallet.home', compact(
            'user',
            'wallet',
            'transactions'
        ));
    }

    /**
     * Display single transaction details.
     */
    public function show($transactionId)
    {
        $user = Auth::user();

        $wallet = $user->wallet;

        abort_if(!$wallet, 404);

        $transaction = $wallet->transactions()
            ->where('transaction_id', $transactionId)
            ->firstOrFail();

        return view('player.wallet.show', compact(
            'wallet',
            'transaction'
        ));
    }
}
