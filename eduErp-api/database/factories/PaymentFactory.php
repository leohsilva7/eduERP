<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payslip_id' => 1,
            'payment_date' => fake()->date(),
            'expires_date' => fake()->date(),
            'price' => 1000,
            'description' => fake()->text(),
            'status' => PaymentStatus::PENDING,
        ];
    }
}
