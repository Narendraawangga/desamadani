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
        Schema::create('descan_mikrolearning_progress', function (Blueprint $table) {
            $table->id();
            $table->string('desa_key', 40)->unique();
            $table->unsignedInteger('pretest_score')->nullable();
            $table->unsignedInteger('pretest_correct')->nullable();
            $table->unsignedInteger('pretest_total')->nullable();
            $table->boolean('pretest_passed')->default(false);
            $table->json('pretest_answers')->nullable();
            $table->json('pretest_review')->nullable();
            $table->timestamp('pretest_completed_at')->nullable();
            $table->boolean('unlocked_video')->default(false);
            $table->json('watched_videos')->nullable();
            $table->timestamp('video_completed_at')->nullable();
            $table->boolean('unlocked_materi')->default(false);
            $table->json('completed_materials')->nullable();
            $table->timestamp('materi_completed_at')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descan_mikrolearning_progress');
    }
};
