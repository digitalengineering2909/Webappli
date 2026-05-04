<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_type_employee', 'effective_month')) {
                $table->date('effective_month')->nullable()->after('amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            if (Schema::hasColumn('salary_type_employee', 'effective_month')) {
                $table->dropColumn('effective_month');
            }
        });
    }
};

