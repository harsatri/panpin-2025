<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! \App\Models\user::where('username', 'admin')->exists()) {
            \App\Models\user::create([
                'name' => 'Admin Panpin',
                'username' => 'admin',
                'email' => 'admin@panpin.com',
                'password' => bcrypt('admin123'),
                'peran' => 'pemilik',
                'status_akun' => 'aktif',
            ]);
        }
        // Kasir 1
        if (! \App\Models\user::where('username', 'kasir1')->exists()) {
            \App\Models\user::create([
                'name' => 'Kasir Satu',
                'username' => 'kasir1',
                'email' => 'kasir1@panpin.com',
                'password' => bcrypt('kasir123'),
                'peran' => 'kasir',
                'status_akun' => 'aktif',
                'email_verified_at' => Carbon::now(),
            ]);
        }

        // Kasir 2
        if (! \App\Models\user::where('username', 'kasir2')->exists()) {
            \App\Models\user::create([
                'name' => 'Kasir Dua',
                'username' => 'kasir2',
                'email' => 'kasir2@panpin.com',
                'password' => bcrypt('kasir123'),
                'peran' => 'kasir',
                'status_akun' => 'aktif',
                'email_verified_at' => Carbon::now(),
            ]);
        }

        // Teknisi 1
        if (! \App\Models\user::where('username', 'teknisi1')->exists()) {
            \App\Models\user::create([
                'name' => 'Teknisi Satu',
                'username' => 'teknisi1',
                'email' => 'teknisi1@panpin.com',
                'password' => bcrypt('teknisi123'),
                'peran' => 'teknisi',
                'status_akun' => 'aktif',
                'email_verified_at' => Carbon::now(),
            ]);
        }
    }
}
