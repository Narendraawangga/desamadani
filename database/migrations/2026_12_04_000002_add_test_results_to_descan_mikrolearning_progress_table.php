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
        Schema::table('descan_mikrolearning_progress', function (Blueprint $table) {
            $table->json('test_results')->nullable()->after('materi_completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('descan_mikrolearning_progress', function (Blueprint $table) {
            $table->dropColumn('test_results');
        });
    }
};
