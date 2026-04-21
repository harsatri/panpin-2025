<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('transaction', 'id_kasir')) {
            Schema::table('transaction', function (Blueprint $table) {
                $table->foreignId('id_kasir')->nullable()->after('status_pekerjaan')->constrained('users')->onDelete('set null');
            });
        }

        if (! Schema::hasColumn('transaction', 'nama_kasir')) {
            Schema::table('transaction', function (Blueprint $table) {
                $table->string('nama_kasir', 100)->nullable()->after('id_kasir');
            });    
        }
    }

    public function down()
    {
        if (Schema::hasColumn('transaction', 'id_kasir')) {
            Schema::table('transaction', function (Blueprint $table) {
                $table->dropForeign(['id_kasir']);
                $table->dropColumn('id_kasir');
            });
        }

        if (Schema::hasColumn('transaction', 'nama_kasir')) {
            Schema::table('transaction', function (Blueprint $table) {
                $table->dropColumn('nama_kasir');
            });
        }
    }
};

