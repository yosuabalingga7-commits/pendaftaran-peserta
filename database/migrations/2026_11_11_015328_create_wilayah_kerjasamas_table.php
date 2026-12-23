<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kabupaten')->unique();
            $table->enum('status', ['belum', 'proses', 'sudah'])->default('belum');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah_kerjasamas');
    }
};