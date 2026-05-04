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
        Schema::table('manager_assignments', function (Blueprint $table) {
            // Remove the existing unique constraint that prevents multiple managers per employee
            $table->dropUnique('unique_manager_assignment_simple');
            
            // Add new unique constraint to prevent duplicate employee-manager combinations
            // This allows multiple managers per employee but prevents the same manager being assigned twice to the same employee
            $table->unique(['group_id', 'employee_id', 'manager_id'], 'unique_employee_manager_assignment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manager_assignments', function (Blueprint $table) {
            // Remove the new unique constraint
            $table->dropUnique('unique_employee_manager_assignment');
            
            // Restore the original unique constraint
            $table->unique(['group_id', 'employee_id'], 'unique_manager_assignment_simple');
        });
    }
};
