<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Challan;
use App\Models\Cases;
use Carbon\Carbon;

class ChallanSeeder extends Seeder
{
    public function run(): void
    {
        $cases = Cases::with(['category', 'prahari'])->get();

        if ($cases->isEmpty()) {
            return;
        }

        $statuses = ['Paid', 'Pending', 'Cancelled'];
        $challans = [];

        foreach ($cases as $index => $case) {
            $challans[] = [
                'prahari_id' => $case->prahari_id,
                'case_id' => $case->id,
                'category_id' => $case->category_id,
                'vehicle_number' => $this->generateVehicleNumber(),
                'fine_amount' => $case->category->amount,
                'status' => $statuses[array_rand($statuses)],
                'date' => now()->subDays(rand(1, 10)),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Challan::insert($challans);
    }

    private function generateVehicleNumber()
    {
        return 'UP32' . chr(rand(65, 90)) . chr(rand(65, 90)) . rand(1000, 9999);
    }
}