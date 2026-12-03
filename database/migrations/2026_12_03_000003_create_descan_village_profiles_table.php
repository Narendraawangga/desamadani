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
        Schema::create('descan_village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('desa_key', 40)->unique();
            $table->string('title', 160);
            $table->string('kecamatan', 100)->default('Kodeoha');
            $table->string('hero_image', 255)->nullable();
            $table->text('intro')->nullable();
            $table->boolean('has_tourism')->default(true);
            $table->json('featured_places')->nullable();
            $table->json('keunggulan')->nullable();
            $table->unsignedInteger('penduduk')->default(0);
            $table->unsignedInteger('kk')->default(0);
            $table->string('luas', 40)->nullable();
            $table->unsignedSmallInteger('dusun')->default(3);
            $table->unsignedSmallInteger('rt')->default(8);
            $table->string('topografi', 160)->nullable();
            $table->string('komoditas', 200)->nullable();
            $table->unsignedInteger('ikm')->default(0);
            $table->unsignedSmallInteger('bumdes')->default(1);
            $table->json('usia_chart')->nullable();
            $table->string('video_title', 200)->nullable();
            $table->string('video_url', 255)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descan_village_profiles');
    }
};
