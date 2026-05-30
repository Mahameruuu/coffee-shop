<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'nama_menu' => fake()->unique()->words(2, true),
            'harga' => fake()->numberBetween(18000, 55000),
        ];
    }
}
