<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Prahari;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'prahari_id' => Prahari::factory(),
            'amount_paid' => $this->faker->randomFloat(2, 500, 15000),
            'status' => $this->faker->randomElement(['Pending', 'Approved', 'Cancelled']),
            'date' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
