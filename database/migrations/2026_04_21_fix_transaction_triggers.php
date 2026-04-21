<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop existing triggers if they exist (ignore if not found)
        DB::unprepared('DROP TRIGGER IF EXISTS tr_update_finance_after_transaction');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_auto_finance_log');

        // Create trigger 1
        DB::unprepared("
            CREATE TRIGGER tr_update_finance_after_transaction 
            AFTER INSERT ON `transaction`
            FOR EACH ROW
            BEGIN
                INSERT INTO finance (id_kasir, jenis_transaksi, keterangan, debit, created_at)
                VALUES (NEW.id_kasir, 'penjualan', CONCAT('TRX ', NEW.id_transaksi), NEW.jumlah_dibayar, NOW())
                ON DUPLICATE KEY UPDATE debit = debit + NEW.jumlah_dibayar;
            END
        ");

        // Create trigger 2
        DB::unprepared("
            CREATE TRIGGER tr_auto_finance_log 
            AFTER INSERT ON `transaction`
            FOR EACH ROW
            BEGIN
                INSERT INTO finance (id_kasir, jenis_transaksi, keterangan, debit, tanggal, created_at)
                VALUES (NEW.id_kasir, 'penjualan', CONCAT('Transaksi #', NEW.id_transaksi), NEW.jumlah_dibayar, NEW.tanggal_transaksi, NOW())
                ON DUPLICATE KEY UPDATE debit = debit + NEW.jumlah_dibayar, updated_at = NOW();
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS tr_update_finance_after_transaction');
        DB::unprepared('DROP TRIGGER IF EXISTS tr_auto_finance_log');
    }
};

