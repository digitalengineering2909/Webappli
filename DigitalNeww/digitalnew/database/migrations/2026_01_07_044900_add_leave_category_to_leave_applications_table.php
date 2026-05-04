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
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->enum('leave_category', ['regular', 'extension', 'early_return'])->default('regular')->after('status')->comment('Type of leave: regular, extension, or early return');
            $table->foreignId('parent_leave_id')->nullable()->after('leave_category')->constrained('leave_applications')->nullOnDelete()->comment('Reference to original leave for extensions/early returns');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_applications', function (Blueprint $table) {
            $table->dropForeign(['parent_leave_id']);
            $table->dropColumn(['leave_category', 'parent_leave_id']);
        });
    }
};
