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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('approval_status', ['pending_hr', 'pending_it', 'approved', 'rejected'])->default('pending_hr')->after('employee_id');
            $table->boolean('is_active')->default(false)->after('approval_status');
            $table->timestamp('activated_at')->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('activated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'approval_status',
                'is_active',
                'activated_at',
                'last_login_at'
            ]);
        });
    }
};
