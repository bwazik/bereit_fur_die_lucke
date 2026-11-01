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
        Schema::create('passages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('curriculum_id')->constrained('curricula')->cascadeOnDelete();
            $table->foreignUuid('curriculum_stage_id')->constrained('curriculum_stages')->cascadeOnDelete();
            $table->string('passage_type', 32)->default('practice');
            $table->unsignedInteger('current_version')->default(1);
            $table->string('lifecycle_status', 32)->default('draft');
            $table->timestamps();

            $table->index(['curriculum_id', 'curriculum_stage_id', 'lifecycle_status'], 'passages_stage_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passages');
    }
};
