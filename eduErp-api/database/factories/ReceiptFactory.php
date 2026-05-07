<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Receipt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Receipt>
 */
class ReceiptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sale_id' => fake()->numberBetween(1, 10),
            'price' => 100,
            'description' => fake()->text(),
            'date' => fake()->date(),
        ];
    }
}
