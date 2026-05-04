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
            // Attendance and leave tracking columns
            if (!Schema::hasColumn('salary_run_items', 'present_days')) {
                $table->decimal('present_days', 8, 2)->default(0)->after('employee_id');
            }
            if (!Schema::hasColumn('salary_run_items', 'total_days')) {
                $table->integer('total_days')->default(0)->after('present_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'leave_days')) {
                $table->decimal('leave_days', 8, 2)->default(0)->after('total_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'emergency_leave_days')) {
                $table->decimal('emergency_leave_days', 8, 2)->default(0)->after('leave_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'holiday_days')) {
                $table->integer('holiday_days')->default(0)->after('emergency_leave_days');
            }
            
            // Deduction columns
            if (!Schema::hasColumn('salary_run_items', 'leave_deduction_amount')) {
                $table->decimal('leave_deduction_amount', 12, 2)->default(0)->after('holiday_days');
            }
            if (!Schema::hasColumn('salary_run_items', 'attendance_deduction_amount')) {
                $table->decimal('attendance_deduction_amount', 12, 2)->default(0)->after('leave_deduction_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'attendance_deduction_hours')) {
                $table->decimal('attendance_deduction_hours', 10, 2)->default(0)->after('attendance_deduction_amount');
            }
            
            // Allowance columns
            if (!Schema::hasColumn('salary_run_items', 'hra_amount')) {
                $table->decimal('hra_amount', 12, 2)->default(0)->after('basic_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'conveyance_amount')) {
                $table->decimal('conveyance_amount', 12, 2)->default(0)->after('hra_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'medical_amount')) {
                $table->decimal('medical_amount', 12, 2)->default(0)->after('conveyance_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'mobile_recharge_amount')) {
                $table->decimal('mobile_recharge_amount', 12, 2)->default(0)->after('medical_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'fooding_allowance_amount')) {
                $table->decimal('fooding_allowance_amount', 12, 2)->default(0)->after('mobile_recharge_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'outstation_allowance_amount')) {
                $table->decimal('outstation_allowance_amount', 12, 2)->default(0)->after('fooding_allowance_amount');
            }
            if (!Schema::hasColumn('salary_run_items', 'other_allowance_amount')) {
                $table->decimal('other_allowance_amount', 12, 2)->default(0)->after('outstation_allowance_amount');
            }
            
            // Tax and deduction columns
            if (!Schema::hasColumn('salary_run_items', 'professional_tax_amount')) {
                $table->decimal('professional_tax_amount', 12, 2)->default(0)->after('esi_amount');
            }
            
            // Hours tracking columns
            if (!Schema::hasColumn('salary_run_items', 'expected_hours')) {
                $table->decimal('expected_hours', 10, 2)->default(0)->after('attendance_deduction_hours');
            }
            if (!Schema::hasColumn('salary_run_items', 'actual_hours')) {
                $table->decimal('actual_hours', 10, 2)->default(0)->after('expected_hours');
            }
            if (!Schema::hasColumn('salary_run_items', 'shortfall_hours')) {
                $table->decimal('shortfall_hours', 10, 2)->default(0)->after('actual_hours');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $columnsToRemove = [
                'present_days',
                'total_days',
                'leave_days',
                'emergency_leave_days',
                'holiday_days',
                'leave_deduction_amount',
                'attendance_deduction_amount',
                'attendance_deduction_hours',
                'hra_amount',
                'conveyance_amount',
                'medical_amount',
                'mobile_recharge_amount',
                'fooding_allowance_amount',
                'outstation_allowance_amount',
                'other_allowance_amount',
                'professional_tax_amount',
                'expected_hours',
                'actual_hours',
                'shortfall_hours',
            ];

            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('salary_run_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
