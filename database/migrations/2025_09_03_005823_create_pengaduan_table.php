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
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Nama ASN
            $table->string('jabatan'); // Jabatan ASN
            $table->string('no_hp'); // Nomor HP ASN
            $table->string('nip')->unique(); // NIP ASN
            $table->text('deskripsi_masalah'); // Deskripsi masalah
            $table->string('file_path')->nullable(); // Upload PDF/berkas/surat
            $table->string('nomor_pengaduan')->unique(); // Nomor pengaduan unik sistem
            $table->string('nomor_pengaduan_kepolisian')->nullable(); // Nomor pengaduan kepolisian (opsional)
            $table->enum('status', ['terkirim', 'proses', 'tidak valid', 'selesai'])->default('terkirim'); // Status pengaduan
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
