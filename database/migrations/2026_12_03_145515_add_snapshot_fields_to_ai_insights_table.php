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
        Schema::table('ai_insights', function (Blueprint $table) {
            $table->json('analytics_snapshot')->nullable()->after('recommended_actions');
            $table->string('analytics_hash', 64)->nullable()->unique()->after('analytics_snapshot');
            $table->timestamp('results_updated_at')->nullable()->after('analytics_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_insights', function (Blueprint $table) {
            $table->dropColumn('analytics_snapshot');
            $table->dropColumn('analytics_hash');
            $table->dropColumn('results_updated_at');
        });
    }
};
