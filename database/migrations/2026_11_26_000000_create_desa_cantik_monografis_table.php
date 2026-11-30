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
        Schema::create('desa_cantik_monografis', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // e.g. lapolu, kamisi, koroha, etc.
            $table->string('nama_desa');
            $table->string('kecamatan');
            $table->string('status_wilayah')->default('Desa');
            $table->json('data'); // full JSON monograph payload
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desa_cantik_monografis');
    }
};

