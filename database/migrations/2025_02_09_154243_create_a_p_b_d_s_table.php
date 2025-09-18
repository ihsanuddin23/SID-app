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
        Schema::create('apbd', function (Blueprint $table) {
            $table->id();
            $table->string('tahun');
            $table->enum('realisasi_status', ['ya', 'tidak'])->default('tidak'); // Status realisasi (Ya/Tidak)
            $table->string('gambar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('a_p_b_d_s');
    }
};