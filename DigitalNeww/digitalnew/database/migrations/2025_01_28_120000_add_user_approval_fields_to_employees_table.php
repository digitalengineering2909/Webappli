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
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->enum('approval_status', ['pending_hr', 'pending_it', 'approved', 'rejected'])->default('pending_hr')->after('status');
            $table->unsignedBigInteger('approved_by_it')->nullable()->after('approved_by');
            $table->timestamp('approved_by_it_at')->nullable()->after('approved_at');
            $table->text('rejection_reason')->nullable()->after('approved_by_it_at');
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('approved_by_it')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['approved_by_it']);
            $table->dropColumn([
                'user_id',
                'approval_status',
                'approved_by_it',
                'approved_by_it_at',
                'rejection_reason'
            ]);
        });
    }
};
