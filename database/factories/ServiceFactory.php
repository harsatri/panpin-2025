<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'nama_layanan' => $this->faker->word().' Service',
            'kategori_layanan' => $this->faker->randomElement(['sepatu', 'sandal', 'tas']),
            'deskripsi' => $this->faker->paragraph(),
            'harga' => $this->faker->numberBetween(10000, 500000),
            'estimasi_waktu' => $this->faker->randomElement(['standar', 'express']),
            'estimasi_hari' => $this->faker->randomElement([1, 3]),
            'status_layanan' => 'aktif',
        ];
    }
}
