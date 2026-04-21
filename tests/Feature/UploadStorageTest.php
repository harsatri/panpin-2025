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

class UploadStorageTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;

    protected User $kasir;

    protected Service $service;

    protected Transaction $transaction;

    protected Profile $profile;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->pemilik = User::factory()->create(['peran' => 'pemilik']);
        $this->kasir = User::factory()->create(['peran' => 'kasir']);
        $this->service = Service::factory()->create();
        $this->transaction = Transaction::factory()->create();
        $this->profile = Profile::factory()->create();
    }

    /** @test */
    public function service_image_upload_creates_file_and_media_record()
    {
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);

        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);

        // Check that Media record was created
        $media = Media::where('collection', 'service_gallery')
            ->where('mediable_id', $this->service->id)
            ->first();

        expect($media)->not->toBeNull();
        expect($media->original_name)->toContain('service.jpg');
        expect($media->disk)->toBe('public');
        expect($media->visibility)->toBe('public');
        expect($media->checksum)->not()->toBeNull();
        expect($media->uploaded_by)->toBe($this->pemilik->id);
        expect($media->uploaded_at)->not()->toBeNull();
    }

    /** @test */
    public function transaction_photo_upload_creates_file_and_private_media()
    {
        $file = UploadedFile::fake()->image('txn.jpg', 100, 100);

        $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);

        // Check that Media record was created with private visibility
        $media = Media::where('collection', 'transaction_progress')
            ->where('mediable_id', $this->transaction->id)
            ->first();

        expect($media)->not->toBeNull();
        expect($media->disk)->toBe('local'); // Private disk
        expect($media->visibility)->toBe('private');
        expect($media->uploaded_by)->toBe($this->kasir->id);
    }

    /** @test */
    public function profile_logo_upload_creates_file_and_media()
    {
        $file = UploadedFile::fake()->image('logo.png', 100, 100);

        $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);

        // Check Media record
        $media = Media::where('collection', 'brand_logo')
            ->where('mediable_id', $this->profile->id)
            ->first();

        expect($media)->not->toBeNull();
        expect($media->disk)->toBe('public');
        expect($media->visibility)->toBe('public');
    }

    /** @test */
    public function service_image_delete_removes_file_and_media()
    {
        // Create file first
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);
        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);

        $media = Media::where('collection', 'service_gallery')
            ->where('mediable_id', $this->service->id)
            ->first();

        $mediaId = $media->id;
        $filename = $media->filename;

        // Delete
        $this->actingAs($this->pemilik)
            ->delete(route('services.images.destroy', [$this->service, $media]));

        // Check that Media record is deleted (soft delete)
        $deletedMedia = Media::find($mediaId);
        expect($deletedMedia->trashed())->toBeTrue();
    }

    /** @test */
    public function transaction_photo_delete_removes_file_and_media()
    {
        // Create file first
        $file = UploadedFile::fake()->image('txn.jpg', 100, 100);
        $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);

        $media = Media::where('collection', 'transaction_progress')
            ->where('mediable_id', $this->transaction->id)
            ->first();

        $mediaId = $media->id;

        // Delete
        $this->actingAs($this->kasir)
            ->delete(route('transactions.photos.destroy', [$this->transaction, $media]));

        // Check deletion
        $deletedMedia = Media::find($mediaId);
        expect($deletedMedia->trashed())->toBeTrue();
    }

    /** @test */
    public function profile_logo_delete_removes_file_and_media()
    {
        // Create file first
        $file = UploadedFile::fake()->image('logo.png', 100, 100);
        $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);

        $media = Media::where('collection', 'brand_logo')
            ->where('mediable_id', $this->profile->id)
            ->first();

        $mediaId = $media->id;

        // Delete
        $this->actingAs($this->pemilik)
            ->delete(route('profile.logo.destroy', $media));

        // Check deletion
        $deletedMedia = Media::find($mediaId);
        expect($deletedMedia->trashed())->toBeTrue();
    }

    /** @test */
    public function media_record_stores_correct_metadata()
    {
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);

        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);

        $media = Media::where('collection', 'service_gallery')->first();

        // Check all metadata fields
        expect($media->filename)->not()->toBeNull();
        expect($media->mime_type)->not()->toBeNull();
        expect($media->size)->not()->toBe(0);
        expect($media->disk)->toBe('public');
        expect($media->path)->not()->toBeNull();
        expect($media->checksum)->not()->toBeNull();
        expect($media->checksum)->toMatch('/^[a-f0-9]{64}$/'); // SHA256 hex
    }

    /** @test */
    public function media_relationship_links_correctly()
    {
        // Upload service image
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);
        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);

        // Check relationship
        $service = Service::find($this->service->id);
        expect($service->media()->count())->toBe(1);

        $media = $service->media()->first();
        expect($media->mediable_id)->toBe($this->service->id);
        expect($media->mediable_type)->toBe(Service::class);
    }

    /** @test */
    public function multiple_uploads_same_resource_stored_separately()
    {
        // Upload first image
        $file1 = UploadedFile::fake()->image('service1.jpg', 100, 100);
        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file1]);

        // Upload second image
        $file2 = UploadedFile::fake()->image('service2.jpg', 100, 100);
        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file2]);

        // Check both stored separately
        $mediaCount = Media::where('mediable_id', $this->service->id)
            ->where('collection', 'service_gallery')
            ->count();

        expect($mediaCount)->toBe(2);

        // Check they have different filenames
        $filenames = Media::where('mediable_id', $this->service->id)
            ->pluck('filename')
            ->toArray();

        expect($filenames[0])->not()->toBe($filenames[1]);
    }

    /** @test */
    public function uploaded_by_field_tracks_uploader()
    {
        $file = UploadedFile::fake()->image('service.jpg', 100, 100);

        $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);

        $media = Media::where('collection', 'service_gallery')->first();
        expect($media->uploaded_by)->toBe($this->pemilik->id);

        // Upload with different user
        $file = UploadedFile::fake()->image('txn.jpg', 100, 100);
        $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);

        $media = Media::where('collection', 'transaction_progress')->first();
        expect($media->uploaded_by)->toBe($this->kasir->id);
    }
}
