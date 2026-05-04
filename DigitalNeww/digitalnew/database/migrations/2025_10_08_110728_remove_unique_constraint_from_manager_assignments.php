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
            // Drop the unique constraint that doesn't consider unassigned_at
            // We handle uniqueness validation at application level now
            $table->dropUnique('unique_employee_manager_assignment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manager_assignments', function (Blueprint $table) {
            // Restore the unique constraint if rolling back
            $table->unique(['group_id', 'employee_id', 'manager_id'], 'unique_employee_manager_assignment');
        });
    }
};
