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
        Schema::create('passage_audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('passage_version_id')->constrained('passage_versions')->cascadeOnDelete();
            $table->string('provider', 32)->default('gemini');
            $table->string('model_identifier', 64);
            $table->string('prompt_hash', 64)->nullable();
            $table->json('llm_critique')->nullable();
            $table->json('validation_results')->nullable();
            $table->string('publication_decision', 32);
            $table->text('reviewer_notes')->nullable();
            $table->timestamps();

            $table->index(['passage_version_id', 'publication_decision']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passage_audit_logs');
    }
};
