<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $hargaLayanan = $this->faker->numberBetween(50000, 200000);
        $diskon = $this->faker->numberBetween(0, 50000);
        $totalHarga = $hargaLayanan - $diskon;
        $jumlahDibayar = $this->faker->numberBetween(0, (int) $totalHarga);
        $sisaPembayaran = $totalHarga - $jumlahDibayar;

        return [
            'id_transaksi' => 'TRX'.str_pad($this->faker->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'tanggal_transaksi' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'nama_pelanggan' => $this->faker->name(),
            'nomor_whatsapp' => '62'.$this->faker->numerify('##########'),
            'item' => $this->faker->randomElement(['Nike Air Max', 'Adidas Stan Smith', 'Puma RS-X', 'New Balance 990']),
            'warna' => $this->faker->colorName(),
            'id_layanan' => \App\Models\Service::factory(),
            'nama_layanan' => $this->faker->word().' Service',
            'jumlah_item' => $this->faker->numberBetween(1, 5),
            'estimasi_hari' => $this->faker->randomElement([1, 3, 5, 7]),
            'harga_layanan' => $hargaLayanan,
            'diskon' => $diskon,
            'total_harga' => $totalHarga,
            'metode_pembayaran' => $this->faker->randomElement(['tunai', 'transfer', 'qris', 'e-wallet']),
            'status_pembayaran' => $this->faker->randomElement(['lunas', 'dp_50', 'dp_30', 'belum_bayar', 'bayar_saat_ambil']),
            'jumlah_dibayar' => $jumlahDibayar,
            'sisa_pembayaran' => $sisaPembayaran,
            'status_pekerjaan' => $this->faker->randomElement(['proses', 'ready', 'done']),
            'tanggal_estimasi_selesai' => $this->faker->dateTimeBetween('+1 days', '+30 days'),
            'id_kasir' => User::factory()->create(['peran' => 'kasir'])->id,
            'nama_kasir' => $this->faker->name(),
            'catatan_khusus' => $this->faker->sentence(),
        ];
    }
}
