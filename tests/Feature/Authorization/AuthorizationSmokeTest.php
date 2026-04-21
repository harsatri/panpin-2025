<?php

namespace Tests\Feature\Authorization;

use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;

    protected User $kasir;

    protected User $teknisi;

    protected Service $service;

    protected Transaction $transaction;

    protected function setUp(): void
    {
        parent::setUp();

        // Create users with different roles
        $this->pemilik = User::factory()->create([
            'name' => 'Pemilik',
            'email' => 'pemilik@test.com',
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $this->kasir = User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@test.com',
            'peran' => 'kasir',
            'status_akun' => 'aktif',
        ]);

        $this->teknisi = User::factory()->create([
            'name' => 'Teknisi',
            'email' => 'teknisi@test.com',
            'peran' => 'teknisi',
            'status_akun' => 'aktif',
        ]);

        // Create test data directly
        $this->service = Service::create([
            'nama_layanan' => 'Test Service',
            'kategori_layanan' => 'sepatu',
            'harga' => 50000,
            'estimasi_waktu' => 'standar',
            'estimasi_hari' => 3,
            'status_layanan' => 'aktif',
        ]);

        $this->transaction = Transaction::create([
            'id_kasir' => $this->kasir->id,
            'nama_kasir' => $this->kasir->name,  // Added required field
            'nama_pelanggan' => 'Test Customer',
            'nomor_whatsapp' => '081234567890',
            'tanggal_transaksi' => now(),
            'total_harga' => 100000,
            'jumlah_dibayar' => 50000,
            'sisa_pembayaran' => 50000,
            'metode_pembayaran' => 'tunai',
            'status_pembayaran' => 'dp_50',
            'status_pekerjaan' => 'proses',
        ]);
    }

    /**
     * ===== SERVICES AUTHORIZATION TESTS =====
     */

    /** @test */
    public function teknisi_cannot_view_services()
    {
        // Teknisi trying to access services list
        $response = $this->actingAs($this->teknisi)->get(route('services.index'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function teknisi_cannot_create_service()
    {
        $response = $this->actingAs($this->teknisi)->get(route('services.create'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function kasir_can_view_services()
    {
        // Kasir should be able to view services
        $response = $this->actingAs($this->kasir)->get(route('services.index'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_view_services()
    {
        // Pemilik should be able to view services
        $response = $this->actingAs($this->pemilik)->get(route('services.index'));
        $this->assertNotEquals(403, $response->status());
    }

    /**
     * ===== FINANCE AUTHORIZATION TESTS =====
     */

    /** @test */
    public function kasir_cannot_view_finances()
    {
        $response = $this->actingAs($this->kasir)->get(route('finances.summary'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function teknisi_cannot_view_finances()
    {
        $response = $this->actingAs($this->teknisi)->get(route('finances.summary'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_view_finances()
    {
        $response = $this->actingAs($this->pemilik)->get(route('finances.summary'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function kasir_cannot_export_finances()
    {
        $response = $this->actingAs($this->kasir)->get(route('finances.export'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_export_finances()
    {
        $response = $this->actingAs($this->pemilik)->get(route('finances.export'));
        $this->assertNotEquals(403, $response->status());
    }

    /**
     * ===== TRANSACTIONS AUTHORIZATION TESTS =====
     */

    /** @test */
    public function teknisi_cannot_view_transactions()
    {
        $response = $this->actingAs($this->teknisi)->get(route('transactions.index'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function kasir_can_view_transactions()
    {
        $response = $this->actingAs($this->kasir)->get(route('transactions.index'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_view_transactions()
    {
        $response = $this->actingAs($this->pemilik)->get(route('transactions.index'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function teknisi_cannot_create_transaction()
    {
        $response = $this->actingAs($this->teknisi)->get(route('transactions.create'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function kasir_can_create_transaction()
    {
        $response = $this->actingAs($this->kasir)->get(route('transactions.create'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_create_transaction()
    {
        $response = $this->actingAs($this->pemilik)->get(route('transactions.create'));
        $this->assertNotEquals(403, $response->status());
    }

    /**
     * ===== USERS MANAGEMENT AUTHORIZATION TESTS =====
     */

    /** @test */
    public function kasir_cannot_view_users()
    {
        $response = $this->actingAs($this->kasir)->get(route('users.index'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function teknisi_cannot_view_users()
    {
        $response = $this->actingAs($this->teknisi)->get(route('users.index'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_view_users()
    {
        $response = $this->actingAs($this->pemilik)->get(route('users.index'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function kasir_cannot_create_user()
    {
        $response = $this->actingAs($this->kasir)->get(route('users.create'));
        $this->assertEquals(403, $response->status());
    }

    /** @test */
    public function pemilik_can_create_user()
    {
        $response = $this->actingAs($this->pemilik)->get(route('users.create'));
        $this->assertNotEquals(403, $response->status());
    }

    /**
     * ===== AUTHENTICATED USER CAN ACCESS PROFILE =====
     */

    /** @test */
    public function authenticated_user_can_view_profile()
    {
        $response = $this->actingAs($this->kasir)->get(route('profile'));
        $this->assertNotEquals(403, $response->status());
    }

    /** @test */
    public function authenticated_user_can_view_dashboard()
    {
        $response = $this->actingAs($this->kasir)->get(route('dashboard'));
        $this->assertNotEquals(403, $response->status());
    }
}
