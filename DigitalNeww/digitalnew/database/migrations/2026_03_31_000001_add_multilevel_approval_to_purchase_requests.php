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
        Schema::table('purchase_requests', function (Blueprint $table) {
            // Location Head Approval
            $table->enum('location_head_approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->foreignId('location_head_approved_by')->nullable()->constrained('users')->onDelete('set null')->after('location_head_approval_status');
            $table->timestamp('location_head_approved_at')->nullable()->after('location_head_approved_by');
            $table->text('location_head_notes')->nullable()->after('location_head_approved_at');
            
            // HR Approval
            $table->enum('hr_approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('location_head_notes');
            $table->foreignId('hr_approved_by')->nullable()->constrained('users')->onDelete('set null')->after('hr_approval_status');
            $table->timestamp('hr_approved_at')->nullable()->after('hr_approved_by');
            $table->text('hr_notes')->nullable()->after('hr_approved_at');
            
            // Director Approval
            $table->enum('director_approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('hr_notes');
            $table->foreignId('director_approved_by')->nullable()->constrained('users')->onDelete('set null')->after('director_approval_status');
            $table->timestamp('director_approved_at')->nullable()->after('director_approved_by');
            $table->text('director_notes')->nullable()->after('director_approved_at');
            
            // Flag to track if request needs multi-level approval (NON GST >= 50k)
            $table->boolean('needs_multilevel_approval')->default(false)->after('director_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->dropColumn([
                'location_head_approval_status',
                'location_head_approved_by',
                'location_head_approved_at',
                'location_head_notes',
                'hr_approval_status',
                'hr_approved_by',
                'hr_approved_at',
                'hr_notes',
                'director_approval_status',
                'director_approved_by',
                'director_approved_at',
                'director_notes',
                'needs_multilevel_approval'
            ]);
        });
    }
};
