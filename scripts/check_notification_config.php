<?php
// scripts/check_notification_config.php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tg_token = config('services.telegram.bot_token') ?: config('services.telegram.token');
$tg_chat = config('services.telegram.chat_id');
$wh_token = config('services.whatsapp.token');
$wh_api = config('services.whatsapp.api_url');
$queue_conn = config('queue.default') ?: env('QUEUE_CONNECTION');

echo "TELEGRAM_BOT_TOKEN: " . ($tg_token ? 'SET' : 'MISSING') . PHP_EOL;
if ($tg_token && strpos($tg_token, ':') !== false) {
    $botId = strstr($tg_token, ':', true);
    echo "TELEGRAM_BOT_ID (from token): " . $botId . PHP_EOL;
} else {
    echo "TELEGRAM_BOT_ID (from token): UNKNOWN" . PHP_EOL;
}

echo "TELEGRAM_CHAT_ID: " . ($tg_chat ? $tg_chat : 'MISSING') . PHP_EOL;
if ($tg_token && $tg_chat && strpos($tg_token, ':') !== false) {
    $botId = strstr($tg_token, ':', true);
    echo "CHECK: chat_id equals bot id? " . ((string)$botId === (string)$tg_chat ? 'YES' : 'NO') . PHP_EOL;
}

echo "WHATSAPP_TOKEN: " . ($wh_token ? 'SET' : 'MISSING') . PHP_EOL;
echo "WHATSAPP_API_URL: " . ($wh_api ? $wh_api : 'MISSING') . PHP_EOL;
echo "QUEUE_CONNECTION: " . ($queue_conn ? $queue_conn : 'MISSING') . PHP_EOL;
