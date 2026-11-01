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
        Schema::create('learner_attempts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('passage_version_id')->constrained('passage_versions')->restrictOnDelete();
            $table->string('mode', 32)->default('practice');
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('max_score')->default(20);
            $table->decimal('percentage', 5, 2)->default(0.00);
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['user_id', 'is_passed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learner_attempts');
    }
};
