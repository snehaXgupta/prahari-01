<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cases;
use App\Models\Prahari;
use App\Models\Category;
use Carbon\Carbon;

class CasesSeeder extends Seeder
{
    public function run(): void
    {
        $praharis = Prahari::pluck('id')->toArray();
        $categories = Category::pluck('id')->toArray();

        if (empty($praharis) || empty($categories)) {
            return;
        }

        $statuses = ['Open', 'In Progress', 'Closed'];

        $locations = [
            'Hazratganj', 'Alambagh', 'Gomti Nagar', 'Charbagh',
            'Indira Nagar', 'Aminabad', 'Aliganj', 'Mahanagar',
            'Chowk', 'Vikas Nagar', 'Mawaiyya', 'Sultanpur',
            'Kaiserbagh', 'Rajajipuram', 'Mahanagar Extension',
        ];

        $cases = [];

        for ($i = 0; $i < 10; $i++) {
            $cases[] = [
                'prahari_id' => $praharis[array_rand($praharis)],
                'category_id' => $categories[array_rand($categories)],
                'location' => $locations[$i],
                'evidence_file' => 'evidence_' . ($i + 1) . '.jpg',
                'status' => $statuses[array_rand($statuses)],
                'violation_datetime' => now()->subDays(rand(1, 15)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Cases::insert($cases);
    }
}