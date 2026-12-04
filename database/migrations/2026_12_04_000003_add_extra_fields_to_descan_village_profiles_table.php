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
        if (!Schema::hasColumn('descan_village_profiles', 'extra_fields')) {
            Schema::table('descan_village_profiles', function (Blueprint $table) {
                $table->json('extra_fields')->nullable()->after('video_url');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('descan_village_profiles', 'extra_fields')) {
            Schema::table('descan_village_profiles', function (Blueprint $table) {
                $table->dropColumn('extra_fields');
            });
        }
    }
};
