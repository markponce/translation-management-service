<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();

            // 1. Foreign Keys (Integers are faster to join than strings)
            $table->foreignId('translation_key_id')->constrained()->cascadeOnDelete();
            $table->foreignId('locale_id')->constrained()->cascadeOnDelete();

            // 2. The Content
            $table->text('content');

            $table->timestamps();

            // PERFORMANCE OPTIMIZATIONS:

            // A. Composite Unique Index
            // Prevents duplicate translations for the same key+language.
            // Also acts as a high-speed lookup index for specific translations.
            $table->unique(['translation_key_id', 'locale_id']);

            // B. Full-Text Index
            // Required for the "Search by content" feature to be <200ms
            // Standard 'WHERE LIKE %...%' will timeout on large datasets; FullText is instant.
            $table->fullText('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
