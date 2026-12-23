<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_registrasi', 30)->unique();
            $table->foreignId('program_id')
                  ->constrained('programs')
                  ->restrictOnDelete();
                  
            // Data Diri
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16);
            $table->string('email', 100);
            $table->string('no_hp', 20);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('pendidikan_terakhir', 50); // Tambahan Baru

            // Berkas (File Path)
            $table->string('pas_foto_path');
            $table->string('ktp_path'); // Tambahan Baru
            $table->string('cv_path'); // Tambahan Baru
            $table->string('ijazah_path'); // Tambahan Baru
            $table->string('portofolio_path')->nullable(); // Tambahan Baru (Opsional)
            
            // Status Verifikasi
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()
                  ->constrained('users')->nullOnDelete();
                  
            $table->timestamps();
            
            // Indexing
            $table->unique(['program_id', 'nik'], 'registrations_program_nik_unique');
            $table->index(['status', 'created_at']);
            $table->index('nama_lengkap');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};