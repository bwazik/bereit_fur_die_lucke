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
        Schema::create('learner_grammar_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('grammar_node_id', 64);
            $table->foreign('grammar_node_id')->references('id')->on('grammar_nodes')->cascadeOnDelete();
            $table->unsignedInteger('total_attempts')->default(0);
            $table->unsignedInteger('total_errors')->default(0);
            $table->decimal('error_rate', 5, 2)->default(0.00);
            $table->decimal('confidence_score', 3, 2)->default(0.00);
            $table->string('status', 32)->default('insufficient_evidence');
            $table->timestamp('last_tested_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'grammar_node_id']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learner_grammar_profiles');
    }
};
