<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class GlobalAlertService
{
    public function sendAlert(Throwable $exception, Request $request): void
    {
        if (app()->environment() !== 'production') {
            return;
        }

        try {
            $message = $this->formatAlert($exception, $request);

            // Telegram (priority)
            $this->sendTelegram($message);

        } catch (Throwable $e) {
            Log::error('GlobalAlertService failed: '.$e->getMessage());
        }
    }

    private function formatAlert(Throwable $exception, Request $request): string
    {
$userId = Auth::id() ?? 'anonymous';
        $ip = $request->ip();

        return "🚨 **CRITICAL ERROR** 🚨\n\n".
            '🕐 **Time:** '.now()->format('Y-m-d H:i:s')."\n".
            '🌐 **URL:** '.$request->fullUrl()."\n".
            '📡 **Method:** '.$request->method()."\n".
            "👤 **User:** {$userId} (IP: {$ip})\n\n".
            '💥 **Error:** '.$exception->getMessage()."\n".
            '📁 **File:** '.$exception->getFile().':'.$exception->getLine()."\n".
            '🔍 **Trace:** '.$exception->getTraceAsString();
    }

    private function sendTelegram(string $message): void
    {
        $token = Config::get('services.telegram.bot_token');
        $chatId = Config::get('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            return;
        }

        Http::timeout(5)
            ->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);
    }
}
