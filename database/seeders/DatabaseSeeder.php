<?php

namespace Database\Seeders;

use App\Models\profile;
use App\Models\service;
use App\Models\user;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);

        $kasir1 = user::where('username', 'kasir1')->first();
        $kasir2 = user::where('username', 'kasir2')->first();

        if (! $kasir1 || ! $kasir2) {
            throw new \Exception('Kasir users not found. Please ensure UserSeeder has been run.');
        }

        profile::create([
            'nama_usaha' => 'Panpin Shoe Treatment',
            'alamat' => 'Jl. Contoh No. 123, Depok, Jawa Barat',
            'nomor_kontak' => '081234567890',
            'jam_operasional' => '09:00 - 21:00 WIB',
        ]);

        // Seed Layanan
        $deepClean = service::create([
            'nama_layanan' => 'Deep Cleaning',
            'kategori_layanan' => 'sepatu',
            'deskripsi' => 'Pembersihan menyeluruh untuk sepatu dengan noda membandel',
            'harga' => 50000,
            'estimasi_waktu' => 'standar',
            'estimasi_hari' => 3,
            'status_layanan' => 'aktif',
        ]);

        service::create([
            'nama_layanan' => 'Deep Cleaning Express',
            'kategori_layanan' => 'sepatu',
            'deskripsi' => 'Pembersihan menyeluruh dengan pengerjaan cepat',
            'harga' => 75000,
            'estimasi_waktu' => 'express',
            'estimasi_hari' => 1,
            'status_layanan' => 'aktif',
        ]);

        $repaint = service::create([
            'nama_layanan' => 'Repaint',
            'kategori_layanan' => 'sepatu',
            'deskripsi' => 'Pengecatan ulang untuk menyegarkan warna sepatu',
            'harga' => 100000,
            'estimasi_waktu' => 'standar',
            'estimasi_hari' => 4,
            'status_layanan' => 'aktif',
        ]);
    }
}
