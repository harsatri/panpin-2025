<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class TransactionStatusUpdated extends Notification
{
    use SerializesModels;

    public $transaction;
    public $status;

    public function __construct($transaction, $status)
    {
        $this->transaction = $transaction;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        // Notify both Telegram and WhatsApp for status updates
        return [
            \App\Notifications\Channels\TelegramChannel::class,
            \App\Notifications\Channels\WhatsAppChannel::class,
        ];
    }

    public function toWhatsApp($notifiable)
    {
        $t = $this->transaction;
        $msg = "🎉 PESANAN ANDA SUDAH {$this->status}!\n\n";
        $msg .= "ID: {$t->id_transaksi}\n";
        $msg .= "Item: {$t->item}\n";
        if ($t->sisa_pembayaran > 0) {
            $msg .= 'Sisa: Rp '.number_format($t->sisa_pembayaran,0,',','.')."\n";
        }
        $msg .= "Terima kasih, silakan ambil pesanan Anda.\n";

        return [
            'target' => $t->nomor_whatsapp,
            'message' => $msg,
        ];
    }

    public function toTelegram($notifiable)
    {
        $t = $this->transaction;
        $msg = "🔔 *STATUS TRANSAKSI TERBARU*\n\n";
        $msg .= "ID: `{$t->id_transaksi}`\n";
        $msg .= "Status: *".strtoupper($this->status)."*\n";
        $msg .= "Item: {$t->item}\n";
        if ($t->sisa_pembayaran > 0) {
            $msg .= 'Sisa: Rp '.number_format($t->sisa_pembayaran,0,',','.')."\n";
        }

        return [
            'text' => $msg,
            'parse_mode' => 'Markdown',
        ];
    }
}
