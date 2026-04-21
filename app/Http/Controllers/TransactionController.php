<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Profile;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['layanan', 'kasir', 'items']);

        // Filter by status pekerjaan
        if ($request->has('status') && $request->status) {
            $query->where('status_pekerjaan', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nomor_whatsapp', 'like', "%{$search}%")
                    ->orWhere('id_transaksi', 'like', "%{$search}%");
            });
        }

        $transaction = $query->orderBy('created_at', 'desc')->paginate(10);

        // Count by status
        $statusCounts = [
            'proses' => Transaction::where('status_pekerjaan', 'proses')->count(),
            'ready' => Transaction::where('status_pekerjaan', 'ready')->count(),
            'done' => Transaction::where('status_pekerjaan', 'done')->count(),
        ];

        $profil = Profile::first();

        return view('transactions.index', compact('transaction', 'statusCounts', 'profil'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $service = Service::where('status_layanan', 'aktif')->get();
        $profil = Profile::first();

        return view('transactions.create', compact('service', 'profil'));
    }

    /**
     * Store a newly created resource in storage.
     * Supports both single-item (legacy) and multi-item transactions
     */
    public function store(Request $request)
    {
        if (! Auth::user()->canCreateTransactions()) {
            abort(403, 'Hanya pemilik dan kasir yang dapat membuat transaksi baru.');
        }

        // Check if this is multi-item or single-item transaction
        $isMultiItem = $request->has('items') && is_array($request->items);

        if ($isMultiItem) {
            return $this->storeMultiItem($request);
        } else {
            return $this->storeSingleItem($request);
        }
    }

    private function storeMultiItem(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_whatsapp' => 'required|string|max:20',
            'tanggal_transaksi' => 'required|date',
            'waktu_transaksi' => 'required',
            'diskon' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris,e-wallet',
            'status_pembayaran' => 'required|in:lunas,dp_50,dp_30,belum_bayar,bayar_saat_ambil',
            'catatan_transaksi' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item' => 'required|string|max:255',
            'items.*.warna' => 'nullable|string|max:50',
            'items.*.id_service' => 'required|exists:service,id',
            'items.*.jumlah_item' => 'required|integer|min:1',
            'items.*.catatan_khusus' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $tanggalTransaksi = $validated['tanggal_transaksi'].' '.$validated['waktu_transaksi'];

            // Hitung subtotal dari semua item
            $subtotal = 0;
            $itemsData = [];
            $maxEstimasiHari = 0;

            foreach ($request->items as $itemData) {
                $service = Service::findOrFail($itemData['id_service']);
                $itemSubtotal = $service->harga * $itemData['jumlah_item'];
                $subtotal += $itemSubtotal;

                if ($service->estimasi_hari > $maxEstimasiHari) {
                    $maxEstimasiHari = $service->estimasi_hari;
                }

                $itemsData[] = [
                    'service' => $service,
                    'item_name' => $itemData['item'],
                    'warna' => $itemData['warna'] ?? null,
                    'qty' => $itemData['jumlah_item'],
                    'subtotal' => $itemSubtotal,
                    'catatan' => $itemData['catatan_khusus'] ?? null,
                ];
            }

            // Kurangi diskon
            $diskon = $validated['diskon'] ?? 0;
            $totalHarga = $subtotal - $diskon; // ✅ Total SETELAH diskon

            // ✅ AUTO-CALCULATE jumlah_dibayar berdasarkan status
            $jumlahDibayar = $this->calculateJumlahDibayar($validated['status_pembayaran'], $totalHarga);
            $sisaPembayaran = $totalHarga - $jumlahDibayar;

            // Buat transaksi
            $transaction = Transaction::create([
                'tanggal_transaksi' => $tanggalTransaksi,
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'nomor_whatsapp' => $validated['nomor_whatsapp'],
                'item' => count($itemsData).' item',
                'jumlah_item' => array_sum(array_column($itemsData, 'qty')),
                'estimasi_hari' => $maxEstimasiHari,
                'diskon' => $diskon,
                'total_harga' => $totalHarga, // ✅ Total setelah diskon
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => $validated['status_pembayaran'],
                'jumlah_dibayar' => $jumlahDibayar, // ✅ Auto-calculated
                'sisa_pembayaran' => $sisaPembayaran, // ✅ Auto-calculated
                'status_pekerjaan' => 'proses',
                'tanggal_estimasi_selesai' => now()->addDays($maxEstimasiHari),
                'id_kasir_secondary' => Auth::id(),
                'nama_kasir' => Auth::user()->name,
                'catatan_khusus' => $validated['catatan_transaksi'] ?? null,
            ]);

            // Simpan detail items
            foreach ($itemsData as $itemInfo) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'nama_barang' => $itemInfo['item_name'],
                    'warna' => $itemInfo['warna'],
                    'jenis_layanan' => $itemInfo['service']->nama_layanan,
                    'id_layanan' => $itemInfo['service']->id,
                    'harga_satuan' => $itemInfo['service']->harga,
                    'qty' => $itemInfo['qty'],
                    'subtotal' => $itemInfo['subtotal'],
                    'status_item' => 'proses',
                    'catatan_item' => $itemInfo['catatan'],
                    'tanggal_estimasi_selesai' => now()->addDays($itemInfo['service']->estimasi_hari),
                ]);
            }

            DB::commit();

            // Send notifications
            $this->sendTelegramNotificationMulti($transaction, $itemsData);
            $this->sendWhatsAppNotificationMulti($transaction, $itemsData);

            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil dibuat dengan '.count($itemsData).' item');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to store multi-item transaction: '.$e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan transaksi: '.$e->getMessage());
        }
    }

    /**
     * Store SINGLE-ITEM transaction (LEGACY - Keep for backward compatibility)
     */
    private function storeSingleItem(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'nomor_whatsapp' => 'required|string|max:20',
            'item' => 'required|string|max:100',
            'warna' => 'nullable|string|max:50',
            'id_service' => 'required|exists:service,id',
            'jumlah_item' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris,e-wallet',
            'status_pembayaran' => 'required|in:lunas,dp_50,dp_30,belum_bayar,bayar_saat_ambil',
            'jumlah_dibayar' => 'required|numeric|min:0',
            'catatan_khusus' => 'nullable|string',
            'tanggal_transaksi' => 'required|date',
            'waktu_transaksi' => 'required',
        ]);

        $service = Service::findOrFail($validated['id_service']);

        // Calculate total
        $totalHarga = ($service->harga * $validated['jumlah_item']) - ($validated['diskon'] ?? 0);

        // Gabungkan tanggal dan waktu
        $tanggalTransaksi = $validated['tanggal_transaksi'].' '.$validated['waktu_transaksi'];

        // Create transaction data array
