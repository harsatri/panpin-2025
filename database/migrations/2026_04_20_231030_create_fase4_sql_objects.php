<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * FASE 4 - SQL Advanced Objects (VIEW/SP/FUNCTION/TRIGGER)
     */
    public function up()
    {
        // VIEW: v_transaction_summary
        DB::statement('CREATE OR REPLACE VIEW v_transaction_summary AS
        SELECT 
            t.id,
            MAX(t.id_transaksi) as id_transaksi,
            MAX(t.nama_pelanggan) as nama_pelanggan,
            MAX(t.total_harga) as total_harga,
            MAX(t.jumlah_dibayar) as jumlah_dibayar,
            MAX(t.status_pekerjaan) as status_pekerjaan,
            MAX(t.tanggal_transaksi) as tanggal_transaksi,
            MAX(u.name) as kasir_name,
            MAX(u.peran) as kasir_role,
            MAX(s.nama_layanan) as nama_layanan,
            MAX(s.harga) as harga,
            COUNT(ti.id) as item_count
        FROM transaction t
        LEFT JOIN users u ON t.id_kasir = u.id
        LEFT JOIN service s ON t.id_layanan = s.id
        LEFT JOIN transaction_items ti ON t.id = ti.transaction_id
        GROUP BY t.id
    ');

    // SP: sp_create_transaction (Laravel DB::unprepared compatible)
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_create_transaction');
        DB::unprepared("CREATE PROCEDURE sp_create_transaction(
                IN p_nama_pelanggan VARCHAR(255),
                IN p_nomor_whatsapp VARCHAR(20),
                IN p_item VARCHAR(255),
                IN p_jumlah_item INT,
                IN p_total_harga DECIMAL(10,2),
                IN p_jumlah_dibayar DECIMAL(10,2),
                IN p_id_kasir INT
            )
            BEGIN
                INSERT INTO transaction (id_transaksi, nama_pelanggan, nomor_whatsapp, item, jumlah_item, total_harga, jumlah_dibayar, sisa_pembayaran, status_pekerjaan, id_kasir, created_at, updated_at) 
                VALUES (CONCAT('TRX', LPAD((SELECT COALESCE(MAX(CAST(SUBSTRING(id_transaksi, 4) AS UNSIGNED)), 0) + 1 FROM transaction), 6, '0')), 
                        p_nama_pelanggan, p_nomor_whatsapp, p_item, p_jumlah_item, p_total_harga, p_jumlah_dibayar, p_total_harga - p_jumlah_dibayar, 'proses', p_id_kasir, NOW(), NOW());
            END");

// FUNCTION: fn_daily_revenue
        DB::unprepared('DROP FUNCTION IF EXISTS fn_daily_revenue');
        DB::unprepared("CREATE FUNCTION fn_daily_revenue(p_date DATE) RETURNS DECIMAL(10,2)
            READS SQL DATA
            BEGIN
                DECLARE v_total DECIMAL(10,2) DEFAULT 0;
                SELECT COALESCE(SUM(jumlah_dibayar), 0) INTO v_total FROM transaction WHERE DATE(tanggal_transaksi) = p_date;
                RETURN v_total;
            END");

// TRIGGER: tr_update_finance_after_transaction
        DB::unprepared('DROP TRIGGER IF EXISTS tr_update_finance_after_transaction');
        DB::unprepared("CREATE TRIGGER tr_update_finance_after_transaction AFTER INSERT ON transaction
            FOR EACH ROW
            BEGIN
                INSERT INTO finance (id_kasir, jenis_transaksi, keterangan, debit, created_at) 
                VALUES (NEW.id_kasir, 'penjualan', CONCAT('TRX ', NEW.id_transaksi), NEW.jumlah_dibayar, NOW())
                ON DUPLICATE KEY UPDATE debit = debit + NEW.jumlah_dibayar;
            END");
    }

    public function down()
    {
        DB::statement('DROP TRIGGER IF EXISTS tr_update_finance_after_transaction');
        DB::statement('DROP FUNCTION IF EXISTS fn_daily_revenue');
        DB::statement('DROP PROCEDURE IF EXISTS sp_create_transaction');
        DB::statement('DROP VIEW IF EXISTS v_transaction_summary');
    }
};
