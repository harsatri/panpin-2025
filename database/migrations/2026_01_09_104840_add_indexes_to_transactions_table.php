<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to transaction table
        if (Schema::hasTable('transaction')) {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                $indexes = [
                    'tanggal_transaksi',
                    'metode_pembayaran',
                    'status_pembayaran',
                    'sisa_pembayaran',
                    'nama_pelanggan',
                    'nomor_whatsapp',
                    'id_transaksi',
                    'id_kasir',
                    'status_pekerjaan',
                ];

                foreach ($indexes as $col) {
                    DB::statement("ALTER TABLE `transaction` ADD INDEX IF NOT EXISTS `transaction_{$col}_index` (`{$col}`);");
                }

                // Composite
                DB::statement('ALTER TABLE `transaction` ADD INDEX IF NOT EXISTS `transaction_tanggal_transaksi_status_pekerjaan_index` (`tanggal_transaksi`, `status_pekerjaan`);');
            } elseif ($driver === 'sqlite') {
                $indexes = [
                    'tanggal_transaksi',
                    'metode_pembayaran',
                    'status_pembayaran',
                    'sisa_pembayaran',
                    'nama_pelanggan',
                    'nomor_whatsapp',
                    'id_transaksi',
                    'id_kasir',
                    'status_pekerjaan',
                ];

                foreach ($indexes as $col) {
                    DB::statement("CREATE INDEX IF NOT EXISTS transaction_{$col}_index ON \"transaction\" (\"{$col}\");");
                }

                // Composite
                DB::statement('CREATE INDEX IF NOT EXISTS transaction_tanggal_transaksi_status_pekerjaan_index ON "transaction" ("tanggal_transaksi", "status_pekerjaan");');
            }
        }

        // Add indexes to transaction_items table
        if (Schema::hasTable('transaction_items')) {
            $driver = DB::getDriverName();

            $itemIndexes = [
                'transaction_id',
                'jenis_layanan',
                'id_layanan',
                'status_item',
            ];

            if ($driver === 'mysql') {
                foreach ($itemIndexes as $col) {
                    DB::statement("ALTER TABLE `transaction_items` ADD INDEX IF NOT EXISTS `transaction_items_{$col}_index` (`{$col}`);");
                }
            } elseif ($driver === 'sqlite') {
                foreach ($itemIndexes as $col) {
                    DB::statement("CREATE INDEX IF NOT EXISTS transaction_items_{$col}_index ON \"transaction_items\" (\"{$col}\");");
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes from transaction table
        if (Schema::hasTable('transaction')) {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                $indexes = [
                    'tanggal_transaksi',
                    'metode_pembayaran',
                    'status_pembayaran',
                    'sisa_pembayaran',
                    'nama_pelanggan',
                    'nomor_whatsapp',
                    'id_transaksi',
                    'id_kasir',
                    'status_pekerjaan',
                ];

                foreach ($indexes as $column) {
                    DB::statement("ALTER TABLE `transaction` DROP INDEX IF EXISTS `transaction_{$column}_index`;");
                }

                DB::statement('ALTER TABLE `transaction` DROP INDEX IF EXISTS `transaction_tanggal_transaksi_status_pekerjaan_index`;');
            } elseif ($driver === 'sqlite') {
                $indexes = [
                    'tanggal_transaksi',
                    'metode_pembayaran',
                    'status_pembayaran',
                    'sisa_pembayaran',
                    'nama_pelanggan',
                    'nomor_whatsapp',
                    'id_transaksi',
                    'id_kasir',
                    'status_pekerjaan',
                ];

                foreach ($indexes as $column) {
                    DB::statement("DROP INDEX IF EXISTS transaction_{$column}_index;");
                }

                DB::statement('DROP INDEX IF EXISTS transaction_tanggal_transaksi_status_pekerjaan_index;');
            }
        }

        // Drop indexes from transaction_items table
        if (Schema::hasTable('transaction_items')) {
            $driver = DB::getDriverName();

            $itemIndexes = [
                'transaction_id',
                'jenis_layanan',
                'id_layanan',
                'status_item',
            ];

            if ($driver === 'mysql') {
                foreach ($itemIndexes as $column) {
                    DB::statement("ALTER TABLE `transaction_items` DROP INDEX IF EXISTS `transaction_items_{$column}_index`;");
                }
            } elseif ($driver === 'sqlite') {
                foreach ($itemIndexes as $column) {
                    DB::statement("DROP INDEX IF EXISTS transaction_items_{$column}_index;");
                }
            }
        }
    }
};
