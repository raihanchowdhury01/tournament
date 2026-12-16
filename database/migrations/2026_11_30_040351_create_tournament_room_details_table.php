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
        Schema::create('tournament_room_details', function (Blueprint $table) {
            $table->id();
            $table->string('account_id', 6)->unique();
            $table->foreignId('tournament_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('room_id', 100)->nullable();

            // Encrypted password will be stored in this column
            $table->text('room_password')->nullable();

            $table->text('organizer_message')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tournament_room_details');
    }
};
