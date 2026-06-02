<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Prahari;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $praharis = Prahari::pluck('id')->toArray();

        if (empty($praharis)) {
            return;
        }

        $paymentTemplates = [
            ['amount' => 1000, 'status' => 'Approved'],
            ['amount' => 2000, 'status' => 'Pending'],
            ['amount' => 5000, 'status' => 'Cancelled'],
            ['amount' => 1500, 'status' => 'Approved'],
            ['amount' => 3000, 'status' => 'Pending'],
            ['amount' => 750,  'status' => 'Approved'],
            ['amount' => 4200, 'status' => 'Approved'],
            ['amount' => 1800, 'status' => 'Pending'],
            ['amount' => 2500, 'status' => 'Cancelled'],
            ['amount' => 6000, 'status' => 'Approved'],
        ];

        $records = [];

        foreach ($paymentTemplates as $index => $template) {
            $records[] = [
                'prahari_id' => $praharis[$index % count($praharis)],
                'amount_paid' => $template['amount'],
                'status' => $template['status'],
                'date' => now()->subDays($index + 1),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Payment::insert($records);
    }
}