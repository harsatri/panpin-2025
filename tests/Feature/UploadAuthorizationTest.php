<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Profile;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;

    protected User $kasir;

    protected User $teknisi;

    protected Service $service;

    protected Transaction $transaction;

    protected Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        // Create test users
        $this->pemilik = User::factory()->create(['peran' => 'pemilik']);
        $this->kasir = User::factory()->create(['peran' => 'kasir']);
        $this->teknisi = User::factory()->create(['peran' => 'teknisi']);

        // Create test resources
        $this->service = Service::factory()->create();
        $this->transaction = Transaction::factory()->create();
        $this->profile = Profile::factory()->create();
    }

    /** @test */
    public function service_image_upload_only_pemilik_allowed()
    {
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);

        // Pemilik CAN upload
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Redirect after success

        // Kasir CANNOT upload
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);
        $response = $this->actingAs($this->kasir)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(403); // Forbidden

        // Teknisi CANNOT upload
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);
        $response = $this->actingAs($this->teknisi)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(403); // Forbidden
    }

    /** @test */
    public function service_image_delete_only_pemilik_allowed()
    {
        // Create a media for deletion testing
        $media = Media::create([
            'mediable_id' => $this->service->id,
            'mediable_type' => Service::class,
            'collection' => 'service_gallery',
            'filename' => 'test.jpg',
            'original_name' => 'test.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
            'disk' => 'public',
            'path' => 'services/1/gallery/test.jpg',
            'visibility' => 'public',
            'checksum' => 'abc123',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Pemilik CAN delete
        $response = $this->actingAs($this->pemilik)
            ->delete(route('services.images.destroy', [$this->service, $media]));
        expect($response->status())->toBe(302);

        // Create another media for kasir test
        $media = Media::create([
            'mediable_id' => $this->service->id,
            'mediable_type' => Service::class,
            'collection' => 'service_gallery',
            'filename' => 'test2.jpg',
            'original_name' => 'test2.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
            'disk' => 'public',
            'path' => 'services/1/gallery/test2.jpg',
            'visibility' => 'public',
            'checksum' => 'abc124',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Kasir CANNOT delete
        $response = $this->actingAs($this->kasir)
            ->delete(route('services.images.destroy', [$this->service, $media]));
        expect($response->status())->toBe(403);
    }

    /** @test */
    public function transaction_photo_upload_kasir_and_pemilik_allowed()
    {
        // ✅ FRESH TRANSACTION PER TEST CASE - fixes state pollution

        // Kasir CAN upload (use setUp transaction to avoid id_kasir FK issues)
        $fileKasir = UploadedFile::fake()->image('kasir-transaction.jpg', 100, 100);
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $fileKasir]);
        expect($response->status())->toBe(302);
        expect(Media::where('mediable_id', $this->transaction->id)->count())->toBe(1);

        // Pemilik CAN upload (use same transaction)
        $filePemilik = UploadedFile::fake()->image('pemilik-transaction.jpg', 100, 100);
        $response = $this->actingAs($this->pemilik)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $filePemilik]);
        expect($response->status())->toBe(302);
        expect(Media::where('mediable_id', $this->transaction->id)->count())->toBe(2);

        // Teknisi CANNOT upload (new transaction)
        $teknisiTransaction = Transaction::factory()->create(['id_kasir' => $this->teknisi->id]);
        $fileTeknisi = UploadedFile::fake()->image('teknisi-transaction.jpg', 100, 100);
        $response = $this->actingAs($this->teknisi)
            ->post(route('transactions.photos.store', $teknisiTransaction), ['photo' => $fileTeknisi]);
        expect($response->status())->toBe(403);
        expect(Media::where('mediable_id', $teknisiTransaction->id)->count())->toBe(0);
    }

    /** @test */
    public function transaction_photo_delete_kasir_and_pemilik_allowed()
    {
        $media = Media::create([
            'mediable_id' => $this->transaction->id,
            'mediable_type' => Transaction::class,
            'collection' => 'transaction_progress',
            'filename' => 'txn.jpg',
            'original_name' => 'txn.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
            'disk' => 'local',
            'path' => 'transactions/1/progress/txn.jpg',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->kasir->id,
        ]);

        // Kasir CAN delete
        $response = $this->actingAs($this->kasir)
            ->delete(route('transactions.photos.destroy', [$this->transaction, $media]));
        expect($response->status())->toBe(302);

        // Create another for pemilik test
        $media = Media::create([
            'mediable_id' => $this->transaction->id,
            'mediable_type' => Transaction::class,
            'collection' => 'transaction_progress',
            'filename' => 'txn2.jpg',
            'original_name' => 'txn2.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1024,
            'disk' => 'local',
            'path' => 'transactions/1/progress/txn2.jpg',
            'visibility' => 'private',
            'checksum' => 'xyz124',
            'uploaded_by' => $this->kasir->id,
        ]);

        // Teknisi CANNOT delete
        $response = $this->actingAs($this->teknisi)
            ->delete(route('transactions.photos.destroy', [$this->transaction, $media]));
        expect($response->status())->toBe(403);
    }

    /** @test */
    public function profile_logo_upload_only_pemilik_allowed()
    {
        $file = UploadedFile::fake()->image('logo.png', 100, 100);

        // Pemilik CAN upload
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302);

        // Kasir CANNOT upload
        $file = UploadedFile::fake()->image('logo.png', 100, 100);
        $response = $this->actingAs($this->kasir)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(403);

        // Teknisi CANNOT upload
        $file = UploadedFile::fake()->image('logo.png', 100, 100);
        $response = $this->actingAs($this->teknisi)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(403);
    }

    /** @test */
    public function profile_logo_delete_only_pemilik_allowed()
    {
        $media = Media::create([
            'mediable_id' => $this->profile->id,
            'mediable_type' => Profile::class,
            'collection' => 'brand_logo',
            'filename' => 'logo.png',
            'original_name' => 'logo.png',
            'mime_type' => 'image/png',
            'size' => 2048,
            'disk' => 'public',
            'path' => 'profiles/1/logo/logo.png',
            'visibility' => 'public',
            'checksum' => 'logo123',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Pemilik CAN delete
        $response = $this->actingAs($this->pemilik)
            ->delete(route('profile.logo.destroy', $media));
        expect($response->status())->toBe(302);

        // Create another for kasir test
        $media = Media::create([
            'mediable_id' => $this->profile->id,
            'mediable_type' => Profile::class,
            'collection' => 'brand_logo',
            'filename' => 'logo2.png',
            'original_name' => 'logo2.png',
            'mime_type' => 'image/png',
            'size' => 2048,
            'disk' => 'public',
            'path' => 'profiles/1/logo/logo2.png',
            'visibility' => 'public',
            'checksum' => 'logo124',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Kasir CANNOT delete
        $response = $this->actingAs($this->kasir)
            ->delete(route('profile.logo.destroy', $media));
        expect($response->status())->toBe(403);
    }

    /** @test */
    public function finance_export_only_pemilik_allowed()
    {
        // Pemilik CAN access export
        $response = $this->actingAs($this->pemilik)
            ->get(route('finances.export'));
        expect($response->status())->not()->toBe(403);

        // Kasir CANNOT access export
        $response = $this->actingAs($this->kasir)
            ->get(route('finances.export'));
        expect($response->status())->toBe(403);

        // Teknisi CANNOT access export
        $response = $this->actingAs($this->teknisi)
            ->get(route('finances.export'));
        expect($response->status())->toBe(403);
    }
}
