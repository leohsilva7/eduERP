<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'partner_id' => fake()->numberBetween(1, 10),
            'name' => fake()->name(),
            'code' => fake()->unique()->shuffleString('asdfkasdfnasdfnjwefjwejawf3241'),
            'description' => fake()->text(),
            'stock_min' => fake()->numberBetween(10, 100),
            'stock_max' => fake()->numberBetween(1000, 10000),
            'stock_current' => fake()->numberBetween(101, 1000),
            'price' => 100,
            'category' => fake()->shuffleString('sdf'),
            'brand' => fake()->shuffleString(),
        ];
    }
}
