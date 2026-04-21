<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `transaction` MODIFY `id_kasir` BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE `transaction` MODIFY `nama_kasir` VARCHAR(100) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `transaction` MODIFY `id_kasir` BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE `transaction` MODIFY `nama_kasir` VARCHAR(100) NOT NULL');
    }
};

