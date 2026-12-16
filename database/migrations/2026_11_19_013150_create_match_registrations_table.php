<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tournament_match_id')
                ->constrained('tournament_matches')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('status')->default('registered');

            $table->timestamp('registered_at')->nullable();

            $table->timestamps();

            $table->unique([
                'tournament_match_id',
                'user_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_registrations');
    }
};
