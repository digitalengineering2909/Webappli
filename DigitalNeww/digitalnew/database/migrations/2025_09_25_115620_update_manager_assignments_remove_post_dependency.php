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
            // Make post_id nullable and remove unique constraint
            $table->dropUnique('unique_manager_assignment');
            $table->unsignedBigInteger('post_id')->nullable()->change();
            
            // Add new unique constraint without post_id
            $table->unique(['group_id', 'employee_id'], 'unique_manager_assignment_simple');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('manager_assignments', function (Blueprint $table) {
            $table->dropUnique('unique_manager_assignment_simple');
            $table->unsignedBigInteger('post_id')->nullable(false)->change();
            $table->unique(['group_id', 'post_id', 'employee_id'], 'unique_manager_assignment');
        });
    }
};
