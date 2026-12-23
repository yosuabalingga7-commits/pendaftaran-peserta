<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kabupaten_id')
                  ->constrained('kabupatens')
                  ->cascadeOnDelete();
            $table->string('kode', 10)->unique(); // Tambahan: Kode Program (Unik)
            $table->string('nama', 150);
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('kuota')->default(0);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['kabupaten_id', 'is_active', 'tanggal_mulai', 'tanggal_selesai'], 'programs_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};