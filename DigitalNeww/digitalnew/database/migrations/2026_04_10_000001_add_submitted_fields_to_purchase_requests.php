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
            $table->boolean('is_submitted')->default(false)->after('finalized_at');
            $table->foreignId('submitted_by')->nullable()->after('is_submitted')->constrained('users')->onDelete('set null');
            $table->timestamp('submitted_at')->nullable()->after('submitted_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requests', function (Blueprint $table) {
            $table->dropForeign(['submitted_by']);
            $table->dropColumn(['is_submitted', 'submitted_by', 'submitted_at']);
        });
    }
};
