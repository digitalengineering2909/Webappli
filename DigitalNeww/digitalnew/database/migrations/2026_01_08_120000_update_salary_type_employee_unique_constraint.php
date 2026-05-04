<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key constraints first (they might reference the unique index)
        Schema::table('salary_type_employee', function (Blueprint $table) {
            // Try to drop foreign keys - catch exceptions if they don't exist
            try {
                $table->dropForeign(['salary_type_id']);
            } catch (\Exception $e) {
                // Foreign key might have different name, try common variations
                try {
                    DB::statement('ALTER TABLE `salary_type_employee` DROP FOREIGN KEY `salary_type_employee_salary_type_id_foreign`');
                } catch (\Exception $e2) {}
            }
            
            try {
                $table->dropForeign(['employee_id']);
            } catch (\Exception $e) {
                try {
                    DB::statement('ALTER TABLE `salary_type_employee` DROP FOREIGN KEY `salary_type_employee_employee_id_foreign`');
                } catch (\Exception $e2) {}
            }
        });
        
        // Drop the old unique constraint
        try {
            DB::statement('ALTER TABLE `salary_type_employee` DROP INDEX `salary_type_employee_unique`');
        } catch (\Exception $e) {
            // Try alternative constraint name
            try {
                DB::statement('ALTER TABLE `salary_type_employee` DROP INDEX `salary_type_employee_salary_type_id_employee_id_unique`');
            } catch (\Exception $e2) {
                // Continue - constraint might not exist
            }
        }
        
        // Add new composite unique constraint including effective_month and project_id
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->unique(
                ['salary_type_id', 'employee_id', 'project_id', 'effective_month'], 
                'salary_type_employee_composite_unique'
            );
        });
        
        // Re-add foreign key constraints
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->foreign('salary_type_id')
                  ->references('id')
                  ->on('salary_types')
                  ->onDelete('cascade');
                  
            $table->foreign('employee_id')
                  ->references('id')
                  ->on('employees')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Drop the new composite unique constraint
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->dropUnique('salary_type_employee_composite_unique');
        });
        
        // Restore the old unique constraint
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->unique(['salary_type_id', 'employee_id'], 'salary_type_employee_salary_type_id_employee_id_unique');
        });
    }
};

