<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_overtimes', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_overtimes', 'manager_approved')) {
                $table->boolean('manager_approved')->default(false)->after('description');
            }

            if (!Schema::hasColumn('employee_overtimes', 'manager_approved_by')) {
                $table->unsignedBigInteger('manager_approved_by')->nullable()->after('manager_approved');
            }

            if (!Schema::hasColumn('employee_overtimes', 'manager_approved_at')) {
                $table->timestamp('manager_approved_at')->nullable()->after('manager_approved_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_overtimes', function (Blueprint $table) {
            if (Schema::hasColumn('employee_overtimes', 'manager_approved_at')) {
                $table->dropColumn('manager_approved_at');
            }

            if (Schema::hasColumn('employee_overtimes', 'manager_approved_by')) {
                $table->dropColumn('manager_approved_by');
            }

            if (Schema::hasColumn('employee_overtimes', 'manager_approved')) {
                $table->dropColumn('manager_approved');
            }
        });
    }
};

