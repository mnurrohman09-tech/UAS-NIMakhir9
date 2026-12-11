<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\KamarHotel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Hotel',
                'password' => Hash::make('admin123'),
            ]
        );

        $sampleRooms = [
            [
                'id_kamar' => 'KMR-101',
                'gambar' => null,
                'tipe_kamar' => 'Standard Room',
                'harga_per_malam' => 450000,
                'fasilitas' => 'Wi-Fi Gratis, AC, TV LED 32", Air Panas, Sarapan 2 Orang',
                'status' => 'Tersedia',
                'kapasitas_orang' => 2,
            ],
            [
                'id_kamar' => 'KMR-202',
                'gambar' => null,
                'tipe_kamar' => 'Deluxe King Room',
                'harga_per_malam' => 750000,
                'fasilitas' => 'Wi-Fi Cepat, AC, Smart TV 43", Balkon, Coffee Maker, Sarapan 2 Orang',
                'status' => 'Terisi',
                'kapasitas_orang' => 2,
            ],
            [
                'id_kamar' => 'KMR-305',
                'gambar' => null,
                'tipe_kamar' => 'Family Suite',
                'harga_per_malam' => 1250000,
                'fasilitas' => '2 Kamar Tidur, Ruang Tamu, Kulkas Mini, AC, Bathub, Sarapan 4 Orang',
                'status' => 'Tersedia',
                'kapasitas_orang' => 4,
            ],
        ];

        foreach ($sampleRooms as $room) {
            KamarHotel::updateOrCreate(['id_kamar' => $room['id_kamar']], $room);
        }

        $articles = [
            [
                'judul' => 'Tips Memilih Kamar Hotel yang Nyaman untuk Liburan Keluarga',
                'kategori' => 'Tips Menginap',
                'ringkasan' => 'Perhatikan kapasitas orang, tata letak ruangan, dan fasilitas sarapan sebelum memesan kamar untuk keluarga.',
                'konten' => "Menginap bersama keluarga membutuhkan perhatian lebih pada kapasitas kamar, sirkulasi udara, dan kelengkapan fasilitas.\n\nPastikan memilih tipe kamar seperti Family Suite bila membawa anak-anak agar ruang gerak lebih lega. Selain itu, cek jadwal sarapan dan ketersediaan air panas sejak awal.",
                'tanggal_terbit' => now()->toDateString(),
            ],
            [
                'judul' => 'Panduan Check-In dan Check-Out Praktis di Grand Nusa Hotel',
                'kategori' => 'Informasi Hotel',
                'ringkasan' => 'Informasi alur pemesanan kamar, dokumen identitas tamu, serta waktu check-in dan check-out.',
                'konten' => "Tamu dapat melakukan pemesanan kamar melalui menu Pesan Kamar dan mencatat kode booking yang diberikan.\n\nSaat tiba di resepsionis, siapkan identitas resmi yang berlaku serta konfirmasi kode booking untuk mempercepat proses check-in.",
                'tanggal_terbit' => now()->toDateString(),
            ],
        ];

        foreach ($articles as $art) {
            $slug = Str::slug($art['judul']);
            Artikel::updateOrCreate(
                ['slug' => $slug],
                array_merge($art, ['slug' => $slug])
            );
        }
    }
}