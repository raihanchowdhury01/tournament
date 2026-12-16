
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {

            $table->id();

            // Wallet belongs to a player
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            // Available balance
            $table->decimal('balance', 12, 2)->default(0);

            // Money reserved for pending withdrawals
            $table->decimal('locked_balance', 12, 2)->default(0);

            $table->string('currency', 3)->default('BDT');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
