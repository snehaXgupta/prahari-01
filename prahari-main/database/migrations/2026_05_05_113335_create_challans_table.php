<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('challans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prahari_id')->constrained()->onDelete('cascade');
            $table->foreignId('case_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade'); //vehical no. fine amount
            $table->string('vehicle_number'); 
            $table->string('fine_amount');
            $table->enum('status',['Paid','Pending', 'Cancelled'])->default('Pending');
            $table->dateTime('date');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('challans');
    }
};
