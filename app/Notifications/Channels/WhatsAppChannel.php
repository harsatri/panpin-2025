<?php

namespace App\Notifications\Channels;

use App\Services\WhatsAppService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function send($notifiable, Notification $notification)
    {
        // Determine target number from notifiable route or notification payload
        $to = $notifiable->routeNotificationFor('whatsapp', $notification) ?: null;

        if (method_exists($notification, 'toWhatsApp')) {
            $payload = $notification->toWhatsApp($notifiable);

            // payload can provide target override
            $target = $payload['target'] ?? $to ?? ($payload['phone'] ?? null);
            $message = $payload['message'] ?? (is_string($payload) ? $payload : null);

            if (! $target || ! $message) {
                return false;
            }

            $service = app(WhatsAppService::class);

            return $service->sendMessage($target, $message);
        }

        return false;
    }
}
