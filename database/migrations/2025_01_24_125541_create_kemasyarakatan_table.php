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
        Schema::create('kemasyarakatan', function (Blueprint $table) {
            $table->id();
            $table->string('kemasyarakatan', 255); // Kolom jenis fasilitas umum
            $table->integer('jumlah'); // Kolom jumlah volume
            $table->string('keterangan', 255)->nullable(); // Kolom keterangan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kemasyarakatan');
    }
};
