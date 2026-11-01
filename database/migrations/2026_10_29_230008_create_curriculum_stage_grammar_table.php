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
        Schema::create('curriculum_stage_grammar', function (Blueprint $table) {
            $table->foreignUuid('curriculum_stage_id')->constrained('curriculum_stages')->cascadeOnDelete();
            $table->string('grammar_node_id', 64);
            $table->foreign('grammar_node_id')->references('id')->on('grammar_nodes')->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['curriculum_stage_id', 'grammar_node_id'], 'stage_grammar_pk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curriculum_stage_grammar');
    }
};
