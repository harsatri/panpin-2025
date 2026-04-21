<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadValidationTest extends TestCase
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
    public function service_image_accepts_only_allowed_mimetypes()
    {
        // JPG allowed
        $file = UploadedFile::fake()->image('service.jpg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Success

        // PNG allowed
        $file = UploadedFile::fake()->image('service.png');
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Success

        // PDF NOT allowed for service images
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
        expect(session()->has('errors'))->toBeTrue();
    }

    /** @test */
    public function service_image_respects_max_file_size()
    {
        // 5MB is max for service_gallery
        // Create file under limit (4MB)
        $file = UploadedFile::fake()->create('large.jpg', 4000, 'image/jpeg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Success

        // Create file over limit (6MB)
        $file = UploadedFile::fake()->create('toobig.jpg', 6000, 'image/jpeg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
        expect(session()->has('errors'))->toBeTrue();
    }

    /** @test */
    public function transaction_photo_accepts_only_jpg_png()
    {
        // JPG allowed
        $file = UploadedFile::fake()->image('txn.jpg');
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);
        expect($response->status())->toBe(302); // Success

        // PNG allowed
        $file = UploadedFile::fake()->image('txn.png');
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);
        expect($response->status())->toBe(302); // Success

        // WEBP NOT allowed for transaction photos
        $file = UploadedFile::fake()->image('txn.webp');
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
    }

    /** @test */
    public function transaction_photo_respects_3mb_limit()
    {
        // 2MB under limit - should pass
        $file = UploadedFile::fake()->create('txn.jpg', 2000, 'image/jpeg');
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);
        expect($response->status())->toBe(302); // Success

        // 4MB over limit - should fail
        $file = UploadedFile::fake()->create('txn_big.jpg', 4000, 'image/jpeg');
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), ['photo' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
        expect(session()->has('errors'))->toBeTrue();
    }

    /** @test */
    public function profile_logo_accepts_jpg_png_svg()
    {
        // JPG allowed
        $file = UploadedFile::fake()->image('logo.jpg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302);

        // PNG allowed
        $file = UploadedFile::fake()->image('logo.png');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302);

        // SVG allowed
        $file = UploadedFile::fake()->create('logo.svg', 50, 'image/svg+xml');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302);

        // WEBP NOT allowed
        $file = UploadedFile::fake()->image('logo.webp');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
    }

    /** @test */
    public function profile_logo_respects_2mb_limit()
    {
        // 1.5MB under limit - should pass
        $file = UploadedFile::fake()->create('logo.jpg', 1500, 'image/jpeg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302);

        // 3MB over limit - should fail
        $file = UploadedFile::fake()->create('logo_big.jpg', 3000, 'image/jpeg');
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), ['logo' => $file]);
        expect($response->status())->toBe(302); // Redirect with error
        expect(session()->has('errors'))->toBeTrue();
    }

    /** @test */
    public function missing_file_validation_fails()
    {
        // Missing image parameter for service
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), []);
        expect($response->status())->toBe(302);
        expect(session()->has('errors'))->toBeTrue();

        // Missing photo parameter for transaction
        $response = $this->actingAs($this->kasir)
            ->post(route('transactions.photos.store', $this->transaction), []);
        expect($response->status())->toBe(302);
        expect(session()->has('errors'))->toBeTrue();

        // Missing logo parameter for profile
        $response = $this->actingAs($this->pemilik)
            ->post(route('profile.logo.store'), []);
        expect($response->status())->toBe(302);
        expect(session()->has('errors'))->toBeTrue();
    }

    /** @test */
    public function non_file_input_validation_fails()
    {
        // String instead of file
        $response = $this->actingAs($this->pemilik)
            ->post(route('services.images.store', $this->service), ['image' => 'not-a-file']);
        expect($response->status())->toBe(302);
        expect(session()->has('errors'))->toBeTrue();
    }
}
