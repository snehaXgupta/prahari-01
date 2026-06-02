<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Seed a default admin account so the app is usable immediately after
     * deploy. Guarded so it is only inserted once.
     */
    public function up(): void
    {
        if (DB::table('users')->where('email', 'admin@prahari.com')->exists()) {
            return;
        }

        DB::table('users')->insert([
            'name' => 'Administrator',
            'email' => 'admin@prahari.com',
            'phone' => '9999999999',
            'role' => 'admin',
            'password' => Hash::make('Admin@12345'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'admin@prahari.com')->delete();
    }
};
