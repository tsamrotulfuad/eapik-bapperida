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
        Schema::create('inovasi_daerahs', function (Blueprint $table) {
            $table->id();
            $table->string('judul_inovasi');
            $table->string('slug')->unique();
            $table->string('nama_perangkat_daerah'); // OPD / Perangkat Daerah pengusul
            $table->string('nama_inovator')->nullable();
            
            // Klasifikasi & Indikator Utama Inovasi Daerah
            $table->enum('tahapan_inovasi', ['inisiatif', 'uji_coba', 'penerapan'])->default('penerapan');
            $table->enum('inisiator_inovasi', ['kepala_daerah', 'anggota_dprd', 'perangkat_daerah', 'asn', 'masyarakat'])->default('perangkat_daerah');
            $table->enum('jenis_inovasi', ['digital', 'non_digital'])->default('digital');
            $table->string('bentuk_inovasi'); // Misal: Inovasi Tata Kelola Pemerintahan Daerah, Pelayanan Publik, dll.
            $table->string('urusan_pemerintahan')->nullable(); // Misal: Kesehatan, Pendidikan, Perencanaan, dll.
            
            // Waktu Pelaksanaan
            $table->date('waktu_uji_coba')->nullable();
            $table->date('waktu_penerapan')->nullable();
            $table->year('tahun_inovasi')->index();

            // Substansi / Narasi Publikasi
            $table->text('rancang_bangun');
            $table->text('tujuan_inovasi')->nullable();
            $table->text('manfaat_inovasi')->nullable();
            $table->text('hasil_inovasi')->nullable();

            // Media & Dokumen Pendukung
            $table->string('gambar_cover')->nullable();
            $table->string('dokumen_pedoman')->nullable(); // Path PDF profil/pedoman teknis
            $table->string('link_video')->nullable(); // URL YouTube / dokumentasi video
            $table->string('link_aplikasi')->nullable(); // URL layanan jika inovasi digital

            // Status Publikasi & Statistik
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedBigInteger('views_count')->default(0);
            
            // Relasi Opsional ke User / Bidang
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Jika menggunakan relasi tabel bidangs, aktifkan baris di bawah ini:
            // $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inovasi_daerahs');
    }
};
