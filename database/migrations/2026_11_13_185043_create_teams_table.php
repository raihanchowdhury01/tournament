<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('account_id', 6)->unique();
            $table->string('created_by');
            // Team Information
            $table->string('name', 100);
            $table->string('slug')->unique();

            // Game Information
            $table->string('game', 50)->default('Free Fire');

            // Team Type: duo or squad
            $table->string('mode', 20);

            // Team Logo
            $table->string('logo')->nullable();

            // Team Captain
            $table->foreignId('captain_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Maximum Team Members
            $table->unsignedTinyInteger('member_limit');

            // Team Status
            $table->string('status', 20)->default('active');

            $table->timestamps();

            // Same captain cannot create two Duo
            // or two Squad teams
            $table->unique(
                ['captain_id', 'mode'],
                'unique_captain_team_mode'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
