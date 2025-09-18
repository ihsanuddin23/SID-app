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
        Schema::create('maps', function (Blueprint $table) {
            $table->id();
            $table->text('lat_long')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
            $table->foreignId('dusun_id')->constrained('dusun')->onDelete('cascade'); // Hubungan ke Dusun
            $table->foreignId('identitas_rw_id')->constrained('identitas_rw')->onDelete('cascade'); // Hubungkan ke RW
            $table->foreignId('identitas_rt_id')->constrained('identitas_rt')->onDelete('cascade'); // Hubungkan ke RT
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maps');
    }
};