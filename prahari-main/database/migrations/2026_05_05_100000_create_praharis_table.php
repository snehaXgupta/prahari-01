<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('praharis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile');
            $table->enum('adhaar_status', ['Verified', 'Unverified'])->default('Unverified');
            $table->string('bank_account_number')->unique();
            $table->string('adhaar_number')->unique();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('praharis');
    }
};
