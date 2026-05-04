<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the old unique constraint using raw SQL
        // First, find the actual constraint name
        $indexes = DB::select("SHOW INDEXES FROM salary_types WHERE Key_name LIKE '%unique%' OR (Column_name IN ('entry_type', 'name') AND Non_unique = 0)");
        
        foreach ($indexes as $index) {
            $keyName = is_object($index) ? $index->Key_name : $index['Key_name'];
            if (strpos($keyName, 'entry_type') !== false || strpos($keyName, 'name') !== false || strpos($keyName, 'unique') !== false) {
                try {
                    DB::statement("ALTER TABLE salary_types DROP INDEX `{$keyName}`");
                    break; // Drop only the first matching constraint
                } catch (\Exception $e) {
                    // Continue if this constraint doesn't exist
                }
            }
        }
        
        // Add new unique constraint including created_for_month
        Schema::table('salary_types', function (Blueprint $table) {
            $table->unique(['entry_type', 'name', 'created_for_month'], 'salary_types_entry_name_month_unique');
        });
    }

    public function down(): void
    {
        Schema::table('salary_types', function (Blueprint $table) {
            // Drop the new constraint
            $table->dropUnique('salary_types_entry_name_month_unique');
            
            // Restore the old constraint
            $table->unique(['entry_type', 'name']);
        });
    }
};
