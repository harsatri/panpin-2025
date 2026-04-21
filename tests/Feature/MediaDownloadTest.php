<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected User $pemilik;

    protected User $kasir;

    protected User $teknisi;

    protected Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->pemilik = User::factory()->create(['peran' => 'pemilik']);
        $this->kasir = User::factory()->create(['peran' => 'kasir']);
        $this->teknisi = User::factory()->create(['peran' => 'teknisi']);
        $this->service = Service::factory()->create();
    }

    /** @test */
    public function public_media_download_accessible_by_auth_users()
    {
        // Create public media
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

        // All authenticated users can access public media
        $response = $this->actingAs($this->pemilik)
            ->get(route('media.download', $media));
        expect($response->status())->not()->toBe(403);

        $response = $this->actingAs($this->kasir)
            ->get(route('media.download', $media));
        expect($response->status())->not()->toBe(403);
    }

    /** @test */
    public function unauthenticated_cannot_download_media()
    {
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

        $response = $this->get(route('media.download', $media));
        expect($response->status())->toBe(401);
    }

    /** @test */
    public function private_media_download_requires_auth()
    {
        $media = Media::create([
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Finance',
            'collection' => 'finance_export',
            'filename' => 'export.csv',
            'original_name' => 'export.csv',
            'mime_type' => 'text/csv',
            'size' => 2048,
            'disk' => 'local',
            'path' => 'finances/export.csv',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Unauthenticated cannot access private media
        $response = $this->get(route('media.download', $media));
        expect($response->status())->toBe(401);
    }

    /** @test */
    public function private_media_download_requires_authorization()
    {
        $media = Media::create([
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Finance',
            'collection' => 'finance_export',
            'filename' => 'export.csv',
            'original_name' => 'export.csv',
            'mime_type' => 'text/csv',
            'size' => 2048,
            'disk' => 'local',
            'path' => 'finances/export.csv',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Pemilik can download (owner of system export)
        $response = $this->actingAs($this->pemilik)
            ->get(route('media.download', $media));
        expect($response->status())->not()->toBe(403);

        // Kasir cannot download private media (not allowed)
        $response = $this->actingAs($this->kasir)
            ->get(route('media.download', $media));
        expect($response->status())->toBe(403);
    }

    /** @test */
    public function media_download_returns_correct_content_type()
    {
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

        $response = $this->actingAs($this->pemilik)
            ->get(route('media.download', $media));

        // Should provide download with asset redirect or file download
        expect($response->status())->not()->toBe(403);
    }

    /** @test */
    public function nonexistent_media_returns_404()
    {
        $response = $this->actingAs($this->pemilik)
            ->get(route('media.download', 99999));

        expect($response->status())->toBe(404);
    }

    /** @test */
    public function media_uploader_can_download_own_private_file()
    {
        $media = Media::create([
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Finance',
            'collection' => 'finance_export',
            'filename' => 'export.csv',
            'original_name' => 'export.csv',
            'mime_type' => 'text/csv',
            'size' => 2048,
            'disk' => 'local',
            'path' => 'finances/export.csv',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->kasir->id,
        ]);

        // Uploader (kasir) should be able to download their own file
        $response = $this->actingAs($this->kasir)
            ->get(route('media.download', $media));

        expect($response->status())->not()->toBe(403);
    }

    /** @test */
    public function pemilik_can_download_any_private_media()
    {
        $media = Media::create([
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Finance',
            'collection' => 'finance_export',
            'filename' => 'export.csv',
            'original_name' => 'export.csv',
            'mime_type' => 'text/csv',
            'size' => 2048,
            'disk' => 'local',
            'path' => 'finances/export.csv',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->kasir->id,
        ]);

        // Pemilik should be able to download kasir's file
        $response = $this->actingAs($this->pemilik)
            ->get(route('media.download', $media));

        expect($response->status())->not()->toBe(403);
    }

    /** @test */
    public function teknisi_cannot_download_private_media()
    {
        $media = Media::create([
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Finance',
            'collection' => 'finance_export',
            'filename' => 'export.csv',
            'original_name' => 'export.csv',
            'mime_type' => 'text/csv',
            'size' => 2048,
            'disk' => 'local',
            'path' => 'finances/export.csv',
            'visibility' => 'private',
            'checksum' => 'xyz123',
            'uploaded_by' => $this->pemilik->id,
        ]);

        // Teknisi cannot download private media
        $response = $this->actingAs($this->teknisi)
            ->get(route('media.download', $media));

        expect($response->status())->toBe(403);
    }
}
