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
        Schema::create('users', function (Blueprint $table) {

            $table->id();
            $table->string('account_id', 6)->unique();
            // Basic Information
            $table->string('name', 100);
            $table->string('in_game_name')->nullable();
            // Free Fire Player UID
            $table->string('player_uid', 20)->nullable()->unique();
            // User Role: admin, player, organizer
            $table->string('userType')->default('player');
            // Account Information
            $table->string('email')->unique();
            $table->string('password');
            // Contact Information
            $table->string('phone', 15)->nullable();
            // Profile Image
            $table->string('avatar')->nullable();
            // Email Verification
            $table->timestamp('email_verified_at')->nullable();
            // Remember Login
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
