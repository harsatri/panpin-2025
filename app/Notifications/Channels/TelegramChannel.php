<?php

namespace App\Notifications\Channels;

use App\Services\TelegramService;
use Illuminate\Notifications\Notification;

class TelegramChannel
{
    public function send($notifiable, Notification $notification)
    {
        $to = $notifiable->routeNotificationFor('telegram', $notification) ?: config('services.telegram.chat_id');

        if (! $to) {
            return false;
        }

        if (method_exists($notification, 'toTelegram')) {
            $payload = $notification->toTelegram($notifiable);

            $text = is_array($payload) && isset($payload['text']) ? $payload['text'] : (string) $payload;

            $service = app(TelegramService::class);

            return $service->sendMessage($text, $to, $payload['parse_mode'] ?? 'Markdown');
        }

        return false;
    }
}
