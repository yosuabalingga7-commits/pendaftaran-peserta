<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kabupatens', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kabupatens');
    }
};