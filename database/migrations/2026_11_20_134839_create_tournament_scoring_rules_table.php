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
        Schema::create('tournament_scoring_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('placement')
                ->nullable();

            $table->unsignedSmallInteger('points')
                ->default(0);

            $table->unsignedSmallInteger('points_per_kill')
                ->default(1);

            $table->timestamps();

            $table->unique(
                ['tournament_id', 'placement'],
                'tournament_scoring_rules_tournament_placement_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_scoring_rules');
    }
};
