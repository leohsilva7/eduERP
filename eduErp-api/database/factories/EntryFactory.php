<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Entry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Entry>
 */
class EntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => fake()->numberBetween(1, 10),
            'date_hour' => fake()->dateTime(),
            'quantity' => fake()->numberBetween(1, 2000),
            'price' => 100,
            'reason' => fake()->text(),
            'is_outflow' => fake()->numberBetween(0, 1),

        ];
    }
}
