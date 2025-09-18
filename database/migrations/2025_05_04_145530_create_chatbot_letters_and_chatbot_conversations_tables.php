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
        // Create chatbot_letters table
        Schema::create('chatbot_letters', function (Blueprint $table) {
            $table->id();
            $table->string('queue_number')->unique();
            $table->string('letter_type');  // surat_pindah, surat_miskin, surat_pengantar
            $table->string('nik');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->json('form_data'); // Menyimpan semua data formulir dalam format JSON
            $table->string('status')->default('pending'); // pending, processing, completed
            $table->dateTime('processed_at')->nullable();
            $table->timestamps();
        });

        // Create chatbot_conversations table
        Schema::create('chatbot_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->text('user_message');
            $table->text('bot_response');
            $table->string('intent')->nullable();
            $table->float('confidence')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the tables if rolled back
        Schema::dropIfExists('chatbot_conversations');
        Schema::dropIfExists('chatbot_letters');
    }
};