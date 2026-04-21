<?php

namespace Database\Factories;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    protected $model = Media::class;

    public function definition(): array
    {
        return [
            'mediable_id' => 1,
            'mediable_type' => 'App\Models\Service',
            'collection' => 'service_gallery',
            'filename' => $this->faker->uuid().'.jpg',
            'original_name' => $this->faker->word().'.jpg',
            'mime_type' => 'image/jpeg',
            'size' => $this->faker->numberBetween(1024, 5242880),
            'disk' => 'public',
            'path' => 'services/1/gallery/'.$this->faker->uuid().'.jpg',
            'visibility' => 'public',
            'checksum' => $this->faker->sha256(),
            'uploaded_by' => User::factory()->create(['peran' => 'pemilik'])->id,
            'uploaded_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
