
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {

            $table->id();

            // Wallet reference
            $table->foreignId('wallet_id')
                ->constrained('wallets')
                ->cascadeOnDelete();

            // Transaction unique reference
            $table->string('transaction_id', 26)->unique();

            // Transaction type
            $table->enum('type', [
                'deposit',
                'withdrawal',
                'entry_fee',
                'prize',
                'kill_reward',
                'refund',
                'admin_credit',
                'admin_debit',
            ]);

            // Credit or Debit
            $table->enum('direction', [
                'credit',
                'debit',
            ]);

            // Transaction amount
            $table->decimal('amount', 12, 2);

            // Balance before and after transaction
            $table->decimal('balance_before', 12, 2);
            $table->decimal('balance_after', 12, 2);

            // Transaction status
            $table->enum('status', [
                'pending',
                'completed',
                'failed',
                'reversed',
            ])->default('completed');

            // Related records
            $table->unsignedBigInteger('tournament_id')->nullable();
            $table->foreignId('payment_id')
                ->nullable()
                ->unique()
                ->constrained('payments')
                ->nullOnDelete();

            // Additional information
            $table->string('reference')->nullable();
            $table->text('description')->nullable();

            // Admin or system actor
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->json('metadata')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['wallet_id', 'created_at']);
            $table->index(['type', 'status']);
            $table->index('tournament_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
