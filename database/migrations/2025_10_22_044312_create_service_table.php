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
        Schema::create('service', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan', 100);
            $table->enum('kategori_layanan', ['sepatu', 'sandal', 'tas'])->default('sepatu');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 10, 2);
            $table->enum('estimasi_waktu', ['standar', 'express'])->default('standar');
            $table->integer('estimasi_hari')->default(3)->comment('3-4 hari standar, 1 hari express');
            $table->enum('status_layanan', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service');
    }
};
