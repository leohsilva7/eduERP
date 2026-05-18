<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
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
            'salary' => 1000.00,
            'birth_date' => fake()->date(),
            'hiring_date' => fake()->date(),
            'role' => fake()->shuffleString('asdfnjasnjdfjnasf2weuf'),
            'phone_number' => fake()->phoneNumber(),
            'cep' => fake()->postcode(),
            'number' => fake()->numberBetween(1, 1000),
            'complement' => 'Casa',
            'street' => fake()->streetName(),
            'neighborhood' => fake()->streetName(),
            'state' => fake()->shuffleString('sdfasdjfasndf'),
        ];
    }
}
