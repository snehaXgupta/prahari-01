<?php

namespace Database\Factories;

use App\Models\Challan;
use App\Models\Cases;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Challan>
 */
class ChallanFactory extends Factory
{
    protected $model = Challan::class;

    public function definition(): array
    {
        return [
            'case_id' => Cases::factory(),
            'prahari_id' => function (array $attributes) {
                return Cases::find($attributes['case_id'])->prahari_id;
            },
            'category_id' => function (array $attributes) {
                return Cases::find($attributes['case_id'])->category_id;
            },
            'vehicle_number' => $this->faker->regexify('UP32[A-Z]{2}[0-9]{4}'),
            'fine_amount' => function (array $attributes) {
                $category = Category::find($attributes['category_id']);
                return $category ? $category->amount : $this->faker->numberBetween(500, 10000);
            },
            'status' => $this->faker->randomElement(['Paid', 'Pending', 'Cancelled']),
            'date' => $this->faker->dateTimeBetween('-15 days', 'now'),
        ];
    }
}
