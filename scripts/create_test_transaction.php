<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Service;
use App\Models\User;
use App\Models\Transaction;
use App\Notifications\TransactionCreated;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;

try {
    if (Service::count() == 0) {
        Service::create([
            'nama_layanan' => 'Tinker Service',
            'harga' => 10000,
            'estimasi_hari' => 3,
            'status_layanan' => 'aktif',
        ]);
        echo "SERVICE_CREATED\n";
    } else {
        echo "SERVICE_EXISTS\n";
    }

    $service = Service::first();

    $hasTelegramColumn = Schema::hasColumn('users', 'telegram_chat_id');

    if ($hasTelegramColumn) {
        $pemilik = User::where('peran', 'pemilik')->whereNotNull('telegram_chat_id')->get();
        if ($pemilik->isEmpty()) {
            $pemilik = User::whereNotNull('telegram_chat_id')->get();
        }
    } else {
        // Fallback when the users table doesn't have telegram_chat_id
        $pemilik = User::where('peran', 'pemilik')->get();
    }

    if ($pemilik->isEmpty()) {
        $pemilik = User::all()->take(1);
    }

    $transaction = Transaction::create([
        'tanggal_transaksi' => now(),
        'nama_pelanggan' => 'Tinker Pelanggan',
        'nomor_whatsapp' => '081234567890',
        'item' => 'Tinker item',
        'warna' => '-',
        'id_layanan' => $service->id,
        'nama_layanan' => $service->nama_layanan ?? 'Tinker Service',
        'jumlah_item' => 1,
        'estimasi_hari' => $service->estimasi_hari ?? 3,
        'harga_layanan' => $service->harga ?? 10000,
        'diskon' => 0,
        'total_harga' => $service->harga ?? 10000,
        'metode_pembayaran' => 'tunai',
        'status_pembayaran' => 'lunas',
        'jumlah_dibayar' => $service->harga ?? 10000,
        'id_kasir' => null,
        'nama_kasir' => 'Tinker Script',
        'catatan_khusus' => 'Created by script for test',
    ]);

    echo "CREATED: {$transaction->id}\n";

    Notification::send($pemilik, new TransactionCreated($transaction));

    echo "NOTIFIED: " . ($pemilik->count()) . " recipients\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
