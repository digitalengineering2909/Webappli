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
        Schema::table('work_item_employee_assignments', function (Blueprint $table) {
            $table->text('completion_remarks')->nullable()->after('description');
            $table->timestamp('completed_at')->nullable()->after('completion_remarks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('work_item_employee_assignments', function (Blueprint $table) {
            $table->dropColumn(['completion_remarks', 'completed_at']);
        });
    }
};
