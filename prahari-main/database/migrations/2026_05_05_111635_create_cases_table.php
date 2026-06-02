<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prahari_id')->constrained('praharis')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('location');
            $table->string('evidence_file');
            $table->enum('status', ['Open', 'In Progress', 'Closed'])->default('Open');
            $table->dateTime('violation_datetime');
            $table->timestamps();
        });
    }

    // Reverse the migrations.
    
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
