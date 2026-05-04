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
        // First, check if role_permissions table exists
        if (!Schema::hasTable('role_permissions')) {
            // Create the table if it doesn't exist
            Schema::create('role_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('group_manager_id');
                $table->foreignId('permission_id')->constrained()->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['group_manager_id', 'permission_id']);
                $table->index('group_manager_id');
            });
            return;
        }

        // Drop existing constraints
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropUnique(['role_id', 'permission_id']);
        });

        // Add new column
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->string('group_manager_id')->nullable()->after('role_id');
            $table->index('group_manager_id');
        });

        // Populate group_manager_id from roles table
        DB::statement('
            UPDATE role_permissions rp 
            INNER JOIN roles r ON rp.role_id = r.id 
            SET rp.group_manager_id = r.group_manager_id 
            WHERE r.group_manager_id IS NOT NULL
        ');

        // Make group_manager_id NOT NULL after populating
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->string('group_manager_id')->nullable(false)->change();
        });

        // Drop old role_id column
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropColumn('role_id');
        });

        // Add unique constraint
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->unique(['group_manager_id', 'permission_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add role_id column back
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->after('id');
            $table->foreign(['role_id'])->references(['id'])->on('roles')->onDelete('cascade');
        });

        // Populate role_id from roles table based on group_manager_id
        DB::statement('
            UPDATE role_permissions rp 
            INNER JOIN roles r ON rp.group_manager_id = r.group_manager_id 
            SET rp.role_id = r.id 
            WHERE r.group_manager_id IS NOT NULL
        ');

        // Drop group_manager_id related constraints
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropUnique(['group_manager_id', 'permission_id']);
            $table->dropIndex(['group_manager_id']);
            $table->dropColumn('group_manager_id');
        });

        // Add old unique constraint back
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->unique(['role_id', 'permission_id']);
        });
    }
};
