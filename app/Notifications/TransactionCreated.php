<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class TransactionCreated extends Notification
{
    use SerializesModels;

    public $transaction;
    public $items;
    public $channelOverride;

    public function __construct($transaction, $items = null, $channel = null)
    {
        $this->transaction = $transaction;
        $this->items = $items;
        $this->channelOverride = $channel; // 'telegram' or 'whatsapp' or null
    }

    public function via($notifiable)
    {
        // If channel override provided, return the matching custom channel
        if ($this->channelOverride === 'telegram') {
            return [\App\Notifications\Channels\TelegramChannel::class];
        }

        if ($this->channelOverride === 'whatsapp') {
            return [\App\Notifications\Channels\WhatsAppChannel::class];
        }

        // Default: try both if possible
        return [
            \App\Notifications\Channels\TelegramChannel::class,
            \App\Notifications\Channels\WhatsAppChannel::class,
        ];
    }

    /**
     * Build Telegram payload
     */
    public function toTelegram($notifiable)
    {
        $t = $this->transaction;
        $msg = "🎉 *TRANSAKSI BARU*\n\n";
        $msg .= "🆔 ID: `{$t->id_transaksi}`\n";
        $msg .= '📅 Tanggal: '.$t->tanggal_transaksi->format('d/m/Y H:i')."\n\n";
        $msg .= "👤 Pelanggan: {$t->nama_pelanggan} ({$t->nomor_whatsapp})\n";
        $msg .= "💰 Total: Rp ".number_format($t->total_harga,0,',','.')."\n";

        return [
            'text' => $msg,
            'parse_mode' => 'Markdown',
        ];
    }

    /**
     * Build WhatsApp payload
     */
    public function toWhatsApp($notifiable)
    {
        $t = $this->transaction;
        $profilName = optional(\App\Models\Profile::first())->nama_usaha ?? '';

        $estimasi = null;
        if (! empty($t->tanggal_estimasi_selesai)) {
            $estimasi = $t->tanggal_estimasi_selesai instanceof \DateTimeInterface
                ? $t->tanggal_estimasi_selesai->format('d/m/Y')
                : (string) $t->tanggal_estimasi_selesai;
        } elseif (! empty($t->estimasi_hari)) {
            $estimasi = now()->addDays((int) $t->estimasi_hari)->format('d/m/Y');
        }

        $msg = "Terima kasih, {$t->nama_pelanggan}!\n";
        $msg .= "ID Transaksi: {$t->id_transaksi}\n";
        $msg .= "Layanan: {$t->nama_layanan}\n";
        $msg .= "Total: Rp ".number_format($t->total_harga,0,',','.')."\n";
        if ($estimasi) {
            $msg .= "Estimasi Selesai: {$estimasi}\n";
        }
        $msg .= "Terima kasih telah bertransaksi di {$profilName}.\n";

        return [
            'target' => $t->nomor_whatsapp,
            'message' => $msg,
        ];
    }
}
