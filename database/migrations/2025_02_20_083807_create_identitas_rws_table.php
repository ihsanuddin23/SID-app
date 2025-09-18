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
        Schema::create('identitas_rw', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_rw');
            $table->unsignedBigInteger('dusun_id'); // Foreign key untuk menghubungkan dengan tabel dusun
            $table->string('nama_ketua_rw');
            $table->string('nomor_telepon_ketua_rw');
            $table->timestamps();

            // Menetapkan foreign key
            $table->foreign('dusun_id')->references('id')->on('dusun')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('identitas_rws');
    }
};