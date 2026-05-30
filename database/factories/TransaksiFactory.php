<?php

namespace Database\Factories;

use App\Models\Kasir;
use App\Models\Member;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaksi>
 */
class TransaksiFactory extends Factory
{
    protected $model = Transaksi::class;

    public function definition(): array
    {
        return [
            'no_bon' => 'TRX-'.now()->format('Ymd').'-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'tanggal_waktu' => fake()->dateTimeBetween('-30 days'),
            'id_kasir' => Kasir::factory(),
            'id_member' => fake()->boolean(70) ? Member::factory() : null,
            'voucher' => 0,
            'ppn' => 0,
            'total_bayar' => 0,
            'uang_tunai' => 0,
            'kembalian' => 0,
            'poin_transaksi' => 0,
        ];
    }
}
