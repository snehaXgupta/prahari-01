<?php

namespace Database\Factories;

use App\Models\Prahari;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrahariFactory extends Factory
{
    protected $model = Prahari::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'mobile' => $this->faker->unique()->numerify('9#########'),
            'adhaar_status' => $this->faker->randomElement(['Verified', 'Unverified']),
            'bank_account_number' => $this->faker->unique()->numerify('##############'),
            'ifsc_code' => 'ABCD' . $this->faker->numerify('0######'),
            'adhaar_number' => $this->faker->unique()->numerify('############'),
            'status' => $this->faker->randomElement(['Active', 'Inactive']),
        ];
    }
}
