<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Film;
use App\Models\Studio;
use App\Models\Jadwal;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\DetailTiket;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Demo (tanpa Faker agar aman saat composer install --no-dev)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Bioskop',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Film
        $film1 = Film::create([
            'judul' => 'Avengers: Endgame',
            'durasi' => 181,
            'genre' => 'Action',
            'rating' => 8.5,
        ]);

        $film2 = Film::create([
            'judul' => 'Frozen II',
            'durasi' => 103,
            'genre' => 'Animation',
            'rating' => 7.8,
        ]);

        $film3 = Film::create([
            'judul' => 'Joker',
            'durasi' => 122,
            'genre' => 'Drama',
            'rating' => 8.7,
        ]);

        // 3. Studio
        $studio1 = Studio::create([
            'nama_studio' => 'Studio A (Reguler)',
            'kapasitas' => 100,
        ]);

        $studio2 = Studio::create([
            'nama_studio' => 'Studio B (Premiere)',
            'kapasitas' => 80,
        ]);

        // 4. Jadwal
        $jadwal1 = Jadwal::create([
            'id_film' => $film1->id_film,
            'id_studio' => $studio1->id_studio,
            'waktu_pemutaran' => '2026-12-20 19:00:00',
        ]);

        $jadwal2 = Jadwal::create([
            'id_film' => $film2->id_film,
            'id_studio' => $studio2->id_studio,
            'waktu_pemutaran' => '2026-12-21 16:00:00',
        ]);

        Jadwal::create([
            'id_film' => $film3->id_film,
            'id_studio' => $studio1->id_studio,
            'waktu_pemutaran' => '2026-12-22 20:30:00',
        ]);

        // 5. Pelanggan
        $pelanggan1 = Pelanggan::create([
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'nomor_telepon' => '081234567890',
        ]);

        $pelanggan2 = Pelanggan::create([
            'nama' => 'Jane Smith',
            'email' => 'jane@example.com',
            'nomor_telepon' => '089876543210',
        ]);

        // 6. Pemesanan
        $pemesanan1 = Pemesanan::create([
            'id_pelanggan' => $pelanggan1->id_pelanggan,
            'id_jadwal' => $jadwal1->id_jadwal,
            'jumlah_tiket' => 2,
        ]);

        $pemesanan2 = Pemesanan::create([
            'id_pelanggan' => $pelanggan2->id_pelanggan,
            'id_jadwal' => $jadwal2->id_jadwal,
            'jumlah_tiket' => 3,
        ]);

        // 7. Pembayaran
        Pembayaran::create([
            'id_pemesanan' => $pemesanan1->id_pemesanan,
            'total_harga' => 100000,
            'metode_pembayaran' => 'Cash',
            'tanggal_pembayaran' => '2026-12-14',
        ]);

        Pembayaran::create([
            'id_pemesanan' => $pemesanan2->id_pemesanan,
            'total_harga' => 150000,
            'metode_pembayaran' => 'Transfer',
            'tanggal_pembayaran' => '2026-12-14',
        ]);

        // 8. Detail Tiket
        DetailTiket::create([
            'id_pemesanan' => $pemesanan1->id_pemesanan,
            'harga' => 50000,
            'kategori_tiket' => 'VIP',
        ]);

        DetailTiket::create([
            'id_pemesanan' => $pemesanan2->id_pemesanan,
            'harga' => 50000,
            'kategori_tiket' => 'Reguler',
        ]);
    }
}
