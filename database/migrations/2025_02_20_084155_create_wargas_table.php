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
        Schema::create('warga', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik', 16)->nullable()->default('0')->unique();
            $table->string('status_ktp_elektronik');
            $table->string('status_rekam');
            $table->string('nomor_kk', 16)->nullable()->default('0');
            $table->string('hubungan_keluarga');
            $table->string('original_hubungan')->nullable();
            $table->string('jenis_kelamin');
            $table->string('agama');
            $table->string('kependudukan');
            $table->string('status_dasar')->default('HIDUP');
            $table->date('tanggal_peristiwa')->nullable();
            $table->string('catatan')->nullable();
            // data kelahiran
            $table->string('no_akta')->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->time('waktu_lahir')->nullable();
            $table->string('tempat_dilahirkan')->nullable();
            $table->string('jenis_kelahiran')->nullable();
            $table->string('anak_ke')->nullable();
            $table->string('penolong_kelahiran')->nullable();
            $table->integer('berat_lahir')->nullable();
            $table->integer('panjang_lahir')->nullable();
            //Pendidikan dan pekerjaan
            $table->string('pendidikan');
            $table->string('pendidikan_ditempuh')->nullable();
            $table->string('pekerjaan')->nullable();
            // Kewarganegaraan
            $table->string('kewarganegaraan');
            $table->string('no_paspor')->nullable();
            $table->date('tanggal_paspor')->nullable();
            $table->string('no_kitap_kitas')->nullable();
            //Data Orang Tua
            $table->string('nik_ayah')->nullable();
            $table->string('nama_ayah_kandung')->nullable();
            $table->string('nik_ibu')->nullable();
            $table->string('nama_ibu_kandung')->nullable();
            //alamat
            $table->string('no_telepon')->nullable();
            $table->string('alamat_sebelumnya')->nullable();
            $table->string('alamat_sekarang')->nullable();
            //perkawinan
            $table->string('status');
            $table->string('no_akta_perkawinan')->nullable();
            $table->date('tanggal_perkawinan')->nullable();
            $table->string('akta_perceraian')->nullable();
            $table->date('tanggal_perceraian')->nullable();
            //kesehatan
            $table->string('gol_darah');
            $table->string('riwayat_cacat');
            $table->string('riwayat_penyakit');
            $table->string('akseptor_kb');
            //bantuan
            $table->string('jenis_bansos')->nullable();

            $table->timestamp('tanggal_terdaftar')->default(DB::raw('CURRENT_TIMESTAMP'));

            $table->foreignId('dusun_id')->nullable()->constrained('dusun')->onDelete('cascade'); // Hubungan ke Dusun
            $table->foreignId('identitas_rw_id')->nullable()->constrained('identitas_rw')->onDelete('cascade'); // Hubungkan ke RW
            $table->foreignId('identitas_rt_id')->nullable()->constrained('identitas_rt')->onDelete('cascade'); // Hubungkan ke RT
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wargas');
    }
};