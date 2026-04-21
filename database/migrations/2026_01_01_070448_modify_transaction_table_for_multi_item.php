<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction', function (Blueprint $table) {
            // Ubah kolom legacy jadi nullable untuk support multi-item
            $table->string('item')->nullable()->change();
            $table->string('warna')->nullable()->change();
            $table->unsignedBigInteger('id_layanan')->nullable()->change();
            $table->string('nama_layanan')->nullable()->change();
            $table->integer('jumlah_item')->nullable()->change();
            $table->decimal('harga_layanan', 10, 2)->nullable()->change();
            $table->decimal('diskon', 10, 2)->nullable()->default(0)->change();
            $table->date('tanggal_estimasi_selesai')->nullable()->change();
            $table->timestamp('tanggal_selesai')->nullable()->change();
            $table->timestamp('tanggal_diambil')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaction', function (Blueprint $table) {
            // Rollback (optional - biasanya tidak perlu)
            $table->string('item')->nullable(false)->change();
            $table->string('warna')->nullable(false)->change();
            $table->unsignedBigInteger('id_layanan')->nullable(false)->change();
            $table->string('nama_layanan')->nullable(false)->change();
            $table->integer('jumlah_item')->nullable(false)->change();
            $table->decimal('harga_layanan', 10, 2)->nullable(false)->change();
            $table->decimal('diskon', 10, 2)->default(0)->change();
        });
    }
};
