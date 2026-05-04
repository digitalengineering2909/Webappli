<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            if (!Schema::hasColumn('salary_type_employee', 'amount_type')) {
                $table->string('amount_type', 10)->nullable()->after('amount')->default('total'); // 'basic' or 'total'
            }
        });
    }

    public function down(): void
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            if (Schema::hasColumn('salary_type_employee', 'amount_type')) {
                $table->dropColumn('amount_type');
            }
        });
    }
};
