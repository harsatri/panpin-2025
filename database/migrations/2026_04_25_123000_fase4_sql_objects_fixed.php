<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. VIEW: v_transaction_summary (4-table JOIN)
        DB::statement('CREATE OR REPLACE VIEW v_transaction_summary AS
        SELECT 
            t.id,
            MAX(t.id_transaksi) as id_transaksi,
            MAX(t.tanggal_transaksi) as tanggal_transaksi,
            MAX(t.nama_pelanggan) as nama_pelanggan,
            MAX(t.total_harga) as total_harga,
            MAX(t.jumlah_dibayar) as jumlah_dibayar,
            MAX(t.status_pekerjaan) as status_pekerjaan,
            MAX(u.name) as kasir_name,
            MAX(u.peran) as kasir_role,
            MAX(s.nama_layanan) as nama_layanan,
            MAX(s.harga) as service_price,
            COUNT(ti.id) as item_count
        FROM transaction t
        LEFT JOIN users u ON t.id_kasir = u.id
        LEFT JOIN service s ON t.id_layanan = s.id
        LEFT JOIN transaction_items ti ON t.id = ti.transaction_id
        GROUP BY t.id
    ');

        // 2. STORED PROCEDURE: sp_create_transaction (with rollback example)
        DB::statement('CREATE PROCEDURE IF NOT EXISTS sp_create_transaction(IN p_nama_pelanggan VARCHAR(255), IN p_nomor_whatsapp VARCHAR(20), IN p_item VARCHAR(255), IN p_jumlah_item INT, IN p_total_harga DECIMAL(10,2), IN p_jumlah_dibayar DECIMAL(10,2), IN p_id_kasir INT, OUT p_transaction_id VARCHAR(20)) BEGIN DECLARE EXIT HANDLER FOR SQLEXCEPTION ROLLBACK; START TRANSACTION; INSERT INTO transaction (id_transaksi, nama_pelanggan, nomor_whatsapp, item, jumlah_item, total_harga, jumlah_dibayar, sisa_pembayaran, status_pekerjaan, id_kasir, created_at, updated_at) VALUES (CONCAT("TRX", LPAD((SELECT COALESCE(MAX(CAST(SUBSTRING(id_transaksi, 4) AS UNSIGNED)), 0) + 1 FROM transaction), 6, "0")), p_nama_pelanggan, p_nomor_whatsapp, p_item, p_jumlah_item, p_total_harga, p_jumlah_dibayar, p_total_harga - p_jumlah_dibayar, "proses", p_id_kasir, NOW(), NOW()); SET p_transaction_id = LAST_INSERT_ID(); COMMIT; END');

        // 3. STORED FUNCTION: fn_daily_revenue
        DB::statement('CREATE FUNCTION IF NOT EXISTS fn_daily_revenue(p_date DATE) RETURNS DECIMAL(10,2) READS SQL DATA BEGIN DECLARE v_total DECIMAL(10,2) DEFAULT 0; SELECT COALESCE(SUM(jumlah_dibayar), 0) INTO v_total FROM transaction WHERE DATE(tanggal_transaksi) = p_date; RETURN v_total; END');

        // 4. TRIGGER: tr_auto_finance_log (auto debit on transaction)
        DB::statement('CREATE TRIGGER IF NOT EXISTS tr_auto_finance_log AFTER INSERT ON transaction FOR EACH ROW BEGIN INSERT INTO finance (id_kasir, jenis_transaksi, keterangan, debit, tanggal, created_at) VALUES (NEW.id_kasir, "penjualan", CONCAT("Transaksi #", NEW.id_transaksi), NEW.jumlah_dibayar, NEW.tanggal_transaksi, NOW()) ON DUPLICATE KEY UPDATE debit = debit + NEW.jumlah_dibayar, updated_at = NOW(); END');

    }

    public function down()
    {
        DB::statement('DROP TRIGGER IF EXISTS tr_auto_finance_log');
        DB::statement('DROP FUNCTION IF EXISTS fn_daily_revenue');
        DB::statement('DROP PROCEDURE IF EXISTS sp_create_transaction');
        DB::statement('DROP VIEW IF EXISTS v_transaction_summary');
    }
};
