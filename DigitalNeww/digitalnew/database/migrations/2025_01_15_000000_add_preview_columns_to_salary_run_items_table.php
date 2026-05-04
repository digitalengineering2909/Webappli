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
        Schema::table('salary_run_items', function (Blueprint $table) {
            // Add columns for preview page data (only if they don't exist)
            if (!Schema::hasColumn('salary_run_items', 'present_days')) {
                $table->decimal('present_days', 5, 2)->nullable()->after('employee_id');
            }
            if (!Schema::hasColumn('salary_run_items', 'total_days')) {
                $table->integer('total_days')->nullable()->after('present_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'leave_days')) {
                $table->decimal('leave_days', 5, 2)->nullable()->default(0)->after('total_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'emergency_leave_days')) {
                $table->decimal('emergency_leave_days', 5, 2)->nullable()->default(0)->after('leave_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'holiday_days')) {
                $table->integer('holiday_days')->nullable()->default(0)->after('emergency_leave_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'leave_deduction_amount')) {
                $table->decimal('leave_deduction_amount', 10, 2)->nullable()->default(0)->after('holiday_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $table->dropColumn([
                'present_days',
                'total_days',
                'leave_days',
                'emergency_leave_days',
                'holiday_days',
                'leave_deduction_amount',
            ]);
        });
    }
};

