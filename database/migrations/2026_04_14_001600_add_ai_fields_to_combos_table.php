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
        Schema::table('combos', function (Blueprint $table) {
            $table->decimal('ai_quality_score', 4, 1)->nullable()->after('rating_avg');
            $table->text('ai_quality_summary')->nullable()->after('ai_quality_score');
            $table->json('ai_meta')->nullable()->after('ai_quality_summary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('combos', function (Blueprint $table) {
            $table->dropColumn(['ai_quality_score', 'ai_quality_summary', 'ai_meta']);
        });
    }
};
