<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $types = [
            'No Helmet',
            'No Seatbelt',
            'Over Speeding',
            'Drunk Driving',
            'Using Mobile While Driving',
            'Jumping Red Light',
            'Wrong Lane Driving',
            'No Driving License',
            'Expired Insurance',
            'No Pollution Certificate',
            'Triple Riding',
            'Overloading Vehicle',
            'Driving Without Registration',
            'Illegal Parking',
            'Blocking Emergency Lane',
            'Driving on Footpath',
            'Rash Driving',
            'Unnecessary Honking',
            'Broken Signal Violation',
            'Driving Without Permit',
        ];

        $amounts = [500, 1000, 1500, 2000, 3000, 5000, 7000, 10000];

        return [
            'type' => $this->faker->unique()->randomElement($types),
            'amount' => $this->faker->randomElement($amounts),
        ];
    }
}
