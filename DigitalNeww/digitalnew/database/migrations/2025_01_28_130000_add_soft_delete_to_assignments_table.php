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
        Schema::table('assignments', function (Blueprint $table) {
            $table->softDeletes();
            $table->timestamp('unassigned_at')->nullable();
            $table->unsignedBigInteger('unassigned_by')->nullable();
            $table->text('unassign_reason')->nullable();
            
            $table->foreign('unassigned_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['unassigned_by']);
            $table->dropColumn(['deleted_at', 'unassigned_at', 'unassigned_by', 'unassign_reason']);
        });
    }
};
