<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$token = config('services.whatsapp.token');
$api = config('services.whatsapp.api_url');
$country = config('services.whatsapp.country_code');

echo "WHATSAPP_TOKEN: ".($token ? 'SET' : 'MISSING')."\n";
echo "WHATSAPP_API: ".($api ?: 'NULL')."\n";
echo "WHATSAPP_COUNTRY: ".($country ?: 'NULL')."\n";
