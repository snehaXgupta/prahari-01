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
        Schema::table('cases', function (Blueprint $table) {
            $table->string('case_uid')->unique()->nullable()->after('id');
        });

        Schema::table('praharis', function (Blueprint $table) {
            $table->string('prahari_uid')->unique()->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->dropColumn('case_uid');
        });

        Schema::table('praharis', function (Blueprint $table) {
            $table->dropColumn('prahari_uid');
        });
    }
};
