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

        Schema::create('match_result_fields', function (Blueprint $table) {

            $table->id();

            $table->foreignId('match_result_id')
                ->constrained('match_results')
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('field_name');
            $table->enum('field_type', [
                'integer',
                'decimal',
                'string',
                'text',
                'boolean'
            ]);

            $table->text('field_value')->nullable();

            $table->timestamps();

            $table->unique(
                ['match_result_id', 'field_name'],
                'match_result_field_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_result_fields');
    }
};
