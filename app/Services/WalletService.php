<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class WalletService
{
    
    /**
     * Allowed transaction types.
     */
    private const TYPES = [
        'deposit',
        'withdrawal',
        'entry_fee',
        'prize',
        'kill_reward',
        'refund',
        'admin_credit',
        'admin_debit',
    ];

    /**
     * Allowed direction for each transaction type.
     */
    private const DIRECTIONS = [
        'deposit'      => 'credit',
        'withdrawal'   => 'debit',
        'entry_fee'    => 'debit',
        'prize'        => 'credit',
        'kill_reward'  => 'credit',
        'refund'       => 'credit',
        'admin_credit' => 'credit',
        'admin_debit'  => 'debit',
    ];

    /**
     * Get existing wallet or create a new wallet.
     */
    public function getOrCreateWallet(User $user): Wallet
    {
        return DB::transaction(function () use ($user) {

            // Lock user row to prevent duplicate wallet creation.
            User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'balance' => '0.00',
                    'locked_balance' => '0.00',
                    'currency' => 'BDT',
                ]
            );

            return $wallet->fresh();

        }, 3);
    }

    /**
     * Credit money to wallet.
     */
    public function credit(
        User $user,
        string|int|float $amount,
        string $type,
        ?string $description = null,
        ?string $transactionId = null,
        array $options = []
    ): WalletTransaction {

        return $this->processTransaction(
            user: $user,
            amount: $amount,
            type: $type,
            direction: 'credit',
            description: $description,
            transactionId: $transactionId,
            options: $options
        );
    }

    /**
     * Debit money from wallet.
     */
    public function debit(
        User $user,
        string|int|float $amount,
        string $type,
        ?string $description = null,
        ?string $transactionId = null,
        array $options = []
    ): WalletTransaction {

        return $this->processTransaction(
            user: $user,
            amount: $amount,
            type: $type,
            direction: 'debit',
            description: $description,
            transactionId: $transactionId,
            options: $options
        );
    }

    /**
     * Refund money to wallet.
     */
    public function refund(
        User $user,
        string|int|float $amount,
        string $transactionId,
        ?string $description = null,
        array $options = []
    ): WalletTransaction {

        return $this->credit(
            user: $user,
            amount: $amount,
            type: 'refund',
            description: $description ?? 'Wallet refund',
            transactionId: $transactionId,
            options: $options
        );
    }

    /**
     * Process wallet credit/debit securely.
     */
    private function processTransaction(
        User $user,
        string|int|float $amount,
        string $type,
        string $direction,
        ?string $description,
        ?string $transactionId,
        array $options
    ): WalletTransaction {

        /*
         * 1. Validate transaction type.
         */
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException(
                'Invalid wallet transaction type.'
            );
        }

        /*
         * 2. Validate transaction direction.
         */
        if (!in_array($direction, ['credit', 'debit'], true)) {
            throw new InvalidArgumentException(
                'Invalid transaction direction.'
            );
        }

        /*
         * 3. Validate allowed direction for transaction type.
         */
        if (self::DIRECTIONS[$type] !== $direction) {
            throw new InvalidArgumentException(
                'Invalid direction for this transaction type.'
            );
        }

        /*
         * 4. Convert amount into integer paisa.
         */
        $amountInPaisa = $this->toPaisa($amount);

        if ($amountInPaisa <= 0) {
            throw new InvalidArgumentException(
                'Amount must be greater than zero.'
            );
        }

        /*
         * 5. Generate transaction ID.
         */
        $transactionId ??= Str::upper(Str::random(26));

        if (!preg_match('/^[A-Za-z0-9_-]{1,26}$/', $transactionId)) {
            throw new InvalidArgumentException(
                'Invalid transaction ID.'
            );
        }

        /*
         * 6. Validate payment ID if supplied.
         */
        $paymentId = $options['payment_id'] ?? null;

        if (
            $paymentId !== null &&
            (
                !filter_var($paymentId, FILTER_VALIDATE_INT) ||
                (int) $paymentId <= 0
            )
        ) {
            throw new InvalidArgumentException(
                'Invalid payment ID.'
            );
        }

        /*
         * 7. Process transaction safely.
         */
        return DB::transaction(function () use (
            $user,
            $amountInPaisa,
            $type,
            $direction,
            $description,
            $transactionId,
            $options,
            $paymentId
        ) {

            // Get or create wallet.
            $this->getOrCreateWallet($user);

            // Lock wallet against concurrent transactions.
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * 8. Prevent duplicate payment transactions.
             * One payment can create only one wallet transaction.
             */
            if ($paymentId !== null) {

                $existingPayment = WalletTransaction::where(
                    'payment_id',
                    $paymentId
                )->first();

                if ($existingPayment) {

                    if (
                        (int) $existingPayment->wallet_id === (int) $wallet->id &&
                        $existingPayment->type === $type &&
                        $existingPayment->direction === $direction &&
                        $this->toPaisa($existingPayment->amount) === $amountInPaisa
                    ) {
                        return $existingPayment;
                    }

                    throw new RuntimeException(
                        'This payment has already been processed.'
                    );
                }
            }

            /*
             * 9. Prevent duplicate transaction IDs.
             */
            $existing = WalletTransaction::where(
                'transaction_id',
                $transactionId
            )->first();

            if ($existing) {

                if (
                    (int) $existing->wallet_id === (int) $wallet->id &&
                    $existing->type === $type &&
                    $existing->direction === $direction &&
                    $this->toPaisa($existing->amount) === $amountInPaisa
                ) {
                    return $existing;
                }

                throw new RuntimeException(
                    'Transaction ID already used for another transaction.'
                );
            }

            /*
             * 10. Get current balance.
             */
            $balanceBefore = $this->toPaisa($wallet->balance);

            $lockedBalance = $this->toPaisa(
                $wallet->locked_balance ?? '0.00'
            );

            if ($lockedBalance > $balanceBefore) {
                throw new RuntimeException(
                    'Invalid wallet locked balance.'
                );
            }

            /*
             * 11. Calculate new balance.
             */
            if ($direction === 'credit') {

                $balanceAfter = $balanceBefore + $amountInPaisa;

            } else {

                // Available balance = Total balance - Locked balance.
                $availableBalance = $balanceBefore - $lockedBalance;

                if ($availableBalance < $amountInPaisa) {
                    throw new RuntimeException(
                        'Insufficient wallet balance.'
                    );
                }

                $balanceAfter = $balanceBefore - $amountInPaisa;
            }

            /*
             * 12. Update wallet balance.
             */
            $wallet->forceFill([
                'balance' => $this->fromPaisa($balanceAfter),
            ])->save();

            /*
             * 13. Create wallet transaction history.
             */
            return $wallet->transactions()->create([

                'transaction_id' => $transactionId,

                'type' => $type,
                'direction' => $direction,

                'amount' => $this->fromPaisa($amountInPaisa),

                'balance_before' => $this->fromPaisa($balanceBefore),
                'balance_after' => $this->fromPaisa($balanceAfter),

                'status' => 'completed',

                'payment_id' => $paymentId,
                'tournament_id' => $options['tournament_id'] ?? null,

                'reference' => $options['reference'] ?? null,
                'description' => $description,

                'created_by' => $options['created_by'] ?? null,

                'metadata' => $options['metadata'] ?? null,

            ]);

        }, 3);
    }

    /**
     * Convert decimal amount to integer paisa.
     */
    private function toPaisa(string|int|float $amount): int
    {
        $amount = trim((string) $amount);

        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException(
                'Invalid amount format.'
            );
        }

        [$rupees, $paisa] = array_pad(
            explode('.', $amount, 2),
            2,
            '0'
        );

        $paisa = str_pad($paisa, 2, '0');

        return ((int) $rupees * 100) + (int) $paisa;
    }

    /**
     * Convert integer paisa to BDT decimal amount.
     */
    private function fromPaisa(int $amount): string
    {
        return number_format(
            $amount / 100,
            2,
            '.',
            ''
        );
    }
}