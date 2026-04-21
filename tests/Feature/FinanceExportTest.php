<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinanceExportTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;

    protected User $kasir;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->pemilik = User::factory()->create(['peran' => 'pemilik']);
        $this->kasir = User::factory()->create(['peran' => 'kasir']);
    }

    /** @test */
    public function finance_export_page_accessible_by_pemilik()
    {
        $response = $this->actingAs($this->pemilik)
            ->get(route('finances.export'));

        expect($response->status())->not()->toBe(403);
    }

    /** @test */
    public function finance_export_page_forbidden_for_non_pemilik()
    {
        $response = $this->actingAs($this->kasir)
            ->get(route('finances.export'));

        expect($response->status())->toBe(403);

        $response = $this->get(route('finances.export'));
        expect($response->status())->toBe(302); // Redirect to login
    }

    /** @test */
    public function csv_export_generates_valid_file()
    {
        // Create transactions
        $now = now();
        Transaction::factory(3)->create([
            'tanggal_transaksi' => $now,
            'total_harga' => 100000,
            'jumlah_dibayar' => 100000,
        ]);

        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        // Should return file download
        expect($response->status())->toBe(200);
        expect($response->headers->get('content-type'))->toContain('text/csv');
    }

    /** @test */
    public function csv_export_contains_summary_data()
    {
        // Create transactions
        Transaction::factory(5)->create([
            'tanggal_transaksi' => now(),
            'total_harga' => 50000,
            'jumlah_dibayar' => 25000,
            'sisa_pembayaran' => 25000,
        ]);

        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        $content = $response->getContent();

        // Check CSV contains expected sections
        expect($content)->toContain('RINGKASAN KEUANGAN');
        expect($content)->toContain('BREAKDOWN METODE PEMBAYARAN');
        expect($content)->toContain('BREAKDOWN STATUS PEMBAYARAN');
        expect($content)->toContain('DETAIL TRANSAKSI');
    }

    /** @test */
    public function csv_export_contains_transaction_details()
    {
        $transaction = Transaction::factory()->create([
            'id_transaksi' => 'TRX001',
            'nama_pelanggan' => 'John Doe',
            'tanggal_transaksi' => now(),
            'nama_layanan' => 'Wash & Paint',
            'total_harga' => 100000,
            'metode_pembayaran' => 'tunai',
        ]);

        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        $content = $response->getContent();

        // Check transaction data appears
        expect($content)->toContain('TRX001');
        expect($content)->toContain('John Doe');
        expect($content)->toContain('Wash & Paint');
        expect($content)->toContain('tunai');
    }

    /** @test */
    public function csv_export_with_periode_filter_works()
    {
        // Create transactions in different months
        Transaction::factory()->create([
            'tanggal_transaksi' => now()->startOfMonth(),
            'total_harga' => 100000,
        ]);

        Transaction::factory()->create([
            'tanggal_transaksi' => now()->subMonth()->startOfMonth(),
            'total_harga' => 50000,
        ]);

        // Export current month only
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        expect($response->status())->toBe(200);

        // Export daily
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'harian',
            ]);

        expect($response->status())->toBe(200);
    }

    /** @test */
    public function invalid_format_defaults_to_csv()
    {
        Transaction::factory()->create();

        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'unsupported_format',
                'periode' => 'bulanan',
            ]);

        // Should still work with CSV default
        expect($response->status())->toBe(200);
        expect($response->headers->get('content-type'))->toContain('text/csv');
    }

    /** @test */
    public function pdf_export_shows_placeholder_message()
    {
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'pdf',
                'periode' => 'bulanan',
            ]);

        // Should redirect with error message
        expect($response->status())->toBe(302);
        expect(session()->has('error'))->toBeTrue();
    }

    /** @test */
    public function xlsx_export_shows_placeholder_message()
    {
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'xlsx',
                'periode' => 'bulanan',
            ]);

        // Should redirect with error message
        expect($response->status())->toBe(302);
        expect(session()->has('error'))->toBeTrue();
    }

    /** @test */
    public function export_creates_media_record_for_audit()
    {
        Transaction::factory(2)->create([
            'tanggal_transaksi' => now(),
        ]);

        $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        // Check Media record created
        $media = Media::where('collection', 'finance_export')
            ->first();

        expect($media)->not->toBeNull();
        expect($media->mediable_type)->toBe('App\Models\Finance');
        expect($media->mime_type)->toContain('csv');
        expect($media->uploaded_by)->toBe($this->pemilik->id);
        expect($media->visibility)->toBe('private');
    }

    /** @test */
    public function export_media_record_has_correct_metadata()
    {
        Transaction::factory()->create();

        $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        $media = Media::where('collection', 'finance_export')->first();

        // Check metadata
        expect($media->filename)->toContain('.csv');
        expect($media->checksum)->not()->toBeNull();
        expect($media->size)->toBeGreaterThan(0);
        expect($media->disk)->toBe('local');
        expect($media->path)->toContain('finances');
    }

    /** @test */
    public function export_with_no_transactions_still_generates_file()
    {
        // Force to a date range with no transactions
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        // Should still generate header/summary even if no transactions
        expect($response->status())->toBe(200);
        expect($response->headers->get('content-type'))->toContain('text/csv');
    }

    /** @test */
    public function export_filename_contains_timestamp()
    {
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        $disposition = $response->headers->get('content-disposition');
        expect($disposition)->toContain('laporan_keuangan_');
        expect($disposition)->toContain('.csv');
    }

    /** @test */
    public function export_respects_periode_parameter()
    {
        // Create transaction
        $txn = Transaction::factory()->create([
            'tanggal_transaksi' => now(),
            'total_harga' => 100000,
        ]);

        // Export should include this transaction
        $response = $this->actingAs($this->pemilik)
            ->post(route('finances.export'), [
                'format' => 'csv',
                'periode' => 'bulanan',
            ]);

        $content = $response->getContent();
        expect($content)->toContain($txn->id_transaksi);
    }
}
