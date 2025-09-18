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
        Schema::create('identitas_rt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('identitas_rw_id')->constrained('identitas_rw')->onDelete('cascade');
            $table->foreignId('dusun_id')->constrained('dusun')->onDelete('cascade'); // Tambahkan hubungan dengan Dusun
            $table->string('nomor_rt');
            $table->string('nama_ketua_rt');
            $table->date('tanggal_lahir_ketua_rt')->nullable();
            $table->string('pendidikan_ketua_rt')->nullable();
            $table->string('pekerjaan_ketua_rt')->nullable();
            $table->string('nomor_telepon_ketua_rt');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas_rts');
    }
};
