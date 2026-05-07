<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->email(),
            'document' => fake()->creditCardNumber(),
            'phone_number' => fake()->phoneNumber(),
            'cep' => fake()->postcode(),
            'number' => fake()->numberBetween(1, 1000),
            'street' => fake()->streetName(),
            'state' => fake()->country(),
            'neighborhood' => fake()->streetName(),
            'is_supplier' => fake()->numberBetween(0, 1),
        ];
    }
}
