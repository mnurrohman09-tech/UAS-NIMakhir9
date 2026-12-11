<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar_hotels', function (Blueprint $table) {
            $table->id();
            $table->string('id_kamar', 30)->unique();
            $table->string('gambar')->nullable();
            $table->string('tipe_kamar', 100);
            $table->unsignedBigInteger('harga_per_malam');
            $table->text('fasilitas');
            $table->enum('status', ['Tersedia', 'Terisi', 'Perbaikan'])->default('Tersedia');
            $table->unsignedInteger('kapasitas_orang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_hotels');
    }
};