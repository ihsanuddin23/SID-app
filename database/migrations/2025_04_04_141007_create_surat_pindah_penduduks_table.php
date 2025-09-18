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
        Schema::create('surat_pindah_penduduk', function (Blueprint $table) {
            $table->id();  // Kolom ID untuk primary key
            $table->string('nama');  // Kolom Nama
            $table->string('tempat_lahir');  // Kolom Tempat Lahir
            $table->date('tanggal_lahir');  // Kolom Tanggal Lahir
            $table->text('alamat_sekarang');  // Kolom Alamat Sekarang
            $table->string('pendidikan');  // Kolom Pendidikan
            $table->string('kewarganegaraan');  // Kolom Kewarganegaraan
            $table->string('agama');  // Kolom Agama
            $table->string('nomor_surat');  // Kolom Nomor Surat
            $table->text('keterangan')->nullable();  // Kolom Keterangan, nullable jika tidak diisi
            $table->unsignedBigInteger('nama_pemerintah');  // Kolom nama_pemerintah, merujuk ke ID pemerintahan
            $table->unsignedBigInteger('dusun_id');  // Kolom untuk menyimpan ID Dusun
            $table->unsignedBigInteger('identitas_rt_id');  // Kolom untuk menyimpan ID RT
            $table->unsignedBigInteger('identitas_rw_id');  // Kolom untuk menyimpan ID RW
            $table->unsignedBigInteger('warga_id');
            $table->string('jabatan');  // Kolom Jabatan
            $table->string('jenis_surat');
            $table->string('telepon_pemohon')->nullable();
            $table->string('alasan_pindah')->nullable();
            $table->string('klasifikasi_pindah')->nullable();
            $table->string('alamat_tujuan')->nullable();
            $table->string('rt_tujuan')->nullable();
            $table->string('rw_tujuan')->nullable();
            $table->string('dusun_tujuan')->nullable();
            $table->string('desa_tujuan')->nullable();
            $table->string('kecamatan_tujuan')->nullable();
            $table->string('kabupaten_tujuan')->nullable();
            $table->string('provinsi_tujuan')->nullable();
            $table->string('kode_pos_tujuan')->nullable();
            $table->string('telepon_tujuan')->nullable();
            $table->string('jenis_kepindahan')->nullable();
            $table->string('status_kk_tidak_pindah')->nullable();
            $table->string('status_kk_pindah')->nullable();
            $table->json('pengikut')->nullable();
            $table->date('tanggal_pindah')->nullable();
            $table->timestamps();  // Kolom created_at dan updated_at

            // Menambahkan foreign key constraints
            $table->foreign('warga_id')->references('id')->on('warga')->onDelete('cascade');
            $table->foreign('nama_pemerintah')->references('id')->on('pemerintah')->onDelete('cascade');
            $table->foreign('dusun_id')->references('id')->on('dusun')->onDelete('cascade');
            $table->foreign('identitas_rt_id')->references('id')->on('identitas_rt')->onDelete('cascade');
            $table->foreign('identitas_rw_id')->references('id')->on('identitas_rw')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_pindah_penduduk');
    }
};