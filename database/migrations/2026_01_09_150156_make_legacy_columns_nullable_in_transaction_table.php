<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction', function (Blueprint $table) {
            // Kolom-kolom legacy yang sebenarnya ada di transaction_items
            $table->string('warna')->nullable()->change();
            $table->string('item')->nullable()->change();
            $table->unsignedBigInteger('id_layanan')->nullable()->change();
            $table->string('nama_layanan')->nullable()->change();
            $table->decimal('harga_layanan', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaction', function (Blueprint $table) {
            $table->string('warna')->nullable(false)->change();
            $table->string('item')->nullable(false)->change();
            $table->unsignedBigInteger('id_layanan')->nullable(false)->change();
            $table->string('nama_layanan')->nullable(false)->change();
            $table->decimal('harga_layanan', 10, 2)->nullable(false)->change();
        });
    }
};
