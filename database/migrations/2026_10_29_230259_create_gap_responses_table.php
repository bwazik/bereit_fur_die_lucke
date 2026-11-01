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
        Schema::create('gap_responses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('learner_attempt_id')->constrained('learner_attempts')->cascadeOnDelete();
            $table->foreignUuid('gap_id')->constrained('gaps')->cascadeOnDelete();
            $table->string('user_input', 64)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->string('observed_error_type', 64)->nullable();
            $table->timestamps();

            $table->index(['learner_attempt_id', 'is_correct']);
            $table->index('gap_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gap_responses');
    }
};
