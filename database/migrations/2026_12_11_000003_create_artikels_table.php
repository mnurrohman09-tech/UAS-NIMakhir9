<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikels', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 180);
            $table->string('slug', 200)->unique();
            $table->string('kategori', 80)->default('Tips & Panduan');
            $table->string('gambar')->nullable();
            $table->text('ringkasan');
            $table->longText('konten');
            $table->date('tanggal_terbit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};