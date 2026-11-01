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
        Schema::create('curriculum_vocabularies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('curriculum_id')->constrained('curricula')->cascadeOnDelete();
            $table->foreignUuid('curriculum_stage_id')->nullable()->constrained('curriculum_stages')->nullOnDelete();
            $table->string('lemma', 64);
            $table->string('article', 8)->nullable();
            $table->string('plural', 32)->nullable();
            $table->string('cefr_level', 8);
            $table->string('provenance', 128);
            $table->timestamps();

            $table->index(['curriculum_id', 'curriculum_stage_id', 'lemma'], 'vocab_stage_lemma_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_vocabularies');
    }
};
