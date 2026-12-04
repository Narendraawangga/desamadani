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
        Schema::create('descan_galeri_items', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 60)->unique();
            $table->string('cat', 30)->index();
            $table->string('desa', 120);
            $table->string('desa_key', 40)->nullable()->index();
            $table->string('title', 160);
            $table->text('desc');
            $table->string('img', 500);
            $table->string('badge', 80);
            $table->integer('sort_order')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('descan_galeri_items');
    }
};
