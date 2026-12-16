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
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('account_id', 6)->unique();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            // Basic Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('game')->default('Free Fire');
            $table->string('mode');
            $table->string('map_mode')->nullable();
            $table->integer('total_match')->default(1);

            // Financial Information
            $table->decimal('entry_fee', 10, 2)->default(0);
            $table->decimal('prize_pool', 12, 2)->default(0);

            // Prize Distribution
            $table->decimal('winner_prize', 12, 2)->default(0);
            $table->decimal('second_prize', 12, 2)->default(0);
            $table->decimal('third_prize', 12, 2)->default(0);
            $table->decimal('per_kill_prize', 12, 2)->default(0);

            // Slot Information
            $table->unsignedInteger('max_slots');
            $table->unsignedInteger('filled_slots')->default(0);
            $table->unsignedInteger('reserved_slots')->default(0);

            // Schedule
            $table->dateTime('start_at')->nullable();
            $table->dateTime('registration_deadline')->nullable();

            // Tournament Status
            $table->string('status');

            // Additional Information
            $table->text('description')->nullable();
            $table->longText('rules')->nullable();

            // Database Indexes
            $table->index('status');
            $table->index('start_at');
            $table->index('mode');
            $table->dateTime('check_in_opens_at')->nullable();
            $table->dateTime('check_in_closes_at')->nullable();
            $table->boolean('visible_on_website')->default(true);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournaments');
    }
};
