<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Notification;

$t = \App\Models\Transaction::latest()->first();
if (! $t) {
    echo "NO_TXN\n";
    exit(0);
}

Notification::route('whatsapp', $t->nomor_whatsapp)
    ->notify(new \App\Notifications\TransactionCreated($t));

echo "NOTIFIED_TXN: {$t->id}\n";
