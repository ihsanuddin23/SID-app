<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('chatbot_letters', function (Blueprint $table) {
            $table->string('pdf_path')->nullable()->after('form_data');
        });
    }

    /**
     * Reverse migrasi.
     */
    public function down(): void
    {
        Schema::table('chatbot_letters', function (Blueprint $table) {
            $table->dropColumn('pdf_path');
        });
    }
};