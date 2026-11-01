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
        Schema::create('gaps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('passage_version_id')->constrained('passage_versions')->cascadeOnDelete();
            $table->unsignedInteger('position');
            $table->string('stub', 32);
            $table->string('solution', 32);
            $table->string('full_word', 64);
            $table->string('grammar_node_id', 64)->nullable();
            $table->foreign('grammar_node_id')->references('id')->on('grammar_nodes')->nullOnDelete();
            $table->json('context_metadata')->nullable();
            $table->timestamps();

            $table->unique(['passage_version_id', 'position']);
            $table->index('grammar_node_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaps');
    }
};
