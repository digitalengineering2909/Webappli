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
        // Update assignments table foreign key
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Update manager_assignments table foreign keys
        Schema::table('manager_assignments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['manager_id']);
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert assignments table foreign key
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });

        // Revert manager_assignments table foreign keys
        Schema::table('manager_assignments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropForeign(['manager_id']);
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('manager_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }
};
