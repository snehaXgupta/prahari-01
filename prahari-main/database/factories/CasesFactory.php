<?php

namespace Database\Factories;

use App\Models\Cases;
use App\Models\Prahari;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cases>
 */
class CasesFactory extends Factory
{
    protected $model = Cases::class;

    public function definition(): array
    {
        $statuses = ['Open', 'In Progress', 'Closed'];
        $locations = [
            'Hazratganj', 'Alambagh', 'Gomti Nagar', 'Charbagh',
            'Indira Nagar', 'Aminabad', 'Aliganj', 'Mahanagar',
            'Chowk', 'Vikas Nagar', 'Talkatora', 'Kalyanpur',
            'Nawabganj', 'Mawaiyya', 'Sultanpur', 'Kaiserbagh',
        ];

        return [
            'prahari_id' => Prahari::factory(),
            'category_id' => Category::factory(),
            'location' => $this->faker->randomElement($locations),
            'evidence_file' => 'evidence_' . $this->faker->unique()->numberBetween(1, 100) . '.jpg',
            'status' => $this->faker->randomElement($statuses),
            'violation_datetime' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
