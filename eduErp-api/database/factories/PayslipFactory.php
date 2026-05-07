<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Payslip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payslip>
 */
class PayslipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => fake()->numberBetween(1, 10),
            'base_salary' => 1000,
            'date_reference' => fake()->date(),
            'hours_extra' => fake()->numberBetween(1, 30),
            'INSS' => 10,
            'IRRF' => 5,
            'benefits' => 20,
            'others' => 5,
            'net_salary' => 1200,
        ];
    }
}
