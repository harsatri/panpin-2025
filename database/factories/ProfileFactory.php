<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'nama_usaha' => $this->faker->company(),
            'alamat' => $this->faker->address(),
            'nomor_kontak' => '62'.$this->faker->numerify('##########'),
            'email' => $this->faker->companyEmail(),
            'jam_operasional' => '08:00 - 17:00',
            'google_maps_url' => 'https://maps.google.com',
            'telegram_bot_token' => $this->faker->sha256(),
            'telegram_chat_id' => (string) $this->faker->numberBetween(100000, 999999999),
            'telegram_status' => 'aktif',
            'whatsapp_api_token' => $this->faker->sha256(),
            'whatsapp_status' => 'aktif',
        ];
    }
}
