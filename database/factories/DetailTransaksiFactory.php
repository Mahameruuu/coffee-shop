<?php

namespace Database\Factories;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailTransaksi>
 */
class DetailTransaksiFactory extends Factory
{
    protected $model = DetailTransaksi::class;

    public function definition(): array
    {
        $qty = fake()->numberBetween(1, 4);
        $harga = fake()->numberBetween(18000, 55000);
        $diskon = fake()->randomElement([0, 0, 2000, 5000]);

        return [
            'id_transaksi' => Transaksi::factory(),
            'id_menu' => Menu::factory(),
            'qty' => $qty,
            'harga_satuan' => $harga,
            'subtotal' => ($qty * $harga) - $diskon,
            'diskon' => $diskon,
        ];
    }
}
