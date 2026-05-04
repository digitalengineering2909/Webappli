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
        Schema::table('employee_daily_attendances', function (Blueprint $table) {
            $table->boolean('is_leave')->default(false)->after('end_time');
            $table->string('leave_type')->nullable()->after('is_leave');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_daily_attendances', function (Blueprint $table) {
            $table->dropColumn(['is_leave', 'leave_type']);
        });
    }
};
