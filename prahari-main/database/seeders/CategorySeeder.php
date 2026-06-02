<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['type' => 'No Helmet', 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'No Seatbelt', 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Over Speeding', 'amount' => 2000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Drunk Driving', 'amount' => 10000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Using Mobile While Driving', 'amount' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Jumping Red Light', 'amount' => 3000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Wrong Lane Driving', 'amount' => 1500, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'No Driving License', 'amount' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Expired Insurance', 'amount' => 2000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'No Pollution Certificate', 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Triple Riding', 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Overloading Vehicle', 'amount' => 3000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Driving Without Registration', 'amount' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Illegal Parking', 'amount' => 500, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Blocking Emergency Lane', 'amount' => 2000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Driving on Footpath', 'amount' => 1500, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Rash Driving', 'amount' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Unnecessary Honking', 'amount' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Broken Signal Violation', 'amount' => 2000, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Driving Without Permit', 'amount' => 7000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}