<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prahari;

class PrahariSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Prahari::insert([

            [
                'name' => 'Prahari 1',
                'mobile' => '9876543210',
                'adhaar_status' => 'Verified',
                'bank_account_number' => '123456789012',
                'ifsc_code' => 'SBIN0001234',
                'adhaar_number' => '123412341234',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Prahari 2',
                'mobile' => '9123456780',
                'adhaar_status' => 'Unverified',
                'bank_account_number' => '234567890123',
                'ifsc_code' => 'HDFC0004567',
                'adhaar_number' => '234523452345',
                'status' => 'Inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Prahari 3',
                'mobile' => '9988776655',
                'adhaar_status' => 'Verified',
                'bank_account_number' => '345678901234',
                'ifsc_code' => 'ICIC0007890',
                'adhaar_number' => '345634563456',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Prahari 4',
                'mobile' => '9012345678',
                'adhaar_status' => 'Verified',
                'bank_account_number' => '456789012345',
                'ifsc_code' => 'BARB0COLLEG',
                'adhaar_number' => '456745674567',
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Prahari 5',
                'mobile' => '9090909090',
                'adhaar_status' => 'Unverified',
                'bank_account_number' => '567890123456',
                'ifsc_code' => 'PUNB0123456',
                'adhaar_number' => '567856785678',
                'status' => 'Inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}