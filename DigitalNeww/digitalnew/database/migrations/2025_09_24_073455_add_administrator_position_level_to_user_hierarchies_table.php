<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the enum to include 'administrator'
        DB::statement("ALTER TABLE user_hierarchies MODIFY COLUMN position_level ENUM('administrator', 'project_manager', 'assistant_manager', 'engineering_manager', 'hr_manager', 'employee')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE user_hierarchies MODIFY COLUMN position_level ENUM('project_manager', 'assistant_manager', 'engineering_manager', 'hr_manager', 'employee')");
    }
};