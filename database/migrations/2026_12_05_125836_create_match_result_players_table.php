
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_result_players', function (Blueprint $table) {

            $table->id();

            $table->string('account_id', 26)->unique();

            $table->foreignId('match_result_id')
                ->constrained('match_results')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Player snapshot
            $table->string('player_account_id', 20);
            $table->string('player_name');
            $table->string('in_game_name')->nullable();
            $table->string('player_uid')->nullable();

            // Scoring
            $table->unsignedInteger('kills')->default(0);

            $table->unsignedInteger('kill_points')->default(0);

            $table->unsignedInteger('placement_points')->default(0);

            $table->unsignedInteger('total_points')->default(0);

            $table->timestamps();

            $table->unique(
                ['match_result_id', 'user_id'],
                'match_result_player_unique'
            );

            $table->index('player_account_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_result_players');
    }
};
