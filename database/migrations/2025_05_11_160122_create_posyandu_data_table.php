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
        Schema::create('posyandu_data', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor');
            $table->string('bulan'); // Menyimpan bulan
            $table->integer('jumlah_bayi_0_12_bulan'); // Jumlah bayi 0-12 bulan
            $table->integer('jumlah_balita_1_5_tahun'); // Jumlah balita 1-5 tahun
            $table->integer('jumlah_wus'); // Jumlah WUS
            $table->integer('jumlah_pus'); // Jumlah PUS
            $table->integer('jumlah_hamil'); // Jumlah ibu hamil
            $table->integer('jumlah_menyusui'); // Jumlah ibu menyusui
            $table->integer('jumlah_bayi_lahir'); // Jumlah bayi lahir
            $table->integer('jumlah_bayi_meninggal'); // Jumlah bayi meninggal
            $table->integer('jumlah_kematian_ibu_hamil'); // Jumlah kematian
            $table->integer('jumlah_ibu_melahirkan'); // Jumlah ibu melahirkan meninggal
            $table->integer('jumlah_nifas'); // Jumlah ibu nifas meninggal
            $table->integer('jumlah_petugas_kader_pkk'); // Jumlah kader PKK
            $table->integer('jumlah_petugas_plkb'); // Jumlah petugas PLKB
            $table->integer('jumlah_petugas_medis_paramedis'); // Jumlah petugas medis
            $table->string('keterangan'); // Keterangan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posyandu_data');
    }
};