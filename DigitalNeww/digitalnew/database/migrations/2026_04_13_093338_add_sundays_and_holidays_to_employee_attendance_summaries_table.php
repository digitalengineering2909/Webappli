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
        Schema::table('employee_attendance_summaries', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_attendance_summaries', 'sundays_count')) {
                $table->decimal('sundays_count', 5, 2)->default(0)->after('present_days');
            }
            if (!Schema::hasColumn('employee_attendance_summaries', 'holidays_count')) {
                $table->decimal('holidays_count', 5, 2)->default(0)->after('sundays_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_attendance_summaries', function (Blueprint $table) {
            $table->dropColumn(['sundays_count', 'holidays_count']);
        });
    }
};
