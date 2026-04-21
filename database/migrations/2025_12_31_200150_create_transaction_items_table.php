<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->string('nama_barang'); // "Sepatu Nike Air Max"
            $table->string('warna')->nullable();
            $table->string('jenis_layanan'); // "Deep Cleaning"
            $table->unsignedBigInteger('id_layanan')->nullable();
            $table->decimal('harga_satuan', 10, 2);
            $table->integer('qty')->default(1);
            $table->decimal('subtotal', 10, 2);
            $table->enum('status_item', ['proses', 'ready', 'done'])->default('proses');
            $table->text('catatan_item')->nullable();
            $table->date('tanggal_estimasi_selesai')->nullable();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamp('tanggal_diambil')->nullable();
            $table->timestamps();

            // Foreign key
            $table->foreign('transaction_id')
                ->references('id')
                ->on('transaction')
                ->onDelete('cascade');

            $table->foreign('id_layanan')
                ->references('id')
                ->on('service')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
