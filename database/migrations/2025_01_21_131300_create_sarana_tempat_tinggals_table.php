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
        Schema::create('sarana_tempat_tinggal', function (Blueprint $table) {
            $table->id();
            $table->string('sarana_tempat_tinggal', 255); // Kolom jenis sarana tempat tinggal
            $table->string('kondisi', 255); // Kolom kondisi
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
        Schema::dropIfExists('sarana_tempat_tinggals');
    }
};