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
        Schema::create('profile', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha', 100)->default('Panpin Shoe Treatment');
            $table->text('alamat')->nullable();
            $table->string('nomor_kontak', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo_url', 255)->nullable();
            $table->string('jam_operasional', 100)->nullable();
            $table->string('google_maps_url', 255)->nullable();
            $table->string('telegram_bot_token', 255)->nullable();
            $table->string('telegram_chat_id', 100)->nullable();
            $table->enum('telegram_status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('whatsapp_api_token')->nullable();
            $table->enum('whatsapp_status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile');
    }
};
