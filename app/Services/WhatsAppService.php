<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendMessage(string $to, string $message)
    {
        $token = config('services.whatsapp.token');
        $api = rtrim(config('services.whatsapp.api_url', 'https://api.fonnte.com'), '/');
        $country = config('services.whatsapp.country_code', '62');

        if (! $token) {
            Log::info('WhatsAppService: missing token');
            return false;
        }

        // Normalize phone number
        $phone = preg_replace('/[^0-9]/', '', $to);
        if (substr($phone, 0, 1) === '0') {
            $phone = $country.substr($phone, 1);
        } elseif (substr($phone, 0, strlen($country)) !== $country) {
            $phone = $country.$phone;
        }

        $maxAttempts = 2;
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            $attempt++;

            try {
                $resp = Http::withHeaders([
                    'Authorization' => $token,
                ])->post("{$api}/send", [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => $country,
                ]);
            } catch (\Exception $e) {
                Log::warning("WhatsAppService attempt {$attempt} exception: " . $e->getMessage());
                if ($attempt < $maxAttempts) {
                    usleep(500000); // 0.5s
                    continue;
                }
                Log::error('WhatsAppService exception: '.$e->getMessage());
                return false;
            }

            if ($resp->successful()) {
                try {
                    $json = $resp->json();
                } catch (\Exception $e) {
                    $json = ['body' => $resp->body()];
                }

                Log::info('WhatsAppService sendMessage success', [
                    'target' => $phone,
                    'attempt' => $attempt,
                    'response' => $json,
                ]);

                return $json;
            }

            // Non-successful response
            Log::warning("WhatsAppService attempt {$attempt} failed: " . $resp->body());

            if ($attempt < $maxAttempts) {
                usleep(500000); // 0.5s
                continue;
            }

            Log::error('WhatsAppService sendMessage failed after '.$maxAttempts.' attempts: '.$resp->body());
            return false;
        }
    }
}
