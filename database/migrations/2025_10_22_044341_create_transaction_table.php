<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction', function (Blueprint $table) {
            $table->id();
            $table->string('id_transaksi', 20)->unique();
            $table->timestamp('tanggal_transaksi')->useCurrent();

            // Data Pelanggan
            $table->string('nama_pelanggan', 100);
            $table->string('nomor_whatsapp', 20);

            // Data Item
            $table->string('item', 100)->comment('Nama item: Nike Air Max, dll');
            $table->string('warna', 50)->nullable()->comment('Warna tali sepatu');

            // Data Layanan
            $table->foreignId('id_layanan')->constrained('service')->onDelete('restrict');
            $table->string('nama_layanan', 100);
            $table->integer('jumlah_item')->default(1);
            $table->integer('estimasi_hari')->default(3); // ← Tambahkan ini jika belum ada

            // Data Pembayaran
            $table->decimal('harga_layanan', 10, 2);
            $table->decimal('diskon', 10, 2)->default(0);
            $table->decimal('total_harga', 10, 2);
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris', 'e-wallet'])->default('tunai');
            $table->enum('status_pembayaran', ['lunas', 'dp_50', 'dp_30', 'belum_bayar', 'bayar_saat_ambil'])->default('lunas');
            $table->decimal('jumlah_dibayar', 10, 2)->default(0);
            $table->decimal('sisa_pembayaran', 10, 2)->default(0);

            // Data Pengerjaan
            $table->enum('status_pekerjaan', ['proses', 'ready', 'done', 'diambil'])->default('proses');
            $table->date('tanggal_estimasi_selesai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamp('tanggal_diambil')->nullable();

            // Data Kasir
$table->foreignId('id_kasir')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama_kasir', 100)->nullable();

            // Catatan
            $table->text('catatan_khusus')->nullable()->comment('Catatan: hilangkan bau, aroma wangi, dll');

            $table->timestamps();

            // ⚡ INDEXES - Sudah ada + tambahan untuk optimasi
            $table->index('tanggal_transaksi');
            $table->index('status_pekerjaan');
            $table->index('status_pembayaran');
            $table->index('metode_pembayaran'); // ← TAMBAHAN
            $table->index('sisa_pembayaran'); // ← TAMBAHAN
            $table->index('nama_pelanggan'); // ← TAMBAHAN
            $table->index('nomor_whatsapp'); // ← TAMBAHAN
            $table->index('id_kasir'); // ← TAMBAHAN
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction');
    }
};
