<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * 
     */

    protected $fillable = [
        'tournament_id',
        'title',
        'map_mode',
        'match_number',
        'scheduled_at',
        'status',
    ];

    public function up(): void
    {
        Schema::create('game_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('map_mode')->nullable();
            $table->unsignedInteger('match_number');
            $table->dateTime('scheduled_at')->nullable();
            $table->enum('status', [
                'upcoming',
                'ongoing',
                'completed',
                'cancelled'
            ])->default('upcoming');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_matches');
    }
};
