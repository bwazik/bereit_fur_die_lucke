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
        Schema::create('passage_versions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('passage_id')->constrained('passages')->cascadeOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->string('tier', 32)->default('tier_1');
            $table->string('title', 128)->nullable();
            $table->text('raw_text');
            $table->text('solved_text');
            $table->text('intact_sentence');
            $table->unsignedInteger('total_words')->default(0);
            $table->unsignedInteger('total_gaps')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['passage_id', 'version_number']);
            $table->index(['is_published', 'tier']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passage_versions');
    }
};
