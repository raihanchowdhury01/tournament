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

Schema::create('tournament_matches', function (Blueprint $table) {
    $table->id();

    $table->foreignId('tournament_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('created_by')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->unsignedInteger('match_number');
    $table->string('round')->nullable();
    $table->string('map_mode')->nullable();

    $table->enum('status', [
        'upcoming',
        'ongoing',
        'completed',
        'cancelled'
    ])->default('upcoming');

    $table->dateTime('scheduled_at')->nullable();
    $table->string('room_id')->nullable();
    $table->string('room_password')->nullable();
    $table->timestamp('room_published_at')->nullable();

    $table->timestamps();

    $table->unique(['tournament_id', 'match_number']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_matches');
    }
};
