<?php

namespace Database\Factories;

use App\Models\Kasir;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kasir>
 */
class KasirFactory extends Factory
{
    protected $model = Kasir::class;

    public function definition(): array
    {
        return [
            'nama_kasir' => fake()->name(),
            'id_cabang' => fake()->optional()->numberBetween(1, 5),
        ];
    }
}