$transactionData = [
            'tanggal_transaksi' => $tanggalTransaksi,
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'nomor_whatsapp' => $validated['nomor_whatsapp'],
            'item' => $validated['item'],
            'warna' => $validated['warna'] ?? '-',
            'id_layanan' => $validated['id_layanan'] ?? null,
            'nama_layanan' => $service->nama_layanan ?? 'General',
            'harga_layanan' => $service->harga ?? 0,
            'jumlah_item' => $validated['jumlah_item'],
            'estimasi_hari' => $service->estimasi_hari ?? 3,
            'diskon' => $validated['diskon'] ?? 0,
            'total_harga' => $totalHarga,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_pembayaran' => $validated['status_pembayaran'],
            'jumlah_dibayar' => $validated['jumlah_dibayar'],
            'sisa_pembayaran' => $totalHarga - $validated['jumlah_dibayar'],
            'tanggal_estimasi_selesai' => now()->addDays(($service->estimasi_hari ?? 3)),
            'id_kasir' => Auth::id(),
            'nama_kasir' => Auth::user()->name,
            'catatan_khusus' => $validated['catatan_khusus'] ?? null,
        ];

        // Create transaction
        $transaction = Transaction::create($transactionData);

        // Send notifications (legacy)
        $this->sendTelegramNotificationMulti($transaction);
        $this->sendWhatsAppNotificationMulti($transaction);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibuat');
    }

    /**
     * Helper: Calculate jumlah dibayar based on status
     */
    private function calculateJumlahDibayar($status, $total)
    {
        switch ($status) {
            case 'lunas':
                return $total;
            case 'dp_50':
                return $total * 0.5;
            case 'dp_30':
                return $total * 0.3;
            case 'belum_bayar':
            case 'bayar_saat_ambil':
                return 0;
            default:
                return 0;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['layanan', 'kasir', 'media']);
        $profil = Profile::first();

        return view('transactions.show', compact('transaction', 'profil'));
    }

    /**
     * Upload a progress photo for a transaction.
     */
    public function uploadPhoto(Request $request, Transaction $transaction)
    {
        if (! Auth::user() || ! Auth::user()->canCreateTransactions()) {
            abort(403, 'Hanya kasir dan pemilik yang dapat mengunggah foto transaksi.');
        }

        $collection = 'transaction_progress';
        $allowedMimeTypes = Media::COLLECTIONS[$collection];
        $maxKb = (int) ceil(Media::MAX_SIZES[$collection] / 1024);

        $validated = $request->validate([
            'photo' => [
                'required',
                'file',
                'mimetypes:'.implode(',', $allowedMimeTypes),
                'max:'.$maxKb,
            ],
        ]);

        $file = $validated['photo'];
        $extension = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = (string) Str::uuid().'.'.$extension;

        // Compute checksum before storing
        $checksum = hash('sha256', file_get_contents($file->getRealPath()));

        $path = $file->storeAs("transactions/{$transaction->id}/progress", $filename, 'local');

        $transaction->media()->create([
            'collection' => $collection,
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize(),
            'disk' => 'local',
            'path' => $path,
            'visibility' => 'private',
            'checksum' => $checksum,
            'uploaded_by' => Auth::id(),
            'uploaded_at' => now(),
        ]);

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Foto progress transaksi berhasil diunggah.');
    }

    /**
     * Remove a transaction progress photo.
     */
    public function destroyPhoto(Transaction $transaction, Media $media)
    {
        if (! Auth::user() || ! Auth::user()->canCreateTransactions()) {
            abort(403, 'Hanya kasir dan pemilik yang dapat menghapus foto transaksi.');
        }

        if ($media->mediable_type !== Transaction::class || $media->mediable_id !== $transaction->id) {
            abort(404);
        }

        if ($media->collection !== 'transaction_progress') {
            abort(404);
        }

        if (Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }

        $media->delete();

        return redirect()->route('transactions.show', $transaction->id)
            ->with('success', 'Foto progress transaksi berhasil dihapus.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $service = Service::where('status_layanan', 'aktif')->get();
        $profil = Profile::first();

        return view('transactions.edit', compact('transaction', 'service', 'profil'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        // Authorization check - only kasir and pemilik can edit
        if (! Auth::user()->canCreateTransactions()) {
            abort(403, 'Hanya pemilik dan kasir yang dapat mengubah transaksi.');
        }

        $validated = $request->validate([
            'status_pekerjaan' => 'nullable|in:proses,ready,done,diambil',
            'status_pembayaran' => 'required|in:lunas,dp_50,dp_30,belum_bayar,bayar_saat_ambil',
            'jumlah_dibayar' => 'required|numeric|min:0',
            'catatan_khusus' => 'nullable|string',
            'item_status' => 'nullable|array',
            'item_status.*' => 'nullable|in:proses,ready,done',
        ]);

        DB::beginTransaction();

        try {
            $oldStatus = $transaction->status_pekerjaan;

            // Update sisa pembayaran
            $validated['sisa_pembayaran'] = $transaction->total_harga - $validated['jumlah_dibayar'];

            // Auto set status pembayaran if lunas
            if ($validated['jumlah_dibayar'] >= $transaction->total_harga) {
                $validated['status_pembayaran'] = 'lunas';
            }

            // ========================================
            // HANDLE MULTI-ITEM TRANSACTION
            // ========================================
            if ($request->has('item_status') && is_array($request->item_status)) {

                // Update setiap item status
                foreach ($request->item_status as $itemId => $itemStatus) {
                    TransactionItem::where('id', $itemId)
                        ->where('transaction_id', $transaction->id)
                        ->update([
                            'status_item' => $itemStatus,
                            'updated_at' => now(),
                        ]);
                }

                // ⬇️⬇️⬇️ AUTO-CALCULATE STATUS TRANSAKSI ⬇️⬇️⬇️
                $transaction->refresh();
                $transaction->load('items');

                $allItems = $transaction->items;
                $totalItems = $allItems->count();

                if ($totalItems > 0) {
                    $doneCount = $allItems->where('status_item', 'done')->count();
                    $readyCount = $allItems->where('status_item', 'ready')->count();

                    // Logic: Semua ready/done → transaksi ready
                    if ($doneCount === $totalItems) {
                        $validated['status_pekerjaan'] = 'done';
                        if (! $transaction->tanggal_selesai) {
                            $validated['tanggal_selesai'] = now();
                        }
                    } elseif (($readyCount + $doneCount) === $totalItems) {
                        // ⬅️ SEMUA ITEM SUDAH READY/DONE
                        $validated['status_pekerjaan'] = 'ready';
                    } else {
                        // Masih ada yang proses
                        $validated['status_pekerjaan'] = 'proses';
                    }

                    Log::info("Transaction {$transaction->id_transaksi} status updated to: {$validated['status_pekerjaan']}", [
                        'done' => $doneCount,
                        'ready' => $readyCount,
                        'total' => $totalItems,
                    ]);
                }

            } else {
                // ========================================
                // HANDLE SINGLE-ITEM TRANSACTION (Legacy)
                // ========================================
                if ($request->has('status_pekerjaan')) {
                    $validated['status_pekerjaan'] = $request->status_pekerjaan;

                    if ($validated['status_pekerjaan'] === 'done' && ! $transaction->tanggal_selesai) {
                        $validated['tanggal_selesai'] = now();
                    }

                    if ($validated['status_pekerjaan'] === 'diambil' && ! $transaction->tanggal_diambil) {
                        $validated['tanggal_diambil'] = now();
                    }
                }
            }

            // Update transaction
            $transaction->update($validated);

            DB::commit();

            // Send WhatsApp notification when status changes to 'ready'
            if ($oldStatus !== 'ready' && $validated['status_pekerjaan'] === 'ready') {
                $this->sendWhatsAppStatusUpdate($transaction, 'ready');
            }

            return redirect()->route('transactions.index')
                ->with('success', 'Transaksi berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Failed to update transaction: '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal update transaksi: '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Authorization check - only kasir and pemilik can delete
        if (! Auth::user()->canCreateTransactions()) {
            abort(403, 'Hanya pemilik dan kasir yang dapat menghapus transaksi.');
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');

    }

    /**
     * Send Telegram notification for MULTI-ITEM transaction
     */
    private function sendTelegramNotificationMulti($transaction, $itemsData = null)
    {
        $profil = Profile::first();

        $token = $profil->telegram_bot_token ?? config('services.telegram.token');
        $chatId = $profil->telegram_chat_id ?? config('services.telegram.chat_id');

        if (! $token || ! $chatId) {
            Log::info('Telegram notification skipped: token or chat_id not configured');

            return false;
        }

        try {
            $message = "🎉 *TRANSAKSI BARU*\n\n";
            $message .= "📋 *Detail Transaksi*\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━\n";
            $message .= "🆔 ID: `{$transaction->id_transaksi}`\n";
            $message .= '📅 Tanggal: '.$transaction->tanggal_transaksi->format('d/m/Y H:i')."\n\n";

            $message .= "👤 *Pelanggan*\n";
            $message .= "Nama: {$transaction->nama_pelanggan}\n";
            $message .= "WA: {$transaction->nomor_whatsapp}\n\n";

            // Tampilkan setiap item
            if ($itemsData) {
                $message .= '*Daftar Item* ('.count($itemsData)." item)\n";
                $message .= "━━━━━━━━━━━━━━━━━━━━\n";

                foreach ($itemsData as $index => $item) {
                    $message .= "\n*Item #".($index + 1)."*\n";
                    $message .= "• {$item['item_name']}\n";
                    if ($item['warna']) {
                        $message .= "• Warna: {$item['warna']}\n";
                    }
                    $message .= "• Layanan: {$item['service']->nama_layanan}\n";
                    $message .= "• Qty: {$item['qty']} x Rp ".number_format($item['service']->harga, 0, ',', '.')."\n";
                    $message .= '• Subtotal: Rp '.number_format($item['subtotal'], 0, ',', '.')."\n";
                    if ($item['catatan']) {
                        $message .= "• Catatan: {$item['catatan']}\n";
                    }
                }
                $message .= "\n";
            }

            $message .= "💰 *Pembayaran*\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━\n";
            if ($transaction->diskon > 0) {
                $subtotalBeforeDiskon = $transaction->total_harga + $transaction->diskon;
                $message .= 'Subtotal: Rp '.number_format($subtotalBeforeDiskon, 0, ',', '.')."\n";
                $message .= 'Diskon: - Rp '.number_format($transaction->diskon, 0, ',', '.')."\n";
            }
            $message .= '*Total: Rp '.number_format($transaction->total_harga, 0, ',', '.')."*\n";
            $message .= 'Dibayar: Rp '.number_format($transaction->jumlah_dibayar, 0, ',', '.')."\n";
            $message .= 'Sisa: Rp '.number_format($transaction->sisa_pembayaran, 0, ',', '.')."\n";
            $message .= 'Metode: '.ucfirst(str_replace('_', ' ', $transaction->metode_pembayaran))."\n";
            $message .= 'Status: '.ucfirst(str_replace('_', ' ', $transaction->status_pembayaran))."\n\n";

            $message .= "⏱️ *Estimasi*\n";
            $message .= 'Selesai: '.$transaction->tanggal_estimasi_selesai->format('d/m/Y')."\n";
            $message .= "({$transaction->estimasi_hari} hari kerja)\n\n";

            $message .= "👔 *Kasir*\n";
            $message .= "{$transaction->nama_kasir}\n";

            if ($transaction->catatan_khusus) {
                $message .= "\n📝 *Catatan*\n";
                $message .= "{$transaction->catatan_khusus}";
            }

            $token = $profil->telegram_bot_token ?? config('services.telegram.token');
            $chatId = $profil->telegram_chat_id ?? config('services.telegram.chat_id');

            $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);

            if ($response->successful()) {
                Log::info('Telegram multi-item notification sent for: '.$transaction->id_transaksi);

                return true;
            } else {
                Log::error('Failed to send Telegram: '.$response->body());

                return false;
            }

        } catch (\Exception $e) {
            Log::error('Telegram error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send WhatsApp notification for MULTI-ITEM transaction
     */
    private function sendWhatsAppNotificationMulti($transaction, $itemsData = null)
    {
        $profil = Profile::first();
        $whatsappToken = config('services.whatsapp.token');

        try {
            $nomorWA = preg_replace('/[^0-9]/', '', $transaction->nomor_whatsapp);
            if (substr($nomorWA, 0, 1) === '0') {
                $nomorWA = '62'.substr($nomorWA, 1);
            } elseif (substr($nomorWA, 0, 2) !== '62') {
                $nomorWA = '62'.$nomorWA;
            }

            $message = "🎉 *TERIMA KASIH ATAS PESANAN ANDA!*\n\n";
            $message .= "📋 *NOTA TRANSAKSI*\n";
            $message .= "*{$profil->nama_usaha}*\n";
            $message .= "{$profil->alamat}\n";
            $message .= "📞 {$profil->nomor_kontak}\n\n";

            $message .= "🆔 *ID Transaksi:* {$transaction->id_transaksi}\n";
            $message .= '📅 *Tanggal:* '.$transaction->tanggal_transaksi->format('d/m/Y H:i')."\n\n";

            $message .= "👤 *Pelanggan*\n";
            $message .= "Nama: {$transaction->nama_pelanggan}\n";
            $message .= "No. WA: {$transaction->nomor_whatsapp}\n\n";

            $message .= "👟 *DETAIL PESANAN*\n";
            if ($itemsData) {
                foreach ($itemsData as $index => $item) {
                    $message .= '*Item #'.($index + 1)."*\n";
                    $message .= "• {$item['item_name']}\n";
                    if ($item['warna']) {
                        $message .= "  Warna: {$item['warna']}\n";
                    }
                    $message .= "• Layanan: {$item['service']->nama_layanan}\n";
                    $message .= "• {$item['qty']} x Rp ".number_format($item['service']->harga, 0, ',', '.').' = Rp '.number_format($item['subtotal'], 0, ',', '.')."\n";
                    if ($item['catatan']) {
                        $message .= "  📝 {$item['catatan']}\n";
                    }
                    $message .= "\n";
                }
            }

            $message .= "💰 *PEMBAYARAN*\n";
            if ($transaction->diskon > 0) {
                $subtotalBeforeDiskon = $transaction->total_harga + $transaction->diskon;
                $message .= 'Subtotal: Rp '.number_format($subtotalBeforeDiskon, 0, ',', '.')."\n";
                $message .= 'Diskon: - Rp '.number_format($transaction->diskon, 0, ',', '.')."\n";
            }

            $message .= '*Total: Rp '.number_format($transaction->total_harga, 0, ',', '.')."*\n";
            $message .= 'Dibayar: Rp '.number_format($transaction->jumlah_dibayar, 0, ',', '.')."\n";

            if ($transaction->sisa_pembayaran > 0) {
                $message .= '⚠️ *Sisa: Rp '.number_format($transaction->sisa_pembayaran, 0, ',', '.')."*\n";
            } else {
                $message .= "✅ *LUNAS*\n";
            }

            $message .= "\nMetode: ".ucfirst(str_replace('_', ' ', $transaction->metode_pembayaran))."\n";
            $message .= 'Status: '.ucfirst(str_replace('_', ' ', $transaction->status_pembayaran))."\n\n";

            $message .= "⏱️ *ESTIMASI PENGERJAAN*\n";
            $message .= 'Estimasi Selesai: *'.$transaction->tanggal_estimasi_selesai->format('d/m/Y')."*\n";
            $message .= "({$transaction->estimasi_hari} hari kerja)\n\n";

            if ($transaction->catatan_khusus) {
                $message .= "📝 *Catatan:*\n";
                $message .= "{$transaction->catatan_khusus}\n\n";
            }

            $message .= "- - - - - - - - - - - - - - - - - - \n";
            $message .= "Kasir: {$transaction->nama_kasir}\n\n";
            $message .= "✨ Terima kasih telah mempercayai kami!\n";
            $message .= "Kami akan menghubungi Anda saat pesanan sudah selesai.\n\n";
            $message .= 'Simpan nota ini sebagai bukti transaksi Anda. 📱';

            $response = Http::withHeaders([
                'Authorization' => $whatsappToken,
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomorWA,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp multi-item nota sent to: '.$nomorWA);

                return true;
            } else {
                Log::error('Failed to send WhatsApp: '.$response->body());

                return false;
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send status update to customer via WhatsApp when order is ready
     */
    private function sendWhatsAppStatusUpdate($transaction, $status)
    {
        $whatsappToken = config('services.whatsapp.token');

        try {
            // Format nomor WhatsApp
            $nomorWA = preg_replace('/[^0-9]/', '', $transaction->nomor_whatsapp);
            if (substr($nomorWA, 0, 1) === '0') {
                $nomorWA = '62'.substr($nomorWA, 1);
            } elseif (substr($nomorWA, 0, 2) !== '62') {
                $nomorWA = '62'.$nomorWA;
            }

            $message = "🎉 *PESANAN ANDA SUDAH SIAP!*\n\n";
            $message .= "Halo *{$transaction->nama_pelanggan}*,\n\n";
            $message .= "Pesanan Anda sudah selesai dikerjakan dan siap diambil! 👟✨\n\n";
            $message .= "📋 *Detail Pesanan*\n";
            $message .= "🆔 ID: {$transaction->id_transaksi}\n";
            $message .= "Item: {$transaction->item}\n\n";

            if ($transaction->sisa_pembayaran > 0) {
                $message .= "💰 *Sisa Pembayaran*\n";
                $message .= 'Rp '.number_format($transaction->sisa_pembayaran, 0, ',', '.')."\n\n";
                $message .= "⚠️ Mohon selesaikan pembayaran saat pengambilan.\n\n";
            } else {
                $message .= "✅ Pembayaran: *LUNAS*\n\n";
            }

            $message .= "- - - - - - - - - - - - - - - - - - \n";
            $message .= "📍 *Alamat:*\nPanpin Shoe Treatment\nJl. Contoh No. 123, Cilacap\n\n";
            $message .= "📞 *Kontak:* 08123456789\n\n";
            $message .= "Silakan ambil pesanan Anda sesuai jam operasional.\n";
            $message .= 'Terima kasih! 🙏';

            $response = Http::withHeaders([
                'Authorization' => $whatsappToken,
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomorWA,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp status update sent to: '.$nomorWA);

                return true;
            } else {
                Log::error('Failed to send WhatsApp status update: '.$response->body());

                return false;
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp status update error: '.$e->getMessage());

            return false;
        }
    }
}
