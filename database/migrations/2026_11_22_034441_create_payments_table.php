<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('subscription_plan_id')->nullable()->constrained('subscription_plans')->restrictOnDelete();
            $table->foreignId('tournament_id')->nullable()->constrained('tournaments')->nullOnDelete();
            $table->string('payment_type')->default('tournament_registration');
            $table->boolean('slot_reserved')->default(false);
            $table->string('registration_status')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->default('bkash');
            $table->string('bkash_payment_id')->nullable()->unique();
            $table->string('transaction_id')->nullable()->unique();
            $table->string('merchant_invoice_number')->nullable()->unique();
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('wallet_credited_at')->nullable();
            $table->json('gateway_response')->nullable();
            $table->string('payer_account')->nullable();
            $table->string('payer_name')->nullable();
            

            // Prevent duplicate wallet credit
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
