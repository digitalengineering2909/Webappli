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
        Schema::table('quotation_work_items', function (Blueprint $table) {
            $table->unsignedBigInteger('denom_id')->nullable()->after('qty');
            $table->foreign('denom_id')->references('id')->on('denom')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotation_work_items', function (Blueprint $table) {
            $table->dropForeign(['denom_id']);
            $table->dropColumn('denom_id');
        });
    }
};
