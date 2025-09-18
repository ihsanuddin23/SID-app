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
        Schema::create('sarana_prasarana', function (Blueprint $table) {
            $table->id(); // Kolom id dengan auto increment
            $table->string('sarana_prasarana', 255); // Kolom jenis sarana prasarana
            $table->string('kondisi', 255)->nullable(); // Kolom kondisi
            $table->integer('jumlah'); // Kolom jumlah volume
            $table->string('keterangan', 255)->nullable(); // Kolom keterangan
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sarana_transportasis');
    }
};