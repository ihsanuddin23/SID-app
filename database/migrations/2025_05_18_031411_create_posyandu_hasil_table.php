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
        Schema::create('posyandu_hasil', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor');
            // ibu hamil
            $table->string('bulan');
            $table->integer('jumlah')->nullable();
            $table->integer('periksa_diri')->default(0)->nullable();
            $table->integer('dapat_fe')->default(0)->nullable();

            // Ibu menyusui
            $table->integer('ibu_menyusui')->default(0)->nullable();

            // KB
            $table->integer('kondom')->default(0)->nullable();
            $table->integer('pil')->default(0)->nullable();
            $table->integer('suntik')->default(0)->nullable();

            // Balita Ditimbang
            $table->integer('semua_balita')->default(0)->nullable();
            $table->integer('punya_kms')->default(0)->nullable();
            $table->integer('yang_ditimbang')->default(0)->nullable();
            $table->integer('yang_naik')->default(0)->nullable();
            $table->integer('yang_bgm')->default(0)->nullable();

            // Balita lainnya
            $table->integer('vit_a')->default(0)->nullable();
            $table->integer('kms_keluar')->default(0)->nullable();
            $table->integer('fe_1')->default(0)->nullable();
            $table->integer('fe_2')->default(0)->nullable();
            $table->integer('pmt')->default(0)->nullable();

            // Imunisasi
            $table->integer('bcg')->default(0)->nullable();
            $table->integer('dpt_i')->default(0)->nullable();
            $table->integer('dpt_ii')->default(0)->nullable();
            $table->integer('dpt_iii')->default(0)->nullable();
            $table->integer('polio_i')->default(0)->nullable();
            $table->integer('polio_ii')->default(0)->nullable();
            $table->integer('polio_iii')->default(0)->nullable();
            $table->integer('polio_iv')->default(0)->nullable();
            $table->integer('campak')->default(0)->nullable();
            $table->integer('hepatitis_i')->default(0)->nullable();
            $table->integer('hepatitis_ii')->default(0)->nullable();
            $table->integer('hepatitis_iii')->default(0)->nullable();
            $table->integer('tt_i')->default(0)->nullable();
            $table->integer('tt_ii')->default(0)->nullable();

            // Diare
            $table->integer('jumlah_balita_1')->default(0)->nullable();
            $table->integer('diare_dapat_oralit')->default(0)->nullable();
            $table->integer('jumlah_balita_2')->default(0)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posyandu_hasil');
    }
};