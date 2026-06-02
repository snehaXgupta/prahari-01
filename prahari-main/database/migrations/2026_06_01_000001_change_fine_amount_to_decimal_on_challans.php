<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * fine_amount was declared as a string. PostgreSQL refuses SUM() on a
     * varchar (the reports page does Challan::sum('fine_amount')), so convert
     * it to a numeric column. Postgres requires an explicit USING cast.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE challans ALTER COLUMN fine_amount TYPE DECIMAL(10,2) USING fine_amount::decimal');
        } else {
            Schema::table('challans', function (Blueprint $table) {
                $table->decimal('fine_amount', 10, 2)->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE challans ALTER COLUMN fine_amount TYPE VARCHAR(255) USING fine_amount::varchar');
        } else {
            Schema::table('challans', function (Blueprint $table) {
                $table->string('fine_amount')->change();
            });
        }
    }
};
