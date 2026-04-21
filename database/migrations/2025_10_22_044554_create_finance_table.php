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
        Schema::create('finance', function (Blueprint $table) {
            $table->id();
            $table->enum('periode_laporan', ['harian', 'mingguan', 'bulanan', 'custom']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');
            $table->integer('total_transaksi')->default(0);
            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->decimal('total_diskon', 12, 2)->default(0);
            $table->decimal('pendapatan_bersih', 12, 2)->default(0);
            $table->integer('jumlah_pelanggan')->default(0);

            // Detail per metode pembayaran
            $table->decimal('tunai', 12, 2)->default(0);
            $table->decimal('transfer', 12, 2)->default(0);
            $table->decimal('qris', 12, 2)->default(0);
            $table->decimal('e_wallet', 12, 2)->default(0);

            // Detail per jenis layanan
            $table->integer('jumlah_cuci')->default(0);
            $table->integer('jumlah_repaint')->default(0);
            $table->integer('jumlah_repair')->default(0);

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index(['periode_laporan', 'tanggal_mulai', 'tanggal_akhir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance');
    }
};
