<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function sendMessage(string $text, ?string $chatId = null, string $parseMode = 'Markdown')
    {
        $token = config('services.telegram.bot_token') ?: config('services.telegram.token');
        $chat = $chatId ?: config('services.telegram.chat_id');
        $api = rtrim(config('services.telegram.api_url', 'https://api.telegram.org'), '/');

        if (! $token || ! $chat) {
            Log::info('TelegramService: missing token or chat_id');
            return false;
        }

        // Defensive: if configured chat equals the bot's own id, abort early
        if (strpos($token, ':') !== false) {
            $botId = strstr($token, ':', true); // part before first ':'
            if ($botId && (string)$botId === (string)$chat) {
                Log::warning('TelegramService: configured chat_id matches bot id; bots cannot send messages to bots. Set TELEGRAM_CHAT_ID to a user or group chat id.');
                return false;
            }
        }

        try {
            $resp = Http::post("{$api}/bot{$token}/sendMessage", [
                'chat_id' => $chat,
                'text' => $text,
                'parse_mode' => $parseMode,
            ]);

            if ($resp->successful()) {
                return $resp->json();
            }

            Log::error('TelegramService sendMessage failed: '.$resp->body());
            return false;

        } catch (\Exception $e) {
            Log::error('TelegramService exception: '.$e->getMessage());
            return false;
        }
    }
}
