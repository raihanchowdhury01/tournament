
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_results', function (Blueprint $table) {

            $table->id();
            // Unique public result ID
            $table->string('account_id', 6)->unique();
            // Tournament information
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->string('tournament_account_id', 6);
            $table->string('tournament_title');

            // Registration
            $table->foreignId('tournament_registration_id')->constrained('tournament_registrations')->cascadeOnDelete();

            // Team information (nullable for solo)
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();

            $table->string('team_account_id', 10)->nullable();
            $table->string('team_name')->nullable();

            // Result information
            $table->unsignedInteger('placement')->nullable();

            $table->unsignedInteger('placement_points')->default(0);

            $table->unsignedInteger('total_kills')->default(0);

            $table->unsignedInteger('kill_points')->default(0);

            $table->unsignedInteger('total_points')->default(0);

            // Result status
            $table->string('status', 20)->default('pending');

            // Submitted by
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();

            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->string('winner')->default('none');

            $table->timestamps();

            // One result per registration in this tournament
            $table->unique(
                ['tournament_id', 'tournament_registration_id'],
                'tournament_registration_result_unique'
            );

            $table->index(['tournament_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_results');
    }
};
