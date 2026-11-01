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
        Schema::create('grammar_nodes', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('category', 32); // function_words, inflectional_morphology, derivational_morphology, lexical_items, spelling
            $table->string('feature', 64);
            $table->string('subrule', 128)->unique();
            $table->string('cefr_level', 8); // A1, A2, B1, B2, C1
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grammar_nodes');
    }
};
