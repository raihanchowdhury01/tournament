
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('withdrawal_requests', function (Blueprint $table) {

            $table->id();

            // Wallet reference
            $table->foreignId('wallet_id')
                ->constrained('wallets')
                ->cascadeOnDelete();

            // Unique withdrawal reference
            $table->string('request_id', 26)->unique();

            // Withdrawal amount
            $table->decimal('amount', 12, 2);

            // Payment method
            $table->enum('payment_method', [
                'bkash',
                'nagad',
                'rocket',
                'bank',
            ]);

            // Player payment account
            $table->string('account_name')->nullable();
            $table->string('account_number', 100);

            // Bank details
            $table->string('bank_name')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_type')->nullable();

            // Request status
            $table->enum('status', [
                'pending',
                'processing',
                'approved',
                'rejected',
                'paid',
                'failed',
                'payout_unknown',
            ])->default('pending');

            // Admin information
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('admin_remarks')->nullable();

            // Payment reference
            $table->string('payment_reference')->nullable();
            $table->string('payout_id', 100)
                ->nullable()
                ->unique();
            $table->string('bkash_transaction_id', 100)
                ->nullable()
                ->unique();
            $table->text('failure_reason')->nullable();
            $table->json('gateway_response')
                ->nullable();
            $table->timestamp('payout_attempted_at')
                ->nullable();
            // Important timestamps
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['wallet_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
    }
};
