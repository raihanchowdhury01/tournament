<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('tournament_registration_players', function (Blueprint $table) {

            $table->id();

            // Registration information
            $table->foreignId('tournament_registration_id');

            // Registered player
            $table->foreignId('user_id');

            // Team information (nullable for Solo)
            $table->foreignId('team_id')->nullable();

            $table->timestamps();


            /*
    |--------------------------------------------------------------------------
    | Foreign Key Relationships
    |--------------------------------------------------------------------------
    */

            // Tournament Registration
            $table->foreign('tournament_registration_id', 'trp_registration_fk')
                ->references('id')
                ->on('tournament_registrations')
                ->cascadeOnDelete();

            // Registered Player
            $table->foreign('user_id', 'trp_user_fk')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            // Team (Nullable for Solo)
            $table->foreign('team_id', 'trp_team_fk')
                ->references('id')
                ->on('teams')
                ->nullOnDelete();


            /*
    |--------------------------------------------------------------------------
    | Unique Constraints & Indexes
    |--------------------------------------------------------------------------
    */

            // One player can appear only once in a registration
            $table->unique(
                ['tournament_registration_id', 'user_id'],
                'registration_player_unique'
            );

            $table->index('user_id', 'trp_user_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_registration_players');
    }
};
