<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan_kamars', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique();
            $table->foreignId('kamar_hotel_id')->constrained('kamar_hotels')->cascadeOnDelete();
            $table->string('nama_tamu', 120);
            $table->string('no_hp', 30);
            $table->string('email', 120)->nullable();
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->unsignedInteger('jumlah_tamu');
            $table->unsignedBigInteger('total_harga');
            $table->enum('status_pesanan', ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan_kamars');
    }
};