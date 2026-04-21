<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // MySQL: Use MODIFY to add teknisi to ENUM
            DB::statement("ALTER TABLE users MODIFY COLUMN peran ENUM('pemilik', 'kasir', 'teknisi') NOT NULL DEFAULT 'kasir'");
        } elseif ($driver === 'sqlite') {
            // SQLite: Recreate table with new enum values (compatible with all SQLite versions)
            // Get existing data
            $users = DB::select('SELECT * FROM users');

            // Drop old table
            Schema::dropIfExists('users');

            // Recreate with new peran enum
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('username', 50)->unique();
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('peran', ['pemilik', 'kasir', 'teknisi'])->default('kasir');
                $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamp('last_login')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });

            // Restore data
            foreach ($users as $user) {
                DB::table('users')->insert((array) $user);
            }
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN peran ENUM('pemilik', 'kasir') NOT NULL DEFAULT 'kasir'");
        } elseif ($driver === 'sqlite') {
            // Get existing data
            $users = DB::select('SELECT * FROM users WHERE peran != ?', ['teknisi']);

            // Drop old table
            Schema::dropIfExists('users');

            // Recreate with original peran enum
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('username', 50)->unique();
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->enum('peran', ['pemilik', 'kasir'])->default('kasir');
                $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamp('last_login')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });

            // Restore data
            foreach ($users as $user) {
                DB::table('users')->insert((array) $user);
            }
        }
    }
};
