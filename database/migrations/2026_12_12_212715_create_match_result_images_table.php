<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_result_images', function (Blueprint $table) {

            $table->id();

            // Related result
            $table->foreignId('match_result_id')
                ->constrained('match_results')
                ->cascadeOnDelete();

            // Uploaded image path
            $table->string('image_path')->nullable();

            $table->timestamps();

            $table->index('match_result_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_result_images');
    }
};
